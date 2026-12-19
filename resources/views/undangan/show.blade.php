<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    <title>{{ ($invitation->bride_nickname ?: $invitation->bride_name) . ' & ' . ($invitation->groom_nickname ?: $invitation->groom_name) }} — Undangan Pernikahan</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}"/>
    @if(! empty($embed))
    {{-- Di dalam frame ponsel, hanya tautan eksternal/luar pratinjau yang dibuka di tab baru --}}
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('a[href]').forEach((a) => {
            const href = a.getAttribute('href') || '';
            if (href === '' || href.startsWith('#') || a.hasAttribute('target')) return;
            try {
                const u = new URL(href, location.href);
                if (u.origin === location.origin && (u.pathname === location.pathname || u.pathname.startsWith('/undangan/demo/') || u.pathname === '/undangan-saya/preview')) {
                    return;
                }
            } catch {}
            a.setAttribute('target', '_blank');
            a.setAttribute('rel', 'noopener noreferrer');
        });
    });
    </script>
    @endif
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400&family=Inter:wght@400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,900;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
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
        $layoutKey = $theme['layout'] ?? 'classic';
        $showPreviewBar = $isPreview && empty($embed);
        $eventDateLabel = $invitation->event_date?->translatedFormat('l, d F Y');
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
        @keyframes musicNudge { 0%, 100% { box-shadow: 0 0 0 0 rgba(255,255,255,.0), 0 0 0 0 var(--inv-primary); } 50% { box-shadow: 0 0 0 4px rgba(255,255,255,.9), 0 0 0 10px var(--inv-primary); } }
        #inv-music-btn.needs-tap { animation: musicNudge 1.4s ease-in-out infinite; }
        #inv-music-hint { position: fixed; right: 76px; bottom: 30px; z-index: 30; background: rgba(0,0,0,.78); color: #fff; font-size: 12px; padding: 6px 12px; border-radius: 999px; }
        @media (max-width: 520px) {
            #inv-music-hint { top: 14px; right: 14px; bottom: auto; }
        }
        @if(! empty($embed))
        html { scrollbar-width: none; } html::-webkit-scrollbar { display: none; }
        @endif
    </style>
</head>
<body class="antialiased min-h-screen" style="background-color: var(--inv-surface); color: var(--inv-text); font-family: 'Inter', sans-serif;">

@if($showPreviewBar)
<div class="sticky top-0 z-50 bg-amber-600 text-white text-center text-xs py-2 px-4 font-semibold">
    Mode Preview Pemilik — <a href="{{ url('/undangan-saya') }}" class="underline">Kembali ke Studio Undangan</a>
</div>
@endif

@includeFirst(['undangan.layouts.' . $layoutKey, 'undangan.layouts.classic'])


@if(! empty($guestPass))
{{-- QR kehadiran tamu: ditunjukkan di meja penerima tamu, discan pemilik undangan --}}
<button type="button" id="inv-qr-btn" onclick="document.getElementById('inv-qr-modal').style.display='flex'"
        style="position:fixed;right:20px;bottom:80px;z-index:30;display:flex;align-items:center;gap:6px;padding:11px 16px;border-radius:999px;border:0;background:var(--inv-primary);color:#fff;font-size:13px;font-weight:600;box-shadow:0 10px 24px -10px rgba(0,0,0,.5)">
    <span class="material-symbols-outlined" style="font-size:20px">qr_code_2</span>QR Masuk
</button>
<div id="inv-qr-modal" role="dialog" aria-modal="true" aria-label="QR kehadiran"
     onclick="if(event.target===this)this.style.display='none'"
     style="position:fixed;inset:0;z-index:60;display:none;align-items:center;justify-content:center;padding:20px;background:rgba(0,0,0,.6)">
    <div style="background:#fff;color:#1f1b1c;border-radius:24px;padding:26px 22px;width:100%;max-width:340px;text-align:center;font-family:Inter,sans-serif">
        <p style="font-size:11px;letter-spacing:.2em;text-transform:uppercase;color:#8a6b3f">QR Kehadiran Tamu</p>
        <p style="font-size:20px;font-weight:700;margin-top:6px">{{ $guestPass->name }}</p>
        <p style="font-size:12px;color:#6b5b5d;margin-top:4px">Tunjukkan QR ini di meja penerima tamu {{ $brideDisplay }} &amp; {{ $groomDisplay }}.</p>
        <div id="inv-qr" data-code="{{ $guestPass->code }}" style="margin:16px auto 8px;width:220px;height:220px;display:flex;align-items:center;justify-content:center"></div>
        <p style="font-family:monospace;font-size:16px;letter-spacing:.12em;font-weight:700">{{ $guestPass->code }}</p>
        @if($guestPass->checked_in_at)
        <p style="margin-top:10px;font-size:12px;color:#166534;font-weight:600">✓ Sudah tercatat hadir {{ $guestPass->checked_in_at->format('d/m H:i') }}</p>
        @endif
        <p style="font-size:11px;color:#6b5b5d;margin-top:10px">Tip: screenshot QR ini agar tetap bisa ditunjukkan tanpa internet.</p>
        <button type="button" onclick="document.getElementById('inv-qr-modal').style.display='none'" style="margin-top:14px;padding:10px 22px;border-radius:999px;border:1px solid #ddd;background:#fff;font-size:13px;font-weight:600">Tutup</button>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
