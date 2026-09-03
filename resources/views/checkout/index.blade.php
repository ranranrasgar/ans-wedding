@extends('layouts.main')

@section('content')
<div class="w-full max-w-container-max mx-auto px-margin-mobile md:px-gutter py-section-mobile md:py-section-desktop">
    <!-- Header Section -->
    <div class="mb-xl text-center md:text-left">
        <h1 class="font-headline-lg text-headline-lg text-primary mb-sm">Detail Pemesanan</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">Lengkapi informasi pernikahan Anda untuk melanjutkan proses pemesanan.</p>
    </div>
    
    <!-- Progress Stepper -->
    <div class="mb-section-desktop">
        <div class="flex items-center justify-between relative">
            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-full h-px bg-border-subtle z-0"></div>
            <!-- Step 1 (Active) -->
            <div class="relative z-10 flex flex-col items-center bg-background px-sm">
                <div class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-md text-label-md mb-2">01</div>
                <span class="font-label-sm text-label-sm text-primary">Detail Pernikahan</span>
            </div>
            <!-- Step 2 -->
            <div class="relative z-10 flex flex-col items-center bg-background px-sm">
                <div class="w-8 h-8 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center font-label-md text-label-md mb-2">02</div>
                <span class="font-label-sm text-label-sm text-on-surface-variant">Layanan</span>
            </div>
            <!-- Step 3 -->
            <div class="relative z-10 flex flex-col items-center bg-background px-sm">
                <div class="w-8 h-8 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center font-label-md text-label-md mb-2">03</div>
                <span class="font-label-sm text-label-sm text-on-surface-variant">Pembayaran</span>
            </div>
            <!-- Step 4 -->
            <div class="relative z-10 flex flex-col items-center bg-background px-sm">
                <div class="w-8 h-8 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center font-label-md text-label-md mb-2">04</div>
                <span class="font-label-sm text-label-sm text-on-surface-variant">Konfirmasi</span>
            </div>
        </div>
    </div>
    
    <!-- Layout Content -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
        <!-- Left Column: Form -->
        <div class="lg:col-span-8 space-y-xl">
            <section class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-lg">
                <h2 class="font-headline-md text-headline-md text-primary mb-lg border-b border-border-subtle pb-sm">Informasi Pasangan</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md mb-md">
                    <div class="flex flex-col">
                        <label class="font-label-md text-label-md text-on-surface mb-xs" for="nama-pasangan-1">Nama Pasangan 1</label>
                        <input class="bg-surface-white border border-border-subtle rounded px-md py-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary font-body-md text-body-md" id="nama-pasangan-1" placeholder="Contoh: Rina" type="text"/>
                    </div>
                    <div class="flex flex-col">
                        <label class="font-label-md text-label-md text-on-surface mb-xs" for="nama-pasangan-2">Nama Pasangan 2</label>
                        <input class="bg-surface-white border border-border-subtle rounded px-md py-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary font-body-md text-body-md" id="nama-pasangan-2" placeholder="Contoh: Budi" type="text"/>
                    </div>
                </div>
            </section>
            <section class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-lg">
                <h2 class="font-headline-md text-headline-md text-primary mb-lg border-b border-border-subtle pb-sm">Detail Acara</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md mb-md">
                    <div class="flex flex-col">
                        <label class="font-label-md text-label-md text-on-surface mb-xs" for="tanggal">Tanggal Pernikahan</label>
                        <div class="relative">
                            <input class="w-full bg-surface-white border border-border-subtle rounded px-md py-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary font-body-md text-body-md text-on-surface" id="tanggal" type="date"/>
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <label class="font-label-md text-label-md text-on-surface mb-xs" for="estimasi-tamu">Estimasi Tamu</label>
                        <select class="bg-surface-white border border-border-subtle rounded px-md py-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary font-body-md text-body-md appearance-none" id="estimasi-tamu">
                            <option disabled="" selected="" value="">Pilih estimasi...</option>
                            <option value="100-300">100 - 300 Orang</option>
                            <option value="300-500">300 - 500 Orang</option>
                            <option value="500-1000">500 - 1000 Orang</option>
                            <option value="1000+">&gt; 1000 Orang</option>
                        </select>
                    </div>
                    <div class="flex flex-col md:col-span-2">
                        <label class="font-label-md text-label-md text-on-surface mb-xs" for="lokasi">Lokasi Impian (Opsional)</label>
                        <input class="bg-surface-white border border-border-subtle rounded px-md py-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary font-body-md text-body-md" id="lokasi" placeholder="Contoh: Bali, Jakarta Selatan, Gedung Serbaguna" type="text"/>
                    </div>
                </div>
            </section>
            <section class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-lg">
                <h2 class="font-headline-md text-headline-md text-primary mb-lg border-b border-border-subtle pb-sm">Kontak Utama</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <div class="flex flex-col">
                        <label class="font-label-md text-label-md text-on-surface mb-xs" for="email">Alamat Email</label>
                        <input class="bg-surface-white border border-border-subtle rounded px-md py-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary font-body-md text-body-md" id="email" placeholder="contoh@email.com" type="email"/>
                    </div>
                    <div class="flex flex-col">
                        <label class="font-label-md text-label-md text-on-surface mb-xs" for="telepon">Nomor Telepon / WhatsApp</label>
                        <input class="bg-surface-white border border-border-subtle rounded px-md py-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary font-body-md text-body-md" id="telepon" placeholder="0812 3456 7890" type="tel"/>
                    </div>
                </div>
            </section>
        </div>
        
        <!-- Right Column: Sidebar Order Summary -->
        <aside class="lg:col-span-4">
            <div class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-lg sticky top-lg">
                <h3 class="font-headline-md text-headline-md text-primary mb-md">Order Summary</h3>
                <!-- Package Info -->
                <div class="flex items-center gap-md mb-md pb-md border-b border-border-subtle">
                    <div class="w-20 h-20 rounded-[12px] overflow-hidden shrink-0">
                        <img class="w-full h-full object-cover" alt="Order thumbnail" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBidDNM8891KGauzBsQBUdS-z4S7EFtr_TO55PsdIomLdJxtCJxU6M9GMGKAzMx0GolGOrPB3G-MEJV6N7Gh4WaEPu9aZcKgwApyix2jZnYZyWoWdXBFTX7mE5k8leg0ZZpfXbLaybLHHCcgoiXGptjvC1ZudB0BVxG0mZrdRHMbb5ydxRtHsO7y9la8rM7b3qz5OsDibKGY0RwSwgg7K2DYKVmrXSO49IbaW0szoszuH8iHMcu2aoMQA"/>
                    </div>
                    <div>
                        <h4 class="font-label-md text-label-md text-on-surface mb-xs">Elegant Garden Wedding</h4>
                        <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">Paket pernikahan outdoor eksklusif dengan dekorasi floral mewah.</p>
                    </div>
                </div>
                <!-- Trust Badges -->
                <div class="flex gap-sm mb-lg">
                    <div class="flex items-center gap-xs bg-secondary-fixed/15 text-on-secondary-fixed-variant px-2 py-1 rounded-full">
                        <span class="material-symbols-outlined fill-icon text-[14px]">verified</span>
                        <span class="font-label-sm text-label-sm">Verified Vendor</span>
                    </div>
                    <div class="flex items-center gap-xs bg-surface-variant text-on-surface-variant px-2 py-1 rounded-full">
                        <span class="material-symbols-outlined text-[14px]">lock</span>
                        <span class="font-label-sm text-label-sm">Secure Checkout</span>
                    </div>
                </div>
                <!-- Price Details -->
                <div class="space-y-sm mb-lg border-b border-border-subtle pb-md font-body-sm text-body-sm">
                    <div class="flex justify-between text-on-surface">
                        <span>Harga Dasar</span>
                        <span>Rp 150.000.000</span>
                    </div>
                    <div class="flex justify-between text-secondary">
                        <span>Diskon Booking Awal</span>
                        <span>- Rp 5.000.000</span>
                    </div>
                    <div class="flex justify-between text-on-surface-variant">
                        <span>Biaya Layanan (2%)</span>
                        <span>Rp 2.900.000</span>
                    </div>
                </div>
                <!-- Total -->
                <div class="flex justify-between items-center mb-xl">
                    <span class="font-headline-md text-headline-md text-primary">Total Estimasi</span>
                    <span class="font-headline-md text-headline-md text-primary">Rp 147.900.000</span>
                </div>
                <!-- CTA Button -->
                <a href="{{ url('/checkout/payment') }}" class="w-full bg-primary text-on-primary font-label-md text-label-md py-md rounded transition-opacity hover:opacity-90 flex items-center justify-center gap-sm">
                    Lanjut ke Layanan
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
                <p class="text-center font-label-sm text-label-sm text-on-surface-variant mt-sm">Anda belum dikenakan biaya pada tahap ini.</p>
            </div>
        </aside>
    </div>
</div>
@endsection
