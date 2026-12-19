<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Models\VendorAvailability;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

/**
 * Mengelola pembuatan, reuse Snap URL, dan sinkronisasi status pembayaran booking,
 * baik pembayaran per vendor (1 booking) maupun pembayaran kolektif platform (1 invoice untuk banyak booking).
 */
class BookingPaymentService
{
    public function __construct(private Midtrans $midtrans)
    {
    }

    /** Menyelaraskan transaksi Midtrans yang masih pending untuk sebuah booking (termasuk via invoice kolektif). */
    public function syncPendingForBooking(Booking $booking): void
    {
        if (! $this->midtrans->isConfigured()) {
            return;
        }

        $direct = $booking->payments()
            ->where('status', 'pending')
            ->where('provider', 'midtrans')
            ->get();

        $collective = $booking->paymentAllocations()
            ->with('payment')
            ->whereHas('payment', fn ($q) => $q->where('status', 'pending')->where('provider', 'midtrans'))
            ->get()
            ->pluck('payment')
            ->filter();

        $synced = false;
        foreach ($direct->merge($collective)->unique('id') as $payment) {
            if ($this->syncPendingPayment($payment)) {
                $synced = true;
            }
        }

        if ($synced) {
            $booking->refresh();
        }
    }

    /** Menyelaraskan satu payment pending dengan API Midtrans. */
    public function syncPendingPayment(Payment $payment): bool
    {
        if (! $this->midtrans->isConfigured() || $payment->status !== 'pending' || $payment->provider !== 'midtrans') {
            return false;
        }

        try {
            $this->midtrans->apply($payment, $this->midtrans->status($payment->payment_number));

            return true;
        } catch (Throwable) {
            // Transaksi yang belum dibuka di Snap belum dikenal Midtrans (404); abaikan.
            return false;
        }
    }

    /** Membuat atau menggunakan ulang tautan Snap untuk satu booking vendor. */
    public function paySingle(Booking $booking): Payment
    {
        $this->assertMidtransReady();
        $this->syncPendingForBooking($booking);

        if (! $booking->canBePaid()) {
            throw new RuntimeException('Booking ini tidak memiliki tagihan yang perlu dibayar.');
        }

        $this->assertDatesAvailable(collect([$booking]));

        $amount = $booking->nextPaymentAmount();
        $type = $booking->paid_amount == 0 && $amount < $booking->total_amount ? 'dp' : 'full_payment';

        $existing = $booking->payments()
            ->where('status', 'pending')
            ->where('amount', $amount)
            ->whereNotNull('payment_url')
            ->where('created_at', '>', now()->subHours(23))
            ->first();

        if ($existing) {
            return $existing;
        }

        // Tutup tagihan lain (tunggal/kolektif) yang masih pending untuk booking ini agar tidak terbayar ganda.
        $this->voidPendingPayments(collect([$booking]));
        $booking->refresh();

        if (! $booking->canBePaid()) {
            throw new RuntimeException('Booking ini tidak memiliki tagihan yang perlu dibayar.');
        }

        $this->assertDatesAvailable(collect([$booking]));

        $amount = $booking->nextPaymentAmount();
        $type = $booking->paid_amount == 0 && $amount < $booking->total_amount ? 'dp' : 'full_payment';

        $payment = $booking->payments()->create([
            'user_id' => $booking->user_id,
            'payment_number' => Payment::generateNumber(),
            'amount' => $amount,
            'payment_type' => $type,
            'method' => 'midtrans',
            'provider' => 'midtrans',
            'status' => 'pending',
            'expired_at' => now()->addDay(),
        ]);

        return $this->attachSnapUrl($payment);
    }

    /**
     * Membuat atau menggunakan ulang 1 invoice kolektif platform yang mencakup beberapa booking sekaligus.
     * Jika hanya ada 1 booking payable, otomatis mendelegasikan ke pembayaran booking tunggal.
     *
     * @param  Collection<int, Booking>  $bookings
     */
    public function payCollective(User $user, Collection $bookings): Payment
    {
        $this->assertMidtransReady();

        $payable = $bookings
            ->filter(fn (Booking $b) => $b->user_id === $user->id && $b->canBePaid())
            ->unique('id')
            ->sortBy('id')
            ->values();

        if ($payable->isEmpty()) {
            throw new RuntimeException('Tidak ada booking aktif yang memiliki tagihan.');
        }

        if ($payable->count() === 1) {
            return $this->paySingle($payable->first());
        }

        $this->assertDatesAvailable($payable);

        $allocRows = $payable->map(function (Booking $booking) {
            $amount = $booking->nextPaymentAmount();
            $type = $booking->paid_amount == 0 && $amount < $booking->total_amount ? 'dp' : 'full_payment';

            return [
                'booking_id' => $booking->id,
                'amount' => $amount,
                'payment_type' => $type,
                'booking_number' => $booking->booking_number,
            ];
        });

        $signature = $allocRows->mapWithKeys(fn ($r) => [$r['booking_id'] => $r['amount']])->all();

        $existing = Payment::with('allocations')
            ->whereNull('booking_id')
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->where('provider', 'midtrans')
            ->whereNotNull('payment_url')
            ->where('created_at', '>', now()->subHours(23))
            ->latest()
            ->get()
            ->first(function (Payment $candidate) use ($signature) {
                $candidateSig = $candidate->allocations
                    ->sortBy('booking_id')
                    ->mapWithKeys(fn ($a) => [$a->booking_id => (int) $a->amount])
                    ->all();

                return $candidateSig === $signature;
            });

        if ($existing) {
            return $existing;
        }

        // Tutup tagihan lain yang masih pending untuk booking-booking ini, lalu hitung ulang nominalnya.
        $this->voidPendingPayments($payable);
        $payable = $payable->each->refresh()->filter(fn (Booking $b) => $b->canBePaid())->values();

        if ($payable->isEmpty()) {
            throw new RuntimeException('Tidak ada booking aktif yang memiliki tagihan.');
        }

        $this->assertDatesAvailable($payable);

        if ($payable->count() === 1) {
            return $this->paySingle($payable->first());
        }

        $this->assertDatesAvailable($payable);

        $allocRows = $payable->map(function (Booking $booking) {
            $amount = $booking->nextPaymentAmount();
            $type = $booking->paid_amount == 0 && $amount < $booking->total_amount ? 'dp' : 'full_payment';

            return [
                'booking_id' => $booking->id,
                'amount' => $amount,
                'payment_type' => $type,
                'booking_number' => $booking->booking_number,
            ];
        });

        $types = $allocRows->pluck('payment_type')->unique()->values();
        $overallType = $types->count() === 1 ? $types->first() : 'collective';
        $totalAmount = (int) $allocRows->sum('amount');

        $payment = DB::transaction(function () use ($user, $totalAmount, $overallType, $allocRows) {
            $payment = Payment::create([
                'user_id' => $user->id,
                'booking_id' => null,
                'payment_number' => Payment::generateNumber(),
                'amount' => $totalAmount,
                'payment_type' => $overallType,
                'method' => 'midtrans',
                'provider' => 'midtrans',
                'status' => 'pending',
                'expired_at' => now()->addDay(),
                'metadata' => [
                    'booking_numbers' => $allocRows->pluck('booking_number')->values()->all(),
                ],
            ]);

            foreach ($allocRows as $row) {
                $payment->allocations()->create([
                    'booking_id' => $row['booking_id'],
                    'amount' => $row['amount'],
                    'payment_type' => $row['payment_type'],
                ]);
            }

            return $payment;
        });

        return $this->attachSnapUrl($payment);
    }

