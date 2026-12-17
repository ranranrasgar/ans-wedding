<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    @include('partials.pwa-head')
    <title>Daftar Sebagai Vendor - Ans Wedding</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body-md text-body-md antialiased min-h-screen flex bg-surface-white">

    <!-- Left Side: Image Banner -->
    <div class="hidden lg:flex lg:w-5/12 relative bg-surface">
        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCms5UGpFT6QhzAqInYYFCh3QDkrbFZkgiAzk0LeCcATtM7mlx0FSjrbX9_29lmTu8rwGPGVHK84HofftE6MszVyNuqd5t6LtS6Sk4V69dtjX0G3eQlM7D-N3Xlstke7qa6rDoL25dz_1iakYOziCJIkQZWrS8KwnvLbkijjUJPZOy4wmJDnIsxoAvBn-1So8qqw3zz22khKfV_CxyNzGJPff3RbZTxQwM0nN6-d-LbIy_5_h8UMM6aIg" alt="Wedding Vendor Banner" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent"></div>

        <div class="relative z-10 flex flex-col justify-end p-14 text-white w-full">
            <p class="text-[11px] uppercase tracking-[0.2em] text-white/75 mb-3">Portal Mitra Vendor</p>
            <h1 class="font-display-lg text-4xl mb-4 text-white font-['Playfair_Display']">Tumbuh Bersama Calon Pengantin Terbaik.</h1>
            <p class="font-body-lg text-base text-white/90 max-w-md">Kelola layanan, paket, pricelist, jadwal ketersediaan, riwayat transaksi, hingga pencairan dana dengan sistem terintegrasi.</p>
        </div>
    </div>

    <!-- Right Side: Vendor Registration Form -->
    <div class="w-full lg:w-7/12 flex items-center justify-center p-6 md:p-10 lg:p-14 relative overflow-y-auto">
        <div class="w-full max-w-[540px] py-4">
            <div class="flex items-center justify-between mb-5">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('logo.png') }}" alt="Ans Wedding Logo" class="h-14">
                </a>
                <span class="text-xs text-on-surface-variant hidden sm:inline">Registrasi Mitra Vendor</span>
            </div>

            <div class="mb-5 grid grid-cols-2 rounded-lg bg-surface-container p-1 border border-border-subtle">
                <a href="{{ route('register') }}" class="text-center py-2 px-3 rounded-md text-on-surface-variant hover:text-primary text-[13px] font-semibold">Calon Pengantin</a>
                <a href="{{ route('vendor.register') }}" class="text-center py-2 px-3 rounded-md bg-primary text-on-primary text-[13px] font-semibold">Daftar Vendor</a>
            </div>

            <p class="font-body-sm text-sm text-on-surface-variant mb-6">Daftarkan akun pengelola dan profil usaha pernikahan Anda untuk langsung mengakses Portal Mitra.</p>

            @include('auth._google-button', ['mode' => 'vendor', 'label' => 'Daftar Vendor dengan Google (Gmail)', 'divider' => 'atau daftar dengan formulir'])

            <form method="POST" action="{{ route('vendor.register.store') }}" class="space-y-4">
                @csrf

                <div class="rounded-lg border border-border-subtle bg-surface p-4 space-y-4">
                    <h2 class="font-label-md text-[13px] font-semibold text-primary uppercase tracking-wider">1. Akun Pengelola</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label for="full_name" class="font-label-sm text-[13px] text-on-surface">Nama Lengkap PIC</label>
                            <input id="full_name" type="text" name="full_name" value="{{ old('full_name') }}" required autofocus placeholder="Contoh: Budi Santoso" class="w-full px-3.5 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm">
                            <x-input-error :messages="$errors->get('full_name')" class="text-xs text-error" />
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="phone" class="font-label-sm text-[13px] text-on-surface">Nomor WhatsApp</label>
                            <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="081234567890" class="w-full px-3.5 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm">
                            <x-input-error :messages="$errors->get('phone')" class="text-xs text-error" />
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="email" class="font-label-sm text-[13px] text-on-surface">Alamat Email Login</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="vendor@studioanda.com" class="w-full px-3.5 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm">
                        <x-input-error :messages="$errors->get('email')" class="text-xs text-error" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label for="password" class="font-label-sm text-[13px] text-on-surface">Kata Sandi</label>
                            <input id="password" type="password" name="password" required placeholder="Minimal 8 karakter" class="w-full px-3.5 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm">
                            <x-input-error :messages="$errors->get('password')" class="text-xs text-error" />
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="password_confirmation" class="font-label-sm text-[13px] text-on-surface">Konfirmasi Kata Sandi</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ketik ulang kata sandi" class="w-full px-3.5 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm">
                        </div>
                    </div>
                </div>

                <div class="rounded-lg border border-border-subtle bg-surface p-4 space-y-4">
                    <h2 class="font-label-md text-[13px] font-semibold text-primary uppercase tracking-wider">2. Profil Usaha Vendor</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label for="vendor_name" class="font-label-sm text-[13px] text-on-surface">Nama Brand / Vendor</label>
                            <input id="vendor_name" type="text" name="vendor_name" value="{{ old('vendor_name') }}" required placeholder="Contoh: Studio Kasih Dekorasi" class="w-full px-3.5 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm">
                            <x-input-error :messages="$errors->get('vendor_name')" class="text-xs text-error" />
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="city" class="font-label-sm text-[13px] text-on-surface">Kota Utama</label>
                            <input id="city" type="text" name="city" value="{{ old('city') }}" required placeholder="Contoh: Jakarta Selatan" class="w-full px-3.5 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm">
                            <x-input-error :messages="$errors->get('city')" class="text-xs text-error" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label for="province" class="font-label-sm text-[13px] text-on-surface">Provinsi (Opsional)</label>
                            <input id="province" type="text" name="province" value="{{ old('province') }}" placeholder="Contoh: DKI Jakarta" class="w-full px-3.5 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm">
                            <x-input-error :messages="$errors->get('province')" class="text-xs text-error" />
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="address" class="font-label-sm text-[13px] text-on-surface">Alamat Kantor / Studio (Opsional)</label>
                            <input id="address" type="text" name="address" value="{{ old('address') }}" placeholder="Jl. Kemang Raya No. 10" class="w-full px-3.5 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm">
                            <x-input-error :messages="$errors->get('address')" class="text-xs text-error" />
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="description" class="font-label-sm text-[13px] text-on-surface">Tentang Vendor & Keunggulan (Opsional)</label>
                        <textarea id="description" name="description" rows="2" placeholder="Ceritakan pengalaman, gaya layanan, dan area jangkauan Anda..." class="w-full px-3.5 py-2 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="text-xs text-error" />
                    </div>
                </div>

                <!-- Terms Checkbox -->
                <div class="flex items-start gap-3">
                    <input type="checkbox" id="terms" name="terms" value="1" required @checked(old('terms')) class="mt-0.5 rounded border-border-subtle text-primary focus:ring-primary h-4 w-4">
                    <label for="terms" class="font-body-sm text-[13px] text-on-surface-variant leading-snug">
                        Saya menyetujui <a href="{{ route('terms') }}" target="_blank" rel="noopener" class="font-semibold text-primary underline">Syarat & Ketentuan</a> dan <a href="{{ route('privacy') }}" target="_blank" rel="noopener" class="font-semibold text-primary underline">Kebijakan Privasi</a> {{ \App\Models\Setting::value('site_name') }}.
                    </label>
                </div>
                @error('terms')<p class="text-error text-[12px]">{{ $message }}</p>@enderror

                <button type="submit" class="w-full bg-primary text-on-primary font-semibold text-[14px] py-3.5 rounded-md hover:bg-primary-container transition-colors text-center flex items-center justify-center gap-2">
                    Daftar & Buka Dashboard Vendor
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>

                <div class="text-center pt-1">
                    <span class="font-body-sm text-sm text-on-surface-variant">Sudah punya akun? </span>
                    <a href="{{ route('login') }}" class="font-semibold text-sm text-primary hover:text-primary-container transition-colors">Masuk</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
