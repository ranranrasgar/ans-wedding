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

    /** @return array{gross_paid: int, commission_rate: float, platform_fee: int, net_earned: int, pending_payouts: int, paid_payouts: int, available_balance: int} */
    public function summary(Vendor $vendor): array
    {
        $rate = $this->commissionRate();
        $grossPaid = (int) Booking::where('vendor_id', $vendor->id)->sum('paid_amount');

        $payoutSums = VendorPayout::where('vendor_id', $vendor->id)
            ->selectRaw("status, COALESCE(SUM(amount), 0) as total")
            ->groupBy('status')
            ->pluck('total', 'status');

        $pending = (int) ($payoutSums['pending'] ?? 0) + (int) ($payoutSums['approved'] ?? 0);
        $paid = (int) ($payoutSums['paid'] ?? 0);

        return $this->computeNumbers($grossPaid, $pending, $paid, $rate);
    }

    /** @param iterable<string> $vendorIds @return Collection<string, array> */
    public function summariesByVendorIds(iterable $vendorIds): Collection
    {
        $ids = collect($vendorIds)->filter()->values();
        if ($ids->isEmpty()) {
            return collect();
        }

        $rate = $this->commissionRate();

        $grossByVendor = Booking::whereIn('vendor_id', $ids)
            ->selectRaw('vendor_id, COALESCE(SUM(paid_amount), 0) as total')
            ->groupBy('vendor_id')
            ->pluck('total', 'vendor_id');

        $payoutRows = VendorPayout::whereIn('vendor_id', $ids)
            ->whereIn('status', ['pending', 'approved', 'paid'])
            ->selectRaw('vendor_id, status, COALESCE(SUM(amount), 0) as total')
            ->groupBy('vendor_id', 'status')
            ->get();

        $payoutMap = [];
        foreach ($payoutRows as $row) {
            $payoutMap[$row->vendor_id][$row->status] = (int) $row->total;
        }

        return $ids->mapWithKeys(function (string $id) use ($grossByVendor, $payoutMap, $rate) {
            $gross = (int) ($grossByVendor[$id] ?? 0);
            $pending = (int) ($payoutMap[$id]['pending'] ?? 0) + (int) ($payoutMap[$id]['approved'] ?? 0);
            $paid = (int) ($payoutMap[$id]['paid'] ?? 0);

            return [$id => $this->computeNumbers($gross, $pending, $paid, $rate)];
        });
    }

    private function computeNumbers(int $grossPaid, int $pending, int $paid, float $rate): array
    {
        $platformFee = (int) round($grossPaid * $rate / 100);
        $netEarned = max(0, $grossPaid - $platformFee);
        $available = max(0, $netEarned - $pending - $paid);

        return [
            'gross_paid' => $grossPaid,
            'commission_rate' => $rate,
            'platform_fee' => $platformFee,
            'net_earned' => $netEarned,
            'pending_payouts' => $pending,
            'paid_payouts' => $paid,
            'available_balance' => $available,
        ];
    }
}
