<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class InvitationGuest extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['checked_in_at' => 'datetime'];
    }

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    /** Ambil (atau buat) tamu berdasarkan nama; kodenya dipakai sebagai isi QR. */
    public static function forName(Invitation $invitation, string $name): self
    {
        $name = Str::limit(trim(preg_replace('/\s+/', ' ', $name)), 150, '');

        return self::firstOrCreate(
            ['invitation_id' => $invitation->id, 'name' => $name],
            ['code' => self::newCode()],
        );
    }

    /** Kode pendek tanpa huruf yang mirip (0/O, 1/I) agar mudah diketik bila QR gagal dibaca. */
    public static function newCode(): string
    {
        do {
            $code = 'AW-' . collect(range(1, 8))->map(fn () => '23456789ABCDEFGHJKLMNPQRSTUVWXYZ'[random_int(0, 31)])->implode('');
        } while (self::where('code', $code)->exists());

        return $code;
    }

    /** Ambil kode dari hasil scan: isi QR bisa berupa kode saja atau tautan yang memuatnya. */
    public static function normalizeCode(string $raw): string
    {
        $raw = strtoupper(trim($raw));

        return preg_match('/AW-[2-9A-HJ-NP-Z]{8}/', $raw, $m) ? $m[0] : $raw;
    }
}
