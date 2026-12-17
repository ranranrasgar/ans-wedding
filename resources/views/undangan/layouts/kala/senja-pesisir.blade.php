{{-- Template Kala "Senja Pesisir" (Pro). Dibuat otomatis oleh tools/kala/convert.py dari desain Stitch; ubah konverternya, bukan file ini. --}}
@php(include resource_path('views/undangan/layouts/kala/_setup.php'))
<link rel="stylesheet" href="{{ asset('invitation-templates/kala/kala.css') }}?v={{ @filemtime(public_path('invitation-templates/kala/kala.css')) }}">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Plus+Jakarta+Sans:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<div class="kala bg-light-surface text-light-on-surface font-body antialiased" style="min-height:100vh">
<main class="min-h-screen max-w-md mx-auto bg-light-surface flex flex-col">
@if($galleryOnly)
<section class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs text-center">
    <span class="font-mono text-label-sm text-light-primary uppercase">Galeri Pernikahan</span>
    <h1 class="font-headline text-headline-lg-mobile text-light-on-surface">{{ $album?->title ?? ($groomDisplay . ' & ' . $brideDisplay) }}</h1>
    @if($album?->description)<p class="font-body text-body-sm text-light-on-surface">{{ $album->description }}</p>@endif
  </div>
  @if($showPhotos && $galleryPhotos->isNotEmpty())
  <div class="grid grid-cols-2 gap-gutter-sm">
    @foreach($galleryPhotos as $photo)
      @if($photo->isVideo())
        <video src="{{ $photo->url }}" controls preload="metadata" playsinline class="w-full h-44 object-cover rounded-lg"></video>
      @else
        <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Galeri' }}" loading="lazy" class="w-full h-44 object-cover rounded-lg">
      @endif
    @endforeach
  </div>
  @elseif(! $showPhotos)
  <p class="font-body text-body-sm text-light-on-surface" style="text-align:center">Pemilik undangan menonaktifkan tampilan foto pribadi untuk menjaga privasi.</p>
  @else
  <p class="font-body text-body-sm text-light-on-surface" style="text-align:center">Belum ada foto yang diunggah ke album ini.</p>
  @endif
  <div style="text-align:center"><a href="{{ $homeUrl }}" class="font-mono text-label-sm text-light-primary uppercase" style="text-decoration:underline">&larr; Kembali ke Undangan</a></div>
</section>
@else

    <!-- Halaman Pembuka -->
    <section id="inv-cover" style="position:fixed;inset:0;z-index:40;justify-content:center;overflow-y:auto;transition:opacity .5s" class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant bg-light-surface-container-low flex flex-col items-center text-center gap-gutter-md">
      <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-primary uppercase tracking-widest">{{ mb_strtoupper($invitation->opening_title ?: 'Undangan Pernikahan') }}</span>
      <h2 data-design-text-token="display-lg-mobile" class="font-headline text-display-lg-mobile text-light-on-surface">{{ $groomDisplay }} &amp; {{ $brideDisplay }}</h2>
      <div class="rounded-lg border border-light-outline-variant bg-light-surface px-gutter-lg py-gutter-sm flex flex-col gap-gutter-xs">
        <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface">Kepada Yth. Bapak/Ibu/Saudara/i</span>
        <span data-design-text-token="title-md" class="font-body text-title-md text-light-on-surface">{{ filled($guestName) ? $guestName : 'Tamu Undangan' }}</span>
      </div>
      <button type="button" onclick="openInvitation()" class="inline-flex items-center gap-gutter-sm rounded-full bg-light-primary text-light-on-primary px-gutter-lg py-gutter-sm transition-opacity duration-state-change hover:opacity-90">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">drafts</span>
        <span data-design-text-token="label-lg" class="font-body text-label-lg">Buka Undangan</span>
      </button>
    </section>

    <!-- Editorial Cover with Asymmetric Date Rail -->
    <header class="grid grid-cols-[44px_1fr] border-b border-light-outline-variant">
      <aside class="border-r border-light-outline-variant flex flex-col items-center justify-between py-gutter-lg bg-light-surface-container-low">
        <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-primary uppercase tracking-widest" style="writing-mode: vertical-rl; transform: rotate(180deg);">EDISI 01 • {{ mb_strtoupper($cityLabel) }}</span>
        <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-on-surface-variant" style="writing-mode: vertical-rl; transform: rotate(180deg);">{{ $date?->format('d.m.Y') }}</span>
      </aside>

      <div class="p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between">
          <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-tertiary uppercase">Undangan Pernikahan</span>
          <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-on-surface-variant">{{ mb_strtoupper($cityLabel) }}</span>
        </div>

        <h1 data-design-text-token="display-lg-mobile" class="font-headline text-display-lg-mobile text-light-primary text-balance">
          {{ $groomDisplay }} <em class="italic font-medium text-light-tertiary">&amp;</em> {{ $brideDisplay }}
        </h1>

        <div class="rounded-t-full overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
          <img src="{{ ($showPhotos && $invitation->cover_photo_url && ! $kalaDemo) ? $invitation->cover_photo_url : asset('invitation-templates/kala/senja-pesisir/1.webp') }}" alt="{{ $brideDisplay }} &amp; {{ $groomDisplay }}" class="w-full h-72 object-cover">
        </div>

        <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">
          {{ $invitation->opening_message ?: 'Dengan penuh syukur, kami mengundang Anda untuk hadir dan memberikan doa restu di hari bahagia kami.' }}
        </p>
      </div>
    </header>

    <!-- Live Countdown Strip -->
    @if($on('countdown'))
