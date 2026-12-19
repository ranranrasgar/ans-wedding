{{-- Template Kala "Galeri Monolith" (Pro). Dibuat otomatis oleh tools/kala/convert.py dari desain Stitch; ubah konverternya, bukan file ini. --}}
@php(include resource_path('views/undangan/layouts/kala/_setup.php'))
<link rel="stylesheet" href="{{ asset('invitation-templates/kala/kala.css') }}?v={{ @filemtime(public_path('invitation-templates/kala/kala.css')) }}">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Plus+Jakarta+Sans:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<div class="kala bg-alabaster text-charcoal font-body antialiased" style="min-height:100vh">
<main class="min-h-screen max-w-md mx-auto bg-alabaster px-gutter-lg py-gutter-xl flex flex-col gap-gutter-xl">
@if($galleryOnly)
<section class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs text-center">
    <span class="font-mono text-label-sm text-slate-blue uppercase">Galeri Pernikahan</span>
    <h1 class="font-headline text-headline-lg-mobile text-charcoal">{{ $album?->title ?? ($groomDisplay . ' & ' . $brideDisplay) }}</h1>
    @if($album?->description)<p class="font-body text-body-sm text-charcoal">{{ $album->description }}</p>@endif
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
  <p class="font-body text-body-sm text-charcoal" style="text-align:center">Pemilik undangan menonaktifkan tampilan foto pribadi untuk menjaga privasi.</p>
  @else
  <p class="font-body text-body-sm text-charcoal" style="text-align:center">Belum ada foto yang diunggah ke album ini.</p>
  @endif
  <div style="text-align:center"><a href="{{ $homeUrl }}" class="font-mono text-label-sm text-slate-blue uppercase" style="text-decoration:underline">&larr; Kembali ke Undangan</a></div>
</section>
@else

    <!-- Halaman Pembuka -->
    <section id="inv-cover" style="position:fixed;inset:0;z-index:40;justify-content:center;overflow-y:auto;transition:opacity .5s" class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant bg-light-surface-container-low flex flex-col items-center text-center gap-gutter-md">
      <span data-design-text-token="label-sm" class="font-mono text-label-sm text-slate-blue uppercase tracking-widest">{{ mb_strtoupper($invitation->opening_title ?: 'Undangan Pernikahan') }}</span>
      <h2 data-design-text-token="display-lg-mobile" class="font-headline text-display-lg-mobile text-charcoal">{{ $groomDisplay }} &amp; {{ $brideDisplay }}</h2>
      <div class="rounded-lg border border-light-outline-variant bg-alabaster px-gutter-lg py-gutter-sm flex flex-col gap-gutter-xs">
        <span data-design-text-token="body-sm" class="font-body text-body-sm text-charcoal">Kepada Yth. Bapak/Ibu/Saudara/i</span>
        <span data-design-text-token="title-md" class="font-body text-title-md text-charcoal">{{ filled($guestName) ? $guestName : 'Tamu Undangan' }}</span>
      </div>
      <button type="button" onclick="openInvitation()" class="inline-flex items-center gap-gutter-sm rounded-full bg-slate-blue text-alabaster px-gutter-lg py-gutter-sm transition-opacity duration-state-change hover:opacity-90">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">drafts</span>
        <span data-design-text-token="label-lg" class="font-body text-label-lg">Buka Undangan</span>
      </button>
    </section>

    <!-- Minimalist Museum Header -->
    @if($on('hero'))
<header class="flex flex-col gap-gutter-lg text-center" style="order:{{ $secOrd('hero') }}">
      <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
        <span data-design-text-token="label-sm" class="font-mono text-label-sm text-slate-blue uppercase">PAMERAN CINTA</span>
        <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-on-surface-variant">{{ mb_strtoupper($date?->translatedFormat('d M Y') ?? '') }}</span>
      </div>

      <h1 data-design-text-token="display-lg-mobile" class="font-headline text-display-lg-mobile text-charcoal">
        {{ $groomDisplay }} <em class="italic text-slate-blue">&amp;</em> {{ $brideDisplay }}
      </h1>

      <div class="bg-light-surface-container-lowest p-gutter-md border border-light-outline-variant">
        <img src="{{ ($showPhotos && $invitation->cover_photo_url && ! $kalaDemo) ? $invitation->cover_photo_url : asset('invitation-templates/kala/galeri-monolith/1.webp') }}" alt="{{ $brideDisplay }} &amp; {{ $groomDisplay }}" class="w-full h-72 object-cover">
        <div class="pt-gutter-sm flex items-center justify-between text-left">
          <span data-design-text-token="label-sm" class="font-mono text-label-sm text-light-on-surface-variant">{{ mb_strtoupper($cityLabel) }}</span>
          <span data-design-text-token="label-sm" class="font-mono text-label-sm text-slate-blue">{{ $date?->format('Y') ?: 'GALERI' }}</span>
        </div>
      </div>
    </header>
