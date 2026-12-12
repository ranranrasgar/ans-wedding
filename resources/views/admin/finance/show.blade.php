@extends('layouts.admin')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $payTone = ['paid' => 'ok', 'pending' => 'warn', 'failed' => 'bad'];
@endphp
<a href="{{ route('admin.finance') }}" class="text-[13px] text-on-surface-variant hover:text-[#6F1D33]">&larr; Laporan keuangan</a>
<div class="mt-2 mb-8 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-[12px] text-on-surface-variant">{{ $booking->booking_number }}</p>
        <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519]">{{ $booking->weddingProfile?->bride_name }} & {{ $booking->weddingProfile?->groom_name }}</h2>
        <p class="text-[13px] text-on-surface-variant">{{ $booking->wedding_date->translatedFormat('l, d F Y') }} · {{ $booking->guest_count }} tamu · {{ $booking->venue_name }}</p>
    </div>
    <div class="flex gap-2">
        @include('admin._badge', ['text' => $booking->statusLabel()])
        @include('admin._badge', ['text' => $booking->paymentStatusLabel()])
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="xl:col-span-2 space-y-6">
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-3">Rincian</h3>
            @foreach($booking->items as $item)
            <div class="flex justify-between gap-4 py-1 text-[13px]"><span>{{ $item->service_name }} × {{ $item->quantity }}</span><span class="whitespace-nowrap">{{ $rp($item->total_price) }}</span></div>
            @endforeach
            <div class="mt-3 pt-3 border-t border-border-subtle space-y-1 text-[13px]">
                <div class="flex justify-between"><span>Total</span><span>{{ $rp($booking->total_amount) }}</span></div>
                <div class="flex justify-between"><span>Dibayar</span><span>{{ $rp($booking->paid_amount) }}</span></div>
                <div class="flex justify-between font-semibold text-[#6F1D33]"><span>Sisa</span><span>{{ $rp($booking->remaining_amount) }}</span></div>
            </div>
        </section>

        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6 overflow-x-auto">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-3">Pembayaran</h3>
            <table class="w-full text-left text-[13px]">
                <thead><tr class="text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-border-subtle">
                    <th class="py-2 pr-4">Nomor</th><th class="py-2 pr-4">Jenis</th><th class="py-2 pr-4">Metode</th><th class="py-2 pr-4 text-right">Jumlah</th><th class="py-2">Status</th>
                </tr></thead>
                <tbody>
                    @forelse($booking->allPayments() as $payment)
                    @php $allocatedAmount = $booking->allocationAmountFor($payment); @endphp
                    <tr class="border-b border-border-subtle last:border-0">
                        <td class="py-2 pr-4">
                            @if($payment->isCollective())
                            <a href="{{ route('invoices.show', $payment->payment_number) }}" class="font-semibold text-[#6F1D33] hover:underline">{{ $payment->payment_number }}</a>
                            <span class="ml-1 inline-block px-2 py-0.5 rounded-full bg-[#6F1D33]/10 text-[#6F1D33] text-[10px] font-semibold">Kolektif</span>
                            @else
                            {{ $payment->payment_number }}
                            @endif
                            <div class="text-[12px] text-on-surface-variant">{{ $payment->paid_at?->translatedFormat('d M Y H:i') ?? $payment->created_at->translatedFormat('d M Y H:i') }}</div>
                        </td>
                        <td class="py-2 pr-4">{{ $payment->typeLabel() }}</td>
                        <td class="py-2 pr-4">{{ $payment->method }}</td>
                        <td class="py-2 pr-4 text-right whitespace-nowrap">
                            {{ $rp($allocatedAmount) }}
                            @if($payment->isCollective())
                            <div class="text-[11px] text-on-surface-variant">Total invoice {{ $rp($payment->amount) }}</div>
                            @endif
                        </td>
                        <td class="py-2">@include('admin._badge', ['text' => $payment->statusLabel(), 'tone' => $payTone[$payment->status] ?? 'muted'])</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="py-4 text-on-surface-variant">Belum ada pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>

    <aside class="space-y-6">
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6 text-[13px]">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-3">Pihak Terkait</h3>
            <p class="text-on-surface-variant">Customer</p>
            <a href="{{ route('admin.clients.show', $booking->user_id) }}" class="font-semibold hover:text-[#6F1D33]">{{ $booking->user?->full_name }}</a>
            <p class="mb-3 text-on-surface-variant">{{ $booking->user?->email }}</p>
            <p class="text-on-surface-variant">Vendor</p>
            <a href="{{ route('admin.vendors.show', $booking->vendor_id) }}" class="font-semibold hover:text-[#6F1D33]">{{ $booking->vendor?->name }}</a>
        </section>

        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6 text-[13px]">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-3">Riwayat Status</h3>
            @foreach($booking->histories as $history)
            <div class="py-1.5">
                <p>{{ \App\Models\Booking::STATUS_LABELS[$history->to_status] ?? $history->to_status }}@if($history->note) <span class="text-on-surface-variant">— {{ $history->note }}</span>@endif</p>
                <p class="text-[12px] text-on-surface-variant">{{ $history->created_at->translatedFormat('d M Y H:i') }}</p>
            </div>
            @endforeach
        </section>
    </aside>
</div>
@endsection
