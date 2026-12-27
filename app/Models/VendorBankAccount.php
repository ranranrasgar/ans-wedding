<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class VendorBankAccount extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    public const VERIFICATION_LABELS = [
        'pending' => 'Menunggu Verifikasi',
        'verified' => 'Terverifikasi',
        'rejected' => 'Ditolak',
    ];

    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }

    public function verificationLabel(): string
    {
        return self::VERIFICATION_LABELS[$this->verification_status] ?? $this->verification_status;
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function payouts()
    {
        return $this->hasMany(VendorPayout::class, 'bank_account_id');
    }

    public function toSnapshot(): array
    {
        return [
            'bank_name' => $this->bank_name,
            'account_number' => $this->account_number,
            'account_holder_name' => $this->account_holder_name,
            'branch_name' => $this->branch_name,
        ];
    }
}
