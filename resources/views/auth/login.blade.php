<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    @include('partials.pwa-head')
    <title>Login - Ans Wedding Client Portal</title>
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
            <h1 class="font-display-lg text-5xl mb-4 text-white font-['Playfair_Display']">Selamat Datang Kembali.</h1>
            <p class="font-body-lg text-lg text-white/90 max-w-md">Lanjutkan merencanakan hari spesial Anda dengan melihat detail vendor dan mengatur pernikahan impian.</p>
        </div>
    </div>

    <!-- Right Side: Login Form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-16 relative">
        <!-- Optional top link -->
        <div class="absolute top-8 left-8 text-on-surface-variant text-sm hidden lg:block opacity-60">
            Login Calon Pengantin
        </div>

        <div class="w-full max-w-[420px]">
            <img src="{{ asset('logo.png') }}" alt="Ans Wedding Logo" class="h-16 mb-6">
            <h2 class="font-display-lg text-4xl lg:text-[44px] leading-[1.1] text-primary mb-3 font-bold font-['Playfair_Display']">Client<br>Portal</h2>
            <p class="font-body-sm text-sm text-on-surface-variant mb-6">Silakan masuk ke akun Anda.</p>

            @if(! empty(session('build_wedding')) || str_contains((string) session('url.intended'), '/checkout'))
            <div class="mb-5 rounded-lg border border-primary/30 bg-surface-container-low px-4 py-3 text-xs text-primary leading-relaxed">
                Pilihan layanan pernikahan Anda sudah tersimpan. Silakan masuk atau daftar calon pengantin untuk langsung melanjutkan ke formulir pemesanan &amp; pembayaran.
            </div>
            @endif

            @include('auth._google-button', ['mode' => 'login', 'label' => 'Masuk dengan Google (Gmail)', 'divider' => 'atau masuk dengan email'])

            <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
                @csrf

                <!-- Alamat Email -->
                <div class="flex flex-col gap-1.5">
                    <label for="email" class="font-label-sm text-[13px] text-on-surface">Alamat Email</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">mail</span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com" class="w-full pl-10 pr-4 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm transition-colors shadow-sm">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-error" />
                </div>

                <!-- Kata Sandi -->
                <div class="flex flex-col gap-1.5">
                    <label for="password" class="font-label-sm text-[13px] text-on-surface">Kata Sandi</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">lock</span>
                        <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" class="w-full pl-10 pr-4 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm transition-colors shadow-sm">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-error" />
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between mt-1">
                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="remember_me" name="remember" class="mt-0.5 rounded border-border-subtle text-primary focus:ring-primary h-4 w-4">
                        <label for="remember_me" class="font-body-sm text-[13px] text-on-surface-variant leading-snug">
                            Ingat Saya
                        </label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="font-semibold text-[13px] text-primary hover:text-primary-container transition-colors">
                            Lupa Password?
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <button type="submit" class="mt-4 w-full bg-primary text-on-primary font-semibold text-[14px] py-3.5 rounded-md hover:bg-primary-container transition-colors text-center flex items-center justify-center gap-2">
                    Masuk
                    <span class="material-symbols-outlined text-[18px]">login</span>
                </button>

                <!-- Login Link -->
                <div class="text-center mt-3 space-y-1">
                    <div>
                        <span class="font-body-sm text-sm text-on-surface-variant">Belum punya akun? </span>
                        <a href="{{ route('register') }}" class="font-semibold text-sm text-primary hover:text-primary-container transition-colors">Daftar Pengantin</a>
                        <span class="text-on-surface-variant text-sm">·</span>
                        <a href="{{ route('vendor.register') }}" class="font-semibold text-sm text-primary hover:text-primary-container transition-colors">Daftar Vendor</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
