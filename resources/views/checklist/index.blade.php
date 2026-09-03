@extends('layouts.main')

@section('content')
<div class="bg-surface pb-xl">

    <!-- Header Section -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter pt-12 md:pt-16 pb-10 text-center">
        <h1 class="font-display-lg text-display-lg md:text-[56px] text-primary mb-4">Daftar Periksa Pernikahan</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
            Rencanakan hari istimewa Anda dengan tenang. Lacak setiap detail persiapan pernikahan Anda di sini.
        </p>
    </section>

    <!-- Progress Card -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter mb-12">
        <div class="bg-surface-white rounded-[16px] shadow-sm border border-border-subtle p-6 md:p-8">
            <div class="flex justify-between items-end mb-4">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface mb-1">Progres Perencanaan</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">72% Selesai &bull; 18 Tugas Tersisa</p>
                </div>
                <div class="font-display-lg text-display-lg text-primary text-4xl md:text-5xl">
                    72<span class="text-2xl">%</span>
                </div>
            </div>
            <!-- Progress Bar -->
            <div class="w-full bg-surface-variant rounded-full h-3">
                <div class="bg-primary h-3 rounded-full" style="width: 72%"></div>
            </div>
        </div>
    </section>

    <!-- Main Content (2 Columns) -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter mb-16">
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12">
            
            <!-- Left Column: Tasks -->
            <div class="w-full lg:w-2/3 flex flex-col gap-10">
                
                <!-- Category: Venue & Lokasi -->
                <div>
                    <div class="flex items-center justify-between border-b border-border-subtle pb-3 mb-4">
                        <h3 class="font-headline-lg text-headline-lg text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-[28px] text-primary">location_on</span> Venue & Lokasi
                        </h3>
                        <span class="bg-secondary-fixed/50 text-on-surface-variant font-label-sm text-label-sm px-3 py-1 rounded-full">2/3 Selesai</span>
                    </div>
                    
                    <div class="flex flex-col gap-3">
                        <!-- Task 1 (Done) -->
                        <div class="bg-surface-white border border-border-subtle rounded-lg p-4 flex items-start gap-4 hover:shadow-sm transition-shadow">
                            <div class="mt-0.5">
                                <div class="w-5 h-5 rounded bg-primary flex items-center justify-center text-on-primary">
                                    <span class="material-symbols-outlined text-[16px]">check</span>
                                </div>
                            </div>
                            <div>
                                <p class="font-body-md text-body-md text-on-surface-variant line-through mb-1">Survei lokasi potensial</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1 opacity-80">
                                    <span class="material-symbols-outlined text-[14px]">calendar_today</span> 12 Okt 2024
                                </p>
                            </div>
                        </div>

                        <!-- Task 2 (Done) -->
                        <div class="bg-surface-white border border-border-subtle rounded-lg p-4 flex items-start gap-4 hover:shadow-sm transition-shadow">
                            <div class="mt-0.5">
                                <div class="w-5 h-5 rounded bg-primary flex items-center justify-center text-on-primary">
                                    <span class="material-symbols-outlined text-[16px]">check</span>
                                </div>
                            </div>
                            <div>
                                <p class="font-body-md text-body-md text-on-surface-variant line-through mb-1">Bandingkan harga dan paket</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1 opacity-80">
                                    <span class="material-symbols-outlined text-[14px]">calendar_today</span> 20 Okt 2024
                                </p>
                            </div>
                        </div>

                        <!-- Task 3 (Pending, Urgent) -->
                        <div class="bg-surface-white border border-border-subtle rounded-lg p-4 flex items-start gap-4 hover:shadow-sm transition-shadow shadow-sm">
                            <div class="mt-0.5">
                                <div class="w-5 h-5 rounded border-2 border-outline-variant flex items-center justify-center"></div>
                            </div>
                            <div>
                                <p class="font-body-md text-body-md text-on-surface font-medium mb-1">Pembayaran DP Venue</p>
                                <p class="font-body-sm text-body-sm text-error flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">schedule</span> Tenggat: Hari Ini
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category: Catering -->
                <div>
                    <div class="flex items-center justify-between border-b border-border-subtle pb-3 mb-4">
                        <h3 class="font-headline-lg text-headline-lg text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-[28px] text-primary">restaurant</span> Catering
                        </h3>
                        <span class="bg-surface-variant text-on-surface-variant font-label-sm text-label-sm px-3 py-1 rounded-full">0/2 Selesai</span>
                    </div>
                    
                    <div class="flex flex-col gap-3">
                        <!-- Task 1 -->
                        <div class="bg-surface-white border border-border-subtle rounded-lg p-4 flex items-start gap-4 hover:shadow-sm transition-shadow">
                            <div class="mt-0.5">
                                <div class="w-5 h-5 rounded border-2 border-outline-variant flex items-center justify-center"></div>
                            </div>
                            <div>
                                <p class="font-body-md text-body-md text-on-surface mb-1">Jadwalkan Test Food</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1 opacity-80">
                                    <span class="material-symbols-outlined text-[14px]">calendar_today</span> 15 Nov 2024
                                </p>
                            </div>
                        </div>

                        <!-- Task 2 -->
                        <div class="bg-surface-white border border-border-subtle rounded-lg p-4 flex items-start gap-4 hover:shadow-sm transition-shadow">
                            <div class="mt-0.5">
                                <div class="w-5 h-5 rounded border-2 border-outline-variant flex items-center justify-center"></div>
                            </div>
                            <div>
                                <p class="font-body-md text-body-md text-on-surface mb-1">Finalisasi Menu Utama & Gubukan</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1 opacity-80">
                                    <span class="material-symbols-outlined text-[14px]">calendar_today</span> 30 Nov 2024
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add Task Button -->
                <button class="w-full border-2 border-dashed border-border-subtle rounded-lg py-4 text-on-surface-variant font-label-md text-label-md hover:border-primary hover:text-primary transition-colors flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">add</span> Tambah Tugas Baru
                </button>

            </div>

            <!-- Right Column: Sidebar -->
            <div class="w-full lg:w-1/3 flex flex-col gap-6">
                
                <!-- Summary Card -->
                <div class="bg-surface-white rounded-[16px] shadow-[0_4px_20px_rgba(31,27,28,0.06)] p-6">
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-4">Ringkasan</h3>
                    <div class="flex flex-col gap-3 font-body-sm text-body-sm text-on-surface">
                        <div class="flex justify-between items-center pb-2 border-b border-border-subtle">
                            <span class="text-on-surface-variant">Total Tugas</span>
                            <span class="font-medium">64</span>
                        </div>
                        <div class="flex justify-between items-center pb-2 border-b border-border-subtle">
                            <span class="text-on-surface-variant">Selesai</span>
                            <span class="font-medium">46</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-on-surface-variant">Tertunda</span>
                            <span class="font-medium text-error">2</span>
                        </div>
                    </div>
                </div>

                <!-- Notes Card -->
                <div class="bg-secondary-fixed/20 rounded-[16px] border border-secondary/20 p-6 relative group">
                    <div class="flex justify-between items-start mb-3">
                        <h3 class="font-label-md text-label-md text-on-surface uppercase tracking-wider">Catatan Penting</h3>
                        <button class="text-on-surface-variant hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                        </button>
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant italic">"Jangan lupa tanyakan opsi makanan vegetarian saat test food di vendor catering."</p>
                </div>

                <!-- Recommendation Banner -->
                <a href="{{ url('/') }}" class="block relative w-full h-48 rounded-[16px] overflow-hidden group shadow-[0_4px_20px_rgba(31,27,28,0.06)]">
                    <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://images.unsplash.com/photo-1538356111053-748a48e1acb8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Vendor Undangan">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-6 w-full text-on-primary">
                        <h4 class="font-headline-md text-headline-md mb-1">Butuh Vendor Undangan?</h4>
                        <span class="font-label-sm text-label-sm flex items-center gap-1 opacity-90 group-hover:translate-x-1 transition-transform">Lihat Rekomendasi <span class="material-symbols-outlined text-[14px]">arrow_forward</span></span>
                    </div>
                </a>

            </div>

        </div>
    </section>

</div>
@endsection
