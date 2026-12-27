<?php

namespace App\Services;

use App\Models\Promo;
use App\Models\User;
use Illuminate\Validation\ValidationException;

/** Validasi kode promo dan pembagian potongan ke setiap booking (satu booking per vendor). */
class PromoService
{
    /**
     * @param  array<string, int>  $totals  vendor_id => total belanja vendor tersebut
     * @return array{promo: Promo, discounts: array<string, int>, total_discount: int}
     */
    public function apply(?string $rawCode, User $user, array $totals): array
    {
        $code = Promo::normalizeCode($rawCode);
        $fail = fn (string $msg) => throw ValidationException::withMessages(['promo_code' => $msg]);

        $promo = Promo::where('code', $code)->first();
        if (! $promo || ! $promo->is_active) {
            $fail('Kode promo tidak ditemukan atau sudah tidak aktif.');
        }
        if ($promo->starts_at && $promo->starts_at->isFuture()) {
            $fail('Promo ' . $code . ' baru berlaku mulai ' . $promo->starts_at->translatedFormat('d M Y') . '.');
        }
        if ($promo->ends_at && $promo->ends_at->isPast()) {
            $fail('Promo ' . $code . ' sudah berakhir.');
        }
        if ($promo->quota !== null && $promo->activeUsages()->count() >= $promo->quota) {
            $fail('Kuota promo ' . $code . ' sudah habis.');
        }
        if ($promo->activeUsages()->where('user_id', $user->id)->count() >= max(1, $promo->per_user_limit)) {
            $fail('Anda sudah memakai promo ' . $code . '.');
        }

        $eligible = collect($totals)->filter(fn ($t, $vendorId) => $promo->vendor_id === null || $promo->vendor_id === $vendorId);
        if ($eligible->isEmpty()) {
            $fail('Promo ' . $code . ' hanya berlaku untuk vendor ' . ($promo->vendor?->name ?? 'tertentu') . '.');
        }
        $eligibleTotal = (int) $eligible->sum();
        if ($eligibleTotal < $promo->min_order) {
            $fail('Minimal belanja untuk promo ini Rp ' . number_format($promo->min_order, 0, ',', '.') . '.');
        }

        $totalDiscount = $promo->discount_type === 'percent'
            ? (int) round($eligibleTotal * min(100, $promo->discount_value) / 100)
            : (int) $promo->discount_value;
        if ($promo->max_discount) {
            $totalDiscount = min($totalDiscount, (int) $promo->max_discount);
        }
        $totalDiscount = min($totalDiscount, $eligibleTotal);

        // Bagi potongan sebanding total tiap vendor; sisa pembulatan masuk ke vendor terakhir.
        $discounts = [];
        $left = $totalDiscount;
        $keys = $eligible->keys()->values();
        foreach ($keys as $i => $vendorId) {
            $share = $i === $keys->count() - 1 ? $left : (int) floor($totalDiscount * $eligible[$vendorId] / max(1, $eligibleTotal));
            $discounts[$vendorId] = $share;
            $left -= $share;
        }

        return ['promo' => $promo, 'discounts' => $discounts, 'total_discount' => $totalDiscount];
    }
}
