<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Vendor;
use App\Models\VendorPayout;
use App\Services\VendorBalance;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Pengelolaan pencairan dana dari rekening platform ke rekening masing-masing vendor.
 */
class PayoutController extends Controller
{
    public function __construct(private VendorBalance $balance)
    {
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(VendorPayout::STATUS_LABELS))],
        ]);

        $payouts = VendorPayout::with(['vendor', 'bankAccount', 'processor'])
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('payout_number', 'like', "%{$term}%")
                ->orWhereHas('vendor', fn ($v) => $v->where('name', 'like', "%{$term}%"))))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $rate = $this->balance->commissionRate();
        $grossPaid = (int) Booking::sum('paid_amount');
        $estimatedFee = (int) round($grossPaid * $rate / 100);

        $stats = [
            'gross_paid' => $grossPaid,
            'commission_rate' => $rate,
            'platform_fee' => $estimatedFee,
            'pending_total' => (int) VendorPayout::whereIn('status', ['pending', 'approved'])->sum('amount'),
            'paid_total' => (int) VendorPayout::where('status', 'paid')->sum('amount'),
            'pending_count' => VendorPayout::whereIn('status', ['pending', 'approved'])->count(),
        ];

        $vendors = Vendor::orderBy('name')->get();
        $vendorBalances = $this->balance->summariesByVendorIds($vendors->pluck('id'));

        return view('admin.payouts.index', [
            'payouts' => $payouts,
            'stats' => $stats,
            'filters' => $filters,
            'statuses' => VendorPayout::STATUS_LABELS,
            'vendors' => $vendors,
            'vendorBalances' => $vendorBalances,
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'paid', 'rejected'])],
            'transfer_reference' => ['nullable', 'string', 'max:120'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ]);

        $error = null;
        $updatedPayout = null;

        DB::transaction(function () use ($id, $data, $request, &$error, &$updatedPayout) {
            $payout = VendorPayout::whereKey($id)->lockForUpdate()->firstOrFail();

            $allowed = match ($payout->status) {
                'pending' => ['approved', 'paid', 'rejected'],
                'approved' => ['paid', 'rejected'],
                default => [],
            };

            if (! in_array($data['status'], $allowed, true)) {
                $error = 'Status pencairan "' . $payout->statusLabel() . '" sudah final dan tidak dapat diubah lagi.';

                return;
            }

            $proofUrl = $payout->proof_url;
            if ($request->hasFile('proof')) {
                $proofUrl = MediaStorage::replaceFile($request->file('proof'), 'payouts/proofs', $payout->proof_url);
            }

            $payout->update([
                'status' => $data['status'],
                'transfer_reference' => filled($data['transfer_reference'] ?? null)
                    ? trim($data['transfer_reference'])
                    : $payout->transfer_reference,
                'admin_notes' => filled($data['admin_notes'] ?? null)
                    ? trim($data['admin_notes'])
                    : $payout->admin_notes,
                'proof_url' => $proofUrl,
                'processed_by' => $request->user()->id,
                'processed_at' => $payout->processed_at ?? now(),
                'paid_at' => $data['status'] === 'paid' ? now() : $payout->paid_at,
            ]);

            $updatedPayout = $payout->fresh();
        });

        if ($error) {
            return back()->with('error', $error);
        }

        if ($updatedPayout) {
            app(\App\Services\NotificationHub::class)->payoutStatusUpdated($updatedPayout);
        }

        return back()->with('status', 'Status pengajuan pencairan berhasil diperbarui.');
    }
}
