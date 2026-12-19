{{-- Beranda versi ponsel/PWA: menu utama langsung terlihat, konten berupa carousel geser. --}}
@php
    $offer = app(\App\Services\InvitationAccess::class)->publicOffer();
    $user = auth()->user();
    $isCustomer = $user && ! $user->hasRole('admin') && ! $user->vendor;
    $hour = (int) now()->format('H');
    $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 19 ? 'Selamat sore' : 'Selamat malam'));
    $catIcons = ['catering' => 'restaurant', 'dekorasi' => 'yard', 'make-up' => 'brush', 'dokumentasi' => 'photo_camera', 'hiburan' => 'music_note', 'busana' => 'checkroom', 'venue' => 'location_city', 'complete-wedding' => 'diamond'];
    $menu = [
        ['url' => route('invitation.showcase'), 'icon' => 'mail', 'label' => 'Undangan Digital'],
        ['url' => url('/paket'), 'icon' => 'inventory_2', 'label' => 'Pilihan Paket'],
        ['url' => url('/paket/custom'), 'icon' => 'tune', 'label' => 'Bangun Sendiri'],
        ['url' => url('/vendor'), 'icon' => 'storefront', 'label' => 'Vendor'],
        ['url' => url('/portofolio'), 'icon' => 'photo_library', 'label' => 'Portofolio'],
        ['url' => url('/inspirasi'), 'icon' => 'auto_stories', 'label' => 'Inspirasi'],
        $isCustomer
            ? ['url' => route('invitation.checkin'), 'icon' => 'qr_code_scanner', 'label' => 'Scan Tamu']
            : ['url' => $categories->isNotEmpty() ? url('/kategori/' . $categories->first()->slug) : url('/paket'), 'icon' => 'category', 'label' => 'Kategori'],
        $user
            ? ['url' => $user->hasRole('admin') ? url('/admin/dashboard') : ($user->vendor ? url('/mitra') : url('/dashboard')), 'icon' => 'event_note', 'label' => 'Booking Saya']
            : ['url' => route('login'), 'icon' => 'login', 'label' => 'Masuk'],
    ];
