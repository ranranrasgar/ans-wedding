<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/** Paket, vendor, atau portofolio yang disimpan customer ("My Favorites"). */
class Favorite extends Model
{
    use HasUuids;

    protected $guarded = [];

    public const TYPES = [
        'package' => Package::class,
        'vendor' => Vendor::class,
        'portfolio' => Portfolio::class,
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function isSaved(?User $user, string $type, string $id): bool
    {
        return $user && static::where('user_id', $user->id)->where('target_type', $type)->where('target_id', $id)->exists();
    }
}
