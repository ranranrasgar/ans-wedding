@extends('layouts.main')

@section('content')
<div class="bg-surface-white pb-xl pt-10 md:pt-16">

    <!-- Main Container -->
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter">
        @include('components.paket-stepper', ['currentStep' => 3])

        <div class="flex flex-col lg:flex-row gap-10 items-start">
            
            <!-- Left Column: Options -->
            <div class="w-full lg:w-2/3">
                <h1 class="font-display-lg text-display-lg md:text-[56px] text-primary mb-4 leading-tight">Pilih Makeup & Busana</h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mb-12">
                    Tentukan gaya riasan dan busana yang sempurna untuk hari istimewa Anda. Koleksi kami dirancang untuk memancarkan keanggunan sejati.
                </p>
                
                <!-- Section 1: Bridal Makeup -->
                <div class="mb-12">
                    <h2 class="font-headline-md text-headline-md text-on-surface flex items-center gap-2 mb-6">
                        <span class="material-symbols-outlined text-primary">face_retouching_natural</span>
                        Bridal Makeup
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Makeup Card 1 -->
                        <div class="bg-surface-white border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(31,27,28,0.04)] hover:shadow-[0_8px_30px_rgba(31,27,28,0.08)] transition-all flex flex-col group cursor-pointer relative">
                            <div class="h-56 overflow-hidden bg-surface-dim relative">
                                <img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Flawless Elegance" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            </div>
                            <div class="p-6 flex-1 flex flex-col">
                                <h3 class="font-headline-md text-headline-md text-primary mb-3">Flawless Elegance</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mb-6">
                                    Tampilan riasan natural dan bercahaya yang menonjolkan kecantikan alami Anda.
                                </p>
                                <ul class="font-label-sm text-label-sm text-on-surface-variant space-y-2 mt-auto">
                                    <li class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[16px] text-secondary">auto_awesome</span>
                                        Termasuk Hairdo / Hijab Styling
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Makeup Card 2 -->
                        <div class="bg-surface-white border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(31,27,28,0.04)] hover:shadow-[0_8px_30px_rgba(31,27,28,0.08)] transition-all flex flex-col group cursor-pointer relative">
                            <!-- Premium Badge -->
                            <div class="absolute top-4 left-4 z-10 bg-surface-white/80 backdrop-blur-sm text-on-surface font-label-sm text-label-sm px-3 py-1 rounded-full border border-border-subtle">
                                Premium
                            </div>
                            <div class="h-56 overflow-hidden bg-surface-dim relative">
                                <img src="https://images.unsplash.com/photo-1512413914421-4876b5d21051?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Bold Glamour" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            </div>
                            <div class="p-6 flex-1 flex flex-col">
                                <h3 class="font-headline-md text-headline-md text-primary mb-3">Bold Glamour</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mb-6">
                                    Riasan tegas dan elegan untuk statement look yang tak terlupakan di hari pernikahan.
                                </p>
                                <ul class="font-label-sm text-label-sm text-on-surface-variant space-y-2 mt-auto">
                                    <li class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[16px] text-secondary">auto_awesome</span>
                                        Termasuk Hairdo / Hijab Styling
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[16px] text-secondary">diamond</span>
                                        Premium Makeup Brands
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-full h-px bg-border-subtle mb-10"></div>

                <!-- Section 2: Paket Busana -->
                <div class="mb-8">
                    <h2 class="font-headline-md text-headline-md text-on-surface flex items-center gap-2 mb-6">
                        <span class="material-symbols-outlined text-primary">styler</span>
                        Paket Busana
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Busana Card 1 -->
                        <div class="bg-surface-white border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(31,27,28,0.04)] hover:shadow-[0_8px_30px_rgba(31,27,28,0.08)] transition-all flex flex-col group cursor-pointer relative">
                            <div class="h-64 overflow-hidden bg-surface-dim relative">
                                <img src="https://images.unsplash.com/photo-1594552072238-18e26868dfbb?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Modern Kebaya" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            </div>
                            <div class="p-6 flex-1 flex flex-col">
                                <h3 class="font-headline-md text-headline-md text-primary mb-3">Modern Kebaya</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mb-6">
                                    Paduan tradisi dan sentuhan modern dalam satu desain kebaya yang mewah.
                                </p>
                                <ul class="font-body-sm text-body-sm text-on-surface-variant space-y-2 mb-8">
                                    <li class="flex items-start gap-2">
                                        <span class="material-symbols-outlined text-[16px] mt-0.5">check</span>
                                        1 Kebaya Pengantin Wanita
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="material-symbols-outlined text-[16px] mt-0.5">check</span>
                                        1 Beskap Pengantin Pria
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="material-symbols-outlined text-[16px] mt-0.5">check</span>
                                        Aksesoris Pendukung
                                    </li>
                                </ul>
                                <a href="#" class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-colors mt-auto">Lihat Detail Koleksi</a>
                            </div>
                        </div>

                        <!-- Busana Card 2 -->
                        <div class="bg-surface-white border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(31,27,28,0.04)] hover:shadow-[0_8px_30px_rgba(31,27,28,0.08)] transition-all flex flex-col group cursor-pointer relative">
                            <div class="h-64 overflow-hidden bg-surface-dim relative">
                                <img src="https://images.unsplash.com/photo-1546804784-811c7901511f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="International Gown" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            </div>
                            <div class="p-6 flex-1 flex flex-col">
                                <h3 class="font-headline-md text-headline-md text-primary mb-3">International Gown</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mb-6">
                                    Gaun pengantin bergaya internasional dengan potongan elegan dan siluet sempurna.
                                </p>
                                <ul class="font-body-sm text-body-sm text-on-surface-variant space-y-2 mb-8">
                                    <li class="flex items-start gap-2">
                                        <span class="material-symbols-outlined text-[16px] mt-0.5">check</span>
                                        1 Gaun Pengantin Wanita
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="material-symbols-outlined text-[16px] mt-0.5">check</span>
                                        1 Jas Pengantin Pria
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="material-symbols-outlined text-[16px] mt-0.5">check</span>
                                        Veil & Tiara/Hairpiece
                                    </li>
                                </ul>
                                <a href="#" class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-colors mt-auto">Lihat Detail Koleksi</a>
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
                'totalPrice' => 'Rp 135.000.000',
                'nextUrl' => url('/paket/custom/dokumentasi'),
                'nextStepName' => 'Dokumentasi'
            ])

        </div>
    </div>
</div>
@endsection
