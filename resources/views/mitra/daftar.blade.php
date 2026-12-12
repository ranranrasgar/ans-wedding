@extends('layouts.main')

@section('content')
@php $input = 'w-full bg-surface-white border border-border-subtle rounded px-md py-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary font-body-md text-body-md'; @endphp
<div class="w-full max-w-2xl mx-auto px-margin-mobile md:px-gutter py-section-mobile md:py-section-desktop">
    <div class="text-center mb-xl">
        <h1 class="font-headline-lg text-headline-lg text-primary mb-sm">Gabung Jadi Mitra Vendor</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">Tampilkan layanan Anda kepada calon pengantin dan terima booking langsung dari Ans Wedding.</p>
    </div>

    <form method="POST" action="{{ url('/mitra/daftar') }}" class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-lg space-y-md">
        @csrf
        <div>
            <label for="name" class="font-label-md text-label-md text-on-surface mb-xs block">Nama Usaha</label>
            <input id="name" name="name" value="{{ old('name') }}" required class="{{ $input }}" placeholder="Contoh: Bunga Indah Dekor"/>
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
            <div>
                <label for="city" class="font-label-md text-label-md text-on-surface mb-xs block">Kota</label>
                <input id="city" name="city" value="{{ old('city') }}" required class="{{ $input }}" placeholder="Contoh: Bandung"/>
                <x-input-error :messages="$errors->get('city')" class="mt-1" />
            </div>
            <div>
                <label for="province" class="font-label-md text-label-md text-on-surface mb-xs block">Provinsi (Opsional)</label>
                <input id="province" name="province" value="{{ old('province') }}" class="{{ $input }}" placeholder="Contoh: Jawa Barat"/>
            </div>
        </div>
        <div>
            <label for="phone" class="font-label-md text-label-md text-on-surface mb-xs block">Nomor Telepon / WhatsApp Usaha</label>
            <input id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required class="{{ $input }}" type="tel"/>
            <x-input-error :messages="$errors->get('phone')" class="mt-1" />
        </div>
        <div>
            <label for="description" class="font-label-md text-label-md text-on-surface mb-xs block">Deskripsi Usaha (Opsional)</label>
            <textarea id="description" name="description" rows="4" class="{{ $input }}">{{ old('description') }}</textarea>
        </div>
        <button type="submit" class="w-full bg-primary text-on-primary font-label-md text-label-md py-md rounded hover:opacity-90 transition-opacity">Daftar Sebagai Vendor</button>
        <p class="text-center text-[11px] text-on-surface-variant">Profil Anda langsung tampil di katalog. Lencana "Terverifikasi" diberikan setelah ditinjau admin.</p>
    </form>
</div>
@endsection
