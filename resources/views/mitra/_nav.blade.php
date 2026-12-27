{{-- Header + navigasi portal vendor. Param: $vendor --}}
@php
    $tabs = [
        '/mitra' => 'Ringkasan',
        '/mitra/layanan' => 'Layanan',
        '/mitra/paket' => 'Paket & Pricelist',
        '/mitra/pesan' => 'Pesan',
        '/mitra/transaksi' => 'Transaksi',
        '/mitra/pencairan' => 'Pencairan',
        '/mitra/ketersediaan' => 'Ketersediaan',
        '/mitra/profil' => 'Profil & Akun',
    ];
@endphp
<div class="mb-xl border-b border-border-subtle">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-2 mb-md">
        <div>
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Portal Vendor</p>
            <h1 class="font-headline-lg text-headline-lg text-primary flex items-center gap-2">
                {{ $vendor->name }}
                @if($vendor->verification_status === 'verified')
                <span class="material-symbols-outlined text-secondary icon-fill" title="Terverifikasi">verified</span>
                @endif
            </h1>
        </div>
        <a href="{{ url('/vendor/' . $vendor->slug) }}" class="font-label-md text-label-md text-primary hover:underline">Lihat profil publik &rarr;</a>
    </div>
    @if($vendor->verification_status !== 'verified')
    <p class="mb-md rounded-[12px] bg-secondary-fixed/30 px-md py-sm font-body-sm text-body-sm text-on-surface">
        Akun Anda sedang menunggu verifikasi admin. Layanan sudah tampil di katalog, namun tanpa lencana "Terverifikasi".
    </p>
    @endif
    <nav x-data x-init="$el.querySelector('[aria-current]')?.scrollIntoView({ inline: 'center', block: 'nearest' })" class="flex gap-x-6 overflow-x-auto whitespace-nowrap -mx-margin-mobile px-margin-mobile md:mx-0 md:px-0 [scrollbar-width:none]">
        @foreach($tabs as $path => $label)
        @php $active = $path === '/mitra' ? request()->is('mitra') || request()->is('mitra/booking/*') : request()->is(ltrim($path, '/') . '*'); @endphp
        <a href="{{ url($path) }}" @if($active) aria-current="page" @endif class="shrink-0 pb-3 font-label-md text-label-md border-b-2 {{ $active ? 'border-primary text-primary' : 'border-transparent text-on-surface-variant hover:text-primary' }}">{{ $label }}</a>
        @endforeach
    </nav>
</div>

@if(session('status'))
<div class="mb-lg rounded-[12px] bg-surface-container-low px-md py-sm font-body-sm text-body-sm text-on-surface">{{ session('status') }}</div>
@endif
@if(session('error'))
<div class="mb-lg rounded-[12px] border border-error bg-error-container/30 px-md py-sm font-body-sm text-body-sm text-error">{{ session('error') }}</div>
@endif
