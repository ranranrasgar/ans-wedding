@extends('layouts.main')

@section('content')
@php
    $ctaUrl = auth()->check() ? route('invitation.edit') : route('register');
    $ctaLabel = auth()->check() ? 'Buat Undangan Saya' : ($offer['is_free'] ? 'Daftar Gratis & Buat Undangan' : 'Daftar & Mulai Rancang');
    $firstTemplate = array_key_first($templates);
    $features = [
        ['link', 'Subdomain pribadi', 'Alamat cantik seperti nama-kalian.answedding.com, siap dibagikan lewat WhatsApp.'],
        ['person_pin', 'Nama tamu otomatis', 'Tambahkan ?to=Nama di link, sampul undangan menyapa setiap tamu.'],
        ['how_to_reg', 'RSVP & ucapan', 'Tamu konfirmasi kehadiran dan menulis doa; Anda pantau dari dashboard.'],
        ['music_note', 'Musik latar', 'Pilih musik bawaan, upload MP3, atau tempel link YouTube.'],
        ['photo_library', 'Galeri album', 'Foto & video prewedding hingga resepsi dalam satu album online.'],
        ['redeem', 'Amplop digital', 'Nomor rekening dengan tombol salin dan alamat kirim kado.'],
    ];
@endphp
@include('undangan.partials.phone-frame-style')
<style>
    .ud-hero { display: grid; gap: 32px; align-items: center; }
    @media (min-width: 1024px) { .ud-hero { grid-template-columns: minmax(0, 1fr) minmax(0, 420px); } }
    .ud-stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .ud-stats div { border: 1px solid #E9E0E1; background: #fff; border-radius: 18px; padding: 18px; }
    .ud-stats b { display: block; font-size: 26px; color: #470519; font-family: 'Playfair Display', serif; }
    .ud-stats span { font-size: 12px; color: #6b5b5d; }
    .ud-studio { display: grid; gap: 28px; align-items: start; }
    @media (min-width: 1024px) { .ud-studio { grid-template-columns: minmax(0, 1fr) 340px; } .ud-sticky { position: sticky; top: 100px; } }
    .ud-card.is-active { border-color: #470519; box-shadow: 0 0 0 2px #470519; }
    .ud-now { text-align: center; font-size: 13px; }
    .ud-pill { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 999px; font-size: 12px; font-weight: 700; letter-spacing: .04em; }
    .ud-pill.is-free { background: #DCFCE7; color: #166534; }
    .ud-pill.is-paid { background: #FDF0E1; color: #7A4B17; }
    .ud-grid { display: grid; gap: 16px; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); }
    .ud-card { border: 1px solid #E9E0E1; border-radius: 18px; background: #fff; overflow: hidden; display: flex; flex-direction: column; transition: box-shadow .2s, transform .2s; cursor: pointer; }
    .ud-card:hover { box-shadow: 0 18px 40px -24px rgba(71,5,25,.45); transform: translateY(-2px); }
    .ud-card-thumb { position: relative; height: 150px; overflow: hidden; }
    .ud-card-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .ud-card-thumb span, .ud-pro-pill { display: inline-block; font-size: 10px; font-weight: 700; letter-spacing: .1em; padding: 3px 9px; border-radius: 999px; background: #1f1b1c; color: #f3d9a4; }
    .ud-card-thumb span { position: absolute; top: 10px; left: 10px; }
    .ud-card-swatch { height: 88px; display: flex; align-items: flex-end; padding: 12px; gap: 6px; }
    .ud-card-swatch span { width: 20px; height: 20px; border-radius: 999px; border: 2px solid rgba(255,255,255,.7); }
    .ud-feature { display: grid; gap: 16px; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); }
    .ud-step { counter-increment: udstep; }
    .ud-step::before { content: counter(udstep); display: inline-flex; width: 32px; height: 32px; border-radius: 999px; background: #470519; color: #fff; align-items: center; justify-content: center; font-weight: 700; margin-bottom: 10px; }
</style>

<div x-data="{ tpl: @js($firstTemplate), device: 'iphone', demoBase: @js(url('/undangan-digital/demo')), names: @js(collect($templates)->map(fn ($t) => $t['name'])), show(key) { this.tpl = key; if (window.innerWidth < 1024) document.getElementById('demo-phone').scrollIntoView({ behavior: 'smooth', block: 'center' }); } }"
     x-init="$nextTick(() => { $refs.demo.src = demoBase + '/' + tpl; })">

    <!-- Hero -->
    <section class="max-w-container-max mx-auto px-gutter py-xl md:py-section-desktop">
        <div class="ud-hero">
            <div class="space-y-6">
                <span class="ud-pill {{ $offer['is_free'] ? 'is-free' : 'is-paid' }}">
                    <span class="material-symbols-outlined" style="font-size:16px">{{ $offer['is_free'] ? 'redeem' : 'workspace_premium' }}</span>
                    {{ $offer['headline'] }}
                </span>
                <h1 class="font-display-lg text-4xl md:text-display-lg text-primary leading-tight">Undangan Digital yang Elegan, Siap Dibagikan dalam Hitungan Menit</h1>
                <p class="font-body-lg text-lg text-on-surface-variant max-w-xl">{{ $offer['detail'] }}</p>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ $ctaUrl }}" class="bg-primary text-on-primary font-label-md text-sm px-7 py-3.5 rounded-full hover:bg-primary-container transition-colors shadow-sm">{{ $ctaLabel }}</a>
                    <a href="#template" class="border border-primary text-primary font-label-md text-sm px-6 py-3.5 rounded-full hover:bg-primary hover:text-on-primary transition-colors">Lihat {{ count($templates) }} Template</a>
                </div>
                @guest
                <p class="text-sm text-on-surface-variant">Sudah punya akun? <a href="{{ route('login') }}" class="text-primary font-semibold underline">Masuk</a></p>
                @endguest
            </div>

            <div class="ud-stats">
                <div><b>{{ count($templates) }}</b><span>template siap pakai, {{ collect($templates)->where('tier', 'pro')->count() }} di antaranya desain Pro</span></div>
                <div><b>RSVP</b><span>konfirmasi hadir & ucapan tamu langsung masuk dashboard</span></div>
                <div><b>?to=</b><span>nama tamu otomatis di sampul setiap undangan</span></div>
                <div><b>♫</b><span>musik bawaan, upload MP3, atau link YouTube</span></div>
            </div>
        </div>
    </section>

    <!-- Galeri Template -->
    <section id="template" class="max-w-container-max mx-auto px-gutter py-xl md:py-section-desktop bg-surface-container-low rounded-xl">
        <div class="text-center mb-10">
            <h2 class="font-headline-lg text-3xl text-primary">Pilih Desain Favorit Anda</h2>
            <p class="text-on-surface-variant mt-2">Klik template mana saja, pratinjau ponsel di samping langsung berganti.</p>
        </div>
        <div class="ud-studio">
        <div>
        <p class="text-sm font-semibold text-on-surface mb-3">Template Gratis</p>
        <div class="ud-grid">
            @foreach(collect($templates)->filter(fn ($t) => ($t['tier'] ?? null) !== 'pro') as $key => $tpl)
            <div class="ud-card" :class="tpl === @js($key) && 'is-active'" @click="show(@js($key))">
                @if(! empty($tpl['thumbnail']))
                <div class="ud-card-thumb"><img src="{{ asset($tpl['thumbnail']) }}" alt="" loading="lazy"><span>PRO</span></div>
                @else
                <div class="ud-card-swatch" style="background: linear-gradient(135deg, {{ $tpl['surface_color'] }} 0%, {{ $tpl['surface_color'] }} 45%, {{ $tpl['primary_color'] }} 100%)">
                    <span style="background: {{ $tpl['primary_color'] }}"></span>
                    <span style="background: {{ $tpl['accent_color'] }}"></span>
                    <span style="background: {{ $tpl['surface_color'] }}"></span>
                </div>
                @endif
                <div class="p-4 flex-1 flex flex-col gap-2">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-secondary">{{ \App\Support\InvitationTemplates::layoutLabel($tpl['layout'] ?? 'classic') }}</span>
                    <h3 class="font-semibold text-on-surface">{{ $tpl['name'] }}</h3>
                    <p class="text-xs text-on-surface-variant flex-1">{{ $tpl['tagline'] }}</p>
                    <div class="flex items-center gap-3 pt-2">
                        <button type="button" class="text-xs font-semibold text-primary underline">Lihat di ponsel</button>
                        <a href="{{ url('/undangan-digital/demo/' . $key) }}" target="_blank" rel="noopener" @click.stop class="text-xs text-on-surface-variant hover:text-primary">Buka penuh &nearr;</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @php $proTemplates = collect($templates)->filter(fn ($t) => ($t['tier'] ?? null) === 'pro'); @endphp
        @if($proTemplates->isNotEmpty())
        <div id="template-pro" class="text-center" style="margin:48px 0 24px">
            <span class="ud-pro-pill">PRO</span>
            <h2 class="font-headline-lg text-3xl text-primary" style="margin-top:10px">Koleksi Pro &middot; {{ $proTemplates->count() }} Desain Kala</h2>
            <p class="text-on-surface-variant mt-2">Desain editorial premium dengan warna & huruf khasnya sendiri. Khusus pengguna Pro atau klien yang sudah memesan minimal 1 paket.</p>
        </div>
        <div class="ud-grid">
            @foreach($proTemplates as $key => $tpl)
            <div class="ud-card" :class="tpl === @js($key) && 'is-active'" @click="show(@js($key))">
                @if(! empty($tpl['thumbnail']))
                <div class="ud-card-thumb"><img src="{{ asset($tpl['thumbnail']) }}" alt="" loading="lazy"><span>PRO</span></div>
                @else
                <div class="ud-card-swatch" style="background: linear-gradient(135deg, {{ $tpl['surface_color'] }} 0%, {{ $tpl['surface_color'] }} 45%, {{ $tpl['primary_color'] }} 100%)">
                    <span style="background: {{ $tpl['primary_color'] }}"></span>
                    <span style="background: {{ $tpl['accent_color'] }}"></span>
                    <span style="background: {{ $tpl['surface_color'] }}"></span>
                </div>
                @endif
                <div class="p-4 flex-1 flex flex-col gap-2">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-secondary">{{ \App\Support\InvitationTemplates::layoutLabel($tpl['layout'] ?? 'classic') }}</span>
                    <h3 class="font-semibold text-on-surface">{{ $tpl['name'] }}</h3>
                    <p class="text-xs text-on-surface-variant flex-1">{{ $tpl['tagline'] }}</p>
                    <div class="flex items-center gap-3 pt-2">
                        <button type="button" class="text-xs font-semibold text-primary underline">Lihat di ponsel</button>
                        <a href="{{ url('/undangan-digital/demo/' . $key) }}" target="_blank" rel="noopener" @click.stop class="text-xs text-on-surface-variant hover:text-primary">Buka penuh &nearr;</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
        </div>
            <!-- Pratinjau ponsel menempel di kanan saat daftar template di-scroll -->
            <aside id="demo-phone" class="ud-sticky flex flex-col items-center gap-3">
                <div class="inv-device-toggle" role="group" aria-label="Pilih perangkat">
                    <button type="button" @click="device = 'iphone'" :class="device === 'iphone' && 'is-active'">iPhone</button>
                    <button type="button" @click="device = 'android'" :class="device === 'android' && 'is-active'">Android</button>
                </div>
                <div class="inv-device" :class="device === 'iphone' ? 'is-iphone' : 'is-android'">
                    <div class="inv-device-btn inv-device-btn-a"></div>
                    <div class="inv-device-btn inv-device-btn-b"></div>
                    <div class="inv-device-screen">
                        <div class="inv-device-status">
                            <span>9:41</span>
                            <span class="inv-device-cam"></span>
                            <span class="inv-device-icons">
                                <svg viewBox="0 0 18 12" width="15" height="10" fill="currentColor" aria-hidden="true"><rect x="0" y="8" width="3" height="4" rx="1"/><rect x="5" y="5.5" width="3" height="6.5" rx="1"/><rect x="10" y="3" width="3" height="9" rx="1"/><rect x="15" y="0" width="3" height="12" rx="1"/></svg>
                                <svg viewBox="0 0 26 12" width="22" height="10" fill="none" stroke="currentColor" aria-hidden="true"><rect x=".5" y=".5" width="22" height="11" rx="3"/><rect x="2.5" y="2.5" width="16" height="7" rx="1.5" fill="currentColor" stroke="none"/><path d="M24.5 4v4" stroke-linecap="round"/></svg>
                            </span>
                        </div>
                        <div class="inv-device-viewport">
                            <iframe x-ref="demo" :src="demoBase + '/' + tpl" src="{{ url('/undangan-digital/demo/' . $firstTemplate) }}" title="Contoh undangan digital"></iframe>
                        </div>
                        <div class="inv-device-home"><span></span></div>
                    </div>
                </div>
                <p class="ud-now"><span class="text-on-surface-variant">Sedang dilihat:</span> <strong class="text-primary" x-text="names[tpl]"></strong></p>
                <div class="flex items-center gap-3">
                    <a :href="demoBase + '/' + tpl" target="_blank" rel="noopener" class="text-xs font-semibold text-primary underline">Buka penuh &nearr;</a>
                    <a href="{{ $ctaUrl }}" class="bg-primary text-on-primary text-xs font-semibold px-4 py-2 rounded-full">Pakai Template Ini</a>
                </div>
                <p class="text-xs text-on-surface-variant">Contoh berisi data fiktif. Coba geser layar & klik "Buka Undangan".</p>
            </aside>
        </div>
    </section>

    <!-- Fitur -->
    <section class="max-w-container-max mx-auto px-gutter py-xl md:py-section-desktop">
        <h2 class="font-headline-lg text-3xl text-primary text-center mb-10">Semua yang Dibutuhkan Undangan Modern</h2>
        <div class="ud-feature">
            @foreach($features as [$icon, $title, $desc])
            <div class="p-6 rounded-2xl border border-border-subtle bg-surface-white">
                <span class="material-symbols-outlined text-secondary text-3xl">{{ $icon }}</span>
                <h3 class="font-semibold text-on-surface mt-2">{{ $title }}</h3>
                <p class="text-sm text-on-surface-variant mt-1">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Cara Kerja -->
    <section class="max-w-container-max mx-auto px-gutter py-xl md:py-section-desktop bg-surface-container-low rounded-xl" style="counter-reset: udstep">
        <h2 class="font-headline-lg text-3xl text-primary text-center mb-10">3 Langkah Mudah</h2>
        <div class="ud-feature">
            <div class="ud-step p-6"><h3 class="font-semibold">Daftar akun</h3><p class="text-sm text-on-surface-variant mt-1">Gunakan email atau akun Google Anda.</p></div>
            <div class="ud-step p-6"><h3 class="font-semibold">Pilih template & isi data</h3><p class="text-sm text-on-surface-variant mt-1">Nama mempelai, jadwal acara, foto, musik, dan amplop digital.</p></div>
            <div class="ud-step p-6"><h3 class="font-semibold">Bagikan ke tamu</h3><p class="text-sm text-on-surface-variant mt-1">{{ $offer['is_free'] ? 'Link publik & subdomain langsung aktif.' : 'Link publik & subdomain aktif sesuai ketentuan di atas.' }}</p></div>
        </div>
        <div class="text-center mt-8">
            <a href="{{ $ctaUrl }}" class="inline-block bg-primary text-on-primary font-label-md text-sm px-8 py-3.5 rounded-full hover:bg-primary-container transition-colors shadow-sm">{{ $ctaLabel }}</a>
        </div>
    </section>
</div>
@endsection
