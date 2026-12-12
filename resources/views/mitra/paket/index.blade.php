@extends('layouts.main')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.'); @endphp
<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop">
    @include('mitra._nav')

    <div class="flex flex-wrap justify-between items-center gap-4 mb-lg">
        <div>
            <h2 class="font-headline-lg text-headline-lg text-on-surface">Paket & Pricelist Vendor</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Kelola paket pernikahan beserta daftar harga layanan satuan yang dapat dipesan calon pengantin.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ url('/mitra/layanan/create') }}" class="border border-primary text-primary font-label-md text-label-md px-5 py-2.5 rounded-full hover:bg-primary hover:text-on-primary transition-colors">+ Tambah Layanan</a>
            <a href="{{ url('/mitra/paket/create') }}" class="bg-primary text-on-primary font-label-md text-label-md px-5 py-2.5 rounded-full hover:opacity-90">+ Tambah Paket</a>
        </div>
    </div>

    <!-- Daftar Paket -->
    <section class="mb-xl">
        <h3 class="font-headline-md text-headline-md text-primary mb-md">Daftar Paket ({{ $packages->count() }})</h3>

        @forelse($packages as $package)
        <div class="bg-surface-white border border-border-subtle rounded-[16px] p-lg mb-md flex flex-col md:flex-row justify-between gap-4">
            <div class="flex gap-4">
                @if($package->cover_url)
                <img src="{{ $package->cover_url }}" alt="{{ $package->name }}" class="w-24 h-24 rounded-lg object-cover border border-border-subtle shrink-0 hidden sm:block">
                @endif
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h4 class="font-headline-md text-headline-md text-on-surface">{{ $package->name }}</h4>
                        <span class="px-2.5 py-0.5 rounded-full font-label-sm text-label-sm {{ $package->status === 'active' ? 'bg-secondary-fixed/50 text-on-secondary-fixed' : 'bg-surface-variant text-on-surface-variant' }}">
                            {{ $package->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        @if($package->featured)
                        <span class="px-2.5 py-0.5 rounded-full bg-primary-fixed font-label-sm text-label-sm text-primary">Unggulan</span>
                        @endif
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        {{ $package->category?->name ?? 'Tanpa Kategori' }}
                        @if($package->wedding_style) · {{ $package->wedding_style }} @endif
                        @if($package->guest_capacity) · Maks. {{ $package->guest_capacity }} tamu @endif
                        @if($package->duration_days) · {{ $package->duration_days }} hari @endif
                    </p>
                    @if($package->short_description)
                    <p class="font-body-sm text-body-sm text-on-surface">{{ $package->short_description }}</p>
                    @endif
                    @if($package->items->isNotEmpty())
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Termasuk: {{ $package->items->map(fn ($it) => ($it->service?->name ?? 'Layanan') . ($it->quantity > 1 ? " ×{$it->quantity}" : ''))->implode(', ') }}
                    </p>
                    @endif
                </div>
            </div>

            <div class="flex md:flex-col justify-between md:items-end gap-3 shrink-0">
                <div class="md:text-right">
                    @if($package->original_price && $package->original_price > $package->base_price)
                    <p class="font-body-sm text-body-sm line-through text-on-surface-variant">{{ $rp($package->original_price) }}</p>
                    @endif
                    <p class="font-headline-md text-headline-md text-primary">{{ $rp($package->base_price) }}</p>
                </div>
                <div class="flex items-center gap-4">
                    @if($package->status === 'active')
                    <a href="{{ url('/paket/' . $package->slug) }}" target="_blank" class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary">Preview</a>
                    @endif
                    <a href="{{ url('/mitra/paket/' . $package->id . '/edit') }}" class="font-label-md text-label-md text-primary hover:underline">Edit</a>
                    <form method="POST" action="{{ url('/mitra/paket/' . $package->id) }}" onsubmit="return confirm('Hapus paket ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="font-label-md text-label-md text-error hover:underline">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-surface-white border border-border-subtle rounded-[16px] p-lg">
            <p class="font-body-md text-body-md text-on-surface-variant mb-3">Belum ada paket pernikahan. Buat paket bundel dari layanan Anda agar tampil di katalog paket.</p>
            <a href="{{ url('/mitra/paket/create') }}" class="inline-block bg-primary text-on-primary font-label-md text-label-md px-5 py-2.5 rounded-full">Buat Paket Pertama</a>
        </div>
        @endforelse
    </section>

    <!-- Pricelist Ringkas -->
    <section class="bg-surface-white border border-border-subtle rounded-[16px] p-lg overflow-x-auto">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-md">
            <div>
                <h3 class="font-headline-md text-headline-md text-primary">Tabel Pricelist Layanan Satuan</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Harga satuan yang digunakan pada fitur Susun Paket Custom dan referensi komponen paket.</p>
            </div>
            <a href="{{ url('/mitra/layanan') }}" class="font-label-md text-label-md text-primary hover:underline">Kelola Layanan Satuan &rarr;</a>
        </div>

        @if($services->isEmpty())
            <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada layanan satuan.</p>
        @else
            <table class="w-full text-left font-body-sm text-body-sm min-w-[600px]">
                <thead>
                    <tr class="border-b border-border-subtle text-on-surface-variant font-label-sm">
                        <th class="py-2.5 pr-4">Layanan</th>
                        <th class="py-2.5 pr-4">Kategori</th>
                        <th class="py-2.5 pr-4">Tipe Harga</th>
                        <th class="py-2.5 pr-4 text-right">Harga</th>
                        <th class="py-2.5 pr-4">Status</th>
                        <th class="py-2.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $service)
                    <tr class="border-b border-border-subtle last:border-0">
                        <td class="py-3 pr-4 font-semibold text-on-surface">{{ $service->name }}</td>
                        <td class="py-3 pr-4 text-on-surface-variant">{{ $service->category?->name ?? '—' }}</td>
                        <td class="py-3 pr-4 text-on-surface-variant">{{ $service->price_type }}{{ $service->unit ? ' / ' . $service->unit : '' }}</td>
                        <td class="py-3 pr-4 text-right font-semibold text-primary whitespace-nowrap">{{ $rp($service->price) }}</td>
                        <td class="py-3 pr-4">{{ $service->status === 'active' ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="py-3 text-right">
                            <a href="{{ url('/mitra/layanan/' . $service->id . '/edit') }}" class="font-label-md text-primary hover:underline">Ubah Harga</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>
</div>
@endsection
