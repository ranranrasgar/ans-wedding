@extends('layouts.main')

@section('content')
<div class="bg-surface pb-xl">
    
    <!-- Hero Banner -->
    <div class="relative w-full h-[300px] md:h-[400px]">
        <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1522337660859-02fbefca4702?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="{{ $vendor->name }} Banner">
    </div>

    <div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter relative -mt-16 md:-mt-24 mb-section-desktop">
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12">
            
            <!-- Main Content (Left) -->
            <div class="w-full lg:w-2/3 flex flex-col gap-12">
                
                <!-- Vendor Info Card -->
                <div class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-6 md:p-8 flex flex-col sm:flex-row items-center sm:items-start justify-between gap-6">
                    <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
                        <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-surface-white shadow-sm shrink-0">
                            <!-- Placeholder Logo -->
                            <div class="w-full h-full bg-surface-variant flex items-center justify-center font-display-md text-primary text-2xl">
                                {{ strtoupper(substr($vendor->name, 0, 2)) }}
                            </div>
                        </div>
                        <div class="text-center sm:text-left">
                            <h1 class="font-display-lg text-display-lg text-on-surface mb-1">{{ $vendor->name }}</h1>
                            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-4 font-body-sm text-body-sm text-on-surface-variant">
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">location_on</span> {{ $vendor->city }}</span>
                                @if($vendor->verification_status === 'verified')
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-secondary icon-fill">verified</span> Vendor Terverifikasi</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="bg-secondary-fixed/30 text-on-secondary-fixed px-4 py-2 rounded-full flex items-center gap-2 font-label-md text-label-md">
                        <span class="material-symbols-outlined text-secondary icon-fill">star</span> {{ number_format($vendor->average_rating, 1) }} <span class="font-normal text-on-surface-variant opacity-80">({{ $vendor->total_reviews }} Ulasan)</span>
                    </div>
                </div>

                <!-- Tentang Vendor -->
                <section>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface border-b border-border-subtle pb-4 mb-6">Tentang Vendor</h2>
                    <div class="font-body-md text-body-md text-on-surface-variant space-y-4">
                        <p>{{ $vendor->description }}</p>
                    </div>
                </section>

                <!-- Layanan & Harga -->
                <section>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface border-b border-border-subtle pb-4 mb-6">Layanan & Harga</h2>
                    <div class="flex flex-col gap-4">
                        
                        @forelse($vendor->services as $service)
                        <div class="bg-surface-white border border-border-subtle rounded-[16px] p-4 flex flex-col sm:flex-row gap-6 hover:shadow-[0_4px_20px_rgba(31,27,28,0.06)] transition-shadow">
                            <div class="w-full sm:w-40 h-32 rounded-[12px] bg-surface-variant overflow-hidden shrink-0 flex items-center justify-center">
                                @if(count($service->media) > 0)
                                <img src="{{ $service->media[0]->file_url }}" alt="{{ $service->name }}" class="w-full h-full object-cover">
                                @else
                                <span class="material-symbols-outlined text-[32px] text-on-surface-variant opacity-50">category</span>
                                @endif
                            </div>
                            <div class="flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-2 mb-2">
                                        <h3 class="font-headline-md text-headline-md text-on-surface">{{ $service->name }}</h3>
                                        <span class="font-label-md text-label-md text-primary font-bold shrink-0 {{ $loop->first ? 'bg-primary/10 px-3 py-1 rounded-full w-fit' : '' }}">
                                            Rp {{ number_format($service->base_price, 0, ',', '.') }} {{ $service->price_unit ? '/ ' . $service->price_unit : '' }}
                                        </span>
                                    </div>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">{{ $service->short_description ?? $service->description }}</p>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="p-6 bg-surface-variant/30 border border-border-subtle rounded-[16px] text-center text-on-surface-variant">
                            Belum ada layanan yang ditambahkan.
                        </div>
                        @endforelse

                    </div>
                </section>

                <!-- Portofolio -->
                <section class="mt-8">
                    <div class="flex items-end justify-between border-b border-border-subtle pb-4 mb-6">
                        <h2 class="font-headline-lg text-headline-lg text-on-surface">Portofolio</h2>
                        <a href="#" class="font-label-md text-label-md text-primary hover:underline flex items-center gap-1">Lihat Semua <span class="material-symbols-outlined text-[16px]">arrow_forward</span></a>
                    </div>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-12">
                        @forelse($vendor->portfolios as $index => $portfolio)
                            <div class="rounded-[12px] overflow-hidden {{ $index == 0 || $index == 4 ? 'col-span-2' : '' }}">
                                <img class="w-full h-full object-cover" src="{{ $portfolio->media[0]->file_url ?? 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc' }}" alt="{{ $portfolio->title }}">
                            </div>
                        @empty
                            <div class="col-span-full p-6 text-center text-on-surface-variant bg-surface-variant/30 rounded-[12px]">
                                Belum ada portofolio yang ditambahkan.
                            </div>
                        @endforelse
                    </div>
                </section>

                <!-- Ulasan Pelanggan -->
                <section>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface border-b border-border-subtle pb-4 mb-6">Ulasan Pelanggan</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        
                        <!-- Review 1 -->
                        <div class="bg-surface-variant/30 rounded-[16px] p-6 border border-border-subtle">
                            <div class="flex text-secondary mb-3 icon-fill text-[18px]">
                                <span class="material-symbols-outlined">star</span>
                                <span class="material-symbols-outlined">star</span>
                                <span class="material-symbols-outlined">star</span>
                                <span class="material-symbols-outlined">star</span>
                                <span class="material-symbols-outlined">star</span>
                            </div>
                            <p class="font-body-md text-body-md text-on-surface italic mb-6">"Sangat puas dengan hasil makeup dari Rose! Tahan seharian dari pagi sampai acara malam, tidak luntur sama sekali padahal banyak menangis haru. Timnya juga sangat on-time dan profesional."</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-surface-variant flex items-center justify-center font-label-md text-on-surface-variant">A</div>
                                <div>
                                    <p class="font-label-sm text-label-sm text-on-surface">Alina S.</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant text-[12px]">Pengantin, 12 Okt 2023</p>
                                </div>
                            </div>
                        </div>

                        <!-- Review 2 -->
                        <div class="bg-surface-variant/30 rounded-[16px] p-6 border border-border-subtle">
                            <div class="flex text-secondary mb-3 icon-fill text-[18px]">
                                <span class="material-symbols-outlined">star</span>
                                <span class="material-symbols-outlined">star</span>
                                <span class="material-symbols-outlined">star</span>
                                <span class="material-symbols-outlined">star</span>
                                <span class="material-symbols-outlined">star</span>
                            </div>
                            <p class="font-body-md text-body-md text-on-surface italic mb-6">"Makeup-nya flawless banget, terlihat natural tapi tetap jadi stand out di depan kamera. Banyak tamu yang memuji hasil riasannya. Recommended banget untuk calon pengantin di Bandung!"</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-surface-variant flex items-center justify-center font-label-md text-on-surface-variant">M</div>
                                <div>
                                    <p class="font-label-sm text-label-sm text-on-surface">Maya P.</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant text-[12px]">Pengantin, 03 Nov 2023</p>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    
                    <button class="w-full bg-surface-white border border-border-subtle text-on-surface font-label-md text-label-md py-4 rounded-lg hover:bg-surface-variant transition-colors">
                        Baca Semua 120 Ulasan
                    </button>
                </section>

            </div>

            <!-- Sidebar (Right) -->
            <div class="w-full lg:w-1/3 pt-12 md:pt-0">
                <div class="sticky top-[120px] bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-6 md:p-8">
                    
                    <div class="text-center mb-6">
                        <h3 class="font-label-md text-label-md text-on-surface mb-1">Jadwal Ketersediaan</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Kalender pemesanan terbuka untuk tahun 2024 - 2025.</p>
                    </div>

                    <div class="space-y-3 mb-8">
                        <button class="w-full bg-primary text-on-primary py-3 rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors flex justify-center items-center gap-2">
                            <span class="material-symbols-outlined text-[20px]">calendar_today</span> Pesan Layanan
                        </button>
                        <button class="w-full bg-transparent border border-outline-variant text-text-variant py-3 rounded-lg font-label-md text-label-md hover:border-secondary hover:text-secondary transition-colors flex justify-center items-center gap-2">
                            <span class="material-symbols-outlined text-[20px]">chat</span> Chat Vendor
                        </button>
                    </div>

                    <div class="space-y-4 pt-6 border-t border-border-subtle">
                        <div class="flex items-start gap-3 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[20px] mt-0.5">schedule</span>
                            <div>
                                <p class="font-label-sm text-label-sm text-on-surface">Waktu Respons</p>
                                <p class="font-body-sm text-body-sm">Biasanya merespons dalam 1 jam</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[20px] mt-0.5">payments</span>
                            <div>
                                <p class="font-label-sm text-label-sm text-on-surface">Pembayaran</p>
                                <p class="font-body-sm text-body-sm">Cicilan tersedia, DP mulai 30%</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
