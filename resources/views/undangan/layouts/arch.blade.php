{{-- Layout Taman Lengkung (Pastel Garden Arch): bingkai foto lengkung, ornamen ranting daun, kolom sempit seperti kartu cetak --}}
@php
    $date = $invitation->event_date;
    $leaf = '<svg viewBox="0 0 120 40" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M4 20 H116"/><path d="M60 20 c-6 -10 -16 -12 -22 -10 c4 6 12 10 22 10z" fill="currentColor" fill-opacity=".18"/><path d="M60 20 c6 -10 16 -12 22 -10 c-4 6 -12 10 -22 10z" fill="currentColor" fill-opacity=".18"/><path d="M38 20 c-5 7 -12 9 -18 8 c3 -5 10 -8 18 -8z" fill="currentColor" fill-opacity=".18"/><path d="M82 20 c5 7 12 9 18 8 c-3 -5 -10 -8 -18 -8z" fill="currentColor" fill-opacity=".18"/><circle cx="60" cy="20" r="2.4" fill="currentColor"/></svg>';
    $sprig = '<svg viewBox="0 0 80 120" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M10 115 C30 80 40 50 70 6"/><path d="M24 88 c-12 -4 -18 -14 -16 -24 c10 4 16 12 16 24z" fill="currentColor" fill-opacity=".2"/><path d="M34 66 c10 -8 22 -8 28 -2 c-8 6 -18 7 -28 2z" fill="currentColor" fill-opacity=".2"/><path d="M44 46 c-10 -6 -14 -16 -10 -24 c8 6 12 14 10 24z" fill="currentColor" fill-opacity=".2"/><path d="M56 28 c8 -6 18 -6 22 0 c-6 5 -14 6 -22 0z" fill="currentColor" fill-opacity=".2"/></svg>';
