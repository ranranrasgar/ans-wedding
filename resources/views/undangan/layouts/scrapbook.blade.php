{{-- Layout Scrapbook Polaroid (Boho Terracotta): kertas kraft, polaroid miring berselotip, catatan tempel, tiket acara --}}
@php $date = $invitation->event_date; @endphp
<style>
    .sb { font-family: 'Inter', sans-serif; background-color: var(--inv-surface); background-image: radial-gradient(color-mix(in srgb, var(--inv-text) 7%, transparent) .8px, transparent .8px), radial-gradient(color-mix(in srgb, var(--inv-text) 5%, transparent) .8px, transparent .8px); background-size: 7px 7px, 11px 11px; background-position: 0 0, 3px 5px; }
    .sb-hand { font-family: 'Caveat', cursive; }
    .sb-serif { font-family: var(--inv-heading-font); }
    .sb-terra { color: var(--inv-primary); }
    .sb-olive { color: var(--inv-accent); }
    .sb-col { max-width: 520px; margin: 0 auto; padding: 0 20px; }
    .sb-section { padding: 46px 0 10px; }
    .sb-title { font-family: 'Caveat', cursive; font-weight: 700; font-size: 44px; line-height: 1; color: var(--inv-primary); }
    .sb-title::after { content: ''; display: block; width: 90px; height: 8px; margin-top: 4px; background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 90 8'%3E%3Cpath d='M1 5 Q12 1 23 5 T45 5 T67 5 T89 5' fill='none' stroke='%23888' stroke-width='2' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat; opacity: .55; }
    .sb-btn { display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: var(--inv-primary); color: #fff; border: 0; border-radius: 6px; font-size: 13px; font-weight: 600; box-shadow: 3px 3px 0 color-mix(in srgb, var(--inv-text) 70%, transparent); transform: rotate(-1deg); }
    .sb-btn:hover { transform: rotate(0) translateY(-1px); }

    .sb-polaroid { background: #fff; padding: 10px 10px 42px; box-shadow: 0 10px 24px -10px rgba(0,0,0,.35); position: relative; }
    .sb-polaroid .sb-img { aspect-ratio: 1; overflow: hidden; background: color-mix(in srgb, var(--inv-primary) 12%, #fff); display: flex; align-items: center; justify-content: center; }
    .sb-polaroid img, .sb-polaroid video { width: 100%; height: 100%; object-fit: cover; }
    .sb-polaroid figcaption { position: absolute; left: 0; right: 0; bottom: 8px; text-align: center; font-family: 'Caveat', cursive; font-size: 22px; color: #3b2e25; }
    .sb-tape { position: absolute; top: -12px; left: 50%; width: 86px; height: 24px; transform: translateX(-50%) rotate(-4deg); background: color-mix(in srgb, var(--inv-accent) 35%, rgba(255,255,255,.55)); box-shadow: 0 1px 2px rgba(0,0,0,.08); }

    #inv-cover.sb-cover { position: fixed; inset: 0; z-index: 40; display: flex; align-items: center; justify-content: center; background: inherit; transition: opacity .5s; }
    .sb-envelope { position: relative; width: min(330px, 86vw); background: var(--inv-card); padding: 34px 22px 26px; text-align: center; box-shadow: 0 20px 40px -22px rgba(0,0,0,.45); border: 1px solid color-mix(in srgb, var(--inv-text) 12%, transparent); }
    .sb-envelope::before { content: ''; position: absolute; left: 0; right: 0; top: 0; height: 64px; background: linear-gradient(to bottom right, transparent 49.5%, color-mix(in srgb, var(--inv-primary) 14%, transparent) 50%) left / 50% 100% no-repeat, linear-gradient(to bottom left, transparent 49.5%, color-mix(in srgb, var(--inv-primary) 14%, transparent) 50%) right / 50% 100% no-repeat; transform: scaleY(-1); }
    .sb-seal { width: 58px; height: 58px; margin: 0 auto; border-radius: 50%; background: var(--inv-primary); color: #fff; display: flex; align-items: center; justify-content: center; font-family: var(--inv-heading-font); font-size: 20px; box-shadow: inset 0 0 0 3px color-mix(in srgb, #fff 30%, transparent); position: relative; }

    .sb-note { background: #FFF4C2; padding: 26px 22px 22px; box-shadow: 0 10px 20px -12px rgba(0,0,0,.35); transform: rotate(-1.5deg); position: relative; color: #3b2e25; }
    .sb-note::before { content: ''; position: absolute; top: -10px; left: 50%; width: 16px; height: 16px; border-radius: 50%; background: var(--inv-primary); transform: translateX(-50%); box-shadow: 0 2px 3px rgba(0,0,0,.3); }

    .sb-calendar { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
    .sb-calendar > div { background: #fff; text-align: center; box-shadow: 0 6px 14px -8px rgba(0,0,0,.35); overflow: hidden; border-radius: 4px; }
    .sb-calendar > div::before { content: ''; display: block; height: 14px; background: var(--inv-primary); }
    .sb-calendar span:first-of-type { display: block; font-family: var(--inv-heading-font); font-size: 28px; font-weight: 700; padding: 10px 0 2px; color: #3b2e25; }
    .sb-calendar span:last-of-type { display: block; font-family: 'Caveat', cursive; font-size: 17px; padding-bottom: 6px; color: var(--inv-accent); }

    .sb-ticket { display: grid; grid-template-columns: 1fr 86px; background: var(--inv-card); box-shadow: 0 10px 22px -14px rgba(0,0,0,.4); position: relative; border-radius: 8px; overflow: hidden; }
    .sb-ticket + .sb-ticket { margin-top: 18px; }
    .sb-ticket-main { padding: 18px 18px 16px; }
    .sb-ticket-stub { border-left: 2px dashed color-mix(in srgb, var(--inv-text) 25%, transparent); background: color-mix(in srgb, var(--inv-primary) 10%, var(--inv-card)); display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 8px; }
    .sb-ticket::before, .sb-ticket::after { content: ''; position: absolute; right: 77px; width: 18px; height: 18px; border-radius: 50%; background: var(--inv-surface); }
    .sb-ticket::before { top: -9px; } .sb-ticket::after { bottom: -9px; }

    .sb-board { display: grid; grid-template-columns: 1fr 1fr; gap: 18px 14px; padding-top: 10px; }
    .sb-board .sb-polaroid { padding-bottom: 12px; }
    .sb-board .sb-polaroid:nth-child(odd) { transform: rotate(-2.5deg); }
    .sb-board .sb-polaroid:nth-child(even) { transform: rotate(2deg); margin-top: 14px; }

    .sb-form { display: grid; gap: 10px; }
    .sb-field { width: 100%; background: #fff; border: 1px solid color-mix(in srgb, var(--inv-text) 18%, transparent); border-radius: 6px; padding: 12px 14px; font-size: 14px; color: #3b2e25; outline: none; background-image: repeating-linear-gradient(transparent 0 27px, color-mix(in srgb, var(--inv-accent) 18%, transparent) 27px 28px); }
    .sb-field:focus { border-color: var(--inv-primary); }
    .sb-form .sb-btn { justify-self: start; margin-top: 4px; }
    .sb-wish { background: #fff; padding: 14px 16px; box-shadow: 0 6px 14px -10px rgba(0,0,0,.35); border-radius: 4px; }
    .sb-wish:nth-child(odd) { transform: rotate(-.6deg); } .sb-wish:nth-child(even) { transform: rotate(.6deg); }
    .sb-nav a { font-family: 'Caveat', cursive; font-size: 22px; }
    #inv-music-btn { border-radius: 10px !important; transform: rotate(-4deg); }
</style>

<div class="sb">
@if(! $galleryOnly)
<div id="inv-cover" class="sb-cover">
    <div class="sb-envelope">
        <div class="sb-seal">{{ mb_substr($brideDisplay, 0, 1) }}{{ mb_substr($groomDisplay, 0, 1) }}</div>
        <p class="sb-hand sb-olive" style="font-size:22px;margin-top:16px">{{ $invitation->opening_title }}</p>
        <h1 class="sb-serif sb-terra" style="font-size:38px;line-height:1.1;margin-top:4px">{{ $brideDisplay }} &amp; {{ $groomDisplay }}</h1>
        @if($eventDateLabel)<p style="font-size:12px;margin-top:8px;opacity:.75">{{ $eventDateLabel }}</p>@endif
        @if(filled($guestName))
        <div style="margin-top:18px;padding-top:14px;border-top:1px dashed color-mix(in srgb, var(--inv-text) 25%, transparent)">
            <p style="font-size:11px;opacity:.65">Untuk yang tersayang,</p>
            <p class="sb-hand" style="font-size:30px;line-height:1.1">{{ $guestName }}</p>
        </div>
        @endif
        <button type="button" onclick="openInvitation()" class="sb-btn" style="margin-top:20px"><span class="material-symbols-outlined" style="font-size:18px">mail</span>Buka Undangan</button>
    </div>
</div>
@endif

<header class="sb-col sb-nav" style="display:flex;justify-content:space-between;align-items:center;padding-top:16px">
    <span class="sb-hand sb-terra" style="font-size:28px;font-weight:700">{{ $brideDisplay }} &amp; {{ $groomDisplay }}</span>
    <nav style="display:flex;gap:14px">
        <a href="{{ $homeUrl }}" class="{{ ! $galleryOnly ? 'sb-terra' : '' }}" style="{{ ! $galleryOnly ? 'text-decoration:underline' : 'opacity:.6' }}">undangan</a>
        @if($showPhotos)<a href="{{ $galleryUrl }}" class="{{ $galleryOnly ? 'sb-terra' : '' }}" style="{{ $galleryOnly ? 'text-decoration:underline' : 'opacity:.6' }}">galeri</a>@endif
    </nav>
</header>

<main class="sb-col" style="padding-bottom:30px">
    @if(session('rsvp_status'))
    <div class="sb-note" style="margin-top:28px;font-size:13px">{{ session('rsvp_status') }}</div>
    @endif

@if($galleryOnly)
    <section class="sb-section">
        <p class="sb-hand sb-olive" style="font-size:22px">galeri pernikahan</p>
        <h1 class="sb-title">{{ $album?->title ?? ($brideDisplay . ' & ' . $groomDisplay) }}</h1>
        @if($album?->description)<p style="font-size:13px;margin-top:10px;opacity:.75">{{ $album->description }}</p>@endif
        @if($showPhotos && $galleryPhotos->isNotEmpty())
            <div class="sb-board" style="margin-top:24px">
                @foreach($galleryPhotos as $photo)
                <figure class="sb-polaroid">
                    <div class="sb-img">
                        @if($photo->isVideo())
                            <video src="{{ $photo->url }}" controls preload="metadata" playsinline></video>
                        @else
                            <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Galeri' }}" loading="lazy">
                        @endif
                    </div>
                </figure>
                @endforeach
            </div>
        @elseif(! $showPhotos)
            <p style="font-size:13px;padding:30px 0;opacity:.75">Pemilik undangan menonaktifkan tampilan foto pribadi untuk menjaga privasi.</p>
        @else
            <p style="font-size:13px;padding:30px 0;opacity:.75">Belum ada foto yang diunggah ke album ini.</p>
        @endif
    </section>
@else
    @foreach($invitation->orderedSections() as $section)
        @continue(empty($section['enabled']))

        @if($section['key'] === 'hero')
            <section class="sb-section" style="text-align:center">
                <p class="sb-hand sb-olive" style="font-size:26px">{{ $invitation->opening_title }}</p>
                <figure class="sb-polaroid" style="width:78%;margin:26px auto 0;transform:rotate(-3deg)">
                    <span class="sb-tape"></span>
                    <div class="sb-img">
                        @if($showPhotos && $invitation->cover_photo_url)
                            <img src="{{ $invitation->cover_photo_url }}" alt="{{ $brideDisplay }} & {{ $groomDisplay }}">
                        @else
                            <span class="sb-serif sb-terra" style="font-size:96px;opacity:.5">{{ mb_substr($brideDisplay, 0, 1) }}&amp;{{ mb_substr($groomDisplay, 0, 1) }}</span>
                        @endif
                    </div>
                    <figcaption>{{ $brideDisplay }} + {{ $groomDisplay }} ♡</figcaption>
                </figure>
                <h1 class="sb-serif sb-terra" style="font-size:clamp(40px,11vw,58px);line-height:1.05;margin-top:30px">{{ $brideDisplay }}<br><span class="sb-hand sb-olive" style="font-size:.8em">&amp;</span> {{ $groomDisplay }}</h1>
                @if($date)
                <p style="display:inline-block;margin-top:14px;padding:6px 14px;background:var(--inv-primary);color:#fff;font-size:12px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;transform:rotate(1deg)">{{ $date->translatedFormat('d . m . Y') }}</p>
                @endif
                @if($invitation->opening_message)<p style="font-size:14px;line-height:1.75;margin-top:18px;opacity:.85">{{ $invitation->opening_message }}</p>@endif
            </section>

        @elseif($section['key'] === 'quote' && filled($invitation->quote_text))
            <section class="sb-section">
                <div class="sb-note">
                    <p class="sb-hand" style="font-size:26px;line-height:1.25">&ldquo;{{ $invitation->quote_text }}&rdquo;</p>
                    @if($invitation->quote_source)<p style="font-size:11px;font-weight:700;letter-spacing:.15em;text-transform:uppercase;margin-top:12px;opacity:.7">— {{ $invitation->quote_source }}</p>@endif
                </div>
            </section>

        @elseif($section['key'] === 'couple')
            <section class="sb-section">
                <h2 class="sb-title">si dia &amp; si dia</h2>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:24px">
                    @foreach([[$brideDisplay, $invitation->bride_name, $invitation->bride_parents, $invitation->bride_photo_url, -3], [$groomDisplay, $invitation->groom_name, $invitation->groom_parents, $invitation->groom_photo_url, 3]] as [$nick, $full, $parents, $photo, $rot])
                    <div>
                        <figure class="sb-polaroid" style="transform:rotate({{ $rot }}deg)">
                            <span class="sb-tape" style="width:60px"></span>
                            <div class="sb-img">
                                @if($showPhotos && $photo)
                                    <img src="{{ $photo }}" alt="{{ $full }}">
                                @else
                                    <span class="sb-serif sb-terra" style="font-size:60px;opacity:.5">{{ strtoupper(mb_substr($nick, 0, 1)) }}</span>
                                @endif
                            </div>
                            <figcaption>{{ $nick }}</figcaption>
                        </figure>
                        <h3 class="sb-serif" style="font-size:18px;line-height:1.2;margin-top:18px">{{ $full ?: $nick }}</h3>
                        @if($parents)<p style="font-size:11px;line-height:1.6;margin-top:4px;opacity:.7">{{ $parents }}</p>@endif
                    </div>
                    @endforeach
                </div>
            </section>

        @elseif($section['key'] === 'countdown' && $date)
            <section class="sb-section">
                <h2 class="sb-title">tinggal sebentar lagi!</h2>
                <div id="inv-countdown" data-target="{{ $date->format('Y-m-d') }}T09:00:00" class="sb-calendar" style="margin-top:22px">
                    @foreach([['days', 'hari'], ['hours', 'jam'], ['minutes', 'menit'], ['seconds', 'detik']] as [$unit, $lbl])
                    <div><span id="cd-{{ $unit }}">0</span><span>{{ $lbl }}</span></div>
                    @endforeach
                </div>
            </section>

        @elseif($section['key'] === 'events')
            <section class="sb-section">
                <h2 class="sb-title">simpan tanggalnya</h2>
                <div style="margin-top:22px">
                    @foreach([[$invitation->akad_title, $invitation->akad_time, $invitation->akad_venue, $invitation->akad_address], [$invitation->resepsi_title, $invitation->resepsi_time, $invitation->resepsi_venue, $invitation->resepsi_address]] as [$title, $time, $venue, $address])
                    <div class="sb-ticket">
                        <div class="sb-ticket-main">
                            <p style="font-size:10px;font-weight:700;letter-spacing:.2em;text-transform:uppercase" class="sb-olive">Tiket Masuk · No. 0{{ $loop->iteration }}</p>
                            <h3 class="sb-serif sb-terra" style="font-size:22px;line-height:1.15;margin-top:6px">{{ $title }}</h3>
                            @if($venue)<p style="font-size:13px;font-weight:600;margin-top:8px">{{ $venue }}</p>@endif
                            @if($address)<p style="font-size:11px;line-height:1.55;opacity:.7">{{ $address }}</p>@endif
                        </div>
                        <div class="sb-ticket-stub">
                            @if($date)
                            <span class="sb-serif sb-terra" style="font-size:30px;font-weight:700;line-height:1">{{ $date->format('d') }}</span>
                            <span style="font-size:10px;font-weight:700;letter-spacing:.15em;text-transform:uppercase">{{ $date->translatedFormat('M Y') }}</span>
                            @endif
                            @if($time)<span class="sb-hand" style="font-size:17px;margin-top:4px;line-height:1">{{ $time }}</span>@endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @if($invitation->maps_url)
                <a href="{{ $invitation->maps_url }}" target="_blank" rel="noopener" class="sb-btn" style="margin-top:22px"><span class="material-symbols-outlined" style="font-size:18px">map</span>Lihat Peta</a>
                @endif
            </section>

        @elseif($section['key'] === 'story' && filled($invitation->love_story))
            <section class="sb-section">
                <h2 class="sb-title">cerita kami</h2>
                <div style="background:#fff;padding:22px 20px;margin-top:20px;box-shadow:0 8px 18px -12px rgba(0,0,0,.35);background-image:repeating-linear-gradient(transparent 0 29px, color-mix(in srgb, var(--inv-accent) 20%, transparent) 29px 30px);border-left:3px double color-mix(in srgb, var(--inv-primary) 50%, transparent)">
                    <p style="font-size:14px;line-height:30px;color:#3b2e25;white-space:pre-line">{{ $invitation->love_story }}</p>
                </div>
            </section>

        @elseif($section['key'] === 'gallery' && $showPhotos && $galleryPhotos->isNotEmpty())
            <section class="sb-section">
                <h2 class="sb-title">potret kenangan</h2>
                <div class="sb-board" style="margin-top:18px">
                    @foreach($galleryPhotos->take(6) as $photo)
                    <figure class="sb-polaroid">
                        <div class="sb-img">
                            @if($photo->isVideo())
                                <video src="{{ $photo->url }}" controls preload="metadata" playsinline></video>
                            @else
                                <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Galeri' }}" loading="lazy">
                            @endif
                        </div>
                    </figure>
                    @endforeach
                </div>
                <a href="{{ $galleryUrl }}" class="sb-hand sb-terra" style="display:inline-block;font-size:24px;margin-top:16px;text-decoration:underline">lihat semua foto &rarr;</a>
            </section>

        @elseif($section['key'] === 'rsvp')
            <section id="rsvp" class="sb-section">
                <h2 class="sb-title">kamu datang, kan?</h2>
                <p style="font-size:12px;margin:10px 0 18px;opacity:.75">Konfirmasikan kehadiran dan tuliskan doa restu terbaik Anda.</p>
                @include('undangan.partials.rsvp-form', ['formClass' => 'sb-form', 'fieldClass' => 'sb-field', 'buttonClass' => 'sb-btn'])
                @if($rsvps->isNotEmpty())
                <div style="display:grid;gap:14px;margin-top:28px;max-height:420px;overflow-y:auto;padding:6px">
                    @foreach($rsvps as $rsvp)
                    <div class="sb-wish">
                        <div style="display:flex;justify-content:space-between;gap:8px;align-items:baseline"><strong class="sb-hand sb-terra" style="font-size:22px">{{ $rsvp->guest_name }}</strong><span style="font-size:10px;opacity:.7">{{ $rsvp->attendanceLabel() }}</span></div>
                        @if($rsvp->message)<p style="font-size:13px;line-height:1.55;color:#3b2e25">{{ $rsvp->message }}</p>@endif
                    </div>
                    @endforeach
                </div>
                @endif
            </section>

        @elseif($section['key'] === 'gift' && (filled($invitation->gift_account_number) || filled($invitation->gift_address)))
            <section class="sb-section">
                <h2 class="sb-title">kirim tanda kasih</h2>
                <p style="font-size:12px;margin:10px 0 18px;opacity:.75">Doa restu Anda adalah hadiah terindah. Namun bila berkenan mengirimkan tanda kasih:</p>
                @if($invitation->gift_account_number)
                <div class="sb-envelope" style="width:auto;transform:rotate(.8deg)">
                    <p style="font-size:10px;font-weight:700;letter-spacing:.2em;text-transform:uppercase;position:relative" class="sb-olive">{{ $invitation->gift_bank_name }}</p>
                    <p class="sb-serif sb-terra" style="font-size:28px;font-weight:700;letter-spacing:.05em;margin-top:6px;position:relative">{{ $invitation->gift_account_number }}</p>
                    @if($invitation->gift_account_holder)<p class="sb-hand" style="font-size:22px;position:relative">a.n. {{ $invitation->gift_account_holder }}</p>@endif
                    <button type="button" class="sb-btn" style="margin-top:12px;padding:9px 18px;font-size:12px" data-copy="{{ $invitation->gift_account_number }}" onclick="invCopy(this)">Salin Nomor</button>
                </div>
                @endif
                @if($invitation->gift_address)<p style="font-size:12px;margin-top:20px;opacity:.75">Alamat Kirim Kado: {{ $invitation->gift_address }}</p>@endif
            </section>
        @endif
    @endforeach
@endif
</main>

<footer class="sb-col" style="text-align:center;padding:30px 20px 100px">
    <p class="sb-hand sb-terra" style="font-size:30px">terima kasih ♡</p>
    <p style="font-size:11px;opacity:.6;margin-top:4px">Undangan Digital &amp; Galeri oleh <a href="{{ url('/') }}" style="text-decoration:underline">{{ \App\Models\Setting::value('site_name', 'Ans Wedding') }}</a></p>
</footer>
</div>
