{{-- Template Kala "Tiket Kenangan" (Pro). Dibuat otomatis oleh tools/kala/convert.py dari desain Stitch; ubah konverternya, bukan file ini. --}}
@php(include resource_path('views/undangan/layouts/kala/_setup.php'))
<link rel="stylesheet" href="{{ asset('invitation-templates/kala/kala.css') }}?v={{ @filemtime(public_path('invitation-templates/kala/kala.css')) }}">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Plus+Jakarta+Sans:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<div class="kala bg-sand-linen text-espresso font-body antialiased" style="min-height:100vh">
<main class="min-h-screen max-w-md mx-auto bg-sand-linen p-gutter-md flex flex-col gap-gutter-md">
@if($galleryOnly)
<section class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs text-center">
    <span class="font-mono text-label-sm text-terracotta uppercase">Galeri Pernikahan</span>
    <h1 class="font-headline text-headline-lg-mobile text-espresso">{{ $album?->title ?? ($groomDisplay . ' & ' . $brideDisplay) }}</h1>
    @if($album?->description)<p class="font-body text-body-sm text-espresso">{{ $album->description }}</p>@endif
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
  <p class="font-body text-body-sm text-espresso" style="text-align:center">Pemilik undangan menonaktifkan tampilan foto pribadi untuk menjaga privasi.</p>
  @else
  <p class="font-body text-body-sm text-espresso" style="text-align:center">Belum ada foto yang diunggah ke album ini.</p>
  @endif
  <div style="text-align:center"><a href="{{ $homeUrl }}" class="font-mono text-label-sm text-terracotta uppercase" style="text-decoration:underline">&larr; Kembali ke Undangan</a></div>
</section>
@else

    <!-- Halaman Pembuka -->
    <section id="inv-cover" style="position:fixed;inset:0;z-index:40;justify-content:center;overflow-y:auto;transition:opacity .5s" class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant bg-alabaster flex flex-col items-center text-center gap-gutter-md">
      <span data-design-text-token="label-sm" class="font-mono text-label-sm text-terracotta uppercase tracking-widest">{{ mb_strtoupper($invitation->opening_title ?: 'Undangan Pernikahan') }}</span>
      <h2 data-design-text-token="display-lg-mobile" class="font-headline text-display-lg-mobile text-espresso">{{ $groomDisplay }} &amp; {{ $brideDisplay }}</h2>
      <div class="rounded-lg border border-light-outline-variant bg-sand-linen px-gutter-lg py-gutter-sm flex flex-col gap-gutter-xs">
        <span data-design-text-token="body-sm" class="font-body text-body-sm text-espresso">Kepada Yth. Bapak/Ibu/Saudara/i</span>
        <span data-design-text-token="title-md" class="font-body text-title-md text-espresso">{{ filled($guestName) ? $guestName : 'Tamu Undangan' }}</span>
      </div>
      <button type="button" onclick="openInvitation()" class="inline-flex items-center gap-gutter-sm rounded-full bg-espresso text-sand-linen px-gutter-lg py-gutter-sm transition-opacity duration-state-change hover:opacity-90">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">drafts</span>
        <span data-design-text-token="label-lg" class="font-body text-label-lg">Buka Undangan</span>
      </button>
    </section>

    <!-- Keepsake Ticket Card -->
    <article class="rounded-lg bg-alabaster border border-espresso flex flex-col overflow-hidden">
      <!-- Ticket Header -->
      <header class="bg-espresso text-sand-linen px-gutter-lg py-gutter-md flex items-center justify-between">
        <span data-design-text-token="label-sm" class="font-mono text-label-sm uppercase">PASS PERNIKAHAN • {{ mb_strtoupper($cityLabel) }}</span>
        <span data-design-text-token="label-sm" class="font-mono text-label-sm text-champagne">NO. {{ $date?->format('dm-y') }}</span>
      </header>

    <!-- Foto Mempelai Pria & Wanita -->
    @if($on('quote') && filled($invitation->quote_text))
<section class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs text-center">
    <span class="font-mono text-label-sm text-terracotta uppercase">Doa &amp; Harapan</span>
    <h2 class="font-headline text-headline-lg-mobile text-espresso">Kutipan</h2>
  </div>
  <p class="font-body text-body-sm text-espresso" style="text-align:center;font-style:italic;font-size:17px;line-height:1.75">&ldquo;{{ $invitation->quote_text }}&rdquo;</p>
  @if($invitation->quote_source)<p class="font-mono text-label-sm text-terracotta uppercase" style="text-align:center">{{ $invitation->quote_source }}</p>@endif
