<?php

namespace App\Models;

use App\Models\Concerns\CleansUpMedia;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class VendorPayout extends Model
{
    use CleansUpMedia;
    use HasUuids;

    public static function mediaUrlColumns(): array
    {
        return ['proof_url'];
    }

    public const STATUS_LABELS = [
        'pending' => 'Menunggu Verifikasi',
        'approved' => 'Disetujui (Diproses)',
        'paid' => 'Sudah Ditransfer',
        'rejected' => 'Ditolak',
    ];

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'bank_snapshot' => 'array',
            'commission_rate' => 'float',
            'processed_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    public static function generateNumber(): string
    {
        return 'WD-' . now()->format('ymdHis') . '-' . strtoupper(Str::random(4));
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function bankAccount()
    {
        return $this->belongsTo(VendorBankAccount::class, 'bank_account_id');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }
}
