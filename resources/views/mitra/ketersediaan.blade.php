@extends('layouts.main')

@section('content')
@php $input = 'bg-surface-white border border-border-subtle rounded px-md py-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary font-body-md text-body-md'; @endphp
<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop">
    @include('mitra._nav')

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
        <form method="POST" action="{{ url('/mitra/ketersediaan') }}" class="lg:col-span-4 bg-surface-white border border-border-subtle rounded-[16px] p-lg space-y-md">
            @csrf
            <h2 class="font-headline-md text-headline-md text-primary">Tutup Tanggal</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Customer tidak bisa membuat booking dengan Anda pada tanggal yang ditutup.</p>
            <div>
                <label for="date" class="font-label-md text-label-md mb-xs block">Tanggal</label>
                <input id="date" name="date" type="date" min="{{ now()->toDateString() }}" value="{{ old('date') }}" required class="{{ $input }} w-full"/>
                <x-input-error :messages="$errors->get('date')" class="mt-1" />
            </div>
            <div>
                <label for="notes" class="font-label-md text-label-md mb-xs block">Keterangan (Opsional)</label>
                <input id="notes" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Sudah penuh" class="{{ $input }} w-full"/>
            </div>
            <button type="submit" class="w-full bg-primary text-on-primary font-label-md text-label-md py-3 rounded-full hover:opacity-90">Tutup Tanggal</button>
        </form>

        <section class="lg:col-span-8 bg-surface-white border border-border-subtle rounded-[16px] p-lg">
            <h2 class="font-headline-md text-headline-md text-primary mb-md">Tanggal Tidak Tersedia</h2>
            @forelse($dates as $date)
            <div class="flex justify-between items-center gap-4 py-3 border-b border-border-subtle last:border-0">
                <div>
                    <p class="font-label-md text-label-md text-on-surface">{{ \Illuminate\Support\Carbon::parse($date->date)->translatedFormat('l, d F Y') }}</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $date->status === 'booked' ? 'Sudah dipesan' : 'Ditutup' }}@if($date->notes) · {{ $date->notes }}@endif</p>
                </div>
                <form method="POST" action="{{ url('/mitra/ketersediaan/' . $date->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="font-label-md text-label-md text-primary hover:underline">Buka kembali</button>
                </form>
            </div>
            @empty
            <p class="font-body-md text-body-md text-on-surface-variant">Semua tanggal masih terbuka.</p>
            @endforelse
        </section>
    </div>
</div>
@endsection
