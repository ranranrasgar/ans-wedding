<?php

namespace App\Models;

use App\Support\Slugger;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use HasFactory;
    use HasUuids;
    use SoftDeletes;

    protected $guarded = [];

    public static function uniqueSlug(string $name, ?string $ignoreId = null): string
    {
        return Slugger::unique(static::class, $name, 'vendor', $ignoreId);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function packages()
    {
        return $this->hasMany(Package::class);
    }

    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function bankAccounts()
    {
        return $this->hasMany(VendorBankAccount::class);
    }

    public function payouts()
    {
        return $this->hasMany(VendorPayout::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
