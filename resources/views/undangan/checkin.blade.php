@extends('layouts.main')

@section('content')
@php
    $present = $guests->whereNotNull('checked_in_at')->count();
@endphp
<style>
    .ci-wrap { max-width: 1100px; margin: 0 auto; padding: 32px 20px 64px; }
    .ci-grid { display: grid; gap: 24px; }
    @media (min-width: 960px) { .ci-grid { grid-template-columns: 420px minmax(0, 1fr); align-items: start; } }
    .ci-card { background: #fff; border: 1px solid #E9E0E1; border-radius: 20px; padding: 20px; }
    .ci-tabs { display: flex; gap: 6px; padding: 4px; border-radius: 999px; background: #F5EEEE; margin-bottom: 14px; }
    .ci-tabs button { flex: 1; padding: 9px 12px; border-radius: 999px; border: 0; font-size: 13px; font-weight: 600; background: transparent; color: #544244; }
    .ci-tabs button.is-active { background: #470519; color: #fff; }
    #ci-reader { width: 100%; border-radius: 14px; overflow: hidden; background: #111; min-height: 260px; }
    .ci-input { width: 100%; font-size: 18px; letter-spacing: .08em; padding: 14px 16px; border-radius: 14px; border: 2px solid #470519; outline: none; font-family: monospace; text-transform: uppercase; }
    .ci-result { margin-top: 16px; border-radius: 16px; padding: 18px; text-align: center; display: none; }
    .ci-result.ok { display: block; background: #DCFCE7; color: #14532D; }
    .ci-result.duplicate { display: block; background: #FEF3C7; color: #78350F; }
    .ci-result.not_found { display: block; background: #FEE2E2; color: #7F1D1D; }
    .ci-result b { display: block; font-size: 22px; margin-top: 4px; }
    .ci-stat { display: flex; gap: 12px; margin-bottom: 16px; }
    .ci-stat div { flex: 1; border-radius: 16px; background: #FBF6F6; padding: 14px; }
    .ci-stat strong { display: block; font-size: 28px; color: #470519; }
    .ci-stat span { font-size: 12px; color: #6b5b5d; }
    .ci-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .ci-table th, .ci-table td { padding: 10px 8px; border-bottom: 1px solid #F0E8E8; text-align: left; }
    .ci-badge { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; }
</style>

<div class="ci-wrap">
    <a href="{{ route('invitation.edit') }}" style="font-size:13px;color:#6b5b5d">&larr; Kembali ke Studio Undangan</a>
    <h1 class="font-headline-lg text-primary" style="font-size:30px;margin-top:8px">Buku Tamu &amp; Scan Kehadiran</h1>
    <p style="color:#6b5b5d;font-size:14px;margin-top:4px;max-width:720px">
        Setiap tamu yang membuka link undangan bernama (<code>?to=Nama</code>) atau mengisi RSVP mendapat tombol <strong>QR Masuk</strong>.
        Di lokasi acara, scan QR itu dengan kamera atau scanner USB untuk mencatat kehadirannya.
    </p>

    @if(! $invitation)
        <div class="ci-card" style="margin-top:20px">Anda belum punya undangan. <a href="{{ route('invitation.edit') }}" style="text-decoration:underline">Buat undangan dulu</a>.</div>
    @else
    <div class="ci-grid" style="margin-top:20px"
         x-data="checkin({ scanUrl: @js(route('invitation.checkin.scan')), present: {{ $present }} })" x-init="init()">
        <div class="ci-card">
            <div class="ci-tabs" role="tablist">
                <button type="button" :class="mode === 'usb' && 'is-active'" @click="useUsb()">Scanner USB / Ketik</button>
                <button type="button" :class="mode === 'camera' && 'is-active'" @click="useCamera()">Kamera</button>
            </div>

            <div x-show="mode === 'usb'">
                <p style="font-size:12px;color:#6b5b5d;margin-bottom:8px">Arahkan scanner USB ke QR tamu. Kolom ini harus aktif (berkedip) agar hasil scan masuk. Bisa juga ketik kode lalu Enter.</p>
                <form @submit.prevent="submit(code); code = ''">
                    <input x-ref="usb" x-model="code" class="ci-input" placeholder="AW-XXXXXXXX" autocomplete="off" autofocus
                           @blur="mode === 'usb' && setTimeout(() => $refs.usb && $refs.usb.focus(), 400)">
                </form>
            </div>

            <div x-show="mode === 'camera'" x-cloak>
                <div id="ci-reader"></div>
                <p style="font-size:12px;color:#6b5b5d;margin-top:8px" x-text="cameraNote"></p>
            </div>

            <div class="ci-result" :class="result && result.status">
                <span x-text="result && (result.status === 'ok' ? '✓ Tercatat hadir' : (result.status === 'duplicate' ? 'Sudah check-in sebelumnya' : 'Tidak dikenal'))"></span>
                <b x-text="result && (result.name || '')"></b>
                <p style="font-size:13px;margin-top:4px" x-text="result && result.message"></p>
            </div>
        </div>

        <div class="ci-card">
            <div class="ci-stat">
                <div><strong x-text="present">{{ $present }}</strong><span>tamu sudah hadir</span></div>
                <div><strong>{{ $guests->count() }}</strong><span>tamu punya QR</span></div>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:8px">
                <p style="font-weight:600;font-size:14px">Daftar Tamu</p>
                <button type="button" onclick="location.reload()" style="font-size:12px;text-decoration:underline">Muat ulang daftar</button>
            </div>
            @if($guests->isEmpty())
                <p style="font-size:13px;color:#6b5b5d">Belum ada tamu. Bagikan link undangan dengan nama, contoh: <code style="word-break:break-all">{{ $invitation->pathUrl() }}?to=Budi+Santoso</code></p>
            @else
            <div style="max-height:520px;overflow-y:auto">
                <table class="ci-table">
                    <thead><tr><th>Nama</th><th>Kode</th><th>Status</th></tr></thead>
                    <tbody>
                    @foreach($guests as $guest)
                        <tr>
                            <td>{{ $guest->name }}</td>
                            <td style="font-family:monospace">{{ $guest->code }}</td>
                            <td>
                                @if($guest->checked_in_at)
                                    <span class="ci-badge" style="background:#DCFCE7;color:#14532D">Hadir {{ $guest->checked_in_at->format('H:i') }}</span>
                                @else
                                    <span class="ci-badge" style="background:#F3F4F6;color:#4B5563">Belum</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
function checkin(opts) {
    return {
        mode: 'usb', code: '', result: null, present: opts.present, scanner: null, last: '', lastAt: 0,
        cameraNote: 'Izinkan akses kamera bila diminta browser.',
        init() { this.$nextTick(() => this.$refs.usb && this.$refs.usb.focus()); },
        useUsb() { this.stopCamera(); this.mode = 'usb'; this.$nextTick(() => this.$refs.usb.focus()); },
        async useCamera() {
            this.mode = 'camera';
            if (typeof Html5Qrcode === 'undefined') { this.cameraNote = 'Pemindai kamera gagal dimuat, periksa koneksi internet.'; return; }
            if (!window.isSecureContext) { this.cameraNote = 'Kamera hanya bisa dipakai lewat https:// (atau localhost).'; return; }
            await this.$nextTick();
            this.scanner = this.scanner || new Html5Qrcode('ci-reader', { formatsToSupport: [Html5QrcodeSupportedFormats.QR_CODE, Html5QrcodeSupportedFormats.CODE_128] });
            try {
                await this.scanner.start({ facingMode: 'environment' }, { fps: 10, qrbox: 230 }, (text) => this.submit(text));
                this.cameraNote = 'Arahkan kamera ke QR tamu.';
            } catch (e) {
                this.cameraNote = 'Kamera tidak bisa dibuka: ' + e;
            }
        },
        stopCamera() { if (this.scanner && this.scanner.isScanning) this.scanner.stop().catch(() => {}); },
        async submit(raw) {
            raw = (raw || '').trim();
            if (!raw) return;
            const now = Date.now();
            if (raw === this.last && now - this.lastAt < 3000) return; // kamera membaca QR yang sama berkali-kali
            this.last = raw; this.lastAt = now;
            try {
                const res = await fetch(opts.scanUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                    body: JSON.stringify({ code: raw }),
                });
                this.result = await res.json();
                if (this.result.present !== undefined) this.present = this.result.present;
                this.beep(this.result.status === 'ok' ? 880 : 220);
            } catch (e) {
                this.result = { status: 'not_found', message: 'Gagal terhubung ke server.' };
            }
        },
        beep(freq) {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const o = ctx.createOscillator(); o.frequency.value = freq; o.connect(ctx.destination);
                o.start(); o.stop(ctx.currentTime + 0.15);
            } catch (e) {}
        },
    };
}
</script>
@endsection
