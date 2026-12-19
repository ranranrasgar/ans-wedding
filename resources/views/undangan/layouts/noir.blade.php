{{-- Layout Sinematik Layar Penuh (Midnight Noir): latar gelap, hero full-screen, bab bernomor romawi, galeri filmstrip --}}
@php $date = $invitation->event_date; @endphp
<style>
    .nx { --nx-line: color-mix(in srgb, var(--inv-primary) 35%, transparent); counter-reset: chapter; font-family: 'Inter', sans-serif; }
    .nx-serif { font-family: var(--inv-heading-font); }
    .nx-gold { color: var(--inv-primary); }
    .nx-muted { color: color-mix(in srgb, var(--inv-text) 62%, transparent); }
    .nx-kicker { font-size: 10px; letter-spacing: .42em; text-transform: uppercase; color: var(--inv-primary); }
    .nx-wrap { max-width: 640px; margin: 0 auto; padding: 0 24px; }
    .nx-btn { display: inline-flex; align-items: center; gap: 8px; padding: 14px 30px; border: 1px solid var(--inv-primary); color: var(--inv-primary); font-size: 11px; letter-spacing: .3em; text-transform: uppercase; background: transparent; transition: all .3s; }
    .nx-btn:hover { background: var(--inv-primary); color: var(--inv-surface); }

    #inv-cover.nx-cover { position: fixed; inset: 0; z-index: 40; background: var(--inv-surface); color: var(--inv-text); display: flex; align-items: center; justify-content: center; text-align: center; transition: opacity .6s; }
    .nx-cover img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: .28; filter: grayscale(1); }
    .nx-cover-frame { position: absolute; inset: 16px; border: 1px solid var(--nx-line); pointer-events: none; }
    .nx-cover-inner { position: relative; padding: 32px; max-width: 420px; }
    .nx-names { font-family: var(--inv-heading-font); font-style: italic; font-weight: 500; line-height: .95; font-size: clamp(52px, 14vw, 96px); }
    .nx-amp { display: block; font-size: .45em; color: var(--inv-primary); margin: 8px 0; }

    .nx-hero { position: relative; min-height: 100svh; display: flex; align-items: flex-end; overflow: hidden; }
    .nx-hero img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .nx-hero::after { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(0,0,0,.15) 0%, rgba(0,0,0,.2) 45%, var(--inv-surface) 100%); }
    .nx-hero-mono { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-family: var(--inv-heading-font); font-size: 42vw; line-height: 1; color: color-mix(in srgb, var(--inv-primary) 10%, transparent); user-select: none; }
    .nx-hero-body { position: relative; z-index: 2; width: 100%; padding: 0 24px 72px; }
    .nx-hero-rail { position: absolute; z-index: 2; right: 18px; top: 50%; transform: translateY(-50%) rotate(90deg); transform-origin: right center; font-size: 10px; letter-spacing: .5em; text-transform: uppercase; color: var(--inv-primary); white-space: nowrap; }
    .nx-scroll { width: 1px; height: 48px; background: linear-gradient(var(--inv-primary), transparent); margin-top: 28px; }

    .nx-section { counter-increment: chapter; padding: 88px 0; border-top: 1px solid var(--nx-line); }
    .nx-chapter::before { content: 'Chapter ' counter(chapter, upper-roman); }
    .nx-title { font-family: var(--inv-heading-font); font-weight: 500; font-size: clamp(36px, 9vw, 56px); line-height: 1.05; margin-top: 10px; }

    .nx-portrait { aspect-ratio: 3/4; overflow: hidden; background: var(--inv-card); }
    .nx-portrait img { width: 100%; height: 100%; object-fit: cover; filter: grayscale(.85); transition: filter .6s; }
    .nx-portrait:hover img { filter: grayscale(0); }
    .nx-initial { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-family: var(--inv-heading-font); font-size: 96px; color: var(--inv-primary); border: 1px solid var(--nx-line); }

    .nx-count { display: grid; grid-template-columns: repeat(4, 1fr); margin-top: 36px; }
    .nx-count > div { text-align: center; padding: 8px 0; }
    .nx-count > div + div { border-left: 1px solid var(--nx-line); }
    .nx-count span:first-child { display: block; font-family: var(--inv-heading-font); font-weight: 300; font-size: clamp(40px, 11vw, 64px); line-height: 1; color: var(--inv-primary); }

    .nx-timeline { position: relative; margin-top: 40px; padding-left: 28px; }
    .nx-timeline::before { content: ''; position: absolute; left: 5px; top: 6px; bottom: 6px; width: 1px; background: var(--nx-line); }
    .nx-event { position: relative; padding-bottom: 40px; }
    .nx-event::before { content: ''; position: absolute; left: -28px; top: 8px; width: 11px; height: 11px; border-radius: 50%; border: 1px solid var(--inv-primary); background: var(--inv-surface); }

    .nx-dropcap::first-letter { float: left; font-family: var(--inv-heading-font); font-size: 64px; line-height: .8; padding: 6px 10px 0 0; color: var(--inv-primary); }

    .nx-film { display: flex; gap: 12px; overflow-x: auto; scroll-snap-type: x mandatory; padding: 0 24px 12px; margin-top: 36px; scrollbar-width: none; }
    .nx-film::-webkit-scrollbar { display: none; }
    .nx-film > div { flex: 0 0 72%; max-width: 320px; aspect-ratio: 4/5; scroll-snap-align: center; overflow: hidden; background: var(--inv-card); }
    .nx-film img, .nx-film video { width: 100%; height: 100%; object-fit: cover; }

    .nx-form { display: grid; gap: 6px; margin-top: 28px; }
    .nx-form .nx-btn { justify-self: start; margin-top: 22px; }
    .nx-field { width: 100%; background: transparent; border: 0; border-bottom: 1px solid var(--nx-line); color: var(--inv-text); padding: 14px 2px; font-size: 14px; outline: none; border-radius: 0; }
    .nx-field:focus { border-bottom-color: var(--inv-primary); }
    .nx-field option { background: var(--inv-card); color: var(--inv-text); }
    .nx-field::placeholder { color: color-mix(in srgb, var(--inv-text) 45%, transparent); }
    .nx-wish { border-left: 1px solid var(--inv-primary); padding: 4px 0 4px 18px; }

    .nx-gift { border: 1px solid var(--nx-line); padding: 32px 24px; text-align: center; margin-top: 32px; background: var(--inv-card); }
    .nx-dock { position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%); z-index: 30; display: flex; gap: 4px; padding: 6px; border-radius: 999px; background: color-mix(in srgb, var(--inv-card) 85%, transparent); border: 1px solid var(--nx-line); backdrop-filter: blur(12px); }
    @media (max-width: 440px) {
        .nx-dock { left: 16px; transform: none; }
    }
    .nx-dock a { padding: 9px 16px; border-radius: 999px; font-size: 10px; letter-spacing: .2em; text-transform: uppercase; color: var(--inv-text); }
    .nx-dock a.is-active { background: var(--inv-primary); color: var(--inv-surface); }
    #inv-music-btn { background: var(--inv-card) !important; color: var(--inv-primary) !important; border: 1px solid var(--nx-line); }