@endif

    <!-- Quiet Tabular Countdown -->
    @if($on('countdown'))
<section id="inv-countdown" data-target="{{ $countdownTarget }}" class="border-y border-light-outline-variant py-gutter-lg grid grid-cols-4 text-center" style="order:{{ $secOrd('countdown') }}">
      <div class="flex flex-col">
        <span id="cd-days" data-design-text-token="mono-metric" class="font-mono text-mono-metric text-slate-blue tabular-nums">00</span>
        <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Hari</span>
      </div>
      <div class="flex flex-col">
        <span id="cd-hours" data-design-text-token="mono-metric" class="font-mono text-mono-metric text-slate-blue tabular-nums">00</span>
        <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Jam</span>
      </div>
      <div class="flex flex-col">
        <span id="cd-minutes" data-design-text-token="mono-metric" class="font-mono text-mono-metric text-slate-blue tabular-nums">00</span>
        <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Menit</span>
      </div>
      <div class="flex flex-col">
        <span id="cd-seconds" data-design-text-token="mono-metric" class="font-mono text-mono-metric text-slate-blue tabular-nums">00</span>
        <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Detik</span>
      </div>
    </section>
@endif

    <!-- Foto Mempelai Pria & Wanita -->
    @if($on('quote') && filled($invitation->quote_text))
<section class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md" style="order:{{ $secOrd('quote') }}">
  <div class="flex flex-col gap-gutter-xs text-center">
    <span class="font-mono text-label-sm text-slate-blue uppercase">Doa &amp; Harapan</span>
    <h2 class="font-headline text-headline-lg-mobile text-charcoal">Kutipan</h2>
  </div>
  <p class="font-body text-body-sm text-charcoal" style="text-align:center;font-style:italic;font-size:17px;line-height:1.75">&ldquo;{{ $invitation->quote_text }}&rdquo;</p>
  @if($invitation->quote_source)<p class="font-mono text-label-sm text-slate-blue uppercase" style="text-align:center">{{ $invitation->quote_source }}</p>@endif
</section>
@endif
@if($on('couple'))
<section id="mempelai-section" class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md" style="order:{{ $secOrd('couple') }}">
      <div class="flex flex-col gap-gutter-xs text-center">
        <span data-design-text-token="label-sm" class="font-mono text-label-sm text-slate-blue uppercase">MEMPELAI</span>
        <h2 data-design-text-token="headline-lg-mobile" class="font-headline text-headline-lg-mobile text-charcoal">Mempelai Pria &amp; Wanita</h2>
      </div>
      <div class="grid grid-cols-2 gap-gutter-sm">
        <article class="rounded-xl bg-light-surface-container-low border border-light-outline-variant overflow-hidden flex flex-col">
          @php($kp = $showPhotos ? $invitation->groom_photo_url : null)@if($kp || $kalaDemo)<img src="{{ $kp ?: asset('invitation-templates/kala/galeri-monolith/2.webp') }}" alt="{{ $groomDisplay }}" class="w-full h-44 object-cover">@else<div class="w-full h-44 object-cover" style="display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:56px;opacity:.85;background:rgba(0,0,0,.05)">{{ mb_strtoupper(mb_substr($groomDisplay, 0, 1)) }}</div>@endif
          <div class="p-gutter-sm flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-sm" class="font-mono text-label-sm text-slate-blue uppercase">PRIA</span>
            <h3 data-design-text-token="title-md" class="font-body text-title-md text-charcoal">{{ $groomDisplay }}</h3>
            <p data-design-text-token="body-sm" class="font-body text-body-sm text-charcoal">{{ $invitation->groom_parents ?: 'Mempelai Pria' }}</p>
          </div>
        </article>
        <article class="rounded-xl bg-light-surface-container-low border border-light-outline-variant overflow-hidden flex flex-col">
          @php($kp = $showPhotos ? $invitation->bride_photo_url : null)@if($kp || $kalaDemo)<img src="{{ $kp ?: asset('invitation-templates/kala/galeri-monolith/3.webp') }}" alt="{{ $brideDisplay }}" class="w-full h-44 object-cover">@else<div class="w-full h-44 object-cover" style="display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:56px;opacity:.85;background:rgba(0,0,0,.05)">{{ mb_strtoupper(mb_substr($brideDisplay, 0, 1)) }}</div>@endif
          <div class="p-gutter-sm flex flex-col gap-gutter-xs">
            <span data-design-text-token="label-sm" class="font-mono text-label-sm text-slate-blue uppercase">WANITA</span>
            <h3 data-design-text-token="title-md" class="font-body text-title-md text-charcoal">{{ $brideDisplay }}</h3>
            <p data-design-text-token="body-sm" class="font-body text-body-sm text-charcoal">{{ $invitation->bride_parents ?: 'Mempelai Wanita' }}</p>
          </div>
        </article>
      </div>
    </section>
