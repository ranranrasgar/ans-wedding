@extends('admin.settings.layout')

@section('settings_title', 'Database & Penyimpanan Cloud')
@section('settings_subtitle', 'Kelola pencadangan data sistem dan konfigurasikan integrasi penyimpanan aset media eksternal Anda.')

@section('settings_content')
<div class="flex flex-col lg:flex-row gap-6">

    <!-- Manajemen Database (Left) -->
    <div class="flex-1 bg-surface-white border border-border-subtle rounded-[16px] shadow-sm flex flex-col">
        <div class="p-6">
            <div class="flex flex-col xl:flex-row justify-between xl:items-start gap-4 mb-2">
                <div>
                    <h3 class="font-display-lg text-[20px] font-bold text-on-surface font-['Playfair_Display'] mb-1">Manajemen Database</h3>
                    <p class="font-body-sm text-[12px] text-on-surface-variant max-w-[280px]">Cadangkan atau pulihkan data penting sistem operasional pernikahan.</p>
                </div>
                <button class="flex items-center justify-center gap-2 px-4 py-2 bg-[#470519] text-white rounded-md font-label-md text-[12px] font-semibold hover:bg-[#6F1D33] transition-colors shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[16px]">cloud_upload</span>
                    Cadangkan Sekarang
                </button>
            </div>
        </div>
        
        <div class="flex-1">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-variant/50 border-y border-border-subtle">
                        <th class="py-3 px-6 font-label-sm text-[11px] font-bold text-on-surface-variant">Nama Berkas</th>
                        <th class="py-3 px-6 font-label-sm text-[11px] font-bold text-on-surface-variant">Tanggal Dibuat</th>
                        <th class="py-3 px-6 font-label-sm text-[11px] font-bold text-on-surface-variant">Ukuran</th>
                        <th class="py-3 px-6"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    <!-- Row 1 -->
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-[20px] text-on-surface-variant/50">database</span>
                                <span class="font-body-sm text-[12px] text-on-surface">db_backup_20231024_0800.sql.gz</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 font-body-sm text-[12px] text-on-surface-variant">
                            24 Okt 2023,<br>08:00
                        </td>
                        <td class="py-4 px-6 font-body-sm text-[12px] text-on-surface-variant">14.2 MB</td>
                        <td class="py-4 px-6 text-right">
                            <button class="text-on-surface-variant hover:text-[#470519] transition-colors"><span class="material-symbols-outlined text-[18px]">restore</span></button>
                        </td>
                    </tr>
                    <!-- Row 2 -->
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-[20px] text-on-surface-variant/50">database</span>
                                <span class="font-body-sm text-[12px] text-on-surface">db_backup_20231023_0800.sql.gz</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 font-body-sm text-[12px] text-on-surface-variant">
                            23 Okt 2023,<br>08:00
                        </td>
                        <td class="py-4 px-6 font-body-sm text-[12px] text-on-surface-variant">14.1 MB</td>
                        <td class="py-4 px-6 text-right">
                            <button class="text-on-surface-variant hover:text-[#470519] transition-colors"><span class="material-symbols-outlined text-[18px]">restore</span></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-border-subtle text-center">
            <a href="#" class="font-label-sm text-[12px] font-semibold text-[#470519] hover:underline">Lihat Semua Riwayat</a>
        </div>
    </div>

    <!-- Integrasi Cloudflare R2 (Right) -->
    <div class="w-full lg:w-[380px] bg-surface-white border border-border-subtle rounded-[16px] shadow-sm p-6 shrink-0">
        <div class="flex items-center gap-2 mb-2">
            <h3 class="font-display-lg text-[20px] font-bold text-on-surface font-['Playfair_Display']">Integrasi Cloudflare R2</h3>
            <span class="material-symbols-outlined text-[18px] text-[#765F39]">shield</span>
        </div>
        <p class="font-body-sm text-[12px] text-on-surface-variant mb-6">Konfigurasi bucket penyimpanan S3-compatible untuk foto resolusi tinggi dan dokumen vendor.</p>

        <div class="flex flex-col gap-5">
            <div>
                <label class="block font-label-sm text-[11px] font-semibold text-on-surface mb-2">ID Akun (Account ID)</label>
                <input type="text" value="a1b2c3d4e5f6g7h8i9j0" class="w-full px-3 py-2 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary text-[12px] text-on-surface font-mono">
            </div>
            
            <div>
                <label class="block font-label-sm text-[11px] font-semibold text-on-surface mb-2">Kunci Akses (Access Key ID)</label>
                <input type="text" value="AKIAIOSFODNN7EXAMPLE" class="w-full px-3 py-2 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary text-[12px] text-on-surface font-mono">
            </div>
            
            <div>
                <label class="block font-label-sm text-[11px] font-semibold text-on-surface mb-2">Kunci Rahasia (Secret Access Key)</label>
                <div class="relative">
                    <input type="password" value="secretpasswordhere" class="w-full pl-3 pr-10 py-2 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary text-[12px] text-on-surface font-mono">
                    <button class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-on-surface"><span class="material-symbols-outlined text-[16px]">visibility_off</span></button>
                </div>
            </div>
            
            <div>
                <label class="block font-label-sm text-[11px] font-semibold text-on-surface mb-2">Nama Bucket</label>
                <input type="text" value="ans-wedding-media-prod" class="w-full px-3 py-2 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary text-[12px] text-on-surface font-mono">
            </div>
        </div>

        <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-border-subtle">
            <button class="flex items-center gap-1.5 px-4 py-2 border border-border-subtle text-on-surface-variant rounded-md font-label-md text-[12px] font-semibold hover:bg-surface-variant transition-colors">
                <span class="material-symbols-outlined text-[16px]">sync_alt</span>
                Uji Koneksi
            </button>
            <button class="px-4 py-2 bg-[#470519] text-white rounded-md font-label-md text-[12px] font-semibold hover:bg-[#6F1D33] transition-colors shadow-sm">
                Simpan Pengaturan
            </button>
        </div>
    </div>

</div>
@endsection
