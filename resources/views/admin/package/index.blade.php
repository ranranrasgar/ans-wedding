@extends('layouts.admin')

@section('content')
<!-- Header -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-4">
    <div>
        <h2 class="font-display-lg text-[32px] text-on-surface font-bold mb-2 font-['Playfair_Display']">Manajemen Paket</h2>
        <p class="font-body-sm text-[14px] text-on-surface-variant">Kelola daftar paket pernikahan dan layanan terkait.</p>
    </div>
    <div>
        <button class="flex items-center gap-2 px-5 py-2.5 bg-[#470519] text-white rounded-md font-label-md text-sm font-semibold hover:bg-[#6F1D33] transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[18px]">add</span>
            Tambah Paket Baru
        </button>
    </div>
</div>

<!-- Filter Toolbar -->
<div class="bg-surface-white border border-border-subtle rounded-xl p-3 mb-8 flex flex-col md:flex-row gap-4 items-center justify-between shadow-sm">
    <div class="flex flex-col md:flex-row items-center gap-4 w-full md:w-auto">
        <!-- Search Bar -->
        <div class="relative w-full md:w-[280px]">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
            <input type="text" placeholder="Cari nama paket..." class="w-full pl-10 pr-4 py-2 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-[13px] transition-colors text-on-surface">
        </div>
        
        <!-- Category Dropdown -->
        <div class="relative w-full md:w-[180px]">
            <select class="w-full pl-4 pr-10 py-2 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary text-[13px] text-on-surface appearance-none cursor-pointer">
                <option>Semua Kategori</option>
                <option>Outdoor</option>
                <option>Indoor</option>
                <option>Intimate</option>
            </select>
            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px] pointer-events-none">expand_more</span>
        </div>

        <!-- Price Dropdown -->
        <div class="relative w-full md:w-[180px]">
            <select class="w-full pl-4 pr-10 py-2 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary text-[13px] text-on-surface appearance-none cursor-pointer">
                <option>Semua Harga</option>
                <option>< 50 Juta</option>
                <option>50 - 100 Juta</option>
                <option>> 100 Juta</option>
            </select>
            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px] pointer-events-none">expand_more</span>
        </div>
    </div>

    <!-- Advanced Filter -->
    <button class="flex items-center gap-2 text-on-surface-variant font-label-sm text-[13px] hover:text-[#470519] transition-colors px-2">
        <span class="material-symbols-outlined text-[18px]">filter_list</span>
        Filter Lanjutan
    </button>
</div>