@endif
@if($on('story') && filled($invitation->love_story))
<section class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md" style="order:{{ $secOrd('story') }}">
  <div class="flex flex-col gap-gutter-xs text-center">
    <span class="font-mono text-label-sm text-slate-blue uppercase">Perjalanan Kami</span>
    <h2 class="font-headline text-headline-lg-mobile text-charcoal">Kisah Cinta</h2>
  </div>
  <p class="font-body text-body-sm text-charcoal" style="white-space:pre-line;line-height:1.8">{{ $invitation->love_story }}</p>
</section>
@endif

    <!-- Interactive Tabbed Schedule -->
    @if($on('events'))
<section class="flex flex-col gap-gutter-md" style="order:{{ $secOrd('events') }}">
      <div class="grid grid-cols-2 border border-light-outline-variant rounded-md overflow-hidden">
        <button id="tab-pemberkatan" type="button" onclick="switchTab(&#39;pemberkatan&#39;)" class="py-gutter-sm bg-slate-blue text-light-on-primary transition-colors duration-state-change">
          <span data-design-text-token="label-lg" class="font-body text-label-lg">Pemberkatan</span>
        </button>
        <button id="tab-resepsi" type="button" onclick="switchTab(&#39;resepsi&#39;)" class="py-gutter-sm bg-light-surface-container-lowest text-charcoal transition-colors duration-state-change">
          <span data-design-text-token="label-lg" class="font-body text-label-lg">Resepsi Malam</span>
        </button>
      </div>

      <article id="panel-pemberkatan" class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-sm">
        <span data-design-text-token="label-sm" class="font-mono text-label-sm text-slate-blue uppercase">{{ $akadTime }}@if($venueName) • {{ mb_strtoupper($venueName) }}@endif</span>
        <h2 data-design-text-token="title-md" class="font-body text-title-md text-charcoal">{{ $venueName }}</h2>
        <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">{{ $venueAddress }}</p>
      </article>

      <article id="panel-resepsi" hidden class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-sm">
        <span data-design-text-token="label-sm" class="font-mono text-label-sm text-slate-blue uppercase">{{ $resepsiTime }}@if($invitation->resepsi_venue ?: $venueName) • {{ mb_strtoupper($invitation->resepsi_venue ?: $venueName) }}@endif</span>
        <h2 data-design-text-token="title-md" class="font-body text-title-md text-charcoal">{{ $invitation->resepsi_venue ?: $venueName }}</h2>
        <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">{{ $invitation->resepsi_address ?: $venueAddress ?: 'Kehadiran dan doa restu Anda merupakan kehormatan bagi kami.' }}</p>
      </article>

      <div class="flex flex-wrap items-center gap-2">
<button type="button" onclick="invCopy(this)" data-copy="{{ $venueAddressFull }}" class="inline-flex items-center gap-gutter-sm rounded-md border border-slate-blue text-slate-blue px-gutter-md py-gutter-sm transition-colors duration-state-change hover:bg-light-surface-container">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
        <span data-design-text-token="label-lg" class="font-body text-label-lg">Salin Alamat</span>
      </button>