</section>
@endif
@if($on('couple'))
<section id="mempelai-section" class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md">
      <div class="flex flex-col gap-gutter-xs text-center">
        <span data-design-text-token="label-sm" class="font-mono text-label-sm text-terracotta uppercase">MEMPELAI</span>
        <h2 data-design-text-token="headline-lg-mobile" class="font-headline text-headline-lg-mobile text-espresso">Mempelai Pria &amp; Wanita</h2>
      </div>
      <div class="grid grid-cols-2 gap-gutter-sm">
        <article class="rounded-xl bg-alabaster border border-light-outline-variant overflow-hidden flex flex-col">
          @php($kp = $showPhotos ? $invitation->groom_photo_url : null)@if($kp || $kalaDemo)<img src="{{ $kp ?: asset('invitation-templates/kala/tiket-kenangan/1.webp') }}" alt="{{ $groomDisplay }}" class="w-full h-44 object-cover">@else<div class="w-full h-44 object-cover" style="display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:56px;opacity:.85;background:rgba(0,0,0,.05)">{{ mb_strtoupper(mb_substr($groomDisplay, 0, 1)) }}</div>@endif
          <div class="p-gutter-sm flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-sm" class="font-mono text-label-sm text-terracotta uppercase">PRIA</span>
            <h3 data-design-text-token="title-md" class="font-body text-title-md text-espresso">{{ $groomDisplay }}</h3>
            <p data-design-text-token="body-sm" class="font-body text-body-sm text-espresso">{{ $invitation->groom_parents ?: 'Mempelai Pria' }}</p>
          </div>
        </article>
        <article class="rounded-xl bg-alabaster border border-light-outline-variant overflow-hidden flex flex-col">
          @php($kp = $showPhotos ? $invitation->bride_photo_url : null)@if($kp || $kalaDemo)<img src="{{ $kp ?: asset('invitation-templates/kala/tiket-kenangan/2.webp') }}" alt="{{ $brideDisplay }}" class="w-full h-44 object-cover">@else<div class="w-full h-44 object-cover" style="display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:56px;opacity:.85;background:rgba(0,0,0,.05)">{{ mb_strtoupper(mb_substr($brideDisplay, 0, 1)) }}</div>@endif
          <div class="p-gutter-sm flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-sm" class="font-mono text-label-sm text-terracotta uppercase">WANITA</span>
            <h3 data-design-text-token="title-md" class="font-body text-title-md text-espresso">{{ $brideDisplay }}</h3>
            <p data-design-text-token="body-sm" class="font-body text-body-sm text-espresso">{{ $invitation->bride_parents ?: 'Mempelai Wanita' }}</p>
          </div>
        </article>
      </div>
    </section>
@endif
@if($on('story') && filled($invitation->love_story))
<section class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs text-center">
    <span class="font-mono text-label-sm text-terracotta uppercase">Perjalanan Kami</span>
    <h2 class="font-headline text-headline-lg-mobile text-espresso">Kisah Cinta</h2>
  </div>
  <p class="font-body text-body-sm text-espresso" style="white-space:pre-line;line-height:1.8">{{ $invitation->love_story }}</p>
</section>
@endif

      <!-- Main Ticket Body -->
      <div class="p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <span data-design-text-token="label-sm" class="font-mono text-label-sm text-terracotta uppercase">Kepada Yth. Tamu Undangan</span>
          <h1 data-design-text-token="display-lg-mobile" class="font-headline text-display-lg-mobile text-espresso">
            {{ $groomDisplay }} <em class="italic text-terracotta">&amp;</em> {{ $brideDisplay }}
          </h1>
        </div>

        <img src="{{ ($showPhotos && $invitation->cover_photo_url && ! $kalaDemo) ? $invitation->cover_photo_url : asset('invitation-templates/kala/tiket-kenangan/3.webp') }}" alt="{{ $brideDisplay }} &amp; {{ $groomDisplay }}" class="w-full h-44 object-cover rounded-sm border border-light-outline-variant">

        <!-- Ticket Metadata Grid -->
        <div class="grid grid-cols-2 gap-gutter-md border-y border-dashed border-espresso py-gutter-md">
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-on-surface-variant uppercase">TANGGAL</span>
            <span data-design-text-token="title-md" class="font-body text-title-md text-espresso">{{ $date?->translatedFormat('d M Y') }}</span>
          </div>
          <div class="flex flex-col">
            <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-on-surface-variant uppercase">PUKUL</span>
            <span data-design-text-token="title-md" class="font-body text-title-md text-espresso">{{ $akadTime }}</span>
          </div>
          <div class="flex flex-col col-span-2">
            <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-on-surface-variant uppercase">LOKASI</span>
            <span data-design-text-token="body-md" class="font-body text-body-md text-espresso">{{ $venueAddress }}</span>
          </div>
        </div>

        <!-- Countdown Strip inside Ticket -->
        @if($on('countdown'))
