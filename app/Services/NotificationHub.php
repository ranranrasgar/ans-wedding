<?php

namespace App\Services;

use App\Jobs\DeliverExternalNotificationJob;
use App\Models\Booking;
use App\Models\Invitation;
use App\Models\InvitationOrder;
use App\Models\InvitationRsvp;
use App\Models\NotificationLog;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorPayout;
use App\Notifications\PlatformNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Pusat orkestrasi seluruh notifikasi platform (In-App, Email SMTP, & WhatsApp Gateway).
 */
class NotificationHub
{
    private const RSVP_GATEWAY_COOLDOWN_MINUTES = 15;

    public function __construct(private WhatsAppGateway $whatsapp)
    {
    }

    public function bookingCreated(Booking $booking): void
    {
        $booking->loadMissing(['user', 'vendor.user', 'weddingProfile']);

        $rp = fn (int|float $n) => 'Rp ' . number_format($n, 0, ',', '.');
        $dateLabel = $booking->wedding_date?->translatedFormat('d M Y') ?? '-';
        $vendorName = $booking->vendor?->name ?? 'Vendor Ans Wedding';
        $customerName = $booking->user?->full_name ?: 'Calon Pengantin';

        $this->sendToUser(
            user: $booking->user,
            eventKey: 'booking.created.customer',
            title: "Pesanan #{$booking->booking_number} Berhasil Dibuat",
            message: "Halo {$customerName},\nPesanan Anda dengan {$vendorName} untuk tanggal {$dateLabel} telah tercatat.\n"
                . "Total Tagihan: {$rp($booking->total_amount)}\nDP Awal (30%): {$rp($booking->dp_amount)}\n\n"
                . 'Silakan selesaikan pembayaran DP agar tanggal acara Anda segera terkunci.',
            actionUrl: url('/booking/' . $booking->booking_number),
            options: [
                'icon' => 'receipt_long',
                'action_label' => 'Lihat & Bayar DP',
                'context' => ['booking_id' => $booking->id],
            ],
        );

        $vendorUser = $booking->vendor?->user;
        $this->sendToUser(
            user: $vendorUser,
            eventKey: 'booking.created.vendor',
            title: "Pesanan Baru #{$booking->booking_number}",
            message: "Halo {$vendorName},\nAda pesanan baru masuk dari {$customerName} untuk tanggal {$dateLabel} ({$booking->guest_count} tamu).\n"
                . "Total: {$rp($booking->total_amount)} (Status saat ini: Menunggu DP Customer).",
            actionUrl: url('/mitra/booking/' . $booking->booking_number),
            options: [
                'icon' => 'event_available',
                'email' => $booking->vendor?->email ?: $vendorUser?->email,
                'phone' => $booking->vendor?->phone ?: $vendorUser?->phone,
                'action_label' => 'Detail Pesanan',
                'context' => ['booking_id' => $booking->id, 'vendor_id' => $booking->vendor_id],
            ],
        );
    }

