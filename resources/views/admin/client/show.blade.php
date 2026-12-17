@extends('layouts.admin')

@section('content')
@php
    $statusTone = ['active' => 'ok', 'pending' => 'warn', 'suspended' => 'bad', 'blocked' => 'bad'];
@endphp

<a href="{{ route('admin.clients') }}" class="text-[13px] text-on-surface-variant hover:text-[#6F1D33]">&larr; Semua klien</a>

<div class="mt-2 mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519]">{{ $client->full_name }}</h2>
        <p class="text-[13px] text-on-surface-variant">
            {{ $client->email }} · {{ $client->phone ?? 'tanpa telepon' }} · bergabung {{ $client->created_at->translatedFormat('d M Y') }}
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        @include('admin._badge', ['text' => $statuses[$client->status] ?? $client->status, 'tone' => $statusTone[$client->status] ?? 'muted'])
        <a href="{{ route('admin.clients.edit', $client->id) }}" class="px-3.5 py-1.5 rounded-full border border-border-subtle bg-surface-white text-on-surface text-[12px] font-semibold hover:border-[#6F1D33] transition-colors">
            Edit Client
        </a>
        @if(! $client->hasRole('admin'))
            @if(in_array($client->status, ['suspended', 'blocked'], true))
            <form method="POST" action="{{ route('admin.clients.status', $client->id) }}">
                @csrf
                <input type="hidden" name="status" value="active">
                <button type="submit" class="px-3.5 py-1.5 rounded-full border border-emerald-200 bg-surface-white text-emerald-700 text-[12px] font-semibold hover:bg-emerald-50 transition-colors">
                    Aktifkan Akun
                </button>
            </form>
            @else
            <form method="POST" action="{{ route('admin.clients.status', $client->id) }}" onsubmit="return confirm('Tangguhkan (suspend) client {{ addslashes($client->full_name ?: $client->email) }}?')">
                @csrf
                <input type="hidden" name="status" value="suspended">
                <button type="submit" class="px-3.5 py-1.5 rounded-full border border-amber-200 bg-surface-white text-amber-800 text-[12px] font-semibold hover:bg-amber-50 transition-colors">
                    Suspend
                </button>
            </form>
            @endif
            @if($client->status !== 'blocked')
            <form method="POST" action="{{ route('admin.clients.status', $client->id) }}" onsubmit="return confirm('Blokir permanen client {{ addslashes($client->full_name ?: $client->email) }}?')">
                @csrf
                <input type="hidden" name="status" value="blocked">
                <button type="submit" class="px-3.5 py-1.5 rounded-full border border-border-subtle bg-surface-white text-on-surface-variant text-[12px] font-semibold hover:border-red-300 hover:text-red-700 transition-colors">
                    Blokir
                </button>
            </form>
            @endif
            <form method="POST" action="{{ route('admin.clients.destroy', $client->id) }}" onsubmit="return confirm('Hapus client {{ addslashes($client->full_name ?: $client->email) }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="px-3.5 py-1.5 rounded-full border border-red-200 bg-surface-white text-red-700 text-[12px] font-semibold hover:bg-red-50 transition-colors">
                    Hapus
                </button>
            </form>
        @endif
    </div>
</div>

@include('admin._flash')

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="space-y-6">
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6 text-[13px]">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-3">Profil Pernikahan</h3>
            @if($profile)
            <dl class="space-y-2">
                <div><dt class="text-on-surface-variant">Pasangan</dt><dd class="font-semibold">{{ $profile->bride_name }} &amp; {{ $profile->groom_name }}</dd></div>
                <div><dt class="text-on-surface-variant">Tanggal</dt><dd>{{ $profile->wedding_date?->translatedFormat('l, d F Y') ?? '-' }}</dd></div>
                <div><dt class="text-on-surface-variant">Tamu</dt><dd>{{ $profile->guest_count ?? '-' }}</dd></div>
                <div><dt class="text-on-surface-variant">Venue</dt><dd>{{ $profile->venue_name ?? '-' }}</dd></div>
                @if($profile->wedding_location)
                <div><dt class="text-on-surface-variant">Lokasi</dt><dd>{{ $profile->wedding_location }}</dd></div>
                @endif
            </dl>
            @else
            <p class="text-on-surface-variant">Klien belum mengisi profil pernikahan.</p>
            @endif

            <div class="mt-6 pt-5 border-t border-border-subtle space-y-2">
                <h4 class="font-semibold text-[#470519]">Undangan Digital &amp; Subdomain</h4>
                @if($invitation)
                    <p>Subdomain: <span class="font-mono font-semibold break-all">{{ $invitation->subdomain }}.{{ config('app.base_domain') }}</span></p>
                    <p>Status Akses: <span class="font-semibold {{ $invitationStatus['unlocked'] ? 'text-emerald-700' : 'text-amber-700' }}">{{ $invitationStatus['unlocked'] ? 'Aktif' : 'Belum Aktif' }}</span></p>
                    <p class="text-[12px] text-on-surface-variant">{{ $invitationStatus['reason'] }}</p>
                    <form method="POST" action="{{ route('admin.clients.invitation-access', $client->id) }}" class="pt-2">
                        @csrf @method('PATCH')
                        <button type="submit" class="px-3.5 py-1.5 rounded-full text-[12px] font-semibold {{ $invitation->admin_complimentary ? 'bg-surface-variant text-on-surface' : 'bg-[#6F1D33] text-white' }}">
                            {{ $invitation->admin_complimentary ? 'Cabut Akses Manual Admin' : 'Aktifkan Subdomain Manual' }}
                        </button>
                    </form>
                @else
                    <p class="text-on-surface-variant">Belum membuat undangan digital.</p>
                @endif
            </div>
        </section>

        @if(! $client->hasRole('admin'))
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6 text-[13px]">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-2">Kontrol Status Akun</h3>
            <p class="text-[12px] text-on-surface-variant mb-4">Akun yang ditangguhkan atau diblokir akan otomatis keluar dari sesi dan tidak dapat masuk melalui formulir email maupun Google.</p>
            <div class="flex flex-wrap gap-2">
                @foreach(['active' => ['Aktifkan', 'border-emerald-200 text-emerald-700 hover:bg-emerald-50'], 'suspended' => ['Suspend', 'border-amber-200 text-amber-800 hover:bg-amber-50'], 'blocked' => ['Blokir', 'border-red-200 text-red-700 hover:bg-red-50']] as $st => [$btnLabel, $cls])
                    @if($client->status !== $st)
                    <form method="POST" action="{{ route('admin.clients.status', $client->id) }}">
                        @csrf
                        <input type="hidden" name="status" value="{{ $st }}">
                        <button type="submit" class="px-3.5 py-1.5 rounded-full border text-[12px] font-semibold transition-colors {{ $cls }}">{{ $btnLabel }}</button>
                    </form>
                    @endif
                @endforeach
            </div>
        </section>
        @endif
    </div>

    <section class="xl:col-span-2 bg-surface-white border border-border-subtle rounded-2xl p-6 overflow-x-auto">
        <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-3">Booking ({{ $bookings->count() }})</h3>
        @include('admin._booking-rows', ['bookings' => $bookings])
    </section>
</div>
@endsection
