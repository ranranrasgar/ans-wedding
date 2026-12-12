<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Profil Vendor - {{ $vendor->name }}</title>
    <style>
        @page {
            margin: 18mm 15mm 18mm 15mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10.5px;
            line-height: 1.5;
            color: #1F1B1C;
            background: #FFFFFF;
            margin: 0;
            padding: 0;
        }
        .serif {
            font-family: 'DejaVu Serif', serif;
        }
        .header-band {
            background-color: #470519;
            color: #FFFFFF;
            padding: 18px 22px;
            border-bottom: 4px solid #C89D47;
            margin-bottom: 18px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td {
            vertical-align: middle;
        }
        .logo-pill {
            display: inline-block;
            background: #FFF8F8;
            padding: 6px 12px;
            border-radius: 6px;
        }
        .logo-pill img {
            height: 28px;
            width: auto;
        }
        .doc-meta {
            text-align: right;
            font-size: 9px;
            color: #FDDEAF;
        }
        .doc-meta strong {
            display: block;
            font-size: 11px;
            color: #FFFFFF;
            letter-spacing: 1.4px;
            margin-bottom: 3px;
        }
        .hero-box {
            background-color: #FFF8F8;
            border: 1px solid #E9E0E1;
            border-left: 5px solid #6F1D33;
            border-radius: 6px;
            padding: 16px 18px;
            margin-bottom: 16px;
            page-break-inside: avoid;
        }
        .hero-table {
            width: 100%;
            border-collapse: collapse;
        }
        .hero-table td {
            vertical-align: top;
        }
        .vendor-title {
            font-family: 'DejaVu Serif', serif;
            font-size: 21px;
            font-weight: bold;
            color: #470519;
            margin: 0 0 4px 0;
            line-height: 1.2;
        }
        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-right: 4px;
        }
        .badge-verified {
            background-color: #E3F1E6;
            color: #1E5B2D;
            border: 1px solid #B7DEC1;
        }
        .badge-cat {
            background-color: #F5ECED;
            color: #6F1D33;
            border: 1px solid #E9E0E1;
        }
        .cover-thumb {
            width: 155px;
            height: 112px;
            object-fit: cover;
            border-radius: 6px;
            border: 2px solid #E0C295;
        }
        .monogram-box {
            width: 130px;
            height: 96px;
            background-color: #470519;
            color: #FDDEAF;
            border-radius: 6px;
            text-align: center;
            line-height: 96px;
            font-family: 'DejaVu Serif', serif;
            font-size: 30px;
            font-weight: bold;
            border: 2px solid #C89D47;
            margin-left: auto;
        }
        .kpi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 0 -8px 18px -8px;
        }
        .kpi-cell {
            width: 25%;
            background-color: #FBF6F0;
            border: 1px solid #E9E0E1;
            border-radius: 6px;
            padding: 10px 12px;
            text-align: center;
        }
        .kpi-label {
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #544244;
            margin-bottom: 3px;
        }
        .kpi-value {
            font-family: 'DejaVu Serif', serif;
            font-size: 14px;
            font-weight: bold;
            color: #470519;
        }
        .section-heading {
            font-family: 'DejaVu Serif', serif;
            font-size: 14px;
            font-weight: bold;
            color: #470519;
            border-bottom: 2px solid #E9E0E1;
            padding-bottom: 5px;
            margin: 18px 0 10px 0;
        }
        .section-heading span {
            color: #8A6B3F;
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            font-weight: normal;
            margin-left: 6px;
        }
        .pkg-card {
            border: 1px solid #E9E0E1;
            border-radius: 6px;
            padding: 12px 14px;
            margin-bottom: 10px;
            background: #FFFFFF;
            page-break-inside: avoid;
        }
        .pkg-header {
            width: 100%;
            border-collapse: collapse;
        }
        .pkg-name {
            font-family: 'DejaVu Serif', serif;
            font-size: 12.5px;
            font-weight: bold;
            color: #470519;
        }
        .pkg-price {
            text-align: right;
            font-size: 13px;
            font-weight: bold;
            color: #6F1D33;
            white-space: nowrap;
        }
        .pkg-strike {
            font-size: 9.5px;
            color: #877274;
            text-decoration: line-through;
            display: block;
            font-weight: normal;
        }
        .pkg-items {
            margin: 6px 0 0 0;
            padding-left: 16px;
            color: #544244;
            font-size: 9.5px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .data-table th {
            background-color: #470519;
            color: #FDDEAF;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 8px 9px;
            text-align: left;
        }
        .data-table td {
            padding: 8px 9px;
            border-bottom: 1px solid #E9E0E1;
            font-size: 9.8px;
            vertical-align: top;
        }
        .data-table tr:nth-child(even) td {
            background-color: #FFFDFD;
        }
        .text-right {
            text-align: right !important;
        }
        .review-card {
            background-color: #FFF8F8;
            border: 1px solid #E9E0E1;
            border-radius: 6px;
            padding: 10px 12px;
            margin-bottom: 8px;
            page-break-inside: avoid;
        }
        .concierge-footer {
            margin-top: 20px;
            background-color: #470519;
            color: #FFFFFF;
            border-radius: 6px;
            padding: 14px 18px;
            page-break-inside: avoid;
        }
        .concierge-footer h4 {
            font-family: 'DejaVu Serif', serif;
            font-size: 13px;
            color: #FDDEAF;
            margin: 0 0 5px 0;
        }
        .concierge-footer p {
            margin: 2px 0;
            font-size: 9.5px;
            color: #F5ECED;
        }
        .muted {
            color: #544244;
        }
        .page-note {
            margin-top: 12px;
            font-size: 8.5px;
            color: #877274;
            text-align: center;
        }
    </style>
</head>
<body>
@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $minServicePrice = $vendor->services->min('price');
    $minPackagePrice = $vendor->packages->min('base_price');
    $startingPrices = collect([$minServicePrice, $minPackagePrice])->filter(fn ($v) => $v !== null);
    $startingPrice = $startingPrices->isNotEmpty() ? $startingPrices->min() : null;
    $priceTypeLabels = ['fixed' => 'Harga Tetap', 'starting_from' => 'Mulai Dari', 'hourly' => 'Per Jam'];
    $monogram = strtoupper(mb_substr($vendor->name, 0, 2));
@endphp

<!-- Executive Header -->
<div class="header-band">
    <table class="header-table">
        <tr>
            <td style="width: 55%;">
                @if($siteLogoData)
                    <span class="logo-pill"><img src="{{ $siteLogoData }}" alt="{{ $site['site_name'] }}"></span>
                @else
                    <div class="serif" style="font-size: 18px; font-weight: bold;">{{ $site['site_name'] }}</div>
                @endif
                <div style="font-size: 9px; color: #FDDEAF; margin-top: 4px;">{{ $site['site_tagline'] }}</div>
            </td>
            <td class="doc-meta" style="width: 45%;">
                <strong>CURATED VENDOR DOSSIER</strong>
                <span>Ref: {{ $documentRef }}</span><br>
                <span>Tanggal Terbit: {{ $generatedAt->translatedFormat('d F Y') }}</span>
            </td>
        </tr>
    </table>
</div>

<!-- Vendor Hero Identity -->
<div class="hero-box">
    <table class="hero-table">
        <tr>
            <td style="width: 72%; padding-right: 16px;">
                <div style="margin-bottom: 6px;">
                    @if($vendor->verification_status === 'verified')
                        <span class="badge badge-verified">★ Mitra Terverifikasi</span>
                    @endif
                    @foreach($categories as $cat)
                        <span class="badge badge-cat">{{ $cat }}</span>
                    @endforeach
                </div>

                <h1 class="vendor-title">{{ $vendor->name }}</h1>
                <p style="margin: 0 0 8px 0; font-size: 10px; color: #544244;">
                    {{ $vendor->city ?: 'Indonesia' }}{{ $vendor->province ? ', ' . $vendor->province : '' }}
                    @if($vendor->address) &bull; {{ $vendor->address }}@endif
                </p>

                <p style="margin: 0 0 10px 0; font-size: 10px; color: #1F1B1C; line-height: 1.55;">
                    {{ $vendor->description ?: 'Mitra vendor pernikahan terkurasi yang menghadirkan layanan profesional dengan standar kualitas tinggi untuk mewujudkan hari bahagia Anda.' }}
                </p>

                <table style="width: 100%; border-collapse: collapse; font-size: 9.2px; color: #544244;">
                    <tr>
                        <td style="padding: 2px 10px 2px 0;"><strong>Katalog Publik:</strong> {{ url('/vendor/' . $vendor->slug) }}</td>
                        @if($vendor->website_url)
                        <td style="padding: 2px 0;"><strong>Website:</strong> {{ $vendor->website_url }}</td>
                        @endif
                    </tr>
                    @if($vendor->phone || $vendor->email)
                    <tr>
                        @if($vendor->phone)<td style="padding: 2px 10px 2px 0;"><strong>Kontak Vendor:</strong> {{ $vendor->phone }}</td>@endif
                        @if($vendor->email)<td style="padding: 2px 0;"><strong>Email:</strong> {{ $vendor->email }}</td>@endif
                    </tr>
                    @endif
                </table>
            </td>
            <td style="width: 28%; text-align: right;">
                @if($coverData)
                    <img src="{{ $coverData }}" alt="{{ $vendor->name }}" class="cover-thumb">
                @elseif($logoData)
                    <img src="{{ $logoData }}" alt="{{ $vendor->name }}" class="cover-thumb">
                @else
                    <div class="monogram-box">{{ $monogram }}</div>
                @endif
            </td>
        </tr>
    </table>
</div>

<!-- Highlight Metrics -->
<table class="kpi-table">
    <tr>
        <td class="kpi-cell">
            <div class="kpi-label">Paket Resmi</div>
            <div class="kpi-value">{{ $vendor->packages->count() }} Paket</div>
        </td>
        <td class="kpi-cell">
            <div class="kpi-label">Layanan Satuan</div>
            <div class="kpi-value">{{ $vendor->services->count() }} Layanan</div>
        </td>
        <td class="kpi-cell">
            <div class="kpi-label">Investasi Mulai</div>
            <div class="kpi-value">{{ $startingPrice ? $rp($startingPrice) : 'Custom Quote' }}</div>
        </td>
        <td class="kpi-cell">
            <div class="kpi-label">Penilaian Klien</div>
            <div class="kpi-value">★ {{ $reviewCount > 0 ? number_format($reviewAverage, 1) . ' (' . $reviewCount . ')' : 'Partner Baru' }}</div>
        </td>
    </tr>
</table>

<!-- Daftar Paket Bundel -->
@if($vendor->packages->isNotEmpty())
    <h2 class="section-heading">Pilihan Paket Pernikahan <span>({{ $vendor->packages->count() }} Paket Aktif)</span></h2>
    @foreach($vendor->packages as $pkg)
    <div class="pkg-card">
        <table class="pkg-header">
            <tr>
                <td style="width: 72%; vertical-align: top;">
                    <div class="pkg-name">{{ $loop->iteration }}. {{ $pkg->name }}</div>
                    <div style="font-size: 9px; color: #715B35; margin-top: 2px;">
                        {{ $pkg->category?->name ?? 'Complete Wedding' }}
                        @if($pkg->wedding_style) &bull; Konsep {{ $pkg->wedding_style }} @endif
                        @if($pkg->guest_capacity) &bull; Kapasitas s.d. {{ $pkg->guest_capacity }} tamu @endif
                        @if($pkg->duration_days) &bull; {{ $pkg->duration_days }} hari @endif
                    </div>
                </td>
                <td class="pkg-price" style="width: 28%; vertical-align: top;">
                    @if($pkg->original_price && $pkg->original_price > $pkg->base_price)
                    <span class="pkg-strike">{{ $rp($pkg->original_price) }}</span>
                    @endif
                    {{ $rp($pkg->base_price) }}
                </td>
            </tr>
        </table>
        @if($pkg->short_description || $pkg->description)
        <p style="margin: 6px 0 0 0; font-size: 9.5px; color: #1F1B1C;">{{ $pkg->short_description ?: \Illuminate\Support\Str::limit($pkg->description, 220) }}</p>
        @endif
        @if($pkg->items->isNotEmpty())
        <ul class="pkg-items">
            @foreach($pkg->items as $item)
            <li>
                {{ $item->service?->name ?? 'Item Layanan' }}
                @if($item->quantity > 1) (&times;{{ $item->quantity }})@endif
                @if($item->notes) — {{ $item->notes }}@endif
            </li>
            @endforeach
        </ul>
        @endif
    </div>
    @endforeach
@endif

<!-- Tabel Pricelist Layanan Satuan -->
@if($vendor->services->isNotEmpty())
    <h2 class="section-heading">Daftar Layanan &amp; Pricelist <span>({{ $vendor->services->count() }} Item Aktif)</span></h2>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 6%;">No.</th>
                <th style="width: 17%;">Kategori</th>
                <th style="width: 42%;">Nama Layanan &amp; Keterangan</th>
                <th style="width: 16%;">Tipe / Satuan</th>
                <th style="width: 19%;" class="text-right">Harga (IDR)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($vendor->services as $service)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><strong>{{ $service->category?->name ?? 'Umum' }}</strong></td>
                <td>
                    <strong>{{ $service->name }}</strong>
                    @if($service->short_description)
                    <div class="muted" style="font-size: 8.8px; margin-top: 2px;">{{ $service->short_description }}</div>
                    @endif
                </td>
                <td>
                    {{ $priceTypeLabels[$service->price_type] ?? $service->price_type }}
                    @if($service->unit)<div class="muted" style="font-size: 8.5px;">per {{ $service->unit }}</div>@endif
                </td>
                <td class="text-right" style="font-weight: bold; color: #470519; white-space: nowrap;">
                    {{ $rp($service->price) }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endif

<!-- Portofolio Acara -->
@if($vendor->portfolios->isNotEmpty())
    <h2 class="section-heading">Rekam Jejak &amp; Portofolio Acara</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 6%;">No.</th>
                <th style="width: 34%;">Acara / Judul</th>
                <th style="width: 24%;">Pasangan</th>
                <th style="width: 22%;">Lokasi</th>
                <th style="width: 14%;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($vendor->portfolios as $pf)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><strong>{{ $pf->title }}</strong>@if($pf->wedding_style)<div class="muted" style="font-size: 8.5px;">{{ $pf->wedding_style }}</div>@endif</td>
                <td>{{ $pf->couple_name ?? '-' }}</td>
                <td>{{ $pf->location ?? '-' }}</td>
                <td>{{ $pf->wedding_date ? \Illuminate\Support\Carbon::parse($pf->wedding_date)->translatedFormat('d M Y') : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endif

<!-- Ulasan Terverifikasi -->
@if($reviews->isNotEmpty())
    <h2 class="section-heading">Ulasan Klien Terverifikasi</h2>
    @foreach($reviews as $rev)
    <div class="review-card">
        <div style="font-size: 9px; color: #8A6B3F; font-weight: bold; margin-bottom: 3px;">
            {{ str_repeat('★', (int) $rev->rating) }}{{ str_repeat('☆', 5 - (int) $rev->rating) }}
            <span style="color: #544244; font-weight: normal; margin-left: 6px;">
                {{ $rev->user?->full_name ?? 'Klien Ans Wedding' }} &bull; {{ $rev->created_at->translatedFormat('d M Y') }}
            </span>
        </div>
        <div style="font-size: 9.6px; color: #1F1B1C;">"{{ $rev->comment ?: 'Pelayanan sangat memuaskan dan profesional.' }}"</div>
    </div>
    @endforeach
@endif

<!-- Concierge CTA Footer -->
<div class="concierge-footer">
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="width: 68%; vertical-align: middle;">
                <h4>Konsultasi &amp; Pemesanan Resmi melalui {{ $site['site_name'] }}</h4>
                <p>Cek ketersediaan tanggal, minta penawaran custom, dan lakukan pembayaran aman (DP 30% / Pelunasan) terlindungi oleh platform {{ $site['site_name'] }}.</p>
                <p style="margin-top: 5px; color: #FDDEAF;">Link Profil Online: {{ url('/vendor/' . $vendor->slug) }}</p>
            </td>
            <td style="width: 32%; vertical-align: middle; text-align: right; font-size: 9.2px;">
                @if($site['contact_phone'])<div><strong>WhatsApp Concierge:</strong><br>{{ $site['contact_phone'] }}</div>@endif
                @if($site['contact_email'])<div style="margin-top: 4px;"><strong>Email:</strong><br>{{ $site['contact_email'] }}</div>@endif
            </td>
        </tr>
    </table>
</div>

<div class="page-note">
    Dokumen ini diterbitkan resmi oleh {{ $site['site_name'] }} pada {{ $generatedAt->translatedFormat('d F Y H:i') }} WIB ({{ $documentRef }}). Harga &amp; paket sewaktu-waktu dapat menyesuaikan tanggal serta kebutuhan spesifik acara.
</div>

</body>
</html>
