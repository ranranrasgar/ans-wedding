<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Models\Vendor;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'klien' => User::whereHas('roles', fn ($q) => $q->where('name', 'customer'))->count(),
                'vendor_aktif' => Vendor::where('status', 'active')->count(),
                'dana_masuk' => (int) Payment::where('status', 'paid')->sum('amount'),
                'booking_aktif' => Booking::whereIn('status', ['pending_payment', 'confirmed', 'in_preparation'])->count(),
            ],
            'recentBookings' => Booking::with(['vendor', 'weddingProfile'])->latest()->limit(8)->get(),
            'pendingVendors' => Vendor::where('verification_status', 'pending')->latest()->limit(5)->get(),
        ]);
    }
}
