<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;


class Service extends Model
{
    use HasFactory;
    use HasUuids;

    protected $guarded = [];

    protected static function booted(): void
    {
        static::deleting(function (Service $service): void {
            // Hapus anak media secara eksplisit sebelum ON DELETE CASCADE di DB agar R2 terbersihkan.
            $service->media()->get()->each->delete();
        });
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function media()
    {
        return $this->hasMany(ServiceMedia::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
