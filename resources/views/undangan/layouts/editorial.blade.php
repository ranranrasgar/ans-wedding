{{-- Layout Majalah Editorial: sampul ala majalah, nomor bab besar, grid asimetris, sudut tegas tanpa rounded --}}
@php $date = $invitation->event_date; @endphp
<style>
    .ed { counter-reset: edsec; font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
    .ed * { border-radius: 0 !important; }
    .ed-serif { font-family: var(--inv-heading-font); }
    .ed-red { color: var(--inv-accent); }
    .ed-ink { color: var(--inv-primary); }
    .ed-wrap { max-width: 720px; margin: 0 auto; padding: 0 20px; }
    .ed-label { font-size: 10px; font-weight: 700; letter-spacing: .22em; text-transform: uppercase; }
    .ed-rule { border-top: 2px solid var(--inv-primary); }
    .ed-hair { border-top: 1px solid color-mix(in srgb, var(--inv-primary) 25%, transparent); }
    .ed-btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; background: var(--inv-primary); color: var(--inv-surface); padding: 15px 26px; font-size: 11px; font-weight: 700; letter-spacing: .24em; text-transform: uppercase; border: 0; }
    .ed-btn:hover { background: var(--inv-accent); }

    #inv-cover.ed-cover { position: fixed; inset: 0; z-index: 40; background: var(--inv-surface); color: var(--inv-text); overflow: hidden; display: flex; flex-direction: column; transition: opacity .5s; }
    .ed-mast { font-family: var(--inv-heading-font); font-weight: 900; text-transform: uppercase; line-height: .82; letter-spacing: -.02em; font-size: clamp(48px, 16vw, 130px); color: var(--inv-primary); }
    .ed-cover-photo { position: relative; flex: 1; min-height: 0; margin: 0 20px; overflow: hidden; background: color-mix(in srgb, var(--inv-primary) 8%, transparent); }
    .ed-cover-photo img { width: 100%; height: 100%; object-fit: cover; }
    .ed-cover-lines { position: absolute; left: 14px; bottom: 14px; right: 14px; color: #fff; text-shadow: 0 1px 12px rgba(0,0,0,.45); }
    .ed-barcode { width: 74px; height: 34px; background: repeating-linear-gradient(90deg, var(--inv-primary) 0 2px, transparent 2px 4px, var(--inv-primary) 4px 5px, transparent 5px 8px); }

    .ed-names { font-family: var(--inv-heading-font); font-weight: 900; line-height: .9; letter-spacing: -.03em; font-size: clamp(56px, 16vw, 120px); color: var(--inv-primary); }
    .ed-names em { font-weight: 400; color: var(--inv-accent); }
    .ed-meta { display: grid; grid-template-columns: repeat(3, 1fr); }
    .ed-meta > div { padding: 14px 10px 14px 0; }
    .ed-meta > div + div { border-left: 1px solid color-mix(in srgb, var(--inv-primary) 25%, transparent); padding-left: 12px; }

    .ed-section { counter-increment: edsec; padding: 64px 0 24px; }
    .ed-head { display: flex; align-items: flex-end; gap: 14px; padding-bottom: 14px; border-bottom: 2px solid var(--inv-primary); margin-bottom: 28px; }
    .ed-num::before { content: counter(edsec, decimal-leading-zero); font-family: var(--inv-heading-font); font-weight: 900; font-size: 64px; line-height: .8; color: var(--inv-accent); }
    .ed-title { font-family: var(--inv-heading-font); font-weight: 700; font-size: clamp(28px, 7vw, 40px); line-height: 1; color: var(--inv-primary); }

    .ed-pull::before { content: '\201C'; display: block; height: 64px; font-family: var(--inv-heading-font); font-size: 140px; line-height: 1; color: var(--inv-accent); }

    .ed-duo { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .ed-duo figure:nth-child(2) { margin-top: 48px; }
    .ed-photo { aspect-ratio: 3/4; overflow: hidden; background: color-mix(in srgb, var(--inv-primary) 8%, transparent); display: flex; align-items: center; justify-content: center; }
    .ed-photo img { width: 100%; height: 100%; object-fit: cover; }

    .ed-count { display: grid; grid-template-columns: repeat(4, 1fr); border: 2px solid var(--inv-primary); }
    .ed-count > div { padding: 16px 4px; text-align: center; }
    .ed-count > div + div { border-left: 2px solid var(--inv-primary); }
    .ed-count span:first-child { display: block; font-family: var(--inv-heading-font); font-weight: 900; font-size: clamp(30px, 9vw, 48px); line-height: 1; color: var(--inv-primary); }

    .ed-row { display: grid; grid-template-columns: 92px 1fr; gap: 16px; padding: 20px 0; border-bottom: 1px solid color-mix(in srgb, var(--inv-primary) 25%, transparent); }
    .ed-cols { column-gap: 28px; }
    @media (min-width: 640px) { .ed-cols { column-count: 2; } }
    .ed-cols::first-line { font-variant: small-caps; font-weight: 700; letter-spacing: .04em; }

    .ed-masonry { column-count: 2; column-gap: 12px; }
    .ed-masonry figure { break-inside: avoid; margin-bottom: 14px; }
    .ed-masonry img, .ed-masonry video { width: 100%; display: block; }
    .ed-masonry figure:nth-child(3n+1) img { aspect-ratio: 3/4; object-fit: cover; }
    .ed-masonry figure:nth-child(3n+2) img { aspect-ratio: 1/1; object-fit: cover; }
    .ed-masonry figure:nth-child(3n) img { aspect-ratio: 4/5; object-fit: cover; }

    .ed-form { display: grid; gap: 10px; }
    .ed-field { width: 100%; border: 1.5px solid var(--inv-primary); background: var(--inv-card); padding: 13px 14px; font-size: 14px; color: var(--inv-text); outline: none; }
    .ed-field:focus { border-color: var(--inv-accent); box-shadow: 4px 4px 0 var(--inv-accent); }
    .ed-coupon { border: 2px dashed var(--inv-primary); padding: 26px 20px; background: var(--inv-card); position: relative; }
    .ed-coupon::before { content: 'Tanda Kasih'; position: absolute; top: -10px; left: 16px; background: var(--inv-surface); padding: 0 8px; font-size: 10px; font-weight: 700; letter-spacing: .22em; text-transform: uppercase; color: var(--inv-accent); }
    #inv-music-btn { border-radius: 0 !important; background: var(--inv-accent) !important; }
</style>

<div class="ed">
@if(! $galleryOnly)
<div id="inv-cover" class="ed-cover">
    <div style="padding:22px 20px 10px">
        <div style="display:flex;justify-content:space-between" class="ed-label"><span>Edisi Spesial</span><span>{{ $date ? $date->translatedFormat('F Y') : 'Vol. Cinta' }}</span></div>
        <p class="ed-mast" style="margin-top:10px">The<br>Wedding</p>
    </div>
    <div class="ed-cover-photo">
        @if($showPhotos && $invitation->cover_photo_url)
            <img src="{{ $invitation->cover_photo_url }}" alt="Sampul">
        @else
            <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center" class="ed-serif ed-ink"><span style="font-size:42vw;font-weight:900;opacity:.12;line-height:1">{{ mb_substr($brideDisplay, 0, 1) }}{{ mb_substr($groomDisplay, 0, 1) }}</span></div>
        @endif
        <div class="ed-cover-lines" @if(! ($showPhotos && $invitation->cover_photo_url)) style="color:var(--inv-primary);text-shadow:none" @endif>
            <p class="ed-label">Cerita Utama</p>
            <p class="ed-serif" style="font-size:34px;font-weight:700;line-height:1;margin-top:6px">{{ $brideDisplay }} <em style="font-weight:400">&amp;</em> {{ $groomDisplay }}</p>
            @if($eventDateLabel)<p style="font-size:12px;margin-top:6px">{{ $eventDateLabel }}</p>@endif
        </div>
    </div>
    <div style="padding:16px 20px 22px;display:flex;align-items:flex-end;justify-content:space-between;gap:16px">
        <div>
            @if(filled($guestName))
                <p class="ed-label ed-red">Kepada Yth.</p>
                <p class="ed-serif" style="font-size:22px;font-weight:700;line-height:1.1;margin:4px 0 12px">{{ $guestName }}</p>
            @endif
            <button type="button" onclick="openInvitation()" class="ed-btn">Buka Undangan &rarr;</button>
        </div>
        <div class="ed-barcode" aria-hidden="true"></div>
    </div>
</div>
@endif

<header class="ed-wrap" style="display:flex;align-items:center;justify-content:space-between;padding-top:18px;padding-bottom:14px">
    <span class="ed-serif ed-ink" style="font-weight:900;font-size:22px">{{ mb_substr($brideDisplay, 0, 1) }}<span class="ed-red">&amp;</span>{{ mb_substr($groomDisplay, 0, 1) }}</span>
    <nav class="ed-label" style="display:flex;gap:18px">
        <a href="{{ $homeUrl }}" style="{{ ! $galleryOnly ? 'border-bottom:2px solid var(--inv-accent)' : 'opacity:.6' }}">Undangan</a>
        @if($showPhotos)<a href="{{ $galleryUrl }}" style="{{ $galleryOnly ? 'border-bottom:2px solid var(--inv-accent)' : 'opacity:.6' }}">Galeri</a>@endif
    </nav>
</header>
<div class="ed-wrap"><div class="ed-rule"></div></div>

@if(session('rsvp_status'))
<div class="ed-wrap" style="padding-top:16px"><p class="ed-coupon" style="margin:0;font-size:13px">{{ session('rsvp_status') }}</p></div>
@endif

<main class="ed-wrap" style="padding-bottom:40px">
@if($galleryOnly)
    <section class="ed-section">
        <div class="ed-head"><span class="ed-num"></span><div><p class="ed-label ed-red">Galeri Pernikahan</p><h1 class="ed-title">{{ $album?->title ?? ($brideDisplay . ' & ' . $groomDisplay) }}</h1></div></div>
        @if($album?->description)<p style="font-size:14px;margin-bottom:24px;opacity:.75">{{ $album->description }}</p>@endif
        @if($showPhotos && $galleryPhotos->isNotEmpty())
            <div class="ed-masonry">
                @foreach($galleryPhotos as $photo)
                <figure>
                    @if($photo->isVideo())
                        <video src="{{ $photo->url }}" controls preload="metadata" playsinline></video>
                    @else
                        <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Galeri' }}" loading="lazy">
                    @endif
                    <figcaption class="ed-label" style="margin-top:6px;opacity:.6">Fig. {{ $loop->iteration }}{{ $photo->caption ? ' — ' . $photo->caption : '' }}</figcaption>
                </figure>
                @endforeach
            </div>
        @elseif(! $showPhotos)
            <p style="padding:40px 0;font-size:14px;opacity:.75">Pemilik undangan menonaktifkan tampilan foto pribadi untuk menjaga privasi.</p>
        @else
            <p style="padding:40px 0;font-size:14px;opacity:.75">Belum ada foto yang diunggah ke album ini.</p>
        @endif
    </section>
@else
    @foreach($invitation->orderedSections() as $section)
        @continue(empty($section['enabled']))

        @if($section['key'] === 'hero')
            <section style="padding-top:28px">
                <p class="ed-label ed-red">{{ $invitation->opening_title }}</p>
                <h1 class="ed-names" style="margin-top:10px">{{ $brideDisplay }}<br><em>&amp;</em> {{ $groomDisplay }}</h1>
                @if($showPhotos && $invitation->cover_photo_url)
                    <figure style="margin-top:24px">
                        <div style="aspect-ratio:4/5;overflow:hidden"><img src="{{ $invitation->cover_photo_url }}" alt="{{ $brideDisplay }} & {{ $groomDisplay }}" style="width:100%;height:100%;object-fit:cover"></div>
                        <figcaption class="ed-label" style="margin-top:8px;opacity:.6">Foto sampul — {{ $brideDisplay }} &amp; {{ $groomDisplay }}</figcaption>
                    </figure>
                @endif
                <div class="ed-meta ed-rule" style="margin-top:24px;border-bottom:1px solid color-mix(in srgb, var(--inv-primary) 25%, transparent)">
                    <div><p class="ed-label ed-red">Tanggal</p><p style="font-size:13px;font-weight:600;margin-top:4px">{{ $date ? $date->translatedFormat('d M Y') : '—' }}</p></div>
                    <div><p class="ed-label ed-red">Hari</p><p style="font-size:13px;font-weight:600;margin-top:4px">{{ $date ? $date->translatedFormat('l') : '—' }}</p></div>
                    <div><p class="ed-label ed-red">Tempat</p><p style="font-size:13px;font-weight:600;margin-top:4px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $invitation->resepsi_venue ?: ($invitation->akad_venue ?: '—') }}</p></div>
                </div>
                @if($invitation->opening_message)<p class="ed-serif" style="font-size:19px;line-height:1.55;margin-top:24px;font-style:italic">{{ $invitation->opening_message }}</p>@endif
            </section>

        @elseif($section['key'] === 'quote' && filled($invitation->quote_text))
            <section class="ed-section">
                <div class="ed-head"><span class="ed-num"></span><h2 class="ed-title">Sepatah Kata</h2></div>
                <blockquote class="ed-pull" style="margin-top:8px">
                    <p class="ed-serif ed-ink" style="font-size:clamp(24px,6.4vw,34px);font-weight:700;font-style:italic;line-height:1.25">{{ $invitation->quote_text }}</p>
                    @if($invitation->quote_source)<footer class="ed-label ed-red" style="margin-top:18px">— {{ $invitation->quote_source }}</footer>@endif
                </blockquote>
            </section>

        @elseif($section['key'] === 'couple')
            <section class="ed-section">
                <div class="ed-head"><span class="ed-num"></span><h2 class="ed-title">Profil Mempelai</h2></div>
                <div class="ed-duo">
                    @foreach([[$brideDisplay, $invitation->bride_name, $invitation->bride_parents, $invitation->bride_photo_url, 'Mempelai Wanita'], [$groomDisplay, $invitation->groom_name, $invitation->groom_parents, $invitation->groom_photo_url, 'Mempelai Pria']] as [$nick, $full, $parents, $photo, $label])
                    <figure>
                        <div class="ed-photo">
                            @if($showPhotos && $photo)
                                <img src="{{ $photo }}" alt="{{ $full }}">
                            @else
                                <span class="ed-serif ed-ink" style="font-size:80px;font-weight:900;opacity:.25">{{ strtoupper(mb_substr($nick, 0, 1)) }}</span>
                            @endif
                        </div>
                        <figcaption style="margin-top:12px">
                            <p class="ed-label ed-red">{{ $label }}</p>
                            <h3 class="ed-serif ed-ink" style="font-size:22px;font-weight:700;line-height:1.1;margin-top:4px">{{ $full ?: $nick }}</h3>
                            @if($parents)<p style="font-size:11px;line-height:1.55;margin-top:6px;opacity:.7">{{ $parents }}</p>@endif
                        </figcaption>
                    </figure>
                    @endforeach
                </div>
            </section>

        @elseif($section['key'] === 'countdown' && $date)
            <section class="ed-section">
                <div class="ed-head"><span class="ed-num"></span><h2 class="ed-title">Hitung Mundur</h2></div>
                <div id="inv-countdown" data-target="{{ $date->format('Y-m-d') }}T09:00:00" class="ed-count">
                    @foreach([['days', 'Hari'], ['hours', 'Jam'], ['minutes', 'Menit'], ['seconds', 'Detik']] as [$unit, $lbl])
                    <div><span id="cd-{{ $unit }}">0</span><span class="ed-label" style="font-size:9px">{{ $lbl }}</span></div>
                    @endforeach
                </div>
            </section>

        @elseif($section['key'] === 'events')
            <section class="ed-section">
                <div class="ed-head"><span class="ed-num"></span><h2 class="ed-title">Agenda Acara</h2></div>
                @foreach([[$invitation->akad_title, $invitation->akad_time, $invitation->akad_venue, $invitation->akad_address], [$invitation->resepsi_title, $invitation->resepsi_time, $invitation->resepsi_venue, $invitation->resepsi_address]] as [$title, $time, $venue, $address])
                <div class="ed-row">
                    <div><p class="ed-label ed-red">{{ $loop->first ? 'Bagian I' : 'Bagian II' }}</p><p style="font-size:12px;font-weight:700;margin-top:6px">{{ $time ?: '—' }}</p></div>
                    <div>
                        <h3 class="ed-serif ed-ink" style="font-size:24px;font-weight:700;line-height:1.1">{{ $title }}</h3>
                        @if($venue)<p style="font-size:14px;font-weight:600;margin-top:6px">{{ $venue }}</p>@endif
                        @if($address)<p style="font-size:12px;line-height:1.55;margin-top:2px;opacity:.7">{{ $address }}</p>@endif
                    </div>
                </div>
                @endforeach
                @if($invitation->maps_url)
                <a href="{{ $invitation->maps_url }}" target="_blank" rel="noopener" class="ed-btn" style="margin-top:22px">Buka Peta Lokasi &rarr;</a>
                @endif
            </section>

        @elseif($section['key'] === 'story' && filled($invitation->love_story))
            <section class="ed-section">
                <div class="ed-head"><span class="ed-num"></span><h2 class="ed-title">Kisah Cinta</h2></div>
                <p class="ed-cols" style="font-size:14px;line-height:1.85;white-space:pre-line">{{ $invitation->love_story }}</p>
            </section>

        @elseif($section['key'] === 'gallery' && $showPhotos && $galleryPhotos->isNotEmpty())
            <section class="ed-section">
                <div class="ed-head"><span class="ed-num"></span><h2 class="ed-title">Portofolio Momen</h2></div>
                <div class="ed-masonry">
                    @foreach($galleryPhotos->take(8) as $photo)
                    <figure>
                        @if($photo->isVideo())
                            <video src="{{ $photo->url }}" controls preload="metadata" playsinline></video>
                        @else
                            <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Galeri' }}" loading="lazy">
                        @endif
                        <figcaption class="ed-label" style="margin-top:6px;opacity:.6">Fig. {{ $loop->iteration }}</figcaption>
                    </figure>
                    @endforeach
                </div>
                <a href="{{ $galleryUrl }}" class="ed-label ed-red" style="display:inline-block;margin-top:8px;border-bottom:2px solid currentColor">Lihat Semua Foto &rarr;</a>
            </section>

        @elseif($section['key'] === 'rsvp')
            <section id="rsvp" class="ed-section">
                <div class="ed-head"><span class="ed-num"></span><h2 class="ed-title">RSVP &amp; Ucapan</h2></div>
                <p style="font-size:13px;margin-bottom:18px;opacity:.75">Konfirmasikan kehadiran dan tuliskan doa restu terbaik Anda.</p>
                @include('undangan.partials.rsvp-form', ['formClass' => 'ed-form', 'fieldClass' => 'ed-field', 'buttonClass' => 'ed-btn'])
                @if($rsvps->isNotEmpty())
                <div style="margin-top:36px;max-height:420px;overflow-y:auto" class="ed-rule">
                    @foreach($rsvps as $rsvp)
                    <div style="padding:16px 0;border-bottom:1px solid color-mix(in srgb, var(--inv-primary) 20%, transparent)">
                        <div style="display:flex;justify-content:space-between;gap:12px;align-items:baseline">
                            <strong class="ed-serif" style="font-size:17px">{{ $rsvp->guest_name }}</strong>
                            <span class="ed-label ed-red" style="font-size:9px">{{ $rsvp->attendanceLabel() }}</span>
                        </div>
                        @if($rsvp->message)<p style="font-size:13px;line-height:1.6;margin-top:4px;opacity:.8">{{ $rsvp->message }}</p>@endif
                    </div>
                    @endforeach
                </div>
                @endif
            </section>

        @elseif($section['key'] === 'gift' && (filled($invitation->gift_account_number) || filled($invitation->gift_address)))
            <section class="ed-section">
                <div class="ed-head"><span class="ed-num"></span><h2 class="ed-title">Amplop Digital</h2></div>
                <p style="font-size:13px;margin-bottom:24px;opacity:.75">Doa restu Anda adalah hadiah terindah. Namun bila berkenan mengirimkan tanda kasih:</p>
                @if($invitation->gift_account_number)
                <div class="ed-coupon">
                    <p class="ed-label">{{ $invitation->gift_bank_name }}</p>
                    <p class="ed-serif ed-ink" style="font-size:30px;font-weight:900;letter-spacing:.04em;margin-top:6px">{{ $invitation->gift_account_number }}</p>
                    @if($invitation->gift_account_holder)<p style="font-size:12px;opacity:.7">a.n. {{ $invitation->gift_account_holder }}</p>@endif
                    <button type="button" class="ed-btn" style="margin-top:16px;padding:10px 18px" data-copy="{{ $invitation->gift_account_number }}" onclick="invCopy(this)">Salin Nomor</button>
                </div>
                @endif
                @if($invitation->gift_address)<p style="font-size:12px;margin-top:18px;opacity:.75">Alamat Kirim Kado: {{ $invitation->gift_address }}</p>@endif
            </section>
        @endif
    @endforeach
@endif
</main>

<footer class="ed-wrap" style="padding-bottom:96px">
    <div class="ed-rule" style="padding-top:14px;display:flex;justify-content:space-between;gap:12px" >
        <span class="ed-label">{{ $brideDisplay }} &amp; {{ $groomDisplay }}</span>
        <span class="ed-label" style="opacity:.6">Oleh <a href="{{ url('/') }}" style="text-decoration:underline">{{ \App\Models\Setting::value('site_name', 'Ans Wedding') }}</a></span>
    </div>
</footer>
</div>
