{{-- Tampilan ponsel/PWA ala aplikasi native: app bar atas, tab bar bawah, lembar menu "Akun".
     Hanya aktif di layar < 768px; tampilan desktop tidak berubah. --}}
@php
    $mUndanganActive = request()->is('undangan', 'undangan/*');
    $mAkunActive = ! $mUndanganActive && request()->is(
        'dashboard', 'dashboard/*', 'profile', 'notifikasi',
        'favorit', 'pesan', 'pesan/*', 'album', 'mulai', 'mulai/*',
        'undangan-saya', 'undangan-saya/*', 'booking', 'booking/*', 'mitra', 'mitra/*', 'admin', 'admin/*'
    );
    $tabs = [
        ['url' => url('/'), 'icon' => 'home', 'label' => 'Beranda', 'active' => request()->is('/')],
        ['url' => url('/paket'), 'icon' => 'inventory_2', 'label' => 'Paket', 'active' => request()->is('paket', 'paket/*', 'kategori/*')],
        ['url' => route('invitation.showcase'), 'icon' => 'mail', 'label' => 'Undangan', 'active' => $mUndanganActive],
        ['url' => url('/vendor'), 'icon' => 'storefront', 'label' => 'Vendor', 'active' => request()->is('vendor', 'vendor/*')],
    ];
    $isHome = request()->is('/');
    $isCatalogSearch = request()->is('paket', 'vendor');
    $catalogAction = request()->is('paket') ? url('/paket') : url('/vendor');
    $catalogPlaceholder = request()->is('paket') ? 'Cari paket...' : 'Cari vendor...';
    $preservedQuery = \Illuminate\Support\Arr::except(request()->query(), ['q', 'page']);
    $hasExtraFilter = collect($preservedQuery)->filter(fn ($v) => is_array($v) ? count($v) > 0 : filled($v))->isNotEmpty();
