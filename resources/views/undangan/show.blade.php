<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ ($invitation->bride_nickname ?: $invitation->bride_name) . ' & ' . ($invitation->groom_nickname ?: $invitation->groom_name) }} — Undangan Pernikahan</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400&family=Inter:wght@400;500;600&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php
        $theme = $invitation->resolvedTheme();
        $fontHeading = match ($theme['font_pair'] ?? 'playfair') {
            'cormorant' => "'Cormorant Garamond', serif",
            'plus-jakarta' => "'Plus Jakarta Sans', sans-serif",
            default => "'Playfair Display', serif",
        };
        $brideDisplay = $invitation->bride_nickname ?: $invitation->bride_name ?: 'Mempelai Wanita';
        $groomDisplay = $invitation->groom_nickname ?: $invitation->groom_name ?: 'Mempelai Pria';
        $monogram = strtoupper(mb_substr($brideDisplay, 0, 1) . ' & ' . mb_substr($groomDisplay, 0, 1));
        $showPhotos = (bool) $invitation->use_personal_photos;
        $galleryPhotos = $album?->media ?? collect();
    @endphp
    <style>
        :root {
            --inv-primary: {{ $theme['primary_color'] }};
            --inv-accent: {{ $theme['accent_color'] }};
            --inv-surface: {{ $theme['surface_color'] }};
            --inv-card: {{ $theme['card_color'] }};
            --inv-text: {{ $theme['text_color'] }};
            --inv-heading-font: {!! $fontHeading !!};
        }
        .inv-heading { font-family: var(--inv-heading-font); color: var(--inv-primary); }
        .inv-btn { background-color: var(--inv-primary); color: #ffffff; }
        .inv-accent { color: var(--inv-accent); }
        .inv-card { background-color: var(--inv-card); }
        @keyframes spinSlow { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        .spin-slow { animation: spinSlow 6s linear infinite; }
    </style>
</head>
<body class="antialiased min-h-screen" style="background-color: var(--inv-surface); color: var(--inv-text); font-family: 'Inter', sans-serif;">

@if($isPreview)
<div class="sticky top-0 z-50 bg-amber-600 text-white text-center text-xs py-2 px-4 font-semibold">
    Mode Preview Pemilik — <a href="{{ url('/undangan-saya') }}" class="underline">Kembali ke Studio Undangan</a>
</div>
@endif

@if(! $galleryOnly)
<!-- Cover Amplop Pembuka (ditutup saat tamu klik Buka Undangan agar soundtrack bisa aktif) -->
<div id="inv-cover" class="fixed inset-0 z-40 flex items-center justify-center p-6 text-center transition-opacity duration-500" style="background-color: var(--inv-primary); color: #ffffff;">
    @if($showPhotos && $invitation->cover_photo_url)
    <img src="{{ $invitation->cover_photo_url }}" alt="Sampul" class="absolute inset-0 w-full h-full object-cover opacity-35">
    @endif
    <div class="relative z-10 max-w-md w-full space-y-5 p-8 rounded-3xl border border-white/25 bg-black/25 backdrop-blur-md">
        <p class="text-[11px] uppercase tracking-[0.25em] text-white/80">{{ $invitation->opening_title }}</p>
        <div class="w-20 h-20 mx-auto rounded-full border border-white/40 flex items-center justify-center text-xl font-semibold tracking-widest" style="font-family: var(--inv-heading-font);">
            {{ $monogram }}
        </div>
        <h1 class="text-4xl md:text-5xl font-bold leading-tight" style="font-family: var(--inv-heading-font);">
            {{ $brideDisplay }} &amp; {{ $groomDisplay }}
        </h1>
        @if($invitation->event_date)
        <p class="text-sm text-white/90">{{ $invitation->event_date->translatedFormat('l, d F Y') }}</p>
        @endif

        @if(filled($guestName))
        <div class="pt-3 border-t border-white/20">
            <p class="text-xs text-white/75">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
            <p class="text-lg font-semibold mt-0.5">{{ $guestName }}</p>
        </div>
        @endif

        <button type="button" onclick="openInvitation()" class="mt-2 inline-flex items-center gap-2 px-7 py-3 rounded-full bg-white text-sm font-semibold shadow-lg hover:scale-105 transition-transform" style="color: var(--inv-primary);">
            <span class="material-symbols-outlined text-[18px]">drafts</span>
            Buka Undangan
        </button>
    </div>
</div>
@endif

<!-- Top Navigation (Undangan / Galeri) -->
<header class="sticky {{ $isPreview ? 'top-8' : 'top-0' }} z-30 border-b border-black/10 backdrop-blur-md bg-white/85">
    <div class="max-w-3xl mx-auto px-4 h-14 flex items-center justify-between">
        <span class="inv-heading font-bold text-lg">{{ $monogram }}</span>
        <nav class="flex items-center gap-5 text-xs font-semibold uppercase tracking-wider">
            <a href="{{ $homeUrl }}" class="{{ ! $galleryOnly ? 'underline' : 'opacity-70 hover:opacity-100' }}" style="color: var(--inv-primary);">Undangan</a>
            @if($showPhotos)
            <a href="{{ $galleryUrl }}" class="{{ $galleryOnly ? 'underline' : 'opacity-70 hover:opacity-100' }}" style="color: var(--inv-primary);">Galeri Album</a>
            @endif
        </nav>
    </div>
</header>

<main class="max-w-3xl mx-auto px-4 py-8 md:py-12 space-y-8">
    @if(session('rsvp_status'))
    <div class="rounded-2xl border border-emerald-300 bg-emerald-50 px-5 py-3 text-sm text-emerald-900 text-center">
        {{ session('rsvp_status') }}
    </div>
    @endif

    @if($galleryOnly)
        <!-- Halaman Khusus Galeri Album -->
        <section class="inv-card rounded-3xl p-6 md:p-10 shadow-sm border border-black/5 text-center space-y-6">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] inv-accent">Galeri Pernikahan</p>
                <h1 class="inv-heading text-3xl md:text-4xl font-bold mt-1">{{ $album?->title ?? ($brideDisplay . ' & ' . $groomDisplay) }}</h1>
                @if($album?->description)<p class="text-sm opacity-75 mt-2">{{ $album->description }}</p>@endif
            </div>

            @if($showPhotos && $galleryPhotos->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($galleryPhotos as $photo)
                    <div class="rounded-2xl overflow-hidden border border-black/5 aspect-[4/3] bg-black/5">
                        @if($photo->isVideo())
                            <video src="{{ $photo->url }}" controls preload="metadata" playsinline class="w-full h-full object-cover"></video>
                        @else
                            <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Galeri' }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    @endforeach
                </div>
            @elseif(! $showPhotos)
                <p class="text-sm opacity-75 py-8">Pemilik undangan menonaktifkan tampilan foto pribadi untuk menjaga privasi.</p>
            @else
                <p class="text-sm opacity-75 py-8">Belum ada foto yang diunggah ke album ini.</p>
            @endif
        </section>
    @else
        <!-- Render Setiap Seksi Sesuai Urutan Custom Layout Pasangan -->
        @foreach($invitation->orderedSections() as $section)
            @if(! empty($section['enabled']))
                @if($section['key'] === 'hero')
                    <section class="inv-card rounded-3xl overflow-hidden shadow-sm border border-black/5 {{ ($theme['hero_style'] ?? 'centered') === 'ornament' ? 'ring-2 ring-inset ring-black/10' : '' }}">
                        @if(($theme['hero_style'] ?? 'centered') === 'split' && $showPhotos && $invitation->cover_photo_url)
                            <div class="grid grid-cols-1 md:grid-cols-2 items-center">
                                <div class="h-72 md:h-96 overflow-hidden">
                                    <img src="{{ $invitation->cover_photo_url }}" alt="{{ $brideDisplay }}" class="w-full h-full object-cover">
                                </div>
                                <div class="p-8 text-center md:text-left space-y-3">
                                    <p class="text-xs uppercase tracking-[0.2em] inv-accent">{{ $invitation->opening_title }}</p>
                                    <h1 class="inv-heading text-4xl font-bold">{{ $brideDisplay }} &amp; {{ $groomDisplay }}</h1>
                                    @if($invitation->event_date)<p class="text-sm opacity-80">{{ $invitation->event_date->translatedFormat('l, d F Y') }}</p>@endif
                                    @if($invitation->opening_message)<p class="text-xs opacity-75 leading-relaxed pt-2">{{ $invitation->opening_message }}</p>@endif
                                </div>
                            </div>
                        @else
                            <div class="p-8 md:p-12 text-center space-y-5">
                                <p class="text-xs uppercase tracking-[0.25em] inv-accent">{{ $invitation->opening_title }}</p>
                                @if($showPhotos && $invitation->cover_photo_url)
                                    <div class="max-w-md mx-auto rounded-2xl overflow-hidden aspect-[4/3] shadow-sm">
                                        <img src="{{ $invitation->cover_photo_url }}" alt="{{ $brideDisplay }}" class="w-full h-full object-cover">
                                    </div>
                                @else
                                    <div class="w-24 h-24 mx-auto rounded-full border-2 flex items-center justify-center text-2xl font-bold inv-heading" style="border-color: var(--inv-accent);">
                                        {{ $monogram }}
                                    </div>
                                @endif
                                <h1 class="inv-heading text-4xl md:text-5xl font-bold">{{ $brideDisplay }} &amp; {{ $groomDisplay }}</h1>
                                @if($invitation->event_date)<p class="text-sm font-medium">{{ $invitation->event_date->translatedFormat('l, d F Y') }}</p>@endif
                                @if($invitation->opening_message)<p class="text-sm opacity-80 max-w-lg mx-auto leading-relaxed">{{ $invitation->opening_message }}</p>@endif
                            </div>
                        @endif
                    </section>

                @elseif($section['key'] === 'quote' && filled($invitation->quote_text))
                    <section class="inv-card rounded-3xl p-8 text-center shadow-sm border border-black/5 space-y-3">
                        <span class="material-symbols-outlined inv-accent text-3xl">format_quote</span>
                        <p class="text-sm md:text-base italic leading-relaxed max-w-xl mx-auto opacity-90">"{{ $invitation->quote_text }}"</p>
                        @if($invitation->quote_source)
                        <p class="text-xs font-semibold uppercase tracking-widest inv-accent">— {{ $invitation->quote_source }}</p>
                        @endif
                    </section>

                @elseif($section['key'] === 'couple')
                    <section class="inv-card rounded-3xl p-8 shadow-sm border border-black/5 space-y-6 text-center">
                        <h2 class="inv-heading text-2xl md:text-3xl font-bold">Kedua Mempelai</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                            <div class="space-y-3">
                                @if($showPhotos && $invitation->bride_photo_url)
                                    <img src="{{ $invitation->bride_photo_url }}" alt="{{ $invitation->bride_name }}" class="w-32 h-32 mx-auto rounded-full object-cover border-2" style="border-color: var(--inv-accent);">
                                @else
                                    <div class="w-24 h-24 mx-auto rounded-full border-2 flex items-center justify-center text-2xl inv-heading font-bold" style="border-color: var(--inv-accent);">
                                        {{ strtoupper(mb_substr($brideDisplay, 0, 1)) }}
                                    </div>
                                @endif
                                <h3 class="inv-heading text-2xl font-bold">{{ $invitation->bride_name ?: $brideDisplay }}</h3>
                                @if($invitation->bride_parents)<p class="text-xs opacity-75">{{ $invitation->bride_parents }}</p>@endif
                            </div>

                            <div class="space-y-3">
                                @if($showPhotos && $invitation->groom_photo_url)
                                    <img src="{{ $invitation->groom_photo_url }}" alt="{{ $invitation->groom_name }}" class="w-32 h-32 mx-auto rounded-full object-cover border-2" style="border-color: var(--inv-accent);">
                                @else
                                    <div class="w-24 h-24 mx-auto rounded-full border-2 flex items-center justify-center text-2xl inv-heading font-bold" style="border-color: var(--inv-accent);">
                                        {{ strtoupper(mb_substr($groomDisplay, 0, 1)) }}
                                    </div>
                                @endif
                                <h3 class="inv-heading text-2xl font-bold">{{ $invitation->groom_name ?: $groomDisplay }}</h3>
                                @if($invitation->groom_parents)<p class="text-xs opacity-75">{{ $invitation->groom_parents }}</p>@endif
                            </div>
                        </div>
                    </section>

                @elseif($section['key'] === 'countdown' && $invitation->event_date)
                    <section class="inv-card rounded-3xl p-8 text-center shadow-sm border border-black/5 space-y-4">
                        <h2 class="inv-heading text-2xl font-bold">Menuju Hari Bahagia</h2>
                        <div id="inv-countdown" data-target="{{ $invitation->event_date->format('Y-m-d') }}T09:00:00" class="grid grid-cols-4 gap-3 max-w-md mx-auto">
                            @foreach([['days', 'Hari'], ['hours', 'Jam'], ['minutes', 'Menit'], ['seconds', 'Detik']] as [$unit, $lbl])
                            <div class="p-3 rounded-2xl border border-black/10">
                                <span id="cd-{{ $unit }}" class="inv-heading text-2xl md:text-3xl font-bold block">0</span>
                                <span class="text-[11px] uppercase tracking-wider opacity-70">{{ $lbl }}</span>
                            </div>
                            @endforeach
                        </div>
                    </section>

                @elseif($section['key'] === 'events')
                    <section class="inv-card rounded-3xl p-8 shadow-sm border border-black/5 space-y-6 text-center">
                        <h2 class="inv-heading text-2xl md:text-3xl font-bold">Rangkaian Acara</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-left">
                            <div class="p-5 rounded-2xl border border-black/10 space-y-1.5">
                                <h3 class="inv-heading text-xl font-bold">{{ $invitation->akad_title }}</h3>
                                @if($invitation->akad_time)<p class="text-xs font-semibold inv-accent">{{ $invitation->akad_time }}</p>@endif
                                @if($invitation->akad_venue)<p class="text-sm font-medium pt-1">{{ $invitation->akad_venue }}</p>@endif
                                @if($invitation->akad_address)<p class="text-xs opacity-75">{{ $invitation->akad_address }}</p>@endif
                            </div>
                            <div class="p-5 rounded-2xl border border-black/10 space-y-1.5">
                                <h3 class="inv-heading text-xl font-bold">{{ $invitation->resepsi_title }}</h3>
                                @if($invitation->resepsi_time)<p class="text-xs font-semibold inv-accent">{{ $invitation->resepsi_time }}</p>@endif
                                @if($invitation->resepsi_venue)<p class="text-sm font-medium pt-1">{{ $invitation->resepsi_venue }}</p>@endif
                                @if($invitation->resepsi_address)<p class="text-xs opacity-75">{{ $invitation->resepsi_address }}</p>@endif
                            </div>
                        </div>
                        @if($invitation->maps_url)
                        <a href="{{ $invitation->maps_url }}" target="_blank" rel="noopener" class="inv-btn inline-flex items-center gap-2 px-6 py-2.5 rounded-full text-xs font-semibold">
                            <span class="material-symbols-outlined text-[16px]">location_on</span> Buka Google Maps
                        </a>
                        @endif
                    </section>

                @elseif($section['key'] === 'story' && filled($invitation->love_story))
                    <section class="inv-card rounded-3xl p-8 shadow-sm border border-black/5 space-y-3 text-center">
                        <h2 class="inv-heading text-2xl md:text-3xl font-bold">Kisah Cinta</h2>
                        <p class="text-sm leading-relaxed opacity-85 whitespace-pre-line max-w-xl mx-auto">{{ $invitation->love_story }}</p>
                    </section>

                @elseif($section['key'] === 'gallery' && $showPhotos && $galleryPhotos->isNotEmpty())
                    <section class="inv-card rounded-3xl p-8 shadow-sm border border-black/5 space-y-5 text-center">
                        <h2 class="inv-heading text-2xl md:text-3xl font-bold">Galeri Momen</h2>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            @foreach($galleryPhotos->take(9) as $photo)
                            <div class="aspect-square rounded-2xl overflow-hidden bg-black/5">
                                @if($photo->isVideo())
                                    <video src="{{ $photo->url }}" controls preload="metadata" playsinline class="w-full h-full object-cover"></video>
                                @else
                                    <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Galeri' }}" loading="lazy" class="w-full h-full object-cover">
                                @endif
                            </div>
                            @endforeach
                        </div>
                        @if($galleryPhotos->count() > 6)
                        <a href="{{ $galleryUrl }}" class="inline-block text-xs font-semibold underline" style="color: var(--inv-primary);">Lihat Semua Foto di Galeri Album &rarr;</a>
                        @endif
                    </section>

                @elseif($section['key'] === 'rsvp')
                    <section id="rsvp" class="inv-card rounded-3xl p-8 shadow-sm border border-black/5 space-y-6">
                        <div class="text-center">
                            <h2 class="inv-heading text-2xl md:text-3xl font-bold">RSVP &amp; Ucapan Doa</h2>
                            <p class="text-xs opacity-75 mt-1">Konfirmasikan kehadiran dan tuliskan doa restu terbaik Anda.</p>
                        </div>

                        <form method="POST" action="{{ $rsvpAction }}" class="space-y-4">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <input name="guest_name" value="{{ old('guest_name', $guestName) }}" required placeholder="Nama Lengkap Anda *" class="w-full px-4 py-2.5 rounded-xl border border-black/15 text-sm bg-white">
                                <select name="attendance" class="w-full px-4 py-2.5 rounded-xl border border-black/15 text-sm bg-white">
                                    @foreach(\App\Models\InvitationRsvp::ATTENDANCE_LABELS as $ak => $al)
                                    <option value="{{ $ak }}">{{ $al }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <input type="number" name="guest_count" min="1" max="20" value="1" class="px-4 py-2.5 rounded-xl border border-black/15 text-sm bg-white" title="Jumlah Tamu">
                                <input name="message" placeholder="Tuliskan ucapan & doa restu..." class="md:col-span-2 px-4 py-2.5 rounded-xl border border-black/15 text-sm bg-white">
                            </div>
                            <button type="submit" class="inv-btn w-full py-3 rounded-full text-sm font-semibold hover:opacity-90">
                                Kirim Konfirmasi &amp; Ucapan
                            </button>
                        </form>

                        @if($rsvps->isNotEmpty())
                        <div class="space-y-3 pt-4 border-t border-black/10 max-h-80 overflow-y-auto">
                            @foreach($rsvps as $rsvp)
                            <div class="p-4 rounded-2xl bg-black/[0.03] space-y-1">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <strong class="font-semibold">{{ $rsvp->guest_name }}</strong>
                                    <span class="px-2 py-0.5 rounded-full bg-black/5 text-[11px]">{{ $rsvp->attendanceLabel() }}</span>
                                </div>
                                @if($rsvp->message)<p class="text-xs opacity-80">{{ $rsvp->message }}</p>@endif
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </section>

                @elseif($section['key'] === 'gift' && (filled($invitation->gift_account_number) || filled($invitation->gift_address)))
                    <section class="inv-card rounded-3xl p-8 shadow-sm border border-black/5 text-center space-y-4">
                        <h2 class="inv-heading text-2xl md:text-3xl font-bold">Amplop Digital</h2>
                        <p class="text-xs opacity-75">Doa restu Anda adalah hadiah terindah. Namun bila berkenan mengirimkan tanda kasih:</p>
                        @if($invitation->gift_account_number)
                        <div class="max-w-sm mx-auto p-4 rounded-2xl border border-black/10 space-y-1">
                            <p class="text-xs font-semibold uppercase inv-accent">{{ $invitation->gift_bank_name }}</p>
                            <p class="font-mono text-lg font-bold tracking-wider">{{ $invitation->gift_account_number }}</p>
                            @if($invitation->gift_account_holder)<p class="text-xs opacity-75">a.n. {{ $invitation->gift_account_holder }}</p>@endif
                        </div>
                        @endif
                        @if($invitation->gift_address)
                        <p class="text-xs opacity-75">Alamat Kirim Kado: {{ $invitation->gift_address }}</p>
                        @endif
                    </section>
                @endif
            @endif
        @endforeach
    @endif
</main>

<footer class="text-center py-8 text-xs opacity-60">
    Undangan Digital &amp; Galeri oleh <a href="{{ url('/') }}" class="underline">{{ \App\Models\Setting::value('site_name', 'Ans Wedding') }}</a>
</footer>

@if($invitation->soundtrack_enabled)
    @if($invitation->soundtrack_url)
    <audio id="inv-audio" loop preload="none">
        <source src="{{ $invitation->soundtrack_url }}">
    </audio>
    @endif
    <button id="inv-music-btn" type="button" onclick="toggleSoundtrack()" aria-label="Toggle Musik"
            class="fixed bottom-5 right-5 z-30 w-12 h-12 rounded-full shadow-lg flex items-center justify-center text-white"
            style="background-color: var(--inv-primary);">
        <span id="inv-music-icon" class="material-symbols-outlined">music_note</span>
    </button>
@endif

<script>
const countdownEl = document.getElementById('inv-countdown');
if (countdownEl) {
    const target = new Date(countdownEl.dataset.target).getTime();
    const tick = () => {
        const diff = Math.max(0, target - Date.now());
        document.getElementById('cd-days').textContent = Math.floor(diff / 86400000);
        document.getElementById('cd-hours').textContent = Math.floor((diff % 86400000) / 3600000);
        document.getElementById('cd-minutes').textContent = Math.floor((diff % 3600000) / 60000);
        document.getElementById('cd-seconds').textContent = Math.floor((diff % 60000) / 1000);
    };
    tick();
    setInterval(tick, 1000);
}

let playing = false;
let synthTimer = null;
let audioCtx = null;
const preset = @json($invitation->soundtrack_preset ?? 'romantic-piano');
const soundtrackEnabled = {{ $invitation->soundtrack_enabled ? 'true' : 'false' }};

function startPresetSynth() {
    const AudioCtor = window.AudioContext || window.webkitAudioContext;
    if (!AudioCtor || synthTimer) return;
    audioCtx = audioCtx || new AudioCtor();
    const scales = {
        'romantic-piano': [261.63, 329.63, 392.00, 493.88, 392.00, 329.63],
        'harp-serenade': [293.66, 369.99, 440.00, 587.33, 440.00, 369.99],
        'acoustic-warmth': [220.00, 277.18, 329.63, 440.00, 329.63, 277.18],
    };
    const notes = scales[preset] || scales['romantic-piano'];
    let idx = 0;
    const playNote = () => {
        if (!playing || !audioCtx) return;
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.type = preset === 'harp-serenade' ? 'triangle' : 'sine';
        osc.frequency.value = notes[idx++ % notes.length];
        gain.gain.setValueAtTime(0.001, audioCtx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.06, audioCtx.currentTime + 0.08);
        gain.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + 1.4);
        osc.connect(gain);
        gain.connect(audioCtx.destination);
        osc.start();
        osc.stop(audioCtx.currentTime + 1.5);
    };
    playNote();
    synthTimer = setInterval(playNote, 900);
}

function stopPresetSynth() {
    if (synthTimer) { clearInterval(synthTimer); synthTimer = null; }
}

function playSoundtrack() {
    if (!soundtrackEnabled) return;
    playing = true;
    const el = document.getElementById('inv-audio');
    if (el) { el.play().catch(() => {}); } else { startPresetSynth(); }
    document.getElementById('inv-music-icon')?.classList.add('spin-slow');
}

function toggleSoundtrack() {
    const el = document.getElementById('inv-audio');
    const icon = document.getElementById('inv-music-icon');
    if (playing) {
        playing = false;
        if (el) el.pause();
        stopPresetSynth();
        icon?.classList.remove('spin-slow');
    } else {
        playSoundtrack();
    }
}

function openInvitation() {
    const cover = document.getElementById('inv-cover');
    if (cover) {
        cover.style.opacity = '0';
        setTimeout(() => cover.remove(), 500);
    }
    playSoundtrack();
}
</script>
</body>
</html>
