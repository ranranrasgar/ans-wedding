@extends('layouts.admin')

@section('content')
<!-- Page Header -->
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
    <div>
        <h2 class="font-display-lg text-[32px] text-on-surface font-bold mb-2 font-['Playfair_Display']">@yield('settings_title')</h2>
        <p class="font-body-sm text-[14px] text-on-surface-variant">@yield('settings_subtitle')</p>
    </div>
    <div>
        @yield('settings_actions')
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-8">
    <!-- Left Navigation -->
    <div class="md:col-span-1 flex flex-col gap-2">
        <a href="{{ route('admin.settings.general') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg border {{ request()->routeIs('admin.settings.general') ? 'bg-surface-white border-border-subtle shadow-sm font-semibold text-on-surface' : 'border-transparent text-on-surface-variant hover:bg-surface-variant' }} transition-colors">
            <span class="material-symbols-outlined text-[20px]">branding_watermark</span>
            <span class="font-label-sm text-[13px]">Profil Aplikasi</span>
        </a>

        <a href="{{ route('admin.settings.content') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg border {{ request()->routeIs('admin.settings.content*') ? 'bg-surface-white border-border-subtle shadow-sm font-semibold text-on-surface' : 'border-transparent text-on-surface-variant hover:bg-surface-variant' }} transition-colors">
            <span class="material-symbols-outlined text-[20px]">edit_document</span>
            <span class="font-label-sm text-[13px]">Konten &amp; Halaman Statis</span>
        </a>

        <a href="{{ route('admin.settings.users') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg border {{ request()->routeIs('admin.settings.users') ? 'bg-surface-white border-border-subtle shadow-sm font-semibold text-on-surface' : 'border-transparent text-on-surface-variant hover:bg-surface-variant' }} transition-colors">
            <span class="material-symbols-outlined text-[20px]">manage_accounts</span>
            <span class="font-label-sm text-[13px]">Manajemen User</span>
        </a>

        <a href="{{ route('admin.settings.notifications') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg border {{ request()->routeIs('admin.settings.notifications*') ? 'bg-surface-white border-border-subtle shadow-sm font-semibold text-on-surface' : 'border-transparent text-on-surface-variant hover:bg-surface-variant' }} transition-colors">
            <span class="material-symbols-outlined text-[20px]">notifications_active</span>
            <span class="font-label-sm text-[13px]">Log Notifikasi WA &amp; Email</span>
        </a>
    </div>

    <!-- Right Content -->
    <div class="md:col-span-3">
        @yield('settings_content')
    </div>
</div>
@endsection
