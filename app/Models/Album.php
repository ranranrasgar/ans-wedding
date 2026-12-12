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