<div id="inv-countdown" data-target="{{ $countdownTarget }}" class="grid grid-cols-4 gap-gutter-xs text-center bg-sand-linen rounded-sm p-gutter-sm">
          <div class="flex flex-col">
            <span id="cd-days" data-design-text-token="mono-metric" class="font-mono text-mono-metric text-espresso tabular-nums">00</span>
            <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-on-surface-variant">HARI</span>
          </div>
          <div class="flex flex-col">
            <span id="cd-hours" data-design-text-token="mono-metric" class="font-mono text-mono-metric text-espresso tabular-nums">00</span>
            <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-on-surface-variant">JAM</span>
          </div>
          <div class="flex flex-col">
            <span id="cd-minutes" data-design-text-token="mono-metric" class="font-mono text-mono-metric text-espresso tabular-nums">00</span>
            <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-on-surface-variant">MNT</span>
          </div>
          <div class="flex flex-col">
            <span id="cd-seconds" data-design-text-token="mono-metric" class="font-mono text-mono-metric text-terracotta tabular-nums">00</span>
            <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-on-surface-variant">DTK</span>
          </div>
        </div>
@endif

        <div class="flex flex-wrap items-center gap-2">
<button type="button" onclick="invCopy(this)" data-copy="{{ $venueAddressFull }}" class="inline-flex items-center justify-center gap-gutter-sm rounded-sm border border-espresso bg-sand-linen text-espresso py-gutter-sm transition-colors duration-state-change hover:bg-champagne px-gutter-md">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">map</span>
          <span data-design-text-token="label-lg" class="font-body text-label-lg">Salin Alamat</span>
        </button>
@if($invitation->maps_url)<a href="{{ $invitation->maps_url }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-gutter-sm rounded-sm border border-espresso bg-sand-linen text-espresso py-gutter-sm transition-colors duration-state-change hover:bg-champagne px-gutter-md"><span class="material-symbols-outlined text-title-md" aria-hidden="true">map</span><span class="font-body text-label-lg">Google Maps</span></a>@endif
</div>
      </div>

      <!-- Perforated Tear-Off RSVP Stub -->
      @if($on('rsvp'))
<div class="border-t-2 border-dashed border-espresso bg-ivory-paper p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between">
          <span data-design-text-token="label-sm" class="font-mono text-label-sm text-terracotta uppercase">POTONGAN RSVP</span>
          <span class="material-symbols-outlined text-espresso text-title-md" aria-hidden="true">confirmation_number</span>
        </div>

        @if(session('rsvp_status'))
<div class="rounded-lg border px-gutter-md py-gutter-sm font-body text-body-sm" style="background:#14532D;border-color:#166534;color:#FFFFFF;margin-bottom:12px">{{ session('rsvp_status') }}</div>
@endif
@include('undangan.partials.rsvp-form', ['formClass' => 'flex flex-col gap-gutter-sm kala-form', 'fieldClass' => 'w-full rounded-sm border border-espresso bg-alabaster px-gutter-md py-gutter-sm font-body text-body-md text-espresso focus:border-ochre focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary', 'buttonClass' => 'w-full rounded-sm bg-espresso text-sand-linen py-gutter-md transition-opacity duration-state-change hover:opacity-90', 'buttonLabel' => 'Validasi Tiket Kehadiran'])
@if($rsvps->isNotEmpty())
<div class="flex flex-col gap-gutter-sm" style="max-height:360px;overflow-y:auto;margin-top:12px">
    @foreach($rsvps as $rsvp)
    <div class="rounded-xl bg-alabaster border border-light-outline-variant overflow-hidden flex flex-col" style="padding:12px 14px">
        <div style="display:flex;justify-content:space-between;gap:8px"><span class="font-body text-title-md">{{ $rsvp->guest_name }}</span><span class="font-mono text-label-sm text-terracotta uppercase" style="opacity:.75">{{ $rsvp->attendanceLabel() }}</span></div>
        @if($rsvp->message)<p class="font-body text-body-sm text-espresso" style="margin-top:4px">{{ $rsvp->message }}</p>@endif
    </div>
    @endforeach
</div>
@endif

      </div>
@endif
    </article>