<script>
(function () {
    const box = document.getElementById('inv-qr');
    if (!box || typeof qrcode === 'undefined') return;
    const qr = qrcode(0, 'M');
    qr.addData(box.dataset.code);
    qr.make();
    box.innerHTML = qr.createSvgTag({ cellSize: 6, margin: 2, scalable: true });
    box.firstChild.setAttribute('width', '220'); box.firstChild.setAttribute('height', '220');
    // Baru mengisi nama dari tombol QR Masuk: langsung tampilkan QR-nya
    if (new URLSearchParams(location.search).get('qr') === '1') {
        document.getElementById('inv-cover')?.remove();
        document.getElementById('inv-qr-modal').style.display = 'flex';
    }
})();
</script>
@endif

@if(empty($guestPass) && ! empty($guestQrEnabled))
{{-- Tamu belum dikenali (link tanpa nama): minta nama dulu agar QR kehadirannya bisa dibuat --}}
<button type="button" id="inv-qr-btn" onclick="document.getElementById('inv-qr-modal').style.display='flex'"
        style="position:fixed;right:20px;bottom:80px;z-index:30;display:flex;align-items:center;gap:6px;padding:11px 16px;border-radius:999px;border:0;background:var(--inv-primary);color:#fff;font-size:13px;font-weight:600;box-shadow:0 10px 24px -10px rgba(0,0,0,.5)">
    <span class="material-symbols-outlined" style="font-size:20px">qr_code_2</span>QR Masuk
</button>
<div id="inv-qr-modal" role="dialog" aria-modal="true" aria-label="QR kehadiran"
     onclick="if(event.target===this)this.style.display='none'"
     style="position:fixed;inset:0;z-index:60;display:none;align-items:center;justify-content:center;padding:20px;background:rgba(0,0,0,.6)">
    <form method="GET" action="{{ url()->current() }}" style="background:#fff;color:#1f1b1c;border-radius:24px;padding:26px 22px;width:100%;max-width:340px;text-align:center;font-family:Inter,sans-serif">
        <p style="font-size:11px;letter-spacing:.2em;text-transform:uppercase;color:#8a6b3f">QR Kehadiran Tamu</p>
        <p style="font-size:14px;margin-top:8px">Tulis nama Anda untuk membuat QR yang ditunjukkan di meja penerima tamu.</p>
        <input type="hidden" name="qr" value="1">
        <input name="to" required maxlength="150" placeholder="Nama lengkap Anda" style="margin-top:14px;width:100%;padding:12px 14px;border-radius:12px;border:1px solid #ddd;font-size:14px">
        <button type="submit" style="margin-top:12px;width:100%;padding:12px;border-radius:999px;border:0;background:var(--inv-primary);color:#fff;font-size:14px;font-weight:600">Tampilkan QR Saya</button>
        <button type="button" onclick="document.getElementById('inv-qr-modal').style.display='none'" style="margin-top:8px;font-size:12px;color:#6b5b5d;background:none;border:0">Nanti saja</button>
    </form>
</div>
@endif

@if($invitation->soundtrack_enabled)
    @php $youtubeId = $invitation->soundtrackYoutubeId(); @endphp
    @if($youtubeId)
    {{-- Musik dari YouTube: pemutar disembunyikan, hanya suaranya yang dipakai --}}
    <div aria-hidden="true" style="position:fixed;width:200px;height:200px;left:0;bottom:0;opacity:0;pointer-events:none;z-index:-1;overflow:hidden"><div id="inv-yt" data-video="{{ $youtubeId }}"></div></div>
    <script src="https://www.youtube.com/iframe_api" async></script>
    @elseif($invitation->soundtrack_url)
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

