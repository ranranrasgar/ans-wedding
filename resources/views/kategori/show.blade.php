@extends('layouts.main')

@section('content')
<div class="w-full max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop">
    <div class="mb-8">
        <a href="{{ url('/') }}" class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary">Beranda</a>
        <span class="font-body-sm text-body-sm text-on-surface-variant">/ Kategori</span>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-on-surface mt-2 mb-2">{{ $category->name }}</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">
            {{ $category->description ?? 'Layanan ' . $category->name . ' dari vendor mitra Ans Wedding.' }}
            ({{ $services->total() }} layanan)
        </p>

        <form method="GET" action="{{ url('/kategori/' . $category->slug) }}" class="mt-6 grid grid-cols-1 sm:grid-cols-4 gap-3 bg-surface-white border border-border-subtle rounded-2xl p-4">
            <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama layanan atau vendor..." class="bg-surface border border-border-subtle rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-primary">
            <input name="kota" value="{{ $filters['kota'] ?? '' }}" placeholder="Filter kota (mis. Bandung, Jakarta)" class="bg-surface border border-border-subtle rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-primary">
            <select name="urut" class="bg-surface border border-border-subtle rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-primary">
                <option value="harga_terendah" @selected(($filters['urut'] ?? 'harga_terendah') === 'harga_terendah')>Harga Terendah</option>
                <option value="harga_tertinggi" @selected(($filters['urut'] ?? '') === 'harga_tertinggi')>Harga Tertinggi</option>
                <option value="terbaru" @selected(($filters['urut'] ?? '') === 'terbaru')>Terbaru</option>
            </select>
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 bg-primary text-on-primary font-label-md text-sm py-2 px-4 rounded-lg hover:bg-primary-container transition-colors">Cari</button>
                @if(!empty($filters['q']) || !empty($filters['kota']) || !empty($filters['urut']))
                <a href="{{ url('/kategori/' . $category->slug) }}" class="text-xs text-on-surface-variant hover:text-primary px-2">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($services as $service)
        <div class="bg-surface-white border border-border-subtle rounded-[16px] overflow-hidden flex flex-col hover:border-primary transition-colors">
            <div class="p-2 pb-0">
                <a href="{{ url('/layanan/' . $service->slug) }}" class="block aspect-[4/3] w-full rounded-[12px] overflow-hidden bg-surface-container-high">
                    @if($image = $service->media->sortBy('sort_order')->first())
                    <img class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" alt="{{ $image->alt_text ?? $service->name }}" src="{{ $image->url }}"/>
                    @endif
                </a>
            </div>
            <div class="p-5 flex flex-col grow">
                <a href="{{ url('/layanan/' . $service->slug) }}" class="font-headline-md text-headline-md text-on-surface hover:text-primary transition-colors mb-1 line-clamp-2">{{ $service->name }}</a>
                <a href="{{ url('/vendor/' . $service->vendor->slug) }}" class="flex items-center gap-1 text-on-surface-variant hover:text-primary mb-2">
                    <span class="material-symbols-outlined text-[16px]">storefront</span>
                    <span class="font-body-sm text-body-sm">{{ $service->vendor->name }} · {{ $service->vendor->city }}</span>
                </a>
                @if(($service->reviews_count ?? 0) > 0)
                <div class="mb-2">
                    @include('partials.stars', ['rating' => $service->reviews_avg_rating, 'count' => $service->reviews_count])
                </div>
                @endif
                <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mb-3">{{ $service->short_description }}</p>
                @if($latestReview = $service->reviews->first())
                <div class="mb-4 p-3 rounded-xl bg-surface border border-border-subtle text-xs text-on-surface-variant">
                    <p class="italic line-clamp-2">"{{ $latestReview->comment }}"</p>
                    <p class="mt-1 text-[11px] font-medium text-primary">— {{ $latestReview->user?->full_name ?? 'Pasangan Terverifikasi' }}</p>
                </div>
                @endif
                <div class="mt-auto pt-4 border-t border-border-subtle">
                    <span class="font-label-sm text-label-sm text-on-surface-variant block mb-0.5">{{ $service->price_type === 'starting_from' ? 'Mulai dari' : 'Harga' }}</span>
                    <span class="font-label-md text-label-md text-primary font-bold">
                        Rp {{ number_format($service->price, 0, ',', '.') }}@if($service->unit)<span class="font-normal text-on-surface-variant"> / {{ $service->unit }}</span>@endif
                    </span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-12 text-center text-on-surface-variant">
            <p>Belum ada layanan di kategori ini.</p>
        </div>
        @endforelse
    </div>

    @if($services->hasPages())
    <div class="mt-xl pt-8 border-t border-border-subtle">
        {{ $services->links() }}
    </div>
    @endif
</div>
@endsection
