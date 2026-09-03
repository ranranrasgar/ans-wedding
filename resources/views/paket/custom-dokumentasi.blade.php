@extends('layouts.main')

@section('content')
<div class="bg-surface-white pb-xl pt-10 md:pt-16">

    <!-- Main Container -->
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter">
        
        @include('components.paket-stepper', ['currentStep' => 4])

        <div class="flex flex-col lg:flex-row gap-10 items-start">
            
            <!-- Left Column: Options -->
            <div class="w-full lg:w-2/3">
                <h1 class="font-display-lg text-display-lg md:text-[56px] text-primary mb-4 leading-tight">Pilih Fotografer & Videografer</h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant max-w-3xl mb-8">
                    Abadikan momen paling berharga dalam hidup Anda dengan vendor dokumentasi pilihan yang sesuai dengan gaya dan visi pernikahan impian Anda.
                </p>
                
                <!-- Filters -->
                <div class="flex flex-wrap gap-3 mb-10">
                    <button class="bg-primary text-on-primary font-label-sm text-label-sm px-6 py-2 rounded-full transition-colors">Semua Gaya</button>
                    <button class="bg-surface-white border border-border-subtle text-on-surface font-label-sm text-label-sm px-6 py-2 rounded-full hover:bg-surface-variant transition-colors">Fine Art</button>
                    <button class="bg-surface-white border border-border-subtle text-on-surface font-label-sm text-label-sm px-6 py-2 rounded-full hover:bg-surface-variant transition-colors">Jurnalistik</button>
                    <button class="bg-surface-white border border-border-subtle text-on-surface font-label-sm text-label-sm px-6 py-2 rounded-full hover:bg-surface-variant transition-colors">Klasik Elegan</button>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
                    
                    <!-- Card 1 -->
                    <div class="bg-surface-white border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(31,27,28,0.04)] hover:shadow-[0_8px_30px_rgba(31,27,28,0.08)] transition-all flex flex-col group cursor-pointer relative">
                        <!-- Image -->
                        <div class="h-64 overflow-hidden bg-surface-dim relative">
                            <!-- Rating -->
                            <div class="absolute top-4 right-4 z-10 bg-surface-white/90 backdrop-blur-sm text-on-surface font-label-sm text-label-sm px-2 py-1 rounded flex items-center gap-1 shadow-sm">
                                <span class="material-symbols-outlined text-[14px] text-secondary">star</span> 4.9
                            </div>
                            <img src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Lumiere Studios" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <!-- Content -->
                        <div class="p-6 flex-1 flex flex-col">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-headline-md text-headline-md text-primary">Lumiere Studios</h3>
                                <span class="bg-surface-variant text-on-surface-variant font-label-xs text-[10px] px-2 py-1 rounded">Premium</span>
                            </div>
                            <p class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1 mb-4">
                                <span class="material-symbols-outlined text-[14px]">location_on</span> Jakarta Selatan
                            </p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant flex-1 mb-6 leading-relaxed">
                                Spesialis dalam gaya Fine Art photography dengan sentuhan warna pastel yang lembut dan romantis.
                            </p>
                            <!-- Price & Link -->
                            <div class="flex justify-between items-end border-t border-border-subtle pt-4">
                                <div>
                                    <span class="font-label-xs text-[10px] text-on-surface-variant block mb-1">Mulai dari</span>
                                    <span class="font-label-sm text-label-sm text-on-surface">Rp 15.000.000</span>
                                </div>
                                <a href="#" class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-colors">Pilih Vendor</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-surface-white border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(31,27,28,0.04)] hover:shadow-[0_8px_30px_rgba(31,27,28,0.08)] transition-all flex flex-col group cursor-pointer relative">
                        <!-- Image -->
                        <div class="h-64 overflow-hidden bg-surface-dim relative">
                            <img src="https://images.unsplash.com/photo-1520854221256-17451cc331bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Eterna Visuals" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <!-- Content -->
                        <div class="p-6 flex-1 flex flex-col">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-headline-md text-headline-md text-primary">Eterna Visuals</h3>
                                <span class="bg-surface-variant text-on-surface-variant font-label-xs text-[10px] px-2 py-1 rounded">Tersedia</span>
                            </div>
                            <p class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1 mb-4">
                                <span class="material-symbols-outlined text-[14px]">location_on</span> Bandung
                            </p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant flex-1 mb-6 leading-relaxed">
                                Menangkap emosi dan momen candid dengan pendekatan jurnalistik yang kuat namun tetap elegan.
                            </p>
                            <!-- Price & Link -->
                            <div class="flex justify-between items-end border-t border-border-subtle pt-4">
                                <div>
                                    <span class="font-label-xs text-[10px] text-on-surface-variant block mb-1">Mulai dari</span>
                                    <span class="font-label-sm text-label-sm text-on-surface">Rp 12.500.000</span>
                                </div>
                                <a href="#" class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-colors">Pilih Vendor</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-surface-white border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(31,27,28,0.04)] hover:shadow-[0_8px_30px_rgba(31,27,28,0.08)] transition-all flex flex-col group cursor-pointer relative">
                        <!-- Image -->
                        <div class="h-64 overflow-hidden bg-surface-dim relative">
                            <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Symphony Photo" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <!-- Content -->
                        <div class="p-6 flex-1 flex flex-col">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-headline-md text-headline-md text-primary">Symphony Photo</h3>
                            </div>
                            <p class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1 mb-4">
                                <span class="material-symbols-outlined text-[14px]">location_on</span> Bali
                            </p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant flex-1 mb-6 leading-relaxed">
                                Gaya klasik elegan yang tak lekang oleh waktu, menghadirkan potret megah dan pencahayaan dramatis.
                            </p>
                            <!-- Price & Link -->
                            <div class="flex justify-between items-end border-t border-border-subtle pt-4">
                                <div>
                                    <span class="font-label-xs text-[10px] text-on-surface-variant block mb-1">Mulai dari</span>
                                    <span class="font-label-sm text-label-sm text-on-surface">Rp 20.000.000</span>
                                </div>
                                <a href="#" class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-colors">Pilih Vendor</a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="bg-surface-white border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(31,27,28,0.04)] hover:shadow-[0_8px_30px_rgba(31,27,28,0.08)] transition-all flex flex-col group cursor-pointer relative">
                        <!-- Image -->
                        <div class="h-64 overflow-hidden bg-surface-dim relative">
                            <img src="https://images.unsplash.com/photo-1465225314224-587fc8cb749a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Cinematic Vows" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <!-- Content -->
                        <div class="p-6 flex-1 flex flex-col">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-headline-md text-headline-md text-primary">Cinematic Vows</h3>
                                <span class="bg-surface-variant text-on-surface-variant font-label-xs text-[10px] px-2 py-1 rounded">Eksklusif</span>
                            </div>
                            <p class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1 mb-4">
                                <span class="material-symbols-outlined text-[14px]">location_on</span> Jakarta Pusat
                            </p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant flex-1 mb-6 leading-relaxed">
                                Fokus pada videografi sinematik dan dokumenter pernikahan yang menceritakan kisah cinta Anda secara mendalam.
                            </p>
                            <!-- Price & Link -->
                            <div class="flex justify-between items-end border-t border-border-subtle pt-4">
                                <div>
                                    <span class="font-label-xs text-[10px] text-on-surface-variant block mb-1">Mulai dari</span>
                                    <span class="font-label-sm text-label-sm text-on-surface">Rp 18.000.000</span>
                                </div>
                                <a href="#" class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-colors">Pilih Vendor</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            @include('components.paket-sidebar', [
                'cateringPrice' => 'Rp 50.000.000',
                'cateringName' => 'Nusantara Rasa Elegance',
                'dekorasiPrice' => 'Rp 85.000.000',
                'dekorasiName' => 'Classic White Garden',
                'makeupPrice' => 'Rp 65.000.000',
                'makeupName' => 'Bennu Sorumba & Hian Tjen',
                'totalPrice' => 'Rp 200.000.000',
                'nextUrl' => url('/paket/custom/hiburan'),
                'nextStepName' => 'Hiburan'
            ])

        </div>
    </div>
</div>
@endsection