    public function paymentSucceeded(Payment $payment): void
    {
        $payment->loadMissing(['user', 'booking.vendor.user', 'allocations.booking.vendor.user']);

        $rp = fn (int|float $n) => 'Rp ' . number_format($n, 0, ',', '.');
        $siteName = Setting::value('site_name', 'Ans Wedding') ?: 'Ans Wedding';

        if ($payment->isCollective()) {
            $customer = $payment->owner();
            $allocations = $payment->allocations;
            $lines = $allocations->map(function ($alloc) use ($rp) {
                $b = $alloc->booking;
                $v = $b?->vendor?->name ?? 'Vendor';

                return "- {$b?->booking_number} ({$v}): {$rp($alloc->amount)}";
            })->implode("\n");

            $this->sendToUser(
                user: $customer,
                eventKey: 'payment.collective_paid.customer',
                title: "Pembayaran Invoice #{$payment->payment_number} Berhasil",
                message: "Terima kasih! Pembayaran kolektif Anda sebesar {$rp($payment->amount)} telah diterima.\n\nRincian:\n{$lines}",
                actionUrl: url('/invoice/' . $payment->payment_number),
                options: [
                    'icon' => 'verified',
                    'action_label' => 'Lihat Invoice',
                    'context' => ['payment_id' => $payment->id],
                ],
            );

            foreach ($allocations as $alloc) {
                if (! ($booking = $alloc->booking)) {
                    continue;
                }
                $this->notifyVendorOnBookingPayment($booking, $payment, (int) $alloc->amount);
            }

            $this->notifyAdmins(
                eventKey: 'payment.collective_paid.admin',
                title: "Pembayaran Kolektif Masuk #{$payment->payment_number}",
                message: "Pembayaran kolektif dari {$customer?->full_name} sebesar {$rp($payment->amount)} untuk {$allocations->count()} booking telah lunas.",
                actionUrl: url('/admin/finance'),
                options: [
                    'icon' => 'payments',
                    'context' => ['payment_id' => $payment->id],
                ],
            );

            return;
        }

        $booking = $payment->booking;
        if (! $booking) {
            return;
        }

        $customer = $booking->user;
        $statusWord = $booking->remaining_amount <= 0 ? 'LUNAS' : 'DP Terkonfirmasi (Sisa ' . $rp($booking->remaining_amount) . ')';

        $this->sendToUser(
            user: $customer,
            eventKey: 'payment.booking_paid.customer',
            title: "Pembayaran #{$booking->booking_number} Diterima",
            message: "Pembayaran sebesar {$rp($payment->amount)} ({$payment->payment_number}) untuk {$booking->vendor?->name} berhasil dikonfirmasi.\n"
                . "Status tagihan: {$statusWord}.",
            actionUrl: url('/booking/' . $booking->booking_number),
            options: [
                'icon' => 'check_circle',
                'action_label' => 'Buka Detail Booking',
                'context' => ['booking_id' => $booking->id, 'payment_id' => $payment->id],
            ],
        );

        $this->notifyVendorOnBookingPayment($booking, $payment, (int) $payment->amount);

        $this->notifyAdmins(
            eventKey: 'payment.booking_paid.admin',
            title: "Dana Masuk #{$payment->payment_number}",
            message: "Pembayaran booking #{$booking->booking_number} ({$booking->vendor?->name}) sebesar {$rp($payment->amount)} telah diterima via {$siteName}.",
            actionUrl: url('/admin/bookings/' . $booking->booking_number),
            options: [
                'icon' => 'payments',
                'context' => ['booking_id' => $booking->id, 'payment_id' => $payment->id],
            ],
        );
    }

    public function bookingStatusChanged(Booking $booking, string $toStatus, ?string $note = null): void
    {
        $booking->loadMissing(['user', 'vendor.user']);
        $vendorName = $booking->vendor?->name ?? 'Vendor';

        if ($toStatus === 'in_preparation') {
            $this->sendToUser(
                user: $booking->user,
                eventKey: 'booking.in_preparation',
                title: "Vendor Mulai Persiapan #{$booking->booking_number}",
                message: "{$vendorName} telah menandai pesanan Anda untuk tanggal " . ($booking->wedding_date?->translatedFormat('d M Y') ?? '-') . " sedang dalam tahap persiapan."
                    . ($note ? "\nCatatan vendor: {$note}" : ''),
                actionUrl: url('/booking/' . $booking->booking_number),
                options: ['icon' => 'pending_actions', 'context' => ['booking_id' => $booking->id]],
            );

            return;
        }

        if ($toStatus === 'completed') {
            $this->sendToUser(
                user: $booking->user,
                eventKey: 'booking.completed',
                title: "Pesanan Selesai #{$booking->booking_number}",
                message: "Selamat! Layanan dari {$vendorName} telah ditandai selesai. Bagikan pengalaman Anda dengan menulis ulasan untuk membantu pasangan lain.",
                actionUrl: url('/booking/' . $booking->booking_number),
                options: ['icon' => 'rate_review', 'action_label' => 'Tulis Ulasan', 'context' => ['booking_id' => $booking->id]],
            );

            return;
        }

        if (in_array($toStatus, ['cancelled', 'refunded'], true)) {
            $reasonLine = ($note ? "\nAlasan: {$note}" : '')
                . ($booking->refunded_amount > 0 ? "\nDana dikembalikan: Rp " . number_format($booking->refunded_amount, 0, ',', '.') : '');
            $this->sendToUser(
                user: $booking->user,
                eventKey: 'booking.cancelled.customer',
                title: "Pesanan #{$booking->booking_number} Dibatalkan",
                message: "Pesanan Anda dengan {$vendorName} telah dibatalkan.{$reasonLine}",
                actionUrl: url('/booking/' . $booking->booking_number),
                options: ['icon' => 'cancel', 'context' => ['booking_id' => $booking->id]],
            );

            $vendorUser = $booking->vendor?->user;
            $this->sendToUser(
                user: $vendorUser,
                eventKey: 'booking.cancelled.vendor',
                title: "Pesanan #{$booking->booking_number} Dibatalkan",
                message: "Pesanan dari {$booking->user?->full_name} untuk tanggal " . ($booking->wedding_date?->translatedFormat('d M Y') ?? '-') . " telah dibatalkan.{$reasonLine}",
                actionUrl: url('/mitra/booking/' . $booking->booking_number),
                options: [
                    'icon' => 'cancel',
                    'email' => $booking->vendor?->email ?: $vendorUser?->email,
                    'phone' => $booking->vendor?->phone ?: $vendorUser?->phone,
                    'context' => ['booking_id' => $booking->id, 'vendor_id' => $booking->vendor_id],
                ],
            );
        }
    }

