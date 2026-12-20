@extends('layouts.main')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $input = 'w-full bg-surface-white border border-border-subtle rounded-lg px-md py-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary font-body-md text-sm';
    $baseDomain = config('app.base_domain', 'answedding.com');
@endphp

@include('undangan.partials.phone-frame-style')
<style>
    .inv-studio { display: grid; gap: 28px; }
    @media (min-width: 1024px) { .inv-studio { grid-template-columns: minmax(0, 1fr) 330px; align-items: start; } .inv-phone-panel { position: sticky; top: 96px; } }
    .inv-pro-badge { display: inline-block; font-size: 10px; font-weight: 700; letter-spacing: .08em; padding: 2px 8px; border-radius: 999px; background: #1f1b1c; color: #f3d9a4; margin: 0 0 8px 4px; }
    .inv-pro-head { margin: 22px 0 10px; padding-top: 16px; border-top: 1px dashed #d9cfc6; }
    .inv-pro-grid { max-height: 620px; overflow-y: auto; padding-right: 4px; }
    .inv-pro-lock { margin-top: 12px; padding: 12px 14px; border-radius: 12px; background: #fff4e5; color: #7a4a00; font-size: 12px; line-height: 1.6; }
    .inv-layout-badge { display: inline-block; font-size: 10px; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; padding: 2px 8px; border-radius: 999px; background: #f4ece4; color: #6b4f3a; margin-bottom: 8px; }
    .inv-phone-panel { display: flex; flex-direction: column; align-items: center; gap: 14px; }
</style>

<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop">
    <!-- Header & Status Publikasi -->
    <div class="mb-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-8 border-b border-border-subtle">
        <div>
            <a href="{{ route('dashboard') }}" class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary">&larr; Kembali ke Dashboard</a>
            <h1 class="font-display-lg text-3xl md:text-display-lg text-primary mt-2">Undangan Digital &amp; Galeri Album</h1>
            <p class="font-body-md text-body-md text-on-surface-variant mt-1">
                Kustomisasi template, urutan layout, soundtrack musik, galeri album, serta alamat subdomain pribadi Anda.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('invitation.preview') }}" target="_blank" class="border border-primary text-primary font-label-md text-sm px-5 py-2.5 rounded-full hover:bg-primary hover:text-on-primary transition-colors">
                Preview Undangan
            </a>
            @if($status['unlocked'] && $invitation->is_published)
            <a href="{{ $invitation->pathUrl() }}" target="_blank" class="bg-primary text-on-primary font-label-md text-sm px-5 py-2.5 rounded-full hover:bg-primary-container transition-colors">
                Buka Link Publik &rarr;
            </a>
            @endif
        </div>
    </div>

    @if(session('status'))
        <div class="mb-6 rounded-xl bg-secondary-fixed/40 border border-secondary/30 px-5 py-3 text-sm text-on-surface">{{ session('status') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-6 rounded-xl bg-error-container/40 border border-error px-5 py-3 text-sm text-error">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-6 rounded-xl bg-error-container/40 border border-error px-5 py-3 text-sm text-error">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
    @endif

    <!-- Status Subdomain & Akses -->
    <div class="mb-8 rounded-2xl border {{ $status['unlocked'] ? 'border-emerald-200 bg-emerald-50/50' : 'border-amber-200 bg-amber-50/60' }} p-5 md:p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 overflow-hidden">
        <div class="space-y-1 min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $status['unlocked'] ? 'bg-emerald-600 text-white' : 'bg-amber-600 text-white' }}">
                    {{ $status['unlocked'] ? 'Subdomain & Publikasi Aktif' : 'Draft (Subdomain Terkunci)' }}
                </span>
                <span class="text-xs text-on-surface-variant">{{ $invitation->view_count ?? 0 }} kali dibuka · {{ $rsvps->count() }} RSVP tamu</span>
            </div>
            <p class="font-body-sm text-sm text-on-surface mt-2">{{ $status['reason'] }}</p>
            <div class="flex flex-col sm:flex-row sm:flex-wrap gap-x-6 gap-y-1.5 text-xs pt-1 min-w-0">
                <span class="min-w-0">Subdomain Anda: <strong class="font-mono text-primary break-all">{{ $invitation->subdomain }}.{{ $baseDomain }}</strong></span>
                <span class="min-w-0">Tautan Langsung: <a href="{{ $invitation->pathUrl() }}" target="_blank" class="font-mono text-primary underline break-all">{{ $invitation->pathUrl() }}</a></span>
            </div>
        </div>

        @if(! $status['unlocked'])
        <div class="flex flex-wrap gap-3 shrink-0">
            @if($status['can_pay_addon'])
            <form method="POST" action="{{ route('invitation.pay') }}">
                @csrf
                <button type="submit" class="bg-primary text-on-primary font-label-md text-sm px-6 py-3 rounded-full hover:bg-primary-container transition-colors">
                    Aktifkan Sekarang ({{ $rp($status['price']) }})
                </button>
            </form>
            @endif
            <a href="{{ url('/paket') }}" class="border border-primary text-primary font-label-md text-sm px-5 py-3 rounded-full hover:bg-primary hover:text-on-primary transition-colors">
                Pesan Paket Vendor
            </a>
        </div>
        @else
        <div class="flex flex-wrap gap-3 shrink-0">
            <a href="{{ route('invitation.checkin') }}" class="bg-primary text-on-primary font-label-md text-sm px-5 py-3 rounded-full hover:bg-primary-container transition-colors inline-flex items-center gap-2">
                <span class="material-symbols-outlined" style="font-size:18px">qr_code_scanner</span> Scan Kehadiran Tamu
            </a>
        </div>
        @endif
    </div>

    <!-- Form Utama Builder Undangan -->
    <form method="POST" action="{{ route('invitation.update') }}" enctype="multipart/form-data"
          x-data='{
              subdomain: @json(old("subdomain", $invitation->subdomain)),
              templateKey: @json(old("template_key", $invitation->template_key)),
              templates: @json($templates),
              primaryColor: @json(old("theme_config.primary_color", $theme["primary_color"])),
              accentColor: @json(old("theme_config.accent_color", $theme["accent_color"])),
              fontPair: @json(old("theme_config.font_pair", $theme["font_pair"])),
              heroStyle: @json(old("theme_config.hero_style", $theme["hero_style"])),
              usePhotos: {{ old("use_personal_photos", $invitation->use_personal_photos) ? "true" : "false" }},
              soundtrackEnabled: {{ old("soundtrack_enabled", $invitation->soundtrack_enabled) ? "true" : "false" }},
              soundtrackPreset: @json(old("soundtrack_preset", $invitation->soundtrack_preset ?? "romantic-piano")),
              sections: @json($sections),
              device: "iphone",
              previewSrc: "",
              previewTimer: null,
              previewBase: @json(route("invitation.preview")),
              buildPreviewUrl(embed) {
                  const q = new URLSearchParams({ template: this.templateKey, primary: this.primaryColor, accent: this.accentColor, font: this.fontPair, to: "Tamu Undangan" });
                  if (embed) q.set("embed", "1");
                  return this.previewBase + "?" + q.toString();
              },
              refreshPreview() {
                  clearTimeout(this.previewTimer);
                  this.previewTimer = setTimeout(() => { this.previewSrc = this.buildPreviewUrl(true); }, 500);
              },
              canUsePro: @json($canUsePro),
              isProTemplate() {
                  return ((this.templates[this.templateKey] || {}).tier || "") === "pro";
              },
              isClassicLayout() {
                  return ((this.templates[this.templateKey] || {}).layout || "classic") === "classic";
              },
              applyTemplate(key) {
                  this.templateKey = key;
                  const tpl = this.templates[key];
                  if (tpl) {
                      this.primaryColor = tpl.primary_color;
                      this.accentColor = tpl.accent_color;
                      this.fontPair = tpl.font_pair;
                      this.heroStyle = tpl.hero_style;
                  }
              },
              moveUp(i) {
                  if (i <= 0) return;
                  const tmp = this.sections[i - 1];
                  this.sections.splice(i - 1, 2, this.sections[i], tmp);
              },
              moveDown(i) {
                  if (i >= this.sections.length - 1) return;
                  const tmp = this.sections[i + 1];
                  this.sections.splice(i, 2, tmp, this.sections[i]);
              },
              normalizedSub() {
                  return (this.subdomain || "").toLowerCase().replace(/[_ ]+/g, "-").replace(/[^a-z0-9-]/g, "").replace(/-+/g, "-").replace(/^-|-$/g, "");
              }
          }'
          x-init="previewSrc = buildPreviewUrl(true); $watch('templateKey', () => refreshPreview()); $watch('primaryColor', () => refreshPreview()); $watch('accentColor', () => refreshPreview()); $watch('fontPair', () => refreshPreview())"
          class="space-y-8 mb-14">
        @csrf
        @method('PUT')

        <!-- 1. Subdomain & Pengaturan Utama -->
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6 md:p-8 space-y-6">
            <h2 class="font-headline-md text-headline-md text-primary border-b border-border-subtle pb-3">1. Subdomain Custom &amp; Pengaturan Tampilan</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="min-w-0">
                    <label for="subdomain" class="font-label-md text-label-md mb-xs block">Subdomain Pilihan Anda *</label>
                    <div class="flex items-center rounded-lg border border-border-subtle overflow-hidden bg-surface-white focus-within:border-primary">
                        <input id="subdomain" name="subdomain" x-model="subdomain" required placeholder="wa-bu atau my" class="w-full min-w-0 px-md py-sm text-sm font-mono focus:outline-none">
                        <span class="px-3 py-sm bg-surface-container text-xs font-mono text-on-surface-variant whitespace-nowrap shrink-0">.{{ $baseDomain }}</span>
                    </div>
                    <p class="text-xs text-on-surface-variant mt-1.5 break-words">
                        Pratinjau alamat: <strong class="font-mono text-primary break-all" x-text="(normalizedSub() || 'nama-anda') + '.{{ $baseDomain }}'"></strong>
                        (karakter <code>_</code> atau spasi otomatis diubah menjadi <code>-</code> agar valid DNS/SSL).
                    </p>
                </div>

                <div>
                    <label class="font-label-md text-label-md mb-xs block">Tujuan Utama Subdomain</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-2 p-3 rounded-xl border border-border-subtle cursor-pointer hover:border-primary">
                            <input type="radio" name="primary_feature" value="invitation" @checked(old('primary_feature', $invitation->primary_feature) === 'invitation') class="text-primary">
                            <span class="text-sm font-medium">Surat Undangan Digital</span>
                        </label>
                        <label class="flex items-center gap-2 p-3 rounded-xl border border-border-subtle cursor-pointer hover:border-primary">
                            <input type="radio" name="primary_feature" value="gallery" @checked(old('primary_feature', $invitation->primary_feature) === 'gallery') class="text-primary">
                            <span class="text-sm font-medium">Galeri Album Pernikahan</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                <label class="flex items-start gap-3 p-4 rounded-xl bg-surface border border-border-subtle cursor-pointer">
                    <input type="checkbox" name="use_personal_photos" value="1" x-model="usePhotos" class="mt-0.5 rounded border-border-subtle text-primary">
                    <span>
                        <span class="font-semibold text-sm text-on-surface block">Tampilkan Foto Pribadi Pasangan</span>
                        <span class="text-xs text-on-surface-variant">Matikan bila ingin konsep undangan islami/minimalis dengan ornamen monogram tanpa foto wajah.</span>
                    </span>
                </label>
                <label class="flex items-start gap-3 p-4 rounded-xl bg-surface border border-border-subtle cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $invitation->is_published)) class="mt-0.5 rounded border-border-subtle text-primary">
                    <span>
                        <span class="font-semibold text-sm text-on-surface block">Publikasikan Undangan</span>
                        <span class="text-xs text-on-surface-variant">Hilangkan centang bila ingin menyimpan sebagai draft privat sementara.</span>
                    </span>
                </label>
                <label class="flex items-start gap-3 p-4 rounded-xl bg-surface border border-border-subtle cursor-pointer md:col-span-2">
                    <input type="hidden" name="notify_rsvp_via_gateway" value="0">
                    <input type="checkbox" name="notify_rsvp_via_gateway" value="1" @checked(old('notify_rsvp_via_gateway', $invitation->notify_rsvp_via_gateway ?? true)) class="mt-0.5 rounded border-border-subtle text-primary">
                    <span>
                        <span class="font-semibold text-sm text-on-surface block">Notifikasi Email &amp; WhatsApp untuk RSVP Tamu</span>
                        <span class="text-xs text-on-surface-variant">Semua ucapan &amp; RSVP selalu muncul langsung di lonceng notifikasi In-App; aktifkan opsi ini bila ingin juga menerima pengingat Email/WA otomatis (dibatasi cooldown 15 menit agar tidak spam).</span>
                    </span>
                </label>
            </div>
        </section>

        <!-- 2. Pilihan Template & Custom Layout -->
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6 md:p-8 space-y-6">
            <h2 class="font-headline-md text-headline-md text-primary border-b border-border-subtle pb-3">2. Template Siap Pakai &amp; Kustomisasi Layout</h2>

            <div class="inv-studio">
            <div>
                <p class="font-label-md text-label-md mb-1">Pilih Template Desain</p>
                <p class="text-xs text-on-surface-variant mb-3">Setiap template memiliki struktur layout sendiri. Pratinjau ponsel di samping langsung berubah saat Anda memilih.</p>
                @php
                    $freeTemplates = collect($templates)->filter(fn ($t) => ($t['tier'] ?? null) !== 'pro');
                    $proTemplates = collect($templates)->filter(fn ($t) => ($t['tier'] ?? null) === 'pro');
                @endphp
                @error('template_key')<p class="text-xs text-red-600 mb-3">{{ $message }}</p>@enderror
                <p class="text-xs font-semibold text-on-surface mb-2">Template Gratis ({{ $freeTemplates->count() }})</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($freeTemplates as $key => $tpl)
                    <label @click="applyTemplate('{{ $key }}')"
                           class="cursor-pointer rounded-xl border-2 p-4 transition-all flex flex-col justify-between"
                           :class="templateKey === '{{ $key }}' ? 'border-primary bg-surface' : 'border-border-subtle hover:border-secondary'">
                        <div>
                            @if(! empty($tpl['thumbnail']))
                            <img src="{{ asset($tpl['thumbnail']) }}" alt="" loading="lazy" style="width:100%;height:120px;object-fit:cover;border-radius:10px;margin-bottom:10px">
                            @endif
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex gap-1.5">
                                    <span class="w-5 h-5 rounded-full border border-black/10" style="background: {{ $tpl['primary_color'] }}"></span>
                                    <span class="w-5 h-5 rounded-full border border-black/10" style="background: {{ $tpl['accent_color'] }}"></span>
                                    <span class="w-5 h-5 rounded-full border border-black/10" style="background: {{ $tpl['surface_color'] }}"></span>
                                </div>
                                <input type="radio" name="template_key" value="{{ $key }}" x-model="templateKey" class="text-primary">
                            </div>
                            <span class="inv-layout-badge">Layout: {{ \App\Support\InvitationTemplates::layoutLabel($tpl['layout'] ?? 'classic') }}</span>
                            @if(($tpl['tier'] ?? null) === 'pro')
                            <span class="inv-pro-badge">{{ $canUsePro ? 'PRO' : 'PRO 🔒' }}</span>
                            @endif
                            <h3 class="font-headline-sm text-base text-on-surface font-semibold">{{ $tpl['name'] }}</h3>
                            <p class="text-xs text-on-surface-variant mt-1">{{ $tpl['tagline'] }}</p>
                        </div>
                    </label>
                    @endforeach
                </div>

                @if($proTemplates->isNotEmpty())
                <div class="inv-pro-head">
                    <p class="text-xs font-semibold text-on-surface">Template Pro &middot; Koleksi Kala ({{ $proTemplates->count() }})</p>
                    @if($canUsePro)
                        <p class="text-xs text-on-surface-variant mt-1">Akun Anda sudah Pro, semua template ini bisa dipakai.</p>
                    @else
                        <p class="text-xs text-on-surface-variant mt-1">Khusus pengguna Pro atau klien yang sudah memesan minimal 1 paket. Anda tetap bisa mencobanya di pratinjau ponsel.</p>
                    @endif
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 inv-pro-grid">
                    @foreach($proTemplates as $key => $tpl)
                    <label @click="applyTemplate('{{ $key }}')"
                           class="cursor-pointer rounded-xl border-2 p-4 transition-all flex flex-col justify-between"
                           :class="templateKey === '{{ $key }}' ? 'border-primary bg-surface' : 'border-border-subtle hover:border-secondary'">
                        <div>
                            @if(! empty($tpl['thumbnail']))
                            <img src="{{ asset($tpl['thumbnail']) }}" alt="" loading="lazy" style="width:100%;height:120px;object-fit:cover;border-radius:10px;margin-bottom:10px">
                            @endif
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex gap-1.5">
                                    <span class="w-5 h-5 rounded-full border border-black/10" style="background: {{ $tpl['primary_color'] }}"></span>
                                    <span class="w-5 h-5 rounded-full border border-black/10" style="background: {{ $tpl['accent_color'] }}"></span>
                                    <span class="w-5 h-5 rounded-full border border-black/10" style="background: {{ $tpl['surface_color'] }}"></span>
                                </div>
                                <input type="radio" name="template_key" value="{{ $key }}" x-model="templateKey" class="text-primary">
                            </div>
                            <span class="inv-layout-badge">Layout: {{ \App\Support\InvitationTemplates::layoutLabel($tpl['layout'] ?? 'classic') }}</span>
                            @if(($tpl['tier'] ?? null) === 'pro')
                            <span class="inv-pro-badge">{{ $canUsePro ? 'PRO' : 'PRO 🔒' }}</span>
                            @endif
                            <h3 class="font-headline-sm text-base text-on-surface font-semibold">{{ $tpl['name'] }}</h3>
                            <p class="text-xs text-on-surface-variant mt-1">{{ $tpl['tagline'] }}</p>
                        </div>
                    </label>
                    @endforeach
                </div>
                @endif
                <div x-show="isProTemplate() && ! canUsePro" x-cloak class="inv-pro-lock">
                    <strong>Template Pro terkunci.</strong> Desain ini bisa Anda coba di pratinjau, tetapi baru bisa disimpan setelah akun menjadi Pro atau Anda memesan minimal 1 paket.
                    <a href="{{ url('/paket') }}" style="text-decoration:underline;font-weight:600">Lihat paket</a>
                </div>
            </div>

            <!-- Pratinjau Tampilan Mobile (frame iPhone / Android) -->
            <aside class="inv-phone-panel">
                <div class="inv-device-toggle" role="group" aria-label="Pilih perangkat pratinjau">
                    <button type="button" @click="device = 'iphone'" :class="device === 'iphone' && 'is-active'">iPhone</button>
                    <button type="button" @click="device = 'android'" :class="device === 'android' && 'is-active'">Android</button>
                </div>
                <div class="inv-device" :class="device === 'iphone' ? 'is-iphone' : 'is-android'">
                    <div class="inv-device-btn inv-device-btn-a"></div>
                    <div class="inv-device-btn inv-device-btn-b"></div>
                    <div class="inv-device-screen">
                        <div class="inv-device-status">
                            <span>9:41</span>
                            <span class="inv-device-cam"></span>
                            <span class="inv-device-icons">
                                <svg viewBox="0 0 18 12" width="15" height="10" fill="currentColor" aria-hidden="true"><rect x="0" y="8" width="3" height="4" rx="1"/><rect x="5" y="5.5" width="3" height="6.5" rx="1"/><rect x="10" y="3" width="3" height="9" rx="1"/><rect x="15" y="0" width="3" height="12" rx="1"/></svg>
                                <svg viewBox="0 0 26 12" width="22" height="10" fill="none" stroke="currentColor" aria-hidden="true"><rect x=".5" y=".5" width="22" height="11" rx="3"/><rect x="2.5" y="2.5" width="16" height="7" rx="1.5" fill="currentColor" stroke="none"/><path d="M24.5 4v4" stroke-linecap="round"/></svg>
                            </span>
                        </div>
                        <div class="inv-device-viewport">
                            <iframe :src="previewSrc" title="Pratinjau undangan di ponsel" loading="lazy"></iframe>
                        </div>
                        <div class="inv-device-home"><span></span></div>
                    </div>
                </div>
                <div class="inv-device-meta">
                    <span x-text="device === 'iphone' ? 'iPhone 15 · 393 × 852' : 'Android (Pixel) · 412 × 915'"></span>
                    <button type="button" @click="previewSrc = ''; $nextTick(() => previewSrc = buildPreviewUrl(true))">Muat ulang</button>
                    <a :href="buildPreviewUrl(false)" target="_blank">Tab baru &nearr;</a>
                </div>
                <p class="inv-device-note">Pratinjau belum disimpan. Klik "Simpan Undangan" agar tamu melihat desain ini.</p>
            </aside>
            </div>

            <!-- Kustomisasi Warna, Font, Hero -->
            <p x-show="isProTemplate()" x-cloak class="text-xs text-on-surface-variant pt-4 border-t border-border-subtle">Template Pro memakai warna, huruf, dan sampul khas desainnya, jadi pengaturan warna &amp; font tidak dipakai.</p>
            <div x-show="! isProTemplate()" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-4 border-t border-border-subtle">
                <div>
                    <label for="primary_color" class="font-label-sm text-xs mb-1.5 block">Warna Utama</label>
                    <div class="flex items-center gap-2">
                        <input id="primary_color" type="color" name="theme_config[primary_color]" x-model="primaryColor" class="h-10 w-14 rounded border border-border-subtle cursor-pointer">
                        <span class="text-xs font-mono text-on-surface-variant" x-text="primaryColor"></span>
                    </div>
                </div>
                <div>
                    <label for="accent_color" class="font-label-sm text-xs mb-1.5 block">Warna Aksen</label>
                    <div class="flex items-center gap-2">
                        <input id="accent_color" type="color" name="theme_config[accent_color]" x-model="accentColor" class="h-10 w-14 rounded border border-border-subtle cursor-pointer">
                        <span class="text-xs font-mono text-on-surface-variant" x-text="accentColor"></span>
                    </div>
                </div>
                <div>
                    <label for="font_pair" class="font-label-sm text-xs mb-1.5 block">Gaya Huruf (Typography)</label>
                    <select id="font_pair" name="theme_config[font_pair]" x-model="fontPair" class="{{ $input }}">
                        @foreach($fontPairs as $fk => $fl)
                        <option value="{{ $fk }}">{{ $fl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="hero_style" class="font-label-sm text-xs mb-1.5 block">Layout Sampul Utama</label>
                    <select id="hero_style" name="theme_config[hero_style]" x-model="heroStyle" x-show="isClassicLayout()" class="{{ $input }}">
                        @foreach($heroStyles as $hk => $hl)
                        <option value="{{ $hk }}">{{ $hl }}</option>
                        @endforeach
                    </select>
                    <p x-show="! isClassicLayout()" x-cloak class="text-xs text-on-surface-variant pt-2">Sampul mengikuti desain khas template ini.</p>
                </div>
            </div>

            <!-- Custom Layout Section Ordering & Visibility -->
            <div class="pt-4 border-t border-border-subtle">
                <p class="font-label-md text-label-md mb-1">Susun Urutan &amp; Seksi Layout Undangan</p>
                <p class="text-xs text-on-surface-variant mb-4">Geser urutan tampilan dari atas ke bawah atau matikan seksi yang tidak diperlukan.</p>

                <div class="space-y-2 max-w-2xl">
                    <template x-for="(sec, idx) in sections" :key="sec.key">
                        <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl border border-border-subtle bg-surface">
                            <input type="hidden" :name="'layout_sections[' + idx + '][key]'" :value="sec.key">
                            <label class="flex items-center gap-3 cursor-pointer flex-1">
                                <input type="checkbox" :name="'layout_sections[' + idx + '][enabled]'" value="1" x-model="sec.enabled" class="rounded border-border-subtle text-primary">
                                <span class="text-sm font-medium text-on-surface" x-text="(idx + 1) + '. ' + sec.label"></span>
                            </label>
                            <div class="flex items-center gap-1">
                                <button type="button" @click="moveUp(idx)" :disabled="idx === 0" class="px-2.5 py-1 rounded border border-border-subtle bg-surface-white text-xs hover:border-primary disabled:opacity-30">&uarr; Naik</button>
                                <button type="button" @click="moveDown(idx)" :disabled="idx === sections.length - 1" class="px-2.5 py-1 rounded border border-border-subtle bg-surface-white text-xs hover:border-primary disabled:opacity-30">&darr; Turun</button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        <!-- 3. Soundtrack / Musik Latar -->
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6 md:p-8 space-y-5">
            <h2 class="font-headline-md text-headline-md text-primary border-b border-border-subtle pb-3">3. Soundtrack / Backsound Musik</h2>

            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="soundtrack_enabled" value="1" x-model="soundtrackEnabled" class="rounded border-border-subtle text-primary">
                <span class="font-semibold text-sm text-on-surface">Putar musik latar saat tamu membuka undangan</span>
            </label>

            <div x-show="soundtrackEnabled" class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
                <div>
                    <label for="soundtrack_preset" class="font-label-sm text-xs mb-1.5 block">Pilih Musik Latar</label>
                    <select id="soundtrack_preset" name="soundtrack_preset" x-model="soundtrackPreset" class="{{ $input }}">
                        @foreach($soundtracks as $sk => $sl)
                        <option value="{{ $sk }}">{{ $sl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="soundtrack_title" class="font-label-sm text-xs mb-1.5 block">Judul Lagu (Opsional)</label>
                    <input id="soundtrack_title" name="soundtrack_title" value="{{ old('soundtrack_title', $invitation->soundtrack_title) }}" placeholder="Contoh: Akad - Payung Teduh" class="{{ $input }}">
                </div>
                <div x-show="soundtrackPreset === 'custom'" class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4 p-4 rounded-xl bg-surface border border-border-subtle">
                    <div>
                        <label for="soundtrack_file" class="font-label-sm text-xs mb-1.5 block">Upload File Audio Sendiri (MP3 / WAV / M4A, maks 10MB)</label>
                        <input id="soundtrack_file" type="file" name="soundtrack_file" accept=".mp3,.wav,.ogg,.m4a,audio/*" class="text-sm w-full">
                        @if($invitation->soundtrack_url)
                        <p class="text-xs text-primary mt-1">Audio aktif: {{ basename($invitation->soundtrack_url) }}</p>
                        <label class="inline-flex items-center gap-2 text-xs text-rose-700 mt-1 cursor-pointer">
                            <input type="checkbox" name="remove_soundtrack" value="1" class="rounded border-border-subtle text-rose-600">
                            <span>Hapus musik custom saat ini</span>
                        </label>
                        @endif
                    </div>
                    <div>
                        <label for="soundtrack_url" class="font-label-sm text-xs mb-1.5 block">Atau Link YouTube / URL Audio (Opsional)</label>
                        <input id="soundtrack_url" name="soundtrack_url" value="{{ old('soundtrack_url', $invitation->soundtrack_url) }}" placeholder="https://youtu.be/... atau https://.../lagu.mp3" class="{{ $input }}">
                        <p id="soundtrack_url_status" class="text-xs font-semibold mt-1.5" aria-live="polite"></p>
                        <p class="text-xs text-on-surface-variant mt-1">Bisa link YouTube (video, Shorts, YouTube Music) atau link langsung file MP3. Video YouTube yang dinonaktifkan pemutaran sematannya oleh pemiliknya tidak bisa diputar.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. Konten Mempelai, Foto Pribadi & Acara -->
        <section class="bg-surface-white border border-border-subtle rounded-2xl p-6 md:p-8 space-y-6">
            <h2 class="font-headline-md text-headline-md text-primary border-b border-border-subtle pb-3">4. Data Mempelai, Acara &amp; Amplop Digital</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="opening_title" class="font-label-sm text-xs mb-1 block">Judul Pembuka</label>
                    <input id="opening_title" name="opening_title" value="{{ old('opening_title', $invitation->opening_title) }}" class="{{ $input }}">
                </div>
                <div>
                    <label for="event_date" class="font-label-sm text-xs mb-1 block">Tanggal Acara Utama</label>
                    <input id="event_date" type="date" name="event_date" value="{{ old('event_date', $invitation->event_date?->toDateString()) }}" class="{{ $input }}">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                <div class="p-4 rounded-xl bg-surface border border-border-subtle space-y-3">
                    <h3 class="font-semibold text-sm text-primary">Mempelai Wanita</h3>
                    <input name="bride_name" value="{{ old('bride_name', $invitation->bride_name) }}" placeholder="Nama Lengkap Wanita" class="{{ $input }}">
                    <input name="bride_nickname" value="{{ old('bride_nickname', $invitation->bride_nickname) }}" placeholder="Nama Panggilan (untuk sampul)" class="{{ $input }}">
                    <input name="bride_parents" value="{{ old('bride_parents', $invitation->bride_parents) }}" placeholder="Putri dari Bpk. ... & Ibu ..." class="{{ $input }}">
                    <div x-show="usePhotos">
                        <label class="text-xs text-on-surface-variant block mb-1">Foto Mempelai Wanita</label>
                        @if($invitation->bride_photo_url)
                            <img src="{{ $invitation->bride_photo_url }}" alt="Mempelai Wanita" class="h-16 w-16 rounded-full object-cover mb-2 border border-border-subtle">
                            <label class="inline-flex items-center gap-2 text-xs text-rose-700 mb-2 cursor-pointer">
                                <input type="checkbox" name="remove_bride_photo" value="1" class="rounded border-border-subtle text-rose-600">
                                <span>Hapus foto</span>
                            </label>
                        @endif
                        <input type="file" name="bride_photo" accept="image/*" class="text-xs w-full">
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-surface border border-border-subtle space-y-3">
                    <h3 class="font-semibold text-sm text-primary">Mempelai Pria</h3>
                    <input name="groom_name" value="{{ old('groom_name', $invitation->groom_name) }}" placeholder="Nama Lengkap Pria" class="{{ $input }}">
                    <input name="groom_nickname" value="{{ old('groom_nickname', $invitation->groom_nickname) }}" placeholder="Nama Panggilan (untuk sampul)" class="{{ $input }}">
                    <input name="groom_parents" value="{{ old('groom_parents', $invitation->groom_parents) }}" placeholder="Putra dari Bpk. ... & Ibu ..." class="{{ $input }}">
                    <div x-show="usePhotos">
                        <label class="text-xs text-on-surface-variant block mb-1">Foto Mempelai Pria</label>
                        @if($invitation->groom_photo_url)
                            <img src="{{ $invitation->groom_photo_url }}" alt="Mempelai Pria" class="h-16 w-16 rounded-full object-cover mb-2 border border-border-subtle">
                            <label class="inline-flex items-center gap-2 text-xs text-rose-700 mb-2 cursor-pointer">
                                <input type="checkbox" name="remove_groom_photo" value="1" class="rounded border-border-subtle text-rose-600">
                                <span>Hapus foto</span>
                            </label>
                        @endif
                        <input type="file" name="groom_photo" accept="image/*" class="text-xs w-full">
                    </div>
                </div>
            </div>

            <div x-show="usePhotos" class="p-4 rounded-xl bg-surface border border-border-subtle">
                <label class="font-label-sm text-xs block mb-1.5">Foto Sampul Utama Undangan (Pre-wedding / Hero)</label>
                @if($invitation->cover_photo_url)
                    <img src="{{ $invitation->cover_photo_url }}" alt="Cover Undangan" class="h-24 w-40 rounded-lg object-cover mb-2 border border-border-subtle">
                    <label class="inline-flex items-center gap-2 text-xs text-rose-700 mb-2 cursor-pointer">
                        <input type="checkbox" name="remove_cover_photo" value="1" class="rounded border-border-subtle text-rose-600">
                        <span>Hapus foto sampul</span>
                    </label>
                @endif
                <input type="file" name="cover_photo" accept="image/*" class="text-sm w-full">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="font-label-sm text-xs mb-1 block">Kutipan / Ayat Cinta</label>
                    <textarea name="quote_text" rows="2" class="{{ $input }}">{{ old('quote_text', $invitation->quote_text) }}</textarea>
                    <input name="quote_source" value="{{ old('quote_source', $invitation->quote_source) }}" placeholder="Sumber kutipan (mis. QS. Ar-Rum: 21)" class="{{ $input }} mt-2">
                </div>
                <div>
                    <label class="font-label-sm text-xs mb-1 block">Pesan Pembuka untuk Tamu</label>
                    <textarea name="opening_message" rows="4" class="{{ $input }}">{{ old('opening_message', $invitation->opening_message) }}</textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-4 rounded-xl bg-surface border border-border-subtle space-y-3">
                    <h3 class="font-semibold text-sm text-primary">Jadwal Acara 1</h3>
                    <input name="akad_title" value="{{ old('akad_title', $invitation->akad_title) }}" placeholder="Akad Nikah / Pemberkatan" class="{{ $input }}">
                    <input name="akad_time" value="{{ old('akad_time', $invitation->akad_time) }}" placeholder="08.00 - 10.00 WIB" class="{{ $input }}">
                    <input name="akad_venue" value="{{ old('akad_venue', $invitation->akad_venue) }}" placeholder="Nama Tempat / Masjid" class="{{ $input }}">
                    <input name="akad_address" value="{{ old('akad_address', $invitation->akad_address) }}" placeholder="Alamat lengkap" class="{{ $input }}">
                </div>
                <div class="p-4 rounded-xl bg-surface border border-border-subtle space-y-3">
                    <h3 class="font-semibold text-sm text-primary">Jadwal Acara 2</h3>
                    <input name="resepsi_title" value="{{ old('resepsi_title', $invitation->resepsi_title) }}" placeholder="Resepsi Pernikahan" class="{{ $input }}">
                    <input name="resepsi_time" value="{{ old('resepsi_time', $invitation->resepsi_time) }}" placeholder="11.00 - 14.00 WIB" class="{{ $input }}">
                    <input name="resepsi_venue" value="{{ old('resepsi_venue', $invitation->resepsi_venue) }}" placeholder="Nama Gedung / Hotel" class="{{ $input }}">
                    <input name="resepsi_address" value="{{ old('resepsi_address', $invitation->resepsi_address) }}" placeholder="Alamat lengkap" class="{{ $input }}">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="font-label-sm text-xs mb-1 block">Link Google Maps Lokasi Acara</label>
                    <input type="url" name="maps_url" value="{{ old('maps_url', $invitation->maps_url) }}" placeholder="https://maps.google.com/..." class="{{ $input }}">
                </div>
                <div>
                    <label class="font-label-sm text-xs mb-1 block">Kisah Cinta (Opsional)</label>
                    <textarea name="love_story" rows="2" placeholder="Ceritakan singkat perjalanan Anda berdua..." class="{{ $input }}">{{ old('love_story', $invitation->love_story) }}</textarea>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-surface border border-border-subtle space-y-3">
                <h3 class="font-semibold text-sm text-primary">Amplop Digital / Alamat Kado (Opsional)</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <input name="gift_bank_name" value="{{ old('gift_bank_name', $invitation->gift_bank_name) }}" placeholder="Bank / E-Wallet (BCA / Mandiri)" class="{{ $input }}">
                    <input name="gift_account_number" value="{{ old('gift_account_number', $invitation->gift_account_number) }}" placeholder="Nomor Rekening" class="{{ $input }}">
                    <input name="gift_account_holder" value="{{ old('gift_account_holder', $invitation->gift_account_holder) }}" placeholder="Atas Nama" class="{{ $input }}">
                </div>
                <input name="gift_address" value="{{ old('gift_address', $invitation->gift_address) }}" placeholder="Alamat kirim kado fisik (opsional)" class="{{ $input }}">
            </div>
        </section>

        <div class="flex flex-wrap justify-end gap-4">
            <a href="{{ route('invitation.preview') }}" target="_blank" class="border border-primary text-primary font-label-md text-sm px-6 py-3 rounded-full hover:bg-primary hover:text-on-primary transition-colors">
                Preview Hasil
            </a>
            <button type="submit" class="bg-primary text-on-primary font-label-md text-sm px-8 py-3 rounded-full hover:bg-primary-container transition-colors shadow-sm">
                Simpan Undangan &amp; Subdomain
            </button>
        </div>
    </form>

    <!-- 5. Manajemen Galeri Album Pernikahan -->
    <section id="galeri" class="bg-surface-white border border-border-subtle rounded-2xl p-6 md:p-8 space-y-6 mb-10">
        <div>
            <h2 class="font-headline-md text-headline-md text-primary">5. Galeri Album Foto ({{ $album->media->count() }} Foto)</h2>
            <p class="font-body-sm text-sm text-on-surface-variant">Foto di album ini otomatis tampil di halaman Galeri Subdomain Anda (<code>{{ $invitation->subdomain }}.{{ $baseDomain }}/galeri</code>) dan seksi Galeri Undangan jika "Tampilkan Foto Pribadi" aktif.</p>
        </div>

        <form method="POST" action="{{ route('invitation.gallery.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end p-4 rounded-xl bg-surface border border-border-subtle">
            @csrf
            <div class="md:col-span-2">
                <label class="font-label-sm text-xs mb-1 block">Pilih Foto atau Video (Bisa banyak file; foto auto-resize, video maks 40MB)</label>
                <input type="file" name="photos[]" accept="image/*,video/mp4,video/webm,video/quicktime" data-video-max-mb="40" multiple required class="text-sm w-full">
            </div>
            <div>
                <label class="font-label-sm text-xs mb-1 block">Kategori Album</label>
                <select name="category" class="{{ $input }}">
                    <option value="prewedding">Pre-wedding</option>
                    <option value="akad">Akad</option>
                    <option value="resepsi">Resepsi</option>
                    <option value="keluarga">Keluarga</option>
                </select>
            </div>
            <div>
                <button type="submit" class="w-full bg-secondary text-on-secondary font-label-md text-sm py-2.5 px-4 rounded-full hover:opacity-90">
                    + Upload ke Galeri
                </button>
            </div>
        </form>

        @if($album->media->isNotEmpty())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach($album->media as $photo)
            <div class="group relative rounded-xl overflow-hidden border border-border-subtle bg-surface-container-high aspect-square">
                @if($photo->isVideo())
                    <video src="{{ $photo->url }}" controls preload="metadata" playsinline class="w-full h-full object-cover"></video>
                @else
                    <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Foto album' }}" class="w-full h-full object-cover">
                @endif
                <div class="absolute inset-x-0 bottom-0 p-2 bg-gradient-to-t from-black/75 to-transparent flex items-center justify-between gap-2 text-white text-[11px]">
                    <span class="uppercase tracking-wider">{{ $photo->category ?? 'album' }}</span>
                    <form method="POST" action="{{ route('invitation.gallery.destroy', $photo->id) }}" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-rose-200 hover:text-white font-semibold">Hapus</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="font-body-sm text-sm text-on-surface-variant">Belum ada foto di galeri album Anda.</p>
        @endif
    </section>

    <!-- 6. Buku Tamu & RSVP -->
    <section class="bg-surface-white border border-border-subtle rounded-2xl p-6 md:p-8 overflow-x-auto">
        <div class="flex flex-wrap justify-between items-center gap-4 mb-4">
            <h2 class="font-headline-md text-headline-md text-primary">6. Daftar Konfirmasi Kehadiran (RSVP) &amp; Ucapan</h2>
            <span class="text-xs font-semibold text-on-surface-variant">Total tamu hadir: {{ $rsvps->where('attendance', 'hadir')->sum('guest_count') }} orang</span>
        </div>

        <table class="w-full text-left text-sm min-w-[600px]">
            <thead>
                <tr class="border-b border-border-subtle text-xs uppercase text-on-surface-variant">
                    <th class="py-2.5 pr-4">Nama Tamu</th>
                    <th class="py-2.5 pr-4">Status Kehadiran</th>
                    <th class="py-2.5 pr-4">Jumlah</th>
                    <th class="py-2.5">Ucapan &amp; Doa</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rsvps as $rsvp)
                <tr class="border-b border-border-subtle last:border-0">
                    <td class="py-3 pr-4 font-semibold">{{ $rsvp->guest_name }}</td>
                    <td class="py-3 pr-4">{{ $rsvp->attendanceLabel() }}</td>
                    <td class="py-3 pr-4">{{ $rsvp->guest_count }} orang</td>
                    <td class="py-3 text-on-surface-variant">{{ $rsvp->message ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="py-6 text-center text-on-surface-variant">Belum ada tamu yang mengisi RSVP. Bagikan link undangan dengan format <code>?to=Nama+Tamu</code>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>

<script>
// Cek langsung apakah link soundtrack (YouTube / MP3) benar-benar bisa diputar sebelum disimpan.
(() => {
    const input = document.getElementById('soundtrack_url');
    const status = document.getElementById('soundtrack_url_status');
    const preset = document.getElementById('soundtrack_preset');
    if (!input || !status) return;

    const YT_RE = /^(?:https?:\/\/)?(?:www\.|m\.|music\.)?(?:youtube\.com\/(?:watch\?(?:.*&)?v=|shorts\/|embed\/|live\/|v\/)|youtube-nocookie\.com\/embed\/|youtu\.be\/)([A-Za-z0-9_-]{11})/i;
    const YT_ERRORS = {
        2: 'Link YouTube tidak valid.',
        5: 'Video tidak bisa diputar di pemutar web.',
        100: 'Video tidak ditemukan atau sudah dihapus/privat.',
        101: 'Pemilik video melarang diputar di situs lain. Pilih video lain atau upload MP3.',
        150: 'Pemilik video melarang diputar di situs lain. Pilih video lain atau upload MP3.',
        153: 'YouTube menolak memutar video ini di situs lain. Pilih video lain atau upload MP3.',
    };
    let timer = null, token = 0, player = null, apiPromise = null;

    const show = (state, text) => {
        status.textContent = text;
        status.style.color = state === 'ok' ? '#047857' : state === 'error' ? '#b91c1c' : '#6b5a5c';
        const block = state === 'error' && preset?.value === 'custom';
        input.setCustomValidity(block ? text : '');
    };

    const loadApi = () => apiPromise ??= new Promise((resolve) => {
        if (window.YT?.Player) return resolve();
        const prev = window.onYouTubeIframeAPIReady;
        window.onYouTubeIframeAPIReady = () => { prev?.(); resolve(); };
        const tag = document.createElement('script');
        tag.src = 'https://www.youtube.com/iframe_api';
        document.head.appendChild(tag);
    });

    const checkYoutube = async (id, my) => {
        await loadApi();
        if (my !== token) return;
        let host = document.getElementById('yt-check-host');
        if (!host) {
            host = document.createElement('div');
            host.style.cssText = 'position:fixed;left:0;bottom:0;width:200px;height:200px;opacity:0;pointer-events:none;z-index:-1;overflow:hidden';
            host.innerHTML = '<div id="yt-check"></div>';
            document.body.appendChild(host);
        }
        const done = (ok, msg) => {
            if (my !== token) return;
            clearTimeout(guard);
            try { player.stopVideo(); } catch (e) {}
            show(ok ? 'ok' : 'error', msg);
        };
        const guard = setTimeout(() => done(false, 'Video tidak merespons. Coba link lain atau upload MP3.'), 12000);
        const onState = (e) => { if (e.data === 1) done(true, '✓ Video bisa diputar sebagai musik latar.'); };
        const onError = (e) => done(false, '✗ ' + (YT_ERRORS[e.data] || 'Video tidak bisa diputar (kode ' + e.data + ').'));
        if (player) {
            player.__onState = onState; player.__onError = onError;
            player.mute(); player.loadVideoById(id);
        } else {
            player = new YT.Player('yt-check', {
                width: 200, height: 200, videoId: id,
                playerVars: { autoplay: 1, mute: 1, controls: 0, playsinline: 1 },
                events: {
                    onReady: (e) => { e.target.mute(); e.target.playVideo(); },
                    onStateChange: (e) => player.__onState?.(e),
                    onError: (e) => player.__onError?.(e),
                },
            });
            player.__onState = onState; player.__onError = onError;
        }
    };

    const checkAudio = (url, my) => {
        const audio = new Audio();
        audio.preload = 'metadata';
        audio.onloadedmetadata = () => my === token && show('ok', '✓ File audio bisa diputar.');
        audio.onerror = () => my === token && show('error', '✗ Link audio tidak bisa diputar. Pastikan link langsung ke file MP3.');
        audio.src = url;
    };

    const run = () => {
        const url = input.value.trim();
        const my = ++token;
        if (!url) { show('idle', ''); return; }
        const m = url.match(YT_RE);
        if (m) { show('checking', 'Memeriksa video YouTube…'); checkYoutube(m[1], my); return; }
        if (!/^https?:\/\//i.test(url) && !url.startsWith('/')) { show('error', '✗ Bukan link yang valid.'); return; }
        show('checking', 'Memeriksa file audio…');
        checkAudio(url, my);
    };

    input.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(run, 700); });
    preset?.addEventListener('change', () => { if (preset.value !== 'custom') input.setCustomValidity(''); else run(); });
    if (input.value.trim()) run();
})();
</script>
@endsection
