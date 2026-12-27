<?php

namespace App\Support;

use App\Models\Booking;
use App\Models\Package;
use App\Models\WeddingProfile;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/** Pilihan onboarding personalisasi, rekomendasi paket, dan timeline pernikahan customer. */
class WeddingPlan
{
    public const BUDGETS = [
        'lt25' => ['label' => '< Rp25 juta', 'min' => 0, 'max' => 25_000_000],
        '25-50' => ['label' => 'Rp25–50 juta', 'min' => 25_000_000, 'max' => 50_000_000],
        '50-100' => ['label' => 'Rp50–100 juta', 'min' => 50_000_000, 'max' => 100_000_000],
        '100-250' => ['label' => 'Rp100–250 juta', 'min' => 100_000_000, 'max' => 250_000_000],
        'gt250' => ['label' => 'Rp250 juta+', 'min' => 250_000_000, 'max' => null],
    ];

    /** Gaya onboarding => kata kunci wedding_style paket. */
    public const STYLES = [
        'modern' => ['label' => 'Modern', 'icon' => 'apartment', 'match' => ['modern']],
        'traditional' => ['label' => 'Tradisional / Adat', 'icon' => 'temple_hindu', 'match' => ['adat', 'tradisional']],
        'minimalist' => ['label' => 'Minimalis', 'icon' => 'crop_square', 'match' => ['minimal']],
        'luxury' => ['label' => 'Mewah', 'icon' => 'diamond', 'match' => ['glamour', 'luxury', 'mewah']],
        'garden' => ['label' => 'Garden / Rustic', 'icon' => 'park', 'match' => ['rustic', 'garden']],
        'intimate' => ['label' => 'Intimate', 'icon' => 'favorite', 'match' => ['intimate']],
    ];

    public static function budgetKey(?WeddingProfile $profile): ?string
    {
        if (! $profile || $profile->budget_min === null) {
            return null;
        }
        foreach (self::BUDGETS as $key => $b) {
            if ((int) $profile->budget_min === $b['min']) {
                return $key;
            }
        }

        return null;
    }

    public static function needsOnboarding(?WeddingProfile $profile): bool
    {
        return ! $profile || ! $profile->wedding_date || $profile->budget_min === null || ! $profile->wedding_style;
    }

    /** Paket aktif yang cocok dengan anggaran, gaya, dan jumlah tamu; dilonggarkan bila hasilnya kosong. */
    public static function recommendedPackages(WeddingProfile $profile, int $limit = 6): Collection
    {
        $base = fn () => Package::with('vendor')->where('status', 'active')
            ->whereHas('vendor', fn ($v) => $v->where('status', 'active'));

        $budgetMax = $profile->budget_max;
        $keywords = self::STYLES[$profile->wedding_style]['match'] ?? [];
        $guests = (int) $profile->guest_count;

        $strict = $base()
            ->when($budgetMax, fn ($q) => $q->where('base_price', '<=', $budgetMax))
            ->when($keywords, fn ($q) => $q->where(fn ($w) => collect($keywords)->each(fn ($k) => $w->orWhere('wedding_style', 'like', "%{$k}%"))))
            ->when($guests, fn ($q) => $q->where(fn ($w) => $w->whereNull('guest_capacity')->orWhere('guest_capacity', '>=', $guests)))
            ->orderByDesc('featured')->orderByDesc('average_rating')->limit($limit)->get();

        if ($strict->count() >= 3) {
            return $strict;
        }

        $loose = $base()->when($budgetMax, fn ($q) => $q->where('base_price', '<=', $budgetMax))
            ->whereNotIn('id', $strict->pluck('id'))
            ->orderByDesc('featured')->orderByDesc('average_rating')->limit($limit - $strict->count())->get();

        return $strict->concat($loose);
    }

    /**
     * Timeline otomatis dari profil, booking, pembayaran, dan checklist bertanggal.
     *
     * @return Collection<int, array{date: Carbon, title: string, detail: ?string, icon: string, done: bool, highlight: bool}>
     */
    public static function timeline(?WeddingProfile $profile, Collection $bookings): Collection
    {
        if (! $profile) {
            return collect();
        }

        $items = collect([[
            'date' => $profile->created_at->copy(), 'title' => 'Mulai merencanakan pernikahan', 'detail' => null,
            'icon' => 'flag', 'done' => true, 'highlight' => false,
        ]]);

        foreach ($bookings->whereNotIn('status', ['cancelled', 'refunded']) as $booking) {
            /** @var Booking $booking */
            $vendor = $booking->vendor?->name ?? 'Vendor';
            $items->push(['date' => $booking->created_at->copy(), 'title' => 'Booking ' . $vendor, 'detail' => $booking->booking_number,
                'icon' => 'storefront', 'done' => true, 'highlight' => false]);

            foreach ($booking->allPayments()->where('status', 'paid') as $payment) {
                $items->push(['date' => ($payment->paid_at ?? $payment->created_at)->copy(), 'title' => $payment->typeLabel() . ' ' . $vendor,
                    'detail' => 'Rp ' . number_format($booking->allocationAmountFor($payment), 0, ',', '.'), 'icon' => 'payments', 'done' => true, 'highlight' => false]);
            }

            if ($booking->remaining_amount > 0 && $booking->wedding_date) {
                $due = $booking->wedding_date->copy()->subDays(14);
                $items->push(['date' => $due->isPast() ? today() : $due, 'title' => 'Pelunasan ' . $vendor,
                    'detail' => 'Sisa Rp ' . number_format($booking->remaining_amount, 0, ',', '.'), 'icon' => 'event_upcoming', 'done' => false, 'highlight' => false]);
            }
        }

        foreach ($profile->tasks()->whereNotNull('due_date')->orderBy('due_date')->limit(30)->get() as $task) {
            $items->push(['date' => Carbon::parse($task->due_date), 'title' => $task->title, 'detail' => 'Checklist',
                'icon' => 'checklist', 'done' => $task->status === 'completed', 'highlight' => false]);
        }

        if ($profile->wedding_date) {
            $items->push(['date' => $profile->wedding_date->copy(), 'title' => 'Hari Pernikahan', 'detail' => $profile->venue_name,
                'icon' => 'favorite', 'done' => $profile->wedding_date->isPast(), 'highlight' => true]);
        }

        return $items->sortBy(fn ($i) => $i['date']->timestamp)->values();
    }
}