<!-- Package Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
    
    <!-- Card 1 -->
    <div class="bg-surface-white rounded-xl border border-border-subtle shadow-sm flex flex-col overflow-hidden hover:shadow-md transition-shadow group">
        <!-- Image -->
        <div class="relative h-[220px] w-full overflow-hidden bg-surface-variant">
            <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=800&q=80" alt="Package Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <!-- Status Badge -->
            <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full flex items-center gap-1.5 shadow-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-[#10B981]"></span>
                <span class="font-label-sm text-[11px] font-semibold text-on-surface">Aktif</span>
            </div>
        </div>
        <!-- Content -->
        <div class="p-5 flex flex-col flex-1">
            <div class="flex justify-between items-start gap-2 mb-2">
                <h3 class="font-display-lg text-[22px] font-bold text-on-surface font-['Playfair_Display'] leading-tight">Elegant Garden</h3>
                <span class="px-2.5 py-1 rounded bg-[#F8F9FA] text-on-surface-variant font-label-sm text-[10px] font-bold uppercase tracking-widest shrink-0 mt-1 border border-border-subtle">OUTDOOR</span>
            </div>
            
            <p class="font-display-lg text-[20px] text-[#470519] font-bold mb-4 font-['Playfair_Display']">Rp 85.000.000</p>
            
            <div class="mb-4">
                <p class="font-body-sm text-[11px] text-on-surface-variant mb-2">Layanan Termasuk:</p>
                <div class="flex items-center gap-2 text-on-surface-variant">
                    <span class="material-symbols-outlined text-[18px]">location_on</span>
                    <span class="material-symbols-outlined text-[18px]">restaurant</span>
                    <span class="material-symbols-outlined text-[18px]">local_florist</span>
                    <span class="material-symbols-outlined text-[18px]">photo_camera</span>
                </div>
            </div>
            
            <div class="mt-auto">
                <hr class="border-border-subtle mb-4">
                <div class="flex justify-between items-center">
                    <a href="#" class="font-label-sm text-[13px] font-semibold text-[#765F39] hover:text-[#544244] transition-colors">Lihat Detail</a>
                    <div class="flex items-center gap-3 text-on-surface-variant">
                        <button class="hover:text-[#470519] transition-colors"><span class="material-symbols-outlined text-[18px]">edit</span></button>
                        <button class="hover:text-[#470519] transition-colors"><span class="material-symbols-outlined text-[18px]">visibility_off</span></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2 -->
    <div class="bg-surface-white rounded-xl border border-border-subtle shadow-sm flex flex-col overflow-hidden hover:shadow-md transition-shadow group opacity-80">
        <!-- Image -->
        <div class="relative h-[220px] w-full overflow-hidden bg-surface-variant">
            <img src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=800&q=80" alt="Package Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <!-- Status Badge -->
            <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full flex items-center gap-1.5 shadow-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F59E0B]"></span>
                <span class="font-label-sm text-[11px] font-semibold text-on-surface">Draft</span>
            </div>
        </div>
        <!-- Content -->
        <div class="p-5 flex flex-col flex-1">
            <div class="flex justify-between items-start gap-2 mb-2">
                <h3 class="font-display-lg text-[22px] font-bold text-on-surface font-['Playfair_Display'] leading-tight">Royal Heritage</h3>
                <span class="px-2.5 py-1 rounded bg-[#F8F9FA] text-on-surface-variant font-label-sm text-[10px] font-bold uppercase tracking-widest shrink-0 mt-1 border border-border-subtle">INDOOR</span>
            </div>
            
            <p class="font-display-lg text-[20px] text-[#470519] font-bold mb-4 font-['Playfair_Display']">Rp 150.000.000</p>
            
            <div class="mb-4">
                <p class="font-body-sm text-[11px] text-on-surface-variant mb-2">Layanan Termasuk:</p>
                <div class="flex items-center gap-2 text-on-surface-variant">
                    <span class="material-symbols-outlined text-[18px]">location_on</span>
                    <span class="material-symbols-outlined text-[18px]">restaurant</span>
                    <span class="material-symbols-outlined text-[18px]">local_florist</span>
                    <span class="material-symbols-outlined text-[18px]">videocam</span>
                    <span class="material-symbols-outlined text-[18px]">music_note</span>
                </div>
            </div>
            
            <div class="mt-auto">
                <hr class="border-border-subtle mb-4">
                <div class="flex justify-between items-center">
                    <a href="#" class="font-label-sm text-[13px] font-semibold text-[#765F39] hover:text-[#544244] transition-colors">Lihat Detail</a>
                    <div class="flex items-center gap-3 text-on-surface-variant">
                        <button class="hover:text-[#470519] transition-colors"><span class="material-symbols-outlined text-[18px]">edit</span></button>
                        <button class="hover:text-[#470519] transition-colors"><span class="material-symbols-outlined text-[18px]">visibility</span></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3 -->
    <div class="bg-surface-white rounded-xl border border-border-subtle shadow-sm flex flex-col overflow-hidden hover:shadow-md transition-shadow group">
        <!-- Image -->
        <div class="relative h-[220px] w-full overflow-hidden bg-surface-variant">
            <img src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=800&q=80" alt="Package Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <!-- Status Badge -->
            <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full flex items-center gap-1.5 shadow-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-[#10B981]"></span>
                <span class="font-label-sm text-[11px] font-semibold text-on-surface">Aktif</span>
            </div>
        </div>
        <!-- Content -->
        <div class="p-5 flex flex-col flex-1">
            <div class="flex justify-between items-start gap-2 mb-2">
                <h3 class="font-display-lg text-[22px] font-bold text-on-surface font-['Playfair_Display'] leading-tight">Intimate Rose</h3>
                <span class="px-2.5 py-1 rounded bg-[#FDF0DE] text-[#765F39] font-label-sm text-[10px] font-bold uppercase tracking-widest shrink-0 mt-1 border border-[#fadbac]">INTIMATE</span>
            </div>
            
            <p class="font-display-lg text-[20px] text-[#470519] font-bold mb-4 font-['Playfair_Display']">Rp 45.000.000</p>
            
            <div class="mb-4">
                <p class="font-body-sm text-[11px] text-on-surface-variant mb-2">Layanan Termasuk:</p>
                <div class="flex items-center gap-2 text-on-surface-variant">
                    <span class="material-symbols-outlined text-[18px]">location_on</span>
                    <span class="material-symbols-outlined text-[18px]">restaurant</span>
                    <span class="material-symbols-outlined text-[18px]">local_florist</span>
                </div>
            </div>
            
            <div class="mt-auto">
                <hr class="border-border-subtle mb-4">
                <div class="flex justify-between items-center">
                    <a href="#" class="font-label-sm text-[13px] font-semibold text-[#765F39] hover:text-[#544244] transition-colors">Lihat Detail</a>
                    <div class="flex items-center gap-3 text-on-surface-variant">
                        <button class="hover:text-[#470519] transition-colors"><span class="material-symbols-outlined text-[18px]">edit</span></button>
                        <button class="hover:text-[#470519] transition-colors"><span class="material-symbols-outlined text-[18px]">visibility_off</span></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Pagination -->
<div class="flex justify-center items-center gap-2">
    <button class="w-8 h-8 flex items-center justify-center rounded-full border border-border-subtle text-on-surface-variant hover:bg-surface-variant transition-colors disabled:opacity-50">
        <span class="material-symbols-outlined text-[18px]">chevron_left</span>
    </button>
    <button class="w-8 h-8 flex items-center justify-center rounded-full bg-[#470519] text-white font-label-sm text-[13px] font-semibold shadow-sm">
        1
    </button>
    <button class="w-8 h-8 flex items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-variant transition-colors font-label-sm text-[13px]">
        2
    </button>
    <button class="w-8 h-8 flex items-center justify-center rounded-full border border-border-subtle text-on-surface-variant hover:bg-surface-variant transition-colors">
        <span class="material-symbols-outlined text-[18px]">chevron_right</span>
    </button>
</div>

@endsection
