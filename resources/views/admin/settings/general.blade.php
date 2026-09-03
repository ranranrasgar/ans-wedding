@extends('admin.settings.layout')

@section('settings_title', 'Pengaturan Umum')
@section('settings_subtitle', 'Kelola profil aplikasi, preferensi, dan konfigurasi sistem Anda.')

@section('settings_content')
<div class="flex flex-col gap-6">

    <!-- Identitas Brand -->
    <div class="bg-surface-white border border-border-subtle rounded-[16px] p-6 shadow-sm">
        <h3 class="font-display-lg text-[20px] font-bold text-on-surface font-['Playfair_Display'] mb-6">Identitas Brand</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Logo Utama -->
            <div>
                <label class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">Logo Utama</label>
                <div class="border-2 border-dashed border-border-subtle rounded-xl p-6 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-surface-variant transition-colors min-h-[160px]">
                    <div class="w-16 h-16 bg-surface-white shadow-sm border border-border-subtle flex items-center justify-center rounded-lg mb-4 p-2">
                        <img src="{{ asset('logo.png') }}" onerror="this.src='https://ui-avatars.com/api/?name=AW&background=F5E6E8&color=470519'" alt="Logo" class="max-w-full max-h-full object-contain">
                    </div>
                    <span class="material-symbols-outlined text-on-surface-variant mb-1">cloud_upload</span>
                    <p class="font-label-sm text-[11px] font-semibold text-on-surface">Klik untuk mengunggah logo baru</p>
                    <p class="font-body-sm text-[11px] text-on-surface-variant mt-1">PNG, JPG atau SVG. Maks 2MB.</p>
                </div>
            </div>

            <!-- Favicon -->
            <div>
                <label class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">Ikon Situs (Favicon)</label>
                <div class="border-2 border-dashed border-border-subtle rounded-xl p-6 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-surface-variant transition-colors min-h-[160px]">
                    <div class="w-12 h-12 bg-surface-white shadow-sm border border-border-subtle flex items-center justify-center rounded-full mb-4 p-2">
                        <img src="{{ asset('logo.png') }}" onerror="this.src='https://ui-avatars.com/api/?name=A&background=FDF0DE&color=765F39'" alt="Favicon" class="max-w-full max-h-full object-contain rounded-full">
                    </div>
                    <span class="material-symbols-outlined text-on-surface-variant mb-1">cloud_upload</span>
                    <p class="font-label-sm text-[11px] font-semibold text-on-surface">Unggah Favicon</p>
                    <p class="font-body-sm text-[11px] text-on-surface-variant mt-1">Bentuk persegi direkomendasikan.</p>
                </div>
            </div>
        </div>

        <div class="mb-5">
            <label class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">Nama Aplikasi</label>
            <input type="text" value="Ans Wedding Admin" class="w-full px-4 py-2.5 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-[13px] text-on-surface">
        </div>

        <div>
            <label class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">Deskripsi Singkat</label>
            <textarea rows="3" class="w-full px-4 py-2.5 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-[13px] text-on-surface resize-none">Platform manajemen lengkap untuk vendor dan paket pernikahan mewah.</textarea>
        </div>
    </div>

    <!-- Kontak & Sosial Media -->
    <div class="bg-surface-white border border-border-subtle rounded-[16px] p-6 shadow-sm">
        <h3 class="font-display-lg text-[20px] font-bold text-on-surface font-['Playfair_Display'] mb-6">Kontak & Sosial Media</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
            <div>
                <label class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">Email Utama</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">mail</span>
                    <input type="email" value="hello@answedding.com" class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-[13px] text-on-surface">
                </div>
            </div>
            <div>
                <label class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">Nomor Telepon</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">call</span>
                    <input type="text" value="+62 812 3456 7890" class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-[13px] text-on-surface">
                </div>
            </div>
        </div>

        <div>
            <label class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">Instagram URL</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">link</span>
                <input type="url" value="https://instagram.com/answedding" class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-[13px] text-on-surface">
            </div>
        </div>
        
        <div class="mt-6 flex justify-end">
            <button class="px-5 py-2.5 bg-[#470519] text-white rounded-md font-label-md text-[13px] font-semibold hover:bg-[#6F1D33] transition-colors shadow-sm">
                Simpan Perubahan
            </button>
        </div>
    </div>

</div>
@endsection
