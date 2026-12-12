<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Ans Wedding Services') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}"/>

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body-md text-body-md antialiased min-h-screen flex flex-col">
    <!-- TopNavBar -->
    <header class="bg-surface border-b border-border-subtle sticky top-0 z-50">
        <div class="flex justify-between items-center w-full px-gutter max-w-container-max mx-auto h-20">
            <a href="{{ url('/') }}" class="flex items-center">
                <img src="{{ asset('logo.png') }}" alt="Ans Wedding Logo" class="h-8 md:h-10">
            </a>
            <nav class="hidden md:flex gap-8">
                <a class="text-on-surface-variant hover:text-primary transition-colors font-label-md text-label-md" href="{{ url('/') }}">Eksplorasi</a>
                <a class="text-on-surface-variant hover:text-primary transition-colors font-label-md text-label-md" href="{{ url('/paket') }}">Paket Pernikahan</a>
                <a class="text-on-surface-variant hover:text-primary transition-colors font-label-md text-label-md" href="{{ url('/vendor') }}">Vendor</a>
                <a class="text-on-surface-variant hover:text-primary transition-colors font-label-md text-label-md" href="{{ url('/portofolio') }}">Portofolio</a>
                <a class="text-on-surface-variant hover:text-primary transition-colors font-label-md text-label-md" href="{{ url('/inspirasi') }}">Inspirasi</a>
                <a class="text-on-surface-variant hover:text-primary transition-colors font-label-md text-label-md" href="{{ url('/vanue') }}">Vanue</a>
            </nav>
            <div class="flex items-center gap-4">
                <div class="hidden lg:flex items-center gap-4 text-on-surface-variant">
                    <span class="material-symbols-outlined cursor-pointer hover:text-primary transition-colors">favorite</span>
                    <span class="material-symbols-outlined cursor-pointer hover:text-primary transition-colors">chat</span>
                    @auth
                        <a href="{{ url('/dashboard') }}" class="material-symbols-outlined cursor-pointer hover:text-primary transition-colors" title="Dashboard">person</a>
                    @else
                        <a href="{{ route('login') }}" class="font-label-md text-label-md hover:text-primary transition-colors border border-transparent px-3 py-2">Masuk</a>
                        <a href="{{ route('register') }}" class="font-label-md text-label-md text-primary hover:bg-surface-variant px-4 py-2 rounded-md transition-colors border border-border-subtle shadow-sm">Daftar</a>
                    @endauth
                </div>
                <a href="{{ url('/paket') }}" class="bg-primary text-on-primary font-label-md text-label-md px-6 py-3 rounded-DEFAULT hover:bg-primary-container transition-colors hidden md:block">
                    Mulai Merencanakan
                </a>
                <button class="md:hidden text-on-surface">
                    <span class="material-symbols-outlined">menu</span>
                </button>
            </div>
        </div>
    </header>

    <main class="grow">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    <!-- Footer -->
    <footer class="bg-tertiary-fixed mt-section-desktop">
        <div class="flex flex-col md:flex-row justify-between items-center w-full px-gutter py-xl max-w-container-max mx-auto gap-8 md:gap-0">
            <a href="{{ url('/') }}" class="flex items-center">
                <img src="{{ asset('logo.png') }}" alt="Ans Wedding Logo" class="h-8 md:h-10">
            </a>
            <nav class="flex flex-wrap justify-center gap-6">
                <a class="text-on-tertiary-fixed-variant hover:text-primary transition-all font-body-sm text-body-sm hover:underline decoration-primary" href="#">Layanan</a>
                <a class="text-on-tertiary-fixed-variant hover:text-primary transition-all font-body-sm text-body-sm hover:underline decoration-primary" href="#">Vendor</a>
                <a class="text-on-tertiary-fixed-variant hover:text-primary transition-all font-body-sm text-body-sm hover:underline decoration-primary" href="#">Tentang Kami</a>
                <a class="text-on-tertiary-fixed-variant hover:text-primary transition-all font-body-sm text-body-sm hover:underline decoration-primary" href="#">Bantuan</a>
            </nav>
            <div class="text-tertiary font-body-sm text-body-sm text-center md:text-right">
                
                © 2024 Ans Wedding. Modern Romantic Luxury.
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
