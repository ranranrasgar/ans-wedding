<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Payment extends Model
{
    use HasUuids;

    public const STATUS_LABELS = [
        'pending' => 'Menunggu',
        'paid' => 'Berhasil',
        'failed' => 'Gagal',
        'expired' => 'Kedaluwarsa',
        'cancelled' => 'Dibatalkan',
    ];

    protected $guarded = [];

    protected function casts(): array
    {
        return ['paid_at' => 'datetime', 'expired_at' => 'datetime', 'metadata' => 'array'];
    }

    public static function generateNumber(): string
    {
        $prefix = (string) config('services.midtrans.order_prefix', 'ANS-');

        return $prefix . now()->format('ymdHis') . '-' . strtoupper(Str::random(5));
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }
}
