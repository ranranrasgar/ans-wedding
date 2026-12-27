@extends('layouts.main')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $couple = $profile?->bride_name && $profile?->groom_name ? $profile->bride_name . ' & ' . $profile->groom_name : $user->full_name;
@endphp
<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop">

    <!-- Sambutan -->
    <div class="mb-xl border-b border-border-subtle pb-8">
        <h1 class="font-display-lg text-3xl sm:text-4xl md:text-display-lg text-primary mb-2 break-words">Selamat datang, {{ $couple }}</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant">
            {{ $bookings->isEmpty() ? 'Mari mulai merencanakan hari bahagia Anda.' : 'Perjalanan menuju hari bahagia Anda sedang berlangsung.' }}
        </p>
    </div>

    @if($needsOnboarding)
    <a href="{{ route('onboarding') }}" class="flex items-center gap-4 mb-8 p-5 rounded-[16px]" style="background:#470519;color:#fff">
        <span class="material-symbols-outlined" style="font-size:32px;font-variation-settings:'wght' 300">tune</span>
        <span class="flex-1">
            <span class="block font-label-md text-label-md">Personalisasi rencana pernikahan Anda</span>
            <span class="block text-[13px]" style="color:rgba(255,255,255,.75)">4 pertanyaan singkat (tanggal, anggaran, tamu, gaya) untuk rekomendasi paket yang pas.</span>
        </span>
        <span class="material-symbols-outlined">arrow_forward</span>
    </a>
    @endif

    <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 mb-section-desktop">

        <!-- Kolom Kiri -->
        <div class="w-full lg:w-2/3 flex flex-col gap-8">

            <!-- Hitung Mundur -->
            <div class="relative w-full h-[260px] md:h-[340px] rounded-[16px] overflow-hidden ambient-shadow">
                <img class="w-full h-full object-cover" alt="Hari bahagia" src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?ixlib=rb-4.0.3&auto=format&fit=crop&w=1280&q=80">
                <div class="absolute inset-0 bg-black/40"></div>
                <div class="absolute inset-0 p-6 md:p-8 flex flex-col justify-between text-on-primary">
                    <span class="inline-flex w-fit items-center gap-1 px-4 py-2 bg-surface-white/20 backdrop-blur-md border border-on-primary/20 rounded-full font-label-sm text-label-sm uppercase tracking-wider">
                        <span class="material-symbols-outlined text-[16px] icon-fill">favorite</span> Hari Bahagia Anda
                    </span>
                    @if($daysLeft !== null)
                    <div>
                        <h2 class="font-display-lg flex items-baseline gap-4 mb-2">
                            <span class="text-[72px] md:text-[96px] leading-none tracking-tighter">{{ $daysLeft }}</span>
                            <span class="font-headline-md text-headline-md font-normal">Hari Lagi</span>
                        </h2>
                        <p class="font-body-md text-body-md md:text-body-lg opacity-90">{{ $profile->wedding_date->translatedFormat('l, d F Y') }}@if($profile->venue_name) &bull; {{ $profile->venue_name }}@endif</p>
                    </div>
                    @else
                    <div>
                        <h2 class="font-headline-lg text-headline-lg mb-4">Tanggal pernikahan belum ditentukan</h2>
                        <a href="{{ url('/paket') }}" class="inline-block bg-primary text-on-primary px-6 py-3 rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors">Mulai Merencanakan</a>
                    </div>
                    @endif
                </div>
            </div>

            @if(($payableBookings ?? collect())->count() > 1)
            <!-- Bayar Kolektif Platform (1 Invoice) -->
            <div class="bg-surface-white border-2 border-primary/25 rounded-[16px] p-6 md:p-8 ambient-shadow mb-6">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <span class="px-3 py-0.5 rounded-full bg-primary/10 text-primary text-[11px] font-semibold">1 Invoice Platform</span>
                </div>
                <h3 class="font-headline-md text-headline-md text-primary mb-1">Bayar Kolektif Beberapa Vendor</h3>
                <p class="font-body-sm text-xs text-on-surface-variant mb-4">Centang booking yang ingin Anda gabungkan menjadi 1 pembayaran Midtrans ke platform Ans Wedding.</p>
                <form method="POST" action="{{ route('payments.collective.pay') }}" data-collective-form>
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                        @foreach($payableBookings as $pb)
                        @php $nextAmt = $pb->nextPaymentAmount(); @endphp
                        <label class="flex items-start gap-2.5 rounded-xl border border-border-subtle p-3 cursor-pointer hover:border-primary/40">
                            <input type="checkbox" name="booking_ids[]" value="{{ $pb->id }}" data-amount="{{ $nextAmt }}" checked class="mt-1 accent-[#6F1D33]">
                            <div class="min-w-0 flex-1 text-xs">
                                <p class="font-semibold text-on-surface truncate">{{ $pb->vendor?->name ?? 'Vendor' }}</p>
                                <p class="text-on-surface-variant">{{ $pb->booking_number }}</p>
                                <p class="font-semibold text-primary mt-0.5">{{ $rp($nextAmt) }}</p>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-border-subtle">
                        <p class="text-xs text-on-surface-variant">Estimasi 1 Invoice: <strong class="text-primary" data-collective-total>{{ $rp($payableBookings->sum->nextPaymentAmount()) }}</strong></p>
                        <button type="submit" class="bg-primary text-on-primary px-5 py-2.5 rounded-full font-label-md text-xs font-semibold hover:bg-primary-container transition-colors">
                            Bayar Kolektif (1 Invoice) &rarr;
                        </button>
                    </div>
                </form>
                <script>
                    (function () {
                        var form = document.querySelector('[data-collective-form]');
                        if (!form) return;
                        var totalEl = form.querySelector('[data-collective-total]');
                        var boxes = form.querySelectorAll('input[name="booking_ids[]"]');
                        var update = function () {
                            var sum = 0;
                            boxes.forEach(function (box) {
                                if (box.checked) sum += parseInt(box.getAttribute('data-amount') || '0', 10);
                            });
                            if (totalEl) totalEl.textContent = 'Rp ' + sum.toLocaleString('id-ID');
                        };
                        boxes.forEach(function (box) { box.addEventListener('change', update); });
                    })();
                </script>
            </div>
            @endif

            @if(($collectiveInvoices ?? collect())->isNotEmpty())
            <div class="bg-surface-white border border-border-subtle rounded-[16px] p-6 md:p-8 ambient-shadow mb-6">
                <h3 class="font-headline-md text-headline-md text-primary mb-4">Invoice Kolektif Platform</h3>
                <div class="space-y-3">
                    @foreach($collectiveInvoices as $inv)
                    <a href="{{ route('invoices.show', $inv->payment_number) }}" class="flex flex-wrap items-center justify-between gap-3 p-3 rounded-xl border border-border-subtle hover:border-secondary transition-colors">
                        <div>
                            <p class="font-label-sm text-xs text-primary font-semibold">{{ $inv->payment_number }}</p>
                            <p class="font-body-sm text-xs text-on-surface-variant">{{ $inv->allocations->count() }} vendor · {{ $inv->typeLabel() }} · {{ $inv->created_at->translatedFormat('d M Y H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-label-md text-sm text-on-surface">{{ $rp($inv->amount) }}</p>
                            <p class="text-[11px] text-on-surface-variant">{{ $inv->statusLabel() }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Pesanan Saya -->
            <div class="bg-surface-white border border-border-subtle rounded-[16px] p-6 md:p-8 ambient-shadow">
                <div class="flex items-center gap-2 mb-6 text-primary">
                    <span class="material-symbols-outlined icon-fill text-[24px]">receipt_long</span>
                    <h3 class="font-headline-md text-headline-md">Pesanan Saya</h3>
                </div>

                @forelse($bookings as $booking)
                <a href="{{ url('/booking/' . $booking->booking_number) }}" class="flex flex-col md:flex-row md:items-center justify-between gap-3 p-4 border border-border-subtle rounded-xl hover:border-secondary transition-colors mb-3 last:mb-0">
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant">{{ $booking->booking_number }} · {{ $booking->wedding_date->translatedFormat('d M Y') }}</p>
                        <p class="font-label-md text-label-md text-on-surface">{{ $booking->vendor?->name ?? 'Vendor tidak tersedia' }}</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Total {{ $rp($booking->total_amount) }} · Sisa {{ $rp($booking->remaining_amount) }}</p>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <span class="px-3 py-1 rounded-full bg-surface-variant font-label-sm text-label-sm text-on-surface">{{ $booking->statusLabel() }}</span>
                        <span class="px-3 py-1 rounded-full bg-secondary-fixed/40 font-label-sm text-label-sm text-on-surface">{{ $booking->paymentStatusLabel() }}</span>
                    </div>
                </a>
                @empty
                <div class="text-center py-8">
                    <p class="font-body-md text-body-md text-on-surface-variant mb-4">Belum ada booking.</p>
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="{{ url('/paket') }}" class="bg-primary text-on-primary px-6 py-3 rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors">Lihat Paket</a>
                        <a href="{{ url('/paket/custom') }}" class="border border-border-subtle px-6 py-3 rounded-lg font-label-md text-label-md hover:border-secondary transition-colors">Bangun Pernikahanmu</a>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Kolom Kanan: Ringkasan -->
        <div class="w-full lg:w-1/3 flex flex-col gap-8">
            <div class="bg-surface-white border border-border-subtle rounded-[16px] p-6 ambient-shadow">
                <h3 class="font-headline-md text-headline-md text-primary mb-6">Ringkasan</h3>
                <dl class="space-y-4">
                    <div class="flex justify-between items-baseline">
                        <dt class="font-body-sm text-body-sm text-on-surface-variant">Booking aktif</dt>
                        <dd class="font-headline-md text-headline-md text-on-surface">{{ $activeCount }}</dd>
                    </div>
                    <div class="flex justify-between items-baseline">
                        <dt class="font-body-sm text-body-sm text-on-surface-variant">Sudah dibayar</dt>
                        <dd class="font-label-md text-label-md text-on-surface">{{ $rp($paidTotal) }}</dd>
                    </div>
                    <div class="flex justify-between items-baseline border-t border-border-subtle pt-4">
                        <dt class="font-body-sm text-body-sm text-on-surface-variant">Sisa tagihan</dt>
                        <dd class="font-headline-md text-headline-md text-primary whitespace-nowrap">{{ $rp($remainingTotal) }}</dd>
                    </div>
                </dl>
            </div>

            <a href="{{ url('/checklist') }}" class="block bg-surface-white border border-border-subtle rounded-[16px] p-6 ambient-shadow hover:border-secondary transition-colors">
                <div class="flex justify-between items-baseline mb-3">
                    <h3 class="font-headline-md text-headline-md text-primary">Checklist</h3>
                    <span class="font-label-md text-label-md text-on-surface">{{ $checklist['total'] ? $checklist['percent'] . '%' : 'Mulai' }}</span>
                </div>
                <div class="w-full bg-surface-variant rounded-full h-2 mb-3"><div class="bg-primary h-2 rounded-full" style="width: {{ $checklist['percent'] }}%"></div></div>
                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $checklist['total'] ? $checklist['done'] . ' dari ' . $checklist['total'] . ' tugas selesai' : 'Susun daftar persiapan pernikahan Anda.' }}</p>
            </a>

            <a href="{{ route('invitation.edit') }}" class="block bg-surface-white border border-border-subtle rounded-[16px] p-6 ambient-shadow hover:border-primary transition-colors">
                <div class="flex justify-between items-start gap-3 mb-2">
                    <h3 class="font-headline-md text-headline-md text-primary">Undangan Digital &amp; Galeri</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ ($invitationStatus['unlocked'] ?? false) ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ ($invitationStatus['unlocked'] ?? false) ? 'Subdomain Aktif' : 'Draft' }}
                    </span>
                </div>
                @if($invitation ?? null)
                    <p class="font-mono text-xs text-primary mb-2">{{ $invitation->subdomain }}.{{ config('app.base_domain') }}</p>
                @endif
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Pilih template, custom layout, tambah soundtrack &amp; album foto dengan subdomain sendiri &rarr;
                </p>
            </a>

            <a href="{{ route('album.index') }}" class="block bg-surface-white border border-border-subtle rounded-[16px] p-6 ambient-shadow hover:border-primary transition-colors">
                <h3 class="font-headline-md text-headline-md text-primary mb-2">Album Pengantin</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Simpan foto per momen, atur privasi, dan bagikan ke keluarga lewat link khusus &rarr;</p>
            </a>

            @if($profile)
            <div class="bg-surface-white border border-border-subtle rounded-[16px] p-6 ambient-shadow">
                <h3 class="font-headline-md text-headline-md text-primary mb-4">Profil Pernikahan</h3>
                <dl class="space-y-2 font-body-sm text-body-sm">
                    <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">Tamu</dt><dd>{{ $profile->guest_count ?? '-' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">Venue</dt><dd class="text-right">{{ $profile->venue_name ?? '-' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-on-surface-variant">Lokasi</dt><dd class="text-right">{{ $profile->wedding_location ?? '-' }}</dd></div>
                </dl>
            </div>
            @endif
        </div>
    </div>

    <!-- Timeline Pernikahan -->
    @if($timeline->isNotEmpty())
    <div class="border-t border-border-subtle pt-xl mb-section-desktop">
        <div class="flex justify-between items-end mb-6">
            <h2 class="font-headline-lg text-headline-lg text-primary">Timeline Pernikahan</h2>
            <a href="{{ url('/checklist') }}" class="font-label-md text-label-md text-on-surface-variant hover:text-primary">Atur Checklist</a>
        </div>
        <ol style="position:relative;margin-left:8px;border-left:1px solid #E3D4D6">
            @foreach($timeline as $item)
            <li style="position:relative;padding:0 0 22px 26px">
                <span style="position:absolute;left:-13px;top:0;width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;
                    background:{{ $item['highlight'] ? '#470519' : ($item['done'] ? '#F3E9EA' : '#fff') }};border:1px solid {{ $item['highlight'] ? '#470519' : '#E3D4D6' }};
                    color:{{ $item['highlight'] ? '#fff' : '#470519' }}">
                    <span class="material-symbols-outlined" style="font-size:15px">{{ $item['done'] && ! $item['highlight'] ? 'check' : $item['icon'] }}</span>
                </span>
                <p style="font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:#8A6B3F;font-weight:600">{{ $item['date']->translatedFormat('d M Y') }}</p>
                <p style="font-weight:{{ $item['highlight'] ? '700' : '600' }};color:{{ $item['done'] && ! $item['highlight'] ? '#8a7a7d' : '#2a1c1f' }};{{ $item['highlight'] ? 'font-family:Playfair Display,serif;font-size:18px;color:#470519' : '' }}">{{ $item['title'] }}</p>
                @if($item['detail'])<p style="font-size:13px;color:#8a7a7d">{{ $item['detail'] }}</p>@endif
            </li>
            @endforeach
        </ol>
    </div>
    @endif

    <!-- Rekomendasi Vendor -->
    @if($recommendedVendors->isNotEmpty())
    <div class="border-t border-border-subtle pt-xl">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="font-headline-lg text-headline-lg text-primary mb-2">Rekomendasi Vendor</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">Vendor terverifikasi dengan rating terbaik yang belum Anda pesan.</p>
            </div>
            <a href="{{ url('/vendor') }}" class="hidden md:inline-block font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors">Lihat Semua Vendor</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($recommendedVendors as $vendor)
            <a href="{{ url('/vendor/' . $vendor->slug) }}" class="bg-surface-white border border-border-subtle rounded-[16px] overflow-hidden hover:shadow-[0_4px_20px_rgba(31,27,28,0.08)] transition-shadow duration-300">
                <div class="h-40 bg-surface-container-high flex items-center justify-center overflow-hidden">
                    @if($vendor->cover_url || $vendor->logo_url)
                    <img class="w-full h-full object-cover" src="{{ $vendor->cover_url ?? $vendor->logo_url }}" alt="{{ $vendor->name }}">
                    @else
                    <span class="font-display-lg text-display-lg text-primary">{{ mb_substr($vendor->name, 0, 1) }}</span>
                    @endif
                </div>
                <div class="p-5">
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-1 line-clamp-1">{{ $vendor->name }}</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">location_on</span> {{ $vendor->city }}
                        <span class="ml-auto flex items-center gap-1"><span class="material-symbols-outlined icon-fill text-secondary text-[14px]">star</span>{{ number_format($vendor->average_rating, 1) }}</span>
                    </p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
