<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Portfolio extends Model
{
    use HasFactory;
    use HasUuids;

    protected $guarded = [];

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
