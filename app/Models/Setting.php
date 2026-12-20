<?php

namespace App\Models;

use App\Support\MediaStorage;
use App\Support\SiteContent;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /** Kunci yang bisa diatur admin beserta nilai bawaannya. */
    public const DEFAULTS = [
        'site_name' => 'Ans Wedding',
        'site_tagline' => 'Modern Romantic Luxury.',
        'contact_email' => null,
        'contact_phone' => null,
        'instagram_url' => null,
        'platform_commission_percent' => '10',
        'invitation_billing_mode' => 'client_only',
        'invitation_price' => '149000',
        'invitation_free_for_booking_client' => '1',
        'google_login_enabled' => '1',
        'google_client_id' => null,
        'google_client_secret' => null,
        'wa_gateway_enabled' => '0',
        'wa_gateway_driver' => 'wablast',
        'wa_gateway_url' => null,
        'wa_gateway_api_key' => null,
        'wa_gateway_sender' => null,
    ];

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $guarded = [];

    /** Semua pengaturan digabung nilai bawaan; disimpan di container agar dibaca sekali per request. */
    public static function allValues(): array
    {
        if (! app()->bound('site.settings')) {
            app()->instance('site.settings', array_merge(
                self::DEFAULTS,
                SiteContent::DEFAULTS,
                static::query()->pluck('value', 'key')->all()
            ));
        }

        return app('site.settings');
    }

    public static function value(string $key, ?string $default = null): ?string
    {
        return static::allValues()[$key] ?? $default;
    }

    public static function put(array $values): void
    {
        $mediaKeys = ['site_hero_image', 'site_logo_url'];
        $previousMedia = [];
        foreach ($mediaKeys as $mk) {
            if (array_key_exists($mk, $values)) {
                $previousMedia[$mk] = static::query()->where('key', $mk)->value('value');
            }
        }

        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        app()->forgetInstance('site.settings');

        foreach ($previousMedia as $mk => $oldUrl) {
            if (filled($oldUrl) && $oldUrl !== ($values[$mk] ?? null)) {
                MediaStorage::deleteByUrl((string) $oldUrl);
            }
        }
    }
}
