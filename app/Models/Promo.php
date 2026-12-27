<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Kode promo checkout. Promo tanpa vendor berlaku di semua vendor dan potongannya ditanggung platform
 * (vendor tetap menerima harga penuh). Promo milik satu vendor ditanggung vendor tersebut.
 */
class Promo extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public static function normalizeCode(?string $code): string
    {
        return strtoupper(preg_replace('/\s+/', '', (string) $code));
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function usages()
    {
        return $this->hasMany(PromoUsage::class);
    }

    public function fundedByPlatform(): bool
    {
        return $this->vendor_id === null;
    }

    /** Pemakaian yang dihitung kuota: booking yang tidak batal/kedaluwarsa. */
    public function activeUsages()
    {
        return $this->usages()->whereExists(fn ($q) => $q->selectRaw(1)->from('bookings')
            ->where('bookings.promo_id', $this->id)
            ->whereColumn('bookings.user_id', 'promo_usages.user_id')
            ->whereNotIn('bookings.status', ['cancelled', 'refunded']));
    }

    public function label(): string
    {
        return $this->discount_type === 'percent'
            ? $this->discount_value . '%' . ($this->max_discount ? ' (maks Rp ' . number_format($this->max_discount, 0, ',', '.') . ')' : '')
            : 'Rp ' . number_format($this->discount_value, 0, ',', '.');
    }
}
