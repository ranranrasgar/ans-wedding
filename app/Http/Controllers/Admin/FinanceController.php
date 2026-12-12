<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Pemantauan booking dan pembayaran (baca saja; status pembayaran diatur Midtrans). */
class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', Rule::in(array_keys(Booking::STATUS_LABELS))],
        ]);

        $bookings = Booking::with(['vendor', 'weddingProfile'])
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where('booking_number', 'like', "%{$term}%"))
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.finance.index', [
            'bookings' => $bookings,
            'filters' => $filters,
            'statuses' => Booking::STATUS_LABELS,
            'stats' => [
                'dana_masuk' => (int) Payment::where('status', 'paid')->sum('amount'),
                'piutang' => (int) Booking::whereNotIn('status', ['cancelled', 'refunded'])->sum('remaining_amount'),
                'menunggu' => Payment::where('status', 'pending')->count(),
            ],
            'recentPayments' => Payment::with(['booking', 'user', 'allocations.booking.vendor'])->latest()->limit(8)->get(),
        ]);
    }

    public function show(string $number)
    {
        $booking = Booking::with(['vendor', 'user', 'weddingProfile', 'items', 'payments', 'paymentAllocations.payment', 'histories'])
            ->where('booking_number', $number)
            ->firstOrFail();

        return view('admin.finance.show', compact('booking'));
    }
}
