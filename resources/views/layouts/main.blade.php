<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.pwa-head')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ \App\Models\Setting::value('site_name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}"/>

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body-md text-body-md antialiased min-h-screen flex flex-col">
    @php
        $site = \App\Models\Setting::allValues();
        $navLinks = ['/' => 'Eksplorasi', '/paket' => 'Paket Pernikahan', '/vendor' => 'Vendor', '/portofolio' => 'Portofolio', '/inspirasi' => 'Inspirasi'];
        $homeUrl = match (true) {
            ! auth()->check() => null,
            auth()->user()->hasRole('admin') => url('/admin/dashboard'),
            (bool) auth()->user()->vendor => url('/mitra'),
            default => url('/dashboard'),
        };
    @endphp
    <!-- TopNavBar -->
    <header class="bg-surface border-b border-border-subtle sticky top-0 z-50" x-data="{ menu: false }">
        <div class="flex justify-between items-center w-full px-gutter max-w-container-max mx-auto h-20">
            <a href="{{ url('/') }}" class="flex items-center">
                <img src="{{ asset('logo.png') }}" alt="{{ $site['site_name'] }}" class="h-8 md:h-10">
            </a>
            <nav class="hidden md:flex gap-8">
                @foreach($navLinks as $path => $label)
                @php $active = $path === '/' ? request()->is('/') : request()->is(ltrim($path, '/'), ltrim($path, '/') . '/*'); @endphp
                <a class="{{ $active ? 'text-primary' : 'text-on-surface-variant' }} hover:text-primary transition-colors font-label-md text-label-md" href="{{ url($path) }}">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="flex items-center gap-4">
                <div class="hidden lg:flex items-center gap-4 text-on-surface-variant">
                    @auth
                        @if(! auth()->user()->hasRole('admin') && ! auth()->user()->vendor)
                        <a href="{{ route('invitation.edit') }}" class="material-symbols-outlined hover:text-primary transition-colors" title="Undangan Digital & Galeri">mail</a>
                        @endif
                        <a href="{{ $homeUrl }}" class="material-symbols-outlined hover:text-primary transition-colors" title="Dashboard Saya">person</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="material-symbols-outlined hover:text-primary transition-colors" title="Keluar">logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="font-label-md text-label-md hover:text-primary transition-colors border border-transparent px-3 py-2">Masuk</a>
                        <a href="{{ route('register') }}" class="font-label-md text-label-md text-primary hover:bg-surface-variant px-4 py-2 rounded-md transition-colors border border-border-subtle shadow-sm">Daftar</a>
                    @endauth
                </div>
                <a href="{{ url('/paket') }}" class="bg-primary text-on-primary font-label-md text-label-md px-6 py-3 rounded-DEFAULT hover:bg-primary-container transition-colors hidden md:block">
                    Mulai Merencanakan
                </a>
                <button type="button" class="md:hidden text-on-surface" @click="menu = !menu" :aria-expanded="menu" aria-label="Menu">
                    <span class="material-symbols-outlined" x-text="menu ? 'close' : 'menu'">menu</span>
                </button>
            </div>
        </div>
        <!-- Menu mobile -->
        <nav x-show="menu" x-cloak class="md:hidden border-t border-border-subtle px-gutter py-4 flex flex-col gap-3 bg-surface">
            @foreach($navLinks as $path => $label)
            <a class="font-label-md text-label-md text-on-surface hover:text-primary" href="{{ url($path) }}">{{ $label }}</a>
            @endforeach
            <div class="border-t border-border-subtle pt-3 flex gap-4">
                @auth
                    <a href="{{ $homeUrl }}" class="font-label-md text-label-md text-primary">Dashboard Saya</a>
                    @if(! auth()->user()->hasRole('admin') && ! auth()->user()->vendor)
                    <a href="{{ route('invitation.edit') }}" class="font-label-md text-label-md text-secondary">Undangan Digital</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="font-label-md text-label-md text-on-surface-variant">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="font-label-md text-label-md text-on-surface">Masuk</a>
                    <a href="{{ route('register') }}" class="font-label-md text-label-md text-primary">Daftar</a>
                    <a href="{{ route('vendor.register') }}" class="font-label-md text-label-md text-secondary">Daftar Vendor</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="grow">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    <!-- Footer -->
    <footer class="bg-tertiary-fixed mt-section-desktop">
        <div class="flex flex-col md:flex-row justify-between items-center w-full px-gutter py-xl max-w-container-max mx-auto gap-8 md:gap-0">
            <a href="{{ url('/') }}" class="flex items-center">
                <img src="{{ asset('logo.png') }}" alt="{{ $site['site_name'] }}" class="h-8 md:h-10">
            </a>
            <nav class="flex flex-wrap justify-center gap-6">
                @php
                    $vendorPortalPath = auth()->check()
                        ? (auth()->user()->vendor ? '/mitra' : '/mitra/daftar')
                        : '/daftar-vendor';
                    $footerLinks = [
                        '/paket' => 'Paket',
                        '/vendor' => 'Vendor',
                        '/portofolio' => 'Portofolio',
                        $vendorPortalPath => auth()->check() && auth()->user()->vendor ? 'Portal Mitra' : 'Gabung Jadi Vendor',
                        '/syarat-ketentuan' => 'Syarat & Ketentuan',
                        '/kebijakan-privasi' => 'Kebijakan Privasi',
                    ];
                @endphp
                @foreach($footerLinks as $path => $label)
                <a class="text-on-tertiary-fixed-variant hover:text-primary transition-all font-body-sm text-body-sm hover:underline decoration-primary" href="{{ url($path) }}">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="text-tertiary font-body-sm text-body-sm text-center md:text-right space-y-1">
                @if($site['contact_email'] || $site['contact_phone'] || $site['instagram_url'])
                <p class="flex flex-wrap justify-center md:justify-end gap-x-4">
                    @if($site['contact_email'])<a href="mailto:{{ $site['contact_email'] }}" class="hover:text-primary">{{ $site['contact_email'] }}</a>@endif
                    @if($site['contact_phone'])<span>{{ $site['contact_phone'] }}</span>@endif
                    @if($site['instagram_url'])<a href="{{ $site['instagram_url'] }}" target="_blank" rel="noopener" class="hover:text-primary">Instagram</a>@endif
                </p>
                @endif
                <p>© {{ now()->year }} {{ $site['site_name'] }}. {{ $site['site_tagline'] }}</p>
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
