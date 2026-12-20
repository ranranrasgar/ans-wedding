<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Payment;
use App\Services\BookingPaymentService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Dijalankan scheduler tiap jam:
 *  1. Tagihan Midtrans yang sudah lewat masa berlaku disinkronkan, lalu ditandai kedaluwarsa bila masih pending.
 *  2. Booking "Menunggu Pembayaran" yang belum membayar DP sama sekali dibatalkan otomatis setelah
 *     config('booking.unpaid_expiry_hours') jam, atau bila tanggal pernikahannya sudah tiba.
 */
class ExpireUnpaidBookings extends Command
{
    protected $signature = 'bookings:expire-unpaid';

    protected $description = 'Tandai tagihan kedaluwarsa dan batalkan booking yang tidak dibayar';

    public function handle(BookingPaymentService $payments): int
    {
        $expiredPayments = 0;

        /** @var \Illuminate\Support\LazyCollection<int, Payment> $pendingPayments */
        $pendingPayments = Payment::where('status', 'pending')
            ->where(fn ($q) => $q->where('expired_at', '<', now())
                ->orWhere(fn ($w) => $w->whereNull('expired_at')->where('created_at', '<', now()->subDay())))
            ->lazyById(100);

        foreach ($pendingPayments as $payment) {
            $payments->syncPendingPayment($payment);

            if ($payment->refresh()->status === 'pending') {
                $payment->update(['status' => 'expired', 'failure_reason' => 'Melewati batas waktu pembayaran.']);
                $expiredPayments++;
            }
        }

        $hours = max(1, (int) config('booking.unpaid_expiry_hours'));
        $cancelled = 0;

        /** @var \Illuminate\Support\LazyCollection<int, Booking> $unpaidBookings */
        $unpaidBookings = Booking::where('status', 'pending_payment')
            ->where('paid_amount', 0)
            ->where(fn ($q) => $q->where('created_at', '<', now()->subHours($hours))
                ->orWhereDate('wedding_date', '<=', now()->toDateString()))
            ->lazyById(100);

        foreach ($unpaidBookings as $booking) {
            // Pastikan tidak ada pembayaran yang sebenarnya sudah masuk.
            $payments->syncPendingForBooking($booking);

            // Customer yang sedang membayar (tagihan masih berlaku) diberi kesempatan menyelesaikan.
            if ($payments->pendingPaymentsFor(collect([$booking]))->isNotEmpty()) {
                continue;
            }

            DB::transaction(function () use ($booking, $hours, &$cancelled) {
                $booking = Booking::whereKey($booking->id)->lockForUpdate()->first();
                if (! $booking || $booking->status !== 'pending_payment' || (int) $booking->paid_amount > 0) {
                    return;
                }

                $reason = $booking->wedding_date->lte(now()->startOfDay())
                    ? 'Dibatalkan otomatis: tanggal pernikahan sudah lewat tanpa pembayaran DP.'
                    : "Dibatalkan otomatis: DP tidak dibayar dalam {$hours} jam.";

                $booking->update(['cancelled_at' => now(), 'cancellation_reason' => $reason]);
                $booking->transitionTo('cancelled', null, $reason);
                $cancelled++;
            });

            $fresh = $booking->fresh();
            if ($fresh && $fresh->status === 'cancelled') {
                app(\App\Services\NotificationHub::class)->bookingStatusChanged($fresh, 'cancelled', $fresh->cancellation_reason);
            }
        }

        $this->info("Tagihan kedaluwarsa: {$expiredPayments}. Booking dibatalkan: {$cancelled}.");

        return self::SUCCESS;
    }
}
