<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Invitation;
use App\Models\InvitationGuest;
use App\Models\InvitationRsvp;
use App\Services\InvitationAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Menampilkan Undangan Digital & Galeri Album publik melalui subdomain custom ({subdomain}.answedding.com)
 * maupun tautan path fallback (/u/{subdomain}).
 */
class PublicInvitationController extends Controller
{
    public function __construct(private InvitationAccess $access)
    {
    }

    public function showBySubdomain(Request $request, string $subdomain): View|Response
    {
        return $this->render($request, $subdomain, false, true);
    }

    public function galleryBySubdomain(Request $request, string $subdomain): View|Response
    {
        return $this->render($request, $subdomain, true, true);
    }

    public function showByPath(Request $request, string $subdomain): View|Response
    {
        return $this->render($request, $subdomain, false, false);
    }

    public function galleryByPath(Request $request, string $subdomain): View|Response
    {
        return $this->render($request, $subdomain, true, false);
    }

    public function storeRsvp(Request $request, string $subdomain): RedirectResponse
    {
        $invitation = Invitation::with('user')->where('subdomain', strtolower($subdomain))->firstOrFail();

        if (! $invitation->is_published || ! $this->access->canPublish($invitation->user, $invitation)) {
            abort(403, 'Undangan digital belum diaktifkan.');
        }

        $data = $request->validate([
            'guest_name' => ['required', 'string', 'max:150'],
            'attendance' => ['required', Rule::in(array_keys(InvitationRsvp::ATTENDANCE_LABELS))],
            'guest_count' => ['required', 'integer', 'min:1', 'max:20'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $rsvp = $invitation->rsvps()->create($data);
        // Simpan nama tamu agar undangan menampilkan QR kehadirannya walau dibuka tanpa ?to=
        $request->session()->put('invitation_guest.' . $invitation->id, $data['guest_name']);
        app(\App\Services\NotificationHub::class)->invitationRsvpSubmitted($invitation, $rsvp);

        return back()->with('rsvp_status', 'Terima kasih atas doa restu dan konfirmasi kehadiran Anda!');
    }

    private function render(Request $request, string $subdomain, bool $forceGallery, bool $viaSubdomain): View|Response
    {
        $invitation = Invitation::with('user')
            ->where('subdomain', strtolower($subdomain))
            ->firstOrFail();

        $isOwner = $request->user()?->id === $invitation->user_id;
        $unlocked = $this->access->canPublish($invitation->user, $invitation);

        if (! $isOwner && (! $invitation->is_published || ! $unlocked)) {
            return response()->view('undangan.locked', [
                'invitation' => $invitation,
                'accessStatus' => $this->access->statusSummary($invitation->user, $invitation),
            ], 403);
        }

        if (! $isOwner) {
            $invitation->increment('view_count');
        }

        $album = Album::with('media')->where('user_id', $invitation->user_id)->first();
        if ($album && ! $album->isShared() && ! $isOwner) {
            $album = null;
        }
        $rsvps = $invitation->rsvps()->latest()->limit(50)->get();

        $rawTo = $request->query('to');
        $explicitGuest = is_string($rawTo) ? trim($rawTo) : '';
        $guestName = $explicitGuest !== ''
            ? $explicitGuest
            : trim((string) $request->session()->get('invitation_guest.' . $invitation->id, ''));
        $galleryOnly = $forceGallery || $invitation->primary_feature === 'gallery';
        // QR kehadiran hanya untuk tamu bernama (bukan pemilik yang sedang melihat)
        // Pemilik hanya mendapat QR bila membuka link bernama (?to=) untuk mencoba tampilan tamunya.
        $guestPass = (! $galleryOnly && $guestName !== '' && mb_strlen($guestName) <= 150 && (! $isOwner || $explicitGuest !== ''))
            ? InvitationGuest::forName($invitation, $guestName)
            : null;

        return view('undangan.show', [
            'invitation' => $invitation,
            'album' => $album,
            'rsvps' => $rsvps,
            'guestName' => $guestName,
            'guestPass' => $guestPass,
            'guestQrEnabled' => ! $galleryOnly,
            'isPreview' => $isOwner && (! $unlocked || ! $invitation->is_published),
            'galleryOnly' => $galleryOnly,
            'rsvpAction' => $viaSubdomain ? '/rsvp' : url('/u/' . $invitation->subdomain . '/rsvp'),
            'galleryUrl' => $viaSubdomain ? '/galeri' : url('/u/' . $invitation->subdomain . '/galeri'),
            'homeUrl' => $viaSubdomain ? '/' : url('/u/' . $invitation->subdomain),
        ]);
    }
}
