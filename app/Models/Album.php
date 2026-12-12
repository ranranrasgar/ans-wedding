<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasUuids;

    protected $guarded = [];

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
