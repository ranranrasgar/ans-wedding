@extends('layouts.admin')

@section('content')
<!-- Header -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-4">
    <div>
        <h2 class="font-display-lg text-[36px] text-on-surface font-bold mb-2 font-['Playfair_Display']">Laporan Keuangan</h2>
        <p class="font-body-sm text-[15px] text-on-surface-variant">Ringkasan performa finansial Ans Wedding periode ini.</p>
    </div>
    <div>
        <button class="flex items-center gap-2 px-5 py-2.5 bg-[#470519] text-white rounded-md font-label-md text-sm font-semibold hover:bg-primary-container transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[18px]">download</span>
            Unduh Laporan
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Card 1 -->
    <div class="bg-surface-white rounded-[16px] border border-border-subtle shadow-sm p-6 flex flex-col justify-between h-[160px]">
        <div class="flex justify-between items-start">
            <div>
                <p class="font-label-sm text-[11px] font-bold text-on-surface-variant uppercase tracking-wider mb-2">PENDAPATAN TOTAL</p>
                <h3 class="font-display-lg text-[28px] text-on-surface font-bold font-['Playfair_Display'] leading-none">Rp 850.000.000</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-[#6F1D33] text-white flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
            </div>
        </div>
        <div class="flex items-center gap-2 mt-4">
            <span class="material-symbols-outlined text-[16px] text-[#765F39]">trending_up</span>
            <p class="font-body-sm text-[13px] text-[#765F39]">+12.5% dari bulan lalu</p>
        </div>
    </div>

    <!-- Card 2 -->
    <div class="bg-surface-white rounded-[16px] border border-border-subtle shadow-sm p-6 flex flex-col justify-between h-[160px]">
        <div class="flex justify-between items-start">
            <div>
                <p class="font-label-sm text-[11px] font-bold text-on-surface-variant uppercase tracking-wider mb-2">PEMBAYARAN VENDOR TERTUNDA</p>
                <h3 class="font-display-lg text-[28px] text-[#C20012] font-bold font-['Playfair_Display'] leading-none">Rp 120.500.000</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-[#F5E6E8] text-[#93000A] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">assignment_late</span>
            </div>
        </div>
        <div class="mt-4">
            <p class="font-body-sm text-[13px] text-on-surface-variant">4 Invoice menunggu pelunasan</p>
        </div>
    </div>

    <!-- Card 3 -->
    <div class="bg-surface-white rounded-[16px] border border-border-subtle shadow-sm p-6 flex flex-col justify-between h-[160px]">
        <div class="flex justify-between items-start">
            <div>
                <p class="font-label-sm text-[11px] font-bold text-on-surface-variant uppercase tracking-wider mb-2">PROFIT BERSIH (ESTIMASI)</p>
                <h3 class="font-display-lg text-[28px] text-on-surface font-bold font-['Playfair_Display'] leading-none">Rp 215.000.000</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-[#F3D7B0] text-[#765F39] flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">savings</span>
            </div>
        </div>
        <div class="flex items-center gap-2 mt-4">
            <span class="material-symbols-outlined text-[16px] text-[#765F39]">trending_up</span>
            <p class="font-body-sm text-[13px] text-[#765F39]">+5% dari target</p>
        </div>
    </div>
</div>

<!-- Middle Section: Chart & Recent Transactions -->
<div class="flex flex-col xl:flex-row gap-6 mb-8">
    
    <!-- Left: Bar Chart -->
    <div class="flex-1 bg-surface-white rounded-[16px] border border-border-subtle shadow-sm p-6 md:p-8 flex flex-col">
        <div class="flex justify-between items-center mb-8">
            <h3 class="font-display-lg text-[24px] font-bold text-on-surface font-['Playfair_Display']">Tren Pendapatan Bulanan</h3>
            <button class="flex items-center gap-2 px-3 py-1.5 bg-surface-variant rounded text-on-surface-variant font-label-sm text-[13px]">
                Tahun Ini (2024)
                <span class="material-symbols-outlined text-[16px]">expand_more</span>
            </button>
        </div>
        
        <div class="relative flex-1 w-full mt-4" style="min-height: 250px;">
            <!-- Horizontal Lines -->
            <div class="absolute inset-0 flex flex-col justify-between text-[11px] text-on-surface-variant font-medium">
                <div class="flex items-center gap-4 w-full border-b border-border-subtle pb-1"><span class="w-8 text-right">1M</span><div class="flex-1"></div></div>
                <div class="flex items-center gap-4 w-full border-b border-border-subtle pb-1"><span class="w-8 text-right">750Jt</span><div class="flex-1"></div></div>
                <div class="flex items-center gap-4 w-full border-b border-border-subtle pb-1"><span class="w-8 text-right">500Jt</span><div class="flex-1"></div></div>
                <div class="flex items-center gap-4 w-full border-b border-border-subtle pb-1"><span class="w-8 text-right">250Jt</span><div class="flex-1"></div></div>
                <div class="flex items-center gap-4 w-full pb-1"><span class="w-8 text-right">0</span><div class="flex-1 border-b-2 border-border-subtle"></div></div>
            </div>

            <!-- Bars -->
            <div class="absolute inset-0 left-[48px] right-0 flex items-end justify-between px-2 pb-5">
                <!-- Jan (350Jt) -->
                <div class="w-[12%] bg-[#470519] rounded-t-sm" style="height: 35%;"></div>
                <!-- Feb (550Jt) -->
                <div class="w-[12%] bg-[#470519] rounded-t-sm" style="height: 55%;"></div>
                <!-- Mar (850Jt) -->
                <div class="w-[12%] bg-[#470519] rounded-t-sm" style="height: 85%;"></div>
                <!-- Apr (250Jt) -->
                <div class="w-[12%] bg-[#470519] rounded-t-sm" style="height: 25%;"></div>
                <!-- Mei (Projected 80Jt) -->
                <div class="w-[12%] bg-[#E9E0E1] rounded-t-sm" style="height: 8%;"></div>
                <!-- Jun (Projected 80Jt) -->
                <div class="w-[12%] bg-[#E9E0E1] rounded-t-sm" style="height: 8%;"></div>
            </div>

            <!-- X Axis Labels -->
            <div class="absolute bottom-[-24px] left-[48px] right-0 flex justify-between px-4 text-[11px] text-on-surface-variant font-medium">
                <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>Mei</span><span>Jun</span>
            </div>
        </div>
    </div>

    <!-- Right: Recent Transactions -->
    <div class="w-full xl:w-[360px] bg-surface-white rounded-[16px] border border-border-subtle shadow-sm p-6 flex flex-col shrink-0">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-label-sm text-[12px] font-bold text-on-surface uppercase tracking-wider">TRANSAKSI TERBARU</h3>
            <a href="#" class="text-[12px] font-medium text-on-surface-variant hover:text-primary transition-colors">Lihat Semua</a>
        </div>

        <div class="flex flex-col gap-5">
            <!-- Item 1 -->
            <div class="flex justify-between items-start pb-4 border-b border-border-subtle">
                <div>
                    <h4 class="font-label-md text-[14px] font-bold text-on-surface">Bpk. Reza & Ibu Siti</h4>
                    <p class="font-body-sm text-[12px] text-on-surface-variant">#ORD-2403-01</p>
                </div>
                <div class="text-right">
                    <p class="font-body-sm text-[14px] text-on-surface mb-1">Rp 150.000.000</p>
                    <span class="inline-block px-2 py-0.5 rounded bg-[#FDF0DE] text-[#765F39] text-[10px] font-semibold border border-[#fadbac]">Lunas</span>
                </div>
            </div>

            <!-- Item 2 -->
            <div class="flex justify-between items-start pb-4 border-b border-border-subtle">
                <div>
                    <h4 class="font-label-md text-[14px] font-bold text-on-surface">Andi & Clara Wedding</h4>
                    <p class="font-body-sm text-[12px] text-on-surface-variant">#ORD-2403-02</p>
                </div>
                <div class="text-right">
                    <p class="font-body-sm text-[14px] text-on-surface mb-1">Rp 85.000.000</p>
                    <span class="inline-block px-2 py-0.5 rounded bg-[#E9E0E1] text-[#544244] text-[10px] font-semibold">DP 50%</span>
                </div>
            </div>

            <!-- Item 3 -->
            <div class="flex justify-between items-start">
                <div>
                    <h4 class="font-label-md text-[14px] font-bold text-on-surface">Keluarga Bpk. Wijaya</h4>
                    <p class="font-body-sm text-[12px] text-on-surface-variant">#ORD-2403-03</p>
                </div>
                <div class="text-right">
                    <p class="font-body-sm text-[14px] text-on-surface mb-1">Rp 200.000.000</p>
                    <span class="inline-block px-2 py-0.5 rounded bg-[#F5E6E8] text-[#93000A] text-[10px] font-semibold">Menunggu</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Section: Transaction Table -->
<div class="bg-surface-white rounded-[16px] border border-border-subtle shadow-sm flex flex-col overflow-hidden">
    <div class="p-6 border-b border-border-subtle flex justify-between items-center">
        <h3 class="font-display-lg text-[22px] font-bold text-on-surface font-['Playfair_Display']">Daftar Transaksi Lengkap</h3>
        <button class="flex items-center gap-2 px-3 py-1.5 border border-border-subtle rounded text-on-surface-variant font-label-sm text-[13px] hover:bg-surface-variant transition-colors">
            <span class="material-symbols-outlined text-[18px]">filter_list</span>
            Filter
        </button>
    </div>

    <div class="overflow-x-auto w-full">
        <table class="w-full text-left border-collapse min-w-[800px]">
            <thead>
                <tr class="bg-surface-container-lowest border-b border-border-subtle">
                    <th class="py-3 px-6 font-label-sm text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">ID PESANAN</th>
                    <th class="py-3 px-6 font-label-sm text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">NAMA KLIEN</th>
                    <th class="py-3 px-6 font-label-sm text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">PAKET</th>
                    <th class="py-3 px-6 font-label-sm text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">TOTAL PEMBAYARAN</th>
                    <th class="py-3 px-6 font-label-sm text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">STATUS</th>
                    <th class="py-3 px-6 font-label-sm text-[11px] font-bold text-on-surface-variant uppercase tracking-wider text-right">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-subtle bg-surface-white">
                <!-- Row 1 -->
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="py-4 px-6 font-body-sm text-[13px] text-on-surface-variant">#ORD-2403-01</td>
                    <td class="py-4 px-6 font-body-sm text-[14px] text-on-surface">Bpk. Reza & Ibu Siti</td>
                    <td class="py-4 px-6 font-body-sm text-[14px] text-on-surface">Royal Diamond</td>
                    <td class="py-4 px-6 font-body-sm text-[14px] text-on-surface">Rp 150.000.000</td>
                    <td class="py-4 px-6">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#FDF0DE] text-[#765F39] font-label-sm text-[11px] font-semibold border border-[#fadbac]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#765F39]"></span> Lunas
                        </span>
                    </td>
                    <td class="py-4 px-6 text-right font-label-sm text-[13px] font-medium text-on-surface-variant hover:text-primary transition-colors cursor-pointer">Detail</td>
                </tr>
                <!-- Row 2 -->
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="py-4 px-6 font-body-sm text-[13px] text-on-surface-variant">#ORD-2403-02</td>
                    <td class="py-4 px-6 font-body-sm text-[14px] text-on-surface">Andi & Clara Wedding</td>
                    <td class="py-4 px-6 font-body-sm text-[14px] text-on-surface">Elegant Sapphire</td>
                    <td class="py-4 px-6 font-body-sm text-[14px] text-on-surface">Rp 85.000.000</td>
                    <td class="py-4 px-6">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#E9E0E1] text-[#544244] font-label-sm text-[11px] font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#544244]"></span> DP 50%
                        </span>
                    </td>
                    <td class="py-4 px-6 text-right font-label-sm text-[13px] font-medium text-on-surface-variant hover:text-primary transition-colors cursor-pointer">Detail</td>
                </tr>
                <!-- Row 3 -->
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="py-4 px-6 font-body-sm text-[13px] text-on-surface-variant">#ORD-2403-03</td>
                    <td class="py-4 px-6 font-body-sm text-[14px] text-on-surface">Keluarga Bpk. Wijaya</td>
                    <td class="py-4 px-6 font-body-sm text-[14px] text-on-surface">Custom Premium</td>
                    <td class="py-4 px-6 font-body-sm text-[14px] text-on-surface">Rp 200.000.000</td>
                    <td class="py-4 px-6">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#F5E6E8] text-[#93000A] font-label-sm text-[11px] font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#93000A]"></span> Menunggu
                        </span>
                    </td>
                    <td class="py-4 px-6 text-right font-label-sm text-[13px] font-medium text-on-surface-variant hover:text-primary transition-colors cursor-pointer">Detail</td>
                </tr>
                <!-- Row 4 -->
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="py-4 px-6 font-body-sm text-[13px] text-on-surface-variant">#ORD-2402-15</td>
                    <td class="py-4 px-6 font-body-sm text-[14px] text-on-surface">Siska & Dimas</td>
                    <td class="py-4 px-6 font-body-sm text-[14px] text-on-surface">Classic Ruby</td>
                    <td class="py-4 px-6 font-body-sm text-[14px] text-on-surface">Rp 120.000.000</td>
                    <td class="py-4 px-6">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#FDF0DE] text-[#765F39] font-label-sm text-[11px] font-semibold border border-[#fadbac]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#765F39]"></span> Lunas
                        </span>
                    </td>
                    <td class="py-4 px-6 text-right font-label-sm text-[13px] font-medium text-on-surface-variant hover:text-primary transition-colors cursor-pointer">Detail</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection
