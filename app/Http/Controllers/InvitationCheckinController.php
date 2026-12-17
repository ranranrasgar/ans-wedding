<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\InvitationGuest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Buku tamu digital: pemilik undangan memindai QR tamu (kamera ponsel/laptop atau scanner USB)
 * untuk mencatat kehadiran di lokasi acara.
 */
class InvitationCheckinController extends Controller
{
    public function index(Request $request): View
    {
        $invitation = $this->ownInvitation($request);
        $guests = $invitation
            ? $invitation->guests()->orderByRaw('checked_in_at is null')->orderByDesc('checked_in_at')->orderBy('name')->get()
            : collect();

        return view('undangan.checkin', [
            'invitation' => $invitation,
            'guests' => $guests,
        ]);
    }

    public function scan(Request $request): JsonResponse
    {
        $invitation = $this->ownInvitation($request);
        abort_unless($invitation, 404);

        $data = $request->validate(['code' => ['required', 'string', 'max:500']]);
        $code = InvitationGuest::normalizeCode($data['code']);
        $guest = $invitation->guests()->where('code', $code)->first();

        if (! $guest) {
            return response()->json([
                'status' => 'not_found',
                'message' => 'Kode ' . $code . ' tidak terdaftar di undangan ini.',
            ], 404);
        }

        $guest->increment('scan_count');

        if ($guest->checked_in_at) {
            return response()->json([
                'status' => 'duplicate',
                'name' => $guest->name,
                'time' => $guest->checked_in_at->format('H:i'),
                'message' => $guest->name . ' sudah tercatat hadir pukul ' . $guest->checked_in_at->format('H:i') . '.',
            ]);
        }

        $guest->update(['checked_in_at' => now()]);

        return response()->json([
            'status' => 'ok',
            'name' => $guest->name,
            'time' => $guest->checked_in_at->format('H:i'),
            'message' => 'Selamat datang, ' . $guest->name . '!',
            'present' => $invitation->guests()->whereNotNull('checked_in_at')->count(),
        ]);
    }

    private function ownInvitation(Request $request): ?Invitation
    {
        return Invitation::where('user_id', $request->user()->id)->latest()->first();
    }
}
