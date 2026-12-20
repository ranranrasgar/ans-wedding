<?php

namespace App\Jobs;

use App\Mail\PlatformAlertMail;
use App\Models\NotificationLog;
use App\Services\WhatsAppGateway;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Jobs\SyncJob;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

/**
 * Mengirim satu notifikasi eksternal (Email SMTP atau WhatsApp Gateway) secara asinkron
 * dengan pencatatan status lengkap dan retry otomatis saat terjadi kegagalan jaringan.
 */
class DeliverExternalNotificationJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /** @return list<int> */
    public function backoff(): array
    {
        return [30, 120];
    }

    public function __construct(public string $logId)
    {
    }

    public function handle(WhatsAppGateway $whatsapp): void
    {
        $log = NotificationLog::find($this->logId);
        if (! $log || $log->status === 'sent') {
            return;
        }

        $log->increment('attempts');

        if ($log->channel === 'email') {
            $this->deliverEmail($log);

            return;
        }

        if ($log->channel === 'whatsapp') {
            $this->deliverWhatsApp($log, $whatsapp);
        }
    }

    public function failed(Throwable $exception): void
    {
        if ($log = NotificationLog::find($this->logId)) {
            $log->update([
                'status' => 'failed',
                'error_message' => Str::limit($exception->getMessage(), 500),
            ]);
        }
    }

    private function deliverEmail(NotificationLog $log): void
    {
        if (! filter_var((string) $log->recipient, FILTER_VALIDATE_EMAIL)) {
            $log->update([
                'status' => 'skipped',
                'error_message' => 'Alamat email penerima tidak valid atau kosong.',
            ]);

            return;
        }

        try {
            $label = (string) ($log->context['action_label'] ?? 'Buka Detail');
            Mail::to($log->recipient)->send(new PlatformAlertMail(
                $log->title,
                $log->message,
                $log->action_url,
                $label,
            ));

            $log->update([
                'status' => 'sent',
                'error_message' => null,
                'sent_at' => now(),
            ]);
        } catch (Throwable $e) {
            $this->recordFailureOrRethrow($log, $e->getMessage());
        }
    }

    private function deliverWhatsApp(NotificationLog $log, WhatsAppGateway $whatsapp): void
    {
        $result = $whatsapp->send((string) $log->recipient, $log->message, $log->context ?? []);
        $log->update([
            'driver' => $result['driver'],
            'provider_response' => $result['response'],
        ]);

        if (! empty($result['skipped'])) {
            $log->update([
                'status' => 'skipped',
                'error_message' => $result['error'] ?? 'Pengiriman WA dilewati.',
            ]);

            return;
        }

        if ($result['ok']) {
            $log->update([
                'status' => 'sent',
                'error_message' => null,
                'sent_at' => now(),
            ]);

            return;
        }

        $this->recordFailureOrRethrow($log, $result['error'] ?? 'Gateway WhatsApp gagal merespons.');
    }

    private function recordFailureOrRethrow(NotificationLog $log, string $reason): void
    {
        $truncated = Str::limit($reason, 500);
        $isSync = ! $this->job || $this->job instanceof SyncJob;
        $shouldFail = $isSync || $this->attempts() >= $this->tries;

        $log->update([
            'status' => $shouldFail ? 'failed' : 'queued',
            'error_message' => $truncated,
        ]);

        if (! $shouldFail) {
            throw new \RuntimeException($truncated);
        }
    }
}
