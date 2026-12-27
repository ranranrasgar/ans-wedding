<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\InvitationOrder;
use App\Models\Payment;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorAvailability;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Integrasi Midtrans Snap lewat HTTP.
 * Dokumentasi: https://docs.midtrans.com/reference/snap-api
 */
class Midtrans
{
    public function isConfigured(): bool
    {
        return filled(config('services.midtrans.server_key'));
    }

    /**
     * Mode production otomatis saat APP_ENV=production, selain itu sandbox.
     * MIDTRANS_IS_PRODUCTION (bila diisi) memaksa mode tertentu.
     */
    public function isProduction(): bool
    {
        $forced = config('services.midtrans.is_production');

        if ($forced === null || $forced === '') {
            return app()->environment('production');
        }

        return filter_var($forced, FILTER_VALIDATE_BOOLEAN);
    }

    /** Membuat transaksi Snap untuk pembayaran tunggal maupun kolektif platform. */
    public function createTransaction(Payment $payment): array
    {
        if ($payment->isCollective()) {
            $owner = $payment->owner();
            abort_unless($owner, 422, 'Pemilik invoice pembayaran tidak ditemukan.');

            return $this->createSnapTransaction(
                $payment->payment_number,
                (int) $payment->amount,
                $owner,
                route('invoices.show', $payment->payment_number)
            );
        }

        $booking = $payment->booking;

        return $this->createSnapTransaction(
            $payment->payment_number,
            (int) $payment->amount,
            $booking->user,
            url('/booking/' . $booking->booking_number)
        );
    }

    /** Membuat transaksi Snap untuk aktivasi Layanan Undangan Digital & Subdomain. */
    public function createInvitationTransaction(InvitationOrder $order): array
    {
        return $this->createSnapTransaction(
            $order->order_number,
            (int) $order->amount,
            $order->user,
            url('/undangan-saya')
        );
    }

    private function createSnapTransaction(string $orderId, int $grossAmount, User $user, string $finishUrl): array
    {
        $response = $this->http()->post($this->snapUrl() . '/snap/v1/transactions', [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => array_filter([
                'first_name' => $user->full_name,
                'email' => $user->email,
                'phone' => $user->phone,
            ], fn ($v) => filled($v)),
            'callbacks' => [
                'finish' => $finishUrl,
            ],
        ]);

        if ($response->failed() || ! $response->json('redirect_url')) {
            throw new RuntimeException('Midtrans menolak transaksi: ' . $response->body());
        }

        return $response->json();
    }

    /** Status transaksi terbaru dari Midtrans (dipakai saat webhook tidak sampai, mis. di localhost). */
    public function status(string $orderId): array
    {
        return $this->http()->get($this->apiUrl() . '/v2/' . $orderId . '/status')->throw()->json();
    }

    public function isValidSignature(array $data): bool
    {
        if (! $this->isConfigured()) {
            return false;
        }

        foreach (['order_id', 'status_code', 'gross_amount', 'signature_key'] as $field) {
            if (! isset($data[$field]) || ! is_scalar($data[$field])) {
                return false;
            }
        }

        $expected = hash('sha512',
            $data['order_id'] . $data['status_code'] . $data['gross_amount'] . config('services.midtrans.server_key')
        );

        return hash_equals($expected, (string) $data['signature_key']);
    }

    /**
     * Menerapkan status transaksi Midtrans ke Payment dan Booking-nya.
     * Aman dipanggil berulang untuk notifikasi yang sama.
     */
    public function apply(Payment $payment, array $data): void
    {
        $status = $this->mapStatus($data['transaction_status'] ?? '', $data['fraud_status'] ?? null);
        $becamePaid = false;

        DB::transaction(function () use ($payment, $status, $data, &$becamePaid) {
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($payment->status === 'paid' || $status === $payment->status) {
                return;
            }

            $payment->update([
                'status' => $status,
                'external_transaction_id' => $data['transaction_id'] ?? $payment->external_transaction_id,
                'method' => $data['payment_type'] ?? $payment->method,
                'paid_at' => $status === 'paid' ? now() : null,
                'metadata' => array_merge($payment->metadata ?? [], ['last_notification' => $data]),
            ]);

            if ($status !== 'paid') {
                return;
            }

            $becamePaid = true;

            $allocations = $payment->allocations()->get();
            if ($allocations->isNotEmpty()) {
                $bookings = Booking::whereIn('id', $allocations->pluck('booking_id'))
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($allocations as $allocation) {
                    if ($booking = $bookings->get($allocation->booking_id)) {
                        $this->settleBooking($booking, (int) $allocation->amount, $payment);
                    }
                }

                return;
            }

            $booking = $payment->booking()->lockForUpdate()->firstOrFail();
            $this->settleBooking($booking, (int) $payment->amount, $payment);
        });

        if ($becamePaid) {
            app(NotificationHub::class)->paymentSucceeded($payment->fresh());
        }
    }

