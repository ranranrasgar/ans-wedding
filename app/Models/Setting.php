<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /** Kunci yang bisa diatur admin beserta nilai bawaannya. */
    public const DEFAULTS = [
        'site_name' => 'Ans Wedding',
        'site_tagline' => 'Modern Romantic Luxury.',
        'site_hero_image' => null,
        'contact_email' => null,
        'contact_phone' => null,
        'instagram_url' => null,
        'platform_commission_percent' => '10',
        'invitation_billing_mode' => 'client_only',
        'invitation_price' => '149000',
        'invitation_free_for_booking_client' => '1',
    ];

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $guarded = [];

    /** Semua pengaturan digabung nilai bawaan; disimpan di container agar dibaca sekali per request. */
    public static function allValues(): array
    {
        if (! app()->bound('site.settings')) {
            app()->instance('site.settings', array_merge(self::DEFAULTS, static::query()->pluck('value', 'key')->all()));
        }

        return app('site.settings');
    }

    public static function value(string $key): ?string
    {
        return static::allValues()[$key] ?? null;
    }

    public static function put(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        app()->forgetInstance('site.settings');
    }
}