@if($invitation->maps_url)<a href="{{ $invitation->maps_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-gutter-sm rounded-md border border-slate-blue text-slate-blue px-gutter-md py-gutter-sm transition-colors duration-state-change hover:bg-light-surface-container"><span class="material-symbols-outlined text-title-md" aria-hidden="true">map</span><span class="font-body text-label-lg">Google Maps</span></a>@endif
</div>
    </section>
@endif
@if($hasSecondEvent)
@if($on('events'))
<section class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md" style="order:{{ $secOrd('events') }}">
  <div class="flex flex-col gap-gutter-xs text-center">
    <span class="font-mono text-label-sm text-slate-blue uppercase">{{ $date?->translatedFormat('l, d F Y') }}</span>
    <h2 class="font-headline text-headline-lg-mobile text-charcoal">Detail Lokasi Acara</h2>
  </div>
  @foreach($eventList as $ev)
  <article class="rounded-xl bg-light-surface-container-low border border-light-outline-variant overflow-hidden flex flex-col" style="padding:16px">
    <span class="font-mono text-label-sm text-slate-blue uppercase">{{ $ev['title'] }}@if($ev['time']) · {{ $ev['time'] }}@endif</span>
    @if($ev['venue'])<h3 class="font-body text-title-md" style="margin-top:4px">{{ $ev['venue'] }}</h3>@endif
    @if($ev['address'])<p class="font-body text-body-sm text-charcoal">{{ $ev['address'] }}</p>@endif
  </article>
  @endforeach
</section>
@endif
@endif

    <!-- Minimalist RSVP -->
    
    <!-- Galeri Foto -->
    @if($on('gallery') && count($gallerySlots))
<section id="galeri-section" class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md" style="order:{{ $secOrd('gallery') }}">
      <div class="flex items-baseline justify-between">
        <h2 data-design-text-token="headline-lg-mobile" class="font-headline text-headline-lg-mobile text-charcoal">Galeri Momen</h2>
        <span data-design-text-token="label-sm" class="font-mono text-label-sm text-slate-blue uppercase">{{ str_pad((string) $galleryTotal, 2, '0', STR_PAD_LEFT) }} FOTO</span>
      </div>
      <div class="grid grid-cols-2 gap-gutter-sm">
        @isset($gallerySlots[0])<img src="{{ $gallerySlots[0] }}" alt="Galeri {{ $brideDisplay }} &amp; {{ $groomDisplay }}" loading="lazy" class="col-span-2 w-full h-44 object-cover rounded-lg border border-light-outline-variant">@endisset
        @isset($gallerySlots[1])<img src="{{ $gallerySlots[1] }}" alt="Galeri {{ $brideDisplay }} &amp; {{ $groomDisplay }}" loading="lazy" class="w-full h-36 object-cover rounded-lg border border-light-outline-variant">@endisset
        @isset($gallerySlots[2])<img src="{{ $gallerySlots[2] }}" alt="Galeri {{ $brideDisplay }} &amp; {{ $groomDisplay }}" loading="lazy" class="w-full h-36 object-cover rounded-lg border border-light-outline-variant">@endisset
        @isset($gallerySlots[3])<img src="{{ $gallerySlots[3] }}" alt="Galeri {{ $brideDisplay }} &amp; {{ $groomDisplay }}" loading="lazy" class="col-span-2 w-full h-40 object-cover rounded-lg border border-light-outline-variant">@endisset
      </div>
    </section>
<div style="text-align:center;padding:0 0 8px;order:{{ $secOrd('gallery') }}"><a href="{{ $galleryUrl }}" class="font-mono text-label-sm text-slate-blue uppercase" style="text-decoration:underline">Lihat Semua Foto &rarr;</a></div>
@endif

@if($on('rsvp'))
<section class="flex flex-col gap-gutter-md border-t border-light-outline-variant pt-gutter-lg" style="order:{{ $secOrd('rsvp') }}">
      <h2 data-design-text-token="headline-lg-mobile" class="font-headline text-headline-lg-mobile text-charcoal">Konfirmasi Kehadiran</h2>
      @if(session('rsvp_status'))