    public function invitationActivated(Invitation $invitation, ?InvitationOrder $order = null): void
    {
        $invitation->loadMissing('user');
        $rp = fn (int|float $n) => 'Rp ' . number_format($n, 0, ',', '.');

        $this->sendToUser(
            user: $invitation->user,
            eventKey: 'invitation.activated.customer',
            title: 'Undangan Digital & Subdomain Aktif!',
            message: "Selamat! Undangan digital serta subdomain pribadi Anda kini aktif dan siap dibagikan ke tamu:\n{$invitation->subdomainUrl()}",
            actionUrl: url('/undangan-saya'),
            options: [
                'icon' => 'mail',
                'action_label' => 'Kelola Undangan',
                'context' => ['invitation_id' => $invitation->id],
            ],
        );

        if ($order) {
            $this->notifyAdmins(
                eventKey: 'invitation.order_paid.admin',
                title: "Aktivasi Undangan Pro #{$order->order_number}",
                message: "{$invitation->user?->full_name} telah melunasi aktivasi undangan digital ({$invitation->subdomain}.answedding.com) sebesar {$rp($order->amount)}.",
                actionUrl: url('/admin/clients/' . $invitation->user_id),
                options: ['icon' => 'auto_awesome', 'context' => ['invitation_id' => $invitation->id]],
            );
        }
    }

    public function invitationRsvpSubmitted(Invitation $invitation, InvitationRsvp $rsvp): void
    {
        $invitation->loadMissing('user');
        if (! $invitation->user) {
            return;
        }

        $quote = filled($rsvp->message) ? "\nUcapan: \"{$rsvp->message}\"" : '';
        $title = "RSVP Baru: {$rsvp->guest_name} ({$rsvp->attendanceLabel()})";
        $message = "{$rsvp->guest_name} mengisi konfirmasi kehadiran ({$rsvp->attendanceLabel()}, {$rsvp->guest_count} orang).{$quote}";

        // In-App selalu dikirim instan setiap ada RSVP masuk.
        $channels = ['in_app'];

        $shouldSendExternal = DB::transaction(function () use ($invitation) {
            $locked = Invitation::whereKey($invitation->id)->lockForUpdate()->first();
            if (! $locked || ! $locked->notify_rsvp_via_gateway) {
                return false;
            }

            if ($locked->last_rsvp_gateway_notified_at && $locked->last_rsvp_gateway_notified_at->gt(now()->subMinutes(self::RSVP_GATEWAY_COOLDOWN_MINUTES))) {
                return false;
            }

            $locked->forceFill(['last_rsvp_gateway_notified_at' => now()])->saveQuietly();

            return true;
        });

        if ($shouldSendExternal) {
            $channels[] = 'email';
            $channels[] = 'whatsapp';
        }

        $this->sendToUser(
            user: $invitation->user,
            eventKey: 'invitation.rsvp_received',
            title: $title,
            message: $message,
            actionUrl: url('/undangan-saya#rsvp'),
            options: [
                'channels' => $channels,
                'icon' => 'mark_email_read',
                'action_label' => 'Lihat Buku Tamu',
                'context' => ['invitation_id' => $invitation->id, 'rsvp_id' => $rsvp->id],
            ],
        );
    }

