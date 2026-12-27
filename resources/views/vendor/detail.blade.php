@extends('layouts.main')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp
<div class="bg-surface pb-xl">

    <!-- Banner: foto sampul vendor, atau latar netral bila belum ada -->
    <div class="relative w-full h-[260px] md:h-[360px] bg-gradient-to-br from-primary/80 to-secondary/60">
        @if($vendor->cover_url)
        <img class="w-full h-full object-cover" src="{{ $vendor->cover_url }}" alt="{{ $vendor->name }}">
        @endif
    </div>

    <div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter relative -mt-16 md:-mt-24 mb-section-desktop">
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12">

            <div class="w-full lg:w-2/3 flex flex-col gap-12">
                <!-- Info vendor -->
                <div class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-6 md:p-8 flex flex-col sm:flex-row items-center sm:items-start justify-between gap-6">
                    <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
                        <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-surface-white shadow-sm shrink-0 bg-surface-variant flex items-center justify-center font-display-md text-primary text-2xl">
                            @if($vendor->logo_url)
                            <img src="{{ $vendor->logo_url }}" alt="{{ $vendor->name }}" class="w-full h-full object-cover">
                            @else
                            {{ strtoupper(mb_substr($vendor->name, 0, 2)) }}
                            @endif
                        </div>
                        <div class="text-center sm:text-left">
                            <h1 class="font-display-lg text-display-lg text-on-surface mb-1">{{ $vendor->name }}</h1>
                            <div class="my-2 flex flex-wrap gap-2 justify-center sm:justify-start">
                                @include('partials.favorite-button', ['type' => 'vendor', 'id' => $vendor->id])
                                @if(auth()->user()?->vendor?->id !== $vendor->id)@include('partials.chat-button', ['type' => 'vendor', 'vendorId' => $vendor->id, 'label' => 'Chat Vendor'])@endif
                            </div>
                            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-4 font-body-sm text-body-sm text-on-surface-variant">
                                @if($vendor->city)<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">location_on</span> {{ $vendor->city }}{{ $vendor->province ? ', ' . $vendor->province : '' }}</span>@endif
                                @if($vendor->verification_status === 'verified')
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-secondary icon-fill">verified</span> Vendor Terverifikasi</span>
                                @endif
                                @if($vendor->website_url)<a href="{{ $vendor->website_url }}" target="_blank" rel="noopener" class="flex items-center gap-1 hover:text-primary"><span class="material-symbols-outlined text-[16px]">language</span> Situs web</a>@endif
                            </div>
                        </div>
                    </div>
                    <div class="bg-secondary-fixed/30 text-on-secondary-fixed px-4 py-2 rounded-full flex items-center gap-2 font-label-md text-label-md whitespace-nowrap">
                        @if($reviewCount)
                        @include('partials.stars', ['rating' => $reviewAverage, 'count' => $reviewCount])
                        @else
                        <span class="material-symbols-outlined text-secondary icon-fill">star</span>
                        <span class="font-normal text-on-surface-variant">Belum ada ulasan</span>
                        @endif
                    </div>
                </div>

                <!-- Tentang -->
                <section>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface border-b border-border-subtle pb-4 mb-6">Tentang Vendor</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant whitespace-pre-line">{{ $vendor->description ?: 'Vendor belum menuliskan deskripsi.' }}</p>
                </section>

                <!-- Layanan -->
                <section>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface border-b border-border-subtle pb-4 mb-6">Layanan & Harga</h2>
                    <div class="flex flex-col gap-4">
                        @forelse($services as $service)
                        @php $photo = $service->media->sortBy('sort_order')->first(); @endphp
                        <div class="bg-surface-white border border-border-subtle rounded-[16px] p-4 flex flex-col sm:flex-row gap-6 hover:border-primary transition-colors">
                            <a href="{{ url('/layanan/' . $service->slug) }}" class="w-full sm:w-40 h-32 rounded-[12px] overflow-hidden shrink-0 block">
                                @include('partials.photo', ['src' => $photo?->url, 'alt' => $service->name, 'class' => 'w-full h-full object-cover hover:scale-105 transition-transform duration-500'])
                            </a>
                            <div class="flex-1 flex flex-col justify-between gap-3">
                                <div>
                                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-2 mb-1">
                                        <a href="{{ url('/layanan/' . $service->slug) }}" class="font-headline-md text-headline-md text-on-surface hover:text-primary transition-colors">{{ $service->name }}</a>
                                        <span class="font-label-md text-label-md text-primary font-bold shrink-0 whitespace-nowrap">
                                            {{ $service->price_type === 'starting_from' ? 'Mulai ' : '' }}{{ $rp($service->price) }}{{ $service->unit ? ' / ' . $service->unit : '' }}
                                        </span>
                                    </div>
                                    @if($service->category)<p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-1">{{ $service->category->name }}</p>@endif
                                    @if(($service->reviews_count ?? 0) > 0)
                                    <div class="mb-1.5">
                                        @include('partials.stars', ['rating' => $service->reviews_avg_rating, 'count' => $service->reviews_count])
                                    </div>
                                    @endif
                                    <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">{{ $service->short_description ?: $service->description }}</p>
                                </div>
                                <div class="flex flex-wrap items-center gap-4">
                                    <a href="{{ url('/layanan/' . $service->slug) }}" class="font-label-md text-label-md text-on-surface hover:text-primary hover:underline">Lihat detail &amp; menu &rarr;</a>
                                    @if($service->category)
                                    <a href="{{ url('/paket/custom/' . $service->category->slug) }}" class="font-label-md text-label-md text-primary hover:underline">Pilih di Bangun Pernikahanmu &rarr;</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="p-6 bg-surface-variant/30 border border-border-subtle rounded-[16px] text-center text-on-surface-variant">Belum ada layanan aktif.</div>
                        @endforelse
                    </div>
                </section>

                <!-- Paket -->
                @if($packages->isNotEmpty())
                <section>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface border-b border-border-subtle pb-4 mb-6">Paket dari {{ $vendor->name }}</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($packages as $package)
                        <a href="{{ url('/paket/' . $package->slug) }}" class="group bg-surface-white border border-border-subtle rounded-[16px] overflow-hidden hover:shadow-[0_4px_20px_rgba(31,27,28,0.06)] transition-shadow">
                            <div class="aspect-[16/9] overflow-hidden">
                                @include('partials.photo', ['src' => $package->cover_url, 'alt' => $package->name, 'class' => 'w-full h-full object-cover transition-transform duration-700 group-hover:scale-105'])
                            </div>
                            <div class="p-4">
                                <h3 class="font-label-md text-label-md text-on-surface mb-1">{{ $package->name }}</h3>
                                <p class="font-body-sm text-body-sm text-primary">Mulai {{ $rp($package->base_price) }}</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </section>
                @endif

                <!-- Portofolio -->
                <section>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface border-b border-border-subtle pb-4 mb-6">Portofolio</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @forelse($portfolios as $portfolio)
                        <a href="{{ url('/portofolio/' . $portfolio->slug) }}" class="group relative rounded-[12px] overflow-hidden aspect-[4/3] block">
                            @include('partials.photo', ['src' => $portfolio->cover_url, 'alt' => $portfolio->title, 'class' => 'w-full h-full object-cover transition-transform duration-700 group-hover:scale-105'])
                            <div class="absolute inset-x-0 bottom-0 p-3 bg-gradient-to-t from-black/70 to-transparent text-on-primary font-body-sm text-body-sm">{{ $portfolio->couple_name ?: $portfolio->title }}</div>
                        </a>
                        @empty
                        <div class="col-span-full p-6 text-center text-on-surface-variant bg-surface-variant/30 rounded-[12px]">Belum ada portofolio.</div>
                        @endforelse
                    </div>
                </section>

                <!-- Ulasan -->
                <section>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface border-b border-border-subtle pb-4 mb-6">Ulasan Pelanggan</h2>
                    @if($reviews->isEmpty())
                    <p class="font-body-md text-body-md text-on-surface-variant">Belum ada ulasan. Ulasan ditulis oleh pasangan yang acaranya sudah selesai.</p>
                    @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($reviews as $review)
                        <div class="bg-surface-variant/30 rounded-[16px] p-6 border border-border-subtle">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                <p class="text-secondary text-[18px] tracking-wider" aria-label="{{ $review->rating }} dari 5">{{ str_repeat('★', $review->rating) }}<span class="text-outline-variant">{{ str_repeat('★', 5 - $review->rating) }}</span></p>
                                @if($review->service || $review->package)
                                <span class="text-[11px] font-medium px-2.5 py-0.5 rounded-full bg-surface-white border border-border-subtle text-primary">{{ $review->package?->name ?? $review->service?->name }}</span>
                                @endif
                            </div>
                            @if($review->comment)<p class="font-body-md text-body-md text-on-surface italic mb-6">"{{ $review->comment }}"</p>@endif
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-surface-variant flex items-center justify-center font-label-md text-on-surface-variant">{{ mb_substr($review->user?->full_name ?? 'C', 0, 1) }}</div>
                                <div>
                                    <p class="font-label-sm text-label-sm text-on-surface">{{ $review->user?->full_name ?? 'Customer' }}</p>
                                    <p class="font-body-sm text-on-surface-variant text-[12px]">{{ $review->is_verified ? 'Booking terverifikasi · ' : '' }}{{ $review->created_at->translatedFormat('d M Y') }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </section>
            </div>

            <!-- Sidebar -->
            <div class="w-full lg:w-1/3 pt-12 md:pt-0">
                <div class="sticky top-[120px] bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-6 md:p-8">
                    <div class="text-center mb-6">
                        <h3 class="font-label-md text-label-md text-on-surface mb-1">Rencanakan dengan {{ $vendor->name }}</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Cek tanggal Anda, lalu pilih layanannya.</p>
                    </div>
                    <div class="space-y-3 mb-8">
                        @include('partials.availability-check', ['endpoint' => url('/vendor/' . $vendor->slug . '/ketersediaan')])
                        <a href="{{ url('/paket/custom') }}" class="w-full bg-primary text-on-primary py-3 rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors flex justify-center items-center gap-2">
                            <span class="material-symbols-outlined text-[20px]">auto_awesome</span> Pesan Layanan
                        </a>
                        @if($whatsappUrl)
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="w-full bg-transparent border border-outline-variant text-text-variant py-3 rounded-lg font-label-md text-label-md hover:border-secondary hover:text-secondary transition-colors flex justify-center items-center gap-2">
                            <span class="material-symbols-outlined text-[20px]">chat</span> Chat via WhatsApp
                        </a>
                        @endif
                    </div>
                    <div class="pt-6 border-t border-border-subtle flex items-start gap-3 text-on-surface-variant">
                        <span class="material-symbols-outlined text-[20px] mt-0.5">payments</span>
                        <div>
                            <p class="font-label-sm text-label-sm text-on-surface">Pembayaran</p>
                            <p class="font-body-sm text-body-sm">DP {{ \App\Models\Booking::DP_PERCENT }}% lewat Midtrans, pelunasan menyusul.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
