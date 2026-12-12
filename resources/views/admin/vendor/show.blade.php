@extends('layouts.admin')

@section('content')
@php
    $verifyTone = ['verified' => 'ok', 'pending' => 'warn', 'rejected' => 'bad'];
    $statusTone = ['active' => 'ok', 'suspended' => 'bad'];
    $btn = 'px-4 py-2 rounded-full text-[12px] font-semibold border transition-colors';
    $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $isPackageComponent = fn ($service) => $service->status === 'inactive' && (int) $service->price === 0;
    $standaloneServices = $vendor->services->reject($isPackageComponent)->values();
    $packageComponents = $vendor->services->filter($isPackageComponent)->values();
    $activeServices = $standaloneServices->where('status', 'active')->count();
    $activePackages = $vendor->packages->where('status', 'active')->count();
    $activePortfolios = $vendor->portfolios->where('status', 'active')->count();
@endphp

<a href="{{ route('admin.vendors') }}" class="text-[13px] text-on-surface-variant hover:text-[#6F1D33]">&larr; Semua vendor</a>

<div class="mt-2 mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519]">{{ $vendor->name }}</h2>
        <p class="text-[13px] text-on-surface-variant">
            {{ $vendor->city }}{{ $vendor->province ? ', ' . $vendor->province : '' }} · terdaftar {{ $vendor->created_at->translatedFormat('d M Y') }}
        </p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        @include('admin._badge', ['text' => $verification[$vendor->verification_status] ?? $vendor->verification_status, 'tone' => $verifyTone[$vendor->verification_status] ?? 'muted'])
        @include('admin._badge', ['text' => $statuses[$vendor->status] ?? $vendor->status, 'tone' => $statusTone[$vendor->status] ?? 'muted'])
        <a href="{{ route('admin.vendors.pdf', $vendor->id) }}" target="_blank" class="px-3.5 py-1.5 rounded-full bg-[#470519] text-white text-[12px] font-semibold hover:bg-[#6F1D33] transition-colors">
            Cetak PDF Client
        </a>
        <a href="{{ route('admin.vendors.pdf', [$vendor->id, 'download' => 1]) }}" class="px-3.5 py-1.5 rounded-full border border-[#6F1D33]/40 text-[#6F1D33] text-[12px] font-semibold hover:bg-[#6F1D33] hover:text-white transition-colors">
            Unduh PDF
        </a>
        <a href="{{ route('admin.vendors.edit', $vendor->id) }}" class="px-3.5 py-1.5 rounded-full border border-border-subtle bg-surface-white text-on-surface text-[12px] font-semibold hover:border-[#6F1D33] transition-colors">
            Edit Vendor
        </a>
        <form method="POST" action="{{ route('admin.vendors.destroy', $vendor->id) }}" onsubmit="return confirm('Hapus vendor {{ addslashes($vendor->name) }} dari direktori?')">
            @csrf @method('DELETE')
            <button type="submit" class="px-3.5 py-1.5 rounded-full border border-red-200 bg-surface-white text-red-700 text-[12px] font-semibold hover:bg-red-50 transition-colors">
                Hapus
            </button>
        </form>
    </div>
</div>

@include('admin._flash')

