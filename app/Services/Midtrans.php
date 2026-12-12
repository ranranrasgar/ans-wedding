<?php

namespace App\Services;

use App\Models\Payment;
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

    /** Membuat transaksi Snap, mengembalikan ['token' => ..., 'redirect_url' => ...]. */
    public function createTransaction(Payment $payment): array
    {
        $booking = $payment->booking;
        $user = $booking->user;

        $response = $this->http()->post($this->snapUrl() . '/snap/v1/transactions', [
            'transaction_details' => [
                'order_id' => $payment->payment_number,
                'gross_amount' => (int) $payment->amount,
            ],
            'customer_details' => [
                'first_name' => $user->full_name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
            'callbacks' => [
                'finish' => url('/booking/' . $booking->booking_number),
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
        $expected = hash('sha512',
            ($data['order_id'] ?? '') . ($data['status_code'] ?? '') . ($data['gross_amount'] ?? '') . config('services.midtrans.server_key')
        );

        return hash_equals($expected, (string) ($data['signature_key'] ?? ''));
    }

    /**
     * Menerapkan status transaksi Midtrans ke Payment dan Booking-nya.
     * Aman dipanggil berulang untuk notifikasi yang sama.
     */
    public function apply(Payment $payment, array $data): void
    {
        $status = $this->mapStatus($data['transaction_status'] ?? '', $data['fraud_status'] ?? null);

        DB::transaction(function () use ($payment, $status, $data) {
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

            $booking = $payment->booking()->lockForUpdate()->firstOrFail();
            $paid = $booking->paid_amount + $payment->amount;
            $remaining = max(0, $booking->total_amount - $paid);

            $booking->update([
                'paid_amount' => $paid,
                'remaining_amount' => $remaining,
                'payment_status' => $remaining <= 0 ? 'paid' : 'partially_paid',
            ]);

            if ($booking->status === 'pending_payment') {
                $booking->transitionTo('confirmed', null, 'Pembayaran ' . $payment->payment_number . ' diterima.');
            }
        });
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
