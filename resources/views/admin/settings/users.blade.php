@extends('admin.settings.layout')

@section('settings_title', 'Manajemen Pengguna')
@section('settings_subtitle', 'Kelola akses, peran, dan status anggota tim Anda.')

@section('settings_actions')
<a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#470519] text-white rounded-md font-label-md text-sm font-semibold hover:bg-[#6F1D33] transition-colors shadow-sm">
    <span class="material-symbols-outlined text-[18px]">add</span>
    Tambah User
</a>
@endsection

@section('settings_content')
<div class="bg-surface-white border border-border-subtle rounded-[16px] shadow-sm flex flex-col overflow-hidden">
    <!-- Toolbar -->
    <div class="p-6 flex flex-col sm:flex-row justify-between items-center gap-4">
        <!-- Search Bar -->
        <div class="relative w-full sm:max-w-[320px]">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
            <input type="text" placeholder="Cari pengguna..." class="w-full pl-10 pr-4 py-2 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-[13px] transition-colors text-on-surface">
        </div>
        
        <!-- Filter Dropdown -->
        <div class="flex items-center gap-3 w-full sm:w-auto">
            <span class="font-label-sm text-[12px] text-on-surface-variant font-semibold">Filter:</span>
            <div class="relative flex-1 sm:w-[160px]">
                <select class="w-full pl-3 pr-8 py-2 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary text-[13px] text-on-surface appearance-none cursor-pointer">
                    <option>Semua Peran</option>
                    <option>Super Admin</option>
                    <option>Editor Content</option>
                    <option>Finance</option>
                    <option>Editor Vendor</option>
                </select>
                <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px] pointer-events-none">expand_more</span>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto w-full">
        <table class="w-full text-left border-collapse min-w-[700px]">
            <thead>
                <tr class="bg-surface-white border-y border-border-subtle">
                    <th class="py-3 px-6 font-label-sm text-[11px] font-bold text-on-surface-variant">Nama & Email</th>
                    <th class="py-3 px-6 font-label-sm text-[11px] font-bold text-on-surface-variant">Peran</th>
                    <th class="py-3 px-6 font-label-sm text-[11px] font-bold text-on-surface-variant">Status</th>
                    <th class="py-3 px-6 font-label-sm text-[11px] font-bold text-on-surface-variant text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-subtle">
                <!-- User 1 -->
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-4">
                            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=150&q=80" alt="Budi Santoso" class="w-10 h-10 rounded-full object-cover">
                            <div>
                                <p class="font-label-md text-[13px] font-bold text-on-surface">Budi Santoso</p>
                                <p class="font-body-sm text-[12px] text-on-surface-variant">budi@answedding.com</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <span class="inline-block px-3 py-1 rounded-full bg-[#6F1D33] text-white font-label-sm text-[11px] font-semibold">Super Admin</span>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-1.5 font-label-sm text-[12px] text-on-surface">
                            <span class="w-2 h-2 rounded-full bg-[#10B981]"></span> Aktif
                        </div>
                    </td>
                    <td class="py-4 px-6 text-right">
                        <button class="text-on-surface-variant hover:text-[#470519] transition-colors"><span class="material-symbols-outlined text-[20px]">more_vert</span></button>
                    </td>
                </tr>

                <!-- User 2 -->
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-4">
                            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=150&q=80" alt="Siti Rahmawati" class="w-10 h-10 rounded-full object-cover">
                            <div>
                                <p class="font-label-md text-[13px] font-bold text-on-surface">Siti Rahmawati</p>
                                <p class="font-body-sm text-[12px] text-on-surface-variant">siti.r@answedding.com</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <span class="inline-block px-3 py-1 rounded-full bg-[#FDF0DE] text-[#765F39] border border-[#fadbac] font-label-sm text-[11px] font-semibold">Editor Content</span>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-1.5 font-label-sm text-[12px] text-on-surface">
                            <span class="w-2 h-2 rounded-full bg-[#10B981]"></span> Aktif
                        </div>
                    </td>
                    <td class="py-4 px-6 text-right">
                        <button class="text-on-surface-variant hover:text-[#470519] transition-colors"><span class="material-symbols-outlined text-[20px]">more_vert</span></button>
                    </td>
                </tr>

                <!-- User 3 -->
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-4">
                            <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=150&q=80" alt="Diana Kusuma" class="w-10 h-10 rounded-full object-cover">
                            <div>
                                <p class="font-label-md text-[13px] font-bold text-on-surface">Diana Kusuma</p>
                                <p class="font-body-sm text-[12px] text-on-surface-variant">finance@answedding.com</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <span class="inline-block px-3 py-1 rounded-full bg-surface-variant text-on-surface-variant font-label-sm text-[11px] font-semibold">Finance</span>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-1.5 font-label-sm text-[12px] text-on-surface">
                            <span class="w-2 h-2 rounded-full bg-[#10B981]"></span> Aktif
                        </div>
                    </td>
                    <td class="py-4 px-6 text-right">
                        <button class="text-on-surface-variant hover:text-[#470519] transition-colors"><span class="material-symbols-outlined text-[20px]">more_vert</span></button>
                    </td>
                </tr>

                <!-- User 4 -->
                <tr class="hover:bg-surface-container-lowest transition-colors opacity-60">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-surface-variant flex items-center justify-center text-on-surface-variant font-bold text-[14px]">AF</div>
                            <div>
                                <p class="font-label-md text-[13px] font-bold text-on-surface">Ahmad Fauzi</p>
                                <p class="font-body-sm text-[12px] text-on-surface-variant">ahmad@answedding.com</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <span class="inline-block px-3 py-1 rounded-full bg-[#FDF0DE] text-[#765F39] border border-[#fadbac] font-label-sm text-[11px] font-semibold">Editor Vendor</span>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-1.5 font-label-sm text-[12px] text-on-surface-variant">
                            <span class="w-2 h-2 rounded-full bg-on-surface-variant/40"></span> Tidak Aktif
                        </div>
                    </td>
                    <td class="py-4 px-6 text-right">
                        <button class="text-on-surface-variant hover:text-[#470519] transition-colors"><span class="material-symbols-outlined text-[20px]">more_vert</span></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer -->
    <div class="p-4 border-t border-border-subtle flex justify-between items-center text-on-surface-variant font-body-sm text-[12px]">
        <p>Menampilkan 4 pengguna</p>
        <div class="flex items-center gap-3 font-label-sm">
            <span class="text-on-surface-variant/50 cursor-not-allowed">Sebelumnya</span>
            <span class="w-6 h-6 flex items-center justify-center bg-surface-variant text-on-surface rounded font-semibold">1</span>
            <span class="text-on-surface-variant hover:text-on-surface transition-colors cursor-pointer">Selanjutnya</span>
        </div>
    </div>
</div>
@endsection
