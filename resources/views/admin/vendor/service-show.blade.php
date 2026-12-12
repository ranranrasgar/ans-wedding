@extends('layouts.admin')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $priceTypes = ['fixed' => 'Harga Tetap', 'starting_from' => 'Mulai Dari', 'hourly' => 'Per Jam'];
    $isComponent = $service->status === 'inactive' && (int) $service->price === 0;
    $mediaItems = $service->media->sortBy('sort_order')->values();
    $galleryJson = $mediaItems->map(fn ($m) => [
        'url' => $m->url,
        'thumb' => $m->thumbnail_url ?: ($m->media_type === 'video' ? null : $m->url),
        'type' => $m->media_type ?: 'image',
        'alt' => $m->alt_text ?: $service->name,
    ])->values();
@endphp

<div x-data='{
    items: @json($galleryJson),
    active: 0,
    lightbox: false,
    prev() { if (this.items.length) this.active = (this.active - 1 + this.items.length) % this.items.length; },
    next() { if (this.items.length) this.active = (this.active + 1) % this.items.length; }
}' @keydown.escape.window="lightbox = false" @keydown.arrow-left.window="if (lightbox) prev()" @keydown.arrow-right.window="if (lightbox) next()">

    <div class="flex flex-wrap items-center gap-2 text-[13px] text-on-surface-variant mb-3">
        <a href="{{ route('admin.vendors') }}" class="hover:text-[#6F1D33]">Direktori Vendor</a>
        <span>/</span>
        <a href="{{ route('admin.vendors.show', $vendor->id) }}" class="hover:text-[#6F1D33]">{{ $vendor->name }}</a>
        <span>/</span>
        <span class="text-[#470519] font-medium truncate">{{ $service->name }}</span>
    </div>

    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1.5">
                @if($service->category)
                    @include('admin._badge', ['text' => $service->category->name, 'tone' => 'muted'])
                @endif
                @include('admin._badge', [
                    'text' => $isComponent ? 'Komponen Paket' : ($service->status === 'active' ? 'Aktif' : 'Nonaktif'),
                    'tone' => $service->status === 'active' ? 'ok' : 'muted',
                ])
            </div>
            <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519]">{{ $service->name }}</h2>
            <p class="text-[13px] text-on-surface-variant mt-0.5">
                Vendor: <a href="{{ route('admin.vendors.show', $vendor->id) }}" class="font-semibold text-[#6F1D33] hover:underline">{{ $vendor->name }}</a>
                @if($vendor->city) · {{ $vendor->city }}@endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.vendors.show', $vendor->id) }}" class="px-4 py-2 rounded-full border border-border-subtle bg-surface-white text-[12px] font-semibold hover:border-[#6F1D33] transition-colors">
                &larr; Kembali ke Profil Vendor
            </a>
            @if($service->status === 'active')
                <a href="{{ url('/layanan/' . $service->slug) }}" target="_blank" class="px-4 py-2 rounded-full bg-[#470519] text-white text-[12px] font-semibold hover:bg-[#6F1D33] transition-colors">
                    Lihat di Halaman Publik &rarr;
                </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Kolom Utama: Galeri, Deskripsi, Paket Terkait & Ulasan -->
        <div class="xl:col-span-2 space-y-6">
            <!-- Galeri Foto / Media Produk -->
            <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519]">Galeri Media &amp; Brosur ({{ $mediaItems->count() }})</h3>
                    <span class="text-[11px] text-on-surface-variant" x-show="items.length > 0">Klik gambar untuk perbesar</span>
                </div>

                @if($mediaItems->isEmpty())
                    <div class="h-56 rounded-xl bg-surface-container-high border border-border-subtle flex items-center justify-center text-outline">
                        <div class="text-center">
                            <span class="material-symbols-outlined text-[40px]">photo_camera</span>
                            <p class="text-[12px] mt-1">Belum ada media diunggah untuk layanan ini.</p>
                        </div>
                    </div>
                @else
                    <div class="relative rounded-xl overflow-hidden border border-border-subtle bg-[#fbf9f9] aspect-[16/10] flex items-center justify-center group">
                        <template x-if="items[active] && items[active].type === 'video'">
                            <video :src="items[active].url" controls class="w-full h-full object-contain bg-black"></video>
                        </template>
                        <template x-if="items[active] && items[active].type !== 'video'">
                            <img :src="items[active].url" :alt="items[active].alt"
                                 @click="lightbox = true"
                                 class="w-full h-full object-contain cursor-zoom-in transition-transform duration-300 group-hover:scale-[1.01]">
                        </template>

                        <button type="button" x-show="items.length > 1" @click="prev()" aria-label="Media sebelumnya"
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/60 text-white flex items-center justify-center hover:bg-black/80 transition-colors cursor-pointer">
                            <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                        </button>
                        <button type="button" x-show="items.length > 1" @click="next()" aria-label="Media berikutnya"
                                class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/60 text-white flex items-center justify-center hover:bg-black/80 transition-colors cursor-pointer">
                            <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                        </button>
                        <button type="button" x-show="items[active] && items[active].type !== 'video'" @click="lightbox = true"
                                class="absolute bottom-3 right-3 px-3 py-1.5 rounded-full bg-black/70 text-white text-[11px] font-medium inline-flex items-center gap-1 hover:bg-black/90 cursor-pointer">
                            <span class="material-symbols-outlined text-[15px]">zoom_in</span> Perbesar
                        </button>
                    </div>

                    @if($mediaItems->count() > 1)
                        <div class="flex flex-wrap gap-2.5 mt-3">
                            @foreach($mediaItems as $idx => $m)
                                @php $tUrl = $m->thumbnail_url ?: ($m->media_type === 'video' ? null : $m->url); @endphp
                                <button type="button" @click="active = {{ $idx }}"
                                        class="w-20 h-16 rounded-lg overflow-hidden border-2 transition-all shrink-0 cursor-pointer bg-surface-container-high"
                                        :class="active === {{ $idx }} ? 'border-[#6F1D33] ring-2 ring-[#6F1D33]/20' : 'border-border-subtle opacity-75 hover:opacity-100'">
                                    @include('partials.photo', ['src' => $tUrl, 'alt' => $m->alt_text ?: $service->name, 'class' => 'w-full h-full object-cover'])
                                </button>
                            @endforeach
                        </div>
                    @endif
                @endif
            </section>

            <!-- Rincian Lengkap / Menu -->
            <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
                <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] border-b border-border-subtle pb-3 mb-4">Deskripsi &amp; Rincian Layanan</h3>
                @if($service->short_description)
                    <p class="text-[13px] font-medium text-on-surface bg-surface/60 border border-border-subtle rounded-xl p-3.5 mb-4">
                        {{ $service->short_description }}
                    </p>
                @endif
                <div class="text-[13px] leading-relaxed text-on-surface-variant whitespace-pre-line">
                    {{ $service->description ?: ($service->short_description ?: 'Belum ada deskripsi rinci.') }}
                </div>
            </section>

            <!-- Daftar Ulasan Khusus Layanan Ini -->
            <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border-subtle pb-3 mb-4">
                    <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519]">Ulasan Pelanggan Layanan Ini ({{ $reviewCount }})</h3>
                    @if($reviewCount > 0)
                        @include('partials.stars', ['rating' => $reviewAverage, 'count' => $reviewCount])
                    @endif
                </div>

                @if($reviewCount > 0)
                    <div class="grid grid-cols-5 gap-2 mb-5 p-3.5 rounded-xl bg-surface/50 border border-border-subtle text-center text-[11px]">
                        @foreach([5, 4, 3, 2, 1] as $star)
                            <div>
                                <p class="font-bold text-[#470519]">{{ $star }} ★</p>
                                <p class="text-on-surface-variant">{{ (int) ($ratingCounts[$star] ?? 0) }} ulasan</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($reviews->isEmpty())
                    <p class="text-[13px] text-on-surface-variant">Belum ada ulasan untuk layanan ini.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($reviews as $review)
                            <div class="bg-surface-variant/30 rounded-xl p-4 border border-border-subtle">
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="text-secondary text-[15px] tracking-wider" aria-label="{{ $review->rating }} dari 5">
                                        {{ str_repeat('★', $review->rating) }}<span class="text-outline-variant">{{ str_repeat('★', 5 - $review->rating) }}</span>
                                    </span>
                                    @if($review->status !== 'published')
                                        @include('admin._badge', ['text' => $review->status, 'tone' => 'muted'])
                                    @endif
                                </div>
                                @if($review->comment)
                                    <p class="text-[12px] text-on-surface italic mb-3">"{{ $review->comment }}"</p>
                                @endif
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-surface-variant flex items-center justify-center text-[11px] font-semibold text-on-surface-variant">
                                        {{ mb_substr($review->user?->full_name ?? 'C', 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[12px] font-semibold text-on-surface truncate">{{ $review->user?->full_name ?? 'Customer' }}</p>
                                        <p class="text-[10px] text-on-surface-variant">{{ $review->is_verified ? 'Booking terverifikasi · ' : '' }}{{ $review->created_at->translatedFormat('d M Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($reviews->hasPages())
                        <div class="mt-5 pt-4 border-t border-border-subtle">
                            {{ $reviews->links() }}
                        </div>
                    @endif
                @endif
            </section>
        </div>

        <!-- Sidebar Informasi Harga & Paket -->
        <aside class="space-y-6">
            <section class="bg-surface-white border border-border-subtle rounded-2xl p-6 space-y-4">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-on-surface-variant">Harga &amp; Ketentuan</p>
                    @if($isComponent)
                        <p class="text-[22px] font-bold text-[#470519] mt-1">Termasuk dalam Paket</p>
                        <p class="text-[12px] text-on-surface-variant mt-1">Layanan ini merupakan komponen di dalam paket all-in vendor dan tidak dijual terpisah.</p>
                    @else
                        <p class="text-[24px] font-bold text-[#6F1D33] mt-1">
                            {{ $service->price_type === 'starting_from' ? 'Mulai ' : '' }}{{ $rp($service->price) }}
                            @if($service->unit)<span class="text-[14px] font-normal text-on-surface-variant">/ {{ $service->unit }}</span>@endif
                        </p>
                    @endif
                </div>

                <dl class="space-y-2.5 text-[13px] pt-3 border-t border-border-subtle">
                    <div class="flex justify-between gap-3">
                        <dt class="text-on-surface-variant">Kategori</dt>
                        <dd class="font-medium text-right">{{ $service->category?->name ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-on-surface-variant">Tipe Harga</dt>
                        <dd class="font-medium text-right">{{ $priceTypes[$service->price_type] ?? $service->price_type }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-on-surface-variant">Satuan</dt>
                        <dd class="font-medium text-right">{{ $service->unit ?: '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-on-surface-variant">Rating</dt>
                        <dd class="font-medium text-right">{{ number_format($reviewAverage, 1) }} / 5.0 ({{ $reviewCount }} ulasan)</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-on-surface-variant">Slug</dt>
                        <dd class="font-mono text-[11px] text-on-surface-variant truncate max-w-[170px]" title="{{ $service->slug }}">{{ $service->slug }}</dd>
                    </div>
                </dl>
            </section>

            <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
                <h3 class="font-['Playfair_Display'] text-[16px] font-bold text-[#470519] mb-3">Digunakan di Paket ({{ $packages->count() }})</h3>
                @forelse($packages as $pkg)
                    <a href="{{ url('/paket/' . $pkg->slug) }}" target="_blank" class="block p-3 rounded-xl border border-border-subtle hover:border-[#6F1D33] transition-colors mb-2.5 last:mb-0">
                        <p class="text-[13px] font-semibold text-on-surface">{{ $pkg->name }}</p>
                        <p class="text-[12px] text-[#6F1D33] font-bold mt-0.5">Mulai {{ $rp($pkg->base_price) }}</p>
                    </a>
                @empty
                    <p class="text-[12px] text-on-surface-variant">Layanan satuan ini dipesan terpisah / di Bangun Pernikahanmu.</p>
                @endforelse
            </section>
        </aside>
    </div>

    <!-- Modal Lightbox Fullscreen untuk membaca brosur / foto tajam -->
    <div x-show="lightbox" x-cloak @click.self="lightbox = false"
         class="fixed inset-0 z-50 bg-black/85 flex items-center justify-center p-4">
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
