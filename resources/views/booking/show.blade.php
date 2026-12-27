@extends('layouts.main')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp
<div class="w-full max-w-container-max mx-auto px-margin-mobile md:px-gutter py-section-mobile md:py-section-desktop">
    <div class="mb-xl flex flex-col md:flex-row md:items-end justify-between gap-md">
        <div>
            <p class="font-label-sm text-label-sm text-on-surface-variant">{{ $booking->booking_number }}</p>
            <h1 class="font-headline-lg text-headline-lg text-primary">{{ $booking->vendor?->name ?? 'Vendor tidak tersedia' }}</h1>
            <p class="font-body-md text-body-md text-on-surface-variant">
                {{ $booking->weddingProfile?->bride_name }} & {{ $booking->weddingProfile?->groom_name }} ·
                {{ $booking->wedding_date->translatedFormat('d F Y') }} · {{ $booking->guest_count }} tamu
            </p>
        </div>
        <div class="flex gap-2">
            <span class="px-3 py-1 rounded-full bg-surface-variant font-label-sm text-label-sm text-on-surface">{{ $booking->statusLabel() }}</span>
            <span class="px-3 py-1 rounded-full bg-secondary-fixed/40 font-label-sm text-label-sm text-on-surface">{{ $booking->paymentStatusLabel() }}</span>
        </div>
    </div>

    @if(session('error'))
    <div class="mb-lg rounded-[12px] border border-error bg-error-container/30 px-md py-sm font-body-sm text-body-sm text-error">{{ session('error') }}</div>
    @endif
    @if(session('status'))
    <div class="mb-lg rounded-[12px] bg-surface-container-low px-md py-sm font-body-sm text-body-sm text-on-surface">{{ session('status') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
        <div class="lg:col-span-8 space-y-xl">
            <!-- Item -->
            <section class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-lg">
                <h2 class="font-headline-md text-headline-md text-primary mb-md border-b border-border-subtle pb-sm">Rincian Layanan</h2>
                <div class="space-y-sm font-body-sm text-body-sm">
                    @foreach($booking->items as $item)
                    <div class="flex justify-between gap-4">
                        <span class="text-on-surface">{{ $item->service_name }} <span class="text-on-surface-variant">× {{ $item->quantity }}</span></span>
                        <span class="whitespace-nowrap">{{ $rp($item->total_price) }}</span>
                    </div>
                    @endforeach
                </div>
            </section>

            <!-- Riwayat Pembayaran -->
            <section class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-lg">
                <h2 class="font-headline-md text-headline-md text-primary mb-md border-b border-border-subtle pb-sm">Riwayat Pembayaran</h2>
                @forelse($booking->allPayments() as $payment)
                @php $allocatedAmount = $booking->allocationAmountFor($payment); @endphp
                <div class="flex flex-wrap justify-between gap-4 py-2 font-body-sm text-body-sm border-b border-border-subtle last:border-0">
                    <span>
                        <span class="text-on-surface font-medium">{{ $payment->typeLabel() }}</span>
                        @if($payment->isCollective())
                        <a href="{{ route('invoices.show', $payment->payment_number) }}" class="text-primary font-semibold hover:underline">· {{ $payment->payment_number }}</a>
                        <span class="ml-1 px-2 py-0.5 rounded-full bg-primary/10 text-primary text-[10px] font-semibold">Kolektif (1 Invoice)</span>
                        @else
                        <span class="text-on-surface-variant">· {{ $payment->payment_number }}</span>
                        @endif
                        <span class="text-on-surface-variant">· {{ $payment->created_at->translatedFormat('d M Y H:i') }}</span>
                    </span>
                    <span class="whitespace-nowrap text-right">
                        {{ $rp($allocatedAmount) }} · {{ $payment->statusLabel() }}
                        @if($payment->isCollective())
                        <span class="block text-[11px] text-on-surface-variant">Total invoice {{ $rp($payment->amount) }}</span>
                        @endif
                    </span>
                </div>
                @empty
                <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada pembayaran.</p>
                @endforelse
            </section>

            <!-- Riwayat Status -->
            <section class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-lg">
                <h2 class="font-headline-md text-headline-md text-primary mb-md border-b border-border-subtle pb-sm">Riwayat Status</h2>
                <ol class="space-y-2 font-body-sm text-body-sm">
                    @foreach($booking->histories as $history)
                    <li class="flex justify-between gap-4">
                        <span class="text-on-surface">{{ \App\Models\Booking::STATUS_LABELS[$history->to_status] ?? $history->to_status }}@if($history->note) <span class="text-on-surface-variant">— {{ $history->note }}</span>@endif</span>
                        <span class="text-on-surface-variant whitespace-nowrap">{{ $history->created_at->translatedFormat('d M Y H:i') }}</span>
                    </li>
                    @endforeach
                </ol>
            </section>

            @if($booking->review)
            <section class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-lg">
                <h2 class="font-headline-md text-headline-md text-primary mb-sm">Ulasan Anda</h2>
                <p class="text-secondary mb-1">{{ str_repeat('★', $booking->review->rating) }}{{ str_repeat('☆', 5 - $booking->review->rating) }}</p>
                <p class="font-body-sm text-body-sm text-on-surface">{{ $booking->review->comment }}</p>
            </section>
            @elseif($booking->status === 'completed')
            <section class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-lg">
                <h2 class="font-headline-md text-headline-md text-primary mb-sm">Beri Ulasan</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-md">Bagaimana pengalaman Anda dengan {{ $booking->vendor?->name ?? 'vendor ini' }}? Ulasan Anda tampil di halaman paket dan membantu pasangan lain.</p>
                <form method="POST" action="{{ url('/booking/' . $booking->booking_number . '/ulasan') }}" class="space-y-md" x-data="{ rating: {{ (int) old('rating', 5) }} }">
                    @csrf
                    <input type="hidden" name="rating" :value="rating">
                    <div class="flex gap-1 text-[28px]">
                        @for($i = 1; $i <= 5; $i++)
                        <button type="button" @click="rating = {{ $i }}" :class="rating >= {{ $i }} ? 'text-secondary' : 'text-outline-variant'" aria-label="{{ $i }} bintang">★</button>
                        @endfor
                    </div>
                    <x-input-error :messages="$errors->get('rating')" />
                    <textarea name="comment" rows="3" maxlength="2000" placeholder="Ceritakan pengalaman Anda (opsional)" class="w-full bg-surface-white border border-border-subtle rounded px-md py-sm font-body-sm text-body-sm focus:outline-none focus:border-secondary">{{ old('comment') }}</textarea>
                    <button type="submit" class="bg-primary text-on-primary font-label-md text-label-md px-lg py-sm rounded hover:opacity-90">Kirim Ulasan</button>
                </form>
            </section>
            @endif
        </div>

        <!-- Tagihan -->
        <aside class="lg:col-span-4">
            <div class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-lg sticky top-lg">
                <h3 class="font-headline-md text-headline-md text-primary mb-md">Tagihan</h3>
                <div class="space-y-sm mb-lg font-body-sm text-body-sm">
                    @if($booking->discount_amount > 0)
                    <div class="flex justify-between text-on-surface-variant"><span>Subtotal</span><span>{{ $rp($booking->subtotal) }}</span></div>
                    <div class="flex justify-between" style="color:#15803D"><span>Potongan promo</span><span>- {{ $rp($booking->discount_amount) }}</span></div>
                    @endif
                    <div class="flex justify-between"><span>Total</span><span>{{ $rp($booking->total_amount) }}</span></div>
                    <div class="flex justify-between"><span>Sudah dibayar</span><span>{{ $rp($booking->paid_amount) }}</span></div>
                    @if($booking->refunded_amount > 0)
                    <div class="flex justify-between" style="color:#B91C1C"><span>Dikembalikan ke customer</span><span>- {{ $rp($booking->refunded_amount) }}</span></div>
                    @endif
                    <div class="flex justify-between font-label-md text-label-md text-primary"><span>Sisa</span><span>{{ $rp($booking->remaining_amount) }}</span></div>
                </div>

                @if($booking->canBePaid())
                <form method="POST" action="{{ url('/booking/' . $booking->booking_number . '/bayar') }}">
                    @csrf
                    <button type="submit" class="w-full bg-primary text-on-primary font-label-md text-label-md py-md rounded hover:opacity-90 transition-opacity">
                        {{ $booking->paid_amount == 0 ? 'Bayar DP' : 'Bayar Pelunasan' }} {{ $rp($booking->nextPaymentAmount()) }}
                    </button>
                </form>
                <p class="text-center text-[11px] text-on-surface-variant mt-sm">Pembayaran diproses aman oleh Midtrans (VA, QRIS, e-wallet, kartu).</p>
                @if($booking->status === 'pending_payment' && (int) $booking->paid_amount === 0)
                <p class="text-center text-[11px] text-error mt-xs">Bayar DP sebelum {{ $booking->created_at->addHours((int) config('booking.unpaid_expiry_hours'))->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB agar booking tidak dibatalkan otomatis.</p>
                @endif
                @elseif($booking->status === 'cancelled')
                <p class="text-center font-label-md text-label-md text-error">Booking dibatalkan.</p>
                @if($booking->cancellation_reason)
                <p class="text-center text-[11px] text-on-surface-variant mt-xs">{{ $booking->cancellation_reason }}</p>
                @endif
                @elseif($booking->payment_status === 'paid')
                <p class="text-center font-label-md text-label-md text-primary">Lunas. Terima kasih!</p>
                @endif
            </div>
            <div class="mt-md flex flex-wrap gap-2 justify-center">
                @if($booking->vendor)@include('partials.chat-button', ['type' => 'vendor', 'vendorId' => $booking->vendor_id, 'bookingId' => $booking->id, 'label' => 'Chat Vendor'])@endif
                @include('partials.chat-button', ['type' => 'support', 'bookingId' => $booking->id, 'label' => 'Bantuan / Komplain'])
            </div>
        </aside>
    </div>
</div>
@endsection
