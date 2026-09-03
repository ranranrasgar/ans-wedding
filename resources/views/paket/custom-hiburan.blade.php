@extends('layouts.main')

@section('content')
<div class="bg-surface-white pb-xl pt-10 md:pt-16">

    <!-- Main Container -->
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter">
        
        @include('components.paket-stepper', ['currentStep' => 5])

        <div class="flex flex-col lg:flex-row gap-10 items-start">
            
            <!-- Left Column: Options -->
            <div class="w-full lg:w-2/3">
                <h1 class="font-display-lg text-display-lg md:text-[56px] text-primary mb-4 leading-tight">Pilih Hiburan & Musik</h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mb-12">
                    Ciptakan suasana tak terlupakan dengan iringan musik yang sesuai dengan kepribadian Anda.
                </p>
                
                <!-- Filters -->
                <div class="flex flex-wrap gap-3 mb-10">
                    <button class="bg-primary text-on-primary font-label-sm text-label-sm px-6 py-2 rounded-full transition-colors">Semua</button>
                    <button class="bg-surface-white border border-border-subtle text-on-surface font-label-sm text-label-sm px-6 py-2 rounded-full hover:bg-surface-variant transition-colors">Akustik</button>
                    <button class="bg-surface-white border border-border-subtle text-on-surface font-label-sm text-label-sm px-6 py-2 rounded-full hover:bg-surface-variant transition-colors">Band</button>
                    <button class="bg-surface-white border border-border-subtle text-on-surface font-label-sm text-label-sm px-6 py-2 rounded-full hover:bg-surface-variant transition-colors">Orkestra</button>
                    <button class="bg-surface-white border border-border-subtle text-on-surface font-label-sm text-label-sm px-6 py-2 rounded-full hover:bg-surface-variant transition-colors">DJ</button>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
                    
                    <!-- Card 1 -->
                    <div class="bg-surface-white border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(31,27,28,0.04)] hover:shadow-[0_8px_30px_rgba(31,27,28,0.08)] transition-all flex flex-col group relative">
                        <!-- Image -->
                        <div class="h-48 overflow-hidden bg-surface-dim relative m-2 rounded-xl">
                            <!-- Premium Badge -->
                            <div class="absolute top-3 right-3 z-10 bg-[#E8DCC4] text-primary font-label-xs text-[10px] px-3 py-1 rounded-full shadow-sm">
                                Premium
                            </div>
                            <img src="https://images.unsplash.com/photo-1465847899084-d164df4dedc6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="The Romantic Orchestra" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <!-- Content -->
                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="font-headline-md text-headline-md text-on-surface mb-1">The Romantic Orchestra</h3>
                            <p class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1 mb-4">
                                <span class="material-symbols-outlined text-[14px]">location_on</span> Jakarta
                            </p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant flex-1 mb-6 leading-relaxed">
                                Gaya Klasik & Elegan untuk menyempurnakan momen sakral dan resepsi megah Anda.
                            </p>
                            <!-- Price -->
                            <div class="mb-4">
                                <span class="font-label-xs text-[11px] text-on-surface-variant block mb-1">Mulai dari</span>
                                <span class="font-label-md text-label-md text-on-surface">Rp 25.000.000</span>
                            </div>
                            <!-- Actions -->
                            <div class="flex gap-2 w-full">
                                <button class="flex-1 bg-primary hover:bg-primary-container text-on-primary font-label-sm text-label-sm py-3 rounded-lg transition-colors">
                                    Pilih Vendor
                                </button>
                                <button class="w-11 h-11 border border-border-subtle text-on-surface-variant rounded-lg flex justify-center items-center hover:bg-surface-variant transition-colors flex-shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">info</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-surface-white border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(31,27,28,0.04)] hover:shadow-[0_8px_30px_rgba(31,27,28,0.08)] transition-all flex flex-col group relative">
                        <!-- Image -->
                        <div class="h-48 overflow-hidden bg-surface-dim relative m-2 rounded-xl">
                            <img src="https://images.unsplash.com/photo-1516280440502-8610eb675005?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Soulful Acoustic" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <!-- Content -->
                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="font-headline-md text-headline-md text-on-surface mb-1">Soulful Acoustic</h3>
                            <p class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1 mb-4">
                                <span class="material-symbols-outlined text-[14px]">location_on</span> Bandung
                            </p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant flex-1 mb-6 leading-relaxed">
                                Suasana Intim & Hangat dengan iringan vokal merdu dan melodi gitar akustik yang mendalam.
                            </p>
                            <!-- Price -->
                            <div class="mb-4">
                                <span class="font-label-xs text-[11px] text-on-surface-variant block mb-1">Mulai dari</span>
                                <span class="font-label-md text-label-md text-on-surface">Rp 12.000.000</span>
                            </div>
                            <!-- Actions -->
                            <div class="flex gap-2 w-full">
                                <button class="flex-1 bg-primary hover:bg-primary-container text-on-primary font-label-sm text-label-sm py-3 rounded-lg transition-colors">
                                    Pilih Vendor
                                </button>
                                <button class="w-11 h-11 border border-border-subtle text-on-surface-variant rounded-lg flex justify-center items-center hover:bg-surface-variant transition-colors flex-shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">info</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-surface-white border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(31,27,28,0.04)] hover:shadow-[0_8px_30px_rgba(31,27,28,0.08)] transition-all flex flex-col group relative">
                        <!-- Image -->
                        <div class="h-48 overflow-hidden bg-surface-dim relative m-2 rounded-xl">
                            <img src="https://images.unsplash.com/photo-1511192336575-5a79af67a629?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Modern Jazz Ensemble" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <!-- Content -->
                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="font-headline-md text-headline-md text-on-surface mb-1">Modern Jazz Ensemble</h3>
                            <p class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1 mb-4">
                                <span class="material-symbols-outlined text-[14px]">location_on</span> Jakarta
                            </p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant flex-1 mb-6 leading-relaxed">
                                Gaya Sophisticated & Smooth, menghadirkan nuansa lounge premium untuk resepsi malam Anda.
                            </p>
                            <!-- Price -->
                            <div class="mb-4">
                                <span class="font-label-xs text-[11px] text-on-surface-variant block mb-1">Mulai dari</span>
                                <span class="font-label-md text-label-md text-on-surface">Rp 18.000.000</span>
                            </div>
                            <!-- Actions -->
                            <div class="flex gap-2 w-full">
                                <button class="flex-1 bg-primary hover:bg-primary-container text-on-primary font-label-sm text-label-sm py-3 rounded-lg transition-colors">
                                    Pilih Vendor
                                </button>
                                <button class="w-11 h-11 border border-border-subtle text-on-surface-variant rounded-lg flex justify-center items-center hover:bg-surface-variant transition-colors flex-shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">info</span>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Right Column: Summary Sidebar -->
            @include('components.paket-sidebar', [
                'cateringPrice' => 'Rp 50.000.000',
                'cateringName' => 'Nusantara Rasa Elegance',
                'dekorasiPrice' => 'Rp 85.000.000',
                'dekorasiName' => 'Classic White Garden',
                'makeupPrice' => 'Rp 65.000.000',
                'makeupName' => 'Bennu Sorumba & Hian Tjen',
                'dokumentasiPrice' => 'Rp 35.000.000',
                'dokumentasiName' => 'Lumiere Studios',
                'totalPrice' => 'Rp 235.000.000',
                'nextUrl' => url('/paket/custom/review'),
                'nextStepName' => 'Langkah Terakhir'
            ])

        </div>
    </div>
</div>
@endsection
