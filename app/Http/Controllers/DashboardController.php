<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Vendor;
use App\Models\WeddingProfile;
use App\Services\InvitationAccess;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Booking dengan status ini tidak dihitung sebagai aktif. */
    private const INACTIVE_STATUSES = ['cancelled', 'refunded', 'completed'];

    public function index(Request $request, InvitationAccess $invitationAccess)
    {
        $user = $request->user();

        $profile = WeddingProfile::where('user_id', $user->id)->latest()->first();

        $daysLeft = $profile?->wedding_date && $profile->wedding_date->isFuture()
            ? (int) now()->startOfDay()->diffInDays($profile->wedding_date->startOfDay())
            : null;

        $bookings = Booking::with(['vendor', 'payments', 'paymentAllocations.payment'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $active = $bookings->whereNotIn('status', self::INACTIVE_STATUSES);
        $payableBookings = $bookings->filter->canBePaid()->values();

        $collectiveInvoices = Payment::with('allocations.booking.vendor')
            ->whereNull('booking_id')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        $recommendedVendors = Vendor::where('status', 'active')
            ->where('verification_status', 'verified')
            ->whereNotIn('id', $bookings->pluck('vendor_id'))
            ->orderByDesc('average_rating')
            ->limit(3)
            ->get();

        $taskTotal = $profile ? $profile->tasks()->count() : 0;
        $taskDone = $profile ? $profile->tasks()->where('status', 'completed')->count() : 0;

        return view('dashboard.index', [
            'checklist' => [
                'total' => $taskTotal,
                'done' => $taskDone,
                'percent' => $taskTotal ? (int) round($taskDone / $taskTotal * 100) : 0,
            ],
            'user' => $user,
            'profile' => $profile,
            'daysLeft' => $daysLeft,
            'bookings' => $bookings,
            'payableBookings' => $payableBookings,
            'collectiveInvoices' => $collectiveInvoices,
            'activeCount' => $active->count(),
            'remainingTotal' => (int) $payableBookings->sum('remaining_amount'),
            'paidTotal' => (int) $bookings->sum('paid_amount'),
            'recommendedVendors' => $recommendedVendors,
            'invitation' => $user->invitation,
            'invitationStatus' => $invitationAccess->statusSummary($user, $user->invitation),
            'needsOnboarding' => \App\Support\WeddingPlan::needsOnboarding($profile),
            'timeline' => \App\Support\WeddingPlan::timeline($profile, $bookings),
        ]);
    }
}