    public function vendorRegistered(Vendor $vendor): void
    {
        $vendor->loadMissing('user');

        $this->notifyAdmins(
            eventKey: 'vendor.registered.admin',
            title: "Pendaftaran Vendor Baru: {$vendor->name}",
            message: "Vendor baru \"{$vendor->name}\" ({$vendor->city}) oleh {$vendor->user?->full_name} mendaftar dan menunggu peninjauan verifikasi.",
            actionUrl: url('/admin/vendors/' . $vendor->id),
            options: [
                'icon' => 'storefront',
                'action_label' => 'Tinjau Vendor',
                'context' => ['vendor_id' => $vendor->id],
            ],
        );
    }

    public function vendorVerificationUpdated(Vendor $vendor): void
    {
        $vendor->loadMissing('user');
        if (! $vendor->user) {
            return;
        }

        $labels = [
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak',
            'pending' => 'Menunggu Tinjauan',
        ];
        $label = $labels[$vendor->verification_status] ?? $vendor->verification_status;

        $body = match ($vendor->verification_status) {
            'verified' => "Selamat! Akun vendor \"{$vendor->name}\" telah diverifikasi oleh Admin dan kini menampilkan lencana Terverifikasi di katalog.",
            'rejected' => "Pengajuan verifikasi vendor \"{$vendor->name}\" saat ini ditolak. Silakan lengkapi profil usaha dan hubungi Admin jika diperlukan.",
            default => "Status verifikasi akun vendor \"{$vendor->name}\" diperbarui menjadi: {$label}.",
        };

        $this->sendToUser(
            user: $vendor->user,
            eventKey: 'vendor.verification_updated',
            title: "Verifikasi Vendor: {$label}",
            message: $body,
            actionUrl: url('/mitra'),
            options: [
                'icon' => 'verified',
                'email' => $vendor->email ?: $vendor->user->email,
                'phone' => $vendor->phone ?: $vendor->user->phone,
                'action_label' => 'Buka Portal Vendor',
                'context' => ['vendor_id' => $vendor->id],
            ],
        );
    }

    public function payoutRequested(VendorPayout $payout): void
    {
        $payout->loadMissing('vendor');
        $rp = fn (int|float $n) => 'Rp ' . number_format($n, 0, ',', '.');
        $bank = $payout->bank_snapshot ?? [];
        $bankLine = trim(($bank['bank_name'] ?? '') . ' ' . ($bank['account_number'] ?? ''));

        $this->notifyAdmins(
            eventKey: 'payout.requested.admin',
            title: "Pengajuan Pencairan Dana #{$payout->payout_number}",
            message: "Vendor {$payout->vendor?->name} mengajukan pencairan sebesar {$rp($payout->amount)}" . ($bankLine ? " ke {$bankLine}." : '.'),
            actionUrl: url('/admin/payouts'),
            options: [
                'icon' => 'payments',
                'action_label' => 'Proses Pencairan',
                'context' => ['payout_id' => $payout->id, 'vendor_id' => $payout->vendor_id],
            ],
        );
    }

