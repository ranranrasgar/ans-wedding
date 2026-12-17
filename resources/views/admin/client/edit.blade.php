@extends('layouts.admin')

@section('content')
@php
    $input = 'w-full px-4 py-2.5 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-[#6F1D33] focus:ring-1 focus:ring-[#6F1D33] text-[13px]';
@endphp

<div class="mb-6 flex flex-wrap justify-between items-center gap-4">
    <div>
        <a href="{{ route('admin.clients.show', $client->id) }}" class="text-[13px] text-on-surface-variant hover:text-[#6F1D33]">&larr; Kembali ke Detail Client</a>
        <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519] mt-1">Edit Data Client</h2>
        <p class="text-[13px] text-on-surface-variant">Perbarui akun, status akses, serta data profil pernikahan {{ $client->full_name }}.</p>
    </div>
</div>

@include('admin._flash')

<form method="POST" action="{{ route('admin.clients.update', $client->id) }}" class="bg-surface-white border border-border-subtle rounded-2xl p-6 md:p-8 max-w-4xl space-y-6">
    @csrf
    @method('PUT')

    <div>
        <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-4">Informasi Akun</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="full_name" class="block text-[12px] font-semibold text-on-surface mb-1.5">Nama Lengkap *</label>
                <input id="full_name" name="full_name" value="{{ old('full_name', $client->full_name) }}" required class="{{ $input }}">
                @error('full_name')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="email" class="block text-[12px] font-semibold text-on-surface mb-1.5">Email *</label>
                <input id="email" type="email" name="email" value="{{ old('email', $client->email) }}" required class="{{ $input }}">
                @error('email')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="phone" class="block text-[12px] font-semibold text-on-surface mb-1.5">Nomor Telepon / WhatsApp</label>
                <input id="phone" name="phone" value="{{ old('phone', $client->phone) }}" placeholder="08..." class="{{ $input }}">
                @error('phone')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="gender" class="block text-[12px] font-semibold text-on-surface mb-1.5">Jenis Kelamin</label>
                <select id="gender" name="gender" class="{{ $input }}">
                    <option value="">Tidak ditentukan</option>
                    <option value="female" @selected(old('gender', $client->gender) === 'female')>Perempuan</option>
                    <option value="male" @selected(old('gender', $client->gender) === 'male')>Laki-laki</option>
                </select>
                @error('gender')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="status" class="block text-[12px] font-semibold text-on-surface mb-1.5">Status Akun *</label>
                <select id="status" name="status" class="{{ $input }}">
                    @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(old('status', $client->status) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="pt-4 border-t border-border-subtle">
        <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-1">Reset Password (Opsional)</h3>
        <p class="text-[12px] text-on-surface-variant mb-4">Kosongkan bila tidak ingin mengubah password client.</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="password" class="block text-[12px] font-semibold text-on-surface mb-1.5">Password Baru</label>
                <input id="password" type="password" name="password" autocomplete="new-password" class="{{ $input }}">
                @error('password')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-[12px] font-semibold text-on-surface mb-1.5">Konfirmasi Password Baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="{{ $input }}">
            </div>
        </div>
    </div>

    <div class="pt-4 border-t border-border-subtle">
        <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-4">Rencana Pernikahan</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="bride_name" class="block text-[12px] font-semibold text-on-surface mb-1.5">Nama Mempelai Wanita</label>
                <input id="bride_name" name="bride_name" value="{{ old('bride_name', $profile?->bride_name) }}" class="{{ $input }}">
                @error('bride_name')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="groom_name" class="block text-[12px] font-semibold text-on-surface mb-1.5">Nama Mempelai Pria</label>
                <input id="groom_name" name="groom_name" value="{{ old('groom_name', $profile?->groom_name) }}" class="{{ $input }}">
                @error('groom_name')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="wedding_date" class="block text-[12px] font-semibold text-on-surface mb-1.5">Tanggal Acara</label>
                <input id="wedding_date" type="date" name="wedding_date" value="{{ old('wedding_date', $profile?->wedding_date?->toDateString()) }}" class="{{ $input }}">
                @error('wedding_date')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="guest_count" class="block text-[12px] font-semibold text-on-surface mb-1.5">Perkiraan Jumlah Tamu</label>
                <input id="guest_count" type="number" min="1" max="10000" name="guest_count" value="{{ old('guest_count', $profile?->guest_count) }}" class="{{ $input }}">
                @error('guest_count')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="venue_name" class="block text-[12px] font-semibold text-on-surface mb-1.5">Nama Gedung / Venue</label>
                <input id="venue_name" name="venue_name" value="{{ old('venue_name', $profile?->venue_name) }}" class="{{ $input }}">
                @error('venue_name')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="wedding_location" class="block text-[12px] font-semibold text-on-surface mb-1.5">Lokasi / Alamat Acara</label>
                <input id="wedding_location" name="wedding_location" value="{{ old('wedding_location', $profile?->wedding_location) }}" class="{{ $input }}">
                @error('wedding_location')<p class="text-red-600 text-[12px] mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="pt-4 flex flex-wrap items-center gap-3">
        <button type="submit" class="px-6 py-2.5 rounded-full bg-[#6F1D33] text-white text-[13px] font-semibold hover:opacity-90 transition-opacity">
            Simpan Perubahan
        </button>
        <a href="{{ route('admin.clients.show', $client->id) }}" class="px-5 py-2.5 rounded-full border border-border-subtle text-[13px] font-semibold text-on-surface-variant hover:text-on-surface">
            Batal
        </a>
    </div>
</form>
@endsection
