@extends('layouts.main')

@section('content')
<div class="bg-surface-white pb-xl pt-10 md:pt-16">

    <!-- Main Container -->
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter">
        
        <!-- Top Navigation -->
        <div class="flex justify-between items-center mb-6 text-on-surface-variant font-label-sm text-label-sm uppercase tracking-widest">
            <span>Langkah 7 dari 7</span>
            <a href="{{ url('/dashboard') }}" class="hover:text-primary transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">close</span>
                Simpan & Tutup
            </a>
        </div>

        <!-- Title -->
        <h1 class="font-display-lg text-display-lg md:text-[64px] text-primary">Review & Ringkasan</h1>
        <hr class="border-t-[3px] border-primary mt-6 mb-12">

        <div class="flex flex-col lg:flex-row gap-10 items-start">
            
            <!-- Left Column: Options -->
            <div class="w-full lg:w-2/3">
                <h2 class="font-headline-md text-headline-md text-on-surface mb-8">Detail Pilihan Vendor</h2>
                
                <div class="space-y-6">
                    
                    <!-- Item 1: Venue & Catering -->
                    <div class="bg-surface-white border border-border-subtle rounded-3xl p-6 shadow-sm flex flex-col md:flex-row items-center gap-6">
                        <div class="w-full md:w-40 h-28 rounded-2xl overflow-hidden flex-shrink-0 bg-surface-dim">
                            <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Grand Ballroom Mulia" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 text-center md:text-left w-full">
                            <span class="font-label-xs text-[10px] text-on-surface-variant uppercase tracking-widest block mb-1">VENUE & CATERING</span>
                            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-1">Grand Ballroom Mulia</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">Paket Platinum 500 Pax</p>
                        </div>
                        <div class="text-center md:text-right mt-4 md:mt-0">
                            <div class="font-headline-md text-headline-md text-primary mb-2">Rp 250.000.000</div>
                            <a href="#" class="font-label-sm text-label-sm text-on-surface-variant underline hover:text-primary transition-colors">Ubah</a>
                        </div>
                    </div>

                    <!-- Item 2: Dekorasi -->
                    <div class="bg-surface-white border border-border-subtle rounded-3xl p-6 shadow-sm flex flex-col md:flex-row items-center gap-6">
                        <div class="w-full md:w-40 h-28 rounded-2xl overflow-hidden flex-shrink-0 bg-surface-dim">
                            <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Starlight Decor" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 text-center md:text-left w-full">
                            <span class="font-label-xs text-[10px] text-on-surface-variant uppercase tracking-widest block mb-1">DEKORASI</span>
                            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-1">Starlight Decor</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">Tema Modern Romantic</p>
                        </div>
                        <div class="text-center md:text-right mt-4 md:mt-0">
                            <div class="font-headline-md text-headline-md text-primary mb-2">Rp 85.000.000</div>
                            <a href="#" class="font-label-sm text-label-sm text-on-surface-variant underline hover:text-primary transition-colors">Ubah</a>
                        </div>
                    </div>

                    <!-- Item 3: Makeup & Busana -->
                    <div class="bg-surface-white border border-border-subtle rounded-3xl p-6 shadow-sm flex flex-col md:flex-row items-center gap-6">
                        <div class="w-full md:w-40 h-28 rounded-2xl overflow-hidden flex-shrink-0 bg-surface-dim">
                            <img src="https://images.unsplash.com/photo-1594552072238-18e26868dfbb?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Bennu Sorumba & Hian Tjen" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 text-center md:text-left w-full">
                            <span class="font-label-xs text-[10px] text-on-surface-variant uppercase tracking-widest block mb-1">MAKEUP & BUSANA</span>
                            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-1">Bennu Sorumba & Hian Tjen</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">Paket Resepsi & Akad</p>
                        </div>
                        <div class="text-center md:text-right mt-4 md:mt-0">
                            <div class="font-headline-md text-headline-md text-primary mb-2">Rp 65.000.000</div>
                            <a href="#" class="font-label-sm text-label-sm text-on-surface-variant underline hover:text-primary transition-colors">Ubah</a>
                        </div>
                    </div>

                    <!-- Item 4: Dokumentasi -->
                    <div class="bg-surface-white border border-border-subtle rounded-3xl p-6 shadow-sm flex flex-col md:flex-row items-center gap-6">
                        <div class="w-full md:w-40 h-28 rounded-2xl overflow-hidden flex-shrink-0 bg-surface-dim">
                            <img src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Lumiere Studios" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 text-center md:text-left w-full">
                            <span class="font-label-xs text-[10px] text-on-surface-variant uppercase tracking-widest block mb-1">DOKUMENTASI</span>
                            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-1">Lumiere Studios</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">Paket Cinematic & Fine Art</p>
                        </div>
                        <div class="text-center md:text-right mt-4 md:mt-0">
                            <div class="font-headline-md text-headline-md text-primary mb-2">Rp 35.000.000</div>
                            <a href="#" class="font-label-sm text-label-sm text-on-surface-variant underline hover:text-primary transition-colors">Ubah</a>
                        </div>
                    </div>

                    <!-- Item 5: Hiburan & Musik (Baru Ditambahkan) -->
                    <div class="bg-[#FFF4ED] border border-primary/20 rounded-3xl p-6 shadow-sm flex flex-col md:flex-row items-center gap-6 relative">
                        <!-- Badge -->
                        <div class="absolute top-0 right-0 bg-[#E8DCC4] text-primary font-label-xs text-[10px] px-4 py-2 rounded-bl-2xl rounded-tr-3xl font-medium tracking-wide">
                            Baru Ditambahkan
                        </div>
                        
                        <div class="w-full md:w-40 h-28 rounded-2xl overflow-hidden flex-shrink-0 bg-surface-dim mt-4 md:mt-0">
                            <img src="https://images.unsplash.com/photo-1465847899084-d164df4dedc6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="The Romantic Orchestra" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 text-center md:text-left w-full">
                            <span class="font-label-xs text-[10px] text-on-surface-variant uppercase tracking-widest block mb-1">HIBURAN & MUSIK</span>
                            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-1">The Romantic Orchestra</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">Grand Acoustic Package (4 Jam)</p>
                        </div>
                        <div class="text-center md:text-right mt-4 md:mt-0">
                            <div class="font-headline-md text-headline-md text-primary mb-2">Rp 25.000.000</div>
                            <a href="#" class="font-label-sm text-label-sm text-on-surface-variant underline hover:text-primary transition-colors">Ubah</a>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Right Column: Summary Sidebar -->
            <aside class="w-full lg:w-1/3">
                <div class="bg-surface-white border border-border-subtle rounded-3xl p-6 lg:p-8 sticky top-24 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                    
                    <h3 class="font-headline-lg text-headline-lg text-on-surface mb-8">Estimasi Total</h3>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between items-center">
                            <span class="font-body-sm text-body-sm text-on-surface-variant">Venue & Catering</span>
                            <span class="font-label-md text-label-md text-on-surface">Rp 250M</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="font-body-sm text-body-sm text-on-surface-variant">Dekorasi</span>
                            <span class="font-label-md text-label-md text-on-surface">Rp 85M</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="font-body-sm text-body-sm text-on-surface-variant">Makeup & Busana</span>
                            <span class="font-label-md text-label-md text-on-surface">Rp 65M</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="font-body-sm text-body-sm text-on-surface-variant">Dokumentasi</span>
                            <span class="font-label-md text-label-md text-on-surface">Rp 35M</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="font-body-sm text-body-sm text-on-surface-variant">Hiburan & Musik</span>
                            <span class="font-label-md text-label-md text-on-surface">Rp 25M</span>
                        </div>
                    </div>

                    <!-- Total & Action -->
                    <div class="border-t border-border-subtle pt-6">
                        <div class="flex justify-between items-end mb-2">
                            <span class="font-label-md text-label-md text-on-surface pb-1.5">Total Sementara</span>
                            <span class="font-display-md text-display-md text-primary">Rp 460M</span>
                        </div>
                        <p class="text-right font-label-xs text-[10px] text-on-surface-variant mb-10">*Harga adalah estimasi awal</p>

                        <!-- Action Buttons -->
                        <div class="space-y-3">
                            <a href="{{ url('/checkout') }}" class="block w-full bg-primary hover:bg-primary-container text-on-primary text-center font-label-md text-label-md py-4 rounded-full transition-colors">
                                Konfirmasi & Simpan Paket
                            </a>
                            <button class="w-full border border-border-subtle hover:bg-surface-variant text-on-surface font-label-md text-label-md py-4 rounded-full transition-colors flex justify-center items-center gap-2">
                                <span class="material-symbols-outlined text-[20px]">download</span>
                                Unduh Ringkasan (PDF)
                            </button>
                        </div>
                    </div>

                </div>
            </aside>

        </div>
    </div>
</div>
@endsection
