@extends('layouts.main')

@section('content')
<div class="max-w-2xl mx-auto px-6 py-24 text-center space-y-5">
    <span class="material-symbols-outlined text-5xl text-primary">lock</span>
    <h1 class="font-display-lg text-3xl text-primary">Undangan Digital Belum Diaktifkan</h1>
    <p class="font-body-md text-on-surface-variant">
        Subdomain <strong class="font-mono">{{ $invitation->subdomain }}.{{ config('app.base_domain') }}</strong> sedang dalam mode draft atau menunggu aktivasi oleh pemilik undangan.
    </p>
    <p class="text-xs text-on-surface-variant">{{ $accessStatus['reason'] ?? '' }}</p>
    <div class="pt-4">
        <a href="{{ url('/') }}" class="inline-block bg-primary text-on-primary px-6 py-3 rounded-full text-sm font-semibold">Kembali ke Beranda</a>
    </div>
</div>
@endsection