@if($hasSecondEvent)
@if($on('events'))
<section class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs text-center">
    <span class="font-mono text-label-sm text-terracotta uppercase">{{ $date?->translatedFormat('l, d F Y') }}</span>
    <h2 class="font-headline text-headline-lg-mobile text-espresso">Detail Lokasi Acara</h2>
  </div>
  @foreach($eventList as $ev)
  <article class="rounded-xl bg-alabaster border border-light-outline-variant overflow-hidden flex flex-col" style="padding:16px">
    <span class="font-mono text-label-sm text-terracotta uppercase">{{ $ev['title'] }}@if($ev['time']) · {{ $ev['time'] }}@endif</span>
    @if($ev['venue'])<h3 class="font-body text-title-md" style="margin-top:4px">{{ $ev['venue'] }}</h3>@endif
    @if($ev['address'])<p class="font-body text-body-sm text-espresso">{{ $ev['address'] }}</p>@endif
  </article>
  @endforeach
</section>
@endif
@endif

    <!-- Galeri Foto -->
    @if($on('gallery') && count($gallerySlots))
<section id="galeri-section" class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md">
      <div class="flex items-baseline justify-between">
        <h2 data-design-text-token="headline-lg-mobile" class="font-headline text-headline-lg-mobile text-espresso">Galeri Momen</h2>
        <span data-design-text-token="label-sm" class="font-mono text-label-sm text-terracotta uppercase">{{ str_pad((string) $galleryTotal, 2, '0', STR_PAD_LEFT) }} FOTO</span>
      </div>
      <div class="grid grid-cols-2 gap-gutter-sm">
        @isset($gallerySlots[0])<img src="{{ $gallerySlots[0] }}" alt="Galeri {{ $brideDisplay }} &amp; {{ $groomDisplay }}" loading="lazy" class="col-span-2 w-full h-44 object-cover rounded-lg border border-light-outline-variant">@endisset
        @isset($gallerySlots[1])<img src="{{ $gallerySlots[1] }}" alt="Galeri {{ $brideDisplay }} &amp; {{ $groomDisplay }}" loading="lazy" class="w-full h-36 object-cover rounded-lg border border-light-outline-variant">@endisset
        @isset($gallerySlots[2])<img src="{{ $gallerySlots[2] }}" alt="Galeri {{ $brideDisplay }} &amp; {{ $groomDisplay }}" loading="lazy" class="w-full h-36 object-cover rounded-lg border border-light-outline-variant">@endisset
        @isset($gallerySlots[3])<img src="{{ $gallerySlots[3] }}" alt="Galeri {{ $brideDisplay }} &amp; {{ $groomDisplay }}" loading="lazy" class="col-span-2 w-full h-40 object-cover rounded-lg border border-light-outline-variant">@endisset
      </div>
    </section>
<div style="text-align:center;padding:0 0 8px"><a href="{{ $galleryUrl }}" class="font-mono text-label-sm text-terracotta uppercase" style="text-decoration:underline">Lihat Semua Foto &rarr;</a></div>
@endif

@if($on('gift') && (filled($invitation->gift_account_number) || filled($invitation->gift_address)))
<section class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs text-center">
    <span class="font-mono text-label-sm text-terracotta uppercase">Tanda Kasih</span>
    <h2 class="font-headline text-headline-lg-mobile text-espresso">Amplop Digital</h2>
  </div>
  <p class="font-body text-body-sm text-espresso" style="text-align:center">Doa restu Anda adalah hadiah terindah. Namun bila berkenan mengirimkan tanda kasih:</p>
  @if($invitation->gift_account_number)
  <article class="rounded-xl bg-alabaster border border-light-outline-variant overflow-hidden flex flex-col" style="padding:18px;text-align:center">
    <span class="font-mono text-label-sm text-terracotta uppercase">{{ $invitation->gift_bank_name }}</span>
    <p class="font-mono text-mono-metric" style="margin-top:6px">{{ $invitation->gift_account_number }}</p>
    @if($invitation->gift_account_holder)<p class="font-body text-body-sm text-espresso">a.n. {{ $invitation->gift_account_holder }}</p>@endif
    <button type="button" class="inline-flex items-center justify-center gap-gutter-sm rounded-sm border border-espresso bg-sand-linen text-espresso py-gutter-sm transition-colors duration-state-change hover:bg-champagne px-gutter-md self-center" style="margin-top:12px" data-copy="{{ $invitation->gift_account_number }}" onclick="invCopy(this)">Salin Nomor</button>
  </article>
  @endif
  @if($invitation->gift_address)<p class="font-body text-body-sm text-espresso" style="text-align:center">Alamat kirim kado: {{ $invitation->gift_address }}</p>@endif
</section>
@endif
@endif
<p class="font-mono text-label-sm text-terracotta uppercase" style="order:999;text-align:center;padding:18px 0 90px;opacity:.7">Undangan Digital oleh <a href="{{ url('/') }}" style="text-decoration:underline">{{ \App\Models\Setting::value('site_name', 'Ans Wedding') }}</a></p>
</main>
</div>
