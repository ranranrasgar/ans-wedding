@extends('layouts.main')

@section('content')
<div class="w-full max-w-3xl mx-auto px-margin-mobile md:px-gutter py-section-mobile md:py-section-desktop">
    <div class="text-center mb-xl">
        <span class="material-symbols-outlined text-secondary icon-fill text-5xl">celebration</span>
        <h1 class="font-headline-lg text-headline-lg text-primary mt-sm mb-sm">Booking Berhasil Dibuat</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">
            Selesaikan pembayaran DP {{ \App\Models\Booking::DP_PERCENT }}% agar vendor mengonfirmasi tanggal Anda.
        </p>
    </div>

    <div class="space-y-md">
        @foreach($bookings as $booking)
        <div class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-lg flex flex-col md:flex-row md:items-center justify-between gap-md">
            <div>
                <p class="font-label-sm text-label-sm text-on-surface-variant">{{ $booking->booking_number }}</p>
                <p class="font-headline-md text-headline-md text-on-surface">{{ $booking->vendor->name }}</p>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    {{ $booking->wedding_date->translatedFormat('d F Y') }} ·
                    Total Rp {{ number_format($booking->total_amount, 0, ',', '.') }} ·
                    DP Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}
                </p>
            </div>
            <a href="{{ url('/booking/' . $booking->booking_number) }}" class="bg-primary text-on-primary font-label-md text-label-md px-6 py-3 rounded-full text-center hover:bg-primary-container transition-colors">
                Lihat & Bayar DP
            </a>
        </div>
        @endforeach
    </div>
</div>
@endsection
