<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\InvitationOrder;
use App\Models\Payment;
use App\Models\Review;
use App\Services\Midtrans;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class BookingController extends Controller
{
    public function __construct(private Midtrans $midtrans)
    {
    }

    public function show(Request $request, string $number)
    {
        $booking = $this->findOwned($request, $number);

        // Di localhost notifikasi Midtrans tidak bisa masuk; cek status langsung saat customer kembali.
        if ($this->midtrans->isConfigured()) {
            foreach ($booking->payments()->where('status', 'pending')->where('provider', 'midtrans')->get() as $payment) {
                try {
                    $this->midtrans->apply($payment, $this->midtrans->status($payment->payment_number));
                } catch (Throwable $e) {
                    // Transaksi yang belum dibuka di Snap belum dikenal Midtrans (404); abaikan.
                }
            }
            $booking->refresh();
        }

        $booking->load(['vendor', 'items', 'payments', 'histories', 'weddingProfile', 'review']);

        return view('booking.show', compact('booking'));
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

        Review::create($data + [
            'user_id' => $booking->user_id,
            'booking_id' => $booking->id,
            'vendor_id' => $booking->vendor_id,
            'package_id' => $booking->package_id,
            'is_verified' => true,
            'status' => 'published',
        ]);
        Review::refreshAggregates($booking->vendor_id, $booking->package_id);

        return back()->with('status', 'Terima kasih atas ulasan Anda!');
    }

    public function pay(Request $request, string $number)
    {
        $booking = $this->findOwned($request, $number);

        if (! $booking->canBePaid()) {
            return back()->with('error', 'Booking ini tidak memiliki tagihan yang perlu dibayar.');
        }
        if (! $this->midtrans->isConfigured()) {
            return back()->with('error', 'Pembayaran online belum dikonfigurasi. Silakan hubungi admin Ans Wedding.');
        }

        $amount = $booking->nextPaymentAmount();
        $type = $booking->paid_amount == 0 && $amount < $booking->total_amount ? 'dp' : 'full_payment';

        // Pakai ulang tautan Snap yang masih berlaku (token Snap berlaku 24 jam).
        $existing = $booking->payments()
            ->where('status', 'pending')->where('amount', $amount)->whereNotNull('payment_url')
            ->where('created_at', '>', now()->subHours(23))
            ->first();
        if ($existing) {
            return redirect()->away($existing->payment_url);
        }

        $payment = $booking->payments()->create([
            'payment_number' => Payment::generateNumber(),
            'amount' => $amount,
            'payment_type' => $type,
            'method' => 'midtrans',
            'provider' => 'midtrans',
            'status' => 'pending',
            'expired_at' => now()->addDay(),
        ]);

        try {
            $snap = $this->midtrans->createTransaction($payment);
        } catch (Throwable $e) {
            Log::error('Gagal membuat transaksi Midtrans', ['payment' => $payment->payment_number, 'error' => $e->getMessage()]);
            $payment->update(['status' => 'failed', 'failure_reason' => $e->getMessage()]);

            return back()->with('error', 'Gagal menghubungi Midtrans. Silakan coba beberapa saat lagi.');
        }

        $payment->update([
            'payment_url' => $snap['redirect_url'],
            'metadata' => ['snap_token' => $snap['token'] ?? null],
        ]);

        return redirect()->away($snap['redirect_url']);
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
