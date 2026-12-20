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

    <div class="pt-4 border-t border-border-subtle space-y-4">
        <input type="hidden" name="google_settings_present" value="1">
        <div>
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519]">Login &amp; Daftar lewat Google (Gmail)</h3>
            <p class="text-[12px] text-on-surface-variant mt-0.5">
                Buat kredensial <strong>OAuth 2.0 Client ID (Web application)</strong> di Google Cloud Console lalu masukkan Redirect URI:
                <code class="px-1.5 py-0.5 rounded bg-surface border border-border-subtle text-[11px] font-mono select-all">{{ $googleCallbackUrl ?? route('auth.google.callback') }}</code>
            </p>
        </div>

        <label class="flex items-center gap-2.5 text-[13px] text-on-surface cursor-pointer">
            <input type="checkbox" name="google_login_enabled" value="1" @checked(old('google_login_enabled', $settings['google_login_enabled'] ?? '1') === '1') class="rounded border-border-subtle text-primary">
            <span>Aktifkan tombol Login &amp; Daftar dengan akun Google (Gmail)</span>
        </label>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="google_client_id" class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">Google Client ID</label>
                <input id="google_client_id" type="text" name="google_client_id" value="{{ old('google_client_id', $settings['google_client_id'] ?? '') }}" placeholder="1234567890-xxxx.apps.googleusercontent.com" class="{{ $input }}">
                @error('google_client_id')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="google_client_secret" class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">Google Client Secret</label>
                <input id="google_client_secret" type="password" name="google_client_secret" value="" autocomplete="new-password"
                       placeholder="{{ ($hasGoogleSecret ?? false) ? 'Tersimpan terenkripsi (kosongkan bila tidak diganti)' : 'GOCSPX-...' }}"
                       class="{{ $input }}">
                @error('google_client_secret')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
                @if($hasGoogleSecret ?? false)
                    <label class="inline-flex items-center gap-2 text-[12px] text-rose-700 mt-1.5 cursor-pointer">
                        <input type="checkbox" name="clear_google_secret" value="1" class="rounded border-border-subtle text-rose-600">
                        <span>Hapus Google Client Secret tersimpan</span>
                    </label>
                @endif
            </div>
        </div>
    </div>

    <div id="wa-gateway" class="pt-4 border-t border-border-subtle space-y-4">
        <input type="hidden" name="wa_settings_present" value="1">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519]">WhatsApp Gateway &amp; Notifikasi Otomatis</h3>
                <p class="text-[12px] text-on-surface-variant mt-0.5">
                    Pilih adapter gateway (WA-Blast/Baileys, Fonnte, Wablas, atau Webhook JSON). Kredensial disimpan terenkripsi.
                </p>
            </div>
            <a href="{{ route('admin.settings.notifications') }}" class="text-[12px] font-semibold text-[#6F1D33] hover:underline whitespace-nowrap">
                Lihat Log Pengiriman &rarr;
            </a>
        </div>

        <label class="flex items-center gap-2.5 text-[13px] text-on-surface cursor-pointer">
            <input type="checkbox" name="wa_gateway_enabled" value="1" @checked(old('wa_gateway_enabled', $settings['wa_gateway_enabled'] ?? '0') === '1') class="rounded border-border-subtle text-primary">
            <span>Aktifkan pengiriman notifikasi otomatis via WhatsApp Gateway</span>
        </label>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="wa_gateway_driver" class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">Driver / Penyedia Gateway</label>
                <select id="wa_gateway_driver" name="wa_gateway_driver" class="{{ $input }}">
                    @foreach(($waDrivers ?? \App\Services\WhatsAppGateway::DRIVERS) as $driverKey => $driverLabel)
                        <option value="{{ $driverKey }}" @selected(old('wa_gateway_driver', $settings['wa_gateway_driver'] ?? 'wablast') === $driverKey)>{{ $driverLabel }}</option>
                    @endforeach
                </select>
                @error('wa_gateway_driver')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="wa_gateway_sender" class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">Session / Device / Nomor Pengirim (Opsional)</label>
                <input id="wa_gateway_sender" type="text" name="wa_gateway_sender" value="{{ old('wa_gateway_sender', $settings['wa_gateway_sender'] ?? '') }}" placeholder="Contoh: ans-main atau 62812xxxx" class="{{ $input }}">
                @error('wa_gateway_sender')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="wa_gateway_url" class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">Endpoint URL API Gateway</label>
                <input id="wa_gateway_url" type="url" name="wa_gateway_url" value="{{ old('wa_gateway_url', $settings['wa_gateway_url'] ?? '') }}" placeholder="https://wa.domainanda.com/send-message (Fonnte/Wablas otomatis bila dikosongkan)" class="{{ $input }}">
                @error('wa_gateway_url')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="wa_gateway_api_key" class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">API Key / Token Gateway</label>
                <input id="wa_gateway_api_key" type="password" name="wa_gateway_api_key" value="" autocomplete="new-password"
                       placeholder="{{ ($hasWaApiKey ?? false) ? 'Tersimpan terenkripsi (kosongkan bila tidak diganti)' : 'Masukkan token / API key' }}"
                       class="{{ $input }}">
                @error('wa_gateway_api_key')<p class="text-error text-[12px] mt-1">{{ $message }}</p>@enderror
                @if($hasWaApiKey ?? false)
                    <label class="inline-flex items-center gap-2 text-[12px] text-rose-700 mt-1.5 cursor-pointer">
                        <input type="checkbox" name="clear_wa_api_key" value="1" class="rounded border-border-subtle text-rose-600">
                        <span>Hapus API Key WA Gateway tersimpan</span>
                    </label>
                @endif
            </div>
        </div>
    </div>

    <div class="flex justify-end">
        <button class="px-5 py-2.5 bg-[#470519] text-white rounded-md font-label-md text-[13px] font-semibold hover:bg-[#6F1D33] transition-colors shadow-sm">Simpan Perubahan</button>
    </div>
</form>

<form method="POST" action="{{ route('admin.settings.notifications.test') }}" class="mt-6 bg-surface-white border border-border-subtle rounded-[16px] shadow-sm p-6 md:p-8 flex flex-col md:flex-row md:items-end gap-4">
    @csrf
    <div class="md:w-48">
        <label for="quick_test_channel" class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">Uji Koneksi Saluran</label>
        <select id="quick_test_channel" name="channel" class="{{ $input }}">
            <option value="whatsapp">WhatsApp Gateway</option>
            <option value="email">Email SMTP</option>
        </select>
    </div>
    <div class="flex-1 min-w-0">
        <label for="quick_test_recipient" class="block font-label-sm text-[12px] font-semibold text-on-surface mb-2">Nomor WA atau Email Tujuan Tes</label>
        <input id="quick_test_recipient" name="recipient" required value="{{ old('recipient', $settings['contact_phone'] ?? $settings['contact_email'] ?? '') }}" placeholder="0812xxxx atau email@domain.com" class="{{ $input }}">
    </div>
    <button type="submit" class="px-5 py-2.5 border border-[#470519] text-[#470519] rounded-md font-label-md text-[13px] font-semibold hover:bg-[#470519] hover:text-white transition-colors whitespace-nowrap">
        Kirim Tes Notifikasi
    </button>
</form>
@endsection