    public function payoutStatusUpdated(VendorPayout $payout): void
    {
        $payout->loadMissing('vendor.user');
        $vendor = $payout->vendor;
        $user = $vendor?->user;
        $rp = fn (int|float $n) => 'Rp ' . number_format($n, 0, ',', '.');

        $notes = filled($payout->transfer_reference) ? "\nReferensi Transfer: {$payout->transfer_reference}" : '';
        $notes .= filled($payout->admin_notes) ? "\nCatatan Admin: {$payout->admin_notes}" : '';

        $this->sendToUser(
            user: $user,
            eventKey: 'payout.status_updated.vendor',
            title: "Pencairan Dana #{$payout->payout_number}: {$payout->statusLabel()}",
            message: "Status pencairan dana sebesar {$rp($payout->amount)} untuk {$vendor?->name} telah diperbarui menjadi {$payout->statusLabel()}.{$notes}",
            actionUrl: url('/mitra/pencairan'),
            options: [
                'icon' => 'account_balance_wallet',
                'email' => $vendor?->email ?: $user?->email,
                'phone' => $vendor?->phone ?: $user?->phone,
                'action_label' => 'Lihat Pencairan',
                'context' => ['payout_id' => $payout->id, 'vendor_id' => $payout->vendor_id],
            ],
        );
    }

    public function reviewPublished(Review $review): void
    {
        $review->loadMissing(['vendor.user', 'user']);
        $vendor = $review->vendor;
        if (! $vendor) {
            return;
        }

        $this->sendToUser(
            user: $vendor->user,
            eventKey: 'review.published.vendor',
            title: "Ulasan Baru ({$review->rating}/5) untuk {$vendor->name}",
            message: ($review->user?->full_name ?: 'Customer') . " memberikan rating {$review->rating}/5 bintang."
                . (filled($review->comment) ? "\n\"{$review->comment}\"" : ''),
            actionUrl: url('/vendor/' . $vendor->slug),
            options: [
                'icon' => 'star',
                'email' => $vendor->email ?: $vendor->user?->email,
                'phone' => $vendor->phone ?: $vendor->user?->phone,
                'context' => ['review_id' => $review->id, 'vendor_id' => $vendor->id],
            ],
        );
    }

    public function unpaidBookingReminder(Booking $booking, int $hoursLeft): void
    {
        $booking->loadMissing(['user', 'vendor']);
        $rp = fn (int|float $n) => 'Rp ' . number_format($n, 0, ',', '.');
        $timeNote = $hoursLeft > 1 ? "sekitar {$hoursLeft} jam lagi" : 'sebentar lagi';

        $this->sendToUser(
            user: $booking->user,
            eventKey: 'reminder.unpaid_dp.customer',
            title: "Pengingat Pembayaran DP #{$booking->booking_number}",
            message: "Halo {$booking->user?->full_name},\nPesanan Anda dengan {$booking->vendor?->name} untuk tanggal "
                . ($booking->wedding_date?->translatedFormat('d M Y') ?? '-')
                . " menunggu pembayaran DP ({$rp($booking->dp_amount)}) dan akan kedaluwarsa otomatis {$timeNote}.",
            actionUrl: url('/booking/' . $booking->booking_number),
            options: [
                'icon' => 'schedule',
                'action_label' => 'Bayar DP Sekarang',
                'context' => ['booking_id' => $booking->id],
            ],
        );
    }