@endphp
<style>
    .mh { padding: 18px 16px 8px; color: #2a1c1f; }
    .mh-hello { font-size: 13px; color: #8a7a7d; }
    .mh-title { font-family: 'Playfair Display', serif; font-size: 26px; line-height: 1.2; color: #470519; margin-top: 2px; }
    .mh-search { display: flex; align-items: center; gap: 10px; margin-top: 16px; height: 48px; padding: 0 16px; border-radius: 14px; background: #fff; border: 1px solid #EDE2E3; transition: border-color .15s, box-shadow .15s; }
    .mh-search:focus-within { border-color: #6F1D33; box-shadow: 0 0 0 3px rgba(111,29,51,.12); }
    .mh-search input { flex: 1; min-width: 0; border: 0 !important; outline: none !important; box-shadow: none !important; background: transparent; padding: 0; color: #2a1c1f; -webkit-appearance: none; appearance: none; }
    .mh-search input:focus, .mh-search input:focus-visible { border: 0 !important; outline: none !important; box-shadow: none !important; }
    .mh-search input::-webkit-search-decoration, .mh-search input::-webkit-search-cancel-button { -webkit-appearance: none; }
    .mh-search .material-symbols-outlined { color: #8a7a7d; font-size: 22px; font-variation-settings: 'wght' 300; }

    .mh-menu { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px 6px; margin-top: 22px; }
    .mh-menu a { display: flex; flex-direction: column; align-items: center; gap: 8px; text-align: center; font-size: 11.5px; line-height: 1.25; color: #3d2c2f; font-weight: 500; }
    .mh-menu .ico { width: 54px; height: 54px; border-radius: 18px; display: flex; align-items: center; justify-content: center; background: #fff; border: 1px solid #EFE3E5; color: #470519; transition: transform .12s; }
    .mh-menu .ico .material-symbols-outlined { font-size: 26px; font-variation-settings: 'wght' 300; }
    .mh-menu a:first-child .ico { background: #470519; border-color: #470519; color: #fff; }
    .mh-menu a:active .ico { transform: scale(.93); }

    .mh-promo { position: relative; display: block; margin: 26px 16px 0; border-radius: 20px; overflow: hidden; background: #470519; color: #fff; padding: 20px 18px; }
    .mh-promo::after { content: ''; position: absolute; right: -40px; top: -40px; width: 160px; height: 160px; border-radius: 50%; border: 1px solid rgba(255,255,255,.14); box-shadow: 0 0 0 22px rgba(255,255,255,.04); }
    .mh-promo small { font-size: 10.5px; letter-spacing: .16em; text-transform: uppercase; color: #E9C99A; }
    .mh-promo p.t { font-family: 'Playfair Display', serif; font-size: 20px; line-height: 1.25; margin-top: 6px; max-width: 250px; }
    .mh-promo p.d { font-size: 12.5px; color: rgba(255,255,255,.75); margin-top: 6px; max-width: 270px; }
    .mh-promo span.cta { display: inline-flex; align-items: center; gap: 4px; margin-top: 14px; font-size: 13px; font-weight: 600; color: #fff; border-bottom: 1px solid rgba(255,255,255,.5); padding-bottom: 2px; }

    .mh-sec { margin-top: 30px; }
    .mh-head { display: flex; align-items: baseline; justify-content: space-between; padding: 0 16px; margin-bottom: 12px; }
    .mh-head h2 { font-family: 'Playfair Display', serif; font-size: 19px; color: #2a1c1f; }
    .mh-head a { font-size: 13px; color: #470519; font-weight: 600; }
    .mh-rail { display: flex; gap: 12px; overflow-x: auto; padding: 0 16px 4px; scroll-snap-type: x mandatory; scroll-padding: 0 16px; scrollbar-width: none; }
    .mh-rail::-webkit-scrollbar { display: none; }
    .mh-rail > * { scroll-snap-align: start; flex-shrink: 0; }
    .mh-chip { display: inline-flex; align-items: center; gap: 6px; height: 38px; padding: 0 14px; border-radius: 999px; background: #fff; border: 1px solid #EDE2E3; font-size: 13px; color: #3d2c2f; white-space: nowrap; }
    .mh-chip .material-symbols-outlined { font-size: 18px; color: #8A6B3F; font-variation-settings: 'wght' 300; }
    .mh-card { width: 76%; max-width: 300px; border-radius: 18px; overflow: hidden; background: #fff; border: 1px solid #EFE5E6; }
    .mh-card .img { aspect-ratio: 4/3; background: #F3EAEA; overflow: hidden; }
    .mh-card .img img { width: 100%; height: 100%; object-fit: cover; }
    .mh-card .b { padding: 12px 14px 14px; }
    .mh-card .n { font-weight: 600; font-size: 14.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .mh-card .s { font-size: 12px; color: #8a7a7d; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .mh-card .p { font-size: 14px; color: #470519; font-weight: 700; margin-top: 8px; }
    .mh-vendor { width: 132px; text-align: center; }
    .mh-vendor .av { width: 132px; height: 132px; border-radius: 18px; overflow: hidden; background: #F3EAEA; display: flex; align-items: center; justify-content: center; font-family: 'Playfair Display', serif; font-size: 34px; color: #470519; }
    .mh-vendor .av img { width: 100%; height: 100%; object-fit: cover; }
    .mh-vendor p { font-size: 13px; font-weight: 600; margin-top: 8px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #2a1c1f; }
    .mh-vendor small { font-size: 11.5px; color: #8a7a7d; }
    .mh-story { width: 62%; max-width: 240px; }
    .mh-story .img { aspect-ratio: 4/5; border-radius: 18px; overflow: hidden; background: #F3EAEA; }
    .mh-story .img img { width: 100%; height: 100%; object-fit: cover; }
    .mh-story p { font-size: 13.5px; font-weight: 600; margin-top: 8px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #2a1c1f; }
    .mh-story small { font-size: 12px; color: #8a7a7d; }
</style>

<div class="m-only" style="padding-bottom:12px">
    <div class="mh">
        <p class="mh-hello">{{ $greeting }}{{ $user ? ', ' . \Illuminate\Support\Str::of((string) ($user->full_name ?: $user->email))->before(' ') : '' }}</p>
        <h1 class="mh-title">{{ \App\Support\SiteContent::text('home_hero_title') }}</h1>

        <form method="GET" action="{{ url('/vendor') }}" class="mh-search" role="search">
            <span class="material-symbols-outlined">search</span>
            <input type="search" name="q" placeholder="Cari vendor, dekorasi, katering…" aria-label="Cari vendor" enterkeyhint="search">
        </form>

        <nav class="mh-menu" aria-label="Menu utama">
            @foreach($menu as $item)
            <a href="{{ $item['url'] }}"><span class="ico"><span class="material-symbols-outlined">{{ $item['icon'] }}</span></span>{{ $item['label'] }}</a>
            @endforeach
        </nav>
    </div>

    <a href="{{ route('invitation.showcase') }}" class="mh-promo">
        <small>{{ $offer['is_free'] ? 'Gratis' : 'Undangan Digital' }} &middot; {{ count(\App\Support\InvitationTemplates::TEMPLATES) }} template</small>
        <p class="t">Undangan digital dengan subdomain pribadi</p>
        <p class="d">RSVP, musik latar, galeri, amplop digital, dan QR kehadiran tamu.</p>
        <span class="cta">Lihat template <span class="material-symbols-outlined" style="font-size:16px">arrow_forward</span></span>
    </a>

    @if($categories->isNotEmpty())
    <section class="mh-sec">
        <div class="mh-head"><h2>Layanan</h2></div>
        <div class="mh-rail">
            @foreach($categories as $category)
            <a href="{{ url('/kategori/' . $category->slug) }}" class="mh-chip"><span class="material-symbols-outlined">{{ $category->icon ?: ($catIcons[$category->slug] ?? 'radio_button_checked') }}</span>{{ $category->name }}</a>
            @endforeach
        </div>
    </section>
    @endif

    @if($featuredPackages->isNotEmpty())
    <section class="mh-sec">
        <div class="mh-head"><h2>Paket Pilihan</h2><a href="{{ url('/paket') }}">Semua</a></div>
        <div class="mh-rail">
            @foreach($featuredPackages as $package)
            <a href="{{ url('/paket/' . $package->slug) }}" class="mh-card">
                <div class="img">@include('partials.photo', ['src' => $package->cover_url, 'alt' => $package->name, 'class' => ''])</div>
                <div class="b">
                    <p class="n">{{ $package->name }}</p>
                    <p class="s">{{ $package->vendor?->name ?? ($package->category?->name ?? '') }}</p>
                    @if($package->base_price)<p class="p">Rp {{ number_format($package->base_price, 0, ',', '.') }}</p>@endif
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif

    @if($featuredVendors->isNotEmpty())
    <section class="mh-sec">
        <div class="mh-head"><h2>Vendor Terverifikasi</h2><a href="{{ url('/vendor') }}">Semua</a></div>
        <div class="mh-rail">
            @foreach($featuredVendors as $vendor)
            <a href="{{ url('/vendor/' . $vendor->slug) }}" class="mh-vendor">
                <div class="av">
                    @if($vendor->cover_url || $vendor->logo_url)<img src="{{ $vendor->cover_url ?? $vendor->logo_url }}" alt="{{ $vendor->name }}" loading="lazy">@else{{ mb_substr($vendor->name, 0, 1) }}@endif
                </div>
                <p>{{ $vendor->name }}</p>
                <small>{{ $vendor->city }}</small>
            </a>
            @endforeach
        </div>
    </section>
    @endif

    @if($featuredPortfolios->isNotEmpty())
    <section class="mh-sec">
        <div class="mh-head"><h2>Pernikahan Nyata</h2><a href="{{ url('/portofolio') }}">Semua</a></div>
        <div class="mh-rail">
            @foreach($featuredPortfolios as $portfolio)
            <a href="{{ $portfolio->vendor ? url('/vendor/' . $portfolio->vendor->slug) : url('/portofolio') }}" class="mh-story">
                <div class="img"><img src="{{ $portfolio->cover_url }}" alt="{{ $portfolio->title }}" loading="lazy"></div>
                <p>{{ $portfolio->title }}</p>
                <small>{{ $portfolio->location }}</small>
            </a>
            @endforeach
        </div>
    </section>
    @endif
</div>