<div class="rounded-lg border px-gutter-md py-gutter-sm font-body text-body-sm" style="background:#14532D;border-color:#166534;color:#FFFFFF;margin-bottom:12px">{{ session('rsvp_status') }}</div>
@endif
@include('undangan.partials.rsvp-form', ['formClass' => 'flex flex-col gap-gutter-md kala-form', 'fieldClass' => 'w-full rounded-md border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-sm font-body text-body-md text-charcoal focus:border-slate-blue focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary', 'buttonClass' => 'w-full rounded-md bg-slate-blue text-light-on-primary py-gutter-md transition-opacity duration-state-change hover:opacity-90', 'buttonLabel' => 'Kirim RSVP'])
@if($rsvps->isNotEmpty())
<div class="flex flex-col gap-gutter-sm" style="max-height:360px;overflow-y:auto;margin-top:12px">
    @foreach($rsvps as $rsvp)
    <div class="rounded-xl bg-light-surface-container-low border border-light-outline-variant overflow-hidden flex flex-col" style="padding:12px 14px">
        <div style="display:flex;justify-content:space-between;gap:8px"><span class="font-body text-title-md">{{ $rsvp->guest_name }}</span><span class="font-mono text-label-sm text-slate-blue uppercase" style="opacity:.75">{{ $rsvp->attendanceLabel() }}</span></div>
        @if($rsvp->message)<p class="font-body text-body-sm text-charcoal" style="margin-top:4px">{{ $rsvp->message }}</p>@endif
    </div>
    @endforeach
</div>
@endif
      
    </section>
@endif

@if($on('gift') && (filled($invitation->gift_account_number) || filled($invitation->gift_address)))
<section class="px-gutter-lg py-gutter-xl border-b border-light-outline-variant flex flex-col gap-gutter-md" style="order:{{ $secOrd('gift') }}">
  <div class="flex flex-col gap-gutter-xs text-center">
    <span class="font-mono text-label-sm text-slate-blue uppercase">Tanda Kasih</span>
    <h2 class="font-headline text-headline-lg-mobile text-charcoal">Amplop Digital</h2>
  </div>
  <p class="font-body text-body-sm text-charcoal" style="text-align:center">Doa restu Anda adalah hadiah terindah. Namun bila berkenan mengirimkan tanda kasih:</p>
  @if($invitation->gift_account_number)
  <article class="rounded-xl bg-light-surface-container-low border border-light-outline-variant overflow-hidden flex flex-col" style="padding:18px;text-align:center">
    <span class="font-mono text-label-sm text-slate-blue uppercase">{{ $invitation->gift_bank_name }}</span>
    <p class="font-mono text-mono-metric" style="margin-top:6px">{{ $invitation->gift_account_number }}</p>
    @if($invitation->gift_account_holder)<p class="font-body text-body-sm text-charcoal">a.n. {{ $invitation->gift_account_holder }}</p>@endif
    <button type="button" class="inline-flex items-center gap-gutter-sm rounded-md border border-slate-blue text-slate-blue px-gutter-md py-gutter-sm transition-colors duration-state-change hover:bg-light-surface-container self-center" style="margin-top:12px" data-copy="{{ $invitation->gift_account_number }}" onclick="invCopy(this)">Salin Nomor</button>
  </article>
  @endif
  @if($invitation->gift_address)<p class="font-body text-body-sm text-charcoal" style="text-align:center">Alamat kirim kado: {{ $invitation->gift_address }}</p>@endif
</section>
@endif
@endif
<p class="font-mono text-label-sm text-slate-blue uppercase" style="order:999;text-align:center;padding:18px 0 90px;opacity:.7">Undangan Digital oleh <a href="{{ url('/') }}" style="text-decoration:underline">{{ \App\Models\Setting::value('site_name', 'Ans Wedding') }}</a></p>
</main>
</div>
<script>
function switchTab(tab) {
      const p1 = document.getElementById('panel-pemberkatan');
      const p2 = document.getElementById('panel-resepsi');
      const t1 = document.getElementById('tab-pemberkatan');
      const t2 = document.getElementById('tab-resepsi');
      if (tab === 'pemberkatan') {
        p1.hidden = false; p2.hidden = true;
        t1.className = 'py-gutter-sm bg-slate-blue text-light-on-primary transition-colors duration-state-change';
        t2.className = 'py-gutter-sm bg-light-surface-container-lowest text-charcoal transition-colors duration-state-change';
      } else {
        p1.hidden = true; p2.hidden = false;
        t2.className = 'py-gutter-sm bg-slate-blue text-light-on-primary transition-colors duration-state-change';
        t1.className = 'py-gutter-sm bg-light-surface-container-lowest text-charcoal transition-colors duration-state-change';
      }
    }
</script>