let ytPlayer = null;
let ytReady = false;
let ytFailed = false;
const ytHost = document.getElementById('inv-yt');
window.onYouTubeIframeAPIReady = function () {
    if (!ytHost) return;
    const vid = ytHost.dataset.video;
    ytPlayer = new YT.Player('inv-yt', {
        width: 200, height: 200, videoId: vid,
        playerVars: { autoplay: 0, controls: 0, loop: 1, playlist: vid, playsinline: 1, rel: 0 },
        events: {
            onReady: () => { ytReady = true; if (playing) ytPlay(); },
            onError: (e) => {
                // 2/100 = video tidak ditemukan, 101/150/153 = pemilik video melarang diputar di situs lain
                console.warn('Soundtrack YouTube gagal diputar, kode', e.data);
                ytFailed = true;
                showMusicHint(true, 'Musik YouTube tidak bisa diputar (kode ' + e.data + ')');
                if (playing) startPresetSynth();
            },
        },
    });
};
if (window.YT && window.YT.Player) window.onYouTubeIframeAPIReady();

// Putar YouTube; bila browser menahan pemutaran (mis. tamu klik sebelum pemutar siap), minta tamu ketuk tombol musik.
function ytPlay() {
    ytPlayer.unMute();
    ytPlayer.playVideo();
    setTimeout(() => {
        const state = ytPlayer.getPlayerState();
        if (playing && !ytFailed && state !== 1 && state !== 3) {
            console.warn('Soundtrack YouTube tertahan browser, status pemutar', state);
            playing = false;
            document.getElementById('inv-music-icon')?.classList.remove('spin-slow');
            showMusicHint(true);
        }
    }, 2500);
}

function showMusicHint(show, text) {
    document.getElementById('inv-music-btn')?.classList.toggle('needs-tap', show && !text);
    let hint = document.getElementById('inv-music-hint');
    if (show) {
        if (!hint) {
            hint = document.createElement('div');
            hint.id = 'inv-music-hint';
            document.body.appendChild(hint);
        }
        hint.textContent = text || 'Ketuk untuk memutar musik';
        if (text) setTimeout(() => hint.remove(), 6000);
    } else if (hint) {
        hint.remove();
    }
}

function playSoundtrack() {
    if (!soundtrackEnabled) return;
    playing = true;
    const el = document.getElementById('inv-audio');
    showMusicHint(false);
    if (ytHost && !ytFailed) {
        if (ytReady) { ytPlay(); }
        else {
            setTimeout(() => {
                if (playing && !ytReady) {
                    console.warn('Pemutar YouTube tidak termuat (mungkin diblokir ekstensi/jaringan).');
                    ytFailed = true;
                    showMusicHint(true, 'Pemutar YouTube tidak termuat');
                    startPresetSynth();
                }
            }, 6000);
        }
    }
    else if (el) { el.play().catch(() => {}); } else { startPresetSynth(); }
    document.getElementById('inv-music-icon')?.classList.add('spin-slow');
}

function toggleSoundtrack() {
    const el = document.getElementById('inv-audio');
    const icon = document.getElementById('inv-music-icon');
    if (playing) {
        playing = false;
        if (el) el.pause();
        if (ytReady) ytPlayer.pauseVideo();
        stopPresetSynth();
        icon?.classList.remove('spin-slow');
    } else {
        playSoundtrack();
    }
}

function invCopy(btn) {
    const text = btn.dataset.copy || '';
    const done = () => { const old = btn.textContent; btn.textContent = 'Tersalin ✓'; setTimeout(() => btn.textContent = old, 1800); };
    if (navigator.clipboard) { navigator.clipboard.writeText(text).then(done).catch(() => {}); }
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
@if(session('rsvp_status') || $errors->any())
<div id="inv-rsvp-toast" role="status"
     style="position:fixed;top:16px;left:50%;transform:translateX(-50%);z-index:70;max-width:min(92vw,420px);display:flex;align-items:center;gap:10px;padding:12px 16px;border-radius:14px;background:{{ $errors->any() ? '#7F1D1D' : '#14532D' }};color:#fff;font-family:Inter,sans-serif;font-size:13px;line-height:1.4;box-shadow:0 16px 32px -12px rgba(0,0,0,.45)">
    <span style="flex:1">{{ session('rsvp_status') ?: $errors->first() }}</span>
    <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup pemberitahuan"
            style="background:none;border:0;color:#fff;font-size:16px;line-height:1;cursor:pointer;opacity:.85">&times;</button>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('inv-cover')?.remove();
    const rsvpTarget = document.querySelector('#rsvp, #inv-rsvp, form[action*="/rsvp"]');
    rsvpTarget?.scrollIntoView({ behavior: 'smooth', block: 'center' });
});
</script>
@endif
</body>
</html>
