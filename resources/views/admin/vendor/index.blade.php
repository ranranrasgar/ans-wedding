@extends('layouts.admin')

@section('content')
<!-- Header -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-4">
    <div>
        <h2 class="font-display-lg text-[36px] text-on-surface font-bold mb-2 font-['Playfair_Display']">Manajemen Vendor</h2>
        <p class="font-body-sm text-[15px] text-on-surface-variant">Kelola mitra vendor, rating, dan status kemitraan untuk paket pernikahan.</p>
    </div>
    <div>
        <button class="flex items-center gap-2 px-5 py-3 bg-primary text-on-primary rounded-md font-label-md text-sm font-semibold hover:bg-primary-container transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[18px]">add</span>
            Tambah Vendor Baru
        </button>
    </div>
</div>

<!-- Toolbar -->
<div class="bg-surface-white border border-border-subtle rounded-[12px] p-3 mb-8 flex flex-col md:flex-row gap-4 items-center shadow-sm">
    <!-- Search Bar -->
    <div class="relative w-full md:flex-1 max-w-[480px]">
        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
        <input type="text" placeholder="Cari nama vendor..." class="w-full pl-12 pr-4 py-2.5 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-[14px] transition-colors text-on-surface">
    </div>
    <!-- Category Pills -->
    <div class="flex items-center gap-2 overflow-x-auto w-full md:w-auto pb-1 md:pb-0">
        <button class="whitespace-nowrap px-4 py-2 rounded-full bg-[#F3D7B0] text-[#765F39] font-label-sm text-[13px] font-semibold transition-colors">
            Semua Kategori
        </button>
        <button class="whitespace-nowrap px-4 py-2 rounded-full bg-surface text-on-surface-variant border border-border-subtle font-label-sm text-[13px] font-medium hover:bg-surface-variant transition-colors">
            Katering
        </button>
        <button class="whitespace-nowrap px-4 py-2 rounded-full bg-surface text-on-surface-variant border border-border-subtle font-label-sm text-[13px] font-medium hover:bg-surface-variant transition-colors">
            Dekorasi
        </button>
        <button class="whitespace-nowrap px-4 py-2 rounded-full bg-surface text-on-surface-variant border border-border-subtle font-label-sm text-[13px] font-medium hover:bg-surface-variant transition-colors">
            Makeup
        </button>
        <button class="whitespace-nowrap px-4 py-2 rounded-full bg-surface text-on-surface-variant border border-border-subtle font-label-sm text-[13px] font-medium hover:bg-surface-variant transition-colors">
            Dokumentasi
        </button>
    </div>
</div>

