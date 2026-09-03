@extends('layouts.main')

@section('content')
<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop">

    <!-- Header & Sambutan -->
    <div class="mb-xl border-b border-border-subtle pb-8">
        <h1 class="font-display-lg text-display-lg text-primary mb-2">Selamat datang, Aulia & Rizky</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant">Perjalanan menuju hari bahagia Anda sedang berlangsung dengan indah.</p>
    </div>

    <!-- Grid Utama: Kiri 70%, Kanan 30% -->
    <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 mb-section-desktop">
        
        <!-- Kolom Kiri -->
        <div class="w-full lg:w-2/3 flex flex-col gap-8">
            
            <!-- Banner Hitung Mundur -->
            <div class="relative w-full h-[300px] md:h-[400px] rounded-[16px] overflow-hidden ambient-shadow group">
                <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="Elegant Garden Wedding" src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?ixlib=rb-4.0.3&auto=format&fit=crop&w=1280&q=80">
                <div class="absolute inset-0 bg-black/30"></div>
                
                <div class="absolute inset-0 p-6 md:p-8 flex flex-col justify-between">
                    <div class="flex justify-start">
                        <span class="inline-flex items-center gap-1 px-4 py-2 bg-surface-white/20 backdrop-blur-md text-on-primary border border-on-primary/20 rounded-full font-label-sm text-label-sm uppercase tracking-wider">
                            <span class="material-symbols-outlined text-[16px] icon-fill">favorite</span> Hari Bahagia Anda
                        </span>
                    </div>
                    
                    <div class="text-on-primary">
                        <h2 class="font-display-lg flex items-baseline gap-4 mb-2">
                            <span class="text-[72px] md:text-[96px] leading-none tracking-tighter">127</span> 
                            <span class="font-headline-md text-headline-md font-normal">Hari Lagi</span>
                        </h2>
                        <p class="font-body-md text-body-md md:text-body-lg opacity-90">Sabtu, 14 Oktober 2024 &bull; Elegant Garden Wedding</p>
                    </div>
                </div>
            </div>

            <!-- Wedding Checklist -->
            <div class="bg-surface-white border border-border-subtle rounded-[16px] p-6 md:p-8 ambient-shadow">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
                    <h3 class="font-headline-md text-headline-md text-primary">Wedding Checklist</h3>
                    <a href="{{ url('/checklist') }}" class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors mt-2 md:mt-0">Lihat Semua Rencana</a>
                </div>
                
                <div class="mb-8">
                    <div class="flex justify-between items-end mb-2">
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Progres Keseluruhan</span>
                        <span class="font-headline-md text-headline-md text-primary">72<span class="text-lg opacity-70">%</span></span>
                    </div>
                    <div class="w-full bg-surface-variant rounded-full h-2">
                        <div class="bg-primary h-2 rounded-full" style="width: 72%"></div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h4 class="font-title-caps text-title-caps text-outline mb-4">TUGAS PRIORITAS MINGGU INI</h4>
                    
                    <!-- Task 1 -->
                    <label class="flex items-start gap-4 p-4 border border-border-subtle rounded-xl hover:border-secondary transition-colors cursor-pointer group">
                        <div class="relative flex items-center justify-center w-6 h-6 mt-1">
                            <input type="checkbox" class="peer appearance-none w-6 h-6 border-2 border-outline rounded-[6px] checked:bg-primary checked:border-primary transition-all cursor-pointer">
                            <span class="material-symbols-outlined absolute text-on-primary text-[16px] opacity-0 peer-checked:opacity-100 pointer-events-none icon-fill">check</span>
                        </div>
                        <div>
                            <p class="font-label-md text-label-md text-on-surface group-hover:text-primary transition-colors">Finalisasi Menu Catering</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Tenggat: 2 Hari lagi &bull; Bersama Taste of Heritage</p>
                        </div>
                    </label>

                    <!-- Task 2 -->
                    <label class="flex items-start gap-4 p-4 border border-border-subtle rounded-xl hover:border-secondary transition-colors cursor-pointer group">
                        <div class="relative flex items-center justify-center w-6 h-6 mt-1">
                            <input type="checkbox" class="peer appearance-none w-6 h-6 border-2 border-outline rounded-[6px] checked:bg-primary checked:border-primary transition-all cursor-pointer">
                            <span class="material-symbols-outlined absolute text-on-primary text-[16px] opacity-0 peer-checked:opacity-100 pointer-events-none icon-fill">check</span>
                        </div>
                        <div>
                            <p class="font-label-md text-label-md text-on-surface group-hover:text-primary transition-colors">Fitting Baju Pengantin Pertama</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Tenggat: 5 Hari lagi &bull; di Butik Rêverie</p>
                        </div>
                    </label>
                </div>
            </div>

        </div>

        <!-- Kolom Kanan (Sidebar) -->
        <div class="w-full lg:w-1/3 flex flex-col gap-8">
            
            <!-- Pesanan Aktif -->
            <div class="bg-surface-white border border-border-subtle rounded-[16px] p-6 ambient-shadow">
                <div class="flex items-center gap-2 mb-6 text-primary">
                    <span class="material-symbols-outlined icon-fill text-[24px]">receipt_long</span>
                    <h3 class="font-headline-md text-headline-md">Pesanan Aktif</h3>
                </div>
                
                <div class="w-full h-40 rounded-xl overflow-hidden mb-4">
                    <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1520854221256-17451cc331bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Wedding Package">
                </div>
                
                <span class="inline-block bg-secondary-fixed/50 text-on-secondary-fixed-variant px-3 py-1 rounded font-label-sm text-label-sm mb-3">Paket Premium</span>
                
                <h4 class="font-headline-md text-headline-md text-on-surface mb-1">Elegant Garden Wedding</h4>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-6">Kapasitas 500 Tamu &bull; Full Planning Service</p>
                
                <div class="flex flex-col gap-3">
                    <a href="{{ url('/paket/detail') }}" class="w-full bg-primary text-on-primary py-3 rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors text-center">Lihat Detail Pesanan</a>
                    <a href="#" class="w-full bg-transparent border border-outline-variant text-text-variant py-3 rounded-lg font-label-md text-label-md hover:border-secondary hover:text-secondary transition-colors text-center">Hubungi Wedding Planner</a>
                </div>
            </div>

            <!-- Jadwal Mendatang -->
            <div class="bg-surface-white border border-border-subtle rounded-[16px] p-6 ambient-shadow">
                <h3 class="font-headline-md text-headline-md text-primary mb-6">Jadwal Mendatang</h3>
                
                <div class="relative pl-6 border-l-2 border-border-subtle space-y-8 mb-6 ml-2">
                    <!-- Item 1 -->
                    <div class="relative">
                        <div class="absolute -left-[31px] top-1 w-3 h-3 bg-primary rounded-full border-2 border-surface-white ring-2 ring-primary/20"></div>
                        <p class="font-label-sm text-label-sm text-outline mb-1">Besok, 10:00 WIB</p>
                        <p class="font-label-md text-label-md text-on-surface">Test Food Catering</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Lokasi: Grand Ballroom Gallery</p>
                    </div>
                    <!-- Item 2 -->
                    <div class="relative">
                        <div class="absolute -left-[31px] top-1 w-3 h-3 bg-surface-variant rounded-full border-2 border-surface-white"></div>
                        <p class="font-label-sm text-label-sm text-outline mb-1">Jumat, 14:00 WIB</p>
                        <p class="font-label-md text-label-md text-on-surface">Meeting Tim Dekorasi</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Online via Zoom</p>
                    </div>
                    <!-- Item 3 -->
                    <div class="relative">
                        <div class="absolute -left-[31px] top-1 w-3 h-3 bg-surface-variant rounded-full border-2 border-surface-white"></div>
                        <p class="font-label-sm text-label-sm text-outline mb-1">Sabtu, 11:00 WIB</p>
                        <p class="font-label-md text-label-md text-on-surface">Pemilihan Souvenir</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Ans Wedding Studio</p>
                    </div>
                </div>
                
                <a href="{{ url('/vendor/detail') }}" class="font-label-md text-label-md text-primary hover:underline flex items-center gap-1">
                    Lihat Kalender Lengkap <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>

        </div>
    </div>

    <!-- Rekomendasi Vendor Terkait -->
    <div class="border-t border-border-subtle pt-xl">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="font-headline-lg text-headline-lg text-primary mb-2">Rekomendasi Vendor Terkait</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">Vendor pilihan yang sesuai dengan konsep Elegant Garden Wedding Anda.</p>
            </div>
            <a href="{{ url('/') }}" class="hidden md:inline-block font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors">Lihat Semua Vendor</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Vendor 1 -->
            <a href="{{ url('/vendor/detail') }}" class="bg-surface-white border border-border-subtle rounded-[16px] overflow-hidden group hover:shadow-[0_4px_20px_rgba(31,27,28,0.08)] transition-shadow duration-300">
                <div class="relative h-48 overflow-hidden">
                    <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://images.unsplash.com/photo-1520854221256-17451cc331bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Symphony Strings">
                    <button class="absolute top-3 right-3 w-8 h-8 bg-surface-white/80 backdrop-blur-sm rounded-full flex items-center justify-center text-on-surface hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[18px]">favorite</span>
                    </button>
                </div>
                <div class="p-5">
                    <span class="inline-block bg-surface-variant text-on-surface-variant px-2 py-1 rounded text-[10px] font-semibold tracking-wider uppercase mb-3">Hiburan</span>
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-1">Symphony Strings</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">location_on</span> Jakarta Selatan
                    </p>
                </div>
            </a>

            <!-- Vendor 2 -->
            <a href="{{ url('/vendor/detail') }}" class="bg-surface-white border border-border-subtle rounded-[16px] overflow-hidden group hover:shadow-[0_4px_20px_rgba(31,27,28,0.08)] transition-shadow duration-300">
                <div class="relative h-48 overflow-hidden">
                    <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://images.unsplash.com/photo-1535295972055-1c762f4483e5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Le Petit Gâteau">
                    <button class="absolute top-3 right-3 w-8 h-8 bg-surface-white/80 backdrop-blur-sm rounded-full flex items-center justify-center text-on-surface hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[18px]">favorite</span>
                    </button>
                </div>
                <div class="p-5">
                    <span class="inline-block bg-surface-variant text-on-surface-variant px-2 py-1 rounded text-[10px] font-semibold tracking-wider uppercase mb-3">Kue Pengantin</span>
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-1">Le Petit Gâteau</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">location_on</span> Jakarta Pusat
                    </p>
                </div>
            </a>

            <!-- Vendor 3 -->
            <a href="{{ url('/vendor/detail') }}" class="bg-surface-white border border-border-subtle rounded-[16px] overflow-hidden group hover:shadow-[0_4px_20px_rgba(31,27,28,0.08)] transition-shadow duration-300">
                <div class="relative h-48 flex">
                    <div class="w-1/2 overflow-hidden">
                         <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Glow Artistry 1">
                    </div>
                    <div class="w-1/2 overflow-hidden border-l border-surface-white">
                         <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://images.unsplash.com/photo-1522337660859-02fbefca4702?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Glow Artistry 2">
                    </div>
                    <button class="absolute top-3 right-3 w-8 h-8 bg-surface-white/80 backdrop-blur-sm rounded-full flex items-center justify-center text-on-surface hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[18px]">favorite</span>
                    </button>
                </div>
                <div class="p-5">
                    <span class="inline-block bg-surface-variant text-on-surface-variant px-2 py-1 rounded text-[10px] font-semibold tracking-wider uppercase mb-3">Tata Rias</span>
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-1">Glow Artistry</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">location_on</span> Jakarta Barat
                    </p>
                </div>
            </a>
        </div>
        
        <a href="{{ url('/') }}" class="md:hidden block mt-6 text-center font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors">Lihat Semua Vendor</a>
    </div>

</div>
@endsection
