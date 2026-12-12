<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class BookingStatusHistory extends Model
{
    use HasUuids;

    protected $guarded = [];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
