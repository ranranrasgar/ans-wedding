@extends('admin.settings.layout')

@section('settings_title', 'Profil Aplikasi')
@section('settings_subtitle', 'Nama, tagline, dan kontak yang tampil di judul halaman dan footer situs.')

@section('settings_content')
@php $input = 'w-full px-4 py-2.5 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-[13px]'; @endphp
@include('admin._flash')
<form method="POST" action="{{ route('admin.settings.general.update') }}" class="bg-surface-white border border-border-subtle rounded-[16px] shadow-sm p-6 md:p-8 space-y-6">
    @csrf @method('PUT')
    @foreach([
        ['site_name', 'Nama Aplikasi', 'text', true],
        ['site_tagline', 'Tagline', 'text', false],
        ['contact_email', 'Email Kontak', 'email', false],
        ['contact_phone', 'Nomor Telepon', 'text', false],
        ['instagram_url', 'Instagram URL', 'url', false],
    ] as [$key, $label, $type, $required])
    <div>
        <label for="{{ $key }}" class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">{{ $label }}</label>
        <input id="{{ $key }}" type="{{ $type }}" name="{{ $key }}" value="{{ old($key, $settings[$key]) }}" @required($required) class="{{ $input }}">
        @error($key)<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
    </div>
    @endforeach
    <div>
        <label for="platform_commission_percent" class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">Komisi Platform atas Pembayaran Vendor (%)</label>
        <input id="platform_commission_percent" type="number" step="0.5" min="0" max="50" name="platform_commission_percent" value="{{ old('platform_commission_percent', $settings['platform_commission_percent'] ?? '10') }}" class="{{ $input }}">
        <p class="text-[12px] text-on-surface-variant mt-1">Persentase komisi platform saat menghitung saldo bersih siap dicairkan vendor.</p>
        @error('platform_commission_percent')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="flex justify-end">
        <button class="px-5 py-2.5 bg-[#470519] text-white rounded-md font-label-md text-[13px] font-semibold hover:bg-[#6F1D33] transition-colors shadow-sm">Simpan Perubahan</button>
    </div>
</form>
@endsection
