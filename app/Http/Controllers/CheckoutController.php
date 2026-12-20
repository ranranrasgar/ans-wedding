<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\BookingPaymentService;
use App\Services\Midtrans;
use App\Models\Package;
use App\Models\Service;
use App\Models\User;
use App\Models\VendorAvailability;
use App\Models\WeddingProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Checkout dari paket jadi (?package=slug) atau dari hasil "Bangun Pernikahanmu" (session).
 * Satu booking dibuat per vendor.
 */
class CheckoutController extends Controller
{
    public function show(Request $request)
    {
        $rawPackage = $request->query('package');
        if ($rawPackage !== null && ! is_string($rawPackage)) {
            abort(404);
        }

        $packageSlug = filled($rawPackage) ? $rawPackage : null;
        $carts = $this->carts($packageSlug);
        if ($carts->isEmpty()) {
            return $packageSlug ? abort(404) : redirect('/paket/custom');
        }

        $profile = WeddingProfile::where('user_id', $request->user()->id)->latest()->first();
        $guests = (int) old('guest_count', $profile?->guest_count ?? 100);

        return view('checkout.index', [
            'carts' => $carts,
            'profile' => $profile,
            'guests' => $guests,
            'packageSlug' => $packageSlug,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'package' => ['nullable', 'string'],
            'bride_name' => ['required', 'string', 'max:150'],
            'groom_name' => ['required', 'string', 'max:150'],
            'wedding_date' => ['required', 'date', 'after:today'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:10000'],
            'venue_name' => ['nullable', 'string', 'max:255'],
            'venue_address' => ['nullable', 'string', 'max:1000'],
            'phone' => ['required', 'string', 'max:30'],
            'customer_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $carts = $this->carts($data['package'] ?? null);
        if ($carts->isEmpty()) {
            return redirect('/paket/custom');
        }

        $this->ensureVendorsAvailable($carts, $data['wedding_date']);

        $user = $request->user();

        $bookings = DB::transaction(function () use ($carts, $data, $user) {
            $profile = WeddingProfile::updateOrCreate(['user_id' => $user->id], [
                'bride_name' => $data['bride_name'],
                'groom_name' => $data['groom_name'],
                'wedding_date' => $data['wedding_date'],
                'guest_count' => $data['guest_count'],
                'venue_name' => $data['venue_name'] ?? null,
                'wedding_location' => $data['venue_address'] ?? null,
            ]);

            $phone = trim($data['phone']);
            $customerNotes = $data['customer_notes'] ?? null;

            if (! $user->phone) {
                $phoneTaken = User::withTrashed()
                    ->where('phone', $phone)
                    ->where('id', '!=', $user->id)
                    ->exists();

                if ($phoneTaken) {
                    $contactNote = 'Kontak WA: ' . $phone;
                    $customerNotes = $customerNotes ? $contactNote . "\n" . $customerNotes : $contactNote;
                } else {
                    $user->update(['phone' => $phone]);
                }
            } elseif ($user->phone !== $phone) {
                $contactNote = 'Kontak WA: ' . $phone;
                $customerNotes = $customerNotes ? $contactNote . "\n" . $customerNotes : $contactNote;
            }

            return $carts->map(function ($cart) use ($data, $user, $profile, $customerNotes) {
                $lines = collect($cart['items'])->map(function ($item) use ($data) {
                    $quantity = $item['per_pax'] ? (int) $data['guest_count'] : 1;

                    return $item + ['quantity' => $quantity, 'total' => $item['unit_price'] * $quantity];
                });
                $total = (int) $lines->sum('total');

                $booking = Booking::create([
                    'booking_number' => Booking::generateNumber(),
                    'user_id' => $user->id,
                    'wedding_profile_id' => $profile->id,
                    'vendor_id' => $cart['vendor']->id,
                    'package_id' => $cart['package']?->id,
                    'wedding_date' => $data['wedding_date'],
                    'venue_name' => $data['venue_name'] ?? null,
                    'venue_address' => $data['venue_address'] ?? null,
                    'guest_count' => $data['guest_count'],
                    'subtotal' => $total,
                    'total_amount' => $total,
                    'dp_amount' => Booking::dpFor($total),
                    'paid_amount' => 0,
                    'remaining_amount' => $total,
                    'status' => 'pending_payment',
                    'payment_status' => 'unpaid',
                    'customer_notes' => $customerNotes,
                ]);

                foreach ($lines as $line) {
                    $booking->items()->create([
                        'service_id' => $line['service']?->id,
                        'service_name' => $line['name'],
                        'quantity' => $line['quantity'],
                        'unit_price' => $line['unit_price'],
                        'total_price' => $line['total'],
                    ]);
                }

                $booking->histories()->create([
                    'to_status' => 'pending_payment', 'changed_by' => $user->id, 'note' => 'Booking dibuat.',
                ]);

                return $booking;
            });
        });

        if (empty($data['package'])) {
            $request->session()->forget('build_wedding');
        }
        $request->session()->put('new_bookings', $bookings->pluck('id')->all());

        $hub = app(\App\Services\NotificationHub::class);
        $bookings->each(fn (Booking $booking) => $hub->bookingCreated($booking));

        if ($request->input('payment_mode') === 'collective' && $bookings->count() > 1) {
            try {
                $payment = app(BookingPaymentService::class)->payCollective($user, $bookings);

                return redirect()->route('invoices.show', $payment->payment_number);
            } catch (\RuntimeException $e) {
                return redirect('/checkout/selesai')->with('error', $e->getMessage());
            }
        }

        return redirect('/checkout/selesai');
    }

    public function success(Request $request)
    {
        $bookings = Booking::with('vendor')
            ->where('user_id', $request->user()->id)
            ->whereIn('id', $request->session()->get('new_bookings', []))
            ->get();

        if ($bookings->isEmpty()) {
            return redirect('/');
        }

        $midtransReady = app(Midtrans::class)->isConfigured();

        return view('checkout.success', compact('bookings', 'midtransReady'));
    }

    /**
     * Keranjang per vendor: [['vendor' => Vendor, 'package' => ?Package,
     *   'items' => [['service' => ?Service, 'name', 'unit_price', 'unit', 'per_pax']]]].
     */
    private function carts(?string $packageSlug): Collection
    {
        if ($packageSlug) {
            $package = Package::with('vendor')->where('slug', $packageSlug)->where('status', 'active')
                ->whereHas('vendor', fn ($v) => $v->where('status', 'active'))->first();

            return $package ? collect([[
                'vendor' => $package->vendor,
                'package' => $package,
                'items' => [[
                    'service' => null, 'name' => $package->name,
                    'unit_price' => (int) $package->base_price, 'unit' => 'paket', 'per_pax' => false,
                ]],
            ]]) : collect();
        }

        $serviceIds = collect(session('build_wedding', []))
            ->flatten()
            ->filter()
            ->unique()
            ->values()
            ->all();

        return Service::with('vendor')
            ->whereIn('id', $serviceIds)
            ->where('status', 'active')
            ->whereHas('vendor', fn ($v) => $v->where('status', 'active'))
            ->get()
            ->groupBy('vendor_id')
            ->map(fn ($services) => [
                'vendor' => $services->first()->vendor,
                'package' => null,
                'items' => $services->map(fn ($s) => [
                    'service' => $s, 'name' => $s->name, 'unit_price' => (int) $s->price,
                    'unit' => $s->unit, 'per_pax' => $s->unit === 'pax',
                ])->all(),
            ])
            ->values();
    }

    private function ensureVendorsAvailable(Collection $carts, string $date): void
    {
        $unavailable = VendorAvailability::unavailableVendorIds($carts->pluck('vendor.id'), $date);

        if ($unavailable->isNotEmpty()) {
            $names = $carts->pluck('vendor')->whereIn('id', $unavailable)->pluck('name')->join(', ');

            throw ValidationException::withMessages([
                'wedding_date' => "Vendor berikut tidak tersedia pada tanggal tersebut: {$names}. Silakan pilih tanggal lain.",
            ]);
        }
    }
}
