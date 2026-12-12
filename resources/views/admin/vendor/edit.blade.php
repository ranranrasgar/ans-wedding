@extends('layouts.admin')

@section('content')
@php
    $input = 'w-full px-4 py-2.5 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-[#6F1D33] focus:ring-1 focus:ring-[#6F1D33] text-[13px]';
@endphp

<div class="mb-6 flex flex-wrap justify-between items-center gap-4">
    <div>
        <a href="{{ route('admin.vendors.show', $vendor->id) }}" class="text-[13px] text-on-surface-variant hover:text-[#6F1D33]">&larr; Kembali ke Detail Vendor</a>
        <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519] mt-1">Edit Data Vendor</h2>
        <p class="text-[13px] text-on-surface-variant">Perbarui profil, kontak, lokasi, logo, serta status vendor {{ $vendor->name }}.</p>
    </div>
    <a href="{{ route('admin.vendors.pdf', $vendor->id) }}" target="_blank" class="px-4 py-2 rounded-full border border-[#6F1D33] text-[#6F1D33] text-[13px] font-semibold hover:bg-[#6F1D33] hover:text-white transition-colors">
        Cetak PDF Client
    </a>
</div>

@include('admin._flash')

<form method="POST" action="{{ route('admin.vendors.update', $vendor->id) }}" enctype="multipart/form-data" class="bg-surface-white border border-border-subtle rounded-2xl p-6 md:p-8 max-w-4xl space-y-6">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label for="name" class="block text-[12px] font-semibold text-on-surface mb-1.5">Nama Vendor / Brand *</label>
            <input id="name" name="name" value="{{ old('name', $vendor->name) }}" required class="{{ $input }}">
            @error('name')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="email" class="block text-[12px] font-semibold text-on-surface mb-1.5">Email Vendor</label>
            <input id="email" type="email" name="email" value="{{ old('email', $vendor->email) }}" class="{{ $input }}">
            @error('email')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label for="phone" class="block text-[12px] font-semibold text-on-surface mb-1.5">Nomor Telepon / WhatsApp</label>
            <input id="phone" name="phone" value="{{ old('phone', $vendor->phone) }}" class="{{ $input }}">
            @error('phone')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="website_url" class="block text-[12px] font-semibold text-on-surface mb-1.5">Website / Media Sosial</label>
            <input id="website_url" type="url" name="website_url" value="{{ old('website_url', $vendor->website_url) }}" placeholder="https://..." class="{{ $input }}">
            @error('website_url')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label for="city" class="block text-[12px] font-semibold text-on-surface mb-1.5">Kota Utama *</label>
            <input id="city" name="city" value="{{ old('city', $vendor->city) }}" required class="{{ $input }}">
            @error('city')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="province" class="block text-[12px] font-semibold text-on-surface mb-1.5">Provinsi</label>
            <input id="province" name="province" value="{{ old('province', $vendor->province) }}" class="{{ $input }}">
            @error('province')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="address" class="block text-[12px] font-semibold text-on-surface mb-1.5">Alamat Lengkap</label>
        <input id="address" name="address" value="{{ old('address', $vendor->address) }}" class="{{ $input }}">
        @error('address')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="description" class="block text-[12px] font-semibold text-on-surface mb-1.5">Deskripsi Usaha</label>
        <textarea id="description" name="description" rows="4" class="{{ $input }}">{{ old('description', $vendor->description) }}</textarea>
        @error('description')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label for="verification_status" class="block text-[12px] font-semibold text-on-surface mb-1.5">Status Verifikasi</label>
            <select id="verification_status" name="verification_status" class="{{ $input }}">
                @foreach($verification as $key => $label)
                <option value="{{ $key }}" @selected(old('verification_status', $vendor->verification_status) === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status" class="block text-[12px] font-semibold text-on-surface mb-1.5">Status Akun</label>
            <select id="status" name="status" class="{{ $input }}">
                @foreach($statuses as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $vendor->status) === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-4 border-t border-border-subtle">
        <div>
            <label for="logo" class="block text-[12px] font-semibold text-on-surface mb-1.5">Logo Vendor (Maks 2MB)</label>
            @if($vendor->logo_url)
                <img src="{{ $vendor->logo_url }}" alt="Logo" class="h-14 w-14 rounded-lg object-cover border border-border-subtle mb-2">
                <label class="inline-flex items-center gap-2 text-[11px] text-rose-700 mb-2 cursor-pointer">
                    <input type="checkbox" name="remove_logo" value="1" class="rounded border-border-subtle text-rose-600">
                    <span>Hapus logo saat ini</span>
                </label>
            @endif
            <input id="logo" type="file" name="logo" accept="image/*" class="text-[13px] w-full">
            <p class="text-[11px] text-on-surface-variant mt-1">Otomatis di-resize hingga 800px agar tetap tajam &amp; simpan cepat.</p>
        </div>
        <div>
            <label for="cover" class="block text-[12px] font-semibold text-on-surface mb-1.5">Foto Sampul (Maks 3MB)</label>
            @if($vendor->cover_url)
                <img src="{{ $vendor->cover_url }}" alt="Cover" class="h-14 w-28 rounded-lg object-cover border border-border-subtle mb-2">
                <label class="inline-flex items-center gap-2 text-[11px] text-rose-700 mb-2 cursor-pointer">
                    <input type="checkbox" name="remove_cover" value="1" class="rounded border-border-subtle text-rose-600">
                    <span>Hapus foto sampul saat ini</span>
                </label>
            @endif
            <input id="cover" type="file" name="cover" accept="image/*" class="text-[13px] w-full">
            <p class="text-[11px] text-on-surface-variant mt-1">Otomatis di-resize hingga 1600px agar tetap tajam &amp; simpan cepat.</p>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
        <a href="{{ route('admin.vendors.show', $vendor->id) }}" class="text-[13px] text-on-surface-variant hover:text-[#6F1D33]">Batal</a>
        <button type="submit" class="px-6 py-2.5 rounded-full bg-[#6F1D33] text-white text-[13px] font-semibold hover:bg-[#470519] transition-colors">
            Simpan Perubahan Vendor
        </button>
    </div>
</form>
@endsection
