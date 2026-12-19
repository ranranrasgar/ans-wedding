@extends('layouts.main')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $mediaItems = $service->media->sortBy('sort_order')->values();
    $galleryJson = $mediaItems->map(fn ($m) => [
        'url' => $m->url,
        'type' => $m->media_type ?: 'image',
        'alt' => $m->alt_text ?: $service->name,
    ])->values();
@endphp

<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter pb-section-desktop pt-lg"
     x-data='{
        items: @json($galleryJson),
        active: 0,
        lightbox: false,
        prev() { if (this.items.length) this.active = (this.active - 1 + this.items.length) % this.items.length; },
        next() { if (this.items.length) this.active = (this.active + 1) % this.items.length; }
     }'
     @keydown.escape.window="lightbox = false"
     @keydown.arrow-left.window="if (lightbox) prev()"
     @keydown.arrow-right.window="if (lightbox) next()">

    <!-- Breadcrumbs -->
    <div class="flex flex-wrap items-center gap-2 mb-md text-on-surface-variant font-body-sm text-body-sm">
        <a class="hover:text-primary transition-colors" href="{{ url('/vendor/' . $vendor->slug) }}">{{ $vendor->name }}</a>
        @if($service->category)
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        <a class="hover:text-primary transition-colors" href="{{ url('/kategori/' . $service->category->slug) }}">{{ $service->category->name }}</a>
        @endif
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        <span class="text-primary font-medium">{{ $service->name }}</span>
    </div>

    <div class="flex flex-col lg:flex-row gap-xl">
        <div class="flex-1 min-w-0 space-y-8">
            <!-- Galeri Media & Brosur -->
            <div class="bg-surface-white rounded-[16px] border border-border-subtle p-4">
                @if($mediaItems->isEmpty())
                    <div class="aspect-[16/9] rounded-[12px] overflow-hidden">
                        @include('partials.photo', ['src' => null, 'alt' => $service->name, 'class' => 'w-full h-full object-cover'])
                    </div>
                @else
                    <div class="relative rounded-[12px] overflow-hidden bg-surface aspect-[16/10] flex items-center justify-center group">
                        <template x-if="items[active] && items[active].type === 'video'">
                            <video :src="items[active].url" controls class="w-full h-full object-contain bg-black"></video>
                        </template>
                        <template x-if="items[active] && items[active].type !== 'video'">
                            <img :src="items[active].url" :alt="items[active].alt"
                                 @click="lightbox = true"
                                 class="w-full h-full object-contain cursor-zoom-in">
                        </template>

                        <button type="button" x-show="items.length > 1" @click="prev()" aria-label="Foto sebelumnya"
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/60 text-white flex items-center justify-center hover:bg-black/80 cursor-pointer">
                            <span class="material-symbols-outlined">chevron_left</span>
                        </button>
                        <button type="button" x-show="items.length > 1" @click="next()" aria-label="Foto berikutnya"
                                class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/60 text-white flex items-center justify-center hover:bg-black/80 cursor-pointer">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </button>
                    </div>

                    @if($mediaItems->count() > 1)
                        <div class="flex flex-wrap gap-2.5 mt-3">
                            @foreach($mediaItems as $idx => $m)
                                @php $tUrl = $m->thumbnail_url ?: ($m->media_type === 'video' ? null : $m->url); @endphp
                                <button type="button" @click="active = {{ $idx }}"
                                        class="w-20 h-16 rounded-lg overflow-hidden border-2 transition-all shrink-0 cursor-pointer bg-surface-container-high"
                                        :class="active === {{ $idx }} ? 'border-primary ring-2 ring-primary/20' : 'border-border-subtle opacity-75 hover:opacity-100'">
                                    @include('partials.photo', ['src' => $tUrl, 'alt' => $m->alt_text ?: $service->name, 'class' => 'w-full h-full object-cover'])
                                </button>
                            @endforeach
                        </div>
                    @endif
                @endif
            </div>

            <!-- Header & Deskripsi -->
            <div>
                <div class="flex flex-wrap items-center gap-3 mb-2">
                    @if($service->category)
                        <span class="bg-secondary-fixed/40 text-on-secondary-fixed px-3 py-1 rounded-full font-label-sm text-label-sm uppercase tracking-wider">{{ $service->category->name }}</span>
                    @endif
                    @if($reviewCount > 0)
                        @include('partials.stars', ['rating' => $reviewAverage, 'count' => $reviewCount])
                    @endif
                </div>
                <h1 class="font-headline-lg md:font-display-lg text-headline-lg md:text-display-lg text-primary mb-2">{{ $service->name }}</h1>
                <a href="{{ url('/vendor/' . $vendor->slug) }}" class="inline-flex items-center gap-2 font-body-md text-body-md text-on-surface-variant hover:text-primary mb-6">
                    <span class="material-symbols-outlined text-[18px]">storefront</span>
                    <span>{{ $vendor->name }}{{ $vendor->city ? ' · ' . $vendor->city : '' }}</span>
                </a>

                <section class="bg-surface-white rounded-[16px] border border-border-subtle p-6">
                    <h2 class="font-headline-md text-headline-md text-primary border-b border-border-subtle pb-3 mb-4">Rincian Layanan</h2>
                    <div class="font-body-md text-body-md text-text-variant whitespace-pre-line leading-relaxed">
                        {{ $service->description ?: ($service->short_description ?: 'Deskripsi layanan belum tersedia.') }}
                    </div>
                </section>
            </div>

            <!-- Ulasan Layanan -->
            <section>
                <h2 class="font-headline-lg text-headline-lg text-on-surface border-b border-border-subtle pb-4 mb-6">
                    Ulasan Pelanggan ({{ $reviewCount }})
                </h2>
                @if($reviews->isEmpty())
                    <p class="font-body-md text-body-md text-on-surface-variant">Belum ada ulasan untuk layanan ini.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($reviews as $review)
                            <div class="bg-surface-white rounded-[16px] p-5 border border-border-subtle">
                                <p class="text-secondary text-[16px] tracking-wider mb-2" aria-label="{{ $review->rating }} dari 5">
                                    {{ str_repeat('★', $review->rating) }}<span class="text-outline-variant">{{ str_repeat('★', 5 - $review->rating) }}</span>
                                </p>
                                @if($review->comment)
                                    <p class="font-body-sm text-body-sm text-on-surface italic mb-4">"{{ $review->comment }}"</p>
                                @endif
                                <p class="font-label-sm text-label-sm text-on-surface">{{ $review->user?->full_name ?? 'Customer' }}</p>
                                <p class="text-[11px] text-on-surface-variant">{{ $review->is_verified ? 'Booking terverifikasi · ' : '' }}{{ $review->created_at->translatedFormat('d M Y') }}</p>
                            </div>
                        @endforeach
                    </div>
                    @if($reviews->hasPages())
                        <div class="mt-6">{{ $reviews->links() }}</div>
                    @endif
                @endif
            </section>
        </div>

        <!-- Sidebar Aksi -->
        <div class="w-full lg:w-[360px] shrink-0">
            <div class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-6 sticky top-[100px] space-y-5">
                <div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mb-1">{{ $service->price_type === 'starting_from' ? 'Harga Mulai Dari' : 'Harga Layanan' }}</p>
                    <h2 class="font-headline-lg text-headline-lg text-primary">
                        {{ $rp($service->price) }}@if($service->unit)<span class="text-sm font-normal text-on-surface-variant"> / {{ $service->unit }}</span>@endif
                    </h2>
                </div>

                <div class="space-y-3">
                    @include('partials.availability-check', ['endpoint' => url('/vendor/' . $vendor->slug . '/ketersediaan')])
                    @if($service->category)
                        <a href="{{ url('/paket/custom/' . $service->category->slug) }}"
                           class="w-full bg-primary text-on-primary py-3 rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors flex justify-center items-center gap-2">
                            <span class="material-symbols-outlined text-[20px]">auto_awesome</span> Pilih di Bangun Pernikahanmu
                        </a>
                    @endif
                    @if($whatsappUrl)
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener"
                           class="w-full bg-transparent border border-outline-variant text-text-variant py-3 rounded-lg font-label-md text-label-md hover:border-secondary hover:text-secondary transition-colors flex justify-center items-center gap-2">
                            <span class="material-symbols-outlined text-[20px]">chat</span> Chat via WhatsApp
                        </a>
                    @endif
                </div>

                <div class="pt-4 border-t border-border-subtle flex items-start gap-3 text-on-surface-variant">
                    <span class="material-symbols-outlined text-[20px] mt-0.5">payments</span>
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface">Pembayaran</p>
                        <p class="font-body-sm text-body-sm">DP {{ \App\Models\Booking::DP_PERCENT }}% lewat Midtrans, pelunasan menyusul.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Lightbox Fullscreen -->
    <div x-show="lightbox" x-cloak @click.self="lightbox = false"
         class="fixed inset-0 z-[80] bg-black/85 flex items-center justify-center p-4">
        <button type="button" @click="lightbox = false" aria-label="Tutup pratinjau"
                class="fixed top-4 right-4 w-10 h-10 rounded-full bg-white/15 text-white hover:bg-white/30 flex items-center justify-center cursor-pointer">
            <span class="material-symbols-outlined">close</span>
        </button>
        <button type="button" x-show="items.length > 1" @click="prev()" aria-label="Sebelumnya"
                class="w-10 h-10 rounded-full bg-white/15 text-white hover:bg-white/30 flex items-center justify-center mr-3 cursor-pointer shrink-0">
            <span class="material-symbols-outlined">chevron_left</span>
        </button>
        <img :src="items[active] ? items[active].url : ''" :alt="items[active] ? items[active].alt : ''"
             class="max-h-[90vh] max-w-[85vw] object-contain rounded-lg shadow-2xl">
        <button type="button" x-show="items.length > 1" @click="next()" aria-label="Berikutnya"
                class="w-10 h-10 rounded-full bg-white/15 text-white hover:bg-white/30 flex items-center justify-center ml-3 cursor-pointer shrink-0">
            <span class="material-symbols-outlined">chevron_right</span>
        </button>
    </div>
</div>
@endsection
