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

    @php
        $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $payable = $bookings->filter->canBePaid()->values();
        $grandDp = $payable->sum(fn ($b) => $b->nextPaymentAmount());
    @endphp

    @if(session('error'))
    <div class="mb-lg rounded-[12px] border border-red-300 bg-red-50 p-md text-red-800 text-sm">{{ session('error') }}</div>
    @endif

    @if($payable->count() > 1)
    <div class="mb-xl rounded-[16px] border-2 border-primary bg-primary/5 p-lg flex flex-col md:flex-row md:items-center justify-between gap-md">
        <div>
            <span class="inline-block px-3 py-0.5 rounded-full bg-primary text-on-primary text-[11px] font-semibold mb-2">Pembayaran Kolektif · 1 Invoice Platform</span>
            <h2 class="font-headline-md text-headline-md text-primary">Bayar Sekaligus {{ $payable->count() }} Vendor ({{ $rp($grandDp) }})</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Satukan DP semua vendor menjadi 1 invoice Midtrans melalui platform Ans Wedding, atau bayar per vendor satu per satu.</p>
        </div>
        <form method="POST" action="{{ route('payments.collective.pay') }}" class="shrink-0">
            @csrf
            @foreach($payable as $pb)
            <input type="hidden" name="booking_ids[]" value="{{ $pb->id }}">
            @endforeach
            <button type="submit" class="w-full md:w-auto bg-primary text-on-primary font-label-md text-label-md px-6 py-3 rounded-full hover:bg-primary-container transition-colors whitespace-nowrap">
                Bayar Kolektif (1 Invoice) &rarr;
            </button>
        </form>
    </div>
    @endif

    <div class="space-y-md">
        @foreach($bookings as $booking)
        <div class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-lg flex flex-col md:flex-row md:items-center justify-between gap-md">
            <div>
                <p class="font-label-sm text-label-sm text-on-surface-variant">{{ $booking->booking_number }}</p>
                <p class="font-headline-md text-headline-md text-on-surface">{{ $booking->vendor?->name ?? 'Vendor tidak tersedia' }}</p>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    {{ $booking->wedding_date->translatedFormat('d F Y') }} ·
                    Total {{ $rp($booking->total_amount) }} ·
                    DP {{ $rp($booking->dp_amount) }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if($booking->canBePaid())
                <form method="POST" action="{{ url('/booking/' . $booking->booking_number . '/bayar') }}">
                    @csrf
                    <button type="submit" class="border border-primary text-primary hover:bg-primary hover:text-on-primary font-label-md text-label-md px-5 py-2.5 rounded-full text-center transition-colors">
                        Bayar Per Vendor ({{ $rp($booking->nextPaymentAmount()) }})
                    </button>
                </form>
                @endif
                <a href="{{ url('/booking/' . $booking->booking_number) }}" class="bg-surface-container text-on-surface font-label-md text-label-md px-5 py-2.5 rounded-full text-center hover:bg-border-subtle transition-colors">
                    Detail Booking
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
