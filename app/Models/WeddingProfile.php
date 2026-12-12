<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class WeddingProfile extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['wedding_date' => 'date'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tasks()
    {
        return $this->hasMany(WeddingTask::class);
    }
}