<section class="bg-light-primary text-light-on-primary px-gutter-lg py-gutter-lg flex flex-col gap-gutter-sm">
      <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-on-primary-container uppercase">Menuju Hari Bahagia</span>
      <div id="inv-countdown" data-target="{{ $countdownTarget }}" class="grid grid-cols-4 gap-gutter-sm text-center" id="countdown-grid">
        <div class="bg-light-primary-container rounded-md py-gutter-sm px-gutter-xs flex flex-col">
          <span id="cd-days" data-design-text-token="mono-metric" class="font-mono text-mono-metric text-light-on-primary tabular-nums">00</span>
          <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-primary-container">Hari</span>
        </div>
        <div class="bg-light-primary-container rounded-md py-gutter-sm px-gutter-xs flex flex-col">
          <span id="cd-hours" data-design-text-token="mono-metric" class="font-mono text-mono-metric text-light-on-primary tabular-nums">00</span>
          <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-primary-container">Jam</span>
        </div>
        <div class="bg-light-primary-container rounded-md py-gutter-sm px-gutter-xs flex flex-col">
          <span id="cd-minutes" data-design-text-token="mono-metric" class="font-mono text-mono-metric text-light-on-primary tabular-nums">00</span>
          <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-primary-container">Menit</span>
        </div>
        <div class="bg-light-primary-container rounded-md py-gutter-sm px-gutter-xs flex flex-col">
          <span id="cd-seconds" data-design-text-token="mono-metric" class="font-mono text-mono-metric text-light-on-primary tabular-nums">00</span>
          <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-primary-container">Detik</span>
        </div>
      </div>
    </section>
@endif

    <!-- Foto Mempelai Pria & Wanita -->
    @if($on('quote') && filled($invitation->quote_text))
<section class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs text-center">
    <span class="font-mono text-label-sm text-light-primary uppercase">Doa &amp; Harapan</span>
    <h2 class="font-headline text-headline-lg-mobile text-light-on-surface">Kutipan</h2>
  </div>
  <p class="font-body text-body-sm text-light-on-surface" style="text-align:center;font-style:italic;font-size:17px;line-height:1.75">&ldquo;{{ $invitation->quote_text }}&rdquo;</p>
  @if($invitation->quote_source)<p class="font-mono text-label-sm text-light-primary uppercase" style="text-align:center">{{ $invitation->quote_source }}</p>@endif
