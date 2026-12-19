<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Concerns\CleansUpMedia;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

#[Fillable(['email', 'google_id', 'phone', 'password', 'full_name', 'avatar_url', 'gender', 'date_of_birth', 'status', 'email_verified_at', 'phone_verified_at', 'last_login_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use CleansUpMedia, HasFactory, Notifiable, HasUuids, SoftDeletes;

    public static function mediaUrlColumns(): array
    {
        return ['avatar_url'];
    }

    protected static function booted(): void
    {
        static::deleting(function (User $user): void {
            $user->albums()->get()->each->delete();
            $user->invitation?->delete();
            $user->vendor?->delete();
        });

        static::deleted(function (User $user): void {
            $user->forceFill(['avatar_url' => null])->saveQuietly();
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles')->withTimestamps();
    }

    /** Vendor yang dimiliki user ini (bila user adalah mitra vendor). */
    public function vendor(): HasOne
    {
        return $this->hasOne(Vendor::class, 'owner_user_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function weddingProfiles(): HasMany
    {
        return $this->hasMany(WeddingProfile::class);
    }

    public function invitation(): HasOne
    {
        return $this->hasOne(Invitation::class);
    }

    public function invitationOrders(): HasMany
    {
        return $this->hasMany(InvitationOrder::class);
    }

    public function albums(): HasMany
    {
        return $this->hasMany(Album::class);
    }

    public function hasRole(string ...$names): bool
    {
        return $this->roles()->whereIn('name', $names)->exists();
    }

    public function isSuspendedOrBlocked(): bool
    {
        return in_array($this->status, ['suspended', 'blocked'], true);
    }

    /** Cabut remember token dan seluruh sesi login aktif user ini. */
    public function revokeSessions(): void
    {
        $this->forceFill(['remember_token' => null])->saveQuietly();

        if (Schema::hasTable('sessions')) {
            DB::table('sessions')->where('user_id', $this->id)->delete();
        }
    }
}
