@extends('layouts.main')

@section('content')

<!-- Hero Section -->
<section class="relative w-full h-[70vh] md:h-[85vh] flex flex-col justify-end text-center pb-16 overflow-hidden bg-white">
    <!-- Background Image -->
    <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Andra & Sarah Wedding" class="absolute inset-0 w-full h-full object-cover object-center">
    
    <!-- Gradient Fade to White (Only at the bottom) -->
    <div class="absolute inset-x-0 bottom-0 h-3/5 bg-gradient-to-t from-white via-white/90 to-transparent pointer-events-none"></div>
    
    <!-- Hero Content (Sitting on white area) -->
    <div class="relative z-10 px-margin-mobile md:px-gutter max-w-4xl mx-auto">
        <span class="font-title-caps text-title-caps text-secondary font-semibold tracking-[0.1em] mb-4 uppercase inline-block">Kisah Nyata</span>
        <h1 class="font-display-lg text-[48px] md:text-[80px] text-primary mb-6 leading-none">Andra & Sarah</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
            Sebuah perayaan cinta yang intim di tengah pelukan alam, memadukan keanggunan klasik dengan sentuhan taman yang memukau.
        </p>
    </div>
</section>

<!-- Main Content -->
<section class="bg-white w-full pt-28 pb-16 md:pt-40 md:pb-24">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            
            <!-- Left Sidebar -->
            <div class="lg:col-span-4 flex flex-col gap-8">
                
                <!-- Details Card -->
                <div class="bg-surface-container-lowest border border-border-subtle rounded-2xl p-6 md:p-8 shadow-[0_4px_20px_rgba(31,27,28,0.04)]">
                    <ul class="flex flex-col gap-6">
                        <li class="flex items-start gap-4">
                            <span class="material-symbols-outlined text-secondary">calendar_today</span>
                            <div>
                                <div class="font-label-sm text-[12px] text-on-surface-variant uppercase tracking-wider mb-1">Tanggal Pernikahan</div>
                                <div class="font-body-md text-on-surface font-medium">12 Oktober 2023</div>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <span class="material-symbols-outlined text-secondary">location_on</span>
                            <div>
                                <div class="font-label-sm text-[12px] text-on-surface-variant uppercase tracking-wider mb-1">Lokasi</div>
                                <div class="font-body-md text-on-surface font-medium">Plataran Bromo, Jawa Timur</div>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <span class="material-symbols-outlined text-secondary">palette</span>
                            <div>
                                <div class="font-label-sm text-[12px] text-on-surface-variant uppercase tracking-wider mb-1">Tema</div>
                                <div class="font-body-md text-on-surface font-medium">Elegant Garden</div>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <span class="material-symbols-outlined text-secondary">groups</span>
                            <div>
                                <div class="font-label-sm text-[12px] text-on-surface-variant uppercase tracking-wider mb-1">Tamu</div>
                                <div class="font-body-md text-on-surface font-medium">150 Undangan (Intimate)</div>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Vendor Terlibat Card -->
                <div class="bg-surface-container-lowest border border-border-subtle rounded-2xl p-6 md:p-8 shadow-[0_4px_20px_rgba(31,27,28,0.04)]">
                    <h3 class="font-headline-md text-headline-md text-primary mb-6">Vendor Terlibat</h3>
                    <ul class="flex flex-col gap-4">
                        <li class="flex justify-between items-center group cursor-pointer border-b border-border-subtle pb-4 last:border-0 last:pb-0">
                            <div>
                                <div class="font-label-sm text-[12px] text-on-surface-variant mb-1">Fotografi & Videografi</div>
                                <div class="font-label-md text-on-surface group-hover:text-primary transition-colors">Lumina Studios</div>
                            </div>
                            <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">chevron_right</span>
                        </li>
                        <li class="flex justify-between items-center group cursor-pointer border-b border-border-subtle pb-4 last:border-0 last:pb-0">
                            <div>
                                <div class="font-label-sm text-[12px] text-on-surface-variant mb-1">Dekorasi</div>
                                <div class="font-label-md text-on-surface group-hover:text-primary transition-colors">Petal & Co.</div>
                            </div>
                            <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">chevron_right</span>
                        </li>
                        <li class="flex justify-between items-center group cursor-pointer border-b border-border-subtle pb-4 last:border-0 last:pb-0">
                            <div>
                                <div class="font-label-sm text-[12px] text-on-surface-variant mb-1">Gaun Pengantin</div>
                                <div class="font-label-md text-on-surface group-hover:text-primary transition-colors">Sapto Djojokartiko Bride</div>
                            </div>
                            <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">chevron_right</span>
                        </li>
                        <li class="flex justify-between items-center group cursor-pointer border-b border-border-subtle pb-4 last:border-0 last:pb-0">
                            <div>
                                <div class="font-label-sm text-[12px] text-on-surface-variant mb-1">Makeup</div>
                                <div class="font-label-md text-on-surface group-hover:text-primary transition-colors">Bubah Alfian</div>
                            </div>
                            <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">chevron_right</span>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Right Content -->
            <div class="lg:col-span-8">
                <h2 class="font-headline-lg text-headline-lg text-[32px] md:text-[40px] text-primary mb-8 leading-tight">Mewujudkan Impian di Bawah Langit Terbuka</h2>
                
                <div class="font-body-md text-body-md text-on-surface-variant space-y-6 leading-relaxed">
                    <p>
                        Bagi Andra dan Sarah, alam selalu menjadi saksi bisu perjalanan cinta mereka. Ketika merencanakan pernikahan, keduanya sepakat menginginkan perayaan yang tak hanya mewah, tetapi juga memiliki kedekatan emosional dengan alam terbuka. Konsep 'Elegant Garden' lahir dari visi tersebut, menggabungkan keindahan pemandangan pegunungan dengan sentuhan dekorasi yang romantis dan tak lekang oleh waktu.
                    </p>
                    <p>
                        Pemilihan lokasi di Plataran Bromo memberikan kanvas latar belakang yang dinamis. Udara sejuk dan hamparan hijau menjadi elemen alami yang memperkuat suasana syahdu selama prosesi akad nikah di pagi hari. Dekorasi didominasi oleh palet warna putih, hijau sage, dan sentuhan warna champagne, menciptakan harmoni yang sempurna dengan lingkungan sekitar.
                    </p>
                </div>

                <!-- Quote Block -->
                <blockquote class="my-12 px-8 py-10 bg-surface-container-low rounded-[24px] text-center text-primary font-display-sm text-[24px] italic leading-relaxed">
                    "Kami menginginkan pernikahan yang terasa seperti pelukan hangat, di mana setiap tamu merasa menjadi bagian dari keluarga besar kami, dikelilingi oleh keindahan alam."
                    <footer class="mt-6 font-label-sm text-[12px] uppercase tracking-widest text-secondary not-italic font-semibold">— Sarah, Sang Pengantin Wanita</footer>
                </blockquote>

                <div class="font-body-md text-body-md text-on-surface-variant space-y-6 leading-relaxed">
                    <p>
                        Menjelang malam, resepsi berubah menjadi perayaan yang magis. Ribuan lampu peri (fairy lights) membentang di atas area makan terbuka, meniru taburan bintang di langit Bromo. Meja panjang dengan centerpiece bunga segar dan lilin menambah kesan intim dan mewah. Setiap detail, mulai dari pilihan menu hingga iringan musik akustik, dikurasi secara khusus untuk memastikan pengalaman tak terlupakan bagi keluarga dan sahabat terdekat.
                    </p>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="bg-surface-white w-full py-16 md:py-24 border-t border-border-subtle">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter">
        
        <div class="text-center mb-12">
            <h2 class="font-headline-lg text-headline-lg text-[32px] text-primary mb-4">Momen yang Terabadikan</h2>
            <p class="font-body-md text-body-md text-on-surface-variant">Kumpulan kilauan memori dari setiap tahapan perayaan cinta Andra dan Sarah.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 auto-rows-[250px]">
            <!-- Tall image left -->
            <div class="md:col-span-1 md:row-span-2 rounded-2xl overflow-hidden bg-surface-dim">
                <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Gallery Image 1" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
            </div>
            <!-- Wide top right -->
            <div class="md:col-span-2 md:row-span-1 rounded-2xl overflow-hidden bg-surface-dim">
                <img src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Gallery Image 2" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
            </div>
            <!-- Square middle right 1 -->
            <div class="md:col-span-1 md:row-span-1 rounded-2xl overflow-hidden bg-surface-dim">
                <img src="https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Gallery Image 3" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
            </div>
            <!-- Square middle right 2 -->
            <div class="md:col-span-1 md:row-span-1 rounded-2xl overflow-hidden bg-surface-dim">
                <img src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Gallery Image 4" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
            </div>
            <!-- Wide bottom -->
            <div class="md:col-span-3 md:row-span-1 rounded-2xl overflow-hidden bg-surface-dim">
                <img src="https://images.unsplash.com/photo-1465225314224-587fc8cb749a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Gallery Image 5" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
            </div>
        </div>

        <div class="flex justify-center mt-12">
            <button class="border border-border-subtle bg-surface-white text-on-surface font-label-md text-label-md px-10 py-3 rounded hover:bg-surface-variant transition-colors">
                Lihat Seluruh Galeri
            </button>
        </div>

    </div>
</section>

<!-- Bottom CTA -->
<section class="bg-[#FAF5F5] py-20 text-center px-margin-mobile">
    <div class="max-w-2xl mx-auto flex flex-col items-center">
        <h2 class="font-headline-lg text-headline-lg md:text-[40px] text-primary mb-6">Wujudkan Kisah Anda Sendiri</h2>
        <p class="font-body-md text-body-md text-on-surface-variant mb-10">
            Setiap pasangan memiliki cerita unik. Mari berdiskusi tentang bagaimana kami dapat membantu merangkai perayaan impian Anda menjadi kenyataan yang indah.
        </p>
        <button class="bg-primary text-on-primary font-label-md text-label-md px-8 py-4 rounded hover:bg-primary-container transition-colors">
            Cek Ketersediaan Tanggal
        </button>
    </div>
</section>

@endsection
