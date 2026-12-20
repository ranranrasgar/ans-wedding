<?php

namespace App\Models;

use App\Models\Concerns\CleansUpMedia;
use App\Support\InvitationTemplates;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    use CleansUpMedia;
    use HasUuids;

    protected $guarded = [];

    public static function mediaUrlColumns(): array
    {
        return ['bride_photo_url', 'groom_photo_url', 'cover_photo_url', 'soundtrack_url'];
    }

    protected function casts(): array
    {
        return [
            'layout_sections' => 'array',
            'theme_config' => 'array',
            'use_personal_photos' => 'boolean',
            'soundtrack_enabled' => 'boolean',
            'is_published' => 'boolean',
            'notify_rsvp_via_gateway' => 'boolean',
            'last_rsvp_gateway_notified_at' => 'datetime',
            'admin_complimentary' => 'boolean',
            'event_date' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function weddingProfile()
    {
        return $this->belongsTo(WeddingProfile::class);
    }

    /** ID video bila soundtrack memakai link YouTube. */
    public function soundtrackYoutubeId(): ?string
    {
        return InvitationTemplates::youtubeId($this->soundtrack_url);
    }

    public function rsvps()
    {
        return $this->hasMany(InvitationRsvp::class)->latest();
    }

    public function guests()
    {
        return $this->hasMany(InvitationGuest::class);
    }

    public function resolvedTheme(): array
    {
        return InvitationTemplates::themeFor($this->template_key, $this->theme_config ?? []);
    }

    public function orderedSections(): array
    {
        return InvitationTemplates::normalizeSections($this->layout_sections);
    }

    public function subdomainUrl(): string
    {
        $scheme = parse_url(config('app.url', 'https://answedding.com'), PHP_URL_SCHEME) ?: 'https';
        $baseDomain = config('app.base_domain', 'answedding.com');

        return "{$scheme}://{$this->subdomain}.{$baseDomain}";
    }

    public function pathUrl(): string
    {
        return url('/u/' . $this->subdomain);
    }
}
