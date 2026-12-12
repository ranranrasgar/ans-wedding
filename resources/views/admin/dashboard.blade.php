@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519]">Overview</h2>
    <p class="text-[13px] text-on-surface-variant">Ringkasan aktivitas platform hari ini.</p>
</div>

<!-- Statistik -->
<div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-5 mb-8">
    @foreach([
        ['groups', 'Total Klien', number_format($stats['klien'], 0, ',', '.')],
        ['store', 'Vendor Aktif', number_format($stats['vendor_aktif'], 0, ',', '.')],
        ['account_balance_wallet', 'Dana Masuk', 'Rp ' . number_format($stats['dana_masuk'], 0, ',', '.')],
        ['event_available', 'Booking Berjalan', number_format($stats['booking_aktif'], 0, ',', '.')],
    ] as [$icon, $label, $value])
    <div class="bg-surface-white border border-border-subtle rounded-2xl p-4 sm:p-6 min-w-0">
        <span class="material-symbols-outlined text-[#6F1D33] mb-3">{{ $icon }}</span>
        <p class="text-[12px] text-on-surface-variant mb-1">{{ $label }}</p>
        <h3 class="text-[17px] sm:text-[22px] font-bold text-on-surface break-words">{{ $value }}</h3>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <!-- Booking terbaru -->
    <section class="xl:col-span-2 bg-surface-white border border-border-subtle rounded-2xl p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519]">Booking Terbaru</h3>
            <a href="{{ route('admin.finance') }}" class="text-[12px] font-semibold text-[#6F1D33] hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">@include('admin._booking-rows', ['bookings' => $recentBookings])</div>
    </section>

    <!-- Menunggu verifikasi -->
    <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519]">Menunggu Verifikasi</h3>
            <a href="{{ route('admin.vendors', ['verifikasi' => 'pending']) }}" class="text-[12px] font-semibold text-[#6F1D33] hover:underline">Semua</a>
        </div>
        @forelse($pendingVendors as $vendor)
        <a href="{{ route('admin.vendors.show', $vendor->id) }}" class="flex justify-between items-center gap-3 py-3 border-b border-border-subtle last:border-0 hover:text-[#6F1D33]">
            <div>
                <p class="text-[13px] font-semibold">{{ $vendor->name }}</p>
                <p class="text-[12px] text-on-surface-variant">{{ $vendor->city }} · daftar {{ $vendor->created_at->diffForHumans() }}</p>
            </div>
            <span class="material-symbols-outlined text-[18px]">chevron_right</span>
        </a>
        @empty
        <p class="text-[13px] text-on-surface-variant">Tidak ada vendor yang menunggu.</p>
        @endforelse
    </section>
</div>
@endsection
