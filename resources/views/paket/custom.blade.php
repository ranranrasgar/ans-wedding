@extends('layouts.main')

@section('content')
<div class="bg-surface-white pb-xl pt-10 md:pt-16">

    <!-- Main Layout -->
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter">
        
        @include('components.paket-stepper', ['currentStep' => 1])

        <div class="flex flex-col lg:flex-row gap-10 items-start">
            
            <!-- Left Column: Options -->
            <div class="w-full lg:w-2/3">
                <h1 class="font-display-lg text-display-lg md:text-[56px] text-primary mb-4 leading-tight">Pilih Catering</h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mb-12">
                    Tentukan hidangan yang sempurna untuk menjamu tamu Anda. Pilihan catering kami menawarkan berbagai cita rasa istimewa.
                </p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Card 1 -->
                    <div class="bg-surface-white border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(31,27,28,0.04)] hover:shadow-[0_8px_30px_rgba(31,27,28,0.08)] transition-all flex flex-col group cursor-pointer relative">
                        <!-- Premium Badge -->
                        <div class="absolute top-4 right-4 z-10 bg-secondary-fixed/90 backdrop-blur-sm text-on-secondary-fixed-variant font-label-sm text-label-sm px-3 py-1 rounded-full font-medium">
                            Premium
                        </div>
                        <!-- Image -->
                        <div class="h-48 overflow-hidden bg-surface-dim relative">
                            <img src="https://images.unsplash.com/photo-1555244162-803834f70033?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Catering Nusantara" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <!-- Content -->
                        <div class="p-6 flex-1 flex flex-col">
                            <h3 class="font-headline-md text-headline-md text-primary mb-2">Nusantara Rasa Elegance</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant flex-1 mb-6">
                                Hidangan autentik Indonesia dengan sentuhan modern luxury.
                            </p>
                            <!-- Price & Button -->
                            <div class="flex justify-between items-end">
                                <div>
                                    <span class="font-label-sm text-label-sm text-on-surface-variant block mb-1">Mulai dari</span>
                                    <span class="font-label-md text-label-md text-on-surface">Rp 50.000.000</span>
                                </div>
                                <button class="w-10 h-10 rounded-full border border-border-subtle flex items-center justify-center text-on-surface-variant group-hover:bg-primary group-hover:text-on-primary group-hover:border-primary transition-colors">
                                    <span class="material-symbols-outlined text-[20px]">add</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-surface-white border border-border-subtle rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(31,27,28,0.04)] hover:shadow-[0_8px_30px_rgba(31,27,28,0.08)] transition-all flex flex-col group cursor-pointer relative">
                        <!-- Image -->
                        <div class="h-48 overflow-hidden bg-surface-dim relative">
                            <img src="https://images.unsplash.com/photo-1544148103-0773bf10d330?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="La Belle Dining" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <!-- Content -->
                        <div class="p-6 flex-1 flex flex-col">
                            <h3 class="font-headline-md text-headline-md text-primary mb-2">La Belle Dining</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant flex-1 mb-6">
                                Set menu fine dining bergaya Eropa untuk malam yang intim.
                            </p>
                            <!-- Price & Button -->
                            <div class="flex justify-between items-end">
                                <div>
                                    <span class="font-label-sm text-label-sm text-on-surface-variant block mb-1">Mulai dari</span>
                                    <span class="font-label-md text-label-md text-on-surface">Rp 75.000.000</span>
                                </div>
                                <button class="w-10 h-10 rounded-full border border-border-subtle flex items-center justify-center text-on-surface-variant group-hover:bg-primary group-hover:text-on-primary group-hover:border-primary transition-colors">
                                    <span class="material-symbols-outlined text-[20px]">add</span>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Right Column: Summary Sidebar -->
            @include('components.paket-sidebar', [
                'nextUrl' => url('/paket/custom/dekorasi'),
                'nextStepName' => 'Dekorasi'
            ])

        </div>
    </div>

</div>
@endsection
