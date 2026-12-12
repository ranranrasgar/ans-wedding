<?php

namespace App\Models;

use App\Models\Concerns\CleansUpMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Portfolio extends Model
{
    use CleansUpMedia;
    use HasFactory;
    use HasUuids;

    protected $guarded = [];

    public static function mediaUrlColumns(): array
    {
        return ['cover_url'];
    }

    protected static function booted(): void
    {
        static::deleting(function (Portfolio $portfolio): void {
            $portfolio->media()->get()->each->delete();
        });
    }

    protected $casts = [
        'wedding_date' => 'date',
        'is_featured' => 'boolean',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function media()
    {
        return $this->hasMany(PortfolioMedia::class)->orderBy('sort_order');
    }

    /** Layanan (dan vendornya) yang terlibat dalam pernikahan ini. */
    public function services()
    {
        return $this->belongsToMany(Service::class, 'portfolio_services')->withTimestamps();
    }
}
