@extends('layouts.admin')

@section('content')
<a href="{{ route('admin.clients') }}" class="text-[13px] text-on-surface-variant hover:text-[#6F1D33]">&larr; Semua klien</a>
<div class="mt-2 mb-8">
    <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519]">{{ $client->full_name }}</h2>
    <p class="text-[13px] text-on-surface-variant">{{ $client->email }} · {{ $client->phone ?? 'tanpa telepon' }} · bergabung {{ $client->created_at->translatedFormat('d M Y') }}</p>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <section class="bg-surface-white border border-border-subtle rounded-2xl p-6 text-[13px]">
        <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-3">Profil Pernikahan</h3>
        @if($profile)
        <dl class="space-y-2">
            <div><dt class="text-on-surface-variant">Pasangan</dt><dd class="font-semibold">{{ $profile->bride_name }} & {{ $profile->groom_name }}</dd></div>
            <div><dt class="text-on-surface-variant">Tanggal</dt><dd>{{ $profile->wedding_date?->translatedFormat('l, d F Y') ?? '-' }}</dd></div>
            <div><dt class="text-on-surface-variant">Tamu</dt><dd>{{ $profile->guest_count ?? '-' }}</dd></div>
            <div><dt class="text-on-surface-variant">Venue</dt><dd>{{ $profile->venue_name ?? '-' }}</dd></div>
        </dl>
        @else
        <p class="text-on-surface-variant">Klien belum mengisi profil pernikahan.</p>
        @endif
    </section>

    <section class="xl:col-span-2 bg-surface-white border border-border-subtle rounded-2xl p-6 overflow-x-auto">
        <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-3">Booking ({{ $bookings->count() }})</h3>
        @include('admin._booking-rows', ['bookings' => $bookings])
    </section>
</div>
@endsection
