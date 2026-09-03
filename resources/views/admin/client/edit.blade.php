@extends('layouts.admin')

@section('content')
<form action="#" method="POST">
    <!-- Top Actions & Header -->
    <div class="mb-6">
        <a href="{{ route('admin.clients') }}" class="inline-flex items-center gap-1.5 font-label-sm text-[12px] text-on-surface-variant hover:text-on-surface transition-colors mb-4">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            Kembali ke Manajemen Client
        </a>
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-display-lg text-[32px] font-bold text-on-surface font-['Playfair_Display'] mb-1">Edit Profil Client — Andi & Rina</h2>
                <p class="font-body-sm text-[14px] text-on-surface-variant">12 November 2024 • Grand Ballroom Ritz</p>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.clients.show', 1) }}" class="font-label-md text-[13px] font-semibold text-on-surface hover:text-[#470519] transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-[#470519] text-white rounded-md font-label-md text-[13px] font-semibold hover:bg-[#6F1D33] transition-colors shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column: Profile Card Edit -->
        <div class="flex flex-col gap-6">
            <div class="bg-surface-white border border-border-subtle rounded-[16px] shadow-sm p-8 flex flex-col items-center text-center">
                <div class="relative mb-4">
                    <img src="https://images.unsplash.com/photo-1519741497674-611481863552?w=300&q=80" alt="Couple" class="w-24 h-24 rounded-full object-cover border-2 border-surface-variant">
                    <button type="button" class="absolute bottom-0 right-0 w-8 h-8 bg-surface-white border border-border-subtle rounded-full shadow-sm flex items-center justify-center text-on-surface-variant hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[16px]">edit</span>
                    </button>
                </div>
                
                <h3 class="font-display-lg text-[22px] font-bold text-on-surface font-['Playfair_Display'] leading-tight mb-1">Andi Pratama &<br>Rina Wijaya</h3>
                <p class="font-body-sm text-[12px] text-on-surface-variant mb-6">Client ID: #CL-2024-089</p>
                
                <div class="w-full border-t border-border-subtle mb-6"></div>
                
                <div class="w-full flex flex-col gap-4 text-left">
                    <div>
                        <label class="block font-label-sm text-[12px] text-on-surface-variant mb-1.5">Nama Lengkap</label>
                        <input type="text" value="Andi Pratama & Rina Wijaya" class="w-full px-3 py-2 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary text-[13px] text-on-surface">
                    </div>
                    
                    <div>
                        <label class="block font-label-sm text-[12px] text-on-surface-variant mb-1.5">Client ID (Read-only)</label>
                        <input type="text" value="#CL-2024-089" readonly class="w-full px-3 py-2 rounded-lg border border-border-subtle bg-[#fbf9f9] text-[13px] text-on-surface-variant cursor-not-allowed">
                    </div>

                    <div>
                        <label class="block font-label-sm text-[12px] text-on-surface-variant mb-1.5">Email</label>
                        <input type="email" value="andi.rina.wed@email.com" class="w-full px-3 py-2 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary text-[13px] text-on-surface">
                    </div>

                    <div>
                        <label class="block font-label-sm text-[12px] text-on-surface-variant mb-1.5">Nomor Telepon</label>
                        <input type="text" value="+62 812 3456 7890" class="w-full px-3 py-2 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary text-[13px] text-on-surface">
                    </div>

                    <div>
                        <label class="block font-label-sm text-[12px] text-on-surface-variant mb-1.5">Alamat Pengiriman</label>
                        <textarea rows="3" class="w-full px-3 py-2 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary text-[13px] text-on-surface resize-none">Jl. Sudirman No. 45, Jakarta Selatan</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Rencana Pernikahan -->
        <div class="lg:col-span-2 flex flex-col">
            <div class="bg-surface-white border border-border-subtle rounded-[16px] shadow-sm p-8">
                <h3 class="font-display-lg text-[22px] font-bold text-on-surface font-['Playfair_Display'] mb-6">Informasi Rencana Pernikahan</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block font-label-sm text-[12px] text-on-surface-variant mb-1.5">Tanggal Pernikahan</label>
                        <div class="relative">
                            <input type="date" value="2024-11-12" class="w-full px-3 py-2 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary text-[13px] text-on-surface appearance-none">
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px] pointer-events-none">calendar_today</span>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block font-label-sm text-[12px] text-on-surface-variant mb-1.5">Nama Venue</label>
                        <input type="text" value="Grand Ballroom Ritz" class="w-full px-3 py-2 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary text-[13px] text-on-surface">
                    </div>
                    
                    <div>
                        <label class="block font-label-sm text-[12px] text-on-surface-variant mb-1.5">Paket Terpilih</label>
                        <div class="relative">
                            <select class="w-full px-3 py-2 pr-8 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary text-[13px] text-on-surface appearance-none cursor-pointer">
                                <option>Pilih Paket</option>
                                <option selected>Royal Elegance Package</option>
                                <option>Intimate Rose Package</option>
                                <option>Garden Bliss Package</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px] pointer-events-none">expand_more</span>
                        </div>
                    </div>

                    <div>
                        <label class="block font-label-sm text-[12px] text-on-surface-variant mb-1.5">Jumlah Tamu</label>
                        <input type="number" value="500" class="w-full px-3 py-2 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary text-[13px] text-on-surface">
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