@endphp
<style>
    @media (max-width: 767px) {
        html { -webkit-text-size-adjust: 100%; touch-action: manipulation; }
        body { -webkit-tap-highlight-color: transparent; padding-bottom: calc(68px + env(safe-area-inset-bottom)); background: #FFF8F8; }
        body > header.site-header, body > footer.site-footer { display: none !important; }
        /* iOS memperbesar layar saat input < 16px difokuskan */
        input, select, textarea { font-size: 16px !important; }
        .d-only { display: none !important; }

        .ma-bar { position: sticky; top: 0; z-index: 50; display: flex; align-items: center; gap: 6px; height: 56px; padding: env(safe-area-inset-top) 8px 0;
                  box-sizing: content-box; background: rgba(255,248,248,.92); -webkit-backdrop-filter: saturate(180%) blur(16px); backdrop-filter: saturate(180%) blur(16px);
                  border-bottom: 1px solid rgba(71,5,25,.06); }
        .ma-bar img { height: 30px; }
        .ma-iconbtn { position: relative; width: 38px; height: 38px; flex-shrink: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 12px; color: #2a1c1f; background: none; border: 0; }
        .ma-iconbtn:active { background: rgba(71,5,25,.06); }
        .ma-iconbtn .material-symbols-outlined { font-size: 24px; font-variation-settings: 'wght' 300; }
        .ma-search { flex: 1; min-width: 0; display: flex; align-items: center; gap: 6px; height: 40px; padding: 0 12px; border-radius: 999px;
                     background: #fff; border: 1px solid rgba(71,5,25,.14); transition: border-color .15s, box-shadow .15s; }
        .ma-search:focus-within { border-color: #6F1D33; box-shadow: 0 0 0 2px rgba(111,29,51,.12); }
        .ma-search .material-symbols-outlined { font-size: 18px; color: #8a7a7d; flex-shrink: 0; }
        .ma-search input { width: 100%; min-width: 0; border: 0 !important; outline: none !important; box-shadow: none !important; background: transparent; padding: 0; color: #2a1c1f; -webkit-appearance: none; appearance: none; }
        .ma-search input:focus, .ma-search input:focus-visible { border: 0 !important; outline: none !important; box-shadow: none !important; }
        .ma-search input::-webkit-search-decoration, .ma-search input::-webkit-search-cancel-button { -webkit-appearance: none; }
        .ma-filter-dot { position: absolute; top: 7px; right: 7px; width: 7px; height: 7px; border-radius: 50%; background: #6F1D33; }

        .ma-tabs { position: fixed; left: 0; right: 0; bottom: 0; z-index: 55; display: grid; grid-template-columns: repeat(5, 1fr);
                   padding: 6px 4px calc(6px + env(safe-area-inset-bottom)); background: rgba(255,255,255,.96);
                   -webkit-backdrop-filter: saturate(180%) blur(16px); backdrop-filter: saturate(180%) blur(16px); border-top: 1px solid rgba(71,5,25,.08); }
        .ma-tab { position: relative; display: flex; flex-direction: column; align-items: center; gap: 2px; padding: 4px 0; color: #7d6b6e; font-size: 10.5px; font-weight: 500; letter-spacing: .01em; background: none; border: 0; }
        .ma-tab .material-symbols-outlined { font-size: 25px; font-variation-settings: 'FILL' 0, 'wght' 300; transition: transform .15s; }
        .ma-tab.is-active { color: #470519; font-weight: 600; }
        .ma-tab.is-active .material-symbols-outlined { font-variation-settings: 'FILL' 1, 'wght' 400; }
        .ma-tab.is-active::before { content: ''; position: absolute; top: -6px; width: 22px; height: 2px; border-radius: 2px; background: #470519; }
        .ma-tab:active .material-symbols-outlined { transform: scale(.9); }

        .ma-sheet-bg { position: fixed; inset: 0; z-index: 70; background: rgba(20,8,11,.45); }
        .ma-sheet { position: fixed; left: 0; right: 0; bottom: 0; z-index: 71; max-height: 86vh; overflow-y: auto; background: #fff; border-radius: 22px 22px 0 0;
                    padding: 8px 16px calc(20px + env(safe-area-inset-bottom)); }
        .ma-sheet .grab { width: 38px; height: 4px; border-radius: 4px; background: #E3D7D9; margin: 4px auto 14px; }
        .ma-sheet h3 { font-size: 11px; letter-spacing: .14em; text-transform: uppercase; color: #8a7a7d; margin: 18px 4px 6px; font-weight: 600; }
        .ma-list { border-radius: 16px; background: #FBF6F6; overflow: hidden; }
        .ma-row { display: flex; align-items: center; gap: 14px; width: 100%; padding: 14px 14px; font-size: 15px; color: #2a1c1f; background: none; border: 0; text-align: left; }
        .ma-row + .ma-row { border-top: 1px solid #F0E6E7; }
        .ma-row:active { background: #F3E9EA; }
        .ma-row .material-symbols-outlined { font-size: 22px; color: #470519; font-variation-settings: 'wght' 300; }
        .ma-row .chev { margin-left: auto; color: #c4b6b8 !important; font-size: 20px !important; }
        .ma-user { display: flex; align-items: center; gap: 12px; padding: 6px 4px 4px; }
        .ma-avatar { width: 46px; height: 46px; border-radius: 50%; background: #470519; color: #fff; display: flex; align-items: center; justify-content: center; font-family: 'Playfair Display', serif; font-size: 20px; }
    }
    @media (min-width: 768px) { .m-only { display: none !important; } }
</style>

<div class="m-only" x-data="{ sheet: false }" @keydown.escape.window="sheet = false">
    {{-- App bar --}}
    <div class="ma-bar">
        @if($isHome)
            <a href="{{ url('/') }}" style="display:flex;align-items:center"><img src="{{ $siteLogo }}" alt="{{ $site['site_name'] }}"></a>
            <span style="flex:1"></span>
            @auth
                @if(! auth()->user()->hasRole('admin') && ! auth()->user()->vendor)
                <a href="{{ route('invitation.checkin') }}" class="ma-iconbtn" aria-label="Scan kehadiran tamu"><span class="material-symbols-outlined">qr_code_scanner</span></a>
                @endif
                @include('partials.notification-bell', ['variant' => 'mobile'])
            @endauth
            <button type="button" class="ma-iconbtn" @click="sheet = true" aria-label="Menu akun"><span class="material-symbols-outlined">account_circle</span></button>
        @elseif($isCatalogSearch)
            <button type="button" class="ma-iconbtn" aria-label="Kembali"
                    onclick="history.length > 1 && document.referrer.indexOf(location.host) !== -1 ? history.back() : location.href='{{ url('/') }}'">
                <span class="material-symbols-outlined">arrow_back_ios_new</span>
            </button>
            <form method="GET" action="{{ $catalogAction }}" class="ma-search" role="search">
                @foreach($preservedQuery as $k => $v)
                    @if(is_array($v))
                        @foreach($v as $item)
                            @if(filled($item))<input type="hidden" name="{{ $k }}[]" value="{{ $item }}">@endif
                        @endforeach
                    @elseif(filled($v))
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endif
                @endforeach
                <span class="material-symbols-outlined" aria-hidden="true">search</span>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $catalogPlaceholder }}" aria-label="{{ $catalogPlaceholder }}">
            </form>
            <button type="button" class="ma-iconbtn" @click="$dispatch('toggle-catalog-filter')" aria-label="Buka filter">
                <span class="material-symbols-outlined">filter_alt</span>
                @if($hasExtraFilter)<span class="ma-filter-dot" aria-hidden="true"></span>@endif
            </button>
            @include('partials.notification-bell', ['variant' => 'mobile'])
            <button type="button" class="ma-iconbtn" @click="sheet = true" aria-label="Menu akun"><span class="material-symbols-outlined">account_circle</span></button>
        @else
            <button type="button" class="ma-iconbtn" aria-label="Kembali"
                    onclick="history.length > 1 && document.referrer.indexOf(location.host) !== -1 ? history.back() : location.href='{{ url('/') }}'">
                <span class="material-symbols-outlined">arrow_back_ios_new</span>
            </button>
            <a href="{{ url('/') }}" style="flex:1;display:flex;justify-content:center"><img src="{{ $siteLogo }}" alt="{{ $site['site_name'] }}"></a>
            @include('partials.notification-bell', ['variant' => 'mobile'])
            <button type="button" class="ma-iconbtn" @click="sheet = true" aria-label="Menu akun"><span class="material-symbols-outlined">account_circle</span></button>
        @endif
    </div>

    {{-- Tab bar --}}
    <nav class="ma-tabs" aria-label="Navigasi utama">
        @foreach($tabs as $tab)
        <a href="{{ $tab['url'] }}" class="ma-tab {{ $tab['active'] ? 'is-active' : '' }}" @if($tab['active']) aria-current="page" @endif>
            <span class="material-symbols-outlined">{{ $tab['icon'] }}</span>{{ $tab['label'] }}
        </a>
        @endforeach
        <button type="button" class="ma-tab {{ $mAkunActive ? 'is-active' : '' }}" @click="sheet = true">
            <span class="material-symbols-outlined">person</span>Akun
        </button>
    </nav>

    {{-- Lembar menu Akun --}}
    <div class="ma-sheet-bg" x-show="sheet" x-cloak x-transition.opacity @click="sheet = false"></div>
    <div class="ma-sheet" x-show="sheet" x-cloak role="dialog" aria-modal="true" aria-label="Menu akun"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">
        <div class="grab"></div>
        @auth
            @php $displayName = auth()->user()->full_name ?: auth()->user()->email ?: 'Akun'; @endphp
            <div class="ma-user">
                <div class="ma-avatar">{{ mb_strtoupper(mb_substr((string) $displayName, 0, 1)) }}</div>
                <div style="min-width:0">
                    <p style="font-weight:600;font-size:16px;color:#2a1c1f;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $displayName }}</p>
                    <p style="font-size:13px;color:#8a7a7d;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <h3>Akun</h3>
            <div class="ma-list">
                <a href="{{ $homeUrl }}" class="ma-row"><span class="material-symbols-outlined">space_dashboard</span>Dashboard Saya<span class="material-symbols-outlined chev">chevron_right</span></a>
                @if(auth()->user()->hasRole('admin'))
                <a href="{{ route('admin.chat.index') }}" class="ma-row"><span class="material-symbols-outlined">forum</span>Pesan Support<span class="material-symbols-outlined chev">chevron_right</span></a>
                @elseif(auth()->user()->vendor)
                <a href="{{ route('mitra.chat.index') }}" class="ma-row"><span class="material-symbols-outlined">chat</span>Pesan Customer<span class="material-symbols-outlined chev">chevron_right</span></a>
                @else
                <a href="{{ route('favorites.index') }}" class="ma-row"><span class="material-symbols-outlined">favorite</span>Favorit Saya<span class="material-symbols-outlined chev">chevron_right</span></a>
                <a href="{{ route('chat.index') }}" class="ma-row"><span class="material-symbols-outlined">chat</span>Pesan<span class="material-symbols-outlined chev">chevron_right</span></a>
                <a href="{{ route('album.index') }}" class="ma-row"><span class="material-symbols-outlined">photo_library</span>Album Pengantin<span class="material-symbols-outlined chev">chevron_right</span></a>
                <a href="{{ route('onboarding') }}" class="ma-row"><span class="material-symbols-outlined">tune</span>Rencana Pernikahan<span class="material-symbols-outlined chev">chevron_right</span></a>
                @endif
                <a href="{{ route('notifications.index') }}" class="ma-row"><span class="material-symbols-outlined">notifications</span>Notifikasi Saya<span class="material-symbols-outlined chev">chevron_right</span></a>
                @if(! auth()->user()->hasRole('admin') && ! auth()->user()->vendor)
                <a href="{{ route('invitation.edit') }}" class="ma-row"><span class="material-symbols-outlined">edit_note</span>Undangan Saya<span class="material-symbols-outlined chev">chevron_right</span></a>
                <a href="{{ route('invitation.checkin') }}" class="ma-row"><span class="material-symbols-outlined">qr_code_scanner</span>Scan Kehadiran Tamu<span class="material-symbols-outlined chev">chevron_right</span></a>
                @endif
            </div>
        @else
            <p style="font-family:'Playfair Display',serif;font-size:22px;color:#470519;padding:4px 4px 2px">Masuk ke akun Anda</p>
            <p style="font-size:13px;color:#8a7a7d;padding:0 4px">Kelola booking, undangan digital, dan buku tamu dari satu tempat.</p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:14px">
                <a href="{{ route('login') }}" style="text-align:center;padding:13px;border-radius:14px;background:#470519;color:#fff;font-weight:600;font-size:15px">Masuk</a>
                <a href="{{ route('register') }}" style="text-align:center;padding:13px;border-radius:14px;border:1px solid #D9C9CB;color:#470519;font-weight:600;font-size:15px">Daftar</a>
            </div>
        @endauth

        <h3>Jelajahi</h3>
        <div class="ma-list">
            <a href="{{ url('/paket/custom') }}" class="ma-row"><span class="material-symbols-outlined">tune</span>Bangun Pernikahanmu<span class="material-symbols-outlined chev">chevron_right</span></a>
            <a href="{{ url('/portofolio') }}" class="ma-row"><span class="material-symbols-outlined">photo_library</span>Portofolio<span class="material-symbols-outlined chev">chevron_right</span></a>
            <a href="{{ url('/inspirasi') }}" class="ma-row"><span class="material-symbols-outlined">auto_stories</span>Inspirasi<span class="material-symbols-outlined chev">chevron_right</span></a>
            @guest
            <a href="{{ route('vendor.register') }}" class="ma-row"><span class="material-symbols-outlined">handshake</span>Gabung Jadi Vendor<span class="material-symbols-outlined chev">chevron_right</span></a>
            @endguest
        </div>

        <h3>Lainnya</h3>
        <div class="ma-list">
            @if($site['contact_phone'])
            <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $site['contact_phone'])) }}" target="_blank" rel="noopener" class="ma-row"><span class="material-symbols-outlined">support_agent</span>Hubungi Kami<span class="material-symbols-outlined chev">chevron_right</span></a>
            @endif
            <a href="{{ url('/syarat-ketentuan') }}" class="ma-row"><span class="material-symbols-outlined">description</span>Syarat &amp; Ketentuan<span class="material-symbols-outlined chev">chevron_right</span></a>
            <a href="{{ url('/kebijakan-privasi') }}" class="ma-row"><span class="material-symbols-outlined">shield</span>Kebijakan Privasi<span class="material-symbols-outlined chev">chevron_right</span></a>
            @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="ma-row" style="color:#9F1D2E"><span class="material-symbols-outlined" style="color:#9F1D2E">logout</span>Keluar</button>
            </form>
            @endauth
        </div>
    </div>
</div>
