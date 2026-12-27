<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function toChatArray(): array
    {
        return [
            'id' => $this->id,
            'role' => $this->sender_role,
            'name' => $this->sender_role === 'admin' ? 'Ans Wedding Support' : ($this->sender?->full_name ?? ''),
            'body' => $this->body,
            'time' => $this->created_at->translatedFormat('d M, H:i'),
            'ts' => $this->created_at->getTimestampMs(),
        ];
    }
}
