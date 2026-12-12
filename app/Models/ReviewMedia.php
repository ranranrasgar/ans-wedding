<?php

namespace App\Models;

use App\Models\Concerns\CleansUpMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;


class ReviewMedia extends Model
{
    use CleansUpMedia;
    use HasUuids;

    protected $guarded = [];

    public static function mediaUrlColumns(): array
    {
        return ['url'];
    }
}
