<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Config;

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
        return SettingSecret::get('google_client_secret', 'services.google.client_secret');
    }

    public static function hasStoredSecret(): bool
    {
        return SettingSecret::hasStored('google_client_secret', 'services.google.client_secret');
    }

    public static function isConfigured(): bool
    {
        return self::isEnabled() && filled(self::clientId()) && filled(self::clientSecret());
    }

    public static function encryptSecret(string $plainSecret): string
    {
        return SettingSecret::encrypt($plainSecret);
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