</section>
@endif
@if($on('couple'))
<section id="mempelai-section" class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md">
      <div class="flex flex-col gap-gutter-xs text-center">
        <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-primary uppercase">MEMPELAI</span>
        <h2 data-design-text-token="headline-lg-mobile" class="font-headline text-headline-lg-mobile text-light-on-surface">Mempelai Pria &amp; Wanita</h2>
      </div>
      <div class="grid grid-cols-2 gap-gutter-sm">
        <article class="rounded-xl bg-light-surface-container-low border border-light-outline-variant overflow-hidden flex flex-col">
          @php($kp = $showPhotos ? $invitation->groom_photo_url : null)@if($kp || $kalaDemo)<img src="{{ $kp ?: asset('invitation-templates/kala/senja-pesisir/2.webp') }}" alt="{{ $groomDisplay }}" class="w-full h-44 object-cover">@else<div class="w-full h-44 object-cover" style="display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:56px;opacity:.85;background:rgba(0,0,0,.05)">{{ mb_strtoupper(mb_substr($groomDisplay, 0, 1)) }}</div>@endif
          <div class="p-gutter-sm flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-primary uppercase">PRIA</span>
            <h3 data-design-text-token="title-md" class="font-body text-title-md text-light-on-surface">{{ $groomDisplay }}</h3>
            <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface">{{ $invitation->groom_parents ?: 'Mempelai Pria' }}</p>
          </div>
        </article>
        <article class="rounded-xl bg-light-surface-container-low border border-light-outline-variant overflow-hidden flex flex-col">
          @php($kp = $showPhotos ? $invitation->bride_photo_url : null)@if($kp || $kalaDemo)<img src="{{ $kp ?: asset('invitation-templates/kala/senja-pesisir/3.webp') }}" alt="{{ $brideDisplay }}" class="w-full h-44 object-cover">@else<div class="w-full h-44 object-cover" style="display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:56px;opacity:.85;background:rgba(0,0,0,.05)">{{ mb_strtoupper(mb_substr($brideDisplay, 0, 1)) }}</div>@endif
          <div class="p-gutter-sm flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-primary uppercase">WANITA</span>
            <h3 data-design-text-token="title-md" class="font-body text-title-md text-light-on-surface">{{ $brideDisplay }}</h3>
            <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface">{{ $invitation->bride_parents ?: 'Mempelai Wanita' }}</p>
          </div>
        </article>
      </div>
    </section>
@endif
@if($on('story') && filled($invitation->love_story))
<section class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs text-center">
    <span class="font-mono text-label-sm text-light-primary uppercase">Perjalanan Kami</span>
    <h2 class="font-headline text-headline-lg-mobile text-light-on-surface">Kisah Cinta</h2>
  </div>
  <p class="font-body text-body-sm text-light-on-surface" style="white-space:pre-line;line-height:1.8">{{ $invitation->love_story }}</p>
</section>
@endif

    <!-- Couple & Parents -->
    <section class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-lg">
      <div class="flex flex-col gap-gutter-xs">
        <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-tertiary uppercase">Mempelai</span>
        <h2 data-design-text-token="headline-lg-mobile" class="font-headline text-headline-lg-mobile text-light-primary">Dua Keluarga, Satu Tujuan</h2>
      </div>
      <div class="grid grid-cols-1 gap-gutter-md">
        <article class="rounded-lg bg-light-surface-container-low p-gutter-md border border-light-outline-variant flex flex-col gap-gutter-xs">
          <h3 data-design-text-token="title-md" class="font-body text-title-md text-light-primary">{{ ($invitation->groom_name ?: $groomDisplay) }}</h3>
          <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">{{ $invitation->groom_parents }}</p>
        </article>
        <article class="rounded-lg bg-light-surface-container-low p-gutter-md border border-light-outline-variant flex flex-col gap-gutter-xs">
          <h3 data-design-text-token="title-md" class="font-body text-title-md text-light-primary">{{ ($invitation->bride_name ?: $brideDisplay) }}</h3>
          <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">{{ $invitation->bride_parents }}</p>
        </article>
      </div>
    </section>

    <!-- Schedule & Venue -->
    @if($on('events'))
<section class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-lg">
      <div class="flex flex-col gap-gutter-xs">
        <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-tertiary uppercase">Rangkaian Acara</span>
        <h2 data-design-text-token="headline-lg-mobile" class="font-headline text-headline-lg-mobile text-light-primary">{{ $date?->translatedFormat('l, d F Y') }}</h2>
      </div>

      <div class="flex flex-col gap-gutter-md">
        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-sm">
          <div class="flex items-center justify-between">
            <h3 data-design-text-token="title-md" class="font-body text-title-md text-light-primary">Pemberkatan &amp; Janji Suci</h3>
            <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-tertiary">{{ $akadTime }}</span>
          </div>
          <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">{{ $venueAddress }}</p>
        </article>

        <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="rounded-xl bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
          <div class="flex items-center justify-between">
            <h3 data-design-text-token="title-md" class="font-body text-title-md text-light-primary">Jamuan Senja</h3>
            <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-tertiary">{{ $resepsiTime }}</span>
          </div>
          <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">{{ $venueAddress }}</p>
          <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
            <button type="button" onclick="invCopy(this)" data-copy="{{ $venueAddressFull }}" class="inline-flex items-center gap-gutter-sm rounded-full bg-light-primary text-light-on-primary px-gutter-md py-gutter-sm transition-opacity duration-state-change hover:opacity-90">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
              <span data-design-text-token="label-lg" class="font-body text-label-lg">Salin Alamat</span>
            </button>
