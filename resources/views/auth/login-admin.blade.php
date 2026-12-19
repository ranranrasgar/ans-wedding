<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    @include('partials.pwa-head')
    <title>Login - Ans Wedding Admin Portal</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body-md text-body-md antialiased relative min-h-screen flex items-center justify-center bg-black px-4">

    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCkRI1ZT7RZUnTemGw8IychDrpsYThylujTfaN3-lu5E_Yp-TBp6GIl7vAVQ6bYqFiS03t_KknnJktLCR7IVf58et4kP7FWhtFhrN9QkD5LBgCJWvXGLSei_GsJZuJXi43q9irDvoiSweyJQVi5hGSp8o45yUwBXQX29f_wx_w_Q_E2EtXSIsFUi37bYmEFQMngdlHOiUeqIcQ5TwFgUWUMZ72YJx8kFrHCgv0paIB3Zffjqu1Q0_eIOw" alt="Wedding Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-[#35101a]/70 mix-blend-multiply"></div>
        <div class="absolute inset-0 bg-black/40"></div>
    </div>

    <!-- Login Card -->
    <div class="relative z-10 w-full max-w-[400px] bg-[#F7F5F2] rounded-[16px] p-8 shadow-2xl">
        <div class="text-center mb-8 flex flex-col items-center">
            <img src="{{ asset('logo.png') }}" alt="Ans Wedding Logo" class="h-12 mb-4">
            <p class="font-title-caps text-[11px] text-on-surface-variant uppercase tracking-widest mb-4">Admin Portal</p>
            <div class="w-12 h-px bg-[#d1c8c1] mx-auto"></div>
        </div>

        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4">
            @csrf

            <!-- Email/Username Address -->
            <div class="flex flex-col gap-1.5">
                <label for="email" class="font-label-sm text-label-sm text-on-surface">Username</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">person</span>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Masukkan username" class="w-full pl-10 pr-4 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-body-sm transition-colors shadow-sm">
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-error" />
            </div>

            <!-- Password -->
            <div class="flex flex-col gap-1.5" x-data="{ show: false }">
                <label for="password" class="font-label-sm text-label-sm text-on-surface">Password</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">lock</span>
                    <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password" placeholder="••••••••" class="w-full pl-10 pr-10 py-2.5 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-body-sm transition-colors shadow-sm">
                    <button type="button" @click="show = !show" :aria-label="show ? 'Sembunyikan password' : 'Lihat password'" class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]" x-text="show ? 'visibility' : 'visibility_off'">visibility_off</span>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-error" />
            </div>

            <!-- Forgot Password -->
            <div class="flex justify-end mt-1 mb-2">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="font-label-sm text-xs text-[#876F5E] hover:text-primary transition-colors underline decoration-[#876F5E] hover:decoration-primary">
                        Lupa Password?
                    </a>
                @endif
            </div>

            <button type="submit" class="w-full bg-primary text-on-primary font-label-md text-sm font-semibold py-3 rounded-md hover:bg-primary-container transition-colors text-center">
                Masuk
            </button>
        </form>

        <div class="mt-6 flex items-center justify-center gap-2 text-on-surface-variant opacity-70">
            <span class="material-symbols-outlined text-[16px]">shield_person</span>
            <span class="font-label-sm text-[11px] tracking-wide">Secure Access Only</span>
        </div>
    </div>
</body>
</html>
