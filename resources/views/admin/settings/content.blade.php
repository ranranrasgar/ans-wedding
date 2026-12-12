@extends('admin.settings.layout')

@section('settings_title', 'Konten & Halaman Statis')
@section('settings_subtitle', 'Ubah foto hero, logo situs, kata-kata halaman Beranda, Katalog, hingga halaman Syarat & Ketentuan serta Kebijakan Privasi secara mandiri.')

@section('settings_content')
@php
    $input = 'w-full px-4 py-2.5 rounded-lg border border-border-subtle bg-surface-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-[13px]';
    $v = fn (string $k) => old($k, $settings[$k] ?? \App\Support\SiteContent::DEFAULTS[$k] ?? '');
@endphp
@include('admin._flash')

<form method="POST" action="{{ route('admin.settings.content.update') }}" enctype="multipart/form-data"
      x-data="{ tab: 'beranda' }" class="space-y-6">
    @csrf @method('PUT')

    <!-- Tab Navigasi Seksi -->
    <div class="flex flex-wrap gap-2 bg-surface-white border border-border-subtle rounded-2xl p-2 shadow-sm">
        @foreach([
            'beranda' => ['home', 'Beranda & Foto Hero'],
            'carakerja' => ['checklist', 'Cara Kerja & Ajakan (CTA)'],
            'katalog' => ['storefront', 'Halaman Katalog & Menu'],
            'legal' => ['gavel', 'Syarat, Privasi & Footer'],
        ] as $tKey => [$tIcon, $tLabel])
        <button type="button" @click="tab = '{{ $tKey }}'"
                class="flex items-center gap-1.5 px-4 py-2 rounded-xl text-[12px] font-semibold transition-colors cursor-pointer"
                :class="tab === '{{ $tKey }}' ? 'bg-[#6F1D33] text-white shadow-sm' : 'text-on-surface-variant hover:bg-surface-variant'">
            <span class="material-symbols-outlined text-[17px]">{{ $tIcon }}</span>
            <span>{{ $tLabel }}</span>
        </button>
        @endforeach
    </div>

    <!-- 1. BERANDA & GAMBAR -->
    <div x-show="tab === 'beranda'" class="bg-surface-white border border-border-subtle rounded-[16px] shadow-sm p-6 md:p-8 space-y-6">
        <div class="border-b border-border-subtle pb-3">
            <h3 class="font-['Playfair_Display'] text-[20px] font-bold text-[#470519]">Gambar Utama (Hero &amp; Logo) &amp; Teks Beranda</h3>
            <p class="text-[12px] text-on-surface-variant mt-0.5">Unggah gambar berkualitas tinggi agar tampilan di layar laptop maupun HP tetap tajam dan bebas pecah.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-4 rounded-xl bg-surface border border-border-subtle space-y-3">
                <label for="site_hero_image" class="block text-[12px] font-semibold text-on-surface">Foto Hero Beranda (Samping "Rencanakan Pernikahan Impianmu")</label>
                <img src="{{ ($settings['site_hero_image'] ?? null) ?: asset('images/hero-wedding.jpg') }}" alt="Hero Saat Ini"
                     class="h-44 w-36 object-cover object-top rounded-lg border border-border-subtle bg-surface-white">
                @if(!empty($settings['site_hero_image']))
                <label class="inline-flex items-center gap-2 text-[12px] text-rose-700 cursor-pointer">
                    <input type="checkbox" name="reset_hero_image" value="1" class="rounded border-border-subtle text-rose-600">
                    <span>Hapus foto hero custom (kembali ke bawaan)</span>
                </label>
                @endif
                <input id="site_hero_image" type="file" name="site_hero_image" accept="image/*" class="text-[13px] w-full">
                <p class="text-[11px] text-on-surface-variant">Disarankan resolusi HD (minimal lebar <strong>900–1600 px</strong>, rasio portrait 4:5). Otomatis tersimpan di Cloudflare R2.</p>
                @error('site_hero_image')<p class="text-error text-[12px]">{{ $message }}</p>@enderror
            </div>

            <div class="p-4 rounded-xl bg-surface border border-border-subtle space-y-3">
                <label for="site_logo_url" class="block text-[12px] font-semibold text-on-surface">Logo Header &amp; Footer Situs</label>
                <img src="{{ ($settings['site_logo_url'] ?? null) ?: asset('logo.png') }}" alt="Logo Saat Ini"
                     class="h-16 max-w-[180px] object-contain rounded-lg border border-border-subtle bg-white p-2">
                @if(!empty($settings['site_logo_url']))
                <label class="inline-flex items-center gap-2 text-[12px] text-rose-700 cursor-pointer">
                    <input type="checkbox" name="reset_logo" value="1" class="rounded border-border-subtle text-rose-600">
                    <span>Hapus logo custom (kembali ke logo bawaan)</span>
                </label>
                @endif
                <input id="site_logo_url" type="file" name="site_logo_url" accept="image/*" class="text-[13px] w-full">
                <p class="text-[11px] text-on-surface-variant">Disarankan PNG transparan. Otomatis digunakan di navbar, footer, dan kop PDF.</p>
                @error('site_logo_url')<p class="text-error text-[12px]">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
            <div class="md:col-span-2">
                <label for="home_hero_title" class="block text-[12px] font-semibold mb-1.5">Judul Utama Hero</label>
                <input id="home_hero_title" name="home_hero_title" value="{{ $v('home_hero_title') }}" class="{{ $input }}">
            </div>
            <div class="md:col-span-2">
                <label for="home_hero_subtitle" class="block text-[12px] font-semibold mb-1.5">Subjudul Hero</label>
                <textarea id="home_hero_subtitle" name="home_hero_subtitle" rows="2" class="{{ $input }}">{{ $v('home_hero_subtitle') }}</textarea>
            </div>
            <div>
                <label for="home_hero_cta_primary" class="block text-[12px] font-semibold mb-1.5">Teks Tombol Utama Hero</label>
                <input id="home_hero_cta_primary" name="home_hero_cta_primary" value="{{ $v('home_hero_cta_primary') }}" class="{{ $input }}">
            </div>
            <div>
                <label for="home_hero_cta_secondary" class="block text-[12px] font-semibold mb-1.5">Teks Tombol Kedua Hero</label>
                <input id="home_hero_cta_secondary" name="home_hero_cta_secondary" value="{{ $v('home_hero_cta_secondary') }}" class="{{ $input }}">
            </div>
            <div>
                <label for="home_hero_badge_title" class="block text-[12px] font-semibold mb-1.5">Judul Kartu Melayang di Foto Hero</label>
                <input id="home_hero_badge_title" name="home_hero_badge_title" value="{{ $v('home_hero_badge_title') }}" class="{{ $input }}">
            </div>
            <div>
                <label for="home_hero_badge_text" class="block text-[12px] font-semibold mb-1.5">Deskripsi Kartu Melayang di Foto Hero</label>
                <input id="home_hero_badge_text" name="home_hero_badge_text" value="{{ $v('home_hero_badge_text') }}" class="{{ $input }}">
            </div>
        </div>

        <div class="pt-4 border-t border-border-subtle space-y-4">
            <h4 class="font-semibold text-[14px] text-[#470519]">Judul &amp; Keterangan Seksi di Beranda</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="home_packages_title" class="block text-[12px] font-semibold mb-1">Judul Seksi Paket Pilihan</label>
                    <input id="home_packages_title" name="home_packages_title" value="{{ $v('home_packages_title') }}" class="{{ $input }}">
                    <textarea name="home_packages_subtitle" rows="2" class="{{ $input }} mt-2" placeholder="Deskripsi seksi...">{{ $v('home_packages_subtitle') }}</textarea>
                </div>
                <div>
                    <label for="home_categories_title" class="block text-[12px] font-semibold mb-1">Judul Seksi Kategori Layanan</label>
                    <input id="home_categories_title" name="home_categories_title" value="{{ $v('home_categories_title') }}" class="{{ $input }}">
                    <textarea name="home_categories_subtitle" rows="2" class="{{ $input }} mt-2" placeholder="Deskripsi seksi...">{{ $v('home_categories_subtitle') }}</textarea>
                </div>
                <div>
                    <label for="home_vendors_title" class="block text-[12px] font-semibold mb-1">Judul Seksi Vendor Pilihan</label>
                    <input id="home_vendors_title" name="home_vendors_title" value="{{ $v('home_vendors_title') }}" class="{{ $input }}">
                    <textarea name="home_vendors_subtitle" rows="2" class="{{ $input }} mt-2" placeholder="Deskripsi seksi...">{{ $v('home_vendors_subtitle') }}</textarea>
                </div>
                <div>
                    <label for="home_portfolios_title" class="block text-[12px] font-semibold mb-1">Judul Seksi Portofolio Nyata</label>
                    <input id="home_portfolios_title" name="home_portfolios_title" value="{{ $v('home_portfolios_title') }}" class="{{ $input }}">
                    <textarea name="home_portfolios_subtitle" rows="2" class="{{ $input }} mt-2" placeholder="Deskripsi seksi...">{{ $v('home_portfolios_subtitle') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. CARA KERJA & CTA -->
    <div x-show="tab === 'carakerja'" x-cloak class="bg-surface-white border border-border-subtle rounded-[16px] shadow-sm p-6 md:p-8 space-y-6">
        <div class="border-b border-border-subtle pb-3">
            <h3 class="font-['Playfair_Display'] text-[20px] font-bold text-[#470519]">Cara Kerja &amp; Ajakan (CTA) Beranda</h3>
            <p class="text-[12px] text-on-surface-variant mt-0.5">Anda dapat menyisipkan <code>:site_name</code> untuk menampilkan nama situs secara otomatis.</p>
        </div>

        <div>
            <label for="home_how_title" class="block text-[12px] font-semibold mb-1.5">Judul Seksi Cara Kerja</label>
            <input id="home_how_title" name="home_how_title" value="{{ $v('home_how_title') }}" class="{{ $input }}">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach([1, 2, 3, 4] as $stepNum)
            <div class="p-4 rounded-xl bg-surface border border-border-subtle space-y-2">
                <span class="text-[11px] font-bold text-[#6F1D33] uppercase">Langkah 0{{ $stepNum }}</span>
                <input name="home_step_{{ $stepNum }}_title" value="{{ $v('home_step_' . $stepNum . '_title') }}" placeholder="Judul langkah" class="{{ $input }}">
                <input name="home_step_{{ $stepNum }}_desc" value="{{ $v('home_step_' . $stepNum . '_desc') }}" placeholder="Penjelasan singkat" class="{{ $input }}">
            </div>
            @endforeach
        </div>

        <div class="pt-4 border-t border-border-subtle space-y-4">
            <h4 class="font-semibold text-[14px] text-[#470519]">Blok Ajakan Bawah (Call To Action)</h4>
            <div>
                <label for="home_cta_title" class="block text-[12px] font-semibold mb-1">Judul Ajakan</label>
                <input id="home_cta_title" name="home_cta_title" value="{{ $v('home_cta_title') }}" class="{{ $input }}">
            </div>
            <div>
                <label for="home_cta_subtitle" class="block text-[12px] font-semibold mb-1">Subjudul Ajakan</label>
                <textarea id="home_cta_subtitle" name="home_cta_subtitle" rows="2" class="{{ $input }}">{{ $v('home_cta_subtitle') }}</textarea>
            </div>
            <div>
                <label for="home_cta_button" class="block text-[12px] font-semibold mb-1">Teks Tombol CTA</label>
                <input id="home_cta_button" name="home_cta_button" value="{{ $v('home_cta_button') }}" class="{{ $input }}">
            </div>
        </div>
    </div>

    <!-- 3. HALAMAN KATALOG -->
    <div x-show="tab === 'katalog'" x-cloak class="bg-surface-white border border-border-subtle rounded-[16px] shadow-sm p-6 md:p-8 space-y-6">
        <div class="border-b border-border-subtle pb-3">
            <h3 class="font-['Playfair_Display'] text-[20px] font-bold text-[#470519]">Judul Halaman Katalog &amp; Navbar</h3>
            <p class="text-[12px] text-on-surface-variant mt-0.5">Placeholder yang didukung: <code>:total</code> (jumlah item), <code>:site_name</code> (nama situs).</p>
        </div>

        <div>
            <label for="nav_cta_text" class="block text-[12px] font-semibold mb-1">Teks Tombol Kanan Navbar</label>
            <input id="nav_cta_text" name="nav_cta_text" value="{{ $v('nav_cta_text') }}" class="{{ $input }}">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
            <div class="p-4 rounded-xl bg-surface border border-border-subtle space-y-2">
                <h4 class="font-semibold text-[13px] text-[#470519]">Halaman Paket (/paket)</h4>
                <input name="packages_page_title" value="{{ $v('packages_page_title') }}" placeholder="Judul halaman" class="{{ $input }}">
                <textarea name="packages_page_subtitle" rows="2" class="{{ $input }}">{{ $v('packages_page_subtitle') }}</textarea>
            </div>
            <div class="p-4 rounded-xl bg-surface border border-border-subtle space-y-2">
                <h4 class="font-semibold text-[13px] text-[#470519]">Halaman Vendor (/vendor)</h4>
                <input name="vendors_page_title" value="{{ $v('vendors_page_title') }}" placeholder="Judul halaman" class="{{ $input }}">
                <textarea name="vendors_page_subtitle" rows="2" class="{{ $input }}">{{ $v('vendors_page_subtitle') }}</textarea>
            </div>
            <div class="p-4 rounded-xl bg-surface border border-border-subtle space-y-2">
                <h4 class="font-semibold text-[13px] text-[#470519]">Halaman Portofolio (/portofolio)</h4>
                <input name="portfolio_page_kicker" value="{{ $v('portfolio_page_kicker') }}" placeholder="Label kecil di atas judul" class="{{ $input }}">
                <input name="portfolio_page_title" value="{{ $v('portfolio_page_title') }}" placeholder="Judul halaman" class="{{ $input }}">
                <textarea name="portfolio_page_subtitle" rows="2" class="{{ $input }}">{{ $v('portfolio_page_subtitle') }}</textarea>
            </div>
            <div class="p-4 rounded-xl bg-surface border border-border-subtle space-y-2">
                <h4 class="font-semibold text-[13px] text-[#470519]">Halaman Inspirasi (/inspirasi)</h4>
                <input name="inspiration_page_title" value="{{ $v('inspiration_page_title') }}" placeholder="Judul halaman" class="{{ $input }}">
                <textarea name="inspiration_page_subtitle" rows="3" class="{{ $input }}">{{ $v('inspiration_page_subtitle') }}</textarea>
            </div>
        </div>
    </div>

    <!-- 4. HALAMAN STATIS LEGAL & FOOTER -->
    <div x-show="tab === 'legal'" x-cloak class="bg-surface-white border border-border-subtle rounded-[16px] shadow-sm p-6 md:p-8 space-y-6">
        <div class="border-b border-border-subtle pb-3">
            <h3 class="font-['Playfair_Display'] text-[20px] font-bold text-[#470519]">Halaman Statis Legal &amp; Footer</h3>
            <p class="text-[12px] text-on-surface-variant mt-0.5">Gunakan awalan <code>## Judul Bab</code> untuk subjudul, <code>- poin</code> untuk daftar butir, <code>**teks**</code> untuk cetak tebal, serta <code>:site_name</code> / <code>:dp_percent</code> / <code>:year</code>.</p>
        </div>

        <div>
            <label for="footer_copyright" class="block text-[12px] font-semibold mb-1">Teks Hak Cipta Footer</label>
            <input id="footer_copyright" name="footer_copyright" value="{{ $v('footer_copyright') }}" class="{{ $input }}">
        </div>

        <div class="pt-3 border-t border-border-subtle space-y-3">
            <h4 class="font-semibold text-[15px] text-[#470519]">Syarat &amp; Ketentuan (/syarat-ketentuan)</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="legal_terms_title" class="block text-[12px] font-semibold mb-1">Judul Halaman</label>
                    <input id="legal_terms_title" name="legal_terms_title" value="{{ $v('legal_terms_title') }}" class="{{ $input }}">
                </div>
                <div>
                    <label for="legal_terms_updated" class="block text-[12px] font-semibold mb-1">Keterangan Tanggal Pembaruan</label>
                    <input id="legal_terms_updated" name="legal_terms_updated" value="{{ $v('legal_terms_updated') }}" class="{{ $input }}">
                </div>
            </div>
            <div>
                <label for="legal_terms_intro" class="block text-[12px] font-semibold mb-1">Paragraf Pembuka</label>
                <textarea id="legal_terms_intro" name="legal_terms_intro" rows="2" class="{{ $input }}">{{ $v('legal_terms_intro') }}</textarea>
            </div>
            <div>
                <label for="legal_terms_body" class="block text-[12px] font-semibold mb-1">Isi Lengkap Syarat &amp; Ketentuan</label>
                <textarea id="legal_terms_body" name="legal_terms_body" rows="10" class="{{ $input }} font-mono text-[12px]">{{ $v('legal_terms_body') }}</textarea>
            </div>
        </div>

        <div class="pt-4 border-t border-border-subtle space-y-3">
            <h4 class="font-semibold text-[15px] text-[#470519]">Kebijakan Privasi (/kebijakan-privasi)</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="legal_privacy_title" class="block text-[12px] font-semibold mb-1">Judul Halaman</label>
                    <input id="legal_privacy_title" name="legal_privacy_title" value="{{ $v('legal_privacy_title') }}" class="{{ $input }}">
                </div>
                <div>
                    <label for="legal_privacy_updated" class="block text-[12px] font-semibold mb-1">Keterangan Tanggal Pembaruan</label>
                    <input id="legal_privacy_updated" name="legal_privacy_updated" value="{{ $v('legal_privacy_updated') }}" class="{{ $input }}">
                </div>
            </div>
            <div>
                <label for="legal_privacy_intro" class="block text-[12px] font-semibold mb-1">Paragraf Pembuka</label>
                <textarea id="legal_privacy_intro" name="legal_privacy_intro" rows="2" class="{{ $input }}">{{ $v('legal_privacy_intro') }}</textarea>
            </div>
            <div>
                <label for="legal_privacy_body" class="block text-[12px] font-semibold mb-1">Isi Lengkap Kebijakan Privasi</label>
                <textarea id="legal_privacy_body" name="legal_privacy_body" rows="10" class="{{ $input }} font-mono text-[12px]">{{ $v('legal_privacy_body') }}</textarea>
            </div>
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="px-6 py-3 bg-[#470519] text-white rounded-md font-label-md text-[13px] font-semibold hover:bg-[#6F1D33] transition-colors shadow-sm">
            Simpan Konten &amp; Gambar
        </button>
    </div>
</form>
@endsection
