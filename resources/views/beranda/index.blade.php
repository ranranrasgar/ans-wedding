@extends('layouts.main')

@section('content')
@include('beranda.mobile')
<div class="d-only">
<!-- Hero Section -->
<section class="relative pt-section-desktop pb-section-desktop px-gutter max-w-container-max mx-auto flex flex-col lg:flex-row items-center gap-12">
    <div class="lg:w-1/2 flex flex-col gap-6 z-10">
        <h1 class="font-display-lg text-display-lg md:font-display-lg text-primary">
            {{ \App\Support\SiteContent::text('home_hero_title') }}
        </h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
            {{ \App\Support\SiteContent::text('home_hero_subtitle') }}
        </p>
        <div class="flex flex-col sm:flex-row gap-4 mt-4">
            <a href="{{ url('/paket') }}" class="bg-primary text-on-primary font-label-md text-label-md px-8 py-4 rounded-DEFAULT hover:bg-primary-container transition-colors text-center inline-block">
                {{ \App\Support\SiteContent::text('home_hero_cta_primary') }}
            </a>
            <a href="{{ url('/paket/custom') }}" class="bg-transparent border border-secondary-fixed text-on-surface font-label-md text-label-md px-8 py-4 rounded-DEFAULT hover:bg-surface-variant transition-colors text-center inline-block">
                {{ \App\Support\SiteContent::text('home_hero_cta_secondary') }}
            </a>
        </div>
    </div>
    <div class="lg:w-1/2 w-full relative">
        <div class="aspect-[4/5] w-full rounded-xl overflow-hidden relative shadow-[0_4px_20px_rgba(31,27,28,0.06)]">
            <img class="w-full h-full object-cover object-top" alt="{{ \App\Support\SiteContent::text('home_hero_title') }}" src="{{ \App\Models\Setting::value('site_hero_image') ?: asset('images/hero-wedding.jpg') }}"/>
        </div>
        <div class="absolute -bottom-6 -left-4 md:-left-8 bg-surface-white p-5 rounded-lg shadow-xl max-w-[280px] border border-border-subtle hidden md:block z-20 animate-float">
            <div class="flex items-center gap-3 mb-2">
                <span class="material-symbols-outlined text-secondary icon-fill">verified</span>
                <span class="font-label-md text-label-md text-on-surface">{{ \App\Support\SiteContent::text('home_hero_badge_title') }}</span>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ \App\Support\SiteContent::text('home_hero_badge_text') }}</p>
        </div>
    </div>
</section>

<!-- Undangan Digital (layanan utama) -->
@php $invitationOffer = app(\App\Services\InvitationAccess::class)->publicOffer(); @endphp
<section class="px-gutter max-w-container-max mx-auto" style="margin-bottom:64px">
    <div style="display:grid;gap:28px;align-items:center;border-radius:28px;padding:36px 28px;background:linear-gradient(120deg,#470519 0%,#6b1730 55%,#8A6B3F 130%);color:#fff;overflow:hidden;position:relative">
        <div style="position:relative;z-index:1;max-width:640px">
            <span style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:999px;font-size:12px;font-weight:700;background:{{ $invitationOffer['is_free'] ? '#DCFCE7' : 'rgba(255,255,255,.15)' }};color:{{ $invitationOffer['is_free'] ? '#166534' : '#fff' }}">
                <span class="material-symbols-outlined" style="font-size:16px">mail</span>{{ $invitationOffer['headline'] }}
            </span>
            <h2 class="font-headline-lg" style="font-size:clamp(28px,4vw,40px);line-height:1.15;margin-top:16px;color:#fff">Undangan Digital &amp; Subdomain Pribadi</h2>
            <p style="margin-top:10px;font-size:15px;line-height:1.7;color:rgba(255,255,255,.85)">{{ $invitationOffer['detail'] }} Pilih dari {{ count(\App\Support\InvitationTemplates::TEMPLATES) }} template dengan RSVP, musik latar, galeri, dan amplop digital.</p>
            <div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:22px">
                <a href="{{ route('invitation.showcase') }}" style="background:#fff;color:#470519;padding:12px 24px;border-radius:999px;font-size:14px;font-weight:600">Lihat Template &amp; Demo</a>
                <a href="{{ auth()->check() ? route('invitation.edit') : route('register') }}" style="border:1px solid rgba(255,255,255,.6);color:#fff;padding:12px 24px;border-radius:999px;font-size:14px;font-weight:600">{{ auth()->check() ? 'Buat Undangan Saya' : 'Daftar & Buat Undangan' }}</a>
            </div>
        </div>
        <span class="material-symbols-outlined hidden md:block" aria-hidden="true" style="position:absolute;right:28px;bottom:-30px;font-size:220px;opacity:.12">favorite</span>
    </div>
