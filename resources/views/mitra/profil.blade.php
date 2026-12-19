@extends('layouts.main')

@section('content')
@php
    $input = 'bg-surface-white border border-border-subtle rounded px-md py-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary font-body-md text-body-md w-full';
    $verifyLabels = ['verified' => 'Terverifikasi', 'pending' => 'Menunggu Verifikasi Admin', 'rejected' => 'Perlu Perbaikan', 'unverified' => 'Belum Diajukan'];
@endphp
<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop">
    @include('mitra._nav')

    <div class="mb-lg flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="font-headline-lg text-headline-lg text-on-surface">Profil Usaha & Akun Pengelola</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Perbarui informasi vendor yang tampil di katalog publik serta detail login PIC Anda.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1 rounded-full bg-surface-variant font-label-sm text-label-sm">
                Status: {{ $verifyLabels[$vendor->verification_status] ?? $vendor->verification_status }}
            </span>
            <a href="{{ url('/vendor/' . $vendor->slug) }}" target="_blank" class="font-label-md text-label-md text-primary hover:underline">Lihat Halaman Publik &rarr;</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
        <!-- Profil Bisnis Vendor -->
        @php
            $vendorOld = fn (string $k, mixed $fallback = null) => old('_profile_form') === 'vendor' ? old($k, $fallback) : $fallback;
            $accountOld = fn (string $k, mixed $fallback = null) => old('_profile_form') === 'account' ? old($k, $fallback) : $fallback;
        @endphp
        <form method="POST" action="{{ route('mitra.profile.vendor') }}" enctype="multipart/form-data" class="lg:col-span-7 bg-surface-white border border-border-subtle rounded-[16px] p-lg space-y-md">
            @csrf
            @method('PUT')
            <input type="hidden" name="_profile_form" value="vendor"/>
            <h3 class="font-headline-md text-headline-md text-primary">Profil Bisnis Vendor</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                <div>
                    <label for="name" class="font-label-md text-label-md mb-xs block">Nama Vendor / Brand *</label>
                    <input id="name" name="name" value="{{ $vendorOld('name', $vendor->name) }}" required class="{{ $input }}"/>
                    <x-input-error :messages="$errors->vendorProfile->get('name')" class="mt-1" />
                </div>
                <div>
                    <label for="vendor_email" class="font-label-md text-label-md mb-xs block">Email Bisnis</label>
                    <input id="vendor_email" type="email" name="email" value="{{ $vendorOld('email', $vendor->email) }}" class="{{ $input }}"/>
                    <x-input-error :messages="$errors->vendorProfile->get('email')" class="mt-1" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                <div>
                    <label for="vendor_phone" class="font-label-md text-label-md mb-xs block">Telepon / WhatsApp Bisnis</label>
                    <input id="vendor_phone" name="phone" value="{{ $vendorOld('phone', $vendor->phone) }}" class="{{ $input }}"/>
                    <x-input-error :messages="$errors->vendorProfile->get('phone')" class="mt-1" />
                </div>
                <div>
                    <label for="website_url" class="font-label-md text-label-md mb-xs block">Website / Media Sosial</label>
                    <input id="website_url" type="url" name="website_url" value="{{ $vendorOld('website_url', $vendor->website_url) }}" placeholder="https://..." class="{{ $input }}"/>
                    <x-input-error :messages="$errors->vendorProfile->get('website_url')" class="mt-1" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                <div>
                    <label for="city" class="font-label-md text-label-md mb-xs block">Kota *</label>
                    <input id="city" name="city" value="{{ $vendorOld('city', $vendor->city) }}" required class="{{ $input }}"/>
                    <x-input-error :messages="$errors->vendorProfile->get('city')" class="mt-1" />
                </div>
                <div>
                    <label for="province" class="font-label-md text-label-md mb-xs block">Provinsi</label>
                    <input id="province" name="province" value="{{ $vendorOld('province', $vendor->province) }}" class="{{ $input }}"/>
                    <x-input-error :messages="$errors->vendorProfile->get('province')" class="mt-1" />
                </div>
            </div>

            <div>
                <label for="address" class="font-label-md text-label-md mb-xs block">Alamat Lengkap Studio / Kantor</label>
                <input id="address" name="address" value="{{ $vendorOld('address', $vendor->address) }}" class="{{ $input }}"/>
                <x-input-error :messages="$errors->vendorProfile->get('address')" class="mt-1" />
            </div>

            <div>
                <label for="daily_booking_capacity" class="font-label-md text-label-md mb-xs block">Kuota Acara per Hari</label>
                <input id="daily_booking_capacity" type="number" min="1" max="50" name="daily_booking_capacity" value="{{ $vendorOld('daily_booking_capacity', $vendor->daily_booking_capacity ?? 1) }}" class="{{ $input }}"/>
                <p class="text-[11px] text-on-surface-variant mt-1">Berapa pernikahan yang bisa Anda layani di tanggal yang sama. Setelah kuota terisi booking yang sudah DP, tanggal itu otomatis tertutup untuk customer lain.</p>
                <x-input-error :messages="$errors->vendorProfile->get('daily_booking_capacity')" class="mt-1" />
            </div>

            <div>
                <label for="description" class="font-label-md text-label-md mb-xs block">Deskripsi & Keunggulan Vendor</label>
                <textarea id="description" name="description" rows="4" class="{{ $input }}">{{ $vendorOld('description', $vendor->description) }}</textarea>
                <x-input-error :messages="$errors->vendorProfile->get('description')" class="mt-1" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-md pt-2 border-t border-border-subtle">
                <div>
                    <label for="logo" class="font-label-md text-label-md mb-xs block">Logo Vendor (Maks. 2MB)</label>
                    @if($vendor->logo_url)
                        <img src="{{ $vendor->logo_url }}" alt="Logo {{ $vendor->name }}" class="h-14 w-14 rounded-lg object-cover border border-border-subtle mb-2">
                        <label class="inline-flex items-center gap-2 text-xs text-rose-700 mb-2 cursor-pointer">
                            <input type="checkbox" name="remove_logo" value="1" class="rounded border-border-subtle text-rose-600">
                            <span>Hapus logo saat ini</span>
                        </label>
                    @endif
                    <input id="logo" type="file" name="logo" accept="image/*" class="text-sm w-full"/>
                    <x-input-error :messages="$errors->vendorProfile->get('logo')" class="mt-1" />
                </div>
                <div>
                    <label for="cover" class="font-label-md text-label-md mb-xs block">Foto Sampul Profil (Maks. 3MB)</label>
                    @if($vendor->cover_url)
                        <img src="{{ $vendor->cover_url }}" alt="Cover {{ $vendor->name }}" class="h-14 w-28 rounded-lg object-cover border border-border-subtle mb-2">
                        <label class="inline-flex items-center gap-2 text-xs text-rose-700 mb-2 cursor-pointer">
                            <input type="checkbox" name="remove_cover" value="1" class="rounded border-border-subtle text-rose-600">
                            <span>Hapus foto sampul saat ini</span>
                        </label>
                    @endif
                    <input id="cover" type="file" name="cover" accept="image/*" class="text-sm w-full"/>
                    <x-input-error :messages="$errors->vendorProfile->get('cover')" class="mt-1" />
                </div>
            </div>

            <button type="submit" class="bg-primary text-on-primary font-label-md text-label-md px-6 py-3 rounded-full hover:opacity-90">
                Simpan Profil Vendor
            </button>
        </form>

        <!-- Akun User Pengelola & Password -->
        <div class="lg:col-span-5 space-y-gutter">
            <form method="POST" action="{{ route('mitra.profile.account') }}" class="bg-surface-white border border-border-subtle rounded-[16px] p-lg space-y-md">
                @csrf
                @method('PUT')
                <input type="hidden" name="_profile_form" value="account"/>
                <h3 class="font-headline-md text-headline-md text-primary">Akun Pengelola (PIC)</h3>

                <div>
                    <label for="full_name" class="font-label-md text-label-md mb-xs block">Nama Lengkap *</label>
                    <input id="full_name" name="full_name" value="{{ $accountOld('full_name', $user->full_name) }}" required class="{{ $input }}"/>
                    <x-input-error :messages="$errors->accountProfile->get('full_name')" class="mt-1" />
                </div>
                <div>
                    <label for="account_email" class="font-label-md text-label-md mb-xs block">Email Login *</label>
                    <input id="account_email" type="email" name="email" value="{{ $accountOld('email', $user->email) }}" required class="{{ $input }}"/>
                    <x-input-error :messages="$errors->accountProfile->get('email')" class="mt-1" />
                </div>
                <div>
                    <label for="account_phone" class="font-label-md text-label-md mb-xs block">WhatsApp PIC</label>
                    <input id="account_phone" name="phone" value="{{ $accountOld('phone', $user->phone) }}" class="{{ $input }}"/>
                    <x-input-error :messages="$errors->accountProfile->get('phone')" class="mt-1" />
                </div>

                <button type="submit" class="w-full bg-secondary text-on-secondary font-label-md text-label-md py-3 rounded-full hover:opacity-90">
                    Perbarui Akun Pengelola
                </button>
            </form>

            <form method="POST" action="{{ route('mitra.profile.password') }}" class="bg-surface-white border border-border-subtle rounded-[16px] p-lg space-y-md">
                @csrf
                @method('PUT')
                <h3 class="font-headline-md text-headline-md text-primary">Ubah Kata Sandi</h3>

                <div>
                    <label for="current_password" class="font-label-md text-label-md mb-xs block">Kata Sandi Saat Ini *</label>
                    <input id="current_password" type="password" name="current_password" required class="{{ $input }}"/>
                    <x-input-error :messages="$errors->get('current_password')" class="mt-1" />
                </div>
                <div>
                    <label for="password" class="font-label-md text-label-md mb-xs block">Kata Sandi Baru *</label>
                    <input id="password" type="password" name="password" required class="{{ $input }}"/>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>
                <div>
                    <label for="password_confirmation" class="font-label-md text-label-md mb-xs block">Konfirmasi Kata Sandi Baru *</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="{{ $input }}"/>
                </div>

                <button type="submit" class="w-full border border-primary text-primary font-label-md text-label-md py-3 rounded-full hover:bg-primary hover:text-on-primary transition-colors">
                    Simpan Kata Sandi Baru
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