</style>

<div class="nx">
@if(! $galleryOnly)
<div id="inv-cover" class="nx-cover">
    @if($showPhotos && $invitation->cover_photo_url)
        <img src="{{ $invitation->cover_photo_url }}" alt="Sampul">
    @endif
    <div class="nx-cover-frame"></div>
    <div class="nx-cover-inner">
        <p class="nx-kicker">{{ $invitation->opening_title }}</p>
        <h1 class="nx-names" style="margin-top:28px">{{ $brideDisplay }}<span class="nx-amp">&amp;</span>{{ $groomDisplay }}</h1>
        @if($eventDateLabel)<p class="nx-muted" style="margin-top:24px;font-size:12px;letter-spacing:.25em;text-transform:uppercase">{{ $eventDateLabel }}</p>@endif
        @if(filled($guestName))
        <div style="margin:32px auto 0;padding-top:20px;border-top:1px solid var(--nx-line);max-width:260px">
            <p class="nx-muted" style="font-size:11px">Kepada Yth. Bapak/Ibu/Saudara/i</p>
            <p class="nx-serif" style="font-size:24px;margin-top:4px">{{ $guestName }}</p>
        </div>
        @endif
        <button type="button" onclick="openInvitation()" class="nx-btn" style="margin-top:36px">Buka Undangan</button>
    </div>
</div>
@endif

