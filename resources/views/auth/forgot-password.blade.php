<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    @include('partials.pwa-head')
    <title>Lupa Password - Ans Wedding</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body-md text-body-md antialiased min-h-screen flex bg-surface-white">

    <!-- Left Side: Image Banner -->
    <div class="hidden lg:flex lg:w-5/12 xl:w-1/3 relative bg-surface">
        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCQ5Otkjc2F2xM1wEQd8PW2dLHnp4Lr8Kv0FxRI7LXfC8vrC9Rs1EPK9LPXapqJdn4QKJKGnnQZEWToAFu2H0LTNHD24iCtKhbuSdJdRj8u7JdVxTHLW9rPE2cNSIzgi8zcxbYSvibZZLGsJnLJcMLHRRjxLe6rTFiXhCS_xwSQizymiJ5PCBg4xwLSdIAc_MrXZgqz3ecy2zo8HJ2hC7OdYR7WVlgIr6BzzvlM5YoYRqODdrfwthXy8w" alt="Wedding Banner" class="absolute inset-0 w-full h-full object-cover">
        
        <!-- Rose/Maroon gradient overlay -->
        <div class="absolute inset-0 bg-primary/60 mix-blend-multiply"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#470519]/90 via-[#470519]/40 to-transparent"></div>
        
        <div class="relative z-10 flex flex-col justify-between p-12 text-white w-full h-full">
            <div>
                <img src="{{ asset('logo.png') }}" alt="Ans Wedding Logo" class="h-10 mb-2 brightness-0 invert">
                <p class="font-body-sm text-[13px] text-white/90">Kemewahan yang Tak Terlupakan.</p>
            </div>
            
            <div class="mb-12">
                <h1 class="font-display-lg text-[44px] leading-[1.1] mb-6 text-white font-['Playfair_Display'] font-bold">Keamanan<br>Akun Anda<br>Adalah<br>Prioritas Kami</h1>
                <p class="font-body-lg text-base text-white/90 max-w-sm leading-relaxed">Kami akan membantu Anda memulihkan akses ke akun Anda. Masukkan email terdaftar Anda untuk melanjutkan.</p>
            </div>
        </div>
    </div>

    <!-- Right Side: Form -->
    <div class="w-full lg:w-7/12 xl:w-2/3 flex items-center justify-center p-8 lg:p-16 relative">
        <div class="w-full max-w-[460px]">
            <h2 class="font-display-lg text-4xl text-primary mb-4 font-bold font-['Playfair_Display']">Lupa Kata Sandi?</h2>
            <p class="font-body-sm text-[15px] text-on-surface-variant mb-10 leading-relaxed">Masukkan alamat email yang terhubung dengan akun Ans Wedding Anda. Kami akan mengirimkan instruksi untuk mengatur ulang kata sandi.</p>

            <!-- Session Status -->
            <x-auth-session-status class="mb-6" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-6">
                @csrf

                <!-- Alamat Email -->
                <div class="flex flex-col gap-2">
                    <label for="email" class="font-label-sm text-[13px] font-semibold text-on-surface">Alamat Email</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">mail</span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com" class="w-full pl-12 pr-4 py-3 rounded-md border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-[15px] transition-colors shadow-sm">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-error" />
                </div>

                <!-- Submit Button -->
                <button type="submit" class="mt-2 w-full bg-primary text-on-primary font-semibold text-[15px] py-3.5 rounded-md hover:bg-primary-container transition-colors text-center shadow-sm">
                    Kirim Instruksi Pemulihan
                </button>

                <!-- Back Link -->
                <div class="text-center mt-6">
                    <a href="{{ route('login') }}" class="font-semibold text-sm text-primary hover:text-primary-container transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                        Kembali ke halaman Login
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
