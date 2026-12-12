@extends('layouts.main')

@section('content')
<div class="bg-surface pb-xl">

    <!-- Header -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter pt-16 md:pt-24 pb-12 flex flex-col items-center text-center">
        <span class="font-title-caps text-title-caps text-secondary font-semibold tracking-[0.1em] mb-4 uppercase">{{ \App\Support\SiteContent::text('portfolio_page_kicker') }}</span>
        <h1 class="font-display-lg text-display-lg md:text-[64px] text-primary mb-6">{{ \App\Support\SiteContent::text('portfolio_page_title') }}</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
            {{ \App\Support\SiteContent::text('portfolio_page_subtitle') }}
        </p>
    </section>

    <!-- Filter gaya -->
    @if($styles->isNotEmpty())
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter mb-12 flex justify-center">
        <div class="flex flex-wrap justify-center items-center gap-2 md:gap-4 font-label-md text-label-md">
            <a href="{{ url('/portofolio') }}" class="px-6 py-2 rounded-full transition-colors {{ $style ? 'text-on-surface-variant hover:text-primary hover:bg-surface-variant/50' : 'bg-surface-variant text-on-surface' }}">Semua</a>
            @foreach($styles as $item)
            <a href="{{ url('/portofolio?gaya=' . urlencode($item)) }}" class="px-6 py-2 rounded-full transition-colors {{ $style === $item ? 'bg-surface-variant text-on-surface' : 'text-on-surface-variant hover:text-primary hover:bg-surface-variant/50' }}">{{ $item }}</a>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Grid -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter mb-16">
        @if($portfolios->isEmpty())
        <p class="text-center font-body-md text-body-md text-on-surface-variant py-16">Belum ada portofolio{{ $style ? ' dengan gaya ' . $style : '' }}.</p>
        @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-[300px] md:auto-rows-[360px]">
            @foreach($portfolios as $portfolio)
            <a href="{{ url('/portofolio/' . $portfolio->slug) }}" class="{{ $loop->first ? 'md:row-span-2' : '' }} relative group overflow-hidden rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] bg-surface-dim block">
                @include('partials.photo', ['src' => $portfolio->cover_url, 'alt' => $portfolio->title, 'class' => 'w-full h-full object-cover transition-transform duration-700 group-hover:scale-105'])
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="absolute bottom-0 left-0 p-6 md:p-8 w-full">
                    @if($portfolio->wedding_style)
                    <span class="inline-block mb-2 px-3 py-1 rounded-full bg-surface-white/20 backdrop-blur-sm text-on-primary font-label-sm text-label-sm">{{ $portfolio->wedding_style }}</span>
                    @endif
                    <h3 class="font-display-lg text-on-primary mb-1 text-2xl md:text-3xl">{{ $portfolio->couple_name ?: $portfolio->title }}</h3>
                    <p class="font-body-sm text-body-sm text-surface flex flex-wrap items-center gap-x-3 opacity-90">
                        @if($portfolio->location)<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">location_on</span>{{ $portfolio->location }}</span>@endif
                        <span>oleh {{ $portfolio->vendor->name }}</span>
                    </p>
                </div>
            </a>
            @endforeach
        </div>
        <div class="mt-10">{{ $portfolios->links() }}</div>
        @endif
    </section>
</div>
@endsection
