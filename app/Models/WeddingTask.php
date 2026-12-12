<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class WeddingTask extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected $casts = [
        'due_date' => 'date',
        'completed_at' => 'datetime',
    ];

    public function weddingProfile()
    {
        return $this->belongsTo(WeddingProfile::class);
    }

    public function template()
    {
        return $this->belongsTo(ChecklistTemplate::class, 'template_id');
    }

    public function isDone(): bool
    {
        return $this->status === 'completed';
    }
}
