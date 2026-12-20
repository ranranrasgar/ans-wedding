<?php

namespace App\Services;

use App\Models\Setting;
use App\Support\SettingSecret;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

/**
 * Multi-adapter WhatsApp Gateway (WA-Blast/Baileys, Fonnte, Wablas, Webhook JSON Custom)
 * yang dikonfigurasi Admin di Pengaturan Umum.
 */
class WhatsAppGateway
{
    public const DRIVERS = [
        'wablast' => 'WA-Blast / Baileys REST API',
        'fonnte' => 'Fonnte (api.fonnte.com)',
        'wablas' => 'Wablas (send-message API)',
        'webhook' => 'Webhook JSON Custom',
    ];

    public const DEFAULT_URLS = [
        'fonnte' => 'https://api.fonnte.com/send',
        'wablas' => 'https://pati.wablas.com/api/send-message',
    ];

    public function isEnabled(): bool
    {
        return Setting::value('wa_gateway_enabled') === '1';
    }

    public function driver(): string
    {
        $driver = (string) Setting::value('wa_gateway_driver', 'wablast');

        return array_key_exists($driver, self::DRIVERS) ? $driver : 'wablast';
    }

    public function endpointUrl(?string $driver = null): ?string
    {
        $driver ??= $this->driver();
        $configured = trim((string) (Setting::value('wa_gateway_url') ?? ''));

        if ($configured !== '') {
            return $configured;
        }

        return self::DEFAULT_URLS[$driver] ?? null;
    }

    public function apiKey(): ?string
    {
        return SettingSecret::get('wa_gateway_api_key');
    }

    public function hasStoredApiKey(): bool
    {
        return SettingSecret::hasStored('wa_gateway_api_key');
    }

    public function sender(): ?string
    {
        $sender = trim((string) (Setting::value('wa_gateway_sender') ?? ''));

        return $sender !== '' ? $sender : null;
    }

    public function isConfigured(): bool
    {
        $driver = $this->driver();
        $url = $this->endpointUrl($driver);

        if (! $this->isEnabled() || blank($url)) {
            return false;
        }

        if ($driver === 'webhook') {
            return true;
        }

        return filled($this->apiKey());
    }

    /** Ubah format nomor lokal Indonesia (08xxx / +628xxx) menjadi digit internasional 628xxx. */
    public static function normalizePhone(?string $phone): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);
        if ($digits === '' || $digits === null) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8') && strlen($digits) >= 9) {
            $digits = '62' . $digits;
        }

        $len = strlen($digits);
        if ($len < 9 || $len > 16) {
            return null;
        }

        return $digits;
    }

    /**
     * Kirim satu pesan WhatsApp menggunakan driver aktif.
     *
     * @param  array<string, mixed>  $context
     * @return array{ok: bool, driver: string, status_code: int, response: ?string, error: ?string, skipped?: bool}
     */
    public function send(string $phone, string $message, array $context = []): array
    {
        $driver = $this->driver();
        $normalized = self::normalizePhone($phone);

        if (! $normalized) {
            return [
                'ok' => false,
                'skipped' => true,
                'driver' => $driver,
                'status_code' => 0,
                'response' => null,
                'error' => 'Nomor WhatsApp penerima tidak valid.',
            ];
        }

        if (! $this->isConfigured()) {
            return [
                'ok' => false,
                'skipped' => true,
                'driver' => $driver,
                'status_code' => 0,
                'response' => null,
                'error' => 'WA Gateway belum diaktifkan atau belum dikonfigurasi.',
            ];
        }

        $url = $this->endpointUrl($driver);
        $apiKey = $this->apiKey();
        $sender = $this->sender();

        try {
            $response = match ($driver) {
                'fonnte' => $this->sendFonnte($url, (string) $apiKey, $normalized, $message),
                'wablas' => $this->sendWablas($url, (string) $apiKey, $normalized, $message),
                'webhook' => $this->sendWebhook($url, $apiKey, $normalized, $message, $sender, $context),
                default => $this->sendWaBlast($url, (string) $apiKey, $normalized, $message, $sender),
            };
        } catch (Throwable $e) {
            return [
                'ok' => false,
                'driver' => $driver,
                'status_code' => 0,
                'response' => null,
                'error' => Str::limit($e->getMessage(), 500),
            ];
        }

        $body = Str::limit($response->body(), 1000);
        $json = $response->json();

        $ok = $response->successful();
        if ($ok && is_array($json)) {
            if (array_key_exists('status', $json) && $json['status'] === false) {
                $ok = false;
            }
            if (array_key_exists('success', $json) && $json['success'] === false) {
                $ok = false;
            }
        }

        $errorMsg = null;
        if (! $ok) {
            $errorMsg = is_array($json)
                ? (string) ($json['reason'] ?? $json['message'] ?? $json['error'] ?? ('HTTP ' . $response->status()))
                : ('HTTP ' . $response->status() . ($body !== '' ? ': ' . Str::limit($body, 200) : ''));
        }

        return [
            'ok' => $ok,
            'driver' => $driver,
            'status_code' => $response->status(),
            'response' => $body !== '' ? $body : null,
            'error' => $errorMsg ? Str::limit($errorMsg, 500) : null,
        ];
    }

    private function sendWaBlast(string $url, string $apiKey, string $phone, string $message, ?string $sender)
    {
        $payload = array_filter([
            'number' => $phone,
            'phone' => $phone,
            'message' => $message,
            'sender' => $sender,
        ], fn ($v) => filled($v));

        return Http::timeout(10)
            ->acceptJson()
            ->asJson()
            ->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'X-Api-Key' => $apiKey,
            ])
            ->post($url, $payload);
    }

    private function sendFonnte(string $url, string $apiKey, string $phone, string $message)
    {
        return Http::timeout(10)
            ->acceptJson()
            ->asForm()
            ->withHeaders(['Authorization' => $apiKey])
            ->post($url, [
                'target' => $phone,
                'message' => $message,
                'countryCode' => '62',
            ]);
    }

    private function sendWablas(string $url, string $apiKey, string $phone, string $message)
    {
        return Http::timeout(10)
            ->acceptJson()
            ->asJson()
            ->withHeaders(['Authorization' => $apiKey])
            ->post($url, [
                'phone' => $phone,
                'message' => $message,
            ]);
    }

    private function sendWebhook(string $url, ?string $apiKey, string $phone, string $message, ?string $sender, array $context)
    {
        $headers = [];
        if (filled($apiKey)) {
            $headers['Authorization'] = 'Bearer ' . $apiKey;
            $headers['X-Webhook-Token'] = $apiKey;
        }

        return Http::timeout(10)
            ->acceptJson()
            ->asJson()
            ->withHeaders($headers)
            ->post($url, [
                'phone' => $phone,
                'message' => $message,
                'sender' => $sender,
                'event' => $context['event_key'] ?? 'notification',
                'meta' => $context,
            ]);
    }
}
