<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function show(Request $request, string $number)
    {
        $booking = $this->findOwned($request, $number);
        $booking->load(['items', 'payments', 'histories', 'weddingProfile', 'user']);

        return view('mitra.booking', [
            'booking' => $booking,
            'nextStatuses' => Booking::VENDOR_TRANSITIONS[$booking->status] ?? [],
        ]);
    }

    public function updateStatus(Request $request, string $number)
    {
        $booking = $this->findOwned($request, $number);
        $data = $request->validate([
            'status' => ['required', 'string'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        if (! in_array($data['status'], Booking::VENDOR_TRANSITIONS[$booking->status] ?? [], true)) {
            return back()->with('error', 'Status booking tidak dapat diubah ke tahap tersebut.');
        }

        if ($data['status'] === 'completed' && $booking->wedding_date->isAfter(today())) {
            return back()->with('error', 'Booking baru bisa ditandai selesai pada atau setelah hari acara ('
                . $booking->wedding_date->translatedFormat('d M Y') . ').');
        }

        if ($data['status'] === 'completed') {
            $booking->update(['completed_at' => now()]);
        }
        $booking->transitionTo($data['status'], $request->user()->id, $data['note'] ?? null);
        app(\App\Services\NotificationHub::class)->bookingStatusChanged($booking->fresh(), $data['status'], $data['note'] ?? null);

        return back()->with('status', 'Status booking diperbarui menjadi ' . $booking->statusLabel() . '.');
    }

    private function findOwned(Request $request, string $number): Booking
    {
        return Booking::where('booking_number', $number)
            ->where('vendor_id', $request->user()->vendor->id)
            ->firstOrFail();
    }
}
