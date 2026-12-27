@extends('layouts.main')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $budget = collect(\App\Support\WeddingPlan::BUDGETS)->first(fn ($b) => (int) $b['min'] === (int) $profile->budget_min);
    $style = \App\Support\WeddingPlan::STYLES[$profile->wedding_style]['label'] ?? $profile->wedding_style;
@endphp
<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl">
    <p style="font-size:12px;letter-spacing:.16em;text-transform:uppercase;color:#8A6B3F">Rencana pernikahan Anda siap</p>
    <h1 class="font-headline-lg text-headline-lg text-primary" style="margin-top:6px">Pilihan yang cocok untuk Anda</h1>
    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:14px">
        @foreach(array_filter([$profile->wedding_date?->translatedFormat('d F Y'), $budget['label'] ?? null, $profile->guest_count ? $profile->guest_count . ' tamu' : null, $style]) as $chip)
        <span style="padding:7px 14px;border-radius:999px;background:#fff;border:1px solid #EDE2E3;font-size:13px">{{ $chip }}</span>
        @endforeach
        <a href="{{ route('onboarding') }}" style="padding:7px 14px;font-size:13px;color:#470519;font-weight:600">Ubah</a>
    </div>

    <div style="display:grid;gap:16px;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));margin-top:24px">
        @forelse($packages as $package)
        <a href="{{ url('/paket/' . $package->slug) }}" style="display:block;border-radius:18px;overflow:hidden;background:#fff;border:1px solid #EFE5E6">
            <div style="aspect-ratio:4/3;background:#F3EAEA;overflow:hidden">@include('partials.photo', ['src' => $package->cover_url, 'alt' => $package->name, 'class' => 'w-full h-full object-cover'])</div>
            <div style="padding:12px 14px 14px">
                <p style="font-weight:600">{{ $package->name }}</p>
                <p style="font-size:12px;color:#8a7a7d">{{ $package->vendor?->name }}{{ $package->wedding_style ? ' · ' . $package->wedding_style : '' }}{{ $package->guest_capacity ? ' · ' . $package->guest_capacity . ' tamu' : '' }}</p>
                <p style="font-weight:700;color:#470519;margin-top:6px">{{ $rp($package->base_price) }}</p>
            </div>
        </a>
        @empty
        <p class="text-on-surface-variant">Belum ada paket yang cocok. Coba <a href="{{ url('/paket/custom') }}" class="text-primary underline">bangun pernikahan sendiri</a> dari layanan per vendor.</p>
        @endforelse
    </div>

    <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:28px">
        <a href="{{ url('/paket') }}" style="padding:12px 22px;border-radius:999px;background:#470519;color:#fff;font-weight:600;font-size:14px">Lihat Semua Paket</a>
        <a href="{{ url('/paket/custom') }}" style="padding:12px 22px;border-radius:999px;border:1px solid #E3D4D6;color:#470519;font-weight:600;font-size:14px">Bangun Sendiri</a>
        <a href="{{ url('/dashboard') }}" style="padding:12px 22px;color:#470519;font-weight:600;font-size:14px">Ke Dashboard</a>
    </div>
</div>
@endsection
