@extends('layouts.main')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $input = 'bg-surface-white border border-border-subtle rounded-full px-4 py-2 text-sm focus:outline-none focus:border-primary';
@endphp
<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop">
    @include('mitra._nav')

    <div class="flex flex-wrap justify-between items-center gap-4 mb-lg">
        <div>
            <h2 class="font-headline-lg text-headline-lg text-on-surface">History Transaksi & Pembayaran</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Pantau seluruh pesanan pengantin serta dana pembayaran Midtrans yang masuk melalui platform.</p>
        </div>
        <a href="{{ route('mitra.payouts') }}" class="bg-primary text-on-primary font-label-md text-label-md px-5 py-2.5 rounded-full hover:opacity-90">
            Kelola Pencairan Dana
        </a>
    </div>

    <!-- Ringkasan Keuangan Vendor -->
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-md mb-xl">
        <div class="bg-surface-white border border-border-subtle rounded-[16px] p-md sm:p-lg min-w-0">
            <p class="font-label-sm text-label-sm text-on-surface-variant">Total Uang Masuk (Midtrans)</p>
            <p class="font-headline-lg text-[18px] sm:text-headline-lg text-primary mt-1 break-words">{{ $rp($summary['gross_paid']) }}</p>
        </div>
        <div class="bg-surface-white border border-border-subtle rounded-[16px] p-md sm:p-lg min-w-0">
            <p class="font-label-sm text-label-sm text-on-surface-variant">Komisi Platform ({{ $summary['commission_rate'] }}%)</p>
            <p class="font-headline-lg text-[18px] sm:text-headline-lg text-on-surface mt-1 break-words">{{ $rp($summary['platform_fee']) }}</p>
        </div>
        <div class="bg-surface-white border border-border-subtle rounded-[16px] p-md sm:p-lg min-w-0">
            <p class="font-label-sm text-label-sm text-on-surface-variant">Hak Bersih Vendor</p>
            <p class="font-headline-lg text-[18px] sm:text-headline-lg text-on-surface mt-1 break-words">{{ $rp($summary['net_earned']) }}</p>
        </div>
        <div class="bg-surface-white border border-border-subtle rounded-[16px] p-md sm:p-lg min-w-0">
            <p class="font-label-sm text-label-sm text-on-surface-variant">Saldo Siap Dicairkan</p>
            <p class="font-headline-lg text-[18px] sm:text-headline-lg text-primary mt-1 break-words">{{ $rp($summary['available_balance']) }}</p>
        </div>
    </section>

    <!-- Filter Transaksi -->
    <form method="GET" class="flex flex-wrap gap-3 mb-md">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari no. booking / nama pengantin..." class="{{ $input }} w-64">
        <select name="status" class="{{ $input }}">
            <option value="">Semua Status Booking</option>
            @foreach(\App\Models\Booking::STATUS_LABELS as $k => $label)
            <option value="{{ $k }}" @selected(($filters['status'] ?? '') === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="payment_status" class="{{ $input }}">
            <option value="">Semua Status Pembayaran</option>
            @foreach(\App\Models\Booking::PAYMENT_STATUS_LABELS as $k => $label)
            <option value="{{ $k }}" @selected(($filters['payment_status'] ?? '') === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-primary text-on-primary px-5 py-2 rounded-full text-sm font-semibold">Terapkan</button>
        @if(array_filter($filters))
        <a href="{{ route('mitra.transactions') }}" class="px-3 py-2 text-sm text-on-surface-variant hover:text-primary">Reset</a>
        @endif
    </form>

    <!-- Tabel Riwayat Booking -->
    <section class="bg-surface-white border border-border-subtle rounded-[16px] p-lg mb-xl overflow-x-auto">
        <h3 class="font-headline-md text-headline-md text-primary mb-md">Daftar Seluruh Pesanan</h3>
        <table class="w-full text-left font-body-sm text-body-sm min-w-[760px]">
            <thead>
                <tr class="border-b border-border-subtle text-on-surface-variant font-label-sm">
                    <th class="py-2.5 pr-4">Booking</th>
                    <th class="py-2.5 pr-4">Pasangan & Acara</th>
                    <th class="py-2.5 pr-4">Status</th>
                    <th class="py-2.5 pr-4 text-right">Total Tagihan</th>
                    <th class="py-2.5 pr-4 text-right">Sudah Dibayar</th>
                    <th class="py-2.5 pr-4 text-right">Hak Bersih</th>
                    <th class="py-2.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                @php
                    $netShare = max(0, (int) $booking->paid_amount - (int) round($booking->paid_amount * $summary['commission_rate'] / 100));
                @endphp
                <tr class="border-b border-border-subtle last:border-0">
                    <td class="py-3 pr-4">
                        <a href="{{ url('/mitra/booking/' . $booking->booking_number) }}" class="font-semibold text-primary hover:underline">{{ $booking->booking_number }}</a>
                        <div class="text-xs text-on-surface-variant">{{ $booking->created_at->translatedFormat('d M Y') }}</div>
                    </td>
                    <td class="py-3 pr-4">
                        @php
                            $pair = collect([$booking->weddingProfile?->bride_name, $booking->weddingProfile?->groom_name])->filter()->join(' & ');
                        @endphp
                        <div class="font-semibold text-on-surface">{{ $pair ?: ($booking->user?->full_name ?? 'Pasangan') }}</div>
                        <div class="text-xs text-on-surface-variant">Acara: {{ $booking->wedding_date->translatedFormat('d M Y') }}</div>
                    </td>
                    <td class="py-3 pr-4">
                        <div>{{ $booking->statusLabel() }}</div>
                        <div class="text-xs text-on-surface-variant">{{ $booking->paymentStatusLabel() }}</div>
                    </td>
                    <td class="py-3 pr-4 text-right whitespace-nowrap">{{ $rp($booking->total_amount) }}</td>
                    <td class="py-3 pr-4 text-right whitespace-nowrap font-semibold text-primary">{{ $rp($booking->paid_amount) }}</td>
                    <td class="py-3 pr-4 text-right whitespace-nowrap">{{ $rp($netShare) }}</td>
                    <td class="py-3 text-right">
                        <a href="{{ url('/mitra/booking/' . $booking->booking_number) }}" class="font-label-md text-primary hover:underline">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-6 text-center text-on-surface-variant">Belum ada transaksi pesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $bookings->links() }}</div>
    </section>

    <!-- Tabel Riwayat Transaksi Midtrans -->
    <section class="bg-surface-white border border-border-subtle rounded-[16px] p-lg overflow-x-auto">
        <h3 class="font-headline-md text-headline-md text-primary mb-md">Riwayat Pembayaran Midtrans</h3>
        <table class="w-full text-left font-body-sm text-body-sm min-w-[700px]">
            <thead>
                <tr class="border-b border-border-subtle text-on-surface-variant font-label-sm">
                    <th class="py-2.5 pr-4">Order ID Pembayaran</th>
                    <th class="py-2.5 pr-4">Booking</th>
                    <th class="py-2.5 pr-4">Jenis</th>
                    <th class="py-2.5 pr-4 text-right">Nominal</th>
                    <th class="py-2.5 pr-4">Status</th>
                    <th class="py-2.5 text-right">Tanggal Lunas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                @php
                    $vendorBookings = $payment->isCollective()
                        ? $payment->allocations->filter(fn ($a) => $a->booking?->vendor_id === $vendor->id)->pluck('booking')->filter()
                        : collect([$payment->booking])->filter();
                    $vendorAmount = $payment->amountForVendor($vendor->id);
                @endphp
                <tr class="border-b border-border-subtle last:border-0">
                    <td class="py-3 pr-4 font-mono text-xs text-on-surface">
                        {{ $payment->payment_number }}
                        @if($payment->isCollective())
                        <div class="font-sans text-[11px] text-primary font-semibold mt-0.5">Invoice Kolektif Platform</div>
                        @endif
                    </td>
                    <td class="py-3 pr-4">
                        @foreach($vendorBookings as $vb)
                        <a href="{{ url('/mitra/booking/' . $vb->booking_number) }}" class="text-primary hover:underline block">{{ $vb->booking_number }}</a>
                        @endforeach
                    </td>
                    <td class="py-3 pr-4 text-xs">{{ $payment->typeLabel() }}</td>
                    <td class="py-3 pr-4 text-right whitespace-nowrap font-semibold">
                        {{ $rp($vendorAmount) }}
                        @if($payment->isCollective())
                        <div class="text-[11px] font-normal text-on-surface-variant">Total invoice {{ $rp($payment->amount) }}</div>
                        @endif
                    </td>
                    <td class="py-3 pr-4">{{ $payment->statusLabel() }}</td>
                    <td class="py-3 text-right text-on-surface-variant whitespace-nowrap">{{ $payment->paid_at ? $payment->paid_at->translatedFormat('d M Y H:i') : '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-6 text-center text-on-surface-variant">Belum ada catatan pembayaran masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $payments->links() }}</div>
    </section>
</div>
@endsection
