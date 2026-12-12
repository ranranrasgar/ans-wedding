<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $vendor = $request->user()->vendor;

        $bookings = Booking::with('weddingProfile')
            ->where('vendor_id', $vendor->id)
            ->orderBy('wedding_date')
            ->get();

        $upcoming = $bookings->whereIn('status', ['pending_payment', 'confirmed', 'in_preparation']);

        return view('mitra.dashboard', [
            'vendor' => $vendor,
            'upcoming' => $upcoming,
            'stats' => [
                'menunggu_pembayaran' => $bookings->where('status', 'pending_payment')->count(),
                'terkonfirmasi' => $bookings->whereIn('status', ['confirmed', 'in_preparation'])->count(),
                'selesai' => $bookings->where('status', 'completed')->count(),
                'dana_masuk' => (int) $bookings->sum('paid_amount'),
            ],
            'serviceCount' => $vendor->services()->where('status', 'active')->count(),
        ]);
    }
}
