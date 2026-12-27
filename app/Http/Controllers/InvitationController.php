<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\AlbumMedia;
use App\Models\Invitation;
use App\Models\InvitationOrder;
use App\Models\WeddingProfile;
use App\Services\InvitationAccess;
use App\Services\Midtrans;
use App\Support\ImageUploader;
use App\Support\InvitationTemplates;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

/**
 * Studio Undangan Digital & Galeri Album milik member / calon pengantin.
 */
class InvitationController extends Controller
{
    public function __construct(
        private InvitationAccess $access,
        private Midtrans $midtrans,
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $profile = WeddingProfile::where('user_id', $user->id)->latest()->first();

        // Sinkronkan status order undangan bila webhook belum masuk (mis. di localhost).
        if ($this->midtrans->isConfigured()) {
            foreach ($user->invitationOrders()->where('status', 'pending')->get() as $pendingOrder) {
                try {
                    $this->midtrans->applyInvitationOrder($pendingOrder, $this->midtrans->status($pendingOrder->order_number));
                } catch (Throwable) {
                    // Order belum dibayar di Snap; abaikan.
                }
            }
        }

        $invitation = $this->ensureInvitation($user, $profile);
        $album = $this->ensureAlbum($user, $profile);
        $album->load('media');
        $rsvps = $invitation->rsvps()->latest()->limit(50)->get();

        return view('undangan.editor', [
            'invitation' => $invitation,
            'album' => $album,
            'rsvps' => $rsvps,
            'status' => $this->access->statusSummary($user, $invitation),
            'canUsePro' => $this->access->canUseProTemplates($user, $invitation),
            'templates' => InvitationTemplates::TEMPLATES,
            'soundtracks' => InvitationTemplates::SOUNDTRACK_PRESETS,
            'fontPairs' => InvitationTemplates::FONT_PAIRS,
            'heroStyles' => InvitationTemplates::HERO_STYLES,
            'sections' => $invitation->orderedSections(),
            'theme' => $invitation->resolvedTheme(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $profile = WeddingProfile::where('user_id', $user->id)->latest()->first();
        $invitation = $this->ensureInvitation($user, $profile);

        $rawSubdomain = (string) $request->input('subdomain', $invitation->subdomain);
        $normalizedSubdomain = InvitationTemplates::normalizeSubdomain($rawSubdomain);
        $request->merge(['subdomain' => $normalizedSubdomain]);

        $data = $request->validate([
            'subdomain' => [
                'required',
                'string',
                'min:2',
                'max:50',
                'regex:/^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/',
                Rule::notIn(InvitationTemplates::RESERVED_SUBDOMAINS),
                Rule::unique('invitations', 'subdomain')->ignore($invitation->id),
            ],
            'template_key' => ['required', Rule::in(array_keys(InvitationTemplates::TEMPLATES))],
            'primary_feature' => ['required', Rule::in(['invitation', 'gallery'])],
            'use_personal_photos' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'notify_rsvp_via_gateway' => ['nullable', 'boolean'],
            'opening_title' => ['nullable', 'string', 'max:160'],
            'bride_name' => ['nullable', 'string', 'max:150'],
            'bride_nickname' => ['nullable', 'string', 'max:80'],
            'bride_parents' => ['nullable', 'string', 'max:255'],
            'groom_name' => ['nullable', 'string', 'max:150'],
            'groom_nickname' => ['nullable', 'string', 'max:80'],
            'groom_parents' => ['nullable', 'string', 'max:255'],
            'quote_text' => ['nullable', 'string', 'max:1000'],
            'quote_source' => ['nullable', 'string', 'max:150'],
            'opening_message' => ['nullable', 'string', 'max:1500'],
            'event_date' => ['nullable', 'date'],
            'akad_title' => ['nullable', 'string', 'max:100'],
            'akad_time' => ['nullable', 'string', 'max:100'],
            'akad_venue' => ['nullable', 'string', 'max:255'],
            'akad_address' => ['nullable', 'string', 'max:500'],
            'resepsi_title' => ['nullable', 'string', 'max:100'],
            'resepsi_time' => ['nullable', 'string', 'max:100'],
            'resepsi_venue' => ['nullable', 'string', 'max:255'],
            'resepsi_address' => ['nullable', 'string', 'max:500'],
            'maps_url' => ['nullable', 'url', 'max:500'],
            'love_story' => ['nullable', 'string', 'max:3000'],
            'gift_bank_name' => ['nullable', 'string', 'max:100'],
            'gift_account_number' => ['nullable', 'string', 'max:80'],
            'gift_account_holder' => ['nullable', 'string', 'max:150'],
            'gift_address' => ['nullable', 'string', 'max:500'],
            'soundtrack_enabled' => ['nullable', 'boolean'],
            'soundtrack_preset' => ['nullable', Rule::in(array_keys(InvitationTemplates::SOUNDTRACK_PRESETS))],
            'soundtrack_title' => ['nullable', 'string', 'max:150'],
            'soundtrack_url' => ['nullable', 'string', 'max:500'],
            'soundtrack_file' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:10240'],
            'cover_photo' => ['nullable', 'image', 'max:4096'],
            'bride_photo' => ['nullable', 'image', 'max:4096'],
            'groom_photo' => ['nullable', 'image', 'max:4096'],
            'theme_config' => ['nullable', 'array'],
            'theme_config.primary_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'theme_config.accent_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'theme_config.font_pair' => ['nullable', Rule::in(array_keys(InvitationTemplates::FONT_PAIRS))],
            'theme_config.hero_style' => ['nullable', Rule::in(array_keys(InvitationTemplates::HERO_STYLES))],
            'layout_sections' => ['nullable', 'array'],
        ], [
            'subdomain.regex' => 'Subdomain hanya boleh berisi huruf, angka, dan tanda hubung (-).',
            'subdomain.not_in' => 'Subdomain tersebut dicadangkan oleh sistem, silakan pilih nama lain.',
            'subdomain.unique' => 'Subdomain ini sudah dipakai pasangan lain. Silakan pilih subdomain lain.',
        ]);

        if (InvitationTemplates::isPro($data['template_key'])
            && $data['template_key'] !== $invitation->template_key
            && ! $this->access->canUseProTemplates($user, $invitation)) {
            return back()->withInput()->withErrors([
                'template_key' => 'Template Pro hanya untuk pengguna Pro atau klien yang sudah memesan minimal 1 paket. Anda tetap bisa mencobanya di pratinjau ponsel.',
            ]);
        }

        $payload = [
            'subdomain' => $data['subdomain'],
            'template_key' => $data['template_key'],
            'primary_feature' => $data['primary_feature'],
            'use_personal_photos' => $request->boolean('use_personal_photos'),
            'is_published' => $request->boolean('is_published', true),
            'notify_rsvp_via_gateway' => $request->boolean('notify_rsvp_via_gateway', true),
            'opening_title' => ($data['opening_title'] ?? null) ?: ($invitation->opening_title ?: 'The Wedding Of'),
            'bride_name' => $data['bride_name'] ?? null,
            'bride_nickname' => $data['bride_nickname'] ?? null,
            'bride_parents' => $data['bride_parents'] ?? null,
            'groom_name' => $data['groom_name'] ?? null,
            'groom_nickname' => $data['groom_nickname'] ?? null,
            'groom_parents' => $data['groom_parents'] ?? null,
            'quote_text' => $data['quote_text'] ?? null,
            'quote_source' => $data['quote_source'] ?? null,
            'opening_message' => $data['opening_message'] ?? null,
            'event_date' => $data['event_date'] ?? null,
            'akad_title' => ($data['akad_title'] ?? null) ?: ($invitation->akad_title ?: 'Akad Nikah'),
            'akad_time' => $data['akad_time'] ?? null,
            'akad_venue' => $data['akad_venue'] ?? null,
            'akad_address' => $data['akad_address'] ?? null,
            'resepsi_title' => ($data['resepsi_title'] ?? null) ?: ($invitation->resepsi_title ?: 'Resepsi Pernikahan'),
            'resepsi_time' => $data['resepsi_time'] ?? null,
            'resepsi_venue' => $data['resepsi_venue'] ?? null,
            'resepsi_address' => $data['resepsi_address'] ?? null,
            'maps_url' => $data['maps_url'] ?? null,
            'love_story' => $data['love_story'] ?? null,
            'gift_bank_name' => $data['gift_bank_name'] ?? null,
            'gift_account_number' => $data['gift_account_number'] ?? null,
            'gift_account_holder' => $data['gift_account_holder'] ?? null,
            'gift_address' => $data['gift_address'] ?? null,
            'soundtrack_enabled' => $request->boolean('soundtrack_enabled'),
            'soundtrack_preset' => $data['soundtrack_preset'] ?? 'romantic-piano',
            'soundtrack_title' => $data['soundtrack_title'] ?? null,
            'theme_config' => array_filter($data['theme_config'] ?? [], fn ($v) => $v !== null && $v !== ''),
            'layout_sections' => InvitationTemplates::normalizeSections($data['layout_sections'] ?? $invitation->layout_sections),
        ];

        if ($request->hasFile('cover_photo')) {
            $payload['cover_photo_url'] = ImageUploader::replacePublic($request->file('cover_photo'), 'invitations/photos', $invitation->cover_photo_url, 1600, 88);
        } elseif ($request->boolean('remove_cover_photo')) {
            $payload['cover_photo_url'] = null;
        }
        if ($request->hasFile('bride_photo')) {
            $payload['bride_photo_url'] = ImageUploader::replacePublic($request->file('bride_photo'), 'invitations/photos', $invitation->bride_photo_url, 1000, 88);
        } elseif ($request->boolean('remove_bride_photo')) {
            $payload['bride_photo_url'] = null;
        }
        if ($request->hasFile('groom_photo')) {
            $payload['groom_photo_url'] = ImageUploader::replacePublic($request->file('groom_photo'), 'invitations/photos', $invitation->groom_photo_url, 1000, 88);
        } elseif ($request->boolean('remove_groom_photo')) {
            $payload['groom_photo_url'] = null;
        }
        if ($request->hasFile('soundtrack_file')) {
            $payload['soundtrack_url'] = MediaStorage::replaceFile($request->file('soundtrack_file'), 'invitations/audio', $invitation->soundtrack_url);
            $payload['soundtrack_preset'] = 'custom';
            $payload['soundtrack_title'] = $payload['soundtrack_title'] ?: pathinfo($request->file('soundtrack_file')->getClientOriginalName(), PATHINFO_FILENAME);
        } elseif ($request->boolean('remove_soundtrack')) {
            $payload['soundtrack_url'] = null;
            if ($payload['soundtrack_preset'] === 'custom') {
                $payload['soundtrack_preset'] = 'romantic-piano';
            }
        } elseif (! empty($data['soundtrack_url']) && ($data['soundtrack_preset'] ?? '') === 'custom') {
            $payload['soundtrack_url'] = trim($data['soundtrack_url']);
        } elseif (($data['soundtrack_preset'] ?? '') !== 'custom') {
            $payload['soundtrack_url'] = null;
        }

        $invitation->update($payload);

        return redirect('/undangan-saya')->with('status', 'Pengaturan undangan digital & subdomain berhasil disimpan.');
    }

    public function uploadGallery(Request $request): RedirectResponse
    {
        $request->validate([
            'photos' => ['required', 'array', 'min:1', 'max:10'],
            'photos.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,mp4,webm,mov', 'max:40960'],
            'category' => ['nullable', 'string', 'max:50'],
            'caption' => ['nullable', 'string', 'max:255'],
        ], [
            'photos.*.mimes' => 'Format file galeri harus berupa foto (JPG/PNG/WebP/GIF) atau video (MP4/WebM/MOV).',
            'photos.*.max' => 'Ukuran setiap file foto atau video maksimal 40 MB.',
        ]);

        $user = $request->user();
        $profile = WeddingProfile::where('user_id', $user->id)->latest()->first();
        $album = $this->ensureAlbum($user, $profile);
        $nextOrder = (int) $album->media()->max('sort_order') + 1;

        foreach ($request->file('photos') as $mediaFile) {
            $isVideo = str_starts_with(strtolower((string) $mediaFile->getMimeType()), 'video/');
            $url = $isVideo
                ? MediaStorage::replaceFile($mediaFile, 'albums/media')
                : ImageUploader::replacePublic($mediaFile, 'albums/media', null, 1600, 88);

            AlbumMedia::create([
                'album_id' => $album->id,
                'url' => $url,
                'caption' => $request->input('caption') ?: null,
                'category' => $request->input('category') ?: 'prewedding',
                'sort_order' => $nextOrder++,
            ]);

            if (! $album->cover_url && ! $isVideo) {
                $album->update(['cover_url' => $url]);
            }
        }

        return redirect($request->input('return') === 'album' ? '/album' : '/undangan-saya#galeri')->with('status', 'Media galeri berhasil ditambahkan ke album.');
    }

    public function destroyGalleryPhoto(Request $request, string $id): RedirectResponse
    {
        $album = Album::where('user_id', $request->user()->id)->firstOrFail();
        $media = $album->media()->findOrFail($id);

        MediaStorage::deleteByUrl($media->url);
        $media->delete();

        if ($album->cover_url === $media->url) {
            $nextCover = $album->media()->get()->first(fn (AlbumMedia $item) => ! $item->isVideo())?->url;
            $album->update(['cover_url' => $nextCover]);
        }

        return redirect($request->input('return') === 'album' ? '/album' : '/undangan-saya#galeri')->with('status', 'Media dihapus dari album.');
    }

    public function pay(Request $request): RedirectResponse
    {
        $user = $request->user();
        $profile = WeddingProfile::where('user_id', $user->id)->latest()->first();
        $invitation = $this->ensureInvitation($user, $profile);

        if ($this->access->canPublish($user, $invitation)) {
            return redirect('/undangan-saya')->with('status', 'Akses undangan digital & subdomain Anda sudah aktif.');
        }

        $price = $this->access->price();
        if ($price <= 0) {
            return redirect('/undangan-saya');
        }

        if (! $this->midtrans->isConfigured()) {
            return back()->with('error', 'Pembayaran online belum dikonfigurasi. Silakan hubungi admin Ans Wedding.');
        }

        $existing = $user->invitationOrders()
            ->where('status', 'pending')
            ->where('amount', $price)
            ->whereNotNull('payment_url')
            ->where('created_at', '>', now()->subHours(23))
            ->first();

        if ($existing) {
            return redirect()->away($existing->payment_url);
        }

        $order = InvitationOrder::create([
            'user_id' => $user->id,
            'invitation_id' => $invitation->id,
            'order_number' => InvitationOrder::generateNumber(),
            'amount' => $price,
            'status' => 'pending',
            'method' => 'midtrans',
        ]);

        try {
            $snap = $this->midtrans->createInvitationTransaction($order);
        } catch (Throwable $e) {
            Log::error('Gagal membuat transaksi Midtrans undangan', ['order' => $order->order_number, 'error' => $e->getMessage()]);
            $order->update(['status' => 'failed']);

            return back()->with('error', 'Gagal menghubungi Midtrans. Silakan coba beberapa saat lagi.');
        }

        $order->update([
            'payment_url' => $snap['redirect_url'],
            'metadata' => ['snap_token' => $snap['token'] ?? null],
        ]);

        return redirect()->away($snap['redirect_url']);
    }

    public function preview(Request $request): View
    {
        $user = $request->user();
        $profile = WeddingProfile::where('user_id', $user->id)->latest()->first();
        $invitation = $this->ensureInvitation($user, $profile);
        $this->applyPreviewOverrides($request, $invitation);
        $album = Album::with('media')->where('user_id', $user->id)->first();
        $rsvps = $invitation->rsvps()->latest()->get();

        $rawTo = $request->query('to');

        return view('undangan.show', [
            'invitation' => $invitation,
            'album' => $album,
            'rsvps' => $rsvps,
            'guestName' => is_string($rawTo) ? trim($rawTo) : null,
            'isPreview' => true,
            'embed' => $request->boolean('embed'),
            'galleryOnly' => $request->boolean('galeri'),
            'rsvpAction' => url('/u/' . $invitation->subdomain . '/rsvp'),
            'galleryUrl' => url('/undangan-saya/preview?galeri=1'),
            'homeUrl' => url('/undangan-saya/preview'),
        ]);
    }

    /**
     * Pratinjau langsung dari studio (frame ponsel): terapkan pilihan template/warna/font dari query
     * hanya di memori, tanpa menyimpan ke database.
     */
    private function applyPreviewOverrides(Request $request, Invitation $invitation): void
    {
        $template = $request->query('template');
        if (is_string($template) && array_key_exists($template, InvitationTemplates::TEMPLATES)) {
            if ($template !== $invitation->template_key) {
                $invitation->theme_config = [];
            }
            $invitation->template_key = $template;
        }

        $overrides = $invitation->theme_config ?? [];
        foreach (['primary' => 'primary_color', 'accent' => 'accent_color'] as $param => $key) {
            $value = $request->query($param);
            if (is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value)) {
                $overrides[$key] = $value;
            }
        }
        $font = $request->query('font');
        if (is_string($font) && array_key_exists($font, InvitationTemplates::FONT_PAIRS)) {
            $overrides['font_pair'] = $font;
        }
        $invitation->theme_config = $overrides;
    }

    private function ensureInvitation($user, ?WeddingProfile $profile): Invitation
    {
        if ($existing = $user->invitation()->first()) {
            return $existing;
        }

        $bride = $profile?->bride_name ?: Str::before($user->full_name, ' ');
        $groom = $profile?->groom_name ?: 'Pasangan';
        $base = InvitationTemplates::normalizeSubdomain($bride . '-' . $groom);
        if (strlen($base) < 2 || in_array($base, InvitationTemplates::RESERVED_SUBDOMAINS, true)) {
            $base = 'undangan-' . Str::lower(Str::random(5));
        }

        $slug = $base;
        $i = 2;
        while (Invitation::where('subdomain', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return Invitation::create([
            'user_id' => $user->id,
            'wedding_profile_id' => $profile?->id,
            'subdomain' => $slug,
            'template_key' => 'classic-burgundy',
            'primary_feature' => 'invitation',
            'layout_sections' => InvitationTemplates::DEFAULT_SECTIONS,
            'theme_config' => [],
            'bride_name' => $profile?->bride_name ?: $user->full_name,
            'groom_name' => $profile?->groom_name ?: 'Nama Mempelai Pria',
            'event_date' => $profile?->wedding_date,
            'akad_venue' => $profile?->venue_name,
            'akad_address' => $profile?->wedding_location,
            'resepsi_venue' => $profile?->venue_name,
            'resepsi_address' => $profile?->wedding_location,
            'quote_text' => 'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan-pasangan agar kamu cenderung dan merasa tenteram kepadanya.',
            'quote_source' => 'QS. Ar-Rum: 21',
            'opening_message' => 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami.',
            'use_personal_photos' => true,
            'soundtrack_enabled' => true,
            'soundtrack_preset' => 'romantic-piano',
            'is_published' => true,
        ]);
    }

    private function ensureAlbum($user, ?WeddingProfile $profile): Album
    {
        return Album::firstOrCreate(
            ['user_id' => $user->id],
            [
                'wedding_profile_id' => $profile?->id,
                'title' => 'Album Pernikahan ' . ($profile?->bride_name ? $profile->bride_name . ' & ' . $profile->groom_name : $user->full_name),
                'description' => 'Momen bahagia perjalanan pernikahan kami.',
                'privacy' => 'public',
                'status' => 'active',
            ]
        );
    }
}
