@extends('layouts.admin')

@section('content')
<!-- Page Header -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-4">
    <div>
        <h2 class="font-display-lg text-4xl text-primary font-bold mb-2 font-['Playfair_Display']">Overview</h2>
        <p class="font-body-sm text-[15px] text-on-surface-variant">Ringkasan performa dan aktivitas terkini Ans Wedding.</p>
    </div>
    <div class="flex items-center gap-3">
        <button class="flex items-center gap-2 px-4 py-2 bg-surface-white border border-border-subtle rounded-md text-on-surface font-label-sm text-sm hover:bg-surface-variant transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[18px] text-on-surface-variant">calendar_today</span>
            Bulan Ini
        </button>
        <button class="flex items-center gap-2 px-4 py-2 bg-primary text-on-primary rounded-md font-label-sm text-sm hover:bg-primary-container transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[18px]">download</span>
            Laporan
        </button>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
    <!-- Stat 1 -->
    <div class="bg-surface-white p-6 rounded-[16px] shadow-sm border border-border-subtle flex flex-col justify-between h-[160px]">
        <div class="flex justify-between items-start">
            <div class="w-10 h-10 rounded-md bg-primary-fixed flex items-center justify-center text-primary">
                <span class="material-symbols-outlined text-[22px]">favorite</span>
            </div>
            <span class="px-2 py-1 bg-surface-container-high rounded-full font-label-sm text-[11px] font-medium text-on-surface-variant">+12%</span>
        </div>
        <div>
            <p class="font-body-sm text-[13px] text-on-surface-variant mb-1">Total Client Aktif</p>
            <h3 class="font-display-lg text-[32px] text-primary font-bold font-['Playfair_Display'] leading-none">142</h3>
        </div>
    </div>

    <!-- Stat 2 -->
    <div class="bg-surface-white p-6 rounded-[16px] shadow-sm border border-border-subtle flex flex-col justify-between h-[160px]">
        <div class="flex justify-between items-start">
            <div class="w-10 h-10 rounded-md bg-secondary-fixed flex items-center justify-center text-secondary">
                <span class="material-symbols-outlined text-[22px]">event_note</span>
            </div>
            <span class="px-2 py-1 bg-surface-container-high rounded-full font-label-sm text-[11px] font-medium text-on-surface-variant">Minggu ini</span>
        </div>
        <div>
            <p class="font-body-sm text-[13px] text-on-surface-variant mb-1">Pernikahan Mendatang</p>
            <h3 class="font-display-lg text-[32px] text-primary font-bold font-['Playfair_Display'] leading-none">8</h3>
        </div>
    </div>

    <!-- Stat 3 -->
    <div class="bg-surface-white p-6 rounded-[16px] shadow-sm border border-border-subtle flex flex-col justify-between h-[160px]">
        <div class="flex justify-between items-start">
            <div class="w-10 h-10 rounded-md bg-surface-variant flex items-center justify-center text-on-surface">
                <span class="material-symbols-outlined text-[22px]">payments</span>
            </div>
            <span class="px-2 py-1 bg-[#F3D7B0] rounded-full font-label-sm text-[11px] font-medium text-on-secondary-fixed-variant">+8.5%</span>
        </div>
        <div>
            <p class="font-body-sm text-[13px] text-on-surface-variant mb-1">Total Revenue (Bulan Ini)</p>
            <h3 class="font-display-lg text-[32px] text-primary font-bold font-['Playfair_Display'] leading-none">Rp 1.2M</h3>
        </div>
    </div>

    <!-- Stat 4 -->
    <div class="bg-surface-white p-6 rounded-[16px] shadow-sm border border-border-subtle flex flex-col justify-between h-[160px]">
        <div class="flex justify-between items-start">
            <div class="w-10 h-10 rounded-md bg-primary text-on-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-[22px]">storefront</span>
            </div>
            <span class="px-2 py-1 bg-surface-container-high rounded-full font-label-sm text-[11px] font-medium text-on-surface-variant">Menunggu Review</span>
        </div>
        <div>
            <p class="font-body-sm text-[13px] text-on-surface-variant mb-1">Vendor Baru</p>
            <h3 class="font-display-lg text-[32px] text-primary font-bold font-['Playfair_Display'] leading-none">24</h3>
        </div>
    </div>
