@extends('layouts.main')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); $vendor = auth()->user()->vendor; @endphp
<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop">
    @include('mitra._nav')

    <a href="{{ url('/mitra') }}" class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary">&larr; Kembali</a>
    <div class="mt-2 mb-xl flex flex-col md:flex-row md:items-end justify-between gap-md">
        <div>
            <p class="font-label-sm text-label-sm text-on-surface-variant">{{ $booking->booking_number }}</p>
            @php
                $pair = collect([$booking->weddingProfile?->bride_name, $booking->weddingProfile?->groom_name])->filter()->join(' & ');
            @endphp
            <h2 class="font-headline-lg text-headline-lg text-on-surface">{{ $pair ?: ($booking->user?->full_name ?? 'Pasangan') }}</h2>
            <p class="font-body-md text-body-md text-on-surface-variant">
                {{ $booking->wedding_date->translatedFormat('l, d F Y') }} · {{ $booking->guest_count }} tamu
                @if($booking->venue_name) · {{ $booking->venue_name }}@endif
                @if($booking->venue_address) ({{ $booking->venue_address }})@endif
            </p>
        </div>
        <div class="flex gap-2">
            <span class="px-3 py-1 rounded-full bg-surface-variant font-label-sm text-label-sm">{{ $booking->statusLabel() }}</span>
            <span class="px-3 py-1 rounded-full bg-secondary-fixed/40 font-label-sm text-label-sm">{{ $booking->paymentStatusLabel() }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
        <div class="lg:col-span-8 space-y-xl">
            <section class="bg-surface-white rounded-[16px] border border-border-subtle p-lg">
                <h3 class="font-headline-md text-headline-md text-primary mb-md">Rincian Layanan</h3>
                @foreach($booking->items as $item)
                <div class="flex justify-between gap-4 py-1 font-body-sm text-body-sm">
                    <span>{{ $item->service_name }} <span class="text-on-surface-variant">× {{ $item->quantity }}</span></span>
                    <span class="whitespace-nowrap">{{ $rp($item->total_price) }}</span>
                </div>
                @endforeach
                @if($booking->customer_notes)
                <p class="mt-md pt-md border-t border-border-subtle font-body-sm text-body-sm"><strong>Catatan customer:</strong> {{ $booking->customer_notes }}</p>
                @endif
            </section>

            <section class="bg-surface-white rounded-[16px] border border-border-subtle p-lg">
                <h3 class="font-headline-md text-headline-md text-primary mb-md">Riwayat Status</h3>
                <ol class="space-y-2 font-body-sm text-body-sm">
                    @foreach($booking->histories as $history)
                    <li class="flex justify-between gap-4">
                        <span>{{ \App\Models\Booking::STATUS_LABELS[$history->to_status] ?? $history->to_status }}@if($history->note) <span class="text-on-surface-variant">— {{ $history->note }}</span>@endif</span>
                        <span class="text-on-surface-variant whitespace-nowrap">{{ $history->created_at->translatedFormat('d M Y H:i') }}</span>
                    </li>
                    @endforeach
                </ol>
            </section>
        </div>

        <aside class="lg:col-span-4 space-y-lg">
            <div class="bg-surface-white rounded-[16px] border border-border-subtle p-lg">
                <h3 class="font-headline-md text-headline-md text-primary mb-md">Kontak Customer</h3>
                <p class="font-body-sm text-body-sm">{{ $booking->user?->full_name ?? '-' }}</p>
                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $booking->user?->email ?? '-' }}</p>
                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $booking->user?->phone ?? '-' }}</p>
                @php $coupleAlbum = $booking->user ? \App\Models\Album::where('user_id', $booking->user_id)->first() : null; @endphp
                @if($coupleAlbum?->allowsPortfolio() && in_array($booking->status, ['in_preparation', 'completed'], true))
                <p class="mt-sm font-body-sm text-body-sm" style="color:#166534">Pasangan mengizinkan foto album dipakai untuk portofolio.
                    <a href="{{ route('album.shared', $coupleAlbum->shareToken()) }}" target="_blank" class="underline">Lihat album</a></p>
                @endif
            </div>

            <div class="bg-surface-white rounded-[16px] border border-border-subtle p-lg">
                <h3 class="font-headline-md text-headline-md text-primary mb-md">Pembayaran</h3>
                <div class="space-y-2 font-body-sm text-body-sm">
                    <div class="flex justify-between"><span>Total</span><span>{{ $rp($booking->total_amount) }}</span></div>
                    <div class="flex justify-between"><span>Dibayar</span><span>{{ $rp($booking->paid_amount) }}</span></div>
                    @if($booking->refunded_amount > 0)
                    <div class="flex justify-between" style="color:#B91C1C"><span>Dikembalikan ke customer</span><span>- {{ $rp($booking->refunded_amount) }}</span></div>
                    @endif
                    <div class="flex justify-between font-label-md text-label-md text-primary"><span>Sisa</span><span>{{ $rp($booking->remaining_amount) }}</span></div>
                </div>
            </div>

            @if($nextStatuses)
            <div class="bg-surface-white rounded-[16px] border border-border-subtle p-lg">
                <h3 class="font-headline-md text-headline-md text-primary mb-md">Perbarui Status</h3>
                @foreach($nextStatuses as $next)
                <form method="POST" action="{{ url('/mitra/booking/' . $booking->booking_number . '/status') }}" class="space-y-2">
                    @csrf
                    <input type="hidden" name="status" value="{{ $next }}">
                    <textarea name="note" rows="2" placeholder="Catatan (opsional)" class="w-full bg-surface-white border border-border-subtle rounded px-md py-sm font-body-sm text-body-sm"></textarea>
                    @php $tooEarly = $next === 'completed' && $booking->wedding_date->isAfter(today()); @endphp
                    <button type="submit" @disabled($tooEarly) class="w-full bg-primary text-on-primary font-label-md text-label-md py-3 rounded hover:opacity-90 disabled:opacity-40">Tandai: {{ \App\Models\Booking::STATUS_LABELS[$next] }}</button>
                    @if($next === 'completed')
                    <p class="text-xs text-on-surface-variant">{{ $tooEarly ? 'Bisa ditandai selesai mulai ' . $booking->wedding_date->translatedFormat('d M Y') . '.' : '' }} Setelah selesai, hak bersih booking ini masuk ke Saldo Siap Dicairkan.</p>
                    @endif
                </form>
                @endforeach
            </div>
            @elseif($booking->status === 'pending_payment')
            <p class="font-body-sm text-body-sm text-on-surface-variant">Booking terkonfirmasi otomatis setelah customer membayar DP.</p>
            @endif
        </aside>
    </div>
</div>
@endsection