</section>

<!-- Pilihan Untuk Hari Spesialmu -->
<section class="py-section-desktop px-gutter max-w-container-max mx-auto bg-surface-container-low rounded-xl">
    <div class="text-center mb-16">
        <h2 class="font-headline-lg text-headline-lg text-primary mb-4">{{ \App\Support\SiteContent::text('home_packages_title') }}</h2>
        <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mx-auto">{{ \App\Support\SiteContent::text('home_packages_subtitle') }}</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($featuredPackages as $package)
        <div class="bg-surface-white rounded-[16px] overflow-hidden shadow-[0_4px_20px_rgba(31,27,28,0.06)] border border-border-subtle group">
            <div class="p-2">
                <div class="aspect-[4/3] w-full rounded-[12px] overflow-hidden relative">
                    @include('partials.photo', ['src' => $package->cover_url, 'alt' => $package->name, 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-700'])
                    @if($package->featured)
                    <div class="absolute top-4 right-4 bg-secondary-fixed/90 backdrop-blur-sm px-3 py-1 rounded-full font-label-sm text-label-sm text-on-secondary-fixed">Premium</div>
                    @endif
                </div>
            </div>
            <div class="p-6">
                <h3 class="font-headline-md text-headline-md text-on-surface mb-1 line-clamp-1">{{ $package->name }}</h3>
                @if($package->total_reviews > 0)
                <div class="mb-2">
                    @include('partials.stars', ['rating' => $package->average_rating, 'count' => $package->total_reviews])
                </div>
                @endif
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-4 line-clamp-2">{{ $package->short_description ?? $package->description }}</p>
                <a href="{{ url('/paket/' . $package->slug) }}" class="text-primary font-label-md text-label-md border-b border-primary pb-1 hover:text-primary-container transition-colors w-fit block">Lihat Detail</a>
            </div>
        </div>
        @empty
        <div class="col-span-full py-8 text-center text-on-surface-variant">
            <p>Belum ada paket yang tersedia saat ini.</p>
        </div>
        @endforelse
    </div>
</section>

<!-- Kategori Layanan -->
@if($categories->isNotEmpty())
<section class="py-section-desktop px-gutter max-w-container-max mx-auto">
    <div class="text-center mb-12">
        <h2 class="font-headline-lg text-headline-lg text-primary mb-4">{{ \App\Support\SiteContent::text('home_categories_title') }}</h2>
        <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mx-auto">{{ \App\Support\SiteContent::text('home_categories_subtitle') }}</p>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
        @foreach($categories as $category)
        <a href="{{ url('/kategori/' . $category->slug) }}" class="bg-surface-white rounded-[16px] border border-border-subtle p-6 flex flex-col items-center text-center gap-3 shadow-[0_4px_20px_rgba(31,27,28,0.06)] hover:border-primary transition-colors">
            <span class="material-symbols-outlined text-secondary text-4xl">{{ $category->icon ?? 'celebration' }}</span>
            <span class="font-label-md text-label-md text-on-surface">{{ $category->name }}</span>
            <span class="font-body-sm text-body-sm text-on-surface-variant">{{ $category->services_count }} layanan</span>
        </a>
        @endforeach
    </div>
</section>
@endif

<!-- Vendor Pilihan -->
@if($featuredVendors->isNotEmpty())
<section class="py-section-desktop px-gutter max-w-container-max mx-auto bg-surface-container-low rounded-xl">
    <div class="text-center mb-12">
        <h2 class="font-headline-lg text-headline-lg text-primary mb-4">{{ \App\Support\SiteContent::text('home_vendors_title') }}</h2>
        <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mx-auto">{{ \App\Support\SiteContent::text('home_vendors_subtitle') }}</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($featuredVendors as $vendor)
        <a href="{{ url('/vendor/' . $vendor->slug) }}" class="bg-surface-white rounded-[16px] overflow-hidden border border-border-subtle shadow-[0_4px_20px_rgba(31,27,28,0.06)] group flex flex-col">
            <div class="aspect-[4/3] w-full overflow-hidden bg-surface-container-high flex items-center justify-center">
                @if($vendor->cover_url || $vendor->logo_url)
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="{{ $vendor->name }}" src="{{ $vendor->cover_url ?? $vendor->logo_url }}"/>
                @else
                <span class="font-display-lg text-display-lg text-primary">{{ mb_substr($vendor->name, 0, 1) }}</span>
                @endif
            </div>
            <div class="p-5 flex flex-col gap-2">
                <div class="flex items-center gap-1">
                    <h3 class="font-label-md text-label-md text-on-surface line-clamp-1">{{ $vendor->name }}</h3>
                    <span class="material-symbols-outlined text-secondary icon-fill text-base" title="Terverifikasi">verified</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $vendor->city }}</p>
                <p class="font-body-sm text-body-sm text-on-surface flex items-center gap-1">
                    @if($vendor->total_reviews > 0)
                        @include('partials.stars', ['rating' => $vendor->average_rating, 'count' => $vendor->total_reviews])
                    @else
                        <span class="material-symbols-outlined icon-fill text-secondary text-base">star</span>
                        <span class="text-on-surface-variant">Belum ada ulasan</span>
                    @endif
                </p>
            </div>
        </a>
        @endforeach
    </div>
