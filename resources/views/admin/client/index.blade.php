@extends('layouts.admin')

@section('search_placeholder', 'Cari client...')

@section('content')
<!-- Header -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-4">
    <div>
        <h2 class="font-display-lg text-[36px] text-primary font-bold mb-2 font-['Playfair_Display']">Manajemen Client</h2>
        <p class="font-body-sm text-[15px] text-on-surface-variant">Daftar calon pengantin yang telah mendaftar di platform.</p>
    </div>
    <div>
        <a href="{{ route('admin.clients.create') }}" class="flex items-center gap-2 px-5 py-3 bg-primary text-on-primary rounded-md font-label-md text-sm font-semibold hover:bg-primary-container transition-colors shadow-sm inline-flex">
            <span class="material-symbols-outlined text-[18px]">add</span>
            Tambah Client Manual
        </a>
    </div>
</div>

<!-- Table Container -->
<div class="bg-surface-white rounded-[16px] border border-border-subtle shadow-sm flex flex-col overflow-hidden">
    
    <!-- Table Toolbar -->
    <div class="p-4 border-b border-border-subtle flex justify-between items-center bg-surface-white">
        <!-- Filter Pills -->
        <div class="flex gap-2">
            <button class="px-4 py-1.5 rounded-full bg-[#F3D7B0] text-on-secondary-fixed-variant font-label-sm text-[13px] font-semibold transition-colors">
                Semua (124)
            </button>
            <button class="px-4 py-1.5 rounded-full bg-surface-variant text-on-surface-variant font-label-sm text-[13px] font-medium hover:bg-[#e1d8d9] transition-colors">
                Eksplorasi (45)
            </button>
            <button class="px-4 py-1.5 rounded-full bg-surface-variant text-on-surface-variant font-label-sm text-[13px] font-medium hover:bg-[#e1d8d9] transition-colors">
                DP Terbayar (12)
            </button>
        </div>
        <!-- Filter Button -->
        <button class="flex items-center gap-2 px-3 py-1.5 text-on-surface-variant font-label-sm text-[13px] font-medium hover:bg-surface-variant rounded transition-colors">
            <span class="material-symbols-outlined text-[18px]">filter_list</span>
            Filter
        </button>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto w-full">
        <table class="w-full text-left border-collapse min-w-[900px]">
            <thead>
                <tr class="bg-surface-container-lowest border-b border-border-subtle">
                    <th class="py-4 px-6 font-title-caps text-[12px] font-bold text-on-surface-variant uppercase tracking-wider">Nama Pasangan</th>
                    <th class="py-4 px-6 font-title-caps text-[12px] font-bold text-on-surface-variant uppercase tracking-wider">Kontak</th>
                    <th class="py-4 px-6 font-title-caps text-[12px] font-bold text-on-surface-variant uppercase tracking-wider">Rencana Pernikahan</th>
                    <th class="py-4 px-6 font-title-caps text-[12px] font-bold text-on-surface-variant uppercase tracking-wider">Status</th>
                    <th class="py-4 px-6 font-title-caps text-[12px] font-bold text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-subtle bg-surface-white">
                
                <!-- Row 1 -->
                <tr class="hover:bg-surface-container-lowest transition-colors group">
                    <td class="py-5 px-6">
                        <div class="flex items-center gap-4">
                            <div class="w-[46px] h-[46px] rounded-full bg-[#f1e2e4] text-[#470519] flex items-center justify-center font-display-lg text-lg font-bold font-['Playfair_Display'] shrink-0">
                                AR
                            </div>
                            <div>
                                <p class="font-label-md text-[14px] font-bold text-on-surface">Andi & Rina</p>
                                <p class="font-body-sm text-[13px] text-on-surface-variant mt-0.5">ID: CL-2024-089</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-5 px-6">
                        <p class="font-body-sm text-[14px] text-on-surface">andi.w@email.com</p>
                        <p class="font-body-sm text-[13px] text-on-surface-variant mt-0.5">0812-3456-7890</p>
                    </td>
                    <td class="py-5 px-6">
                        <p class="font-body-sm text-[14px] text-on-surface">12 November 2024</p>
                        <p class="font-body-sm text-[13px] text-on-surface-variant mt-0.5">Bali, Indonesia</p>
                    </td>
                    <td class="py-5 px-6">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#E9E0E1] text-[#544244] font-label-sm text-[12px] font-medium">
                            Eksplorasi
                        </span>
                    </td>
                    <td class="py-5 px-6 text-right">
                        <a href="{{ route('admin.clients.show', 1) }}" class="inline-block px-4 py-2 bg-surface-white border border-outline text-on-surface font-label-sm text-[13px] font-semibold rounded-md hover:bg-surface-variant transition-colors shadow-sm text-center">
                            Lihat Detail
                        </a>
                    </td>
                </tr>

                <!-- Row 2 -->
                <tr class="hover:bg-surface-container-lowest transition-colors group">
                    <td class="py-5 px-6">
                        <div class="flex items-center gap-4">
                            <div class="w-[46px] h-[46px] rounded-full bg-[#f4e6d4] text-[#470519] flex items-center justify-center font-display-lg text-lg font-bold font-['Playfair_Display'] shrink-0">
                                BS
                            </div>
                            <div>
                                <p class="font-label-md text-[14px] font-bold text-on-surface">Budi & Sarah</p>
                                <p class="font-body-sm text-[13px] text-on-surface-variant mt-0.5">ID: CL-2024-090</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-5 px-6">
                        <p class="font-body-sm text-[14px] text-on-surface">sarah.j@email.com</p>
                        <p class="font-body-sm text-[13px] text-on-surface-variant mt-0.5">0813-5555-4444</p>
                    </td>
                    <td class="py-5 px-6">
                        <p class="font-body-sm text-[14px] text-on-surface">05 Januari 2025</p>
                        <p class="font-body-sm text-[13px] text-on-surface-variant mt-0.5">Jakarta, Indonesia</p>
                    </td>
                    <td class="py-5 px-6">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#FDF0DE] text-[#765F39] font-label-sm text-[12px] font-medium border border-[#fadbac]">
                            Kustomisasi Paket
                        </span>
                    </td>
                    <td class="py-5 px-6 text-right">
                        <a href="{{ route('admin.clients.show', 2) }}" class="inline-block px-4 py-2 bg-surface-white border border-outline text-on-surface font-label-sm text-[13px] font-semibold rounded-md hover:bg-surface-variant transition-colors shadow-sm text-center">
                            Lihat Detail
                        </a>
                    </td>
                </tr>

                <!-- Row 3 -->
                <tr class="hover:bg-surface-container-lowest transition-colors group">
                    <td class="py-5 px-6">
                        <div class="flex items-center gap-4">
                            <div class="w-[46px] h-[46px] rounded-full bg-[#f1e2e4] text-[#470519] flex items-center justify-center font-display-lg text-lg font-bold font-['Playfair_Display'] shrink-0">
                                CD
                            </div>
                            <div>
                                <p class="font-label-md text-[14px] font-bold text-on-surface">Cakra & Dian</p>
                                <p class="font-body-sm text-[13px] text-on-surface-variant mt-0.5">ID: CL-2024-091</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-5 px-6">
                        <p class="font-body-sm text-[14px] text-on-surface">cakra.d@email.com</p>
                        <p class="font-body-sm text-[13px] text-on-surface-variant mt-0.5">0856-7777-8888</p>
                    </td>
                    <td class="py-5 px-6">
                        <p class="font-body-sm text-[14px] text-on-surface">20 Desember 2024</p>
                        <p class="font-body-sm text-[13px] text-on-surface-variant mt-0.5">Bandung, Indonesia</p>
                    </td>
                    <td class="py-5 px-6">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#FADBD8] text-[#93000A] font-label-sm text-[12px] font-medium">
                            DP Terbayar
                        </span>
                    </td>
                    <td class="py-5 px-6 text-right">
                        <a href="{{ route('admin.clients.show', 3) }}" class="inline-block px-4 py-2 bg-surface-white border border-outline text-on-surface font-label-sm text-[13px] font-semibold rounded-md hover:bg-surface-variant transition-colors shadow-sm text-center">
                            Lihat Detail
                        </a>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="p-6 border-t border-border-subtle bg-surface-white flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="font-body-sm text-[13px] text-on-surface-variant">Menampilkan 1-3 dari 124 client</p>
        <div class="flex items-center gap-2">
            <button class="w-8 h-8 rounded border border-border-subtle flex items-center justify-center text-on-surface-variant hover:bg-surface-variant transition-colors" disabled>
                <span class="material-symbols-outlined text-[16px]">chevron_left</span>
            </button>
            <button class="w-8 h-8 rounded bg-primary text-on-primary font-label-sm text-[13px] font-semibold flex items-center justify-center transition-colors">
                1
            </button>
            <button class="w-8 h-8 rounded border border-border-subtle text-on-surface hover:bg-surface-variant font-label-sm text-[13px] font-semibold flex items-center justify-center transition-colors">
                2
            </button>
            <button class="w-8 h-8 rounded border border-border-subtle text-on-surface hover:bg-surface-variant font-label-sm text-[13px] font-semibold flex items-center justify-center transition-colors">
                3
            </button>
            <button class="w-8 h-8 rounded border border-border-subtle flex items-center justify-center text-on-surface-variant hover:bg-surface-variant transition-colors">
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            </button>
        </div>
    </div>
</div>
@endsection
