<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\InvitationOrder;
use App\Models\Payment;
use App\Models\Review;
use App\Services\BookingPaymentService;
use App\Services\Midtrans;
use Illuminate\Http\Request;
use RuntimeException;

class BookingController extends Controller
{
    public function __construct(
        private Midtrans $midtrans,
        private BookingPaymentService $payments,
    ) {
    }

    public function show(Request $request, string $number)
    {
        $booking = Booking::with('vendor')->where('booking_number', $number)->firstOrFail();
        $user = $request->user();

        if ($booking->user_id !== $user->id) {
            if ($user->hasRole('admin')) {
                return redirect()->route('admin.bookings.show', $booking->booking_number);
            }
            if ($booking->vendor?->owner_user_id === $user->id) {
                return redirect('/mitra/booking/' . $booking->booking_number);
            }
            abort(404);
        }

        // Di localhost notifikasi Midtrans tidak bisa masuk; cek status langsung saat customer kembali.
        $this->payments->syncPendingForBooking($booking);

        $booking->load(['vendor', 'items', 'payments', 'paymentAllocations.payment', 'histories', 'weddingProfile', 'review']);

        return view('booking.show', compact('booking'));
    }

    /** Membuat atau membuka 1 invoice pembayaran kolektif platform untuk beberapa booking sekaligus. */
    public function payCollective(Request $request)
    {
        $data = $request->validate([
            'booking_ids' => ['required', 'array', 'min:1'],
            'booking_ids.*' => ['required', 'string'],
        ]);

        $bookings = Booking::where('user_id', $request->user()->id)
            ->whereIn('id', $data['booking_ids'])
            ->get();

        try {
            $payment = $this->payments->payCollective($request->user(), $bookings);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        if ($request->boolean('direct')) {
            return redirect()->away($payment->payment_url);
        }

        if (! $payment->isCollective() && $payment->booking) {
            return redirect('/booking/' . $payment->booking->booking_number)
                ->with('status', 'Invoice siap dibayar. Klik "Bayar" untuk membuka Midtrans.');
        }

        return redirect()->route('invoices.show', $payment->payment_number);
    }

    /** Halaman detail 1 invoice kolektif platform yang mencakup beberapa booking vendor. */
    public function invoice(Request $request, string $number)
    {
        $payment = Payment::with(['user', 'booking.vendor', 'allocations.booking.vendor', 'allocations.booking.items'])
            ->where('payment_number', $number)
            ->firstOrFail();

        $user = $request->user();
        abort_unless(
            $user->hasRole('admin') || $payment->owner()?->id === $user->id,
            403
        );

        if ($this->payments->syncPendingPayment($payment)) {
            $payment->refresh()->load(['user', 'booking.vendor', 'allocations.booking.vendor', 'allocations.booking.items']);
        }

        return view('booking.invoice', compact('payment'));
    }

    /** Ulasan hanya untuk booking milik sendiri yang sudah selesai, satu kali per booking. */
    public function review(Request $request, string $number)
    {
        $booking = $this->findOwned($request, $number);
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($booking->status !== 'completed') {
            return back()->with('error', 'Ulasan bisa ditulis setelah acara selesai.');
        }
        if ($booking->review()->exists()) {
            return back()->with('error', 'Anda sudah memberi ulasan untuk booking ini.');
        }

        $review = Review::create($data + [
            'user_id' => $booking->user_id,
            'booking_id' => $booking->id,
            'vendor_id' => $booking->vendor_id,
            'package_id' => $booking->package_id,
            'is_verified' => true,
            'status' => 'published',
        ]);
        Review::refreshAggregates($booking->vendor_id, $booking->package_id);
        app(\App\Services\NotificationHub::class)->reviewPublished($review);

        return back()->with('status', 'Terima kasih atas ulasan Anda!');
    }

    public function pay(Request $request, string $number)
    {
        $booking = $this->findOwned($request, $number);

        try {
            $payment = $this->payments->paySingle($booking);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->away($payment->payment_url);
    }

    /** Endpoint "Payment Notification URL" di dashboard Midtrans. */
    public function notification(Request $request)
    {
        $data = $request->all();

        if (! $this->midtrans->isValidSignature($data)) {
            abort(403, 'Signature tidak valid.');
        }

        $orderId = $data['order_id'] ?? null;
        if ($payment = Payment::where('payment_number', $orderId)->first()) {
            $this->midtrans->apply($payment, $data);

            return response()->json(['ok' => true]);
        }

        $invitationOrder = InvitationOrder::where('order_number', $orderId)->firstOrFail();
        $this->midtrans->applyInvitationOrder($invitationOrder, $data);

        return response()->json(['ok' => true]);
    }

    private function findOwned(Request $request, string $number): Booking
    {
        return Booking::where('booking_number', $number)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();
    }
}