@if(session('rsvp_status'))
<div class="nx-wrap" style="padding-top:16px"><p class="nx-gift" style="margin:0;font-size:13px">{{ session('rsvp_status') }}</p></div>
@endif

@if($galleryOnly)
    <section class="nx-wrap" style="padding:96px 24px 120px;text-align:center">
        <p class="nx-kicker">Galeri Pernikahan</p>
        <h1 class="nx-title">{{ $album?->title ?? ($brideDisplay . ' & ' . $groomDisplay) }}</h1>
        @if($album?->description)<p class="nx-muted" style="margin-top:12px;font-size:14px">{{ $album->description }}</p>@endif
        @if($showPhotos && $galleryPhotos->isNotEmpty())
            <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:8px;margin-top:40px">
                @foreach($galleryPhotos as $photo)
                <div style="aspect-ratio:4/5;overflow:hidden;background:var(--inv-card)">
                    @if($photo->isVideo())
                        <video src="{{ $photo->url }}" controls preload="metadata" playsinline style="width:100%;height:100%;object-fit:cover"></video>
                    @else
                        <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Galeri' }}" loading="lazy" style="width:100%;height:100%;object-fit:cover">
                    @endif
                </div>
                @endforeach
            </div>
        @elseif(! $showPhotos)
            <p class="nx-muted" style="padding:48px 0;font-size:14px">Pemilik undangan menonaktifkan tampilan foto pribadi untuk menjaga privasi.</p>
        @else
            <p class="nx-muted" style="padding:48px 0;font-size:14px">Belum ada foto yang diunggah ke album ini.</p>
        @endif
    </section>