</div>

<!-- Bottom Section: Chart & Activity -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <!-- Chart Section -->
    <div class="xl:col-span-2 bg-surface-white p-6 md:p-8 rounded-[16px] shadow-sm border border-border-subtle flex flex-col">
        <div class="flex justify-between items-center mb-8">
            <h3 class="font-headline-md text-2xl text-on-surface font-bold font-['Playfair_Display']">Tren Pemesanan</h3>
            <button class="flex items-center gap-2 px-3 py-1.5 bg-surface-container-lowest border border-border-subtle rounded text-on-surface-variant font-label-sm text-sm">
                Tahun 2024
            </button>
        </div>
        
        <div class="relative flex-1 w-full mt-4" style="min-height: 250px;">
            <!-- Horizontal Lines -->
            <div class="absolute inset-0 flex flex-col justify-between text-[11px] text-on-surface-variant font-medium">
                <div class="flex items-center gap-4 w-full border-b border-border-subtle pb-1"><span class="w-4 text-right">50</span><div class="flex-1"></div></div>
                <div class="flex items-center gap-4 w-full border-b border-border-subtle pb-1"><span class="w-4 text-right">45</span><div class="flex-1"></div></div>
                <div class="flex items-center gap-4 w-full border-b border-border-subtle pb-1"><span class="w-4 text-right">40</span><div class="flex-1"></div></div>
                <div class="flex items-center gap-4 w-full border-b border-border-subtle pb-1"><span class="w-4 text-right">35</span><div class="flex-1"></div></div>
                <div class="flex items-center gap-4 w-full border-b border-border-subtle pb-1"><span class="w-4 text-right">30</span><div class="flex-1"></div></div>
                <div class="flex items-center gap-4 w-full border-b border-border-subtle pb-1"><span class="w-4 text-right">25</span><div class="flex-1"></div></div>
                <div class="flex items-center gap-4 w-full border-b border-border-subtle pb-1"><span class="w-4 text-right">20</span><div class="flex-1"></div></div>
                <div class="flex items-center gap-4 w-full border-b border-border-subtle pb-1"><span class="w-4 text-right">15</span><div class="flex-1"></div></div>
                <div class="flex items-center gap-4 w-full border-b border-border-subtle pb-1"><span class="w-4 text-right">10</span><div class="flex-1"></div></div>
                <div class="flex items-center gap-4 w-full border-b border-border-subtle pb-1"><span class="w-4 text-right">5</span><div class="flex-1"></div></div>
                <div class="flex items-center gap-4 w-full pb-1"><span class="w-4 text-right">0</span><div class="flex-1 border-b-2 border-border-subtle"></div></div>
            </div>

            <!-- Fake Chart SVG -->
            <svg class="absolute inset-0 w-full h-full" preserveAspectRatio="none" style="left: 32px; width: calc(100% - 32px);">
                <!-- Area -->
                <path d="M0,200 L10%,170 L20%,190 L30%,140 L40%,155 L50%,105 L60%,115 L70%,70 L80%,55 L90%,70 L100%,35 L100%,250 L0,250 Z" fill="#e9e0e1" opacity="0.5"></path>
                <!-- Line -->
                <path d="M0,200 L10%,170 L20%,190 L30%,140 L40%,155 L50%,105 L60%,115 L70%,70 L80%,55 L90%,70 L100%,35" fill="none" stroke="#470519" stroke-width="2"></path>
                
                <!-- Dots -->
                <circle cx="0" cy="200" r="4" fill="white" stroke="#470519" stroke-width="2"></circle>
                <circle cx="10%" cy="170" r="4" fill="white" stroke="#470519" stroke-width="2"></circle>
                <circle cx="20%" cy="190" r="4" fill="white" stroke="#470519" stroke-width="2"></circle>
                <circle cx="30%" cy="140" r="4" fill="white" stroke="#470519" stroke-width="2"></circle>
                <circle cx="40%" cy="155" r="4" fill="white" stroke="#470519" stroke-width="2"></circle>
                <circle cx="50%" cy="105" r="4" fill="white" stroke="#470519" stroke-width="2"></circle>
                <circle cx="60%" cy="115" r="4" fill="white" stroke="#470519" stroke-width="2"></circle>
                <circle cx="70%" cy="70" r="4" fill="white" stroke="#470519" stroke-width="2"></circle>
                <circle cx="80%" cy="55" r="4" fill="white" stroke="#470519" stroke-width="2"></circle>
                <circle cx="90%" cy="70" r="4" fill="white" stroke="#470519" stroke-width="2"></circle>
                <circle cx="100%" cy="35" r="4" fill="white" stroke="#470519" stroke-width="2"></circle>
            </svg>

            <!-- X Axis Labels -->
            <div class="absolute bottom-[-24px] left-[32px] right-0 flex justify-between text-[11px] text-on-surface-variant font-medium">
                <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>Mei</span><span>Jun</span><span>Jul</span><span>Ags</span><span>Sep</span><span>Okt</span><span>Nov</span><span>Des</span>
            </div>
        </div>
    </div>

    <!-- Activity Section -->
    <div class="bg-surface-white p-6 md:p-8 rounded-[16px] shadow-sm border border-border-subtle">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-headline-md text-2xl text-on-surface font-bold font-['Playfair_Display'] leading-tight">Aktivitas<br>Terbaru</h3>
            <a href="#" class="text-sm font-semibold text-primary hover:text-primary-container transition-colors text-right">Lihat<br>Semua</a>
        </div>
        
        <div class="flex flex-col gap-6">
            <!-- Item 1 -->
            <div class="flex gap-4">
                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
                    <span class="material-symbols-outlined text-[20px]">person_add</span>
                </div>
                <div>
                    <p class="font-body-sm text-[14px] text-on-surface leading-snug"><span class="font-semibold">Sarah & Budi</span> mendaftar sebagai Klien Baru.</p>
                    <span class="text-[12px] text-on-surface-variant mt-1 block">2 jam yang lalu</span>
                </div>
            </div>
            
            <!-- Item 2 -->
            <div class="flex gap-4">
                <div class="w-10 h-10 rounded-full bg-secondary-fixed flex items-center justify-center text-secondary shrink-0">
                    <span class="material-symbols-outlined text-[20px]">store</span>
                </div>
                <div>
                    <p class="font-body-sm text-[14px] text-on-surface leading-snug"><span class="font-semibold">Lestari Catering</span> mengajukan kemitraan Vendor.</p>
                    <span class="text-[12px] text-on-surface-variant mt-1 block">5 jam yang lalu</span>
                </div>
            </div>
            
            <!-- Item 3 -->
            <div class="flex gap-4">
                <div class="w-10 h-10 rounded-full bg-surface-variant flex items-center justify-center text-on-surface shrink-0">
                    <span class="material-symbols-outlined text-[20px]">payments</span>
                </div>
                <div>
                    <p class="font-body-sm text-[14px] text-on-surface leading-snug">Pembayaran DP diterima dari <span class="font-semibold">Rina & Andi</span>.</p>
                    <span class="text-[12px] text-on-surface-variant mt-1 block">Kemarin, 14:30</span>
                </div>
            </div>
            
            <!-- Item 4 -->
            <div class="flex gap-4">
                <div class="w-10 h-10 rounded-full bg-primary-fixed-dim flex items-center justify-center text-primary shrink-0">
                    <span class="material-symbols-outlined text-[20px]">check_circle</span>
                </div>
                <div>
                    <p class="font-body-sm text-[14px] text-on-surface leading-snug">Paket <span class="font-semibold">Luxury Emerald</span> dikonfirmasi oleh Klien.</p>
                    <span class="text-[12px] text-on-surface-variant mt-1 block">Kemarin, 09:15</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
