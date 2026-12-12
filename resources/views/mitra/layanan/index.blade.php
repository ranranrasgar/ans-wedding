@extends('layouts.main')

@section('content')
<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop">
    @include('mitra._nav')

    <div class="flex justify-between items-center mb-lg">
        <h2 class="font-headline-md text-headline-md text-on-surface">Layanan Saya ({{ $services->count() }})</h2>
        <a href="{{ url('/mitra/layanan/create') }}" class="bg-primary text-on-primary font-label-md text-label-md px-6 py-3 rounded-full hover:bg-primary-container transition-colors">+ Tambah Layanan</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($services as $service)
        <div class="bg-surface-white border border-border-subtle rounded-[16px] overflow-hidden flex flex-col {{ $service->status === 'inactive' ? 'opacity-60' : '' }}">
            <div class="aspect-[4/3] bg-surface-container-high overflow-hidden">
                @if($image = $service->media->sortBy('sort_order')->first())
                <img src="{{ $image->url }}" alt="{{ $service->name }}" class="w-full h-full object-cover">
                @endif
            </div>
            <div class="p-5 flex flex-col grow">
                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">{{ $service->category?->name }}</p>
                <h3 class="font-headline-md text-headline-md text-on-surface mb-1 line-clamp-2">{{ $service->name }}</h3>
                <p class="font-label-md text-label-md text-primary mb-4">
                    Rp {{ number_format($service->price, 0, ',', '.') }}@if($service->unit)<span class="text-on-surface-variant font-normal"> / {{ $service->unit }}</span>@endif
                </p>
                <div class="mt-auto flex justify-between items-center gap-3">
                    <span class="px-3 py-1 rounded-full font-label-sm text-label-sm {{ $service->status === 'active' ? 'bg-secondary-fixed/40' : 'bg-surface-variant' }}">{{ $service->status === 'active' ? 'Aktif' : 'Nonaktif' }}</span>
                    <div class="flex items-center gap-3">
                        <a href="{{ url('/mitra/layanan/' . $service->id . '/edit') }}" class="font-label-md text-label-md text-primary hover:underline">Ubah</a>
                        <form method="POST" action="{{ url('/mitra/layanan/' . $service->id) }}" onsubmit="return confirm('Hapus layanan {{ addslashes($service->name) }} beserta medianya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-label-md text-label-md text-rose-700 hover:underline">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <p class="col-span-full font-body-md text-body-md text-on-surface-variant">Belum ada layanan. Tambahkan layanan pertama Anda.</p>
        @endforelse
    </div>
</div>
@endsection
