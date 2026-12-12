<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\VendorAvailability;
use Illuminate\Http\Request;

/** Tanggal yang ditutup vendor; checkout menolak booking pada tanggal ini. */
class AvailabilityController extends Controller
{
    public function index(Request $request)
    {
        $vendor = $request->user()->vendor;

        $dates = VendorAvailability::where('vendor_id', $vendor->id)
            ->whereIn('status', ['blocked', 'booked'])
            ->whereDate('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->get();

        return view('mitra.ketersediaan', compact('vendor', 'dates'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);
        $vendorId = $request->user()->vendor->id;

        $exists = VendorAvailability::where('vendor_id', $vendorId)->whereDate('date', $data['date'])->exists();
        if (! $exists) {
            VendorAvailability::create([
                'vendor_id' => $vendorId,
                'date' => $data['date'],
                'status' => 'blocked',
                'notes' => $data['notes'] ?? null,
            ]);
        }

        return back()->with('status', 'Tanggal ditutup untuk booking baru.');
    }

    public function destroy(Request $request, string $id)
    {
        VendorAvailability::where('vendor_id', $request->user()->vendor->id)->findOrFail($id)->delete();

        return back()->with('status', 'Tanggal dibuka kembali.');
    }
}