<!-- Vendor Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    
    <!-- Card 1 -->
    <div class="bg-surface-white rounded-[16px] border border-border-subtle shadow-sm flex flex-col overflow-hidden hover:shadow-md transition-shadow group">
        <!-- Image -->
        <div class="relative h-[200px] w-full overflow-hidden bg-surface-variant">
            <img src="https://images.unsplash.com/photo-1555244162-803834f70033?w=800&q=80" alt="Vendor Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <!-- Rating Badge -->
            <div class="absolute top-3 right-3 bg-surface-white/95 backdrop-blur-sm px-2.5 py-1 rounded flex items-center gap-1 shadow-sm">
                <span class="material-symbols-outlined text-[14px] text-on-surface-variant">star</span>
                <span class="font-label-sm text-[12px] font-semibold text-on-surface">4.9</span>
            </div>
        </div>
        <!-- Content -->
        <div class="p-5 flex flex-col flex-1">
            <div class="flex justify-between items-start gap-2 mb-1">
                <h3 class="font-display-lg text-[20px] font-bold text-on-surface font-['Playfair_Display'] leading-tight">Rasa Nusantara</h3>
                <span class="px-2 py-0.5 rounded bg-[#F5E6E8] text-[#93000A] font-label-sm text-[10px] font-bold uppercase tracking-wider shrink-0 mt-1">AKTIF</span>
            </div>
            <p class="font-body-sm text-[14px] text-on-surface-variant mb-4">Katering Premium</p>
            
            <div class="mt-auto">
                <hr class="border-border-subtle mb-4">
                <div class="flex justify-between items-center">
                    <p class="font-body-sm text-[13px] text-on-surface"><span class="font-bold text-[14px]">124</span> Proyek</p>
                    <a href="#" class="font-label-sm text-[13px] font-medium text-on-surface hover:text-primary transition-colors">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2 -->
    <div class="bg-surface-white rounded-[16px] border border-border-subtle shadow-sm flex flex-col overflow-hidden hover:shadow-md transition-shadow group">
        <!-- Image -->
        <div class="relative h-[200px] w-full overflow-hidden bg-surface-variant">
            <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=800&q=80" alt="Vendor Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <!-- Rating Badge -->
            <div class="absolute top-3 right-3 bg-surface-white/95 backdrop-blur-sm px-2.5 py-1 rounded flex items-center gap-1 shadow-sm">
                <span class="material-symbols-outlined text-[14px] text-on-surface-variant">star</span>
                <span class="font-label-sm text-[12px] font-semibold text-on-surface">4.8</span>
            </div>
        </div>
        <!-- Content -->
        <div class="p-5 flex flex-col flex-1">
            <div class="flex justify-between items-start gap-2 mb-1">
                <h3 class="font-display-lg text-[20px] font-bold text-on-surface font-['Playfair_Display'] leading-tight">Flora & Co.</h3>
                <span class="px-2 py-0.5 rounded bg-[#F5E6E8] text-[#93000A] font-label-sm text-[10px] font-bold uppercase tracking-wider shrink-0 mt-1">AKTIF</span>
            </div>
            <p class="font-body-sm text-[14px] text-on-surface-variant mb-4">Dekorasi Modern</p>
            
            <div class="mt-auto">
                <hr class="border-border-subtle mb-4">
                <div class="flex justify-between items-center">
                    <p class="font-body-sm text-[13px] text-on-surface"><span class="font-bold text-[14px]">89</span> Proyek</p>
                    <a href="#" class="font-label-sm text-[13px] font-medium text-on-surface hover:text-primary transition-colors">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3 -->
    <div class="bg-surface-white rounded-[16px] border border-border-subtle shadow-sm flex flex-col overflow-hidden hover:shadow-md transition-shadow group">
        <!-- Image -->
        <div class="relative h-[200px] w-full overflow-hidden bg-surface-variant">
            <img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?w=800&q=80" alt="Vendor Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <!-- Rating Badge -->
            <div class="absolute top-3 right-3 bg-surface-white/95 backdrop-blur-sm px-2.5 py-1 rounded flex items-center gap-1 shadow-sm">
                <span class="material-symbols-outlined text-[14px] text-on-surface-variant">star</span>
                <span class="font-label-sm text-[12px] font-semibold text-on-surface">4.7</span>
            </div>
        </div>
        <!-- Content -->
        <div class="p-5 flex flex-col flex-1">
            <div class="flex justify-between items-start gap-2 mb-1">
                <h3 class="font-display-lg text-[20px] font-bold text-on-surface font-['Playfair_Display'] leading-tight">Ayu Artistry</h3>
                <span class="px-2 py-0.5 rounded bg-surface-variant text-on-surface-variant border border-border-subtle font-label-sm text-[10px] font-bold uppercase tracking-wider shrink-0 mt-1">REVIEW</span>
            </div>
            <p class="font-body-sm text-[14px] text-on-surface-variant mb-4 leading-snug">MUA Tradisional & Modern</p>
            
            <div class="mt-auto">
                <hr class="border-border-subtle mb-4">
                <div class="flex justify-between items-center">
                    <p class="font-body-sm text-[13px] text-on-surface"><span class="font-bold text-[14px]">42</span> Proyek</p>
                    <a href="#" class="font-label-sm text-[13px] font-medium text-on-surface hover:text-primary transition-colors">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 4 -->
    <div class="bg-surface-white rounded-[16px] border border-border-subtle shadow-sm flex flex-col overflow-hidden hover:shadow-md transition-shadow group">
        <!-- Image -->
        <div class="relative h-[200px] w-full overflow-hidden bg-surface-variant">
            <img src="https://images.unsplash.com/photo-1520854221256-17451cc331bf?w=800&q=80" alt="Vendor Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <!-- Rating Badge -->
            <div class="absolute top-3 right-3 bg-surface-white/95 backdrop-blur-sm px-2.5 py-1 rounded flex items-center gap-1 shadow-sm">
                <span class="material-symbols-outlined text-[14px] text-on-surface-variant">star</span>
                <span class="font-label-sm text-[12px] font-semibold text-on-surface">5.0</span>
            </div>
        </div>
        <!-- Content -->
        <div class="p-5 flex flex-col flex-1">
            <div class="flex justify-between items-start gap-2 mb-1">
                <h3 class="font-display-lg text-[20px] font-bold text-on-surface font-['Playfair_Display'] leading-tight">Lensa Kenangan</h3>
                <span class="px-2 py-0.5 rounded bg-[#F5E6E8] text-[#93000A] font-label-sm text-[10px] font-bold uppercase tracking-wider shrink-0 mt-1">AKTIF</span>
            </div>
            <p class="font-body-sm text-[14px] text-on-surface-variant mb-4 leading-snug">Dokumentasi Cinematic</p>
            
            <div class="mt-auto">
                <hr class="border-border-subtle mb-4">
                <div class="flex justify-between items-center">
                    <p class="font-body-sm text-[13px] text-on-surface"><span class="font-bold text-[14px]">215</span> Proyek</p>
                    <a href="#" class="font-label-sm text-[13px] font-medium text-on-surface hover:text-primary transition-colors">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
