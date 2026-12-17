<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    @include('partials.pwa-head')
    <title>Daftar - Ans Wedding</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body-md text-body-md antialiased min-h-screen flex bg-surface-white">

    <!-- Left Side: Image Banner (Hidden on mobile, 50% width on desktop) -->
    <div class="hidden lg:flex lg:w-1/2 relative bg-surface">
        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCms5UGpFT6QhzAqInYYFCh3QDkrbFZkgiAzk0LeCcATtM7mlx0FSjrbX9_29lmTu8rwGPGVHK84HofftE6MszVyNuqd5t6LtS6Sk4V69dtjX0G3eQlM7D-N3Xlstke7qa6rDoL25dz_1iakYOziCJIkQZWrS8KwnvLbkijjUJPZOy4wmJDnIsxoAvBn-1So8qqw3zz22khKfV_CxyNzGJPff3RbZTxQwM0nN6-d-LbIy_5_h8UMM6aIg" alt="Wedding Banner" class="absolute inset-0 w-full h-full object-cover">
        
        <!-- Subtle dark gradient at the bottom for text readability -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
        
        <div class="relative z-10 flex flex-col justify-end p-16 text-white w-full">
            <h1 class="font-display-lg text-5xl mb-4 text-white font-['Playfair_Display']">Momen Tak Terlupakan.</h1>
            <p class="font-body-lg text-lg text-white/90 max-w-md">Temukan vendor terbaik, rencanakan dengan mudah, dan wujudkan pernikahan impian Anda bersama kami.</p>
        </div>
    </div>

    <!-- Right Side: Registration Form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-16 relative">
        <!-- Optional top link -->
        <div class="absolute top-8 left-8 text-on-surface-variant text-sm hidden lg:block opacity-60">
            Registrasi Calon Pengantin — Mulai Perjalanan Anda
        </div>

        <div class="w-full max-w-[420px]">
            <img src="{{ asset('logo.png') }}" alt="Ans Wedding Logo" class="h-16 mb-6">
            <div class="mb-5 grid grid-cols-2 rounded-lg bg-surface-container p-1 border border-border-subtle">
                <a href="{{ route('register') }}" class="text-center py-2 px-3 rounded-md bg-primary text-on-primary text-[13px] font-semibold">Calon Pengantin</a>
                <a href="{{ route('vendor.register') }}" class="text-center py-2 px-3 rounded-md text-on-surface-variant hover:text-primary text-[13px] font-semibold">Daftar Vendor</a>
            </div>
            <p class="font-body-sm text-sm text-on-surface-variant mb-5">Mulai perjalanan menuju hari bahagia Anda.</p>

            @if(! empty(session('build_wedding')) || str_contains((string) session('url.intended'), '/checkout'))
            <div class="mb-5 rounded-lg border border-primary/30 bg-surface-container-low px-4 py-3 text-xs text-primary leading-relaxed">
                Pilihan paket/layanan Anda sudah tersimpan. Setelah mendaftar, Anda akan langsung diarahkan ke formulir pemesanan &amp; pembayaran.
            </div>
            @endif

            @include('auth._google-button', ['mode' => 'customer', 'label' => 'Daftar Cepat dengan Google (Gmail)', 'divider' => 'atau isi formulir pendaftaran'])

            <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-5">
                @csrf

                <!-- Nama Lengkap -->
                <div class="flex flex-col gap-1.5">
                    <label for="full_name" class="font-label-sm text-[13px] text-on-surface">Nama Lengkap</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">person</span>
                        <input id="full_name" type="text" name="full_name" value="{{ old('full_name') }}" required autofocus placeholder="Contoh: Anisa Maharani" class="w-full pl-10 pr-4 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm transition-colors shadow-sm">
                    </div>
                    <x-input-error :messages="$errors->get('full_name')" class="mt-1 text-xs text-error" />
                </div>

                <!-- Alamat Email -->
                <div class="flex flex-col gap-1.5">
                    <label for="email" class="font-label-sm text-[13px] text-on-surface">Alamat Email</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">mail</span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="w-full pl-10 pr-4 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm transition-colors shadow-sm">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-error" />
                </div>

                <!-- Nomor WhatsApp -->
                <div class="flex flex-col gap-1.5">
                    <label for="phone" class="font-label-sm text-[13px] text-on-surface">Nomor WhatsApp</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">call</span>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="0812 3456 7890" class="w-full pl-10 pr-4 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm transition-colors shadow-sm">
                    </div>
                    <x-input-error :messages="$errors->get('phone')" class="mt-1 text-xs text-error" />
                </div>

                <!-- Perkiraan Tanggal Pernikahan -->
                <div class="flex flex-col gap-1.5">
                    <label for="wedding_date" class="font-label-sm text-[13px] text-on-surface">Perkiraan Tanggal Pernikahan (Opsional)</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">calendar_month</span>
                        <input id="wedding_date" type="date" name="wedding_date" value="{{ old('wedding_date') }}" min="{{ now()->addDay()->toDateString() }}" class="w-full pl-10 pr-4 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm transition-colors shadow-sm text-on-surface-variant">
                    </div>
                    <x-input-error :messages="$errors->get('wedding_date')" class="mt-1 text-xs text-error" />
                </div>

                <!-- Kata Sandi -->
                <div class="flex flex-col gap-1.5">
                    <label for="password" class="font-label-sm text-[13px] text-on-surface">Kata Sandi</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">lock</span>
                        <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full pl-10 pr-4 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm transition-colors shadow-sm">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-error" />
                </div>
                
                <!-- Konfirmasi Kata Sandi (Required by default Breeze) -->
                <div class="flex flex-col gap-1.5">
                    <label for="password_confirmation" class="font-label-sm text-[13px] text-on-surface">Konfirmasi Kata Sandi</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">lock</span>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ketik ulang kata sandi" class="w-full pl-10 pr-4 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm transition-colors shadow-sm">
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs text-error" />
                </div>

                <!-- Terms Checkbox -->
                <div class="flex items-start gap-3 mt-1">
                    <input type="checkbox" id="terms" name="terms" value="1" required @checked(old('terms')) class="mt-0.5 rounded border-border-subtle text-primary focus:ring-primary h-4 w-4">
                    <label for="terms" class="font-body-sm text-[13px] text-on-surface-variant leading-snug">
                        Saya menyetujui <a href="{{ route('terms') }}" target="_blank" rel="noopener" class="font-semibold text-primary underline">Syarat & Ketentuan</a> dan <a href="{{ route('privacy') }}" target="_blank" rel="noopener" class="font-semibold text-primary underline">Kebijakan Privasi</a> {{ \App\Models\Setting::value('site_name') }}.
                    </label>
                </div>
                @error('terms')<p class="text-error text-[12px] -mt-2">{{ $message }}</p>@enderror

                <!-- Submit Button -->
                <button type="submit" class="mt-2 w-full bg-primary text-on-primary font-semibold text-[14px] py-3.5 rounded-md hover:bg-primary-container transition-colors text-center flex items-center justify-center gap-2">
                    Daftar Sekarang
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>

                <!-- Login Link -->
                <div class="text-center mt-3">
                    <span class="font-body-sm text-sm text-on-surface-variant">Sudah punya akun? </span>
                    <a href="{{ route('login') }}" class="font-semibold text-sm text-primary hover:text-primary-container transition-colors">Masuk</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
