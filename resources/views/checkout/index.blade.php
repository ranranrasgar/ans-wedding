@extends('layouts.main')

@section('content')
@php
    $input = 'bg-surface-white border border-border-subtle rounded px-md py-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary font-body-md text-body-md';
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $lineTotal = fn ($item) => $item['unit_price'] * ($item['per_pax'] ? $guests : 1);
    $grandTotal = $carts->sum(fn ($cart) => collect($cart['items'])->sum($lineTotal));
    $grandDp = $carts->sum(fn ($cart) => \App\Models\Booking::dpFor(collect($cart['items'])->sum($lineTotal)));
    $hasPax = $carts->contains(fn ($cart) => collect($cart['items'])->contains('per_pax', true));
@endphp
<div class="w-full max-w-container-max mx-auto px-margin-mobile md:px-gutter py-section-mobile md:py-section-desktop">
    <div class="mb-xl text-center md:text-left">
        <h1 class="font-headline-lg text-headline-lg text-primary mb-sm">Detail Pemesanan</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">Lengkapi informasi pernikahan Anda untuk membuat booking.</p>
    </div>

    @if($errors->any())
    <div class="mb-lg rounded-[12px] border border-error bg-error-container/30 px-md py-sm font-body-sm text-body-sm text-error">
        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
    @endif

    <form method="POST" action="{{ url('/checkout') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
        @csrf
        @if($packageSlug)<input type="hidden" name="package" value="{{ $packageSlug }}">@endif

        <!-- Form -->
        <div class="lg:col-span-8 space-y-xl">
            <section class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-lg">
                <h2 class="font-headline-md text-headline-md text-primary mb-lg border-b border-border-subtle pb-sm">Informasi Pasangan</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <div class="flex flex-col">
                        <label class="font-label-md text-label-md text-on-surface mb-xs" for="bride_name">Nama Pengantin Wanita</label>
                        <input class="{{ $input }}" id="bride_name" name="bride_name" value="{{ old('bride_name', $profile?->bride_name) }}" required placeholder="Contoh: Aulia" type="text"/>
                    </div>
                    <div class="flex flex-col">
                        <label class="font-label-md text-label-md text-on-surface mb-xs" for="groom_name">Nama Pengantin Pria</label>
                        <input class="{{ $input }}" id="groom_name" name="groom_name" value="{{ old('groom_name', $profile?->groom_name) }}" required placeholder="Contoh: Rizky" type="text"/>
                    </div>
                </div>
            </section>
            <section class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-lg">
                <h2 class="font-headline-md text-headline-md text-primary mb-lg border-b border-border-subtle pb-sm">Detail Acara</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <div class="flex flex-col">
                        <label class="font-label-md text-label-md text-on-surface mb-xs" for="wedding_date">Tanggal Pernikahan</label>
                        <input class="{{ $input }}" id="wedding_date" name="wedding_date" value="{{ old('wedding_date', $profile?->wedding_date?->toDateString()) }}" required min="{{ now()->addDay()->toDateString() }}" type="date"/>
                    </div>
                    <div class="flex flex-col">
                        <label class="font-label-md text-label-md text-on-surface mb-xs" for="guest_count">Jumlah Tamu</label>
                        <input class="{{ $input }}" id="guest_count" name="guest_count" value="{{ old('guest_count', $profile?->guest_count) }}" required min="1" max="10000" placeholder="Contoh: 300" type="number"/>
                    </div>
                    <div class="flex flex-col">
                        <label class="font-label-md text-label-md text-on-surface mb-xs" for="venue_name">Nama Venue (Opsional)</label>
                        <input class="{{ $input }}" id="venue_name" name="venue_name" value="{{ old('venue_name', $profile?->venue_name) }}" placeholder="Contoh: Gedung Serbaguna" type="text"/>
                    </div>
                    <div class="flex flex-col">
                        <label class="font-label-md text-label-md text-on-surface mb-xs" for="venue_address">Alamat / Kota Acara (Opsional)</label>
                        <input class="{{ $input }}" id="venue_address" name="venue_address" value="{{ old('venue_address', $profile?->wedding_location) }}" placeholder="Contoh: Jakarta Selatan" type="text"/>
                    </div>
                    <div class="flex flex-col md:col-span-2">
                        <label class="font-label-md text-label-md text-on-surface mb-xs" for="customer_notes">Catatan untuk Vendor (Opsional)</label>
                        <textarea class="{{ $input }}" id="customer_notes" name="customer_notes" rows="3">{{ old('customer_notes') }}</textarea>
                    </div>
                </div>
            </section>
            <section class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-lg">
                <h2 class="font-headline-md text-headline-md text-primary mb-lg border-b border-border-subtle pb-sm">Kontak Utama</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <div class="flex flex-col">
                        <label class="font-label-md text-label-md text-on-surface mb-xs">Email</label>
                        <input class="{{ $input }} bg-surface-container-low text-on-surface-variant" value="{{ auth()->user()->email }}" disabled type="email"/>
                    </div>
                    <div class="flex flex-col">
                        <label class="font-label-md text-label-md text-on-surface mb-xs" for="phone">Nomor Telepon / WhatsApp</label>
                        <input class="{{ $input }}" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required placeholder="0812 3456 7890" type="tel"/>
                    </div>
                </div>
            </section>
        </div>

        <!-- Ringkasan -->
        <aside class="lg:col-span-4">
            <div class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-lg sticky top-lg">
                <h3 class="font-headline-md text-headline-md text-primary mb-md">Ringkasan Pesanan</h3>

                @foreach($carts as $cart)
                <div class="mb-md pb-md border-b border-border-subtle">
                    <p class="font-label-md text-label-md text-on-surface mb-xs flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">storefront</span>{{ $cart['vendor']->name }}
                    </p>
                    <div class="space-y-1 font-body-sm text-body-sm">
                        @foreach($cart['items'] as $item)
                        <div class="flex justify-between gap-2 text-on-surface-variant">
                            <span>{{ $item['name'] }}@if($item['per_pax']) <span class="text-[11px]">({{ $rp($item['unit_price']) }}/pax × {{ $guests }})</span>@endif</span>
                            <span class="whitespace-nowrap text-on-surface">{{ $rp($lineTotal($item)) }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach

                <div class="mb-md" x-data="{ code: @js(old('promo_code', '')), promo: null, error: '', busy: false,
                        fmt(n) { return 'Rp ' + Number(n).toLocaleString('id-ID') },
                        async check() {
                            this.error = ''; this.promo = null; if (!this.code.trim() || this.busy) return; this.busy = true;
                            try {
                                const body = new FormData(); body.append('promo_code', this.code); body.append('package', @js($packageSlug ?? ''));
                                body.append('guest_count', document.getElementById('guest_count')?.value || {{ $guests }});
                                const r = await fetch(@js(route('checkout.promo')), { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }, body });
                                const d = await r.json();
                                if (r.ok) { this.promo = d } else { this.error = (d.errors && d.errors.promo_code && d.errors.promo_code[0]) || d.message || 'Kode promo tidak valid.' }
                            } catch (e) {
                                this.error = 'Gagal memeriksa kode promo. Silakan coba lagi.';
                            } finally {
                                this.busy = false;
                            }
                        } }">
                    <label for="promo_code" class="font-label-md text-label-md text-on-surface mb-xs block">Kode Promo</label>
                    <div class="flex gap-2">
                        <input id="promo_code" name="promo_code" x-model="code" @keydown.enter.prevent="check()" placeholder="Masukkan kode" autocomplete="off"
                               class="{{ $input }} flex-1 min-w-0 uppercase" style="letter-spacing:.06em">
                        <button type="button" @click="check()" :disabled="busy" class="px-4 rounded border border-primary text-primary font-label-md text-label-md hover:bg-primary hover:text-on-primary transition-colors">Pakai</button>
                    </div>
                    <p x-show="error" x-cloak x-text="error" class="mt-1 text-[12px] text-error"></p>
                    <div x-show="promo" x-cloak class="mt-2 rounded-[10px] px-3 py-2 text-[12px]" style="background:#DCFCE7;color:#14532D">
                        <p><strong x-text="promo && promo.code"></strong> · <span x-text="promo && promo.name"></span></p>
                        <p>Potongan <strong x-text="promo && fmt(promo.discount)"></strong> · Total jadi <strong x-text="promo && fmt(promo.total)"></strong> · DP <strong x-text="promo && fmt(promo.dp)"></strong></p>
                    </div>
                </div>

                <div class="space-y-sm mb-lg font-body-sm text-body-sm">
                    <div class="flex justify-between text-on-surface">
                        <span>Total</span>
                        <span class="font-label-md text-label-md">{{ $rp($grandTotal) }}</span>
                    </div>
                    <div class="flex justify-between text-primary">
                        <span>DP {{ \App\Models\Booking::DP_PERCENT }}% dibayar sekarang</span>
                        <span class="font-headline-md text-headline-md whitespace-nowrap">{{ $rp($grandDp) }}</span>
                    </div>
                    @if($hasPax)
                    <p class="text-[11px] text-on-surface-variant">*Layanan per pax dihitung ulang sesuai jumlah tamu yang Anda isi.</p>
                    @endif
                    @if($carts->count() > 1)
                    <p class="text-[11px] text-on-surface-variant">*Dibuat {{ $carts->count() }} booking terpisah, satu untuk setiap vendor. Anda dapat membayar kolektif (1 invoice platform) atau per vendor.</p>
                    @endif
                </div>

                <button type="submit" name="payment_mode" value="later" class="w-full bg-primary text-on-primary font-label-md text-label-md py-md rounded transition-opacity hover:opacity-90 flex items-center justify-center gap-sm">
                    Buat Booking
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
                @if($carts->count() > 1)
                <button type="submit" name="payment_mode" value="collective" class="mt-3 w-full border border-primary text-primary hover:bg-primary hover:text-on-primary font-label-md text-label-md py-md rounded transition-colors flex items-center justify-center gap-sm">
                    Buat Booking &amp; Bayar Kolektif (1 Invoice)
                    <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                </button>
                @endif
                <p class="text-center font-label-sm text-label-sm text-on-surface-variant mt-sm">Pilih "Buat Booking" jika ingin membayar per vendor terpisah nanti.</p>
            </div>
        </aside>
    </form>
</div>
@endsection
