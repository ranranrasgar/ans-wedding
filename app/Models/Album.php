<?php

namespace App\Models;

use App\Models\Concerns\CleansUpMedia;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use CleansUpMedia;
    use HasUuids;

    protected $guarded = [];

    public const PRIVACY = [
        'private' => ['label' => 'Hanya Kami', 'hint' => 'Album tidak tampil di undangan dan tidak bisa dibuka lewat link.'],
        'family' => ['label' => 'Keluarga & Tamu', 'hint' => 'Tampil di galeri undangan dan bisa dibuka keluarga lewat link khusus.'],
        'public' => ['label' => 'Publik + Portofolio', 'hint' => 'Seperti Keluarga, dan vendor yang menangani pernikahan Anda boleh memakai foto sebagai portofolio.'],
    ];

    /** Album privat tidak ditampilkan ke tamu undangan maupun lewat link. */
    public function isShared(): bool
    {
        return $this->privacy !== 'private';
    }

    public function allowsPortfolio(): bool
    {
        return $this->privacy === 'public';
    }

    public function shareToken(): string
    {
        if (! $this->share_token) {
            $this->update(['share_token' => \Illuminate\Support\Str::random(32)]);
        }

        return $this->share_token;
    }

    public static function mediaUrlColumns(): array
    {
        return ['cover_url'];
    }

    protected static function booted(): void
    {
        static::deleting(function (Album $album): void {
            $album->media()->get()->each->delete();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function weddingProfile()
    {
        return $this->belongsTo(WeddingProfile::class);
    }

    public function media()
    {
        return $this->hasMany(AlbumMedia::class)->orderBy('sort_order')->latest();
    }
}
