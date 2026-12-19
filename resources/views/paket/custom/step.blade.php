@extends('layouts.main')

@section('content')
<div class="bg-surface-white pb-40 md:pb-24 lg:pb-xl pt-6 md:pt-16">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter">

        @include('components.paket-stepper', ['currentStep' => $steps->search(fn ($s) => $s->id === $category->id) + 1])

        <div class="flex flex-col lg:flex-row gap-8 lg:gap-10 items-start">

            <!-- Pilihan Layanan -->
            <div class="w-full lg:w-2/3">
                <h2 class="font-display-lg text-3xl md:text-[56px] text-primary mb-2 md:mb-4 leading-tight">Pilih {{ $category->name }}</h2>
                <p class="font-body-lg text-sm md:text-body-lg text-on-surface-variant max-w-2xl mb-6 md:mb-12">
                    {{ $category->description ?? 'Pilih layanan ' . $category->name . ' dari vendor mitra kami, atau lewati langkah ini.' }}
                </p>

                @php
                    $chosenList = $selection->get($category->id, collect());
                    $chosenIds = $chosenList->pluck('id')->all();
                    $selectedFlat = $selection->flatten(1);
                    $totalEstimate = $selectedFlat->sum('price');
                @endphp

                @if(session('status'))
                <div class="mb-4 rounded-xl border border-primary/20 bg-primary/5 px-4 py-3 text-xs md:text-sm text-primary font-medium flex flex-wrap items-center justify-between gap-2">
                    <span>{{ session('status') }} Anda dapat menambah layanan lain di kategori ini atau lanjut ke langkah berikutnya.</span>
                    <a href="{{ $nextUrl }}" class="font-semibold underline whitespace-nowrap">Lanjut sekarang &rarr;</a>
                </div>
                @endif

                @if($chosenList->isNotEmpty())
                <div class="mb-8 bg-surface-container-low rounded-2xl p-4 md:p-5 border border-primary/15">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                        <span class="font-label-md text-xs md:text-sm text-primary font-semibold">
                            Terpilih di {{ $category->name }} ({{ $chosenList->count() }} layanan)
                        </span>
                        <form method="POST" action="{{ url('/paket/custom/' . $category->slug) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-label-sm text-xs text-on-surface-variant hover:text-primary hover:underline">Hapus semua</button>
                        </form>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($chosenList as $chosenItem)
                        <form method="POST" action="{{ url('/paket/custom/' . $category->slug) }}" class="inline-flex items-center gap-2 rounded-full bg-surface-white border border-border-subtle pl-3.5 pr-2 py-1.5 text-xs">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="service_id" value="{{ $chosenItem->id }}">
                            <span class="font-medium text-on-surface">{{ $chosenItem->name }}</span>
                            <span class="text-on-surface-variant">· Rp {{ number_format($chosenItem->price, 0, ',', '.') }}</span>
                            <button type="submit" class="w-5 h-5 rounded-full hover:bg-primary/10 text-on-surface-variant hover:text-primary flex items-center justify-center" title="Hapus {{ $chosenItem->name }}">&times;</button>
                        </form>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($services as $service)
                    @php $isChosen = in_array($service->id, $chosenIds, true); @endphp
                    <div data-service-card class="bg-surface-white border {{ $isChosen ? 'border-primary ring-1 ring-primary/20' : 'border-border-subtle' }} rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(31,27,28,0.04)] flex flex-col">
                        <div class="h-44 sm:h-48 overflow-hidden bg-surface-dim">
                            @if($image = $service->media->sortBy('sort_order')->first())
                            <img src="{{ $image->url }}" alt="{{ $image->alt_text ?? $service->name }}" loading="lazy" onerror="this.closest('[data-service-card]')?.remove()" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="p-6 flex-1 flex flex-col">
                            <h3 class="font-headline-md text-headline-md text-primary mb-1">{{ $service->name }}</h3>
                            <a href="{{ url('/vendor/' . $service->vendor->slug) }}" class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary mb-2">{{ $service->vendor->name }} · {{ $service->vendor->city }}</a>
                            @if(($service->reviews_count ?? 0) > 0)
                            <div class="mb-2">
                                @include('partials.stars', ['rating' => $service->reviews_avg_rating, 'count' => $service->reviews_count])
                            </div>
                            @endif
                            <p class="font-body-sm text-body-sm text-on-surface-variant flex-1 mb-6">{{ $service->short_description }}</p>
                            <div class="flex justify-between items-end">
                                <div>
                                    <span class="font-label-sm text-label-sm text-on-surface-variant block mb-1">{{ $service->price_type === 'starting_from' ? 'Mulai dari' : 'Harga' }}</span>
                                    <span class="font-label-md text-label-md text-on-surface">Rp {{ number_format($service->price, 0, ',', '.') }}@if($service->unit)<span class="text-on-surface-variant"> / {{ $service->unit }}</span>@endif</span>
                                </div>
                                @if($isChosen)
                                <form method="POST" action="{{ url('/paket/custom/' . $category->slug) }}">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="service_id" value="{{ $service->id }}">
                                    <button type="submit" class="h-10 px-3.5 rounded-full bg-primary text-on-primary flex items-center gap-1.5 text-xs font-semibold hover:opacity-90 transition-opacity" title="Klik untuk hapus dari pilihan">
                                        <span class="material-symbols-outlined text-[18px]">check</span>
                                        <span>Terpilih</span>
                                    </button>
                                </form>
                                @else
                                <form method="POST" action="{{ url('/paket/custom/' . $category->slug) }}">
                                    @csrf
                                    <input type="hidden" name="service_id" value="{{ $service->id }}">
                                    <button type="submit" class="h-10 px-3.5 rounded-full border border-border-subtle flex items-center gap-1.5 text-xs font-semibold text-on-surface-variant hover:bg-primary hover:text-on-primary hover:border-primary transition-colors" title="Tambah layanan ini">
                                        <span class="material-symbols-outlined text-[18px]">add</span>
                                        <span>Pilih</span>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full py-12 text-center text-on-surface-variant">
                        <p>Belum ada layanan {{ $category->name }}. Silakan lanjut ke langkah berikutnya.</p>
                    </div>
                    @endforelse
                </div>

                @if($services->hasPages())
                <div class="mt-xl pt-8 border-t border-border-subtle">
                    {{ $services->links() }}
                </div>
                @endif
            </div>

            @include('components.paket-sidebar')

        </div>
    </div>

    <!-- Sticky Action Bar (Mobile) -->
    <div class="lg:hidden fixed bottom-[calc(58px+env(safe-area-inset-bottom))] md:bottom-0 inset-x-0 z-40 bg-surface-white/95 backdrop-blur border-t border-border-subtle px-4 py-3 shadow-[0_-4px_20px_rgba(0,0,0,0.06)]">
        <div class="max-w-container-max mx-auto flex items-center justify-between gap-4">
            <div>
                <p class="font-label-sm text-[11px] text-on-surface-variant">Estimasi ({{ $selectedFlat->count() }} layanan · {{ $selection->count() }}/{{ $steps->count() }} kategori)</p>
                <p class="font-headline-md text-base text-primary font-bold">Rp {{ number_format($totalEstimate, 0, ',', '.') }}</p>
            </div>
            <a href="{{ $nextUrl }}" class="bg-primary text-on-primary font-label-md text-sm px-6 py-3 rounded-full hover:bg-primary-container transition-colors whitespace-nowrap">
                Lanjut &rarr;
            </a>
        </div>
    </div>
</div>
@endsection
