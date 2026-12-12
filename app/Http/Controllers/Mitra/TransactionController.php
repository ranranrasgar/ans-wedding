<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\VendorBalance;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Riwayat seluruh pesanan dan pembayaran Midtrans yang masuk ke platform untuk vendor.
 */
class TransactionController extends Controller
{
    public function __construct(private VendorBalance $balance)
    {
    }

    public function index(Request $request): View
    {
        $vendor = $request->user()->vendor;

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(Booking::STATUS_LABELS))],
            'payment_status' => ['nullable', Rule::in(array_keys(Booking::PAYMENT_STATUS_LABELS))],
        ]);

        $bookings = Booking::with(['weddingProfile', 'items', 'payments'])
            ->where('vendor_id', $vendor->id)
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($filters['payment_status'] ?? null, fn ($q, $p) => $q->where('payment_status', $p))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('booking_number', 'like', "%{$term}%")
                ->orWhereHas('weddingProfile', fn ($wp) => $wp
                    ->where('bride_name', 'like', "%{$term}%")
                    ->orWhere('groom_name', 'like', "%{$term}%"))))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $payments = Payment::with('booking.weddingProfile')
            ->whereHas('booking', fn ($q) => $q->where('vendor_id', $vendor->id))
            ->latest()
            ->paginate(15, ['*'], 'payment_page')
            ->withQueryString();

        $summary = $this->balance->summary($vendor);

        return view('mitra.transaksi', compact('vendor', 'bookings', 'payments', 'summary', 'filters'));
    }
}
