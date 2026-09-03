@extends('layouts.main')

@section('content')
<div class="bg-surface pb-xl">

    <!-- Header Section -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter pt-16 md:pt-24 pb-12 flex flex-col items-center text-center">
        <span class="font-title-caps text-title-caps text-secondary font-semibold tracking-[0.1em] mb-4 uppercase">Kisah Cinta Nyata</span>
        <h1 class="font-display-lg text-display-lg md:text-[64px] text-primary mb-6">Momen Abadi dalam Lensa Editorial</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
            Setiap pernikahan adalah mahakarya unik. Jelajahi galeri portofolio kami yang menampilkan keanggunan, emosi, dan kemewahan dari perayaan nyata yang telah kami wujudkan.
        </p>
    </section>

    <!-- Filter Tabs -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter mb-12 flex justify-center">
        <div class="flex flex-wrap justify-center items-center gap-2 md:gap-6 font-label-md text-label-md">
            <button class="px-6 py-2 rounded-full bg-surface-variant text-on-surface-variant transition-colors hover:bg-surface-dim">Semua</button>
            <button class="px-6 py-2 rounded-full text-on-surface-variant transition-colors hover:text-primary hover:bg-surface-variant/50">Tradisional Modern</button>
            <button class="px-6 py-2 rounded-full text-on-surface-variant transition-colors hover:text-primary hover:bg-surface-variant/50">Intimate Outdoor</button>
            <button class="px-6 py-2 rounded-full text-on-surface-variant transition-colors hover:text-primary hover:bg-surface-variant/50">Grand Ballroom</button>
        </div>
    </section>

    <!-- Bento Grid Gallery -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter mb-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-[300px] md:auto-rows-[400px]">
            
            <!-- Item 1 (Tall, Left Column) -->
            <a href="{{ url('/portofolio/detail') }}" class="md:row-span-2 relative group overflow-hidden rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] bg-surface-dim block">
                <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Aulia & Rizky">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-90 transition-opacity duration-300"></div>
                <div class="absolute bottom-0 left-0 p-8 w-full">
                    <h3 class="font-display-lg text-display-lg text-on-primary mb-2 text-3xl md:text-4xl">Aulia & Rizky</h3>
                    <p class="font-body-md text-body-md text-surface flex items-center gap-1 opacity-90">
                        <span class="material-symbols-outlined text-[16px]">location_on</span> Bandung, Jawa Barat
                    </p>
                </div>
            </a>

            <!-- Item 2 (Square, Middle Top) -->
            <a href="{{ url('/portofolio/detail') }}" class="relative group overflow-hidden rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] bg-surface-dim block">
                <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://images.unsplash.com/photo-1520854221256-17451cc331bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Sita & Dimas">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent opacity-90 transition-opacity duration-300"></div>
                <div class="absolute bottom-0 left-0 p-6 w-full">
                    <h3 class="font-headline-lg text-headline-lg text-on-primary mb-1">Sita & Dimas</h3>
                    <p class="font-body-sm text-body-sm text-surface flex items-center gap-1 opacity-90">
                        <span class="material-symbols-outlined text-[14px]">location_on</span> Jakarta Selatan
                    </p>
                </div>
            </a>

            <!-- Item 3 (Square, Right Top) -->
            <a href="{{ url('/portofolio/detail') }}" class="relative group overflow-hidden rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] bg-surface-dim block">
                <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Dian & Reza">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent opacity-90 transition-opacity duration-300"></div>
                <div class="absolute bottom-0 left-0 p-6 w-full">
                    <h3 class="font-headline-lg text-headline-lg text-on-primary mb-1">Dian & Reza</h3>
                    <p class="font-body-sm text-body-sm text-surface flex items-center gap-1 opacity-90">
                        <span class="material-symbols-outlined text-[14px]">location_on</span> Lembang, Bandung
                    </p>
                </div>
            </a>

            <!-- Item 4 (Wide, Middle & Right Bottom) -->
            <a href="{{ url('/portofolio/detail') }}" class="md:col-span-2 relative group overflow-hidden rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] bg-surface-dim block">
                <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://images.unsplash.com/photo-1465225314224-587fc8cb749a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1280&q=80" alt="Nadia & Bima">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-90 transition-opacity duration-300"></div>
                <div class="absolute bottom-0 left-0 p-8 w-full">
                    <h3 class="font-display-lg text-display-lg text-on-primary mb-2 text-3xl md:text-4xl">Nadia & Bima</h3>
                    <p class="font-body-md text-body-md text-surface flex items-center gap-1 opacity-90">
                        <span class="material-symbols-outlined text-[16px]">location_on</span> Uluwatu, Bali
                    </p>
                </div>
            </a>
            
        </div>
    </section>

    <!-- Load More Button -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter flex justify-center pb-8">
        <a href="#" class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors border-b border-on-surface-variant hover:border-primary pb-1">Muat Lebih Banyak Portofolio</a>
    </section>

</div>
@endsection
