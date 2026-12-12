<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;


class Review extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected $casts = [
        'is_verified' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /** Hitung ulang rating rata-rata dan jumlah ulasan vendor (dan paket) dari ulasan yang terbit. */
    public static function refreshAggregates(string $vendorId, ?string $packageId): void
    {
        $vendorReviews = static::where('vendor_id', $vendorId)->where('status', 'published');
        Vendor::whereKey($vendorId)->update([
            'average_rating' => round((float) $vendorReviews->avg('rating'), 2),
            'total_reviews' => $vendorReviews->count(),
        ]);

        if ($packageId) {
            $packageReviews = static::where('package_id', $packageId)->where('status', 'published');
            Package::whereKey($packageId)->update([
                'average_rating' => round((float) $packageReviews->avg('rating'), 2),
                'total_reviews' => $packageReviews->count(),
            ]);
        }
    }
}
