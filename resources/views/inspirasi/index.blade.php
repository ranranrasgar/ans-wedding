@extends('layouts.main')

@section('content')
<div class="bg-white min-h-screen pb-24">
    <!-- Header Section -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter pt-16 md:pt-24 pb-8 border-b border-border-subtle flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
        <div class="max-w-2xl">
            <h1 class="font-display-lg text-[40px] md:text-[64px] text-primary mb-4 leading-tight">
                Ide Tersimpan
            </h1>
            <p class="font-body-md md:font-body-lg text-on-surface-variant">
                Kumpulan inspirasi, tata rias, dan dekorasi untuk mewujudkan visi pernikahan Anda. Rapikan ide-ide Anda di sini sebelum berdiskusi dengan tim kami.
            </p>
        </div>
        <div>
            <a href="#" class="inline-flex items-center gap-2 bg-primary text-white font-label-md text-label-md px-6 py-3 rounded-full hover:bg-primary-container transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[20px]">calendar_month</span>
                Mulai Konsultasi
            </a>
        </div>
    </section>

    <!-- Filters Section -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-8">
        <div class="flex flex-wrap items-center gap-3">
            <button class="border border-border-subtle bg-surface-container-lowest text-on-surface font-label-md text-label-md px-5 py-2.5 rounded-full flex items-center gap-2 shadow-sm">
                <span class="material-symbols-outlined text-[18px]">grid_view</span> Semua Ide
            </button>
            <button class="border border-border-subtle bg-white text-on-surface-variant font-label-md text-label-md px-5 py-2.5 rounded-full hover:bg-surface-container-lowest transition-colors">
                Tema Adat Jawa
            </button>
            <button class="border border-border-subtle bg-white text-on-surface-variant font-label-md text-label-md px-5 py-2.5 rounded-full hover:bg-surface-container-lowest transition-colors">
                Dekorasi Outdoor
            </button>
            <button class="border border-border-subtle bg-white text-on-surface-variant font-label-md text-label-md px-5 py-2.5 rounded-full hover:bg-surface-container-lowest transition-colors">
                Gaun Resepsi
            </button>
            <button class="border border-dashed border-outline bg-transparent text-secondary font-label-md text-label-md px-5 py-2.5 rounded-full flex items-center gap-2 hover:bg-surface-container-low transition-colors">
                <span class="material-symbols-outlined text-[18px]">add</span> Buat Board Baru
            </button>
        </div>
    </section>

    <!-- Masonry Grid Section -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-gutter">
        <div class="columns-1 md:columns-2 lg:columns-3 gap-6 space-y-6">
            
            <!-- Item 1: Tall Image (Javanese Bride) -->
            <div class="break-inside-avoid bg-white border border-border-subtle rounded-2xl overflow-hidden shadow-sm group">
                <div class="relative w-full overflow-hidden bg-surface-dim">
                    <img src="https://images.unsplash.com/photo-1627806509923-b1c7c94ba2d5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Javanese Bride" class="w-full h-auto object-cover group-hover:scale-105 transition-transform duration-700">
                </div>
                <div class="p-4">
                    <p class="font-body-sm text-[12px] text-on-surface-variant">Disimpan ke <span class="font-semibold text-primary">Tema Adat Jawa</span></p>
                </div>
            </div>

            <!-- Item 2: Package Card -->
            <div class="break-inside-avoid bg-white border border-border-subtle rounded-2xl p-6 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <span class="bg-secondary-fixed-dim text-on-secondary-fixed-variant font-label-sm text-[10px] px-3 py-1 rounded-full uppercase tracking-wider font-semibold">Paket Pernikahan</span>
                        <span class="material-symbols-outlined text-secondary cursor-pointer">bookmark</span>
                    </div>
                    <h3 class="font-display-sm text-[24px] text-primary mb-3 leading-tight">Intimate Royal Heritage</h3>
                    <p class="font-body-md text-on-surface-variant leading-relaxed text-sm">
                        Paket eksklusif untuk 300 tamu dengan dekorasi full gebyok ukir Jepara dan pendampingan MUA VVIP.
                    </p>
                </div>
                <div class="mt-8 pt-4 border-t border-border-subtle flex justify-between items-center group/link cursor-pointer">
                    <span class="font-label-md text-[14px] text-primary font-medium">Lihat Detail Paket</span>
                    <span class="material-symbols-outlined text-primary group-hover/link:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </div>

            <!-- Item 3: Embedded board screenshot (Dekorasi Outdoor) -->
            <div class="break-inside-avoid bg-white border border-border-subtle rounded-2xl overflow-hidden shadow-sm group">
                <div class="p-4 bg-white border-b border-border-subtle flex items-center gap-2">
                     <span class="font-label-md text-on-surface text-sm font-semibold">Board Saya</span> <span class="text-on-surface-variant font-body-sm text-xs">— Koleksi Inspirasi Pernikahan</span>
                </div>
                <div class="relative w-full overflow-hidden bg-surface-dim">
                    <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Outdoor Decor" class="w-full h-auto object-cover group-hover:scale-105 transition-transform duration-700">
                </div>
                <div class="p-4">
                    <p class="font-body-sm text-[12px] text-on-surface-variant">Disimpan ke <span class="font-semibold text-primary">Dekorasi Outdoor</span></p>
                </div>
            </div>

            <!-- Item 4: Invitation Image -->
            <div class="break-inside-avoid bg-white border border-border-subtle rounded-2xl overflow-hidden shadow-sm group">
                <div class="relative w-full overflow-hidden bg-surface-dim">
                    <img src="https://images.unsplash.com/photo-1536830220630-ce148ee5f50d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Wedding Invitation" class="w-full h-auto object-cover group-hover:scale-105 transition-transform duration-700">
                </div>
                <div class="p-4">
                    <p class="font-body-sm text-[12px] text-on-surface-variant">Disimpan ke <span class="font-semibold text-primary">Semua Ide</span></p>
                </div>
            </div>

            <!-- Item 5: Note Card -->
            <div class="break-inside-avoid bg-[#FFFDFB] border border-border-subtle rounded-2xl p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="material-symbols-outlined text-secondary text-[20px]">lightbulb</span>
                        <span class="font-label-md text-secondary font-semibold">Catatan Ide</span>
                    </div>
                    <p class="font-body-lg text-on-surface italic leading-relaxed">
                        "Pastikan area pelaminan outdoor memiliki pencahayaan warm white yang cukup saat senja. Tanya Ans Wedding soal ketersediaan standing chandelier."
                    </p>
                </div>
                <div class="mt-6 flex justify-end">
                    <a href="#" class="font-label-sm text-[12px] font-semibold text-primary underline underline-offset-4 hover:text-secondary transition-colors">Edit Catatan</a>
                </div>
            </div>

            <!-- Item 6: Tall image white dress -->
            <div class="break-inside-avoid bg-white border border-border-subtle rounded-2xl overflow-hidden shadow-sm group">
                <div class="relative w-full overflow-hidden bg-surface-dim">
                    <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="White Dress" class="w-full h-auto object-cover group-hover:scale-105 transition-transform duration-700">
                </div>
                <div class="p-4">
                    <p class="font-body-sm text-[12px] text-on-surface-variant">Disimpan ke <span class="font-semibold text-primary">Gaun Resepsi</span></p>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection
