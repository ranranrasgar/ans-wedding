@extends('layouts.main')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp
<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop">
    @include('mitra._nav')

    <!-- Statistik -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-xl">
        @foreach([
            ['Menunggu pembayaran', $stats['menunggu_pembayaran']],
            ['Terkonfirmasi', $stats['terkonfirmasi']],
            ['Selesai', $stats['selesai']],
            ['Dana masuk', $rp($stats['dana_masuk'])],
        ] as [$label, $value])
        <div class="bg-surface-white border border-border-subtle rounded-[16px] p-5">
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-1">{{ $label }}</p>
            <p class="font-headline-md text-[18px] sm:text-headline-md text-primary break-words">{{ $value }}</p>
        </div>
        @endforeach
    </div>

    @if($serviceCount === 0)
    <div class="mb-xl rounded-[16px] border border-border-subtle p-lg flex flex-col md:flex-row md:items-center justify-between gap-md">
        <p class="font-body-md text-body-md text-on-surface">Anda belum punya layanan aktif. Tambahkan layanan agar muncul di katalog dan "Bangun Pernikahanmu".</p>
        <a href="{{ url('/mitra/layanan/create') }}" class="bg-primary text-on-primary font-label-md text-label-md px-6 py-3 rounded-full text-center whitespace-nowrap">Tambah Layanan</a>
    </div>
    @endif

    <!-- Booking mendatang -->
    <section class="bg-surface-white border border-border-subtle rounded-[16px] p-6 md:p-8">
        <h2 class="font-headline-md text-headline-md text-primary mb-6">Booking Mendatang</h2>
        @forelse($upcoming as $booking)
        <a href="{{ url('/mitra/booking/' . $booking->booking_number) }}" class="flex flex-col md:flex-row md:items-center justify-between gap-3 p-4 border border-border-subtle rounded-xl hover:border-secondary transition-colors mb-3 last:mb-0">
            <div>
                <p class="font-label-sm text-label-sm text-on-surface-variant">{{ $booking->booking_number }} · {{ $booking->wedding_date->translatedFormat('d M Y') }}</p>
                @php
                    $pair = collect([$booking->weddingProfile?->bride_name, $booking->weddingProfile?->groom_name])->filter()->join(' & ');
                @endphp
                <p class="font-label-md text-label-md text-on-surface">{{ $pair ?: ($booking->user?->full_name ?? 'Pasangan') }}</p>
                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $booking->guest_count }} tamu · Total {{ $rp($booking->total_amount) }} · Dibayar {{ $rp($booking->paid_amount) }}</p>
            </div>
            <div class="flex gap-2 shrink-0">
                <span class="px-3 py-1 rounded-full bg-surface-variant font-label-sm text-label-sm text-on-surface">{{ $booking->statusLabel() }}</span>
                <span class="px-3 py-1 rounded-full bg-secondary-fixed/40 font-label-sm text-label-sm text-on-surface">{{ $booking->paymentStatusLabel() }}</span>
            </div>
        </a>
        @empty
        <p class="font-body-md text-body-md text-on-surface-variant">Belum ada booking mendatang.</p>
        @endforelse
    </section>
</div>
@endsection
