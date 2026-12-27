<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@php
    $site = \App\Models\Setting::allValues();
    $siteLogo = ! empty($site['site_logo_url']) ? $site['site_logo_url'] : asset('logo.png');
@endphp
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    @include('partials.pwa-head')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $site['site_name'] }}</title>
    <link rel="icon" type="image/png" href="{{ $siteLogo }}"/>

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body-md text-body-md antialiased min-h-screen flex flex-col">
    @php
        $navCategories = \App\Models\Category::whereNull('parent_id')
            ->where('status', 'active')
            ->where('slug', '!=', 'complete-wedding')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'icon']);
        $catIconMap = [
            'catering' => 'restaurant',
            'dekorasi' => 'yard',
            'make-up' => 'face',
            'dokumentasi' => 'photo_camera',
            'hiburan' => 'music_note',
        ];
        $layananActive = request()->is('kategori/*', 'paket', 'paket/*');
        $homeUrl = match (true) {
            ! auth()->check() => null,
            auth()->user()->hasRole('admin') => url('/admin/dashboard'),
            (bool) auth()->user()->vendor => url('/mitra'),
            default => url('/dashboard'),
        };
    @endphp
    @php
        $invitationOffer = app(\App\Services\InvitationAccess::class)->publicOffer();
        $undanganActive = request()->is('undangan', 'undangan/*', 'undangan-saya', 'undangan-saya/*');
    @endphp
    <!-- TopNavBar -->
    <header class="site-header bg-surface border-b border-border-subtle sticky top-0 z-50" x-data="{ menu: false, layananOpen: false, layananMobile: {{ $layananActive ? 'true' : 'false' }} }">
        <div class="flex justify-between items-center w-full px-gutter max-w-container-max mx-auto h-20 gap-4">
            <a href="{{ url('/') }}" class="flex items-center shrink-0">
                <img src="{{ $siteLogo }}" alt="{{ $site['site_name'] }}" class="h-8 md:h-10">
            </a>
            <nav class="hidden md:flex items-center gap-6 lg:gap-8 whitespace-nowrap">
                <a class="{{ request()->is('/') ? 'text-primary' : 'text-on-surface-variant' }} hover:text-primary transition-colors font-label-md text-label-md" href="{{ url('/') }}">Eksplorasi</a>

                <div class="relative py-2"
                     @mouseenter="layananOpen = true"
                     @mouseleave="layananOpen = false"
                     @click.outside="layananOpen = false"
                     @keydown.escape.window="layananOpen = false">
                    <button type="button"
                            @click="layananOpen = !layananOpen"
                            :aria-expanded="layananOpen"
                            class="inline-flex items-center gap-1 {{ $layananActive ? 'text-primary' : 'text-on-surface-variant' }} hover:text-primary transition-colors font-label-md text-label-md cursor-pointer">
                        <span>Layanan</span>
                        <span class="material-symbols-outlined text-[18px] transition-transform duration-150" :class="layananOpen ? 'rotate-180' : ''">expand_more</span>
                    </button>

                    <div x-show="layananOpen" x-cloak x-transition.opacity.duration.150ms
                         class="absolute left-0 top-full pt-1 w-[440px] max-w-[90vw] z-50">
                        <div class="bg-surface-white border border-border-subtle rounded-2xl shadow-xl p-3">
                            <div class="grid grid-cols-2 gap-1">
                                @foreach($navCategories as $navCat)
                                <a href="{{ url('/kategori/' . $navCat->slug) }}"
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-colors {{ request()->is('kategori/' . $navCat->slug) ? 'bg-surface-container-low text-primary font-semibold' : 'text-on-surface hover:bg-surface-variant hover:text-primary' }}">
                                    <span class="material-symbols-outlined text-[18px] text-secondary shrink-0">{{ $navCat->icon ?: ($catIconMap[$navCat->slug] ?? 'celebration') }}</span>
                                    <span class="truncate">{{ $navCat->name }}</span>
                                </a>
                                @endforeach
                                <a href="{{ url('/paket') }}"
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-colors {{ request()->is('paket') ? 'bg-surface-container-low text-primary font-semibold' : 'text-on-surface hover:bg-surface-variant hover:text-primary' }}">
                                    <span class="material-symbols-outlined text-[18px] text-secondary shrink-0">inventory_2</span>
                                    <span class="truncate">Paket Pernikahan</span>
                                </a>
                            </div>
                            <div class="mt-2 pt-2 border-t border-border-subtle flex items-center justify-between gap-2 px-2 text-[12px]">
                                <a href="{{ url('/paket/custom') }}" class="font-semibold text-primary hover:underline inline-flex items-center gap-1">
                                    Bangun Pernikahanmu &rarr;
                                </a>
                                <a href="{{ url('/vendor') }}" class="text-on-surface-variant hover:text-primary">Cari Vendor</a>
                            </div>
                        </div>
                    </div>
                </div>

                <a class="{{ $undanganActive ? 'text-primary' : 'text-on-surface-variant' }} hover:text-primary transition-colors font-label-md text-label-md inline-flex items-center gap-1.5" href="{{ route('invitation.showcase') }}">
                    Undangan Digital
                    @if($invitationOffer['is_free'])<span style="font-size:10px;line-height:1;padding:3px 6px;border-radius:999px;background:#DCFCE7;color:#166534;font-weight:700">GRATIS</span>@endif
                </a>

                @foreach(['/vendor' => 'Vendor', '/portofolio' => 'Portofolio', '/inspirasi' => 'Inspirasi'] as $path => $label)
                @php $active = request()->is(ltrim($path, '/'), ltrim($path, '/') . '/*'); @endphp
                <a class="{{ $active ? 'text-primary' : 'text-on-surface-variant' }} hover:text-primary transition-colors font-label-md text-label-md" href="{{ url($path) }}">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="flex items-center gap-4">
                <div class="hidden lg:flex items-center gap-4 text-on-surface-variant">
                    @auth
                        @include('partials.notification-bell', ['variant' => 'desktop'])
                        @if(! auth()->user()->hasRole('admin') && ! auth()->user()->vendor)
                        <a href="{{ route('invitation.edit') }}" class="material-symbols-outlined hover:text-primary transition-colors" title="Undangan Digital & Galeri">mail</a>
                        <a href="{{ route('favorites.index') }}" class="material-symbols-outlined hover:text-primary transition-colors" title="Favorit Saya">favorite</a>
                        <a href="{{ route('chat.index') }}" class="material-symbols-outlined hover:text-primary transition-colors" title="Pesan">chat</a>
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
                <a href="{{ url('/paket') }}" class="bg-primary text-on-primary font-label-md text-label-md px-5 py-2.5 rounded-DEFAULT hover:bg-primary-container transition-colors hidden md:block whitespace-nowrap">
                    {{ \App\Support\SiteContent::text('nav_cta_text') }}
                </a>
                <button type="button" class="md:hidden text-on-surface" @click="menu = !menu" :aria-expanded="menu" aria-label="Menu">
                    <span class="material-symbols-outlined" x-text="menu ? 'close' : 'menu'">menu</span>
                </button>
            </div>
        </div>
        <!-- Menu mobile -->
        <nav x-show="menu" x-cloak class="md:hidden border-t border-border-subtle px-gutter py-4 flex flex-col gap-3 bg-surface">
            <a class="font-label-md text-label-md {{ request()->is('/') ? 'text-primary' : 'text-on-surface' }} hover:text-primary" href="{{ url('/') }}">Eksplorasi</a>

            <div>
                <button type="button" @click="layananMobile = !layananMobile" class="w-full flex items-center justify-between font-label-md text-label-md {{ $layananActive ? 'text-primary' : 'text-on-surface' }} hover:text-primary">
                    <span>Layanan</span>
                    <span class="material-symbols-outlined text-[18px] transition-transform" :class="layananMobile ? 'rotate-180' : ''">expand_more</span>
                </button>
                <div x-show="layananMobile" x-cloak class="mt-2 pl-3 border-l border-border-subtle grid grid-cols-1 gap-1.5">
                    @foreach($navCategories as $navCat)
                    <a href="{{ url('/kategori/' . $navCat->slug) }}" class="flex items-center gap-2 py-1 text-[13px] {{ request()->is('kategori/' . $navCat->slug) ? 'text-primary font-semibold' : 'text-on-surface-variant hover:text-primary' }}">
                        <span class="material-symbols-outlined text-[16px] text-secondary">{{ $navCat->icon ?: ($catIconMap[$navCat->slug] ?? 'celebration') }}</span>
                        <span>{{ $navCat->name }}</span>
                    </a>
                    @endforeach
                    <a href="{{ url('/paket') }}" class="flex items-center gap-2 py-1 text-[13px] {{ request()->is('paket') ? 'text-primary font-semibold' : 'text-on-surface-variant hover:text-primary' }}">
                        <span class="material-symbols-outlined text-[16px] text-secondary">inventory_2</span>
                        <span>Paket Pernikahan</span>
                    </a>
                    <a href="{{ url('/paket/custom') }}" class="py-1 text-[13px] font-semibold text-primary">Bangun Pernikahanmu &rarr;</a>
                </div>
            </div>

            <a class="font-label-md text-label-md {{ $undanganActive ? 'text-primary' : 'text-on-surface' }} hover:text-primary inline-flex items-center gap-1.5" href="{{ route('invitation.showcase') }}">
                Undangan Digital
                @if($invitationOffer['is_free'])<span style="font-size:10px;line-height:1;padding:3px 6px;border-radius:999px;background:#DCFCE7;color:#166534;font-weight:700">GRATIS</span>@endif
            </a>
            @foreach(['/vendor' => 'Vendor', '/portofolio' => 'Portofolio', '/inspirasi' => 'Inspirasi'] as $path => $label)
            <a class="font-label-md text-label-md {{ request()->is(ltrim($path, '/'), ltrim($path, '/') . '/*') ? 'text-primary' : 'text-on-surface' }} hover:text-primary" href="{{ url($path) }}">{{ $label }}</a>
            @endforeach
            <div class="border-t border-border-subtle pt-3 flex flex-wrap gap-4">
                @auth
                    <a href="{{ $homeUrl }}" class="font-label-md text-label-md text-primary">Dashboard Saya</a>
                    @if(! auth()->user()->hasRole('admin') && ! auth()->user()->vendor)
                    <a href="{{ route('favorites.index') }}" class="font-label-md text-label-md text-on-surface">Favorit</a>
                    <a href="{{ route('chat.index') }}" class="font-label-md text-label-md text-on-surface">Pesan</a>
                    <a href="{{ route('album.index') }}" class="font-label-md text-label-md text-on-surface">Album</a>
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
    @include('partials.mobile-app')

    <main class="grow">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    <!-- Footer -->
    <footer class="site-footer bg-tertiary-fixed mt-section-desktop">
        <div class="flex flex-col md:flex-row justify-between items-center w-full px-gutter py-xl max-w-container-max mx-auto gap-8 md:gap-0">
            <a href="{{ url('/') }}" class="flex items-center">
                <img src="{{ $siteLogo }}" alt="{{ $site['site_name'] }}" class="h-8 md:h-10">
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
                <p>{{ \App\Support\SiteContent::text('footer_copyright') }}</p>
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
