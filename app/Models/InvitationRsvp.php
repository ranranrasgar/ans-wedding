<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class InvitationRsvp extends Model
{
    use HasUuids;

    public const ATTENDANCE_LABELS = [
        'hadir' => 'InsyaAllah Hadir',
        'tidak_hadir' => 'Berhalangan Hadir',
        'ragu' => 'Masih Menunggu Konfirmasi',
    ];

    protected $guarded = [];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    public function attendanceLabel(): string
    {
        return self::ATTENDANCE_LABELS[$this->attendance] ?? $this->attendance;
    }
}
