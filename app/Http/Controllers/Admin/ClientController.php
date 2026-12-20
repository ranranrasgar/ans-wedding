<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\WeddingProfile;
use App\Services\InvitationAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** Klien = user dengan role customer. */
class ClientController extends Controller
{
    public const STATUS = [
        'active' => 'Aktif',
        'suspended' => 'Ditangguhkan',
        'blocked' => 'Diblokir',
        'pending' => 'Menunggu',
    ];

    public const SORT_COLUMNS = [
        'full_name' => 'full_name',
        'bookings_count' => 'bookings_count',
        'status' => 'status',
        'created_at' => 'created_at',
    ];

    public function __construct(private InvitationAccess $access)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(self::STATUS))],
            'sort' => ['nullable', Rule::in(array_keys(self::SORT_COLUMNS))],
            'dir' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);

        $term = trim((string) ($filters['q'] ?? ''));
        $sort = $filters['sort'] ?? 'created_at';
        $dir = $filters['dir'] ?? 'desc';

        $clients = User::whereHas('roles', fn ($q) => $q->where('name', 'customer'))
            ->withCount('bookings')
            ->with([
                'weddingProfiles' => fn ($q) => $q->latest(),
                'invitation',
            ])
            ->when($term !== '', fn ($q) => $q->where(function ($w) use ($term) {
                $w->where('full_name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%")
                    ->orWhereHas('weddingProfiles', fn ($p) => $p
                        ->where('bride_name', 'like', "%{$term}%")
                        ->orWhere('groom_name', 'like', "%{$term}%"));
            }))
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->orderBy(self::SORT_COLUMNS[$sort], $dir)
            ->when($sort !== 'created_at', fn ($q) => $q->latest('created_at'))
            ->paginate(20)
            ->withQueryString();

        return view('admin.client.index', [
            'clients' => $clients,
            'term' => $term,
            'filters' => $filters,
            'statuses' => self::STATUS,
            'sort' => $sort,
            'dir' => $dir,
        ]);
    }

    public function show(string $id)
    {
        $client = User::with(['invitation', 'roles'])->findOrFail($id);

        return view('admin.client.show', [
            'client' => $client,
            'profile' => WeddingProfile::where('user_id', $client->id)->latest()->first(),
            'bookings' => Booking::with(['vendor', 'weddingProfile'])->where('user_id', $client->id)->latest()->get(),
            'invitation' => $client->invitation,
            'invitationStatus' => $this->access->statusSummary($client, $client->invitation),
            'statuses' => self::STATUS,
        ]);
    }

    public function edit(string $id)
    {
        $client = User::with('roles')->findOrFail($id);

        return view('admin.client.edit', [
            'client' => $client,
            'profile' => WeddingProfile::where('user_id', $client->id)->latest()->first(),
            'statuses' => self::STATUS,
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $client = User::with('roles')->findOrFail($id);

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($client->id)],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9][0-9 \-]{7,}$/', Rule::unique(User::class)->ignore($client->id)],
            'gender' => ['nullable', Rule::in(['male', 'female'])],
            'status' => ['required', Rule::in(array_keys(self::STATUS))],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'bride_name' => ['nullable', 'string', 'max:150'],
            'groom_name' => ['nullable', 'string', 'max:150'],
            'wedding_date' => ['nullable', 'date'],
            'guest_count' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'venue_name' => ['nullable', 'string', 'max:255'],
            'wedding_location' => ['nullable', 'string', 'max:1000'],
        ], [
            'phone.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda hubung, atau + di depan.',
            'phone.unique' => 'Nomor WhatsApp sudah dipakai oleh akun lain.',
        ]);

        if (($client->is($request->user()) || $client->hasRole('admin')) && $data['status'] !== 'active') {
            return back()->withInput()->with('error', 'Akun admin tidak dapat ditangguhkan atau diblokir.');
        }

        DB::transaction(function () use ($client, $data) {
            $userPayload = [
                'full_name' => trim($data['full_name']),
                'email' => $data['email'],
                'phone' => ! empty($data['phone']) ? trim($data['phone']) : null,
                'gender' => $data['gender'] ?? null,
                'status' => $data['status'],
            ];

            if (! empty($data['password'])) {
                $userPayload['password'] = Hash::make($data['password']);
            }

            $client->update($userPayload);

            $profileFields = ['bride_name', 'groom_name', 'wedding_date', 'guest_count', 'venue_name', 'wedding_location'];
            $hasProfileInput = collect($profileFields)->contains(fn ($f) => filled($data[$f] ?? null));
            $profile = WeddingProfile::where('user_id', $client->id)->latest()->first();

            if ($profile || $hasProfileInput) {
                $profilePayload = [
                    'bride_name' => array_key_exists('bride_name', $data) ? $data['bride_name'] : $profile?->bride_name,
                    'groom_name' => array_key_exists('groom_name', $data) ? $data['groom_name'] : $profile?->groom_name,
                    'wedding_date' => array_key_exists('wedding_date', $data) ? $data['wedding_date'] : $profile?->wedding_date,
                    'guest_count' => array_key_exists('guest_count', $data) ? $data['guest_count'] : $profile?->guest_count,
                    'venue_name' => array_key_exists('venue_name', $data) ? $data['venue_name'] : $profile?->venue_name,
                    'wedding_location' => array_key_exists('wedding_location', $data) ? $data['wedding_location'] : $profile?->wedding_location,
                ];

                if ($profile) {
                    $profile->update($profilePayload);
                } else {
                    $client->weddingProfiles()->create($profilePayload);
                }
            }
        });

        if (in_array($data['status'], ['suspended', 'blocked'], true)) {
            $client->revokeSessions();
        }

        return redirect()->route('admin.clients.show', $client->id)
            ->with('status', 'Data client "' . $client->full_name . '" berhasil diperbarui.');
    }

    public function updateStatus(Request $request, string $id): RedirectResponse
    {
        $client = User::with('roles')->findOrFail($id);
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(self::STATUS))],
        ]);

        if (($client->is($request->user()) || $client->hasRole('admin')) && $data['status'] !== 'active') {
            return back()->with('error', 'Akun admin tidak dapat ditangguhkan atau diblokir.');
        }

        $client->update(['status' => $data['status']]);

        if (in_array($data['status'], ['suspended', 'blocked'], true)) {
            $client->revokeSessions();
        }

        $label = self::STATUS[$data['status']] ?? $data['status'];

        return back()->with('status', 'Status client "' . $client->full_name . '" diubah menjadi ' . $label . '.');
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $client = User::with('roles')->findOrFail($id);

        if ($client->is($request->user()) || $client->hasRole('admin')) {
            return back()->with('error', 'Akun admin tidak dapat dihapus.');
        }

        $name = $client->full_name ?: $client->email;
        $client->update(['status' => 'blocked']);
        $client->revokeSessions();
        $client->delete();

        return redirect()->route('admin.clients')
            ->with('status', 'Client "' . $name . '" telah dihapus.');
    }

    public function toggleInvitationAccess(Request $request, string $id): RedirectResponse
    {
        $client = User::with('invitation')->findOrFail($id);
        if (! $client->invitation) {
            return back()->with('error', 'Klien ini belum membuat draft undangan digital.');
        }

        $next = ! $client->invitation->admin_complimentary;
        $client->invitation->update(['admin_complimentary' => $next]);

        if ($next) {
            app(\App\Services\NotificationHub::class)->invitationActivated($client->invitation->fresh());
        }

        return back()->with('status', $next ? 'Akses undangan & subdomain klien diaktifkan oleh Admin.' : 'Akses manual admin dicabut (mengikuti aturan normal).');
    }
}
