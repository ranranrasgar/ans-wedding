@extends('layouts.main')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $isAdmin = auth()->user()?->hasRole('admin');
    $bookingDetailUrl = fn (string $num) => $isAdmin ? route('admin.bookings.show', $num) : url('/booking/' . $num);
    $toneMap = [
        'paid' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
        'failed' => 'bg-red-50 text-red-800 border-red-200',
        'expired' => 'bg-surface-container text-on-surface-variant border-border-subtle',
        'cancelled' => 'bg-surface-container text-on-surface-variant border-border-subtle',
    ];
    $allocs = $payment->allocations->sortBy(fn ($a) => $a->booking?->booking_number ?? '');
@endphp
<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl">
    <a href="{{ auth()->user()?->hasRole('admin') ? route('admin.finance') : url('/dashboard') }}" class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary inline-block mb-md">&larr; {{ auth()->user()?->hasRole('admin') ? 'Kembali ke Laporan Keuangan' : 'Kembali ke Dashboard' }}</a>

    @if(session('status'))
    <div class="mb-lg rounded-[12px] border border-primary/30 bg-primary/5 p-md text-primary text-sm">{{ session('status') }}</div>
    @endif
    @if(session('error'))
    <div class="mb-lg rounded-[12px] border border-red-300 bg-red-50 p-md text-red-800 text-sm">{{ session('error') }}</div>
    @endif

    <div class="flex flex-wrap justify-between items-start gap-md mb-xl pb-lg border-b border-border-subtle">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <span class="px-3 py-1 rounded-full bg-primary/10 text-primary font-label-sm text-xs font-semibold">1 Invoice Kolektif Platform</span>
                <span class="px-3 py-1 rounded-full border text-xs font-semibold {{ $toneMap[$payment->status] ?? 'bg-surface-container text-on-surface' }}">{{ $payment->statusLabel() }}</span>
            </div>
            <h1 class="font-display-md text-3xl md:text-display-md text-primary mb-xs">{{ $payment->payment_number }}</h1>
            <p class="font-body-md text-body-md text-on-surface-variant">
                {{ $payment->owner()?->full_name ?? 'Customer' }} · {{ $payment->typeLabel() }} · Dibuat {{ $payment->created_at->translatedFormat('d M Y H:i') }}
            </p>
        </div>
        <div class="text-left md:text-right">
            <span class="font-label-sm text-label-sm text-on-surface-variant block">Total Pembayaran 1 Invoice</span>
            <span class="font-headline-lg text-2xl md:text-headline-lg text-primary font-bold">{{ $rp($payment->amount) }}</span>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-xl items-start">
        <div class="w-full lg:w-2/3 space-y-md">
            <h2 class="font-headline-md text-headline-md text-primary">Rincian Alokasi ke Vendor ({{ $allocs->count() }} Booking)</h2>

            @forelse($allocs as $allocation)
            @php $b = $allocation->booking; @endphp
            <div class="bg-surface-white border border-border-subtle rounded-[16px] p-lg">
                <div class="flex flex-wrap justify-between items-start gap-md mb-3">
                    <div>
                        <p class="font-label-sm text-xs text-on-surface-variant">{{ $b?->booking_number ?? 'Booking dihapus' }}</p>
                        <h3 class="font-headline-md text-lg text-primary">{{ $b?->vendor?->name ?? 'Vendor' }}</h3>
                        @if($b)
                        <p class="font-body-sm text-xs text-on-surface-variant">
                            {{ $b->wedding_date->translatedFormat('d M Y') }} · {{ $b->guest_count }} tamu · Status booking: <strong>{{ $b->paymentStatusLabel() }}</strong>
                        </p>
                        @endif
                    </div>
                    <div class="text-left sm:text-right">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-surface-container text-[11px] font-semibold text-on-surface mb-1">
                            {{ $allocation->payment_type === 'dp' ? 'Alokasi DP' : 'Alokasi Pelunasan' }}
                        </span>
                        <p class="font-headline-md text-base text-primary font-bold whitespace-nowrap">{{ $rp($allocation->amount) }}</p>
                        @if($b)
                        <p class="text-[11px] text-on-surface-variant">Total booking {{ $rp($b->total_amount) }} (Sisa {{ $rp($b->remaining_amount) }})</p>
                        @endif
                    </div>
                </div>

                @if($b && $b->items->isNotEmpty())
                <div class="pt-3 border-t border-border-subtle space-y-1 text-xs text-on-surface-variant">
                    @foreach($b->items as $item)
                    <div class="flex justify-between gap-4">
                        <span>{{ $item->service_name }} &times; {{ $item->quantity }}</span>
                        <span class="whitespace-nowrap">{{ $rp($item->total_price) }}</span>
                    </div>
                    @endforeach
                </div>
                @endif

                @if($b)
                <div class="mt-3 pt-3 border-t border-border-subtle flex justify-end">
                    <a href="{{ $bookingDetailUrl($b->booking_number) }}" class="font-label-sm text-xs text-primary hover:underline">Lihat detail booking &rarr;</a>
                </div>
                @endif
            </div>
            @empty
            <div class="bg-surface-white border border-border-subtle rounded-[16px] p-lg text-sm text-on-surface-variant">
                @if($payment->booking)
                Invoice ini merujuk langsung ke booking <a href="{{ $bookingDetailUrl($payment->booking->booking_number) }}" class="text-primary font-semibold underline">{{ $payment->booking->booking_number }}</a>.
                @else
                Belum ada rincian alokasi booking.
                @endif
            </div>
            @endforelse
        </div>

        <aside class="w-full lg:w-1/3">
            <div class="bg-surface-white border border-border-subtle rounded-[16px] p-xl lg:sticky lg:top-24">
                <h2 class="font-headline-md text-headline-md text-primary mb-md">Pembayaran Platform</h2>
                <div class="space-y-sm text-sm mb-lg">
                    <div class="flex justify-between"><span class="text-on-surface-variant">Jumlah Booking</span><span>{{ $allocs->count() }} vendor</span></div>
                    <div class="flex justify-between"><span class="text-on-surface-variant">Jenis Tagihan</span><span>{{ $payment->typeLabel() }}</span></div>
                    <div class="flex justify-between"><span class="text-on-surface-variant">Status</span><span class="font-semibold">{{ $payment->statusLabel() }}</span></div>
                    <div class="flex justify-between font-bold text-base text-primary pt-sm border-t border-border-subtle">
                        <span>Total 1 Invoice</span>
                        <span>{{ $rp($payment->amount) }}</span>
                    </div>
                </div>

                @if($payment->status === 'pending' && $payment->payment_url)
                <a href="{{ $payment->payment_url }}" class="block w-full bg-primary text-on-primary text-center font-label-md text-label-md py-md rounded-full hover:opacity-90 transition-opacity">
                    Bayar 1 Invoice via Midtrans &rarr;
                </a>
                <p class="mt-sm text-[11px] text-on-surface-variant">Satu kali pembayaran ke rekening resmi platform Ans Wedding. Dana otomatis dialokasikan ke {{ $allocs->count() }} booking vendor di atas setelah terkonfirmasi.</p>
                @elseif($payment->status === 'paid')
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-xs text-emerald-900">
                    <p class="font-semibold mb-1">Pembayaran Lunas Diterima</p>
                    <p>Dibayar pada {{ $payment->paid_at?->translatedFormat('d M Y H:i') }} ({{ strtoupper($payment->method) }}). Saldo masing-masing vendor telah diperbarui otomatis.</p>
                </div>
                @elseif($payment->expired_at)
                <p class="text-xs text-on-surface-variant">Invoice ini berakhir pada {{ $payment->expired_at->translatedFormat('d M Y H:i') }}. Silakan buat pembayaran baru dari Dashboard jika masih ada tagihan.</p>
                @endif
            </div>
        </aside>
    </div>
</div>
@endsection
