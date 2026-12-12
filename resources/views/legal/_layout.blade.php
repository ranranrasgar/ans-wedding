{{-- Kerangka halaman legal. Param: $title, $intro; isi lewat @section('legal') --}}
@extends('layouts.main')

@section('content')
@php $site = \App\Models\Setting::allValues(); @endphp
<div class="bg-surface pb-xl">
    <section class="max-w-3xl mx-auto px-margin-mobile md:px-gutter pt-12 md:pt-16 pb-8">
        <p class="font-title-caps text-title-caps text-secondary uppercase tracking-[0.1em] mb-3">{{ $site['site_name'] }}</p>
        <h1 class="font-display-lg text-[36px] md:text-[48px] text-primary mb-4 leading-tight">{{ $title }}</h1>
        <p class="font-body-sm text-body-sm text-on-surface-variant">Terakhir diperbarui: {{ $updatedAt ?? '12 Desember 2026' }}</p>
        <p class="font-body-md text-body-md text-on-surface-variant mt-6">{{ $intro }}</p>
        <nav class="mt-6 flex gap-4 font-label-md text-label-md">
            <a href="{{ route('terms') }}" class="{{ request()->routeIs('terms') ? 'text-primary underline' : 'text-on-surface-variant hover:text-primary' }}">Syarat &amp; Ketentuan</a>
            <a href="{{ route('privacy') }}" class="{{ request()->routeIs('privacy') ? 'text-primary underline' : 'text-on-surface-variant hover:text-primary' }}">Kebijakan Privasi</a>
        </nav>
    </section>

    <article class="legal max-w-3xl mx-auto px-margin-mobile md:px-gutter font-body-md text-body-md text-on-surface-variant leading-relaxed space-y-8">
        @yield('legal')

        <section>
            <h2>Hubungi Kami</h2>
            <p>Pertanyaan tentang halaman ini dapat disampaikan ke tim {{ $site['site_name'] }}
                @if($site['contact_email']) melalui email <a href="mailto:{{ $site['contact_email'] }}">{{ $site['contact_email'] }}</a>@endif
                @if($site['contact_phone']){{ $site['contact_email'] ? ' atau' : ' melalui' }} telepon/WhatsApp {{ $site['contact_phone'] }}@endif.
            </p>
        </section>
    </article>
</div>
@endsection
