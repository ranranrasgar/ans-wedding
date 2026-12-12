@extends('layouts.admin')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $payTone = ['paid' => 'ok', 'pending' => 'warn', 'failed' => 'bad', 'expired' => 'muted', 'cancelled' => 'muted'];
    $field = 'px-4 py-2 rounded-full bg-surface-white border border-border-subtle focus:outline-none focus:border-[#6F1D33] text-[13px]';
@endphp
<div class="mb-8 flex flex-wrap justify-between items-end gap-4">
    <div>
        <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519]">Laporan Keuangan</h2>
        <p class="text-[13px] text-on-surface-variant">Booking dan pembayaran dari seluruh vendor.</p>
    </div>
    <a href="{{ route('admin.payouts') }}" class="px-4 py-2 rounded-full bg-[#6F1D33] text-white text-[13px] font-semibold hover:opacity-90">Kelola Pencairan Vendor &rarr;</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
    @foreach([
        ['Dana Masuk', $rp($stats['dana_masuk']), 'Pembayaran berhasil'],
        ['Piutang', $rp($stats['piutang']), 'Sisa tagihan booking yang belum dibatalkan'],
        ['Pembayaran Menunggu', $stats['menunggu'], 'Transaksi belum diselesaikan customer'],
    ] as [$label, $value, $hint])
    <div class="bg-surface-white border border-border-subtle rounded-2xl p-6">
        <p class="text-[12px] text-on-surface-variant mb-1">{{ $label }}</p>
        <h3 class="text-[17px] sm:text-[22px] font-bold text-on-surface break-words">{{ $value }}</h3>
        <p class="text-[11px] text-on-surface-variant mt-1">{{ $hint }}</p>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <section class="xl:col-span-2 bg-surface-white border border-border-subtle rounded-2xl p-6">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519]">Daftar Booking</h3>
            <form method="GET" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nomor booking" class="{{ $field }} w-40">
                <select name="status" class="{{ $field }}">
                    <option value="">Semua status</option>
                    @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="px-4 py-2 rounded-full bg-[#6F1D33] text-white text-[13px] font-semibold">Filter</button>
            </form>
        </div>
        <div class="overflow-x-auto">@include('admin._booking-rows', ['bookings' => $bookings])</div>
        <div class="mt-4">{{ $bookings->links() }}</div>
    </section>

    <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
        <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-4">Transaksi Terbaru</h3>
        @forelse($recentPayments as $payment)
        <div class="flex justify-between items-start gap-3 py-3 border-b border-border-subtle last:border-0 text-[13px]">
            <div class="min-w-0">
                @if($payment->booking)
                <a href="{{ url('/admin/bookings/' . $payment->booking->booking_number) }}" class="font-semibold hover:text-[#6F1D33]">{{ $payment->payment_number }}</a>
                @else
                <a href="{{ route('invoices.show', $payment->payment_number) }}" class="font-semibold hover:text-[#6F1D33]">{{ $payment->payment_number }}</a>
                <span class="ml-1 inline-block px-2 py-0.5 rounded-full bg-[#6F1D33]/10 text-[#6F1D33] text-[10px] font-semibold">Kolektif ({{ $payment->allocations->count() }} vendor)</span>
                @endif
                <p class="text-[12px] text-on-surface-variant">{{ $payment->typeLabel() }} · {{ $payment->created_at->translatedFormat('d M Y H:i') }}</p>
            </div>
            <div class="text-right shrink-0">
                <p class="whitespace-nowrap">{{ $rp($payment->amount) }}</p>
                @include('admin._badge', ['text' => $payment->statusLabel(), 'tone' => $payTone[$payment->status] ?? 'muted'])
            </div>
        </div>
        @empty
        <p class="text-[13px] text-on-surface-variant">Belum ada transaksi.</p>
        @endforelse
    </section>
</div>
@endsection
