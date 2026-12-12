@extends('layouts.main')

@section('content')
<div class="bg-white min-h-screen pb-24">
    <!-- Header -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter pt-16 md:pt-24 pb-8 border-b border-border-subtle flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
        <div class="max-w-2xl">
            <h1 class="font-display-lg text-[40px] md:text-[64px] text-primary mb-4 leading-tight">{{ \App\Support\SiteContent::text('inspiration_page_title') }}</h1>
            <p class="font-body-md md:font-body-lg text-on-surface-variant">
                {{ \App\Support\SiteContent::text('inspiration_page_subtitle') }}
            </p>
        </div>
        <a href="{{ url('/paket/custom') }}" class="inline-flex items-center gap-2 bg-primary text-white font-label-md text-label-md px-6 py-3 rounded-full hover:bg-primary-container transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[20px]">auto_awesome</span>
            {{ \App\Support\SiteContent::text('home_hero_cta_secondary') }}
        </a>
    </section>

    <!-- Filter gaya -->
    @if($styles->isNotEmpty())
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-8">
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ url('/inspirasi') }}" class="border border-border-subtle font-label-md text-label-md px-5 py-2.5 rounded-full flex items-center gap-2 {{ $style ? 'bg-white text-on-surface-variant hover:bg-surface-container-lowest' : 'bg-surface-container-lowest text-on-surface shadow-sm' }}">
                <span class="material-symbols-outlined text-[18px]">grid_view</span> Semua
            </a>
            @foreach($styles as $item)
            <a href="{{ url('/inspirasi?gaya=' . urlencode($item)) }}" class="border border-border-subtle font-label-md text-label-md px-5 py-2.5 rounded-full {{ $style === $item ? 'bg-surface-container-lowest text-on-surface shadow-sm' : 'bg-white text-on-surface-variant hover:bg-surface-container-lowest' }}">{{ $item }}</a>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Galeri -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter {{ $styles->isEmpty() ? 'pt-8' : '' }}">
        @if($media->isEmpty())
        <p class="text-center font-body-md text-body-md text-on-surface-variant py-16">Belum ada foto inspirasi{{ $style ? ' untuk gaya ' . $style : '' }}.</p>
        @else
        <div class="columns-1 md:columns-2 lg:columns-3 gap-6 space-y-6">
            @foreach($media as $photo)
            <a href="{{ url('/portofolio/' . $photo->portfolio->slug) }}" class="block break-inside-avoid group rounded-[16px] overflow-hidden border border-border-subtle bg-surface-white">
                <img src="{{ $photo->url }}" alt="{{ $photo->caption ?: $photo->portfolio->title }}" loading="lazy" onerror="this.closest('a').remove()" class="w-full object-cover transition-transform duration-700 group-hover:scale-[1.02]">
                <div class="p-4">
                    @if($photo->caption)
                    <p class="font-label-md text-label-md text-on-surface mb-1">{{ $photo->caption }}</p>
                    @endif
                    <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $photo->portfolio->couple_name ?: $photo->portfolio->title }} · {{ $photo->portfolio->vendor->name }}</p>
                </div>
            </a>
            @endforeach
        </div>
        <div class="mt-10">{{ $media->links() }}</div>
        @endif
    </section>
</div>
@endsection
