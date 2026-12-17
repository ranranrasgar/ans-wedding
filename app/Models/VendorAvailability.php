<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class VendorAvailability extends Model
{
    use HasUuids;

    protected $guarded = [];

    /**
     * ID vendor yang TIDAK bisa menerima booking pada tanggal tertentu, karena:
     *  - tanggal ditutup manual oleh vendor (status blocked/booked), atau
     *  - jumlah booking aktif (sudah DP) pada tanggal itu sudah mencapai kuota harian vendor.
     *
     * @param  iterable<string>  $vendorIds
     * @param  string|null  $exceptBookingId  booking yang tidak ikut dihitung (mis. booking yang sedang dikonfirmasi)
     * @return Collection<int, string>
     */
    public static function unavailableVendorIds(iterable $vendorIds, string $date, ?string $exceptBookingId = null): Collection
    {
        $ids = collect($vendorIds)->filter()->unique()->values();
        if ($ids->isEmpty()) {
            return collect();
        }

        $blocked = static::whereIn('vendor_id', $ids)
            ->whereDate('date', $date)
            ->whereIn('status', ['booked', 'blocked'])
            ->pluck('vendor_id');

        $occupied = Booking::whereIn('vendor_id', $ids)
            ->whereDate('wedding_date', $date)
            ->whereIn('status', config('booking.occupying_statuses'))
            ->when($exceptBookingId, fn ($q, $id) => $q->whereKeyNot($id))
            ->selectRaw('vendor_id, COUNT(*) as total')
            ->groupBy('vendor_id')
            ->pluck('total', 'vendor_id');

        $capacities = Vendor::whereIn('id', $ids)->pluck('daily_booking_capacity', 'id');

        $full = $occupied->filter(fn ($total, $vendorId) => (int) $total >= max(1, (int) ($capacities[$vendorId] ?? 1)))
            ->keys();

        return $blocked->merge($full)->unique()->values();
    }

    public static function isVendorAvailable(string $vendorId, string $date, ?string $exceptBookingId = null): bool
    {
        return static::unavailableVendorIds([$vendorId], $date, $exceptBookingId)->isEmpty();
    }
}
