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

    public function isVideo(): bool
    {
        $path = (string) parse_url((string) $this->url, PHP_URL_PATH);
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return in_array($ext, ['mp4', 'webm', 'mov', 'm4v', 'ogv'], true);
    }
}