@endphp
<style>
    .ar { font-family: 'Inter', sans-serif; background-image: radial-gradient(color-mix(in srgb, var(--inv-accent) 18%, transparent) 1px, transparent 1px); background-size: 22px 22px; }
    .ar-serif { font-family: var(--inv-heading-font); }
    .ar-rose { color: var(--inv-primary); }
    .ar-sage { color: var(--inv-accent); }
    .ar-col { max-width: 460px; margin: 0 auto; padding: 0 18px; }
    .ar-card { background: var(--inv-card); border-radius: 28px; padding: 40px 26px; text-align: center; box-shadow: 0 18px 40px -28px color-mix(in srgb, var(--inv-primary) 60%, transparent); position: relative; overflow: hidden; }
    .ar-stack > * + * { margin-top: 20px; }
    .ar-leaf { width: 120px; height: 40px; margin: 0 auto; color: var(--inv-accent); }
    .ar-title { font-family: var(--inv-heading-font); font-style: italic; font-weight: 500; font-size: 38px; line-height: 1.1; color: var(--inv-primary); margin-top: 6px; }
    .ar-cap { font-size: 10px; letter-spacing: .3em; text-transform: uppercase; color: var(--inv-accent); }
    .ar-btn { display: inline-flex; align-items: center; gap: 8px; padding: 13px 28px; border-radius: 999px; background: var(--inv-primary); color: #fff; font-size: 13px; font-weight: 600; border: 0; box-shadow: 0 10px 24px -12px var(--inv-primary); }
    .ar-arch { border-radius: 999px 999px 18px 18px; overflow: hidden; background: color-mix(in srgb, var(--inv-primary) 10%, var(--inv-card)); position: relative; }
    .ar-arch img, .ar-arch video { width: 100%; height: 100%; object-fit: cover; }
    .ar-arch-frame { padding: 8px; border: 1px solid color-mix(in srgb, var(--inv-accent) 55%, transparent); border-radius: 999px 999px 24px 24px; }
    .ar-mono { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-family: var(--inv-heading-font); font-style: italic; color: var(--inv-primary); }
    .ar-sprig { position: absolute; width: 70px; height: 105px; color: var(--inv-accent); opacity: .75; }

    #inv-cover.ar-cover { position: fixed; inset: 0; z-index: 40; display: flex; align-items: center; justify-content: center; background: var(--inv-surface); transition: opacity .5s; overflow: hidden; }
    .ar-names { font-family: var(--inv-heading-font); font-style: italic; font-weight: 500; font-size: clamp(42px, 12vw, 60px); line-height: 1.05; color: var(--inv-primary); }

    .ar-date-pill { display: inline-flex; align-items: center; gap: 10px; padding: 8px 18px; border-radius: 999px; border: 1px solid color-mix(in srgb, var(--inv-accent) 50%, transparent); font-size: 12px; letter-spacing: .12em; text-transform: uppercase; }
    .ar-duo { display: grid; grid-template-columns: 1fr auto 1fr; gap: 10px; align-items: center; }
    .ar-and { width: 42px; height: 42px; border-radius: 999px; background: var(--inv-primary); color: #fff; display: flex; align-items: center; justify-content: center; font-family: var(--inv-heading-font); font-style: italic; font-size: 22px; }
    .ar-count { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
    .ar-count > div { aspect-ratio: 1; border-radius: 999px; border: 1px solid color-mix(in srgb, var(--inv-primary) 30%, transparent); display: flex; flex-direction: column; align-items: center; justify-content: center; background: var(--inv-surface); }
    .ar-count span:first-child { font-family: var(--inv-heading-font); font-size: 28px; font-weight: 600; line-height: 1; color: var(--inv-primary); }
    .ar-event { border-radius: 160px 160px 22px 22px; border: 1px solid color-mix(in srgb, var(--inv-accent) 45%, transparent); padding: 46px 20px 26px; background: var(--inv-surface); }
    .ar-gal { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; grid-auto-rows: 110px; }
    .ar-gal > div:first-child { grid-column: span 2; grid-row: span 2; border-radius: 999px 999px 16px 16px; }
    .ar-gal > div { border-radius: 14px; overflow: hidden; background: color-mix(in srgb, var(--inv-primary) 8%, transparent); }
    .ar-gal > div:nth-child(4n) { border-radius: 999px 999px 14px 14px; }
    .ar-gal img, .ar-gal video { width: 100%; height: 100%; object-fit: cover; }
    .ar-form { display: grid; gap: 10px; text-align: left; }
    .ar-field { width: 100%; border-radius: 16px; border: 1px solid color-mix(in srgb, var(--inv-primary) 22%, transparent); background: var(--inv-surface); padding: 13px 16px; font-size: 14px; color: var(--inv-text); outline: none; }
    .ar-field:focus { border-color: var(--inv-primary); box-shadow: 0 0 0 3px color-mix(in srgb, var(--inv-primary) 15%, transparent); }
    .ar-form .ar-btn { justify-content: center; margin-top: 6px; }
    .ar-wish { background: var(--inv-surface); border-radius: 18px; padding: 14px 16px; text-align: left; }
    .ar-dock { position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%); z-index: 30; display: flex; gap: 4px; padding: 5px; border-radius: 999px; background: var(--inv-card); box-shadow: 0 12px 30px -14px color-mix(in srgb, var(--inv-primary) 70%, transparent); }
    @media (max-width: 440px) {
        .ar-dock { left: 16px; transform: none; }
    }
    .ar-dock a { padding: 9px 18px; border-radius: 999px; font-size: 12px; font-weight: 600; color: var(--inv-primary); }
    .ar-dock a.is-active { background: var(--inv-primary); color: #fff; }
</style>

<div class="ar">
@if(! $galleryOnly)
<div id="inv-cover" class="ar-cover">
    <span class="ar-sprig" style="top:18px;left:14px">{!! $sprig !!}</span>
    <span class="ar-sprig" style="bottom:18px;right:14px;transform:rotate(180deg)">{!! $sprig !!}</span>
    <div class="ar-col ar-stack" style="text-align:center;width:100%">
        <p class="ar-cap">{{ $invitation->opening_title }}</p>
        <div class="ar-arch-frame" style="width:190px;margin-left:auto;margin-right:auto">
            <div class="ar-arch" style="height:250px">
                @if($showPhotos && $invitation->cover_photo_url)
                    <img src="{{ $invitation->cover_photo_url }}" alt="Sampul">
                @else
                    <span class="ar-mono" style="font-size:64px">{{ mb_substr($brideDisplay, 0, 1) }}&amp;{{ mb_substr($groomDisplay, 0, 1) }}</span>
                @endif
            </div>
        </div>
        <h1 class="ar-names">{{ $brideDisplay }} <span class="ar-sage">&amp;</span> {{ $groomDisplay }}</h1>
        @if($eventDateLabel)<p style="font-size:13px;opacity:.75">{{ $eventDateLabel }}</p>@endif
        @if(filled($guestName))
        <div>
            <p style="font-size:11px;opacity:.65">Kepada Yth. Bapak/Ibu/Saudara/i</p>
            <p class="ar-serif ar-rose" style="font-size:24px;font-weight:600">{{ $guestName }}</p>
        </div>
        @endif
        <button type="button" onclick="openInvitation()" class="ar-btn"><span class="material-symbols-outlined" style="font-size:18px">local_florist</span>Buka Undangan</button>
    </div>
</div>
@endif

<main class="ar-col ar-stack" style="padding-top:28px;padding-bottom:40px">
    @if(session('rsvp_status'))
    <div class="ar-card" style="padding:16px 20px;font-size:13px">{{ session('rsvp_status') }}</div>
    @endif

@if($galleryOnly)
    <section class="ar-card ar-stack">
        <div class="ar-leaf">{!! $leaf !!}</div>
        <p class="ar-cap">Galeri Pernikahan</p>
        <h1 class="ar-title">{{ $album?->title ?? ($brideDisplay . ' & ' . $groomDisplay) }}</h1>
        @if($album?->description)<p style="font-size:13px;opacity:.75">{{ $album->description }}</p>@endif
        @if($showPhotos && $galleryPhotos->isNotEmpty())
            <div class="ar-gal">
                @foreach($galleryPhotos as $photo)
                <div>
                    @if($photo->isVideo())
                        <video src="{{ $photo->url }}" controls preload="metadata" playsinline></video>
                    @else
                        <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Galeri' }}" loading="lazy">
                    @endif
                </div>
                @endforeach
            </div>
        @elseif(! $showPhotos)
            <p style="font-size:13px;opacity:.75;padding:24px 0">Pemilik undangan menonaktifkan tampilan foto pribadi untuk menjaga privasi.</p>
        @else
            <p style="font-size:13px;opacity:.75;padding:24px 0">Belum ada foto yang diunggah ke album ini.</p>
        @endif
    </section>
@else
    @foreach($invitation->orderedSections() as $section)
        @continue(empty($section['enabled']))

        @if($section['key'] === 'hero')
            <section class="ar-card ar-stack" style="padding-top:34px">
                <span class="ar-sprig" style="top:10px;left:6px">{!! $sprig !!}</span>
                <span class="ar-sprig" style="top:10px;right:6px;transform:scaleX(-1)">{!! $sprig !!}</span>
                <p class="ar-cap">{{ $invitation->opening_title }}</p>
                <div class="ar-arch-frame" style="width:78%;margin-left:auto;margin-right:auto">
                    <div class="ar-arch" style="aspect-ratio:3/4">
                        @if($showPhotos && $invitation->cover_photo_url)
                            <img src="{{ $invitation->cover_photo_url }}" alt="{{ $brideDisplay }} & {{ $groomDisplay }}">
                        @else
                            <span class="ar-mono" style="font-size:88px">{{ mb_substr($brideDisplay, 0, 1) }}&amp;{{ mb_substr($groomDisplay, 0, 1) }}</span>
                        @endif
                    </div>
                </div>
                <h1 class="ar-names">{{ $brideDisplay }}<br><span class="ar-sage" style="font-size:.6em">&amp;</span><br>{{ $groomDisplay }}</h1>
                @if($date)
                <p class="ar-date-pill">{{ $date->translatedFormat('l') }} <span class="ar-sage">✿</span> {{ $date->translatedFormat('d F Y') }}</p>
                @endif
                @if($invitation->opening_message)<p style="font-size:13px;line-height:1.75;opacity:.8">{{ $invitation->opening_message }}</p>@endif
            </section>

        @elseif($section['key'] === 'quote' && filled($invitation->quote_text))
            <section class="ar-card ar-stack">
                <div class="ar-leaf">{!! $leaf !!}</div>
                <p class="ar-serif" style="font-size:21px;font-style:italic;line-height:1.6">&ldquo;{{ $invitation->quote_text }}&rdquo;</p>
                @if($invitation->quote_source)<p class="ar-cap">{{ $invitation->quote_source }}</p>@endif
            </section>

        @elseif($section['key'] === 'couple')
            <section class="ar-card ar-stack">
                <div class="ar-leaf">{!! $leaf !!}</div>
                <h2 class="ar-title">Kedua Mempelai</h2>
                <div class="ar-duo">
                    @foreach([[$brideDisplay, $invitation->bride_photo_url], [$groomDisplay, $invitation->groom_photo_url]] as $i => [$nick, $photo])
                        @if($i === 1)<span class="ar-and">&amp;</span>@endif
                        <div class="ar-arch-frame" style="padding:5px">
                            <div class="ar-arch" style="aspect-ratio:3/4.4">
                                @if($showPhotos && $photo)
                                    <img src="{{ $photo }}" alt="{{ $nick }}">
                                @else
                                    <span class="ar-mono" style="font-size:52px">{{ strtoupper(mb_substr($nick, 0, 1)) }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                    @foreach([[$brideDisplay, $invitation->bride_name, $invitation->bride_parents], [$groomDisplay, $invitation->groom_name, $invitation->groom_parents]] as [$nick, $full, $parents])
                    <div>
                        <h3 class="ar-serif ar-rose" style="font-size:22px;font-weight:600;line-height:1.15">{{ $full ?: $nick }}</h3>
                        @if($parents)<p style="font-size:11px;line-height:1.6;margin-top:6px;opacity:.7">{{ $parents }}</p>@endif
                    </div>
                    @endforeach
                </div>
            </section>

        @elseif($section['key'] === 'countdown' && $date)
            <section class="ar-card ar-stack">
                <div class="ar-leaf">{!! $leaf !!}</div>
                <h2 class="ar-title">Menghitung Hari</h2>
                <div id="inv-countdown" data-target="{{ $date->format('Y-m-d') }}T09:00:00" class="ar-count">
                    @foreach([['days', 'Hari'], ['hours', 'Jam'], ['minutes', 'Menit'], ['seconds', 'Detik']] as [$unit, $lbl])
                    <div><span id="cd-{{ $unit }}">0</span><span style="font-size:9px;letter-spacing:.15em;text-transform:uppercase;opacity:.7">{{ $lbl }}</span></div>
                    @endforeach
                </div>
            </section>

        @elseif($section['key'] === 'events')
            <section class="ar-card ar-stack">
                <div class="ar-leaf">{!! $leaf !!}</div>
                <h2 class="ar-title">Waktu &amp; Tempat</h2>
                @foreach([[$invitation->akad_title, $invitation->akad_time, $invitation->akad_venue, $invitation->akad_address, 'favorite'], [$invitation->resepsi_title, $invitation->resepsi_time, $invitation->resepsi_venue, $invitation->resepsi_address, 'celebration']] as [$title, $time, $venue, $address, $icon])
                <div class="ar-event">
                    <span class="material-symbols-outlined ar-sage" style="font-size:26px">{{ $icon }}</span>
                    <h3 class="ar-serif ar-rose" style="font-size:28px;font-style:italic;margin-top:4px">{{ $title }}</h3>
                    @if($date)<p class="ar-cap" style="margin-top:8px">{{ $date->translatedFormat('l, d F Y') }}</p>@endif
                    @if($time)<p style="font-size:13px;font-weight:600;margin-top:6px">{{ $time }}</p>@endif
                    @if($venue)<p style="font-size:14px;margin-top:10px">{{ $venue }}</p>@endif
                    @if($address)<p style="font-size:12px;line-height:1.6;opacity:.7">{{ $address }}</p>@endif
                </div>
                @endforeach
                @if($invitation->maps_url)
                <a href="{{ $invitation->maps_url }}" target="_blank" rel="noopener" class="ar-btn"><span class="material-symbols-outlined" style="font-size:18px">location_on</span>Buka Google Maps</a>
                @endif
            </section>

        @elseif($section['key'] === 'story' && filled($invitation->love_story))
            <section class="ar-card ar-stack">
                <div class="ar-leaf">{!! $leaf !!}</div>
                <h2 class="ar-title">Kisah Cinta</h2>
                <p style="font-size:14px;line-height:1.85;opacity:.85;white-space:pre-line">{{ $invitation->love_story }}</p>
            </section>

        @elseif($section['key'] === 'gallery' && $showPhotos && $galleryPhotos->isNotEmpty())
            <section class="ar-card ar-stack">
                <div class="ar-leaf">{!! $leaf !!}</div>
                <h2 class="ar-title">Galeri Momen</h2>
                <div class="ar-gal">
                    @foreach($galleryPhotos->take(7) as $photo)
                    <div>
                        @if($photo->isVideo())
                            <video src="{{ $photo->url }}" controls preload="metadata" playsinline></video>
                        @else
                            <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Galeri' }}" loading="lazy">
                        @endif
                    </div>
                    @endforeach
                </div>
                <a href="{{ $galleryUrl }}" class="ar-rose" style="font-size:12px;font-weight:600;text-decoration:underline">Lihat Semua Foto &rarr;</a>
            </section>

        @elseif($section['key'] === 'rsvp')
            <section id="rsvp" class="ar-card ar-stack">
                <div class="ar-leaf">{!! $leaf !!}</div>
                <h2 class="ar-title">RSVP &amp; Doa Restu</h2>
                <p style="font-size:12px;opacity:.7">Konfirmasikan kehadiran dan tuliskan doa restu terbaik Anda.</p>
                @include('undangan.partials.rsvp-form', ['formClass' => 'ar-form', 'fieldClass' => 'ar-field', 'buttonClass' => 'ar-btn'])
                @if($rsvps->isNotEmpty())
                <div style="display:grid;gap:10px;max-height:380px;overflow-y:auto">
                    @foreach($rsvps as $rsvp)
                    <div class="ar-wish">
                        <div style="display:flex;justify-content:space-between;gap:8px;font-size:12px"><strong class="ar-rose">{{ $rsvp->guest_name }}</strong><span class="ar-sage">{{ $rsvp->attendanceLabel() }}</span></div>
                        @if($rsvp->message)<p style="font-size:12px;line-height:1.6;margin-top:4px;opacity:.8">{{ $rsvp->message }}</p>@endif
                    </div>
                    @endforeach
                </div>
                @endif
            </section>

        @elseif($section['key'] === 'gift' && (filled($invitation->gift_account_number) || filled($invitation->gift_address)))
            <section class="ar-card ar-stack">
                <div class="ar-leaf">{!! $leaf !!}</div>
                <h2 class="ar-title">Amplop Digital</h2>
                <p style="font-size:12px;opacity:.7">Doa restu Anda adalah hadiah terindah. Namun bila berkenan mengirimkan tanda kasih:</p>
                @if($invitation->gift_account_number)
                <div style="border-radius:22px;padding:22px;background:var(--inv-surface)">
                    <p class="ar-cap">{{ $invitation->gift_bank_name }}</p>
                    <p class="ar-serif ar-rose" style="font-size:28px;font-weight:600;letter-spacing:.06em;margin-top:6px">{{ $invitation->gift_account_number }}</p>
                    @if($invitation->gift_account_holder)<p style="font-size:12px;opacity:.7">a.n. {{ $invitation->gift_account_holder }}</p>@endif
                    <button type="button" class="ar-btn" style="margin-top:14px;padding:9px 20px;font-size:12px" data-copy="{{ $invitation->gift_account_number }}" onclick="invCopy(this)">Salin Nomor</button>
                </div>
                @endif
                @if($invitation->gift_address)<p style="font-size:12px;opacity:.75">Alamat Kirim Kado: {{ $invitation->gift_address }}</p>@endif
            </section>
        @endif
    @endforeach
@endif
</main>

<footer class="ar-col" style="text-align:center;padding-bottom:100px">
    <div class="ar-leaf">{!! $leaf !!}</div>
    <p class="ar-serif ar-rose" style="font-size:26px;font-style:italic;margin-top:6px">{{ $brideDisplay }} &amp; {{ $groomDisplay }}</p>
    <p style="font-size:11px;opacity:.6;margin-top:6px">Undangan Digital &amp; Galeri oleh <a href="{{ url('/') }}" style="text-decoration:underline">{{ \App\Models\Setting::value('site_name', 'Ans Wedding') }}</a></p>
</footer>

<nav class="ar-dock" aria-label="Navigasi undangan">
    <a href="{{ $homeUrl }}" class="{{ ! $galleryOnly ? 'is-active' : '' }}">Undangan</a>
    @if($showPhotos)<a href="{{ $galleryUrl }}" class="{{ $galleryOnly ? 'is-active' : '' }}">Galeri</a>@endif
</nav>
</div>
