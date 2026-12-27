<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Setting;
use App\Models\Vendor;
use App\Models\VendorPayout;
use Illuminate\Support\Collection;

/**
 * Menghitung hak pendapatan vendor, potongan komisi platform, pencairan, dan saldo siap tarik.
 * Semua pembayaran customer via Midtrans masuk ke rekening platform terlebih dahulu.
 */
class VendorBalance
{
    public const MIN_PAYOUT_AMOUNT = 50_000;

    public function commissionRate(): float
    {
        $rate = (float) Setting::value('platform_commission_percent', '10');

        return max(0.0, min(50.0, $rate));
    }

    /**
     * Status booking yang dananya sudah boleh dicairkan ke vendor: acara selesai, atau booking
     * ditutup admin (batal/refund) sehingga sisa dana yang tidak dikembalikan menjadi hak vendor.
     * Selama acara belum berlangsung, dana customer ditahan di rekening platform.
     */
    public const RELEASED_STATUSES = ['completed', 'cancelled', 'refunded'];

    /** @return array{gross_paid: int, refunded: int, commission_rate: float, platform_fee: int, net_earned: int, held_balance: int, released_net: int, pending_payouts: int, paid_payouts: int, available_balance: int} */
    public function summary(Vendor $vendor): array
    {
        return $this->summariesByVendorIds([$vendor->id])->get($vendor->id);
    }

    /** @param iterable<string> $vendorIds @return Collection<string, array> */
    public function summariesByVendorIds(iterable $vendorIds): Collection
    {
        $ids = collect($vendorIds)->filter()->values();
        if ($ids->isEmpty()) {
            return collect();
        }

        $rate = $this->commissionRate();

        $bookingsByVendor = Booking::whereIn('vendor_id', $ids)
            ->where('paid_amount', '>', 0)
            ->get(['vendor_id', 'status', 'paid_amount', 'refunded_amount', 'commission_rate', 'promo_subsidy'])
            ->groupBy('vendor_id');

        $payoutRows = VendorPayout::whereIn('vendor_id', $ids)
            ->whereIn('status', ['pending', 'approved', 'paid'])
            ->selectRaw('vendor_id, status, COALESCE(SUM(amount), 0) as total')
            ->groupBy('vendor_id', 'status')
            ->get();

        $payoutMap = [];
        foreach ($payoutRows as $row) {
            $payoutMap[$row->vendor_id][$row->status] = (int) $row->total;
        }

        return $ids->mapWithKeys(function (string $id) use ($bookingsByVendor, $payoutMap, $rate) {
            $pending = (int) ($payoutMap[$id]['pending'] ?? 0) + (int) ($payoutMap[$id]['approved'] ?? 0);
            $paid = (int) ($payoutMap[$id]['paid'] ?? 0);

            return [$id => $this->computeNumbers($bookingsByVendor->get($id, collect()), $pending, $paid, $rate)];
        });
    }

    /** Bagian bersih vendor dari satu booking setelah refund dan komisi yang dikunci saat dibayar. */
    public function netShare(Booking $booking): int
    {
        $kept = $this->vendorBase($booking);
        $rate = $booking->commission_rate !== null ? (float) $booking->commission_rate : $this->commissionRate();

        return $kept - (int) round($kept * $rate / 100);
    }

    /** Total komisi platform dari seluruh booking (untuk laporan admin). */
    public function platformFeeTotal(): int
    {
        $rate = $this->commissionRate();

        return (int) Booking::where('paid_amount', '>', 0)
            ->get(['status', 'paid_amount', 'refunded_amount', 'commission_rate', 'promo_subsidy'])
            ->sum(function (Booking $b) use ($rate) {
                $kept = $this->vendorBase($b);

                return (int) round($kept * ($b->commission_rate !== null ? (float) $b->commission_rate : $rate) / 100);
            });
    }

    /**
     * Nilai yang menjadi dasar hak vendor: dana customer yang tidak direfund, ditambah subsidi promo platform
     * (potongan promo platform tidak mengurangi pendapatan vendor). Booking batal tidak mendapat subsidi.
     */
    private function vendorBase(Booking $booking): int
    {
        $kept = max(0, (int) $booking->paid_amount - (int) $booking->refunded_amount);
        $subsidy = in_array($booking->status, ['cancelled', 'refunded'], true) || $kept === 0 ? 0 : (int) $booking->promo_subsidy;

        return $kept + $subsidy;
    }

    private function computeNumbers(Collection $bookings, int $pending, int $paid, float $rate): array
    {
        $gross = $refunded = $fee = $held = $released = 0;
        foreach ($bookings as $booking) {
            $kept = $this->vendorBase($booking);
            $bookingFee = (int) round($kept * ($booking->commission_rate !== null ? (float) $booking->commission_rate : $rate) / 100);
            $net = $kept - $bookingFee;

            $gross += (int) $booking->paid_amount;
            $refunded += (int) $booking->refunded_amount;
            $fee += $bookingFee;
            in_array($booking->status, self::RELEASED_STATUSES, true) ? $released += $net : $held += $net;
        }

        return [
            'gross_paid' => $gross,
            'refunded' => $refunded,
            'commission_rate' => $rate,
            'platform_fee' => $fee,
            'net_earned' => $held + $released,
            'held_balance' => $held,
            'released_net' => $released,
            'pending_payouts' => $pending,
            'paid_payouts' => $paid,
            'available_balance' => max(0, $released - $pending - $paid),
        ];
    }
}
