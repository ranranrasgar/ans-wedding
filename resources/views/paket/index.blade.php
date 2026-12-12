@extends('layouts.main')

@section('content')
<div class="w-full max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop flex flex-col lg:flex-row gap-8 lg:gap-12">
    <!-- Sidebar Filters -->
    @php $input = 'w-full bg-surface border border-border-subtle text-on-surface font-body-sm text-body-sm rounded-lg px-3 py-2.5 focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-colors placeholder:text-outline-variant'; @endphp
    <aside class="w-full lg:w-72 shrink-0">
        <div class="bg-surface-white border border-border-subtle rounded-xl p-6 lg:sticky lg:top-28">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-headline-md text-headline-md text-on-surface">Filter</h2>
                <a href="{{ url('/paket') }}" class="text-primary font-label-md text-label-md hover:underline">Reset</a>
            </div>
            <form action="{{ url('/paket') }}" class="space-y-8" method="GET">
                <!-- Filter: Cari -->
                <div class="space-y-3">
                    <label for="q" class="font-label-md text-label-md text-on-surface block">Cari Paket</label>
                    <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="{{ $input }}" placeholder="Nama paket..." type="search"/>
                </div>
                <!-- Filter: Lokasi -->
                <div class="space-y-3">
                    <label for="kota" class="font-label-md text-label-md text-on-surface block">Lokasi Vendor</label>
                    <input id="kota" name="kota" value="{{ $filters['kota'] ?? '' }}" class="{{ $input }}" placeholder="Contoh: Jakarta" type="text"/>
                </div>
                <!-- Filter: Rentang Harga -->
                <div class="space-y-3">
                    <label class="font-label-md text-label-md text-on-surface block">Rentang Harga (Rp)</label>
                    <div class="flex items-center gap-2">
                        <input name="harga_min" value="{{ $filters['harga_min'] ?? '' }}" class="{{ $input }}" placeholder="Min" type="number" min="0" step="1000000"/>
                        <span class="text-outline">-</span>
                        <input name="harga_max" value="{{ $filters['harga_max'] ?? '' }}" class="{{ $input }}" placeholder="Max" type="number" min="0" step="1000000"/>
                    </div>
                </div>
                <!-- Filter: Gaya Pernikahan -->
                @if($styles->isNotEmpty())
                <div class="space-y-3">
                    <label class="font-label-md text-label-md text-on-surface block">Gaya Pernikahan</label>
                    <div class="space-y-2">
                        @foreach($styles as $style)
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex items-center justify-center w-5 h-5">
                                <input name="gaya[]" value="{{ $style }}" @checked(in_array($style, $filters['gaya'] ?? [])) class="peer appearance-none w-5 h-5 border border-outline rounded-[4px] checked:bg-primary checked:border-primary transition-all cursor-pointer" type="checkbox"/>
                                <span class="material-symbols-outlined absolute text-on-primary text-[14px] opacity-0 peer-checked:opacity-100 pointer-events-none icon-fill">check</span>
                            </div>
                            <span class="font-body-sm text-body-sm text-text-variant group-hover:text-on-surface transition-colors">{{ $style }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endif
                <!-- Filter: Jumlah Tamu -->
                <div class="space-y-3">
                    <label for="tamu" class="font-label-md text-label-md text-on-surface block">Jumlah Tamu</label>
                    <select id="tamu" name="tamu" class="{{ $input }}">
                        <option value="">Semua</option>
                        @foreach($guestRanges as $key => [$label])
                        <option value="{{ $key }}" @selected(($filters['tamu'] ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Urutkan -->
                <div class="space-y-3">
                    <label for="urut" class="font-label-md text-label-md text-on-surface block">Urutkan</label>
                    <select id="urut" name="urut" class="{{ $input }}">
                        @foreach($sorts as $key => $label)
                        <option value="{{ $key }}" @selected(($filters['urut'] ?? 'rekomendasi') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="w-full bg-primary text-on-primary font-label-md text-label-md py-3 rounded-full hover:bg-primary-container transition-colors mt-4" type="submit">
                    Terapkan Filter
                </button>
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
                        <span class="font-body-sm text-body-sm">{{ $package->vendor->name ?? 'Unknown Vendor' }}</span>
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
@endsection
