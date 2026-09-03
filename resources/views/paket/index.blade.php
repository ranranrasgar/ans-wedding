@extends('layouts.main')

@section('content')
<div class="w-full max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop flex flex-col lg:flex-row gap-8 lg:gap-12">
    <!-- Sidebar Filters -->
    <aside class="w-full lg:w-72 shrink-0">
        <div class="bg-surface-white border border-border-subtle rounded-xl p-6 lg:sticky lg:top-28">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-headline-md text-headline-md text-on-surface">Filter</h2>
                <button class="text-primary font-label-md text-label-md hover:underline">Reset</button>
            </div>
            <form action="#" class="space-y-8" method="GET">
                <!-- Filter: Lokasi -->
                <div class="space-y-3">
                    <label class="font-label-md text-label-md text-on-surface block">Lokasi</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none" style="font-size: 20px;">location_on</span>
                        <select class="w-full bg-surface border border-border-subtle text-on-surface font-body-sm text-body-sm rounded-lg pl-10 pr-4 py-2.5 focus:border-secondary focus:ring-1 focus:ring-secondary appearance-none outline-none transition-colors">
                            <option value="">Semua Lokasi</option>
                            <option value="jakarta">Jakarta</option>
                            <option value="bali">Bali</option>
                            <option value="bandung">Bandung</option>
                            <option value="surabaya">Surabaya</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none" style="font-size: 20px;">keyboard_arrow_down</span>
                    </div>
                </div>
                <!-- Filter: Rentang Harga -->
                <div class="space-y-3">
                    <label class="font-label-md text-label-md text-on-surface block">Rentang Harga (Rp)</label>
                    <div class="flex items-center gap-2">
                        <div class="relative flex-1">
                            <input class="w-full bg-surface border border-border-subtle text-on-surface font-body-sm text-body-sm rounded-lg px-3 py-2.5 focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-colors placeholder:text-outline-variant" placeholder="Min" type="text"/>
                        </div>
                        <span class="text-outline">-</span>
                        <div class="relative flex-1">
                            <input class="w-full bg-surface border border-border-subtle text-on-surface font-body-sm text-body-sm rounded-lg px-3 py-2.5 focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-colors placeholder:text-outline-variant" placeholder="Max" type="text"/>
                        </div>
                    </div>
                </div>
                <!-- Filter: Gaya Pernikahan -->
                <div class="space-y-3">
                    <label class="font-label-md text-label-md text-on-surface block">Gaya Pernikahan</label>
                    <div class="space-y-2">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex items-center justify-center w-5 h-5">
                                <input class="peer appearance-none w-5 h-5 border border-outline rounded-[4px] checked:bg-primary checked:border-primary transition-all cursor-pointer" type="checkbox"/>
                                <span class="material-symbols-outlined absolute text-on-primary text-[14px] opacity-0 peer-checked:opacity-100 pointer-events-none icon-fill">check</span>
                            </div>
                            <span class="font-body-sm text-body-sm text-text-variant group-hover:text-on-surface transition-colors">Modern</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex items-center justify-center w-5 h-5">
                                <input class="peer appearance-none w-5 h-5 border border-outline rounded-[4px] checked:bg-primary checked:border-primary transition-all cursor-pointer" type="checkbox"/>
                                <span class="material-symbols-outlined absolute text-on-primary text-[14px] opacity-0 peer-checked:opacity-100 pointer-events-none icon-fill">check</span>
                            </div>
                            <span class="font-body-sm text-body-sm text-text-variant group-hover:text-on-surface transition-colors">Tradisional</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex items-center justify-center w-5 h-5">
                                <input class="peer appearance-none w-5 h-5 border border-outline rounded-[4px] checked:bg-primary checked:border-primary transition-all cursor-pointer" type="checkbox"/>
                                <span class="material-symbols-outlined absolute text-on-primary text-[14px] opacity-0 peer-checked:opacity-100 pointer-events-none icon-fill">check</span>
                            </div>
                            <span class="font-body-sm text-body-sm text-text-variant group-hover:text-on-surface transition-colors">Intimate / Minimalist</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative flex items-center justify-center w-5 h-5">
                                <input class="peer appearance-none w-5 h-5 border border-outline rounded-[4px] checked:bg-primary checked:border-primary transition-all cursor-pointer" type="checkbox"/>
                                <span class="material-symbols-outlined absolute text-on-primary text-[14px] opacity-0 peer-checked:opacity-100 pointer-events-none icon-fill">check</span>
                            </div>
                            <span class="font-body-sm text-body-sm text-text-variant group-hover:text-on-surface transition-colors">Outdoor / Rustic</span>
                        </label>
                    </div>
                </div>
                <!-- Filter: Jumlah Tamu -->
                <div class="space-y-3">
                    <label class="font-label-md text-label-md text-on-surface block">Jumlah Tamu</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none" style="font-size: 20px;">groups</span>
                        <select class="w-full bg-surface border border-border-subtle text-on-surface font-body-sm text-body-sm rounded-lg pl-10 pr-4 py-2.5 focus:border-secondary focus:ring-1 focus:ring-secondary appearance-none outline-none transition-colors">
                            <option value="">Pilih Estimasi</option>
                            <option value="50-100">&lt; 100 Tamu (Intimate)</option>
                            <option value="100-300">100 - 300 Tamu</option>
                            <option value="300-500">300 - 500 Tamu</option>
                            <option value="500+">&gt; 500 Tamu (Grand)</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none" style="font-size: 20px;">keyboard_arrow_down</span>
                    </div>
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
                Eksplorasi Layanan Pernikahan
            </h1>
            <p class="font-body-md text-body-md text-on-surface-variant">
                Menampilkan 42 paket eksklusif yang disesuaikan dengan visi romantis Anda.
            </p>
        </div>
        <!-- Active Filters Tags -->
        <div class="flex flex-wrap gap-2 mb-8">
            <span class="inline-flex items-center gap-1 px-3 py-1 bg-surface-variant text-on-surface-variant rounded-full font-label-sm text-label-sm">
                Jakarta <button class="hover:text-primary"><span class="material-symbols-outlined text-[14px]">close</span></button>
            </span>
            <span class="inline-flex items-center gap-1 px-3 py-1 bg-surface-variant text-on-surface-variant rounded-full font-label-sm text-label-sm">
                Modern <button class="hover:text-primary"><span class="material-symbols-outlined text-[14px]">close</span></button>
            </span>
        </div>
        <!-- Grid 3 Columns -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($packages as $package)
            <!-- Card -->
            <a href="{{ url('/paket/' . $package->slug) }}" class="block bg-surface-white border border-border-subtle rounded-[16px] overflow-hidden flex flex-col hover:shadow-[0_4px_20px_rgba(31,27,28,0.08)] transition-shadow duration-300 group cursor-pointer">
                <div class="p-2 pb-0">
                    <div class="relative w-full h-64 rounded-[12px] overflow-hidden">
                        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" alt="{{ $package->name }}" src="{{ $package->cover_url ?? 'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=2070' }}"/>
                        @if($package->featured)
                        <div class="absolute top-3 left-3 flex gap-2">
                            <span class="bg-primary text-on-primary px-3 py-1 rounded-full font-label-sm text-label-sm">Eksklusif</span>
                        </div>
                        @endif
                        <div class="absolute top-3 right-3 bg-surface-white/90 backdrop-blur-sm px-2 py-1 rounded-full flex items-center gap-1 shadow-sm">
                            <span class="material-symbols-outlined text-secondary text-[14px] icon-fill">star</span>
                            <span class="font-label-sm text-label-sm text-on-surface">{{ number_format($package->average_rating, 1) }}</span>
                        </div>
                    </div>
                </div>
                <div class="p-5 flex flex-col grow">
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-1 line-clamp-2">{{ $package->name }}</h3>
                    <div class="flex items-center gap-1 text-on-surface-variant mb-4">
                        <span class="material-symbols-outlined text-[16px]">storefront</span>
                        <span class="font-body-sm text-body-sm">{{ $package->vendor->name ?? 'Unknown Vendor' }}</span>
                    </div>
                    <div class="mt-auto pt-4 border-t border-border-subtle flex justify-between items-end">
                        <div class="flex flex-col">
                            <span class="font-label-sm text-label-sm text-on-surface-variant mb-0.5">Mulai dari</span>
                            <span class="font-label-md text-label-md text-primary font-bold">Rp {{ number_format($package->base_price, 0, ',', '.') }}</span>
                        </div>
                        <button class="text-primary hover:bg-primary/5 p-2 rounded-full transition-colors flex items-center justify-center">
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </button>
                    </div>
                </div>
            </a>
            @empty
            <div class="col-span-full py-12 text-center text-on-surface-variant">
                <span class="material-symbols-outlined text-4xl mb-2 opacity-50">search_off</span>
                <p>Belum ada paket yang tersedia saat ini.</p>
            </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        <div class="mt-xl pt-8 border-t border-border-subtle flex justify-center items-center gap-2">
            <button class="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-variant transition-colors disabled:opacity-50" disabled="">
                <span class="material-symbols-outlined">chevron_left</span>
            </button>
            <button class="w-10 h-10 rounded-full flex items-center justify-center bg-primary text-on-primary font-label-md text-label-md">1</button>
            <button class="w-10 h-10 rounded-full flex items-center justify-center text-on-surface hover:bg-surface-variant transition-colors font-label-md text-label-md">2</button>
            <button class="w-10 h-10 rounded-full flex items-center justify-center text-on-surface hover:bg-surface-variant transition-colors font-label-md text-label-md">3</button>
            <span class="w-10 h-10 flex items-center justify-center text-on-surface-variant">...</span>
            <button class="w-10 h-10 rounded-full flex items-center justify-center text-on-surface hover:bg-surface-variant transition-colors font-label-md text-label-md">7</button>
            <button class="w-10 h-10 rounded-full flex items-center justify-center text-on-surface hover:bg-surface-variant transition-colors">
                <span class="material-symbols-outlined">chevron_right</span>
            </button>
        </div>
    </section>
</div>
@endsection