    /**
     * Semua payment Midtrans yang masih pending dan mencakup booking-booking ini (langsung maupun via invoice kolektif).
     *
     * @param  Collection<int, Booking>  $bookings
     * @return Collection<int, Payment>
     */
    public function pendingPaymentsFor(Collection $bookings): Collection
    {
        $ids = $bookings->pluck('id')->all();

        return Payment::where('status', 'pending')
            ->where('provider', 'midtrans')
            ->where(fn ($q) => $q->whereIn('booking_id', $ids)
                ->orWhereHas('allocations', fn ($a) => $a->whereIn('booking_id', $ids)))
            ->get();
    }

    /**
     * Membatalkan tagihan pending lama sebelum tagihan baru dibuat, supaya satu tagihan tidak bisa dibayar dua kali.
     * Status di Midtrans dicek dulu; bila ternyata sudah dibayar, pembayaran itu yang diterapkan.
     *
     * @param  Collection<int, Booking>  $bookings
     */
    public function voidPendingPayments(Collection $bookings, string $reason = 'Digantikan tagihan baru.'): void
    {
        foreach ($this->pendingPaymentsFor($bookings) as $payment) {
            $this->syncPendingPayment($payment);
            if ($payment->refresh()->status !== 'pending') {
                continue;
            }

            $result = $this->midtrans->cancel($payment->payment_number);
            if ($result === 'failed') {
                // Mungkin baru saja dibayar: cek sekali lagi sebelum menyerah.
                $this->syncPendingPayment($payment);
                if ($payment->refresh()->status !== 'pending') {
                    continue;
                }

                throw new RuntimeException('Masih ada tagihan ' . $payment->payment_number
                    . ' yang sedang diproses. Selesaikan atau tunggu beberapa menit, lalu coba lagi.');
            }

            $payment->update(['status' => 'cancelled', 'failure_reason' => $reason]);
        }
    }

    /**
     * Tolak pembayaran DP bila tanggal vendor sudah penuh oleh booking lain yang lebih dulu terkonfirmasi.
     *
     * @param  Collection<int, Booking>  $bookings
     */
    private function assertDatesAvailable(Collection $bookings): void
    {
        $full = $bookings
            ->filter(fn (Booking $b) => $b->status === 'pending_payment')
            ->reject(fn (Booking $b) => VendorAvailability::isVendorAvailable($b->vendor_id, $b->wedding_date->toDateString(), $b->id));

        if ($full->isNotEmpty()) {
            $full->each->loadMissing('vendor');

            throw new RuntimeException('Tanggal pernikahan untuk ' . $full->pluck('vendor.name')->join(', ')
                . ' sudah penuh dipesan customer lain. Silakan hubungi admin Ans Wedding untuk memilih tanggal lain.');
        }
    }

    private function assertMidtransReady(): void
    {
        if (! $this->midtrans->isConfigured()) {
            throw new RuntimeException('Pembayaran online belum dikonfigurasi. Silakan hubungi admin Ans Wedding.');
        }
    }

    private function attachSnapUrl(Payment $payment): Payment
    {
        try {
            $snap = $this->midtrans->createTransaction($payment);
        } catch (Throwable $e) {
            Log::error('Gagal membuat transaksi Midtrans', [
                'payment' => $payment->payment_number,
                'error' => $e->getMessage(),
            ]);
            $payment->update(['status' => 'failed', 'failure_reason' => $e->getMessage()]);

            throw new RuntimeException('Gagal menghubungi Midtrans. Silakan coba beberapa saat lagi.', 0, $e);
        }

        $payment->update([
            'payment_url' => $snap['redirect_url'],
            'metadata' => array_merge($payment->metadata ?? [], [
                'snap_token' => $snap['token'] ?? null,
            ]),
        ]);

        return $payment;
    }
}