@if($invitation->maps_url)<a href="{{ $invitation->maps_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-gutter-sm rounded-full bg-light-primary text-light-on-primary px-gutter-md py-gutter-sm transition-opacity duration-state-change hover:opacity-90" style="margin-left:6px"><span class="material-symbols-outlined" aria-hidden="true">map</span><span class="font-body text-label-lg">Google Maps</span></a>@endif
            <a href="#rsvp-section" class="inline-flex items-center gap-gutter-sm rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface px-gutter-md py-gutter-sm">
              <span data-design-text-token="label-lg" class="font-body text-label-lg">Isi RSVP</span>
            </a>
          </div>
        </article>
      </div>
    </section>
@endif
@if($hasSecondEvent)
@if($on('events'))
<section class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs text-center">
    <span class="font-mono text-label-sm text-light-primary uppercase">{{ $date?->translatedFormat('l, d F Y') }}</span>
    <h2 class="font-headline text-headline-lg-mobile text-light-on-surface">Detail Lokasi Acara</h2>
  </div>
  @foreach($eventList as $ev)
  <article class="rounded-xl bg-light-surface-container-low border border-light-outline-variant overflow-hidden flex flex-col" style="padding:16px">
    <span class="font-mono text-label-sm text-light-primary uppercase">{{ $ev['title'] }}@if($ev['time']) · {{ $ev['time'] }}@endif</span>
    @if($ev['venue'])<h3 class="font-body text-title-md" style="margin-top:4px">{{ $ev['venue'] }}</h3>@endif
    @if($ev['address'])<p class="font-body text-body-sm text-light-on-surface">{{ $ev['address'] }}</p>@endif
  </article>
  @endforeach
</section>
@endif
@endif

    <!-- Interactive RSVP Form -->
    
    <!-- Galeri Foto -->
    @if($on('gallery') && count($gallerySlots))
<section id="galeri-section" class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md">
      <div class="flex items-baseline justify-between">
        <h2 data-design-text-token="headline-lg-mobile" class="font-headline text-headline-lg-mobile text-light-on-surface">Galeri Momen</h2>
        <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-primary uppercase">{{ str_pad((string) $galleryTotal, 2, '0', STR_PAD_LEFT) }} FOTO</span>
      </div>
      <div class="grid grid-cols-2 gap-gutter-sm">
        @isset($gallerySlots[0])<img src="{{ $gallerySlots[0] }}" alt="Galeri {{ $brideDisplay }} &amp; {{ $groomDisplay }}" loading="lazy" class="col-span-2 w-full h-44 object-cover rounded-lg border border-light-outline-variant">@endisset
        @isset($gallerySlots[1])<img src="{{ $gallerySlots[1] }}" alt="Galeri {{ $brideDisplay }} &amp; {{ $groomDisplay }}" loading="lazy" class="w-full h-36 object-cover rounded-lg border border-light-outline-variant">@endisset
        @isset($gallerySlots[2])<img src="{{ $gallerySlots[2] }}" alt="Galeri {{ $brideDisplay }} &amp; {{ $groomDisplay }}" loading="lazy" class="w-full h-36 object-cover rounded-lg border border-light-outline-variant">@endisset
        @isset($gallerySlots[3])<img src="{{ $gallerySlots[3] }}" alt="Galeri {{ $brideDisplay }} &amp; {{ $groomDisplay }}" loading="lazy" class="col-span-2 w-full h-40 object-cover rounded-lg border border-light-outline-variant">@endisset
      </div>
    </section>
