@extends('layouts.main')

@section('content')
@php
    $title = $portfolio->couple_name ?: $portfolio->title;
    $gallery = $portfolio->media->where('media_type', 'image')->values();
    $details = array_filter([
        ['calendar_today', 'Tanggal Pernikahan', $portfolio->wedding_date?->translatedFormat('d F Y')],
        ['location_on', 'Lokasi', $portfolio->location],
        ['palette', 'Gaya', $portfolio->wedding_style],
        ['groups', 'Tamu', $portfolio->guest_count ? number_format($portfolio->guest_count, 0, ',', '.') . ' undangan' : null],
    ], fn ($row) => filled($row[2]));
@endphp

<!-- Hero -->
<section class="relative w-full h-[60vh] md:h-[75vh] flex flex-col justify-end text-center pb-16 overflow-hidden bg-white">
    @include('partials.photo', ['src' => $portfolio->cover_url ?? $gallery->first()?->url, 'alt' => $title, 'class' => 'absolute inset-0 w-full h-full object-cover object-center'])
    <div class="absolute inset-x-0 bottom-0 h-3/5 bg-gradient-to-t from-white via-white/90 to-transparent pointer-events-none"></div>
    <div class="relative z-10 px-margin-mobile md:px-gutter max-w-4xl mx-auto">
        <span class="font-title-caps text-title-caps text-secondary font-semibold tracking-[0.1em] mb-4 uppercase inline-block">Kisah Nyata</span>
        <h1 class="font-display-lg text-[44px] md:text-[72px] text-primary mb-4 leading-none">{{ $title }}</h1>
        <div class="mb-3">@include('partials.favorite-button', ['type' => 'portfolio', 'id' => $portfolio->id])</div>
        @if($portfolio->couple_name && $portfolio->title !== $portfolio->couple_name)
        <p class="font-body-lg text-body-lg text-on-surface-variant">{{ $portfolio->title }}</p>
        @endif
    </div>
</section>

<!-- Konten -->
<section class="bg-white w-full pt-12 pb-16 md:pb-24">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            <div class="lg:col-span-4 flex flex-col gap-8">
                @if($details)
                <div class="bg-surface-container-lowest border border-border-subtle rounded-2xl p-6 md:p-8 shadow-[0_4px_20px_rgba(31,27,28,0.04)]">
                    <ul class="flex flex-col gap-6">
                        @foreach($details as [$icon, $label, $value])
                        <li class="flex items-start gap-4">
                            <span class="material-symbols-outlined text-secondary">{{ $icon }}</span>
                            <div>
                                <div class="font-label-sm text-[12px] text-on-surface-variant uppercase tracking-wider mb-1">{{ $label }}</div>
                                <div class="font-body-md text-on-surface font-medium">{{ $value }}</div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="bg-surface-container-lowest border border-border-subtle rounded-2xl p-6 md:p-8 shadow-[0_4px_20px_rgba(31,27,28,0.04)]">
                    <h3 class="font-headline-md text-headline-md text-primary mb-6">Vendor Terlibat</h3>
                    <ul class="flex flex-col gap-4">
                        @foreach($vendors as $vendor)
                        <li class="border-b border-border-subtle pb-4 last:border-0 last:pb-0">
                            <a href="{{ url('/vendor/' . $vendor->slug) }}" class="flex justify-between items-center group">
                                <div>
                                    <div class="font-label-sm text-[12px] text-on-surface-variant mb-1">
                                        {{ $portfolio->services->where('vendor_id', $vendor->id)->pluck('category.name')->filter()->unique()->implode(', ') ?: $vendor->city }}
                                    </div>
                                    <div class="font-label-md text-on-surface group-hover:text-primary transition-colors">{{ $vendor->name }}</div>
                                </div>
                                <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">chevron_right</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="lg:col-span-8">
                <h2 class="font-headline-lg text-headline-lg text-[32px] md:text-[40px] text-primary mb-8 leading-tight">{{ $portfolio->title }}</h2>
                <div class="font-body-md text-body-md text-on-surface-variant leading-relaxed whitespace-pre-line">{{ $portfolio->description ?: 'Vendor belum menuliskan cerita untuk pernikahan ini.' }}</div>
            </div>
        </div>
    </div>
</section>

<!-- Galeri -->
@if($gallery->isNotEmpty())
<section class="bg-surface-white w-full py-16 md:py-24 border-t border-border-subtle">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter">
        <div class="text-center mb-12">
            <h2 class="font-headline-lg text-headline-lg text-[32px] text-primary mb-4">Momen yang Terabadikan</h2>
            <p class="font-body-md text-body-md text-on-surface-variant">{{ $gallery->count() }} foto dari pernikahan {{ $title }}.</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 auto-rows-[220px]">
            @foreach($gallery as $photo)
            <figure class="{{ $loop->first ? 'md:row-span-2' : '' }} rounded-2xl overflow-hidden bg-surface-dim relative">
                <img src="{{ $photo->url }}" alt="{{ $photo->caption ?: $title }}" loading="lazy" onerror="this.closest('figure').remove()" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                @if($photo->caption)
                <figcaption class="absolute bottom-0 inset-x-0 p-3 bg-gradient-to-t from-black/60 to-transparent text-on-primary font-body-sm text-body-sm">{{ $photo->caption }}</figcaption>
                @endif
            </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Portofolio terkait -->
@if($related->isNotEmpty())
<section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-16">
    <h2 class="font-headline-lg text-headline-lg text-primary mb-8">Kisah Lainnya</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($related as $item)
        <a href="{{ url('/portofolio/' . $item->slug) }}" class="group block rounded-[16px] overflow-hidden border border-border-subtle bg-surface-white">
            <div class="aspect-[4/3] overflow-hidden">
                @include('partials.photo', ['src' => $item->cover_url, 'alt' => $item->title, 'class' => 'w-full h-full object-cover transition-transform duration-700 group-hover:scale-105'])
            </div>
            <div class="p-5">
                <h3 class="font-headline-md text-headline-md text-on-surface">{{ $item->couple_name ?: $item->title }}</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $item->location }}</p>
            </div>
        </a>
        @endforeach
    </div>
</section>
@endif

<!-- CTA -->
<section class="bg-[#FAF5F5] py-20 text-center px-margin-mobile">
    <div class="max-w-2xl mx-auto flex flex-col items-center">
        <h2 class="font-headline-lg text-headline-lg md:text-[40px] text-primary mb-6">Wujudkan Kisah Anda Sendiri</h2>
        <p class="font-body-md text-body-md text-on-surface-variant mb-10">Pilih paket siap pakai atau rangkai sendiri layanan dari vendor-vendor kami.</p>
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ url('/vendor/' . $portfolio->vendor->slug) }}" class="bg-primary text-on-primary font-label-md text-label-md px-8 py-4 rounded hover:bg-primary-container transition-colors">Lihat {{ $portfolio->vendor->name }}</a>
            <a href="{{ url('/paket/custom') }}" class="border border-border-subtle font-label-md text-label-md px-8 py-4 rounded hover:border-secondary transition-colors">Bangun Pernikahanmu</a>
        </div>
    </div>
</section>
@endsection
