<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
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

    public const TYPE_LABELS = [
        'dp' => 'DP',
        'full_payment' => 'Pelunasan',
        'settlement' => 'Pelunasan',
        'installment' => 'Cicilan',
        'collective' => 'Kolektif',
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(PaymentAllocation::class);
    }

    public function isCollective(): bool
    {
        return $this->booking_id === null;
    }

    public function owner(): ?User
    {
        return $this->user ?? $this->booking?->user;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function typeLabel(): string
    {
        return self::TYPE_LABELS[$this->payment_type] ?? ucfirst($this->payment_type);
    }

    /** Memfilter transaksi yang menyentuh vendor, baik invoice langsung maupun kolektif platform. */
    public function scopeForVendor(Builder $query, string $vendorId): Builder
    {
        return $query->where(function (Builder $q) use ($vendorId) {
            $q->whereHas('booking', fn (Builder $b) => $b->where('vendor_id', $vendorId))
                ->orWhereHas('allocations.booking', fn (Builder $b) => $b->where('vendor_id', $vendorId));
        });
    }

    /** Nominal porsi milik vendor tertentu pada pembayaran ini (penting saat invoice kolektif). */
    public function amountForVendor(string $vendorId): int
    {
        if (! $this->isCollective()) {
            return (int) $this->amount;
        }

        $allocations = $this->relationLoaded('allocations')
            ? $this->allocations
            : $this->allocations()->with('booking')->get();

        return (int) $allocations
            ->filter(fn (PaymentAllocation $alloc) => $alloc->booking?->vendor_id === $vendorId)
            ->sum('amount');
    }
}