<div style="text-align:center;padding:0 0 8px"><a href="{{ $galleryUrl }}" class="font-mono text-label-sm text-light-primary uppercase" style="text-decoration:underline">Lihat Semua Foto &rarr;</a></div>
@endif

@if($on('rsvp'))
<section id="rsvp-section" class="px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg bg-light-surface-container-low">
      <div class="flex flex-col gap-gutter-xs">
        <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-tertiary uppercase">Konfirmasi Kehadiran</span>
        <h2 data-design-text-token="headline-lg-mobile" class="font-headline text-headline-lg-mobile text-light-primary">Kehadiran Anda Sangat Berarti</h2>
      </div>

      @include('undangan.partials.rsvp-form', ['formClass' => 'flex flex-col gap-gutter-md kala-form', 'fieldClass' => 'w-full rounded-md border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary', 'buttonClass' => 'w-full inline-flex items-center justify-center rounded-full bg-light-primary text-light-on-primary px-gutter-lg py-gutter-md transition-opacity duration-state-change hover:opacity-90', 'buttonLabel' => 'Kirim Konfirmasi Kehadiran'])
@if($rsvps->isNotEmpty())
<div class="flex flex-col gap-gutter-sm" style="max-height:360px;overflow-y:auto;margin-top:12px">
    @foreach($rsvps as $rsvp)
    <div class="rounded-xl bg-light-surface-container-low border border-light-outline-variant overflow-hidden flex flex-col" style="padding:12px 14px">
        <div style="display:flex;justify-content:space-between;gap:8px"><span class="font-body text-title-md">{{ $rsvp->guest_name }}</span><span class="font-mono text-label-sm text-light-primary uppercase" style="opacity:.75">{{ $rsvp->attendanceLabel() }}</span></div>
        @if($rsvp->message)<p class="font-body text-body-sm text-light-on-surface" style="margin-top:4px">{{ $rsvp->message }}</p>@endif
    </div>
    @endforeach
</div>
@endif

    </section>
@endif

    @if($on('gift') && (filled($invitation->gift_account_number) || filled($invitation->gift_address)))
<section class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs text-center">
    <span class="font-mono text-label-sm text-light-primary uppercase">Tanda Kasih</span>
    <h2 class="font-headline text-headline-lg-mobile text-light-on-surface">Amplop Digital</h2>
  </div>
  <p class="font-body text-body-sm text-light-on-surface" style="text-align:center">Doa restu Anda adalah hadiah terindah. Namun bila berkenan mengirimkan tanda kasih:</p>
  @if($invitation->gift_account_number)
  <article class="rounded-xl bg-light-surface-container-low border border-light-outline-variant overflow-hidden flex flex-col" style="padding:18px;text-align:center">
    <span class="font-mono text-label-sm text-light-primary uppercase">{{ $invitation->gift_bank_name }}</span>
    <p class="font-mono text-mono-metric" style="margin-top:6px">{{ $invitation->gift_account_number }}</p>
    @if($invitation->gift_account_holder)<p class="font-body text-body-sm text-light-on-surface">a.n. {{ $invitation->gift_account_holder }}</p>@endif
    <button type="button" class="inline-flex items-center gap-gutter-sm rounded-full bg-light-primary text-light-on-primary px-gutter-md py-gutter-sm transition-opacity duration-state-change hover:opacity-90" style="margin-top:12px" data-copy="{{ $invitation->gift_account_number }}" onclick="invCopy(this)">Salin Nomor</button>
  </article>
  @endif
  @if($invitation->gift_address)<p class="font-body text-body-sm text-light-on-surface" style="text-align:center">Alamat kirim kado: {{ $invitation->gift_address }}</p>@endif
</section>
@endif
<footer class="px-gutter-lg py-gutter-lg text-center border-t border-light-outline-variant">
      <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-on-surface-variant uppercase">{{ mb_strtoupper($groomDisplay) }} &amp; {{ mb_strtoupper($brideDisplay) }} • {{ $date?->format('d.m.Y') }}</span>
    </footer>
  
@endif
<p class="font-mono text-label-sm text-light-primary uppercase" style="text-align:center;padding:18px 0 90px;opacity:.7">Undangan Digital oleh <a href="{{ url('/') }}" style="text-decoration:underline">{{ \App\Models\Setting::value('site_name', 'Ans Wedding') }}</a></p>
</main>
</div>