<!-- Banner Sampul + Kartu Identitas Visual (setara halaman publik vendor) -->
<section class="bg-surface-white border border-border-subtle rounded-2xl overflow-hidden shadow-sm mb-6">
    <div class="relative w-full h-40 md:h-52 bg-gradient-to-br from-[#6F1D33]/85 to-[#C89D47]/60">
        @if($vendor->cover_url)
            <img src="{{ $vendor->cover_url }}" alt="Sampul {{ $vendor->name }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-end px-6 py-4">
                <span class="text-[11px] font-medium px-3 py-1 rounded-full bg-white/80 text-[#470519]">Belum ada foto sampul</span>
            </div>
        @endif
    </div>
    <div class="px-6 pb-6 pt-0 relative">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 -mt-10">
            <div class="flex flex-col sm:flex-row sm:items-end gap-4">
                <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-surface-white shadow-md shrink-0 bg-surface-variant flex items-center justify-center font-['Playfair_Display'] text-[#6F1D33] text-2xl font-bold">
                    @if($vendor->logo_url)
                        <img src="{{ $vendor->logo_url }}" alt="Logo {{ $vendor->name }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(mb_substr($vendor->name, 0, 2)) }}
                    @endif
                </div>
                <div class="pt-1 sm:pb-1">
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-[13px] text-on-surface-variant mt-2 sm:mt-0">
                        @if($vendor->city)
                            <span class="inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">location_on</span>
                                {{ $vendor->city }}{{ $vendor->province ? ', ' . $vendor->province : '' }}
                            </span>
                        @endif
                        @if($vendor->verification_status === 'verified')
                            <span class="inline-flex items-center gap-1 text-[#470519] font-medium">
                                <span class="material-symbols-outlined text-[16px] text-secondary icon-fill">verified</span>
                                Vendor Terverifikasi
                            </span>
                        @endif
                        @if($vendor->website_url)
                            <a href="{{ $vendor->website_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-[#6F1D33] hover:underline">
                                <span class="material-symbols-outlined text-[16px]">language</span> Situs web
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="bg-secondary-fixed/30 text-on-secondary-fixed px-4 py-2 rounded-full inline-flex items-center gap-2 text-[12px] font-semibold whitespace-nowrap self-start sm:self-end">
                @if($reviewCount > 0)
                    @include('partials.stars', ['rating' => $reviewAverage, 'count' => $reviewCount])
                @else
                    <span class="material-symbols-outlined text-secondary text-[16px] icon-fill">star</span>
                    <span class="font-normal text-on-surface-variant">Belum ada ulasan</span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-5 pt-4 border-t border-border-subtle text-[12px]">
            <div class="rounded-xl bg-surface px-3.5 py-2.5 border border-border-subtle">
                <p class="text-on-surface-variant">Layanan Satuan</p>
                <p class="text-[15px] font-bold text-[#470519] mt-0.5">{{ $standaloneServices->count() }} produk <span class="font-normal text-[11px] text-on-surface-variant">({{ $activeServices }} aktif)</span></p>
            </div>
            <div class="rounded-xl bg-surface px-3.5 py-2.5 border border-border-subtle">
                <p class="text-on-surface-variant">Paket Pernikahan</p>
                <p class="text-[15px] font-bold text-[#470519] mt-0.5">{{ $vendor->packages->count() }} paket <span class="font-normal text-[11px] text-on-surface-variant">({{ $activePackages }} aktif)</span></p>
            </div>
            <div class="rounded-xl bg-surface px-3.5 py-2.5 border border-border-subtle">
                <p class="text-on-surface-variant">Portofolio</p>
                <p class="text-[15px] font-bold text-[#470519] mt-0.5">{{ $vendor->portfolios->count() }} karya <span class="font-normal text-[11px] text-on-surface-variant">({{ $activePortfolios }} aktif)</span></p>
            </div>
            <div class="rounded-xl bg-surface px-3.5 py-2.5 border border-border-subtle">
                <p class="text-on-surface-variant">Ulasan Masuk</p>
                <p class="text-[15px] font-bold text-[#470519] mt-0.5">{{ $reviewCount }} ulasan</p>
            </div>
        </div>
    </div>
</section>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="xl:col-span-2 space-y-6">
        <!-- Tentang Vendor & Info Kontak -->
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] border-b border-border-subtle pb-3 mb-4">Tentang Vendor</h3>
            <p class="text-[13px] text-on-surface-variant mb-5 whitespace-pre-line">{{ $vendor->description ?: 'Vendor belum menuliskan deskripsi.' }}</p>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-[13px] pt-4 border-t border-border-subtle">
                <div><dt class="text-on-surface-variant text-[11px] uppercase tracking-wider">Pemilik Akun</dt><dd class="font-medium mt-0.5">{{ $vendor->user?->full_name ?? '-' }}</dd></div>
                <div><dt class="text-on-surface-variant text-[11px] uppercase tracking-wider">Email</dt><dd class="font-medium mt-0.5">{{ $vendor->email ?? $vendor->user?->email ?? '-' }}</dd></div>
                <div><dt class="text-on-surface-variant text-[11px] uppercase tracking-wider">Telepon / WhatsApp</dt><dd class="font-medium mt-0.5">{{ $vendor->phone ?? $vendor->user?->phone ?? '-' }}</dd></div>
                <div><dt class="text-on-surface-variant text-[11px] uppercase tracking-wider">Rating Rata-rata</dt><dd class="font-medium mt-0.5">{{ number_format($reviewAverage, 1) }} / 5.0 ({{ $reviewCount }} ulasan)</dd></div>
                @if($vendor->address)
                <div class="sm:col-span-2"><dt class="text-on-surface-variant text-[11px] uppercase tracking-wider">Alamat Lengkap</dt><dd class="font-medium mt-0.5">{{ $vendor->address }}</dd></div>
                @endif
            </dl>
        </section>

        <!-- Layanan & Harga Satuan (beserta thumbnail produk) -->
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border-subtle pb-3 mb-4">
                <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519]">Layanan &amp; Harga ({{ $standaloneServices->count() }})</h3>
                <span class="text-[12px] text-on-surface-variant">{{ $activeServices }} aktif dari {{ $standaloneServices->count() }} layanan satuan</span>
            </div>

            <div class="flex flex-col gap-4">
                @forelse($standaloneServices as $service)
                    @php
                        $sortedMedia = $service->media->sortBy('sort_order');
                        $primaryMedia = $sortedMedia->first();
                        $isPrimaryVideo = $primaryMedia?->media_type === 'video' && ! $primaryMedia?->thumbnail_url && filled($primaryMedia?->url);
                        $thumbSrc = $primaryMedia?->thumbnail_url ?: ($isPrimaryVideo ? null : $primaryMedia?->url);
                    @endphp
                    <a href="{{ route('admin.vendors.services.show', [$vendor->id, $service->id]) }}"
                       class="border border-border-subtle rounded-xl p-4 flex flex-col sm:flex-row gap-4 bg-surface/40 hover:border-[#6F1D33] hover:bg-surface-white hover:shadow-sm transition-all group cursor-pointer">
                        <div class="w-full sm:w-32 h-28 rounded-xl overflow-hidden shrink-0 border border-border-subtle relative bg-surface-container-high">
                            @if($isPrimaryVideo)
                                <video src="{{ $primaryMedia->url }}#t=0.5" class="w-full h-full object-cover" muted preload="metadata" playsinline></video>
                                <span class="absolute top-1.5 left-1.5 px-2 py-0.5 rounded-full bg-black/70 text-white text-[10px] font-medium">Video</span>
                            @else
                                @include('partials.photo', ['src' => $thumbSrc, 'alt' => $service->name, 'class' => 'w-full h-full object-cover transition-transform duration-300 group-hover:scale-105'])
                            @endif
                            @if($sortedMedia->count() > 1)
                                <span class="absolute bottom-1.5 right-1.5 px-2 py-0.5 rounded-full bg-black/70 text-white text-[10px] font-medium">+{{ $sortedMedia->count() - 1 }} media</span>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0 flex flex-col justify-between gap-2">
                            <div>
                                <div class="flex flex-wrap items-start justify-between gap-2 mb-1">
                                    <div class="flex flex-wrap items-center gap-2 min-w-0">
                                        <h4 class="font-semibold text-[15px] text-on-surface group-hover:text-[#6F1D33] transition-colors">{{ $service->name }}</h4>
                                        @include('admin._badge', [
                                            'text' => $service->status === 'active' ? 'Aktif' : 'Nonaktif',
                                            'tone' => $service->status === 'active' ? 'ok' : 'muted',
                                        ])
                                    </div>
                                    <span class="text-[13px] font-bold text-[#6F1D33] whitespace-nowrap">
                                        {{ $service->price_type === 'starting_from' ? 'Mulai ' : '' }}{{ $rp($service->price) }}{{ $service->unit ? ' / ' . $service->unit : '' }}
                                    </span>
                                </div>

                                @if($service->category)
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant mb-1">{{ $service->category->name }}</p>
                                @endif

                                @if(($service->reviews_count ?? 0) > 0)
                                    <div class="mb-1.5">
                                        @include('partials.stars', ['rating' => $service->reviews_avg_rating, 'count' => $service->reviews_count])
                                    </div>
                                @endif

                                @if($service->short_description || $service->description)
                                    <p class="text-[12px] text-on-surface-variant line-clamp-2">{{ $service->short_description ?: $service->description }}</p>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                @if($sortedMedia->count() > 1)
                                    <div class="flex items-center gap-1.5 overflow-x-auto">
                                        @foreach($sortedMedia->take(5) as $media)
                                            @php $mThumb = $media->thumbnail_url ?: ($media->media_type === 'video' ? null : $media->url); @endphp
                                            <div class="w-10 h-10 rounded-md overflow-hidden border border-border-subtle shrink-0 bg-surface-container-high">
                                                @include('partials.photo', ['src' => $mThumb, 'alt' => $media->alt_text ?: $service->name, 'class' => 'w-full h-full object-cover'])
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span></span>
                                @endif
                                <span class="text-[12px] font-semibold text-[#6F1D33] group-hover:underline ml-auto">Lihat detail &rarr;</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="p-6 bg-surface-variant/30 border border-border-subtle rounded-xl text-center text-[13px] text-on-surface-variant">
                        Belum ada layanan aktif.
                    </div>
                @endforelse
            </div>

            @if($packageComponents->isNotEmpty())
                <div class="mt-6 pt-5 border-t border-border-subtle">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <h4 class="text-[13px] font-bold uppercase tracking-wider text-[#470519]">Komponen Rincian Paket ({{ $packageComponents->count() }})</h4>
                        <span class="text-[11px] text-on-surface-variant">Tercakup di paket all-in · tidak dijual terpisah</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($packageComponents as $comp)
                            @php
                                $cThumb = $comp->media->sortBy('sort_order')->first()?->thumbnail_url ?: $comp->media->sortBy('sort_order')->first()?->url;
                            @endphp
                            <a href="{{ route('admin.vendors.services.show', [$vendor->id, $comp->id]) }}"
                               class="border border-border-subtle rounded-xl p-3 flex items-center gap-3 bg-surface/30 hover:border-[#6F1D33] hover:bg-surface-white transition-all group">
                                <div class="w-14 h-14 rounded-lg overflow-hidden shrink-0 border border-border-subtle bg-surface-container-high">
                                    @include('partials.photo', ['src' => $cThumb, 'alt' => $comp->name, 'class' => 'w-full h-full object-cover'])
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-[12px] font-semibold text-on-surface truncate group-hover:text-[#6F1D33]">{{ $comp->name }}</p>
                                    <div class="flex flex-wrap items-center gap-1.5 mt-0.5">
                                        @if($comp->category)
                                            <span class="text-[10px] font-medium uppercase tracking-wider text-on-surface-variant">{{ $comp->category->name }}</span>
                                        @endif
                                        @include('admin._badge', ['text' => 'Termasuk Paket', 'tone' => 'muted'])
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-[16px] text-on-surface-variant group-hover:text-[#6F1D33]">chevron_right</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <!-- Paket Pernikahan (beserta thumbnail & isi paket) -->
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border-subtle pb-3 mb-4">
                <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519]">Paket Pernikahan ({{ $vendor->packages->count() }})</h3>
                <span class="text-[12px] text-on-surface-variant">{{ $activePackages }} aktif</span>
            </div>

            @if($vendor->packages->isEmpty())
                <div class="p-6 bg-surface-variant/30 border border-border-subtle rounded-xl text-center text-[13px] text-on-surface-variant">
                    Belum ada paket pernikahan.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($vendor->packages as $package)
                        <div class="border border-border-subtle rounded-xl overflow-hidden bg-surface-white flex flex-col hover:border-[#6F1D33] transition-colors group">
                            <div class="aspect-[16/9] overflow-hidden relative bg-surface-container-high">
                                @if($package->status === 'active')
                                    <a href="{{ url('/paket/' . $package->slug) }}" target="_blank" class="block w-full h-full">
                                        @include('partials.photo', ['src' => $package->cover_url, 'alt' => $package->name, 'class' => 'w-full h-full object-cover transition-transform duration-300 group-hover:scale-105'])
                                    </a>
                                @else
                                    @include('partials.photo', ['src' => $package->cover_url, 'alt' => $package->name, 'class' => 'w-full h-full object-cover'])
                                @endif
                                <div class="absolute top-2.5 left-2.5 flex items-center gap-1.5 pointer-events-none">
                                    @include('admin._badge', [
                                        'text' => $package->status === 'active' ? 'Aktif' : 'Nonaktif',
                                        'tone' => $package->status === 'active' ? 'ok' : 'muted',
                                    ])
                                </div>
                            </div>
                            <div class="p-4 flex-1 flex flex-col justify-between gap-2">
                                <div>
                                    @if($package->category)
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant mb-0.5">{{ $package->category->name }}</p>
                                    @endif
                                    @if($package->status === 'active')
                                        <a href="{{ url('/paket/' . $package->slug) }}" target="_blank" class="block font-semibold text-[14px] text-on-surface group-hover:text-[#6F1D33] transition-colors">{{ $package->name }}</a>
                                    @else
                                        <h4 class="font-semibold text-[14px] text-on-surface">{{ $package->name }}</h4>
                                    @endif
                                    <p class="text-[13px] font-bold text-[#6F1D33] mt-1">Mulai {{ $rp($package->base_price) }}</p>
                                    @if($package->items->isNotEmpty())
                                        <ul class="mt-2 space-y-0.5 text-[11px] text-on-surface-variant list-disc list-inside">
                                            @foreach($package->items->take(4) as $item)
                                                <li class="truncate">
                                                    {{ $item->quantity > 1 ? $item->quantity . 'x ' : '' }}{{ $item->service?->name ?: $item->notes }}
                                                </li>
                                            @endforeach
                                            @if($package->items->count() > 4)
                                                <li class="text-[#6F1D33] font-medium">+{{ $package->items->count() - 4 }} item lainnya</li>
                                            @endif
                                        </ul>
                                    @endif
                                </div>
                                @if($package->status === 'active')
                                    <a href="{{ url('/paket/' . $package->slug) }}" target="_blank" class="text-[12px] font-semibold text-[#6F1D33] hover:underline mt-1">Lihat halaman paket &rarr;</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Portofolio (beserta thumbnail karya) -->
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border-subtle pb-3 mb-4">
                <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519]">Portofolio ({{ $vendor->portfolios->count() }})</h3>
                <span class="text-[12px] text-on-surface-variant">{{ $activePortfolios }} aktif</span>
            </div>

            @if($vendor->portfolios->isEmpty())
                <div class="p-6 bg-surface-variant/30 border border-border-subtle rounded-xl text-center text-[13px] text-on-surface-variant">
                    Belum ada portofolio.
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($vendor->portfolios as $portfolio)
                        @php
                            $pMediaFirst = $portfolio->media->sortBy('sort_order')->first();
                            $pThumb = $portfolio->cover_url ?: ($pMediaFirst?->thumbnail_url ?: ($pMediaFirst?->media_type === 'video' ? null : $pMediaFirst?->url));
                        @endphp
                        <div class="group relative rounded-xl overflow-hidden border border-border-subtle bg-surface-container-high">
                            <div class="aspect-[4/3] overflow-hidden relative">
                                @include('partials.photo', ['src' => $pThumb, 'alt' => $portfolio->title, 'class' => 'w-full h-full object-cover'])
                                <div class="absolute top-2 left-2">
                                    @include('admin._badge', [
                                        'text' => $portfolio->status === 'active' ? 'Aktif' : 'Nonaktif',
                                        'tone' => $portfolio->status === 'active' ? 'ok' : 'muted',
                                    ])
                                </div>
                                @if($portfolio->media->count() > 0)
                                    <span class="absolute top-2 right-2 px-2 py-0.5 rounded-full bg-black/65 text-white text-[10px]">{{ $portfolio->media->count() }} foto</span>
                                @endif
                            </div>
                            <div class="p-3 bg-surface-white">
                                <p class="text-[13px] font-semibold text-on-surface truncate">{{ $portfolio->couple_name ?: $portfolio->title }}</p>
                                <p class="text-[11px] text-on-surface-variant truncate">
                                    {{ $portfolio->location ?: ($portfolio->wedding_date?->translatedFormat('d M Y') ?: 'Portofolio vendor') }}
                                </p>
                                @if($portfolio->status === 'active')
                                    <a href="{{ url('/portofolio/' . $portfolio->slug) }}" target="_blank" class="inline-block mt-1 text-[11px] font-semibold text-[#6F1D33] hover:underline">Buka &rarr;</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Ulasan Pelanggan -->
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border-subtle pb-3 mb-4">
                <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519]">Ulasan Pelanggan ({{ $reviewCount }})</h3>
            </div>

            @if($reviews->isEmpty())
                <p class="text-[13px] text-on-surface-variant">Belum ada ulasan. Ulasan ditulis oleh pasangan yang acaranya sudah selesai.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($reviews as $review)
                        <div class="bg-surface-variant/30 rounded-xl p-4 border border-border-subtle">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <span class="text-secondary text-[16px] tracking-wider" aria-label="{{ $review->rating }} dari 5">
                                    {{ str_repeat('★', $review->rating) }}<span class="text-outline-variant">{{ str_repeat('★', 5 - $review->rating) }}</span>
                                </span>
                                <div class="flex items-center gap-1.5">
                                    @if($review->service || $review->package)
                                        <span class="text-[11px] font-medium px-2.5 py-0.5 rounded-full bg-surface-white border border-border-subtle text-[#6F1D33]">{{ $review->package?->name ?? $review->service?->name }}</span>
                                    @endif
                                    @if($review->status !== 'published')
                                        @include('admin._badge', ['text' => $review->status, 'tone' => 'muted'])
                                    @endif
                                </div>
                            </div>
                            @if($review->comment)
                                <p class="text-[13px] text-on-surface italic mb-3">"{{ $review->comment }}"</p>
                            @endif
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-surface-variant flex items-center justify-center text-[12px] font-semibold text-on-surface-variant">
                                    {{ mb_substr($review->user?->full_name ?? 'C', 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-[12px] font-semibold text-on-surface">{{ $review->user?->full_name ?? 'Customer' }}</p>
                                    <p class="text-[11px] text-on-surface-variant">{{ $review->is_verified ? 'Booking terverifikasi · ' : '' }}{{ $review->created_at->translatedFormat('d M Y') }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Booking Terbaru -->
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6 overflow-x-auto">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-3">Booking Terbaru</h3>
            @include('admin._booking-rows', ['bookings' => $bookings])
        </section>
    </div>

    <aside class="space-y-6">
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-2">Verifikasi</h3>
            <p class="text-[12px] text-on-surface-variant mb-4">Vendor terverifikasi mendapat lencana dan tampil di "Vendor Pilihan".</p>
            <div class="flex flex-wrap gap-2">
                @foreach(['verified' => 'Verifikasi', 'rejected' => 'Tolak', 'pending' => 'Kembalikan ke Menunggu'] as $value => $label)
                @continue($vendor->verification_status === $value)
                <form method="POST" action="{{ route('admin.vendors.verification', $vendor->id) }}">
                    @csrf
                    <input type="hidden" name="verification_status" value="{{ $value }}">
                    <button class="{{ $btn }} {{ $value === 'verified' ? 'bg-[#6F1D33] text-white border-[#6F1D33]' : 'border-border-subtle hover:border-[#6F1D33]' }}">{{ $label }}</button>
                </form>
                @endforeach
            </div>
        </section>

        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6">
            <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-2">Status Akun</h3>
            <p class="text-[12px] text-on-surface-variant mb-4">Vendor nonaktif atau ditangguhkan tidak tampil di katalog dan tidak bisa dipesan.</p>
            <div class="flex flex-wrap gap-2">
                @foreach($statuses as $value => $label)
                @continue($vendor->status === $value)
                <form method="POST" action="{{ route('admin.vendors.status', $vendor->id) }}">
                    @csrf
                    <input type="hidden" name="status" value="{{ $value }}">
                    <button class="{{ $btn }} border-border-subtle hover:border-[#6F1D33]">Jadikan {{ $label }}</button>
                </form>
                @endforeach
            </div>
        </section>

        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6 space-y-3">
            <div class="flex items-start gap-3 text-on-surface-variant">
                <span class="material-symbols-outlined text-[20px] mt-0.5 text-[#6F1D33]">payments</span>
                <div>
                    <p class="text-[12px] font-semibold text-on-surface">Ketentuan Pembayaran Platform</p>
                    <p class="text-[12px]">DP {{ \App\Models\Booking::DP_PERCENT }}% lewat Midtrans, pelunasan menyusul.</p>
                </div>
            </div>
            <a href="{{ url('/vendor/' . $vendor->slug) }}" target="_blank" class="block w-full text-center py-2.5 px-4 rounded-lg border border-[#6F1D33]/30 text-[13px] font-semibold text-[#6F1D33] hover:bg-[#6F1D33] hover:text-white transition-colors">
                Lihat profil publik &rarr;
            </a>
        </section>
    </aside>
</div>
@endsection
