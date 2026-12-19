@extends('layouts.main')

@section('content')
<div class="w-full max-w-container-max mx-auto px-margin-mobile md:px-gutter py-6 md:py-section-desktop flex flex-col lg:flex-row gap-8 lg:gap-12">
    <!-- Sidebar Filters (Desktop/Tablet) -->
    <aside class="hidden md:block w-full lg:w-72 shrink-0">
        <div class="bg-surface-white border border-border-subtle rounded-xl p-6 lg:sticky lg:top-28">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-headline-md text-headline-md text-on-surface">Filter</h2>
                <a href="{{ url('/paket') }}" class="text-primary font-label-md text-label-md hover:underline">Reset</a>
            </div>
            <form action="{{ url('/paket') }}" class="space-y-8" method="GET">
                @include('paket._filter-fields', ['showSearch' => true, 'idPrefix' => ''])
            </form>
        </div>
    </aside>
    <!-- Product Grid Area -->
    <section class="flex-1 w-full">
        <!-- Heading & Meta -->
        <div class="mb-8">
            <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-on-surface mb-2">
                {{ \App\Support\SiteContent::text('packages_page_title') }}
            </h1>
            <p class="font-body-md text-body-md text-on-surface-variant">
                {{ \App\Support\SiteContent::text('packages_page_subtitle', [':total' => $packages->total()]) }}
            </p>
        </div>
        <!-- Active Filters Tags -->
        @php
            $tags = [];
            if (! empty($filters['q'])) $tags['q'] = '"' . $filters['q'] . '"';
            if (! empty($filters['kota'])) $tags['kota'] = $filters['kota'];
            if (isset($filters['harga_min'])) $tags['harga_min'] = '≥ Rp ' . number_format($filters['harga_min'], 0, ',', '.');
            if (isset($filters['harga_max'])) $tags['harga_max'] = '≤ Rp ' . number_format($filters['harga_max'], 0, ',', '.');
            if (! empty($filters['gaya'])) $tags['gaya'] = implode(', ', $filters['gaya']);
            if (! empty($filters['tamu'])) $tags['tamu'] = $guestRanges[$filters['tamu']][0];
        @endphp
        @if($tags)
        <div class="flex flex-wrap gap-2 mb-8">
            @foreach($tags as $key => $label)
            <span class="inline-flex items-center gap-1 px-3 py-1 bg-surface-variant text-on-surface-variant rounded-full font-label-sm text-label-sm">
                {{ $label }}
                <a href="{{ url('/paket') . '?' . http_build_query(\Illuminate\Support\Arr::except(request()->query(), [$key, 'page'])) }}" class="hover:text-primary" aria-label="Hapus filter"><span class="material-symbols-outlined text-[14px]">close</span></a>
            </span>
            @endforeach
        </div>
        @endif
        <!-- Grid 3 Columns -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($packages as $package)
            <!-- Card -->
            <a href="{{ url('/paket/' . $package->slug) }}" class="block bg-surface-white border border-border-subtle rounded-[16px] overflow-hidden flex flex-col hover:shadow-[0_4px_20px_rgba(31,27,28,0.08)] transition-shadow duration-300 group cursor-pointer">
                <div class="p-2 pb-0">
                    <div class="relative w-full h-64 rounded-[12px] overflow-hidden">
                        @include('partials.photo', ['src' => $package->cover_url, 'alt' => $package->name, 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out'])
                        @if($package->featured)
                        <div class="absolute top-3 left-3 flex gap-2">
                            <span class="bg-primary text-on-primary px-3 py-1 rounded-full font-label-sm text-label-sm">Eksklusif</span>
                        </div>
                        @endif
                        @if($package->total_reviews > 0)
                        <div class="absolute top-3 right-3 bg-surface-white/90 backdrop-blur-sm px-2 py-1 rounded-full flex items-center gap-1 shadow-sm">
                            <span class="material-symbols-outlined text-secondary text-[14px] icon-fill">star</span>
                            <span class="font-label-sm text-label-sm text-on-surface">{{ number_format($package->average_rating, 1) }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="p-5 flex flex-col grow">
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-1 line-clamp-2">{{ $package->name }}</h3>
                    <div class="flex items-center gap-1 text-on-surface-variant mb-2">
                        <span class="material-symbols-outlined text-[16px]">storefront</span>
                        <span class="font-body-sm text-body-sm">{{ $package->vendor?->name ?? 'Vendor Ans Wedding' }}</span>
                    </div>
                    @if($package->total_reviews > 0)
                    <div class="mb-3">
                        @include('partials.stars', ['rating' => $package->average_rating, 'count' => $package->total_reviews])
                    </div>
                    @endif
                    <div class="mt-auto pt-4 border-t border-border-subtle flex justify-between items-end">
                        <div class="flex flex-col">
                            <span class="font-label-sm text-label-sm text-on-surface-variant mb-0.5">Mulai dari</span>
                            <span class="font-label-md text-label-md text-primary font-bold">Rp {{ number_format($package->base_price, 0, ',', '.') }}</span>
                        </div>
                        <span class="text-primary group-hover:bg-primary/5 p-2 rounded-full transition-colors flex items-center justify-center" aria-hidden="true">
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </span>
                    </div>
                </div>
            </a>
            @empty
            <div class="col-span-full py-12 text-center text-on-surface-variant">
                <span class="material-symbols-outlined text-4xl mb-2 opacity-50">search_off</span>
                <p>Tidak ada paket yang cocok dengan filter Anda.</p>
            </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        @if($packages->hasPages())
        <div class="mt-xl pt-8 border-t border-border-subtle">
            {{ $packages->links() }}
        </div>
        @endif
    </section>
</div>

<!-- Laci Filter Mobile (dibuka dari ikon corong di navbar ponsel) -->
<div class="md:hidden" x-data="{ open: false }" @toggle-catalog-filter.window="open = !open" @keydown.escape.window="open = false">
    <div class="ma-sheet-bg" x-show="open" x-cloak x-transition.opacity @click="open = false"></div>
    <div class="ma-sheet" x-show="open" x-cloak role="dialog" aria-modal="true" aria-label="Filter Paket Pernikahan"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">
        <div class="grab"></div>
        <div class="flex items-center justify-between mb-5 px-1">
            <h2 class="font-headline-md text-headline-md text-primary">Filter Paket</h2>
            <div class="flex items-center gap-3">
                <a href="{{ url('/paket') }}" class="text-primary font-label-md text-xs hover:underline">Reset</a>
                <button type="button" @click="open = false" class="p-1 text-on-surface-variant hover:text-primary" aria-label="Tutup filter">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
        </div>
        <form action="{{ url('/paket') }}" class="space-y-6 pb-2" method="GET">
            @include('paket._filter-fields', ['showSearch' => false, 'idPrefix' => 'm-'])
        </form>
    </div>
</div>
@endsection
