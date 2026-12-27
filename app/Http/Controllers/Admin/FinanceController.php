<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Pemantauan booking dan pembayaran; pembatalan & refund booking dicatat admin di sini. */
class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', Rule::in(array_keys(Booking::STATUS_LABELS))],
        ]);

        $bookings = Booking::with(['vendor', 'weddingProfile'])
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where('booking_number', 'like', "%{$term}%"))
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.finance.index', [
            'bookings' => $bookings,
            'filters' => $filters,
            'statuses' => Booking::STATUS_LABELS,
            'stats' => [
                'dana_masuk' => (int) Payment::where('status', 'paid')->sum('amount'),
                'piutang' => (int) Booking::whereNotIn('status', ['cancelled', 'refunded'])->sum('remaining_amount'),
                'menunggu' => Payment::where('status', 'pending')->count(),
            ],
            'recentPayments' => Payment::with(['booking', 'user', 'allocations.booking.vendor'])->latest()->limit(8)->get(),
        ]);
    }

    public function show(string $number)
    {
        $booking = Booking::with(['vendor', 'user', 'weddingProfile', 'items', 'payments', 'paymentAllocations.payment', 'histories', 'refunds.processor'])
            ->where('booking_number', $number)
            ->firstOrFail();

        return view('admin.finance.show', compact('booking'));
    }

    /**
     * Membatalkan booking yang acaranya belum selesai dan mencatat dana yang dikembalikan ke customer.
     * Dana yang tidak dikembalikan (mis. biaya pembatalan) menjadi hak vendor dan bisa dicairkan.
     */
    public function cancel(Request $request, string $number): RedirectResponse
    {
        $booking = Booking::where('booking_number', $number)->firstOrFail();

        $data = $request->validate([
            'refund_amount' => ['required', 'integer', 'min:0', 'max:' . $booking->refundableAmount()],
            'reason' => ['required', 'string', 'max:1000'],
            'transfer_reference' => ['nullable', 'string', 'max:120', 'required_unless:refund_amount,0'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ], [
            'refund_amount.max' => 'Refund maksimal sebesar dana yang sudah dibayar customer.',
            'transfer_reference.required_unless' => 'Isi nomor referensi transfer refund ke customer.',
        ]);

        if (! $booking->canBeCancelledByAdmin()) {
            return back()->with('error', 'Booking berstatus "' . $booking->statusLabel() . '" tidak bisa dibatalkan.');
        }

        // Tagihan yang masih terbuka dibatalkan dulu agar pembayaran susulan tidak menghidupkan booking ini lagi.
        try {
            app(\App\Services\BookingPaymentService::class)->voidPendingPayments(collect([$booking]), 'Booking dibatalkan admin.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
        $booking->refresh();
        if ($data['refund_amount'] > $booking->refundableAmount()) {
            return back()->with('error', 'Ada pembayaran yang baru masuk. Periksa ulang nominal refund.');
        }

        $refund = (int) $data['refund_amount'];
        $proofUrl = $request->hasFile('proof') ? MediaStorage::replaceFile($request->file('proof'), 'refunds/proofs', null) : null;

        DB::transaction(function () use ($booking, $data, $refund, $proofUrl, $request) {
            $booking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if ($refund > $booking->refundableAmount()) {
                abort(422, 'Nominal refund melebihi dana yang tersisa.');
            }

            if ($refund > 0) {
                $booking->refunds()->create([
                    'amount' => $refund,
                    'reason' => trim($data['reason']),
                    'transfer_reference' => trim((string) $data['transfer_reference']),
                    'proof_url' => $proofUrl,
                    'processed_by' => $request->user()->id,
                ]);
            }

            $totalRefunded = (int) $booking->refunded_amount + $refund;
            $fullRefund = $booking->paid_amount > 0 && $totalRefunded >= (int) $booking->paid_amount;

            $booking->update([
                'refunded_amount' => $totalRefunded,
                'remaining_amount' => 0,
                'cancelled_at' => now(),
                'cancellation_reason' => trim($data['reason']),
            ]);

            $rp = fn (int $n) => 'Rp ' . number_format($n, 0, ',', '.');
            $note = 'Dibatalkan admin: ' . trim($data['reason'])
                . ($refund > 0 ? ' · Refund ' . $rp($refund) . ' (ref ' . trim((string) $data['transfer_reference']) . ')' : '')
                . ($booking->paid_amount > $totalRefunded ? ' · Dana ditahan untuk vendor ' . $rp((int) $booking->paid_amount - $totalRefunded) : '');

            $booking->transitionTo($fullRefund ? 'refunded' : 'cancelled', $request->user()->id, $note);
        });

        $fresh = $booking->fresh();
        app(\App\Services\NotificationHub::class)->bookingStatusChanged($fresh, $fresh->status, $fresh->cancellation_reason);

        return back()->with('status', 'Booking dibatalkan' . ($refund > 0 ? ' dan refund dicatat.' : '.'));
    }
}
