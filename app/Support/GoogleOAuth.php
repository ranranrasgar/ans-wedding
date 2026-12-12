<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;

/**
 * Mengelola kredensial OAuth Google (Gmail) baik dari Pengaturan Admin maupun file .env.
 */
class GoogleOAuth
{
    public static function isEnabled(): bool
    {
        return (Setting::value('google_login_enabled') ?? '1') === '1';
    }

    public static function clientId(): ?string
    {
        $fromSetting = trim((string) (Setting::value('google_client_id') ?? ''));

        return $fromSetting !== '' ? $fromSetting : (filled(config('services.google.client_id')) ? trim((string) config('services.google.client_id')) : null);
    }

    public static function clientSecret(): ?string
    {
        $raw = trim((string) (Setting::value('google_client_secret') ?? ''));
        if ($raw !== '') {
            try {
                return Crypt::decryptString($raw);
            } catch (DecryptException) {
                return $raw;
            }
        }

        return filled(config('services.google.client_secret')) ? trim((string) config('services.google.client_secret')) : null;
    }

    public static function hasStoredSecret(): bool
    {
        return filled(Setting::value('google_client_secret')) || filled(config('services.google.client_secret'));
    }

    public static function isConfigured(): bool
    {
        return self::isEnabled() && filled(self::clientId()) && filled(self::clientSecret());
    }

    public static function encryptSecret(string $plainSecret): string
    {
        return Crypt::encryptString(trim($plainSecret));
    }

    public static function callbackUrl(): string
    {
        return route('auth.google.callback');
    }

    public static function applyRuntimeConfig(): void
    {
        Config::set('services.google.client_id', self::clientId());
        Config::set('services.google.client_secret', self::clientSecret());
        Config::set('services.google.redirect', self::callbackUrl());
    }
}
