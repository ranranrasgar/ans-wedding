@extends('layouts.main')

@section('content')
<div class="w-full max-w-container-max mx-auto px-margin-mobile md:px-gutter py-6 md:py-section-desktop">
    <div class="mb-6 md:mb-8">
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-on-surface mb-2">{{ \App\Support\SiteContent::text('vendors_page_title') }}</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">{{ \App\Support\SiteContent::text('vendors_page_subtitle', [':total' => $vendors->total()]) }}</p>
    </div>

    <!-- Filter (Desktop/Tablet) -->
    <form action="{{ url('/vendor') }}" method="GET" class="hidden md:grid bg-surface-white border border-border-subtle rounded-xl p-4 mb-8 grid-cols-4 gap-4 items-end">
        @include('vendor._filter-fields', ['showSearch' => true, 'idPrefix' => ''])
    </form>

    @php
        $vendorTags = [];
        if (! empty($filters['q'])) $vendorTags['q'] = '"' . $filters['q'] . '"';
        if (! empty($filters['kategori'])) {
            $catLabel = $categories->firstWhere('slug', $filters['kategori'])?->name ?? $filters['kategori'];
            $vendorTags['kategori'] = $catLabel;
        }
        if (! empty($filters['kota'])) $vendorTags['kota'] = $filters['kota'];
    @endphp
    @if($vendorTags)
    <div class="flex flex-wrap gap-2 mb-6">
        @foreach($vendorTags as $key => $label)
        <span class="inline-flex items-center gap-1 px-3 py-1 bg-surface-variant text-on-surface-variant rounded-full font-label-sm text-label-sm">
            {{ $label }}
            <a href="{{ url('/vendor') . '?' . http_build_query(\Illuminate\Support\Arr::except(request()->query(), [$key, 'page'])) }}" class="hover:text-primary" aria-label="Hapus filter"><span class="material-symbols-outlined text-[14px]">close</span></a>
        </span>
        @endforeach
    </div>
    @endif

    <!-- Grid Vendor -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($vendors as $vendor)
        <a href="{{ url('/vendor/' . $vendor->slug) }}" class="bg-surface-white rounded-[16px] overflow-hidden border border-border-subtle hover:shadow-[0_4px_20px_rgba(31,27,28,0.08)] transition-shadow group flex flex-col">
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
                    @if($vendor->verification_status === 'verified')
                    <span class="material-symbols-outlined text-secondary icon-fill text-base" title="Terverifikasi">verified</span>
                    @endif
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
                    <span class="material-symbols-outlined text-base">location_on</span>{{ $vendor->city }}
                </p>
                <div class="font-body-sm text-body-sm text-on-surface flex flex-wrap items-center gap-1.5">
                    @if($vendor->total_reviews > 0)
                        @include('partials.stars', ['rating' => $vendor->average_rating, 'count' => $vendor->total_reviews])
                    @else
                        <span class="inline-flex items-center gap-1">
                            <span class="material-symbols-outlined icon-fill text-secondary text-base">star</span>
                            <span>Belum ada ulasan</span>
                        </span>
                    @endif
                    <span class="text-on-surface-variant">· {{ $vendor->services_count }} layanan</span>
                </div>
            </div>
        </a>
        @empty
        <div class="col-span-full py-12 text-center text-on-surface-variant">
            <span class="material-symbols-outlined text-4xl mb-2 opacity-50">search_off</span>
            <p>Tidak ada vendor yang cocok dengan pencarian Anda.</p>
        </div>
        @endforelse
    </div>

    @if($vendors->hasPages())
    <div class="mt-xl pt-8 border-t border-border-subtle">
        {{ $vendors->links() }}
    </div>
    @endif
</div>

<!-- Laci Filter Mobile (dibuka dari ikon corong di navbar ponsel) -->
<div class="md:hidden" x-data="{ open: false }" @toggle-catalog-filter.window="open = !open" @keydown.escape.window="open = false">
    <div class="ma-sheet-bg" x-show="open" x-cloak x-transition.opacity @click="open = false"></div>
    <div class="ma-sheet" x-show="open" x-cloak role="dialog" aria-modal="true" aria-label="Filter Vendor Pernikahan"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">
        <div class="grab"></div>
        <div class="flex items-center justify-between mb-5 px-1">
            <h2 class="font-headline-md text-headline-md text-primary">Filter Vendor</h2>
            <button type="button" @click="open = false" class="p-1 text-on-surface-variant hover:text-primary" aria-label="Tutup filter">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form action="{{ url('/vendor') }}" method="GET" class="space-y-5 pb-2">
            @include('vendor._filter-fields', ['showSearch' => false, 'idPrefix' => 'm-'])
        </form>
    </div>
</div>
@endsection
