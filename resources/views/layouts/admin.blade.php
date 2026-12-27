<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    @include('partials.pwa-head')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin - {{ \App\Models\Setting::value('site_name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}"/>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body-md text-body-md antialiased min-h-screen flex bg-[#fbf9f9]" x-data="{ nav: false }" @keydown.escape.window="nav = false">

    <!-- Latar gelap saat menu dibuka di HP -->
    <div x-show="nav" x-cloak x-transition.opacity @click="nav = false" class="fixed inset-0 bg-black/40 z-30 lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="admin-nav" class="w-[260px] bg-[#fbf9f9] border-r border-border-subtle flex flex-col fixed inset-y-0 left-0 z-40 -translate-x-full lg:translate-x-0 transition-transform duration-200" :class="nav && '!translate-x-0'">
        <!-- Brand / Profile Title -->
        <div class="pt-8 lg:pt-10 px-8 mb-8 flex items-start justify-between gap-2">
            <div class="min-w-0">
            <h1 class="font-display-lg text-[22px] font-bold text-[#470519] font-['Playfair_Display'] mb-1">{{ auth()->user()->full_name ?: 'Admin' }}</h1>
            <p class="font-body-sm text-[13px] text-on-surface-variant truncate">{{ auth()->user()->email }}</p>
            </div>
            <button type="button" @click="nav = false" class="lg:hidden p-1 -mr-2 text-on-surface-variant" aria-label="Tutup menu">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 overflow-y-auto px-6 flex flex-col gap-1.5">
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-4 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#6F1D33] text-white shadow-sm' : 'text-on-surface-variant hover:bg-surface-variant' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('admin.dashboard') ? 'text-white' : '' }}">grid_view</span>
                <span class="font-label-md text-[13px] {{ request()->routeIs('admin.dashboard') ? 'font-semibold' : 'font-medium' }}">Dashboard</span>
            </a>
            
            <!-- Client -->
            <a href="{{ route('admin.clients') }}" class="flex items-center gap-4 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('admin.clients*') ? 'bg-[#6F1D33] text-white shadow-sm' : 'text-on-surface-variant hover:bg-surface-variant' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('admin.clients*') ? 'text-white' : '' }}">groups</span>
                <span class="font-label-md text-[13px] {{ request()->routeIs('admin.clients*') ? 'font-semibold' : 'font-medium' }}">Laporan Klien</span>
            </a>
            
            <!-- Direktori Vendor -->
            <a href="{{ route('admin.vendors') }}" class="flex items-center gap-4 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('admin.vendors*') ? 'bg-[#6F1D33] text-white shadow-sm' : 'text-on-surface-variant hover:bg-surface-variant' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('admin.vendors*') ? 'text-white' : '' }}">store</span>
                <span class="font-label-md text-[13px] {{ request()->routeIs('admin.vendors*') ? 'font-semibold' : 'font-medium' }}">Direktori Vendor</span>
            </a>
            
            <!-- Laporan Keuangan -->
            <a href="{{ route('admin.finance') }}" class="flex items-center gap-4 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('admin.finance', 'admin.bookings*') ? 'bg-[#6F1D33] text-white shadow-sm' : 'text-on-surface-variant hover:bg-surface-variant' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('admin.finance', 'admin.bookings*') ? 'text-white' : '' }}">account_balance_wallet</span>
                <span class="font-label-md text-[13px] {{ request()->routeIs('admin.finance', 'admin.bookings*') ? 'font-semibold' : 'font-medium' }}">Laporan Keuangan</span>
            </a>

            <!-- Pencairan Vendor -->
            <a href="{{ route('admin.payouts') }}" class="flex items-center gap-4 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('admin.payouts*') ? 'bg-[#6F1D33] text-white shadow-sm' : 'text-on-surface-variant hover:bg-surface-variant' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('admin.payouts*') ? 'text-white' : '' }}">payments</span>
                <span class="font-label-md text-[13px] {{ request()->routeIs('admin.payouts*') ? 'font-semibold' : 'font-medium' }}">Pencairan Vendor</span>
            </a>
            
            <!-- Paket Pernikahan -->
            <a href="{{ route('admin.packages') }}" class="flex items-center gap-4 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('admin.packages') ? 'bg-[#6F1D33] text-white shadow-sm' : 'text-on-surface-variant hover:bg-surface-variant' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('admin.packages') ? 'text-white' : '' }}">style</span>
                <span class="font-label-md text-[13px] {{ request()->routeIs('admin.packages') ? 'font-semibold' : 'font-medium' }}">Paket Pernikahan</span>
            </a>
            
            <!-- Pesan Support -->
            <a href="{{ route('admin.chat.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('admin.chat*') ? 'bg-[#6F1D33] text-white shadow-sm' : 'text-on-surface-variant hover:bg-surface-variant' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('admin.chat*') ? 'text-white' : '' }}">forum</span>
                <span class="font-label-md text-[13px] {{ request()->routeIs('admin.chat*') ? 'font-semibold' : 'font-medium' }}">Pesan Support</span>
            </a>

            <!-- Promo -->
            <a href="{{ route('admin.promos') }}" class="flex items-center gap-4 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('admin.promos*') ? 'bg-[#6F1D33] text-white shadow-sm' : 'text-on-surface-variant hover:bg-surface-variant' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('admin.promos*') ? 'text-white' : '' }}">sell</span>
                <span class="font-label-md text-[13px] {{ request()->routeIs('admin.promos*') ? 'font-semibold' : 'font-medium' }}">Promo</span>
            </a>

            <!-- Kategori -->
            <a href="{{ route('admin.categories') }}" class="flex items-center gap-4 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('admin.categories*') ? 'bg-[#6F1D33] text-white shadow-sm' : 'text-on-surface-variant hover:bg-surface-variant' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('admin.categories*') ? 'text-white' : '' }}">category</span>
                <span class="font-label-md text-[13px] {{ request()->routeIs('admin.categories*') ? 'font-semibold' : 'font-medium' }}">Kategori</span>
            </a>

            <!-- Pengaturan -->
            <a href="{{ route('admin.settings.general') }}" class="flex items-center gap-4 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-[#6F1D33] text-white shadow-sm' : 'text-on-surface-variant hover:bg-surface-variant' }}">
                <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('admin.settings.*') ? 'text-white' : '' }}">settings</span>
                <span class="font-label-md text-[13px] {{ request()->routeIs('admin.settings.*') ? 'font-semibold' : 'font-medium' }}">Pengaturan</span>
            </a>
        </nav>

        <!-- Bottom Actions -->
        <div class="px-6 py-6 border-t border-border-subtle shrink-0 flex flex-col gap-5">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 font-label-md text-[13px] font-semibold text-[#544244] hover:text-[#93000A] transition-colors">
                    <span class="material-symbols-outlined text-[20px]">logout</span>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 min-w-0 lg:ml-[260px] flex flex-col min-h-screen">
        
        <!-- Top Navbar -->
        <header class="h-16 lg:h-[72px] bg-[#fbf9f9] border-b border-border-subtle flex items-center justify-between gap-3 px-4 lg:px-10 sticky top-0 z-20">
            <button type="button" @click="nav = true" class="lg:hidden p-2 -ml-2 text-on-surface" aria-label="Buka menu" aria-controls="admin-nav" :aria-expanded="nav">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <!-- Left Actions (Search) -->
            <div class="flex-1 min-w-0 flex items-center">
                <form method="GET" action="{{ route('admin.settings.users') }}" class="relative w-full max-w-[320px]">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
                    <input type="search" name="q" value="{{ request()->routeIs('admin.settings.users') ? request('q') : '' }}" placeholder="Cari user (nama/email)..." aria-label="Cari user" class="w-full pl-11 pr-4 py-2 rounded-full bg-surface-white border border-border-subtle focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-[13px] transition-colors text-on-surface placeholder-on-surface-variant/70">
                </form>
            </div>

            <!-- Right Actions -->
            <div class="shrink-0 flex items-center justify-end gap-2 lg:gap-4">
                @include('partials.notification-bell', ['variant' => 'admin'])
                <a href="{{ url('/') }}" target="_blank" class="hidden sm:inline text-[13px] text-on-surface-variant hover:text-[#470519]">Lihat situs</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-on-surface hover:text-[#470519] transition-colors p-2 rounded-full hover:bg-surface-variant flex items-center gap-1 text-[13px]">
                        <span class="material-symbols-outlined text-[22px]">logout</span><span class="hidden sm:inline">Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 p-4 sm:p-6 lg:p-10 flex flex-col bg-surface-white">
            <div class="flex-1">
                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>
