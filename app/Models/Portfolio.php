<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;


class Portfolio extends Model
{
    use HasFactory;
use HasUuids;

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