</section>
@endif

<!-- Pernikahan Nyata -->
@if($featuredPortfolios->isNotEmpty())
<section class="py-section-desktop px-gutter max-w-container-max mx-auto">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-12">
        <div>
            <h2 class="font-headline-lg text-headline-lg text-primary mb-4">{{ \App\Support\SiteContent::text('home_portfolios_title') }}</h2>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">{{ \App\Support\SiteContent::text('home_portfolios_subtitle') }}</p>
        </div>
        <a href="{{ url('/portofolio') }}" class="text-primary font-label-md text-label-md border-b border-primary pb-1 hover:text-primary-container transition-colors w-fit">Lihat Semua Portofolio</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($featuredPortfolios as $portfolio)
        <div class="group">
            <div class="aspect-[4/5] w-full rounded-xl overflow-hidden mb-4 shadow-[0_4px_20px_rgba(31,27,28,0.06)]">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="{{ $portfolio->title }}" src="{{ $portfolio->cover_url }}"/>
            </div>
            <h3 class="font-headline-md text-headline-md text-on-surface mb-1 line-clamp-1">{{ $portfolio->title }}</h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">{{ $portfolio->location }}</p>
            @if($portfolio->vendor)
            <a href="{{ url('/vendor/' . $portfolio->vendor->slug) }}" class="font-body-sm text-body-sm text-primary hover:text-primary-container transition-colors">oleh {{ $portfolio->vendor->name }}</a>
            @endif
        </div>
        @endforeach
    </div>
</section>
@endif

<!-- Cara Kerja -->
<section class="py-section-desktop px-gutter max-w-container-max mx-auto bg-surface-container-low rounded-xl">
    <div class="text-center mb-12">
        <h2 class="font-headline-lg text-headline-lg text-primary mb-4">{{ \App\Support\SiteContent::text('home_how_title') }}</h2>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        @foreach([
            ['01', \App\Support\SiteContent::text('home_step_1_title'), \App\Support\SiteContent::text('home_step_1_desc')],
            ['02', \App\Support\SiteContent::text('home_step_2_title'), \App\Support\SiteContent::text('home_step_2_desc')],
            ['03', \App\Support\SiteContent::text('home_step_3_title'), \App\Support\SiteContent::text('home_step_3_desc')],
            ['04', \App\Support\SiteContent::text('home_step_4_title'), \App\Support\SiteContent::text('home_step_4_desc')],
        ] as [$step, $title, $desc])
        <div class="text-center flex flex-col items-center gap-3">
            <span class="font-display-lg text-display-lg text-secondary">{{ $step }}</span>
            <h3 class="font-headline-md text-headline-md text-on-surface">{{ $title }}</h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $desc }}</p>
        </div>
        @endforeach
    </div>
</section>

<!-- Call to Action -->
<section class="py-section-desktop px-gutter max-w-container-max mx-auto text-center">
    <div class="bg-surface-container-high py-24 px-8 rounded-2xl flex flex-col items-center max-w-4xl mx-auto">
        <h2 class="font-display-lg text-display-lg text-primary mb-6">{{ \App\Support\SiteContent::text('home_cta_title') }}</h2>
        <p class="font-body-lg text-body-lg text-on-surface-variant mb-10 max-w-2xl">{{ \App\Support\SiteContent::text('home_cta_subtitle') }}</p>
        <a href="{{ url('/paket') }}" class="bg-primary text-on-primary font-label-md text-label-md px-10 py-5 rounded-DEFAULT hover:bg-primary-container transition-colors text-lg inline-block">
            {{ \App\Support\SiteContent::text('home_cta_button') }}
        </a>
    </div>
</section>
</div>
@endsection
