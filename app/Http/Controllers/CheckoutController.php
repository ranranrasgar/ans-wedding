<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\BookingPaymentService;
use App\Services\Midtrans;
use App\Models\Package;
use App\Models\Promo;
use App\Models\PromoUsage;
use App\Services\PromoService;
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
            'promo_code' => ['nullable', 'string', 'max:40'],
        ]);

        $carts = $this->carts($data['package'] ?? null);
        if ($carts->isEmpty()) {
            return redirect('/paket/custom');
        }

        $this->ensureVendorsAvailable($carts, $data['wedding_date']);

        $user = $request->user();
        $promo = filled($data['promo_code'] ?? null)
            ? app(PromoService::class)->apply($data['promo_code'], $user, $this->vendorTotals($carts, (int) $data['guest_count']))
            : null;

        $bookings = DB::transaction(function () use ($carts, $data, $user, $promo) {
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

            $created = $carts->map(function ($cart) use ($data, $user, $profile, $customerNotes, $promo) {
                $lines = collect($cart['items'])->map(function ($item) use ($data) {
                    $quantity = $item['per_pax'] ? (int) $data['guest_count'] : 1;

                    return $item + ['quantity' => $quantity, 'total' => $item['unit_price'] * $quantity];
                });
                $subtotal = (int) $lines->sum('total');
                $discount = (int) ($promo['discounts'][$cart['vendor']->id] ?? 0);
                $total = $subtotal - $discount;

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
                    'subtotal' => $subtotal,
                    'discount_amount' => $discount,
                    'promo_id' => $discount > 0 ? $promo['promo']->id : null,
                    // Promo platform: potongan ditanggung platform, vendor tetap menerima harga penuh saat acara selesai.
                    'promo_subsidy' => $discount > 0 && $promo['promo']->fundedByPlatform() ? $discount : 0,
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
                    'to_status' => 'pending_payment', 'changed_by' => $user->id,
                    'note' => 'Booking dibuat.' . ($discount > 0 ? ' Promo ' . $promo['promo']->code . ' -Rp ' . number_format($discount, 0, ',', '.') . '.' : ''),
                ]);

                return $booking;
            });

            if ($promo && $promo['total_discount'] > 0) {
                // Kunci baris promo agar kuota tidak terlewati oleh checkout bersamaan.
                $locked = Promo::whereKey($promo['promo']->id)->lockForUpdate()->first();
                if ($locked->quota !== null && $locked->activeUsages()->count() >= $locked->quota) {
                    throw ValidationException::withMessages(['promo_code' => 'Kuota promo ' . $locked->code . ' baru saja habis.']);
                }
                PromoUsage::create([
                    'promo_id' => $locked->id, 'user_id' => $user->id,
                    'booking_ids' => $created->pluck('id')->all(), 'discount_amount' => $promo['total_discount'],
                ]);
            }

            return $created;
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

    /** Cek kode promo dari halaman checkout (tanpa menyimpan apa pun). */
    public function previewPromo(Request $request)
    {
        $data = $request->validate([
            'promo_code' => ['required', 'string', 'max:40'],
            'package' => ['nullable', 'string'],
            'guest_count' => ['nullable', 'integer', 'min:1', 'max:10000'],
        ]);

        $carts = $this->carts($data['package'] ?? null);
        abort_if($carts->isEmpty(), 404);

        $totals = $this->vendorTotals($carts, (int) ($data['guest_count'] ?? 100));
        $result = app(PromoService::class)->apply($data['promo_code'], $request->user(), $totals);
        $grand = array_sum($totals) - $result['total_discount'];

        return response()->json([
            'code' => $result['promo']->code,
            'name' => $result['promo']->name,
            'discount' => $result['total_discount'],
            'total' => $grand,
            'dp' => $carts->sum(fn ($cart) => Booking::dpFor($totals[$cart['vendor']->id] - ($result['discounts'][$cart['vendor']->id] ?? 0))),
        ]);
    }

    /** @return array<string, int> vendor_id => total belanja */
    private function vendorTotals(Collection $carts, int $guests): array
    {
        return $carts->mapWithKeys(fn ($cart) => [
            $cart['vendor']->id => (int) collect($cart['items'])->sum(fn ($item) => $item['unit_price'] * ($item['per_pax'] ? $guests : 1)),
        ])->all();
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
