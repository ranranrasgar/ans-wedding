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

@include('admin._flash')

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
                @if($booking->refunded_amount > 0)
                <div class="flex justify-between text-red-700"><span>Dikembalikan ke customer</span><span>- {{ $rp($booking->refunded_amount) }}</span></div>
                @endif
                @if($booking->commission_rate !== null)
                <div class="flex justify-between text-on-surface-variant"><span>Komisi platform (dikunci)</span><span>{{ rtrim(rtrim(number_format((float) $booking->commission_rate, 2, ',', '.'), '0'), ',') }}%</span></div>
                <div class="flex justify-between text-on-surface-variant"><span>Hak bersih vendor</span><span>{{ $rp(app(\App\Services\VendorBalance::class)->netShare($booking)) }}{{ in_array($booking->status, \App\Services\VendorBalance::RELEASED_STATUSES, true) ? '' : ' (ditahan)' }}</span></div>
                @endif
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

        @if($booking->refunds->isNotEmpty())
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6 text-[13px]">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-3">Refund ke Customer</h3>
            @foreach($booking->refunds as $refund)
            <div class="flex flex-wrap justify-between gap-3 py-2 border-b border-border-subtle last:border-0">
                <div>
                    <p class="font-semibold">{{ $rp($refund->amount) }} · ref {{ $refund->transfer_reference }}</p>
                    <p class="text-on-surface-variant">{{ $refund->reason }}</p>
                    <p class="text-[12px] text-on-surface-variant">{{ $refund->created_at->translatedFormat('d M Y H:i') }} oleh {{ $refund->processor?->full_name ?? 'Admin' }}</p>
                </div>
                @if($refund->proof_url)<a href="{{ $refund->proof_url }}" target="_blank" rel="noopener" class="text-[#6F1D33] font-semibold hover:underline">Bukti transfer</a>@endif
            </div>
            @endforeach
        </section>
        @endif

        @if($booking->canBeCancelledByAdmin())
        <section class="bg-surface-white border border-red-200 rounded-2xl p-6 text-[13px]" x-data="{ open: false, amount: {{ $booking->refundableAmount() }} }">
            <div class="flex flex-wrap justify-between items-center gap-3">
                <div>
                    <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519]">Batalkan &amp; Refund</h3>
                    <p class="text-on-surface-variant">Transfer refund dari rekening platform ke customer, lalu catat di sini. Dana yang tidak dikembalikan menjadi hak vendor.</p>
                </div>
                <button type="button" @click="open = !open" class="px-4 py-2 rounded-full border border-red-300 text-red-700 font-semibold" x-text="open ? 'Tutup' : 'Batalkan Booking'">Batalkan Booking</button>
            </div>
            <form x-show="open" x-cloak method="POST" action="{{ route('admin.bookings.cancel', $booking->booking_number) }}" enctype="multipart/form-data" class="mt-4 grid gap-3 sm:grid-cols-2"
                  onsubmit="return confirm('Batalkan booking ini? Tindakan ini tidak bisa dibatalkan.')">
                @csrf
                <label class="grid gap-1">Nominal refund (maks {{ $rp($booking->refundableAmount()) }})
                    <input type="number" name="refund_amount" x-model.number="amount" min="0" max="{{ $booking->refundableAmount() }}" required class="px-3 py-2 rounded-xl border border-border-subtle">
                </label>
                <label class="grid gap-1">No. referensi transfer refund
                    <input name="transfer_reference" value="{{ old('transfer_reference') }}" :required="amount > 0" class="px-3 py-2 rounded-xl border border-border-subtle">
                </label>
                <label class="grid gap-1 sm:col-span-2">Alasan pembatalan
                    <textarea name="reason" rows="2" required class="px-3 py-2 rounded-xl border border-border-subtle">{{ old('reason') }}</textarea>
                </label>
                <label class="grid gap-1">Bukti transfer (opsional)
                    <input type="file" name="proof" accept="image/*,application/pdf">
                </label>
                <p class="text-on-surface-variant self-end">Untuk vendor: <strong x-text="'Rp ' + Math.max(0, {{ $booking->refundableAmount() }} - (amount || 0)).toLocaleString('id-ID')"></strong> (sebelum komisi)</p>
                @if($errors->any())<p class="sm:col-span-2 text-red-700">{{ $errors->first() }}</p>@endif
                <div class="sm:col-span-2"><button class="px-5 py-2 rounded-full bg-red-700 text-white font-semibold">Batalkan & Catat Refund</button></div>
            </form>
        </section>
        @endif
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