    public function weddingCountdownReminder(Booking $booking, int $daysBefore): void
    {
        $booking->loadMissing(['user', 'vendor.user']);
        $label = $daysBefore === 1 ? 'H-1 (Besok)' : "H-{$daysBefore}";
        $dateLabel = $booking->wedding_date?->translatedFormat('l, d F Y') ?? '-';
        $vendorName = $booking->vendor?->name ?? 'Vendor';

        $this->sendToUser(
            user: $booking->user,
            eventKey: "reminder.wedding_h{$daysBefore}.customer",
            title: "Pengingat {$label} Pernikahan Anda",
            message: "Hari bahagia bersama {$vendorName} tinggal {$daysBefore} hari lagi ({$dateLabel}). "
                . ($booking->remaining_amount > 0
                    ? 'Jangan lupa masih ada sisa tagihan Rp ' . number_format($booking->remaining_amount, 0, ',', '.') . ' yang dapat dilunasi dari halaman booking.'
                    : 'Semua tagihan pesanan Anda sudah lunas. Selamat mempersiapkan hari spesial!'),
            actionUrl: url('/booking/' . $booking->booking_number),
            options: [
                'icon' => 'favorite',
                'action_label' => 'Lihat Detail Booking',
                'context' => ['booking_id' => $booking->id],
            ],
        );

        $vendorUser = $booking->vendor?->user;
        $this->sendToUser(
            user: $vendorUser,
            eventKey: "reminder.wedding_h{$daysBefore}.vendor",
            title: "Pengingat Jadwal {$label}: #{$booking->booking_number}",
            message: "Jadwal layanan untuk {$booking->user?->full_name} tinggal {$daysBefore} hari lagi ({$dateLabel}, {$booking->guest_count} tamu).",
            actionUrl: url('/mitra/booking/' . $booking->booking_number),
            options: [
                'icon' => 'event',
                'email' => $booking->vendor?->email ?: $vendorUser?->email,
                'phone' => $booking->vendor?->phone ?: $vendorUser?->phone,
                'action_label' => 'Detail Jadwal',
                'context' => ['booking_id' => $booking->id, 'vendor_id' => $booking->vendor_id],
            ],
        );
    }

    /** Mengirim ulang log Email / WA yang gagal atau sempat dilewati. */
    public function retryLog(NotificationLog $log): void
    {
        if (! in_array($log->channel, ['email', 'whatsapp'], true)) {
            return;
        }

        $log->update([
            'status' => 'queued',
            'error_message' => null,
        ]);

        DeliverExternalNotificationJob::dispatch($log->id);
    }

    /** Mengirim notifikasi uji langsung (Email / WA) dari Pengaturan Admin untuk verifikasi konfigurasi. */
    public function sendTest(string $channel, string $recipient, ?User $admin = null): NotificationLog
    {
        $siteName = Setting::value('site_name', 'Ans Wedding') ?: 'Ans Wedding';
        $log = NotificationLog::create([
            'user_id' => $admin?->id,
            'event_key' => 'admin.test_delivery',
            'channel' => $channel,
            'driver' => $channel === 'email' ? (string) config('mail.default', 'smtp') : $this->whatsapp->driver(),
            'recipient' => $recipient,
            'title' => "Tes Koneksi Notifikasi {$siteName}",
            'message' => "Halo Admin,\nIni adalah pesan uji otomatis dari {$siteName} pada " . now()->format('d/m/Y H:i') . " WIB. Konfigurasi {$channel} Anda berjalan dengan baik.",
            'action_url' => url('/admin/settings/general'),
            'context' => ['action_label' => 'Buka Pengaturan'],
            'status' => 'queued',
        ]);

        DeliverExternalNotificationJob::dispatchSync($log->id);

        return $log->fresh();
    }

    /** @param array{channels?: list<string>, icon?: string, email?: ?string, phone?: ?string, action_label?: string, context?: array<string, mixed>} $options */
    public function sendToUser(?User $user, string $eventKey, string $title, string $message, ?string $actionUrl = null, array $options = []): void
    {
        $channels = $options['channels'] ?? ['in_app', 'email', 'whatsapp'];
        $icon = $options['icon'] ?? 'notifications';
        $context = array_merge([
            'event_key' => $eventKey,
            'action_label' => $options['action_label'] ?? 'Buka Detail',
        ], $options['context'] ?? []);

        if ($user && in_array('in_app', $channels, true)) {
            $user->notifyNow(new PlatformNotification($eventKey, $title, $message, $actionUrl, $icon, $context));
        }

        if (in_array('email', $channels, true)) {
            $email = $options['email'] ?? $user?->email;
            $this->queueExternal($user?->id, $eventKey, 'email', $email, $title, $message, $actionUrl, $context);
        }

        if (in_array('whatsapp', $channels, true)) {
            $phone = $options['phone'] ?? $user?->phone;
            $this->queueExternal($user?->id, $eventKey, 'whatsapp', $phone, $title, $message, $actionUrl, $context);
        }
    }

