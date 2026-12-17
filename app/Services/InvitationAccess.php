<?php

namespace App\Services;

use App\Models\Invitation;
use App\Models\Setting;
use App\Models\User;

/**
 * Kebijakan akses layanan Surat Undangan Digital, Galeri Album, dan Subdomain Custom
 * berdasarkan pengaturan Admin (free / client_only / paid).
 */
class InvitationAccess
{
    public const BILLING_MODES = [
        'free' => 'Gratis untuk Semua Member (Undangan & Subdomain Aktif)',
        'client_only' => 'Khusus Klien Pembayaran (Aktif Otomatis setelah Bayar DP / Lunas Booking)',
        'paid' => 'Berbayar / Add-on via Midtrans (Bisa Sekaligus Gratis untuk Klien Booking)',
    ];

    public function billingMode(): string
    {
        $mode = (string) Setting::value('invitation_billing_mode', 'client_only');

        return array_key_exists($mode, self::BILLING_MODES) ? $mode : 'client_only';
    }

    public function price(): int
    {
        return max(0, (int) Setting::value('invitation_price', '149000'));
    }

    public function freeForBookingClient(): bool
    {
        return filter_var(Setting::value('invitation_free_for_booking_client', '1'), FILTER_VALIDATE_BOOLEAN);
    }

    public function hasPaidBooking(User $user): bool
    {
        return $user->bookings()->where('paid_amount', '>', 0)->exists();
    }

    public function hasPaidOrder(User $user): bool
    {
        return $user->invitationOrders()->where('status', 'paid')->exists();
    }

    public function canPublish(User $user, ?Invitation $invitation = null): bool
    {
        if ($invitation?->admin_complimentary) {
            return true;
        }

        return match ($this->billingMode()) {
            'free' => true,
            'client_only' => $this->hasPaidBooking($user) || $this->hasPaidOrder($user),
            'paid' => $this->hasPaidOrder($user) || ($this->freeForBookingClient() && $this->hasPaidBooking($user)),
        };
    }

    /**
     * Template Pro (desain Kala) hanya untuk pengguna Pro (sudah membayar add-on Undangan Digital)
     * atau klien yang sudah memesan minimal 1 paket, apa pun mode gratis di pengaturan Admin.
     */
    public function canUseProTemplates(User $user, ?Invitation $invitation = null): bool
    {
        return (bool) $invitation?->admin_complimentary
            || $user->hasRole('admin')
            || $this->hasPaidOrder($user)
            || $this->hasPaidBooking($user);
    }

    /** Teks penawaran publik (menu, beranda, halaman /undangan-digital) mengikuti mode di pengaturan Admin. */
    public function publicOffer(): array
    {
        $price = 'Rp ' . number_format($this->price(), 0, ',', '.');

        return match ($this->billingMode()) {
            'free' => [
                'is_free' => true,
                'badge' => 'Gratis',
                'headline' => 'Gratis untuk semua member',
                'detail' => 'Daftar akun, pilih template, dan bagikan undangan lengkap dengan subdomain pribadi tanpa biaya.',
            ],
            'client_only' => [
                'is_free' => false,
                'badge' => 'Gratis untuk klien',
                'headline' => 'Gratis untuk klien Ans Wedding',
                'detail' => 'Rancang undangan sekarang tanpa biaya. Link publik & subdomain aktif otomatis setelah Anda memesan minimal 1 paket (bayar DP).',
            ],
            default => [
                'is_free' => false,
                'badge' => $price,
                'headline' => 'Aktifkan cukup ' . $price,
                'detail' => 'Rancang undangan sekarang tanpa biaya, lalu aktifkan link publik & subdomain dengan sekali bayar ' . $price
                    . ($this->freeForBookingClient() ? ', atau gratis otomatis setelah memesan minimal 1 paket.' : '.'),
            ],
        };
    }

    /** Ringkasan status untuk tampilan dashboard & builder undangan klien. */
    public function statusSummary(User $user, ?Invitation $invitation = null): array
    {
        $mode = $this->billingMode();
        $unlocked = $this->canPublish($user, $invitation);
        $paidBooking = $this->hasPaidBooking($user);
        $paidOrder = $this->hasPaidOrder($user);
        $price = $this->price();

        $reason = match (true) {
            $invitation?->admin_complimentary => 'Aktif penuh (Akses diberikan oleh Admin).',
            $mode === 'free' => 'Gratis untuk semua member terdaftar (Undangan & Subdomain aktif).',
            $paidOrder => 'Aktif permanen (Pembayaran paket Undangan Digital lunas).',
            $paidBooking && ($mode === 'client_only' || $this->freeForBookingClient()) => 'Aktif otomatis karena Anda sudah menjadi klien (pembayaran booking terverifikasi).',
            $mode === 'client_only' => 'Subdomain custom aktif otomatis setelah Anda menyelesaikan pembayaran DP/pelunasan minimal 1 booking.',
            default => 'Aktifkan subdomain custom dengan membayar Rp ' . number_format($price, 0, ',', '.') . ' via Midtrans'
                . ($this->freeForBookingClient() ? ' (atau gratis otomatis setelah bayar DP booking vendor).' : '.'),
        };

        return [
            'mode' => $mode,
            'price' => $price,
            'unlocked' => $unlocked,
            'can_pay_addon' => ! $unlocked && $price > 0 && in_array($mode, ['paid', 'client_only'], true),
            'reason' => $reason,
        ];
    }
}
