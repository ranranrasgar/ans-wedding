@extends('layouts.admin')

@section('content')
<!-- Top Actions & Header -->
<div class="mb-6">
    <a href="{{ route('admin.clients') }}" class="inline-flex items-center gap-1.5 font-label-sm text-[12px] text-on-surface-variant hover:text-on-surface transition-colors mb-4">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Kembali ke Manajemen Client
    </a>
    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="font-display-lg text-[32px] font-bold text-on-surface font-['Playfair_Display'] mb-1">Andi & Rina</h2>
            <p class="font-body-sm text-[14px] text-on-surface-variant">12 November 2024 • Grand Ballroom Ritz</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-1.5 px-3 py-1.5 bg-[#FDF0DE] text-[#765F39] rounded-full font-label-sm text-[11px] font-semibold border border-[#fadbac]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#765F39]"></span>
                Persiapan 75%
            </div>
            <a href="{{ route('admin.clients.edit', 1) }}" class="px-5 py-2.5 bg-[#470519] text-white rounded-md font-label-md text-[13px] font-semibold hover:bg-[#6F1D33] transition-colors shadow-sm inline-block">
                Edit Profil
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Column: Profile & Package -->
    <div class="flex flex-col gap-6">
        
        <!-- Profile Card -->
        <div class="bg-surface-white border border-border-subtle rounded-[16px] shadow-sm p-8 flex flex-col items-center text-center">
            <img src="https://images.unsplash.com/photo-1519741497674-611481863552?w=300&q=80" alt="Couple" class="w-24 h-24 rounded-full object-cover mb-4 border-2 border-surface-variant">
            <h3 class="font-display-lg text-[22px] font-bold text-on-surface font-['Playfair_Display'] leading-tight mb-1">Andi Pratama &<br>Rina Wijaya</h3>
            <p class="font-body-sm text-[12px] text-on-surface-variant mb-6">Client ID: #CL-2024-089</p>
            
            <div class="w-full border-t border-border-subtle mb-6"></div>
            
            <div class="w-full flex flex-col gap-4 text-left">
                <div class="flex gap-3">
                    <span class="material-symbols-outlined text-[18px] text-on-surface-variant shrink-0 mt-0.5">mail</span>
                    <div>
                        <p class="font-label-sm text-[11px] text-on-surface-variant mb-0.5">Email</p>
                        <p class="font-body-sm text-[13px] text-on-surface">andi.rina.wed@email.com</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <span class="material-symbols-outlined text-[18px] text-on-surface-variant shrink-0 mt-0.5">call</span>
                    <div>
                        <p class="font-label-sm text-[11px] text-on-surface-variant mb-0.5">Telepon (Andi)</p>
                        <p class="font-body-sm text-[13px] text-on-surface">+62 812 3456 7890</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <span class="material-symbols-outlined text-[18px] text-on-surface-variant shrink-0 mt-0.5">location_on</span>
                    <div>
                        <p class="font-label-sm text-[11px] text-on-surface-variant mb-0.5">Alamat Pengiriman</p>
                        <p class="font-body-sm text-[13px] text-on-surface leading-relaxed">Jl. Sudirman No. 45, Jakarta Selatan</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Selected Package Card -->
        <div class="bg-surface-white border border-border-subtle rounded-[16px] shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h4 class="font-label-md text-[14px] font-bold text-on-surface">Paket Terpilih</h4>
                <span class="material-symbols-outlined text-[20px] text-[#470519]">diamond</span>
            </div>
            
            <div class="bg-[#f8eeef] rounded-xl p-4 mb-4">
                <p class="font-label-md text-[13px] font-bold text-[#470519] mb-1.5">Royal Elegance Package</p>
                <p class="font-body-sm text-[12px] text-on-surface-variant leading-relaxed">Termasuk Dekorasi Premium, Katering 500 pax, Fotografi & Videografi Eksklusif.</p>
            </div>
            
            <a href="#" class="inline-flex items-center gap-1 font-label-sm text-[12px] font-semibold text-[#470519] hover:underline">
                Lihat Detail Kontrak <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>
    </div>

    <!-- Right Column: Tabs & Checklist -->
    <div class="lg:col-span-2 flex flex-col">
        
        <!-- Tabs -->
        <div class="flex items-center border-b border-border-subtle mb-6 gap-6 px-2">
            <button class="py-3 font-label-md text-[13px] font-bold text-[#470519] border-b-2 border-[#470519]">
                Checklist Persiapan
            </button>
            <button class="py-3 font-label-md text-[13px] font-semibold text-on-surface-variant hover:text-on-surface transition-colors border-b-2 border-transparent">
                Riwayat Komunikasi
            </button>
            <button class="py-3 font-label-md text-[13px] font-semibold text-on-surface-variant hover:text-on-surface transition-colors border-b-2 border-transparent">
                Log Pembayaran
            </button>
        </div>

        <!-- Checklist Content Card -->
        <div class="bg-surface-white border border-border-subtle rounded-[16px] shadow-sm flex-1 flex flex-col overflow-hidden">
            <div class="p-6 pb-2 flex justify-between items-center mb-4">
                <h3 class="font-display-lg text-[22px] font-bold text-on-surface font-['Playfair_Display']">Status Persiapan</h3>
                <button class="flex items-center gap-1 font-label-sm text-[12px] font-semibold text-[#470519] hover:bg-surface-variant px-3 py-1.5 rounded-md transition-colors">
                    <span class="material-symbols-outlined text-[16px]">add</span> Tambah Tugas
                </button>
            </div>

            <!-- Task List -->
            <div class="flex flex-col p-6 pt-0 gap-3">
                
                <!-- Task 1 (Done) -->
                <div class="flex gap-4 items-start p-3">
                    <span class="material-symbols-outlined text-[#470519] rounded mt-0.5 shrink-0 cursor-pointer">check_box</span>
                    <div>
                        <p class="font-label-md text-[14px] text-on-surface-variant line-through mb-1">Finalisasi Konsep Dekorasi</p>
                        <p class="font-body-sm text-[12px] text-on-surface-variant/70">Tenggat: 15 Okt 2024 • PIC: Vendor Dekor</p>
                    </div>
                </div>

                <!-- Task 2 (Done) -->
                <div class="flex gap-4 items-start p-3">
                    <span class="material-symbols-outlined text-[#470519] rounded mt-0.5 shrink-0 cursor-pointer">check_box</span>
                    <div>
                        <p class="font-label-md text-[14px] text-on-surface-variant line-through mb-1">DP Gedung & Katering</p>
                        <p class="font-body-sm text-[12px] text-on-surface-variant/70">Tenggat: 20 Okt 2024 • PIC: Admin</p>
                    </div>
                </div>

                <!-- Task 3 (Current / Highlighted) -->
                <div class="flex gap-4 items-start p-3 bg-[#f8eeef] rounded-xl border border-border-subtle relative">
                    <!-- Checkbox outline -->
                    <span class="material-symbols-outlined text-on-surface-variant mt-0.5 shrink-0 cursor-pointer">check_box_outline_blank</span>
                    <div class="flex-1">
                        <div class="flex justify-between items-start mb-1">
                            <p class="font-label-md text-[14px] font-bold text-on-surface">Fitting Baju Pengantin Pertama</p>
                            <span class="px-2 py-0.5 bg-[#fadbac] text-[#765F39] text-[9px] font-bold tracking-wider rounded">HARI INI</span>
                        </div>
                        <p class="font-body-sm text-[12px] text-on-surface-variant">Tenggat: Hari ini • Lokasi: Butik Kebaya Modern</p>
                    </div>
                </div>

                <!-- Task 4 (Pending) -->
                <div class="flex gap-4 items-start p-3">
                    <span class="material-symbols-outlined text-border-subtle mt-0.5 shrink-0 cursor-pointer">check_box_outline_blank</span>
                    <div>
                        <p class="font-label-md text-[14px] text-on-surface mb-1">Penyebaran Undangan Digital</p>
                        <p class="font-body-sm text-[12px] text-on-surface-variant">Tenggat: 1 Nov 2024 • PIC: Client</p>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
