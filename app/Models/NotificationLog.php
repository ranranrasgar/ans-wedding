<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationLog extends Model
{
    use HasUuids;

    public const STATUS_LABELS = [
        'queued' => 'Antrean',
        'sent' => 'Terkirim',
        'failed' => 'Gagal',
        'skipped' => 'Dilewati',
    ];

    public const CHANNEL_LABELS = [
        'in_app' => 'In-App',
        'email' => 'Email SMTP',
        'whatsapp' => 'WhatsApp',
    ];

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'context' => 'array',
            'sent_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}
