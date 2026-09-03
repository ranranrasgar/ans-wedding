@extends('layouts.main')

@section('content')
<div class="bg-surface-white pb-xl pt-10 md:pt-16">

    <!-- Main Container -->
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter">
        
        @include('components.paket-stepper', ['currentStep' => 2])

        <div class="flex flex-col lg:flex-row gap-10 items-start">
            
            <!-- Left Column: Options -->
            <div class="w-full lg:w-2/3">
                <h1 class="font-display-lg text-display-lg md:text-[56px] text-primary mb-4 leading-tight">Pilih Dekorasi</h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mb-12">
                    Tentukan suasana yang ingin Anda ciptakan di hari istimewa Anda. Pilihan dekorasi ini akan menjadi kanvas bagi momen-momen indah Anda.
                </p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Card 1: Classic White Garden (Selected) -->
                    <div class="bg-surface-white border-2 border-secondary rounded-2xl overflow-hidden shadow-[0_8px_30px_rgba(31,27,28,0.08)] flex flex-col group cursor-pointer relative">
                        <!-- Image -->
                        <div class="h-64 overflow-hidden bg-surface-dim relative">
                            <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Classic White Garden" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <!-- Content -->
                        <div class="p-6 flex-1 flex flex-col">
                            <h3 class="font-headline-md text-headline-md text-primary mb-3">Classic White Garden</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant flex-1 mb-6 leading-relaxed">
                                Elegan dan abadi. Menggunakan dominasi bunga mawar putih murni, lili, dan dedaunan hijau segar. Menciptakan suasana suci dan mewah.
                            </p>
                            <!-- Link -->
                            <div class="flex justify-start">
                                <a href="#" class="font-label-sm text-label-sm text-secondary hover:text-secondary-fixed-variant transition-colors flex items-center gap-1">
                                    Lihat Detail Galeri <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Rustic Bohemian -->
                    <div class="bg-surface-white border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(31,27,28,0.04)] hover:shadow-[0_8px_30px_rgba(31,27,28,0.08)] transition-all flex flex-col group cursor-pointer relative">
                        <!-- Image -->
                        <div class="h-64 overflow-hidden bg-surface-dim relative">
                            <img src="https://images.unsplash.com/photo-1522673607200-164d1b6ce486?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Rustic Bohemian" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <!-- Content -->
                        <div class="p-6 flex-1 flex flex-col">
                            <h3 class="font-headline-md text-headline-md text-primary mb-3">Rustic Bohemian</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant flex-1 mb-6 leading-relaxed">
                                Hangat dan intim. Palet warna earthy, pampas grass kering, dan aksen kayu. Cocok untuk perayaan outdoor yang santai namun tetap berkelas.
                            </p>
                            <!-- Link -->
                            <div class="flex justify-start">
                                <a href="#" class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-colors flex items-center gap-1">
                                    Lihat Detail Galeri <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            @include('components.paket-sidebar', [
                'cateringPrice' => 'Rp 50.000.000',
                'cateringName' => 'Nusantara Rasa Elegance',
                'totalPrice' => 'Rp 50.000.000',
                'nextUrl' => url('/paket/custom/makeup'),
                'nextStepName' => 'Makeup & Busana'
            ])

        </div>
    </div>
</div>
@endsection