    /** @param array{icon?: string, action_label?: string, context?: array<string, mixed>} $options */
    public function notifyAdmins(string $eventKey, string $title, string $message, ?string $actionUrl = null, array $options = []): void
    {
        $icon = $options['icon'] ?? 'notifications';
        $context = array_merge([
            'event_key' => $eventKey,
            'action_label' => $options['action_label'] ?? 'Buka Panel Admin',
        ], $options['context'] ?? []);

        $admins = User::where('status', 'active')
            ->whereHas('roles', fn ($q) => $q->where('name', 'admin'))
            ->get();

        foreach ($admins as $admin) {
            $admin->notifyNow(new PlatformNotification($eventKey, $title, $message, $actionUrl, $icon, $context));
        }

        $contactEmail = trim((string) (Setting::value('contact_email') ?? '')) ?: ($admins->first()?->email ?? null);
        $this->queueExternal($admins->first()?->id, $eventKey, 'email', $contactEmail, $title, $message, $actionUrl, $context);

        $contactPhone = trim((string) (Setting::value('contact_phone') ?? '')) ?: null;
        $this->queueExternal($admins->first()?->id, $eventKey, 'whatsapp', $contactPhone, $title, $message, $actionUrl, $context);
    }

    private function notifyVendorOnBookingPayment(Booking $booking, Payment $payment, int $portionAmount): void
    {
        $vendorUser = $booking->vendor?->user;
        $rp = fn (int|float $n) => 'Rp ' . number_format($n, 0, ',', '.');

        $this->sendToUser(
            user: $vendorUser,
            eventKey: 'payment.booking_paid.vendor',
            title: "Pembayaran Masuk #{$booking->booking_number}",
            message: "Customer {$booking->user?->full_name} telah membayar {$rp($portionAmount)} (Invoice {$payment->payment_number}).\n"
                . "Total masuk booking ini: {$rp($booking->paid_amount)} dari {$rp($booking->total_amount)} (Status: {$booking->statusLabel()}).",
            actionUrl: url('/mitra/booking/' . $booking->booking_number),
            options: [
                'icon' => 'payments',
                'email' => $booking->vendor?->email ?: $vendorUser?->email,
                'phone' => $booking->vendor?->phone ?: $vendorUser?->phone,
                'action_label' => 'Buka Pesanan',
                'context' => ['booking_id' => $booking->id, 'payment_id' => $payment->id, 'vendor_id' => $booking->vendor_id],
            ],
        );
    }

    /** @param array<string, mixed> $context */
    private function queueExternal(?string $userId, string $eventKey, string $channel, ?string $recipient, string $title, string $message, ?string $actionUrl, array $context): void
    {
        $driver = $channel === 'email'
            ? (string) config('mail.default', 'smtp')
            : $this->whatsapp->driver();

        $normalized = $channel === 'whatsapp'
            ? WhatsAppGateway::normalizePhone($recipient)
            : (filter_var((string) $recipient, FILTER_VALIDATE_EMAIL) ? (string) $recipient : null);

        $skipReason = match (true) {
            $channel === 'email' && ! $normalized => 'Alamat email penerima belum diisi atau tidak valid.',
            $channel === 'whatsapp' && ! $this->whatsapp->isEnabled() => 'WA Gateway belum diaktifkan di Pengaturan Admin.',
            $channel === 'whatsapp' && ! $this->whatsapp->isConfigured() => 'Konfigurasi endpoint/API key WA Gateway belum lengkap.',
            $channel === 'whatsapp' && ! $normalized => 'Nomor WhatsApp penerima tidak tersedia.',
            default => null,
        };

        $log = NotificationLog::create([
            'user_id' => $userId,
            'event_key' => $eventKey,
            'channel' => $channel,
            'driver' => $driver,
            'recipient' => $normalized ?: ($recipient ? Str::limit($recipient, 250) : null),
            'title' => Str::limit($title, 200),
            'message' => $message,
            'action_url' => $actionUrl,
            'context' => $context,
            'status' => $skipReason ? 'skipped' : 'queued',
            'error_message' => $skipReason,
        ]);

        if (! $skipReason) {
            DeliverExternalNotificationJob::dispatch($log->id);
        }
    }
}
