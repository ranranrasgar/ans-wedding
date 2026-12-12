@extends('layouts.main')

@section('content')
<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter pb-section-desktop pt-lg">
    <!-- Breadcrumbs -->
    <div class="flex items-center gap-2 mb-md text-on-surface-variant font-body-sm text-body-sm">
        <a class="hover:text-primary transition-colors" href="{{ url('/paket') }}">Paket Pernikahan</a>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        <span class="text-primary font-medium">{{ $package->name }}</span>
    </div>
    <!-- Hero Gallery -->
    <div class="w-full h-[300px] md:h-[600px] rounded-xl overflow-hidden mb-xl relative group">
        <img class="w-full h-full object-cover" alt="{{ $package->name }}" src="{{ $package->cover_url ?? 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc' }}"/>
        <button class="absolute bottom-4 right-4 bg-surface-white text-on-surface px-4 py-2 rounded-lg font-label-md text-label-md flex items-center gap-2 ambient-shadow hover:bg-surface-dim transition-colors">
            <span class="material-symbols-outlined">grid_view</span> Lihat Semua Foto
        </button>
    </div>
    <!-- Main Content & Sidebar Layout -->
    <div class="flex flex-col md:flex-row gap-xl">
        <!-- Main Content Area -->
        <div class="flex-1">
            <!-- Header Info -->
            <div class="mb-lg">
                <div class="flex items-center gap-sm mb-sm">
                    @if($package->featured)
                    <span class="bg-secondary-fixed bg-opacity-20 text-on-secondary-fixed-variant px-2 py-1 rounded font-label-sm text-label-sm">Eksklusif</span>
                    @endif
                    <div class="flex items-center text-secondary">
                        <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="font-label-md text-label-md ml-1">{{ $reviewCount ? number_format($reviewAverage, 1) . ' (' . $reviewCount . ' Ulasan)' : 'Belum ada ulasan' }}</span>
                    </div>
                </div>
                <h1 class="font-headline-lg text-headline-lg md:font-display-lg md:text-display-lg text-primary mb-md">{{ $package->name }}</h1>
                <div class="flex flex-wrap gap-lg text-on-surface-variant font-body-md text-body-md">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined icon-thin">location_on</span>
                        <span>{{ $package->vendor->city ?? 'Lokasi tidak disebutkan' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined icon-thin">group</span>
                        <span>Hingga {{ $package->guest_capacity }} Tamu</span>
                    </div>
                    @if($package->wedding_style)
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined icon-thin">celebration</span>
                        <span>{{ $package->wedding_style }}</span>
                    </div>
                    @endif
                </div>
            </div>
            <!-- Tabs Navigation -->
            <div class="flex border-b border-border-subtle mb-lg overflow-x-auto">
                <button class="tab-btn px-4 py-3 font-label-md text-label-md text-primary border-b-2 border-primary" onclick="switchTab('ringkasan', this)">Ringkasan</button>
                <button class="tab-btn px-4 py-3 font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" onclick="switchTab('termasuk', this)">Apa yang Termasuk</button>
                <button class="tab-btn px-4 py-3 font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" onclick="switchTab('ulasan', this)">Ulasan</button>
            </div>
            <!-- Tabs Content -->
            <div class="tab-content active font-body-md text-body-md text-text-variant space-y-md" id="ringkasan">
                <p>{{ $package->description }}</p>
                <div class="mt-lg">
                    <h3 class="font-headline-md text-headline-md text-primary mb-md">Sorotan Pengalaman</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-secondary mt-1">check_circle</span>
                            <div>
                                <p class="font-label-md text-label-md text-on-surface">Vendor</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $package->vendor->name ?? 'Vendor Utama' }}</p>
                            </div>
                        </div>
                        @foreach($highlights as $highlight)
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-secondary mt-1">check_circle</span>
                            <div>
                                <p class="font-label-md text-label-md text-on-surface">{{ $highlight }}</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Termasuk dalam paket ini</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="tab-content font-body-md text-body-md text-text-variant" id="termasuk">
                <h3 class="font-headline-md text-headline-md text-primary mb-md">Detail Layanan</h3>
                <ul class="space-y-4">
                    @forelse($package->items as $item)
                    <li class="flex items-start gap-4 p-4 bg-surface-white rounded-lg border border-border-subtle">
                        <span class="material-symbols-outlined text-secondary text-[32px]">check_circle</span>
                        <div>
                            <h4 class="font-label-md text-label-md text-on-surface mb-1">{{ $item->service->name ?? 'Layanan' }} {{ $item->quantity > 1 ? ' (x'.$item->quantity.')' : '' }}</h4>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $item->service->short_description ?? 'Deskripsi tidak tersedia.' }}</p>
                        </div>
                    </li>
                    @empty
                    <li class="p-4 bg-surface-white rounded-lg border border-border-subtle text-on-surface-variant">
                        Belum ada detail layanan untuk paket ini.
                    </li>
                    @endforelse
                </ul>
            </div>
            <div class="tab-content font-body-md text-body-md text-text-variant" id="ulasan">
                <div class="space-y-lg">
                    @forelse($reviews as $review)
                    <div class="pb-md border-b border-border-subtle">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="text-secondary text-[18px] tracking-wider" aria-label="{{ $review->rating }} dari 5">{{ str_repeat("★", $review->rating) }}<span class="text-outline-variant">{{ str_repeat("★", 5 - $review->rating) }}</span></span>
                            <span class="font-label-md text-label-md text-on-surface">{{ $review->user?->full_name ?? "Customer" }}</span>
                            @if($review->is_verified)<span class="font-label-sm text-label-sm text-on-surface-variant">· Booking terverifikasi</span>@endif
                            <span class="font-label-sm text-label-sm text-outline ml-auto">{{ $review->created_at->translatedFormat("d M Y") }}</span>
                        </div>
                        @if($review->comment)<p class="font-body-sm text-body-sm italic">"{{ $review->comment }}"</p>@endif
                    </div>
                    @empty
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada ulasan untuk paket ini. Ulasan ditulis oleh pasangan yang acaranya sudah selesai.</p>
                    @endforelse
                </div>
            </div>
        </div>
        <!-- Sticky Sidebar -->
        <div class="w-full md:w-[380px] lg:w-[420px]">
            <div class="bg-surface-white rounded-[16px] ambient-shadow p-lg sticky top-[100px]">
                <div class="mb-md">
                    <p class="font-body-sm text-body-sm text-on-surface-variant mb-1">Harga Mulai Dari</p>
                    <h2 class="font-headline-lg text-headline-lg text-primary">Rp {{ number_format($package->base_price, 0, ',', '.') }}</h2>
                    <p class="font-label-sm text-label-sm text-outline mt-1">*Harga dapat berubah sesuai dengan penyesuaian kustom</p>
                </div>
                <div class="space-y-4 mb-lg">
                    <a href="{{ url('/checkout?package=' . $package->slug) }}" class="w-full bg-primary text-on-primary py-3 rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors flex justify-center items-center gap-2">
                        Pesan Sekarang <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                    </a>
                    <div x-data="{
                            open: false, date: '', loading: false, result: null,
                            async check() {
                                if (!this.date) return;
                                this.loading = true; this.result = null;
                                const res = await fetch('{{ url('/paket/' . $package->slug . '/ketersediaan') }}?tanggal=' + this.date, { headers: { Accept: 'application/json' } });
                                const body = await res.json();
                                this.result = res.ok ? body : { available: false, message: body.errors?.tanggal?.[0] ?? 'Tanggal tidak valid.' };
                                this.loading = false;
                            }
                        }">
                        <button type="button" @click="open = !open" class="w-full bg-transparent border border-outline-variant text-text-variant py-3 rounded-lg font-label-md text-label-md hover:border-secondary hover:text-secondary transition-colors">
                            Tanya Ketersediaan
                        </button>
                        <div x-show="open" x-cloak class="mt-3 space-y-2">
                            <div class="flex gap-2">
                                <input type="date" x-model="date" min="{{ now()->addDay()->toDateString() }}" aria-label="Tanggal pernikahan"
                                       class="flex-1 bg-surface-white border border-border-subtle rounded-lg px-3 py-2 font-body-sm text-body-sm focus:outline-none focus:border-secondary">
                                <button type="button" @click="check()" :disabled="!date || loading" class="px-4 rounded-lg bg-primary text-on-primary font-label-md text-label-md disabled:opacity-50">
                                    <span x-text="loading ? 'Cek…' : 'Cek'"></span>
                                </button>
                            </div>
                            <p x-show="result" x-text="result?.message" :class="result?.available ? 'text-[#1E5B2D]' : 'text-error'" class="font-body-sm text-body-sm"></p>
                        </div>
                    </div>
                </div>
                @if($whatsappUrl)
                <div class="border-t border-border-subtle pt-md">
                    <p class="font-label-md text-label-md text-on-surface mb-2">Punya pertanyaan spesifik?</p>
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="text-primary font-label-md text-label-md hover:underline decoration-primary flex items-center gap-1">
                        <span class="material-symbols-outlined text-[18px]">chat</span> Chat dengan {{ $package->vendor->name }} via WhatsApp
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function switchTab(tabId, element) {
        // Hide all tabs
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.remove('active');
        });
        // Show selected tab
        document.getElementById(tabId).classList.add('active');
        
        // Update button styles
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('text-primary', 'border-b-2', 'border-primary');
            btn.classList.add('text-on-surface-variant');
        });
        element.classList.remove('text-on-surface-variant');
        element.classList.add('text-primary', 'border-b-2', 'border-primary');
    }
</script>
@endpush
