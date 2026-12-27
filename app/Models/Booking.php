<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasUuids;

    /** Persentase DP dari total booking. */
    public const DP_PERCENT = 30;

    public const STATUS_LABELS = [
        'pending_payment' => 'Menunggu Pembayaran',
        'confirmed' => 'Terkonfirmasi',
        'in_preparation' => 'Dalam Persiapan',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        'refunded' => 'Dikembalikan',
    ];

    public const PAYMENT_STATUS_LABELS = [
        'unpaid' => 'Belum Dibayar',
        'partially_paid' => 'DP Terbayar',
        'paid' => 'Lunas',
    ];

    /** Perubahan status yang boleh dilakukan vendor: status sekarang => status tujuan. */
    public const VENDOR_TRANSITIONS = [
        'confirmed' => ['in_preparation'],
        'in_preparation' => ['completed'],
    ];

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'wedding_date' => 'date',
            'cancelled_at' => 'datetime',
            'completed_at' => 'datetime',
            'unpaid_reminder_sent_at' => 'datetime',
            'h7_reminder_sent_at' => 'datetime',
            'h1_reminder_sent_at' => 'datetime',
        ];
    }

    public static function generateNumber(): string
    {
        return 'BK-' . now()->format('ymd') . '-' . strtoupper(Str::random(6));
    }

    public static function dpFor(int $total): int
    {
        return (int) round($total * self::DP_PERCENT / 100);
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class)->withTrashed();
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function weddingProfile()
    {
        return $this->belongsTo(WeddingProfile::class);
    }

    public function items()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function paymentAllocations()
    {
        return $this->hasMany(PaymentAllocation::class);
    }

    /** Gabungan riwayat pembayaran langsung maupun yang dibayar via invoice kolektif platform. */
    public function allPayments(): \Illuminate\Support\Collection
    {
        $direct = $this->relationLoaded('payments') ? $this->payments : $this->payments()->get();
        $allocs = $this->relationLoaded('paymentAllocations')
            ? $this->paymentAllocations
            : $this->paymentAllocations()->with('payment')->get();

        return $direct
            ->merge($allocs->pluck('payment')->filter())
            ->unique('id')
            ->sortByDesc('created_at')
            ->values();
    }

    /** Nominal porsi alokasi invoice yang masuk ke booking ini. */
    public function allocationAmountFor(Payment $payment): int
    {
        if (! $payment->isCollective()) {
            return (int) $payment->amount;
        }

        $allocs = $this->relationLoaded('paymentAllocations')
            ? $this->paymentAllocations
            : $payment->allocations;

        $match = $allocs->first(
            fn ($alloc) => $alloc->payment_id === $payment->id && $alloc->booking_id === $this->id
        );

        return (int) ($match?->amount ?? 0);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function histories()
    {
        return $this->hasMany(BookingStatusHistory::class)->oldest();
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function paymentStatusLabel(): string
    {
        return self::PAYMENT_STATUS_LABELS[$this->payment_status] ?? $this->payment_status;
    }

    /** Nominal tagihan berikutnya: DP bila belum ada pembayaran, selain itu sisa tagihan. */
    public function nextPaymentAmount(): int
    {
        return (int) ($this->paid_amount == 0 ? $this->dp_amount : $this->remaining_amount);
    }

    public function canBePaid(): bool
    {
        return in_array($this->status, ['pending_payment', 'confirmed', 'in_preparation', 'completed'], true)
            && $this->remaining_amount > 0;
    }

    public function refunds()
    {
        return $this->hasMany(BookingRefund::class)->latest();
    }

    /** Dana customer yang masih bisa dikembalikan. */
    public function refundableAmount(): int
    {
        return max(0, (int) $this->paid_amount - (int) $this->refunded_amount);
    }

    /** Booking yang acaranya belum selesai masih bisa dibatalkan admin (dengan atau tanpa refund). */
    public function canBeCancelledByAdmin(): bool
    {
        return in_array($this->status, ['pending_payment', 'confirmed', 'in_preparation'], true);
    }

    public function transitionTo(string $status, ?string $userId = null, ?string $note = null): void
    {
        if ($this->status === $status) {
            return;
        }

        $from = $this->status;
        $this->update(['status' => $status]);
        $this->histories()->create([
            'from_status' => $from, 'to_status' => $status, 'changed_by' => $userId, 'note' => $note,
        ]);
    }
}