@else
    @foreach($invitation->orderedSections() as $section)
        @continue(empty($section['enabled']))

        @if($section['key'] === 'hero')
            <section class="nx-hero">
                @if($showPhotos && $invitation->cover_photo_url)
                    <img src="{{ $invitation->cover_photo_url }}" alt="{{ $brideDisplay }} & {{ $groomDisplay }}">
                @else
                    <div class="nx-hero-mono">{{ mb_substr($brideDisplay, 0, 1) }}{{ mb_substr($groomDisplay, 0, 1) }}</div>
                @endif
                @if($date)<span class="nx-hero-rail">Save The Date · {{ $date->format('d.m.Y') }}</span>@endif
                <div class="nx-hero-body nx-wrap">
                    <p class="nx-kicker">{{ $invitation->opening_title }}</p>
                    <h1 class="nx-names" style="margin-top:18px">{{ $brideDisplay }}<span class="nx-amp">&amp;</span>{{ $groomDisplay }}</h1>
                    @if($eventDateLabel)<p style="margin-top:22px;font-size:12px;letter-spacing:.28em;text-transform:uppercase">{{ $eventDateLabel }}</p>@endif
                    <div class="nx-scroll"></div>
                </div>
            </section>
            @if($invitation->opening_message)
            <div class="nx-wrap" style="padding:56px 24px;text-align:center">
                <p class="nx-serif nx-muted" style="font-size:20px;font-style:italic;line-height:1.6">{{ $invitation->opening_message }}</p>
            </div>
            @endif

        @elseif($section['key'] === 'quote' && filled($invitation->quote_text))
            <section class="nx-section">
                <div class="nx-wrap" style="text-align:center">
                    <p class="nx-kicker nx-chapter"></p>
                    <p class="nx-serif" style="font-size:clamp(24px,6vw,32px);font-style:italic;line-height:1.45;margin-top:28px">&ldquo;{{ $invitation->quote_text }}&rdquo;</p>
                    @if($invitation->quote_source)
                    <p class="nx-kicker" style="margin-top:28px;display:flex;align-items:center;justify-content:center;gap:14px"><span style="width:32px;height:1px;background:var(--inv-primary)"></span>{{ $invitation->quote_source }}<span style="width:32px;height:1px;background:var(--inv-primary)"></span></p>
                    @endif
                </div>
            </section>

        @elseif($section['key'] === 'couple')
            <section class="nx-section">
                <div class="nx-wrap">
                    <p class="nx-kicker nx-chapter"></p>
                    <h2 class="nx-title">Kedua<br><em>Mempelai</em></h2>
                    @foreach([['bride', $brideDisplay, $invitation->bride_name, $invitation->bride_parents, $invitation->bride_photo_url, 'Sang Putri'], ['groom', $groomDisplay, $invitation->groom_name, $invitation->groom_parents, $invitation->groom_photo_url, 'Sang Putra']] as $i => [$who, $nick, $full, $parents, $photo, $label])
                        @if($i === 1)<p class="nx-serif nx-gold" style="text-align:center;font-size:72px;font-style:italic;line-height:1;margin:24px 0">&amp;</p>@endif
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:end;margin-top:{{ $i === 0 ? '40px' : '0' }}">
                            <div class="nx-portrait" style="order:{{ $i === 0 ? 0 : 2 }}">
                                @if($showPhotos && $photo)
                                    <img src="{{ $photo }}" alt="{{ $full }}">
                                @else
                                    <div class="nx-initial">{{ strtoupper(mb_substr($nick, 0, 1)) }}</div>
                                @endif
                            </div>
                            <div style="order:1;text-align:{{ $i === 0 ? 'left' : 'right' }}">
                                <p class="nx-kicker">{{ $label }}</p>
                                <h3 class="nx-serif" style="font-size:30px;line-height:1.1;margin-top:10px">{{ $full ?: $nick }}</h3>
                                @if($parents)<p class="nx-muted" style="font-size:12px;line-height:1.6;margin-top:10px">{{ $parents }}</p>@endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

        @elseif($section['key'] === 'countdown' && $date)
            <section class="nx-section">
                <div class="nx-wrap" style="text-align:center">
                    <p class="nx-kicker nx-chapter"></p>
                    <h2 class="nx-title">Menuju Hari Bahagia</h2>
                    <div id="inv-countdown" data-target="{{ $date->format('Y-m-d') }}T09:00:00" class="nx-count">
                        @foreach([['days', 'Hari'], ['hours', 'Jam'], ['minutes', 'Menit'], ['seconds', 'Detik']] as [$unit, $lbl])
                        <div><span id="cd-{{ $unit }}">0</span><span class="nx-kicker" style="font-size:9px">{{ $lbl }}</span></div>
                        @endforeach
                    </div>
                </div>
            </section>

        @elseif($section['key'] === 'events')
            <section class="nx-section">
                <div class="nx-wrap">
                    <p class="nx-kicker nx-chapter"></p>
                    <h2 class="nx-title">Rangkaian<br><em>Acara</em></h2>
                    <div class="nx-timeline">
                        @foreach([[$invitation->akad_title, $invitation->akad_time, $invitation->akad_venue, $invitation->akad_address], [$invitation->resepsi_title, $invitation->resepsi_time, $invitation->resepsi_venue, $invitation->resepsi_address]] as [$title, $time, $venue, $address])
                        <div class="nx-event">
                            @if($time)<p class="nx-kicker">{{ $time }}</p>@endif
                            <h3 class="nx-serif" style="font-size:30px;margin-top:6px">{{ $title }}</h3>
                            @if($venue)<p style="font-size:14px;margin-top:8px">{{ $venue }}</p>@endif
                            @if($address)<p class="nx-muted" style="font-size:12px;line-height:1.6;margin-top:4px">{{ $address }}</p>@endif
                        </div>
                        @endforeach
                    </div>
                    @if($invitation->maps_url)
                    <a href="{{ $invitation->maps_url }}" target="_blank" rel="noopener" class="nx-btn">Petunjuk Lokasi &rarr;</a>
                    @endif
                </div>
            </section>

        @elseif($section['key'] === 'story' && filled($invitation->love_story))
            <section class="nx-section">
                <div class="nx-wrap">
                    <p class="nx-kicker nx-chapter"></p>
                    <h2 class="nx-title">Kisah <em>Kami</em></h2>
                    <p class="nx-dropcap nx-muted" style="font-size:15px;line-height:1.9;margin-top:32px;white-space:pre-line">{{ $invitation->love_story }}</p>
                </div>
            </section>

        @elseif($section['key'] === 'gallery' && $showPhotos && $galleryPhotos->isNotEmpty())
            <section class="nx-section">
                <div class="nx-wrap">
                    <p class="nx-kicker nx-chapter"></p>
                    <h2 class="nx-title">Galeri <em>Momen</em></h2>
                </div>
                <div class="nx-film">
                    @foreach($galleryPhotos->take(10) as $photo)
                    <div>
                        @if($photo->isVideo())
                            <video src="{{ $photo->url }}" controls preload="metadata" playsinline></video>
                        @else
                            <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Galeri' }}" loading="lazy">
                        @endif
                    </div>
                    @endforeach
                </div>
                <div class="nx-wrap" style="margin-top:16px"><a href="{{ $galleryUrl }}" class="nx-kicker">Lihat Semua &rarr;</a></div>
            </section>

        @elseif($section['key'] === 'rsvp')
            <section id="rsvp" class="nx-section">
                <div class="nx-wrap">
                    <p class="nx-kicker nx-chapter"></p>
                    <h2 class="nx-title">Konfirmasi<br><em>Kehadiran</em></h2>
                    <p class="nx-muted" style="font-size:13px;margin-top:12px">Konfirmasikan kehadiran dan tuliskan doa restu terbaik Anda.</p>
                    @include('undangan.partials.rsvp-form', ['formClass' => 'nx-form', 'fieldClass' => 'nx-field', 'buttonClass' => 'nx-btn', 'buttonLabel' => 'Kirim Ucapan'])
                    @if($rsvps->isNotEmpty())
                    <div style="margin-top:48px;display:grid;gap:22px;max-height:420px;overflow-y:auto">
                        @foreach($rsvps as $rsvp)
                        <div class="nx-wish">
                            @if($rsvp->message)<p class="nx-serif" style="font-size:18px;font-style:italic;line-height:1.5">&ldquo;{{ $rsvp->message }}&rdquo;</p>@endif
                            <p style="font-size:11px;margin-top:6px"><strong>{{ $rsvp->guest_name }}</strong> <span class="nx-muted">· {{ $rsvp->attendanceLabel() }}</span></p>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </section>

        @elseif($section['key'] === 'gift' && (filled($invitation->gift_account_number) || filled($invitation->gift_address)))
            <section class="nx-section">
                <div class="nx-wrap">
                    <p class="nx-kicker nx-chapter"></p>
                    <h2 class="nx-title">Tanda <em>Kasih</em></h2>
                    <p class="nx-muted" style="font-size:13px;margin-top:12px">Doa restu Anda adalah hadiah terindah. Namun bila berkenan mengirimkan tanda kasih:</p>
                    @if($invitation->gift_account_number)
                    <div class="nx-gift">
                        <p class="nx-kicker">{{ $invitation->gift_bank_name }}</p>
                        <p class="nx-serif" style="font-size:32px;letter-spacing:.08em;margin-top:10px">{{ $invitation->gift_account_number }}</p>
                        @if($invitation->gift_account_holder)<p class="nx-muted" style="font-size:12px;margin-top:4px">a.n. {{ $invitation->gift_account_holder }}</p>@endif
                        <button type="button" class="nx-btn" style="margin-top:20px;padding:10px 22px" data-copy="{{ $invitation->gift_account_number }}" onclick="invCopy(this)">Salin Nomor</button>
                    </div>
                    @endif
                    @if($invitation->gift_address)<p class="nx-muted" style="font-size:12px;margin-top:20px">Alamat Kirim Kado: {{ $invitation->gift_address }}</p>@endif
                </div>
            </section>
        @endif
    @endforeach
@endif

<footer class="nx-wrap" style="text-align:center;padding:56px 24px 110px;border-top:1px solid var(--nx-line)">
    <p class="nx-serif nx-gold" style="font-size:40px;font-style:italic">{{ mb_substr($brideDisplay, 0, 1) }} &amp; {{ mb_substr($groomDisplay, 0, 1) }}</p>
    <p class="nx-muted" style="font-size:11px;margin-top:12px">Undangan Digital &amp; Galeri oleh <a href="{{ url('/') }}" style="text-decoration:underline">{{ \App\Models\Setting::value('site_name', 'Ans Wedding') }}</a></p>
</footer>

<nav class="nx-dock" aria-label="Navigasi undangan">
    <a href="{{ $homeUrl }}" class="{{ ! $galleryOnly ? 'is-active' : '' }}">Undangan</a>
    @if($showPhotos)<a href="{{ $galleryUrl }}" class="{{ $galleryOnly ? 'is-active' : '' }}">Galeri</a>@endif
</nav>
</div>
