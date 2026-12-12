<?php

namespace App\Models;

use App\Models\Concerns\CleansUpMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;


class Package extends Model
{
    use CleansUpMedia;
    use HasFactory;
    use HasUuids;

    protected $guarded = [];

    public static function mediaUrlColumns(): array
    {
        return ['cover_url'];
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function items()
    {
        return $this->hasMany(PackageItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
