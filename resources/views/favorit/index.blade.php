@extends('layouts.main')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.'); $empty = $packages->isEmpty() && $vendors->isEmpty() && $portfolios->isEmpty(); @endphp
<style>
    .fv-grid { display: grid; gap: 16px; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); }
    .fv-card { display: block; border-radius: 18px; overflow: hidden; background: #fff; border: 1px solid #EFE5E6; }
    .fv-card .img { aspect-ratio: 4/3; background: #F3EAEA; overflow: hidden; }
    .fv-card .img img { width: 100%; height: 100%; object-fit: cover; }
    .fv-card .b { padding: 12px 14px 14px; }
    .fv-h { font-family: 'Playfair Display', serif; font-size: 20px; color: #2a1c1f; margin: 28px 0 12px; }
</style>
<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl">
    <h1 class="font-headline-lg text-headline-lg text-primary">Favorit Saya</h1>
    <p class="text-on-surface-variant font-body-sm text-body-sm mt-1">Paket, vendor, dan portofolio yang Anda simpan untuk dibandingkan nanti.</p>

    @if($empty)
    <div style="margin-top:28px;padding:32px;border-radius:20px;background:#fff;border:1px solid #EFE5E6;text-align:center">
        <span class="material-symbols-outlined" style="font-size:40px;color:#470519;font-variation-settings:'wght' 300">favorite</span>
        <p style="margin-top:8px;font-weight:600">Belum ada favorit</p>
        <p class="text-on-surface-variant" style="font-size:13px">Tekan tombol <strong>Simpan</strong> di halaman paket, vendor, atau portofolio.</p>
        <a href="{{ url('/paket') }}" style="display:inline-block;margin-top:14px;padding:10px 20px;border-radius:999px;background:#470519;color:#fff;font-size:13px;font-weight:600">Jelajahi Paket</a>
    </div>
    @endif

    @if($packages->isNotEmpty())
    <h2 class="fv-h">Paket</h2>
    <div class="fv-grid">
        @foreach($packages as $package)
        <a href="{{ url('/paket/' . $package->slug) }}" class="fv-card">
            <div class="img">@include('partials.photo', ['src' => $package->cover_url, 'alt' => $package->name, 'class' => ''])</div>
            <div class="b"><p style="font-weight:600">{{ $package->name }}</p><p style="font-size:12px;color:#8a7a7d">{{ $package->vendor?->name }}</p><p style="font-weight:700;color:#470519;margin-top:6px">{{ $rp($package->base_price) }}</p></div>
        </a>
        @endforeach
    </div>
    @endif

    @if($vendors->isNotEmpty())
    <h2 class="fv-h">Vendor</h2>
    <div class="fv-grid">
        @foreach($vendors as $vendor)
        <a href="{{ url('/vendor/' . $vendor->slug) }}" class="fv-card">
            <div class="img">@include('partials.photo', ['src' => $vendor->cover_url ?? $vendor->logo_url, 'alt' => $vendor->name, 'class' => ''])</div>
            <div class="b"><p style="font-weight:600">{{ $vendor->name }}</p><p style="font-size:12px;color:#8a7a7d">{{ $vendor->city }}</p></div>
        </a>
        @endforeach
    </div>
    @endif

    @if($portfolios->isNotEmpty())
    <h2 class="fv-h">Portofolio</h2>
    <div class="fv-grid">
        @foreach($portfolios as $portfolio)
        <a href="{{ url('/portofolio/' . $portfolio->slug) }}" class="fv-card">
            <div class="img">@include('partials.photo', ['src' => $portfolio->cover_url, 'alt' => $portfolio->title, 'class' => ''])</div>
            <div class="b"><p style="font-weight:600">{{ $portfolio->couple_name ?: $portfolio->title }}</p><p style="font-size:12px;color:#8a7a7d">{{ $portfolio->location }}</p></div>
        </a>
        @endforeach
    </div>
    @endif
</div>
@endsection
