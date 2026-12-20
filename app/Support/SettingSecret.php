<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

/** Enkripsi dan dekripsi kredensial sensitif yang disimpan di tabel settings. */
final class SettingSecret
{
    public static function get(string $settingKey, ?string $fallbackConfigKey = null): ?string
    {
        $raw = trim((string) (Setting::value($settingKey) ?? ''));
        if ($raw !== '') {
            try {
                return Crypt::decryptString($raw);
            } catch (DecryptException) {
                return $raw;
            }
        }

        if ($fallbackConfigKey && filled(config($fallbackConfigKey))) {
            return trim((string) config($fallbackConfigKey));
        }

        return null;
    }

    public static function hasStored(string $settingKey, ?string $fallbackConfigKey = null): bool
    {
        return filled(Setting::value($settingKey))
            || ($fallbackConfigKey && filled(config($fallbackConfigKey)));
    }

    public static function encrypt(string $plain): string
    {
        return Crypt::encryptString(trim($plain));
    }
}
