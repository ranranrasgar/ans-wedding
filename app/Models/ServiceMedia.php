<?php

namespace App\Models;

use App\Models\Concerns\CleansUpMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;


class ServiceMedia extends Model
{
    use CleansUpMedia;
    use HasFactory;
    use HasUuids;

    protected $guarded = [];

    public static function mediaUrlColumns(): array
    {
        return ['url', 'thumbnail_url'];
    }
}
