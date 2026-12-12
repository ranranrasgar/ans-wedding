<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AlbumMedia extends Model
{
    use HasUuids;

    protected $table = 'album_media';

    protected $guarded = [];

    public function album()
    {
        return $this->belongsTo(Album::class);
    }
}
