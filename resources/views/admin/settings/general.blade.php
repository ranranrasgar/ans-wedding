@extends('admin.settings.layout')

@section('settings_title', 'Profil Aplikasi')
@section('settings_subtitle', 'Nama, tagline, dan kontak yang tampil di judul halaman dan footer situs.')

@section('settings_actions')
    <a href="{{ route('admin.settings.content') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border-subtle bg-surface-white text-[12px] font-semibold text-[#6F1D33] hover:bg-surface-variant transition-colors">
        <span class="material-symbols-outlined text-[16px]">edit_document</span>
        Edit Gambar Hero &amp; Teks Halaman Statis &rarr;
    </a>
@endsection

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

    <div class="pt-4 border-t border-border-subtle space-y-4">
        <div>
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519]">Layanan Undangan Digital, Galeri &amp; Subdomain Custom</h3>
            <p class="text-[12px] text-on-surface-variant">Tentukan apakah fitur publikasi undangan digital &amp; subdomain klien gratis, khusus klien yang sudah bayar booking, atau berbayar via Midtrans.</p>
        </div>
        <div>
            <label for="invitation_billing_mode" class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">Mode Layanan Undangan Digital &amp; Subdomain</label>
            <select id="invitation_billing_mode" name="invitation_billing_mode" class="{{ $input }}">
                @foreach(($billingModes ?? \App\Services\InvitationAccess::BILLING_MODES) as $modeKey => $modeLabel)
                <option value="{{ $modeKey }}" @selected(old('invitation_billing_mode', $settings['invitation_billing_mode'] ?? 'client_only') === $modeKey)>{{ $modeLabel }}</option>
                @endforeach
            </select>
            @error('invitation_billing_mode')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="invitation_price" class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">Harga Aktivasi Add-on Undangan &amp; Subdomain (Rp)</label>
            <input id="invitation_price" type="number" min="0" step="1000" name="invitation_price" value="{{ old('invitation_price', $settings['invitation_price'] ?? '149000') }}" class="{{ $input }}">
            <p class="text-[12px] text-on-surface-variant mt-1">Berlaku saat member ingin mengaktifkan subdomain secara langsung (mode Berbayar / atau opsi add-on).</p>
            @error('invitation_price')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
        </div>
        <label class="flex items-start gap-2.5 text-[13px] text-on-surface cursor-pointer">
            <input type="checkbox" name="invitation_free_for_booking_client" value="1" @checked(old('invitation_free_for_booking_client', $settings['invitation_free_for_booking_client'] ?? '1') === '1') class="mt-0.5 rounded border-border-subtle text-primary">
            <span><strong>Gratis otomatis untuk Klien Booking:</strong> Klien yang sudah membayar DP/lunas pesanan vendor otomatis berhak mengaktifkan subdomain tanpa membayar biaya add-on lagi.</span>
        </label>
    </div>
    <div class="flex justify-end">
        <button class="px-5 py-2.5 bg-[#470519] text-white rounded-md font-label-md text-[13px] font-semibold hover:bg-[#6F1D33] transition-colors shadow-sm">Simpan Perubahan</button>
    </div>
</form>
@endsection
