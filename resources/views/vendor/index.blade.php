@extends('layouts.main')

@section('content')
@php $input = 'w-full bg-surface border border-border-subtle text-on-surface font-body-sm text-body-sm rounded-lg px-3 py-2.5 focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-colors placeholder:text-outline-variant'; @endphp
<div class="w-full max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop">
    <div class="mb-8">
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-on-surface mb-2">{{ \App\Support\SiteContent::text('vendors_page_title') }}</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">{{ \App\Support\SiteContent::text('vendors_page_subtitle', [':total' => $vendors->total()]) }}</p>
    </div>

    <!-- Filter -->
    <form action="{{ url('/vendor') }}" method="GET" class="bg-surface-white border border-border-subtle rounded-xl p-4 mb-8 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label for="q" class="font-label-md text-label-md text-on-surface block mb-2">Cari Vendor</label>
            <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Nama vendor..." class="{{ $input }}"/>
        </div>
        <div>
            <label for="kategori" class="font-label-md text-label-md text-on-surface block mb-2">Kategori Layanan</label>
            <select id="kategori" name="kategori" class="{{ $input }}">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                <option value="{{ $category->slug }}" @selected(($filters['kategori'] ?? '') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="kota" class="font-label-md text-label-md text-on-surface block mb-2">Kota</label>
            <input id="kota" name="kota" type="text" value="{{ $filters['kota'] ?? '' }}" placeholder="Contoh: Jakarta" class="{{ $input }}"/>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-primary text-on-primary font-label-md text-label-md py-2.5 rounded-full hover:bg-primary-container transition-colors">Cari</button>
            <a href="{{ url('/vendor') }}" class="px-4 py-2.5 text-primary font-label-md text-label-md hover:underline">Reset</a>
        </div>
    </form>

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
@endsection
