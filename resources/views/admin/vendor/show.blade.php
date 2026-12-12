@extends('layouts.admin')

@section('content')
@php
    $verifyTone = ['verified' => 'ok', 'pending' => 'warn', 'rejected' => 'bad'];
    $statusTone = ['active' => 'ok', 'suspended' => 'bad'];
    $btn = 'px-4 py-2 rounded-full text-[12px] font-semibold border transition-colors';
@endphp
<a href="{{ route('admin.vendors') }}" class="text-[13px] text-on-surface-variant hover:text-[#6F1D33]">&larr; Semua vendor</a>
<div class="mt-2 mb-8 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519]">{{ $vendor->name }}</h2>
        <p class="text-[13px] text-on-surface-variant">{{ $vendor->city }}{{ $vendor->province ? ', ' . $vendor->province : '' }} · terdaftar {{ $vendor->created_at->translatedFormat('d M Y') }}</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        @include('admin._badge', ['text' => $verification[$vendor->verification_status] ?? $vendor->verification_status, 'tone' => $verifyTone[$vendor->verification_status] ?? 'muted'])
        @include('admin._badge', ['text' => $statuses[$vendor->status] ?? $vendor->status, 'tone' => $statusTone[$vendor->status] ?? 'muted'])
        <a href="{{ route('admin.vendors.pdf', $vendor->id) }}" target="_blank" class="px-3.5 py-1.5 rounded-full bg-[#470519] text-white text-[12px] font-semibold hover:bg-[#6F1D33] transition-colors">
            Cetak PDF Client
        </a>
        <a href="{{ route('admin.vendors.pdf', [$vendor->id, 'download' => 1]) }}" class="px-3.5 py-1.5 rounded-full border border-[#6F1D33]/40 text-[#6F1D33] text-[12px] font-semibold hover:bg-[#6F1D33] hover:text-white transition-colors">
            Unduh PDF
        </a>
        <a href="{{ route('admin.vendors.edit', $vendor->id) }}" class="px-3.5 py-1.5 rounded-full border border-border-subtle bg-surface-white text-on-surface text-[12px] font-semibold hover:border-[#6F1D33] transition-colors">
            Edit Vendor
        </a>
        <form method="POST" action="{{ route('admin.vendors.destroy', $vendor->id) }}" onsubmit="return confirm('Hapus vendor {{ addslashes($vendor->name) }} dari direktori?')">
            @csrf @method('DELETE')
            <button type="submit" class="px-3.5 py-1.5 rounded-full border border-red-200 bg-surface-white text-red-700 text-[12px] font-semibold hover:bg-red-50 transition-colors">
                Hapus
            </button>
        </form>
    </div>
</div>

@include('admin._flash')

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="xl:col-span-2 space-y-6">
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-3">Profil</h3>
            <p class="text-[13px] mb-4 whitespace-pre-line">{{ $vendor->description ?: 'Belum ada deskripsi.' }}</p>
            <dl class="grid grid-cols-2 gap-3 text-[13px]">
                <div><dt class="text-on-surface-variant">Pemilik</dt><dd>{{ $vendor->user?->full_name ?? '-' }}</dd></div>
                <div><dt class="text-on-surface-variant">Email</dt><dd>{{ $vendor->email ?? '-' }}</dd></div>
                <div><dt class="text-on-surface-variant">Telepon</dt><dd>{{ $vendor->phone ?? '-' }}</dd></div>
                <div><dt class="text-on-surface-variant">Rating</dt><dd>{{ number_format($vendor->average_rating, 1) }} ({{ $vendor->total_reviews }} ulasan)</dd></div>
            </dl>
        </section>

        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-3">Layanan ({{ $vendor->services->count() }})</h3>
            @forelse($vendor->services as $service)
            <div class="flex justify-between gap-4 py-2 border-b border-border-subtle last:border-0 text-[13px]">
                <span>{{ $service->name }} <span class="text-on-surface-variant">· {{ $service->category?->name }}</span></span>
                <span class="whitespace-nowrap">Rp {{ number_format($service->price, 0, ',', '.') }} @if($service->status !== 'active')<span class="text-on-surface-variant">(nonaktif)</span>@endif</span>
            </div>
            @empty
            <p class="text-[13px] text-on-surface-variant">Belum ada layanan.</p>
            @endforelse
        </section>

        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6 overflow-x-auto">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-3">Booking Terbaru</h3>
            @include('admin._booking-rows', ['bookings' => $bookings])
        </section>
    </div>

    <aside class="space-y-6">
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-2">Verifikasi</h3>
            <p class="text-[12px] text-on-surface-variant mb-4">Vendor terverifikasi mendapat lencana dan tampil di "Vendor Pilihan".</p>
            <div class="flex flex-wrap gap-2">
                @foreach(['verified' => 'Verifikasi', 'rejected' => 'Tolak', 'pending' => 'Kembalikan ke Menunggu'] as $value => $label)
                @continue($vendor->verification_status === $value)
                <form method="POST" action="{{ route('admin.vendors.verification', $vendor->id) }}">
                    @csrf
                    <input type="hidden" name="verification_status" value="{{ $value }}">
                    <button class="{{ $btn }} {{ $value === 'verified' ? 'bg-[#6F1D33] text-white border-[#6F1D33]' : 'border-border-subtle hover:border-[#6F1D33]' }}">{{ $label }}</button>
                </form>
                @endforeach
            </div>
        </section>

        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-2">Status Akun</h3>
            <p class="text-[12px] text-on-surface-variant mb-4">Vendor nonaktif atau ditangguhkan tidak tampil di katalog dan tidak bisa dipesan.</p>
            <div class="flex flex-wrap gap-2">
                @foreach($statuses as $value => $label)
                @continue($vendor->status === $value)
                <form method="POST" action="{{ route('admin.vendors.status', $vendor->id) }}">
                    @csrf
                    <input type="hidden" name="status" value="{{ $value }}">
                    <button class="{{ $btn }} border-border-subtle hover:border-[#6F1D33]">Jadikan {{ $label }}</button>
                </form>
                @endforeach
            </div>
        </section>

        <a href="{{ url('/vendor/' . $vendor->slug) }}" target="_blank" class="block text-center text-[13px] font-semibold text-[#6F1D33] hover:underline">Lihat profil publik &rarr;</a>
    </aside>
</div>
@endsection