    /**
     * Mencatat dana yang masuk ke booking lalu mengonfirmasinya bila tanggal vendor masih tersedia.
     * Dana yang melebihi sisa tagihan tidak ditambahkan ke booking (agar saldo vendor tidak membengkak),
     * melainkan dicatat sebagai kelebihan bayar untuk direfund admin.
     */
    private function settleBooking(Booking $booking, int $amount, Payment $payment): void
    {
        $outstanding = max(0, (int) $booking->total_amount - (int) $booking->paid_amount);
        $applied = min($amount, $outstanding);
        $excess = $amount - $applied;

        $paid = (int) $booking->paid_amount + $applied;
        $remaining = max(0, (int) $booking->total_amount - $paid);

        $booking->update([
            'paid_amount' => $paid,
            'remaining_amount' => $remaining,
            // Persen komisi dikunci saat dana pertama masuk agar perubahan pengaturan tidak mengubah transaksi lama.
            'commission_rate' => $booking->commission_rate ?? ($applied > 0 ? app(VendorBalance::class)->commissionRate() : null),
            'payment_status' => $remaining <= 0 ? 'paid' : ($paid > 0 ? 'partially_paid' : $booking->payment_status),
        ]);

        if ($excess > 0) {
            $payment->update([
                'metadata' => array_merge($payment->metadata ?? [], [
                    'excess' => array_merge($payment->metadata['excess'] ?? [], [$booking->booking_number => $excess]),
                ]),
            ]);
            $this->note($booking, 'Kelebihan bayar Rp ' . number_format($excess, 0, ',', '.') . ' dari ' . $payment->payment_number
                . ' tidak ditambahkan ke tagihan. Perlu refund oleh admin.');
        }

        if (! in_array($booking->status, ['pending_payment', 'cancelled'], true) || $applied <= 0) {
            return;
        }

        // Kunci baris vendor agar dua pembayaran bersamaan tidak sama-sama mengambil kuota terakhir.
        Vendor::whereKey($booking->vendor_id)->lockForUpdate()->first();

        if (VendorAvailability::isVendorAvailable($booking->vendor_id, $booking->wedding_date->toDateString(), $booking->id)) {
            $note = $booking->status === 'cancelled'
                ? 'Pembayaran ' . $payment->payment_number . ' diterima setelah booking dibatalkan; booking diaktifkan kembali.'
                : 'Pembayaran ' . $payment->payment_number . ' diterima.';
            $booking->update(['cancelled_at' => null, 'cancellation_reason' => null]);
            $booking->transitionTo('confirmed', null, $note);

            return;
        }

        $this->note($booking, 'Pembayaran ' . $payment->payment_number . ' diterima, tetapi tanggal vendor sudah penuh. '
            . 'Admin perlu menghubungi customer untuk penjadwalan ulang atau refund.');
    }

    private function note(Booking $booking, string $note): void
    {
        $booking->histories()->create([
            'from_status' => $booking->status, 'to_status' => $booking->status, 'changed_by' => null, 'note' => $note,
        ]);
    }

    /**
     * Membatalkan transaksi yang masih pending di Midtrans.
     * Mengembalikan 'cancelled' bila berhasil dibatalkan, 'not_found' bila Snap belum pernah dibuka,
     * atau 'failed' bila Midtrans menolak (mis. transaksi sudah dibayar).
     */
    public function cancel(string $orderId): string
    {
        try {
            $response = $this->http()->post($this->apiUrl() . '/v2/' . $orderId . '/cancel');
        } catch (\Throwable) {
            return 'failed';
        }

        $code = (string) ($response->json('status_code') ?? $response->status());

        return match (true) {
            $code === '200' || $response->json('transaction_status') === 'cancel' => 'cancelled',
            $code === '404' => 'not_found',
            default => 'failed',
        };
    }

    /** Menerapkan status transaksi Midtrans pada order aktivasi Undangan Digital & Subdomain. */
    public function applyInvitationOrder(InvitationOrder $order, array $data): void
    {
        $status = $this->mapStatus($data['transaction_status'] ?? '', $data['fraud_status'] ?? null);
        $becamePaid = false;

        DB::transaction(function () use ($order, $status, $data, &$becamePaid) {
            $order = InvitationOrder::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($order->status === 'paid' || $status === $order->status) {
                return;
            }

            $order->update([
                'status' => $status,
                'external_transaction_id' => $data['transaction_id'] ?? $order->external_transaction_id,
                'method' => $data['payment_type'] ?? $order->method,
                'paid_at' => $status === 'paid' ? now() : null,
                'metadata' => array_merge($order->metadata ?? [], ['last_notification' => $data]),
            ]);

            if ($status === 'paid' && $order->invitation) {
                $order->invitation->update(['is_published' => true]);
                $becamePaid = true;
            }
        });

        if ($becamePaid && $order->fresh()->invitation) {
            app(NotificationHub::class)->invitationActivated($order->fresh()->invitation, $order->fresh());
        }
    }

    private function mapStatus(string $transactionStatus, ?string $fraudStatus): string
    {
        return match ($transactionStatus) {
            'capture' => $fraudStatus === 'accept' || $fraudStatus === null ? 'paid' : 'pending',
            'settlement' => 'paid',
            'deny', 'failure' => 'failed',
            'cancel' => 'cancelled',
            'expire' => 'expired',
            default => 'pending',
        };
    }

    private function http()
    {
        return Http::withBasicAuth((string) config('services.midtrans.server_key'), '')
            ->acceptJson()
            ->asJson()
            ->timeout(15);
    }

    private function snapUrl(): string
    {
        return $this->isProduction() ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com';
    }

    private function apiUrl(): string
    {
        return $this->isProduction() ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';
    }
}
