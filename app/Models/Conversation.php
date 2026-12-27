<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/** Percakapan customer dengan Ans Wedding Support (type support) atau dengan satu vendor (type vendor). */
class Conversation extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['last_message_at' => 'datetime'];
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class)->withTrashed();
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }

    public function latestMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    /** Nama lawan bicara dilihat dari peran pembaca (customer | vendor | admin). */
    public function titleFor(string $role): string
    {
        if ($role === 'customer') {
            return $this->type === 'support' ? 'Ans Wedding Support' : ($this->vendor?->name ?? 'Vendor');
        }

        return $this->customer?->full_name ?? 'Customer';
    }

    public function unreadCountFor(string $role): int
    {
        return $this->messages()->where('sender_role', '!=', $role)->whereNull('read_at')->count();
    }
}
