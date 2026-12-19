"""
Ubah 50 desain undangan "Kala" (ekspor Stitch, folder docs/stitch_modern_digital_invitation_templates)
menjadi layout Blade yang memakai data undangan sungguhan.

Keluaran:
  resources/views/undangan/layouts/kala/<slug>.blade.php   satu layout per desain
  public/invitation-templates/kala/<slug>/<n>.webp         foto contoh (dikompres)
  public/invitation-templates/kala/kala.css                CSS Tailwind hasil kompilasi (dibatasi .kala)
  app/Support/KalaTemplates.php                            daftar template (tier "pro")

Jalankan dari root project:  python tools/kala/convert.py
"""
import html
import json
import os
import re
import subprocess
import sys
from pathlib import Path

from PIL import Image

ROOT = Path(__file__).resolve().parents[2]
SRC = ROOT / 'docs/stitch_modern_digital_invitation_templates/stitch_modern_digital_invitation_templates'
VIEWS = ROOT / 'resources/views/undangan/layouts/kala'
PUB = ROOT / 'public/invitation-templates/kala'
PHP_OUT = ROOT / 'app/Support/KalaTemplates.php'

MONTHS = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']
MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des']
DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']
ABBR = {'JKT': 'Jakarta', 'YK': 'Yogyakarta', 'SOLO': 'Surakarta', 'JOGJA': 'Yogyakarta'}
GENERIC_WORDS = {'JL', 'NO', 'THE', 'JALAN', 'RAYA', 'DAN', 'DI', 'TIMUR', 'BARAT', 'UTARA', 'SELATAN', 'PUSAT', 'TENGAH',
                 'HALL', 'DECK', 'HOUSE', 'VILLA', 'STUDIO', 'GALLERY', 'GARDEN', 'ROOM'}


# ---------------------------------------------------------------- pembantu HTML
def element_end(s, start):
    """Indeks akhir elemen yang tag pembukanya mulai di `start` (penghitungan kedalaman tag sejenis)."""
    tag = re.match(r'<([a-zA-Z0-9]+)', s[start:]).group(1)
    depth = 0
    for m in re.finditer(r'<(/?)%s\b[^>]*?(/?)>' % tag, s[start:]):
        if m.group(2):
            continue
        depth += -1 if m.group(1) else 1
        if depth == 0:
            return start + m.end()
    raise ValueError('elemen tidak tertutup: ' + tag)


def enclosing(s, pos, tags=('section', 'article', 'div', 'header', 'aside', 'footer')):
    """Elemen terdekat (start, end) yang membungkus posisi `pos`."""
    best = None
    for m in re.finditer(r'<(%s)\b' % '|'.join(tags), s[:pos]):
        st = m.start()
        try:
            en = element_end(s, st)
        except ValueError:
            continue
        if en > pos and (best is None or st > best[0]):
            best = (st, en)
    return best


def enclosing_tag(s, pos, tag):
    return enclosing(s, pos, (tag,))


def attr(tag_html, name):
    m = re.search(r'\s%s="([^"]*)"' % name, tag_html)
    return m.group(1) if m else ''


def esc_php(v):
    return v.replace('\\', '\\\\').replace("'", "\\'")


# ---------------------------------------------------------------- substitusi teks
class Ctx:
    def __init__(self, groom, bride, date, addr):
        self.groom, self.bride, self.date = groom, bride, date
        parts = [p.strip() for p in addr.split(',')]
        self.venue = parts[0]
        self.address = ', '.join(parts[1:])
        words = set()
        for p in parts[1:]:
            for w in re.findall(r'[A-Za-z]+', p):
                if len(w) > 2 and w.upper() not in GENERIC_WORDS:
                    words.add(w)
        for w in re.findall(r'[A-Za-z]+', parts[0]):
            if len(w) > 3 and w.upper() not in GENERIC_WORDS and w[0].isupper():
                words.add(w)
        self.city_words = words
        self.times = []
        self.opening_used = False


def date_patterns(d):
    """Daftar (regex, ekspresi Blade) untuk semua format tanggal yang dipakai desain."""
    y, mo, da = d
    import datetime
    dt = datetime.date(y, mo, da)
    day = DAYS[dt.weekday()]
    full, short = MONTHS[mo - 1], MONTHS_SHORT[mo - 1]
    eng_short = dt.strftime('%b')
    pats = []
    dn = r'0?%d' % da
    # Sabtu, 14 Juni 2027 / SABTU, 12 DESEMBER 2027
    pats.append((r'(?i)(?:%s),\s*%s\s+%s\s+%d' % ('|'.join(DAYS), dn, full, y), "translatedFormat('l, d F Y')"))
    pats.append((r'(?i)\b%s\s+%s\s+%d' % (dn, full, y), "translatedFormat('d F Y')"))
    pats.append((r'(?i)\b%s\s+(?:%s|%s)\s+%d' % (dn, short, eng_short, y), "translatedFormat('d M Y')"))
    pats.append((r'\b%02d\.%02d\.%d' % (da, mo, y), "format('d.m.Y')"))
    pats.append((r'\b%02d\.%02d\.%02d\b' % (da, mo, y % 100), "format('d.m.y')"))
    pats.append((r'\b%02d%02d-%02d\b' % (da, mo, y % 100), "format('dm-y')"))
    return pats


def blade_date(fmt, upper):
    expr = "$date?->%s" % fmt
    return '{{ %s }}' % ('mb_strtoupper(%s ?? \'\')' % expr if upper else expr)


def case_expr(expr, sample):
    if sample.isupper() and len(sample) > 1:
        return 'mb_strtoupper(%s)' % expr
    return expr


def sub_text(raw, ctx, zone):
    """Ganti satu simpul teks; kembalikan teks Blade (sudah di-escape) atau None bila tak berubah."""
    t = html.unescape(raw)
    st = t.strip()
    if not st or re.fullmatch(r'[a-z_]+', st) or re.fullmatch(r'0+', st):
        return None
    lead = raw[:len(raw) - len(raw.lstrip())]
    trail = raw[len(raw.rstrip()):]

    if 'HALAMAN PEMBUKA' in st:
        return lead + "{{ mb_strtoupper($invitation->opening_title ?: 'Undangan Pernikahan') }}" + trail
    if st == 'Tamu Kehormatan':
        return lead + "{{ filled($guestName) ? $guestName : 'Tamu Undangan' }}" + trail
    if st in ('Putra Pertama', 'Putri Kedua'):
        who = 'groom' if st.startswith('Putra') else 'bride'
        fb = 'Mempelai Pria' if who == 'groom' else 'Mempelai Wanita'
        return lead + "{{ $invitation->%s_parents ?: '%s' }}" % (who, fb) + trail
    if re.match(r'(?i)putr[ai] (pertama|kedua|ketiga|bungsu|sulung) (bapak|dari)', st):
        who = 'groom' if st.lower().startswith('putra') else 'bride'
        return lead + "{{ $invitation->%s_parents }}" % who + trail

    has_time = re.search(r'\b\d{2}\.\d{2}\s*(WIB|WITA|WIT)\b', st)
    venue_hit = ctx.venue.lower() in st.lower() or 'Jl.' in st or (ctx.address and ctx.address.lower() in st.lower())
    venue_words = [w for w in re.findall(r'[A-Za-z]{4,}', ctx.venue) if w.upper() not in GENERIC_WORDS]
    if not venue_hit and len(st) > 25 and venue_words and sum(w.lower() in st.lower() for w in venue_words) >= 1 and '.' in st:
        venue_hit = True  # mis. "Ocean Deck, Karang Cliffside. Busana: ..."
    if venue_hit:
        if st.lower() == ctx.venue.lower() or (len(st) < 45 and 'Jl.' not in st and st.lower().startswith(ctx.venue.lower()[:12])):
            return lead + '{{ $venueName }}' + trail
        if has_time:
            return lead + '{{ $eventSummary }}' + trail
        return lead + '{{ $venueAddress }}' + trail
    if len(st) < 45 and not has_time and any(re.search(r'\b%s\b' % re.escape(w), st) for w in venue_words) and st[:1].isupper() and not st.isupper():
        return lead + '{{ $invitation->resepsi_venue ?: $venueName }}' + trail

    out = html.escape(t, quote=False)
    changed = False

    # tanggal
    for pat, fmt in date_patterns(ctx.date):
        def repl(m, fmt=fmt):
            return blade_date(fmt, m.group(0).isupper() and any(c.isalpha() for c in m.group(0)))
        new = re.sub(pat, repl, out)
        if new != out:
            out, changed = new, True

    # jam
    def time_repl(m):
        key = m.group(0)
        if key not in ctx.times:
            ctx.times.append(key)
        idx = ctx.times.index(key)
        return '{{ $akadTime }}' if idx == 0 else '{{ $resepsiTime }}'
    new = re.sub(r'\b\d{2}\.\d{2}\s*(?:WIB|WITA|WIT)\b', time_repl, out)
    if new != out:
        out, changed = new, True

    # kalimat panjang: pesan pembuka / deskripsi
    plain = re.sub(r'\{\{.*?\}\}', '', out)
    mentions_place = any(re.search(r'\b%s\b' % re.escape(w), plain) for w in ctx.city_words) or \
        any(re.search(r'\b%s\b' % n, plain) for n in (ctx.groom, ctx.bride))
    if len(plain) > 50 and plain.strip().endswith('.') and '{{' not in out:
        if not ctx.opening_used and zone == 'hero':
            ctx.opening_used = True
            return lead + "{{ $invitation->opening_message ?: 'Dengan penuh syukur, kami mengundang Anda untuk hadir dan memberikan doa restu di hari bahagia kami.' }}" + trail
        if mentions_place or re.search(r'(?i)busana|dress code', plain):
            return lead + 'Kehadiran dan doa restu Anda merupakan kehormatan bagi kami.' + trail
        return None

    # nama lengkap (Nama + kata kapital berikut) lalu nama panggilan
    for who, name in (('groom', ctx.groom), ('bride', ctx.bride)):
        disp = '$%sDisplay' % who
        fullx = '($invitation->%s_name ?: %s)' % (who, disp)

        def full_repl(m, fullx=fullx):
            return '{{ %s }}' % case_expr(fullx, m.group(0))
        new = re.sub(r'\b%s(?:[a-z]+\b|(?: [A-Z][a-z]+){1,3}\b)' % name, full_repl, out)
        new = re.sub(r'\b%s\b' % name.upper(), '{{ mb_strtoupper(%s) }}' % disp, new)
        new = re.sub(r'\b%s\b' % name, '{{ %s }}' % disp, new)
        if new != out:
            out, changed = new, True

    # monogram "B&amp;P"
    m = re.fullmatch(r'%s&amp;%s' % (ctx.groom[0], ctx.bride[0]), out.strip())
    if m:
        return lead + '{{ mb_substr($groomDisplay, 0, 1) }}&amp;{{ mb_substr($brideDisplay, 0, 1) }}' + trail

    # kota/daerah pada label pendek
    for w in sorted(ctx.city_words | set(ABBR), key=len, reverse=True):
        if w in ABBR and w not in re.findall(r'[A-Z]+', out):
            continue
        new = re.sub(r'\b%s\b' % re.escape(w.upper()), '{{ mb_strtoupper($cityLabel) }}', out)
        new = re.sub(r'\b%s\b' % re.escape(w), '{{ $cityLabel }}', new)
        if new != out:
            out, changed = new, True
    # rapikan "{{ kota }} · {{ kota }}" / "{{ kota }}, {{ kota }}" ganda
    out = re.sub(r'(\{\{ (?:mb_strtoupper\()?\$cityLabel\)? \}\})(\s*(?:·|•|,|/)\s*\{\{ (?:mb_strtoupper\()?\$cityLabel\)? \}\})+', r'\1', out)

    return (lead + out.strip() + trail) if changed else None


def substitute_texts(s, ctx, zone):
    def repl(m):
        new = sub_text(m.group(1), ctx, zone)
        return '>' + (new if new is not None else m.group(1)) + '<'
    # jangan sentuh isi Blade/@ yang sudah disisipkan
    return re.sub(r'>([^<>@{}]+)<', repl, s)


# ---------------------------------------------------------------- konversi satu desain
def convert(folder):
    num, rest = folder.name.split('_', 1)
    words = rest.split('_')
    s = (folder / 'code.html').read_text(encoding='utf-8').replace('�', '·')
    title = re.search(r'<title>(.*?)</title>', s).group(1)
    nm = re.search(r'—\s*Undangan Pernikahan (.+?) &amp; (.+)$', title)
    groom, bride = nm.group(1), nm.group(2)
    design_name = html.unescape(title.split('—')[0].strip())
    js = s[s.rfind('<script'):]
    dm = re.search(r"new Date\('(\d{4})-(\d{2})-(\d{2})T(\d{2}:\d{2})", js)
    date = (int(dm.group(1)), int(dm.group(2)), int(dm.group(3)))
    addr = re.search(r"writeText\('([^']+)'", js).group(1)
    ctx = Ctx(groom, bride, date, addr)

    body_cls = attr(re.search(r'<body[^>]*>', s).group(0), 'class')
    ms = s.find('<main')
    me = element_end(s, ms)
    main_open = re.match(r'<main[^>]*>', s[ms:]).group(0)
    main_cls = attr(main_open, 'class').replace('min-h-[884px]', 'min-h-screen')
    m = s[ms + len(main_open):me - len('</main>')]

    slug = re.sub(r'[^a-z0-9]+', '-', '-'.join(words[:2]).lower()).strip('-')
    key = 'kala-' + slug
    english = ' '.join(w.capitalize() for w in words[2:])

    # --- kelas gaya untuk blok tambahan, diambil dari bagian mempelai
    ms_i = m.find('id="mempelai-section"')
    mem = enclosing_tag(m, ms_i, 'section')
    mem_html = m[mem[0]:mem[1]]
    sec_cls = attr(re.match(r'<section[^>]*>', mem_html).group(0), 'class')
    h2_cls = attr(re.search(r'<h2[^>]*>', mem_html).group(0), 'class')
    label_cls = attr(re.search(r'<span[^>]*text-label-sm[^>]*>', mem_html).group(0), 'class')
    card_cls = attr(re.search(r'<article[^>]*>', mem_html).group(0), 'class')
    body_p = re.search(r'<p[^>]*>', mem_html)
    body_cls_p = attr(body_p.group(0), 'class') if body_p else 'font-body text-body-md'

    # --- tombol salin alamat (acara)
    cb = re.search(r'<button[^>]*onclick="(\w+)\(this\)"[^>]*>', m)
    btn_cls = attr(cb.group(0), 'class')
    row_btn_cls = re.sub(r'\b(self-start|w-full|justify-between)\b', '', btn_cls).strip()
    if 'px-' not in row_btn_cls:
        row_btn_cls += ' px-gutter-md'
    if 'inline-flex' not in row_btn_cls and 'flex ' not in row_btn_cls:
        row_btn_cls += ' inline-flex items-center justify-center gap-gutter-sm'
    gift_btn_cls = row_btn_cls + ' self-center'
    new_btn = '<button type="button" onclick="invCopy(this)" data-copy="{{ $venueAddressFull }}" class="%s">' % row_btn_cls
    b_end = element_end(m, cb.start())
    btn_inner = m[cb.end():b_end - len('</button>')]
    btn_inner = re.sub(r'(<span[^>]*data-design-text-token[^>]*>)[^<]*(</span>)', r'\1Salin Alamat\2', btn_inner)
    maps = ('\n@if($invitation->maps_url)<a href="{{ $invitation->maps_url }}" target="_blank" rel="noopener" class="%s">'
            '<span class="material-symbols-outlined text-title-md" aria-hidden="true">map</span><span class="font-body text-label-lg">Google Maps</span></a>@endif') % row_btn_cls
    copy_row = '<div class="flex flex-wrap items-center gap-2">\n' + new_btn + btn_inner + '</button>' + maps + '\n</div>'
    m = m[:cb.start()] + copy_row + m[b_end:]

    # --- form RSVP -> partial bersama + daftar ucapan
    fs = m.find('<form id="rsvp-form"')
    fe = element_end(m, fs)
    form = m[fs:fe]
    form_cls = attr(re.match(r'<form[^>]*>', form).group(0), 'class')
    field_cls = attr(re.search(r'<input[^>]*>', form).group(0), 'class')
    submit = re.search(r'<button[^>]*type="submit"[^>]*>', form)
    submit_cls = attr(submit.group(0), 'class')
    submit_label = re.sub(r'<[^>]+>', '', form[submit.end():element_end(form, submit.start())]).strip() or 'Kirim Konfirmasi'
    submit_label = re.sub(r'\s+', ' ', html.unescape(submit_label))
    wishes = '''
@if($rsvps->isNotEmpty())
<div class="flex flex-col gap-gutter-sm" style="max-height:360px;overflow-y:auto;margin-top:12px">
    @foreach($rsvps as $rsvp)
    <div class="%s" style="padding:12px 14px">
        <div style="display:flex;justify-content:space-between;gap:8px"><span class="%s">{{ $rsvp->guest_name }}</span><span class="%s" style="opacity:.75">{{ $rsvp->attendanceLabel() }}</span></div>
        @if($rsvp->message)<p class="%s" style="margin-top:4px">{{ $rsvp->message }}</p>@endif
    </div>
    @endforeach
</div>
@endif''' % (card_cls, 'font-body text-title-md', label_cls, body_cls_p)
    rsvp_notice = (
        "@if(session('rsvp_status'))\n"
        "<div class=\"rounded-lg border px-gutter-md py-gutter-sm font-body text-body-sm\" "
        "style=\"background:#14532D;border-color:#166534;color:#FFFFFF;margin-bottom:12px\">{{ session('rsvp_status') }}</div>\n"
        "@endif\n"
    )
    include = rsvp_notice + ("@include('undangan.partials.rsvp-form', ['formClass' => '%s', 'fieldClass' => '%s', 'buttonClass' => '%s', 'buttonLabel' => '%s'])"
               % (esc_php(form_cls + ' kala-form'), esc_php(field_cls), esc_php(submit_cls), esc_php(submit_label))) + wishes
    m = m[:fs] + '@@RSVP_FORM@@' + m[fe:]
    for okm in list(re.finditer(r'<(div|section|article)\b[^>]*id="rsvp-(?:ok|success|done)"[^>]*>', m))[::-1]:
        m = m[:okm.start()] + m[element_end(m, okm.start()):]

    # --- hitung mundur
    m = m.replace('id="cd-mins"', 'id="cd-minutes"').replace('id="cd-secs"', 'id="cd-seconds"')
    cdi = m.find('id="cd-days"')
    grid = enclosing(m, cdi, ('div',))
    while 'cd-seconds' not in m[grid[0]:grid[1]]:
        grid = enclosing(m, grid[0], ('div', 'section'))
    gopen = re.match(r'<\w+', m[grid[0]:]).end()
    m = m[:grid[0] + gopen] + ' id="inv-countdown" data-target="{{ $countdownTarget }}"' + m[grid[0] + gopen:]

    # --- sampul (#halaman-pembuka) jadi layar pembuka yang bisa ditutup
    cs = m.find('<section id="halaman-pembuka"')
    ce = element_end(m, cs)
    cover = m[cs:ce]
    cover = cover.replace('<section id="halaman-pembuka"', '<section id="inv-cover" style="position:fixed;inset:0;z-index:40;justify-content:center;overflow-y:auto;transition:opacity .5s"', 1)
    am = re.search(r'<a href="#[^"]*"([^>]*)>', cover)
    a_end = element_end(cover, am.start())
    cover = cover[:am.start()] + '<button type="button" onclick="openInvitation()"%s>' % am.group(1) + cover[am.end():a_end - 4] + '</button>' + cover[a_end:]
    cover = substitute_texts(cover, ctx, 'cover')
    m = m[:cs] + '@@COVER@@' + m[ce:]

    # --- gambar
    img_i = 0

    def img_repl(mt):
        nonlocal img_i
        tag = mt.group(0)
        n = re.search(r'images/image_(\d)\.png', tag).group(1)
        alt = html.unescape(attr(tag, 'alt'))
        cls = attr(tag, 'class')
        stock = "asset('invitation-templates/kala/%s/%s.webp')" % (slug, n)
        if 'Mempelai Pria' in alt or 'Mempelai Wanita' in alt:
            who = 'groom' if 'Pria' in alt else 'bride'
            disp = '$%sDisplay' % who
            return ('@php($kp = $showPhotos ? $invitation->%s_photo_url : null)'
                    '@if($kp || $kalaDemo)<img src="{{ $kp ?: %s }}" alt="{{ %s }}" class="%s">'
                    '@else<div class="%s" style="display:flex;align-items:center;justify-content:center;font-family:\'Cormorant Garamond\',serif;font-size:56px;opacity:.85;background:rgba(0,0,0,.05)">{{ mb_strtoupper(mb_substr(%s, 0, 1)) }}</div>@endif'
                    % (who, stock, disp, cls, cls, disp))
        return '<img src="{{ ($showPhotos && $invitation->cover_photo_url && ! $kalaDemo) ? $invitation->cover_photo_url : %s }}" alt="{{ $brideDisplay }} &amp; {{ $groomDisplay }}" class="%s">' % (stock, cls)

    # galeri: slot foto album
    gi = m.find('id="galeri-section"')
    gal = enclosing_tag(m, gi, 'section')
    gal_html = m[gal[0]:gal[1]]
    slot = 0

    def gal_img(mt):
        nonlocal slot
        cls = attr(mt.group(0), 'class')
        r = '@isset($gallerySlots[%d])<img src="{{ $gallerySlots[%d] }}" alt="Galeri {{ $brideDisplay }} &amp; {{ $groomDisplay }}" loading="lazy" class="%s">@endisset' % (slot, slot, cls)
        slot += 1
        return r
    gal_html = re.sub(r'<img[^>]*>', gal_img, gal_html)
    gal_html = re.sub(r'>\s*0\d FOTO\s*<', '>{{ str_pad((string) $galleryTotal, 2, \'0\', STR_PAD_LEFT) }} FOTO<', gal_html)
    gal_html = gal_html + '\n<div style="text-align:center;padding:0 0 8px"><a href="{{ $galleryUrl }}" class="%s" style="text-decoration:underline">Lihat Semua Foto &rarr;</a></div>' % label_cls
    m = m[:gal[0]] + '@@GALLERY@@' + m[gal[1]:]

    m = re.sub(r'<img[^>]*src="images/image_\d\.png"[^>]*>', img_repl, m)
    cover = re.sub(r'<img[^>]*src="images/image_\d\.png"[^>]*>', img_repl, cover)

    # --- substitusi teks; zona "hero" = sebelum bagian mempelai
    mi = m.find('id="mempelai-section"')
    mem = enclosing_tag(m, mi, 'section')
    head_part = substitute_texts(m[:mem[0]], ctx, 'hero')
    rest_part = substitute_texts(m[mem[0]:], ctx, 'body')
    m = head_part + rest_part
    gal_html = substitute_texts(gal_html, ctx, 'body')

    # --- bungkus bagian yang bisa dinonaktifkan & rapikan templat spesifik
    def add_style(html_str, style_rule, pos=0):
        m_tag = re.match(r'<(\w+)([^>]*)>', html_str[pos:])
        if not m_tag:
            return html_str
        tag_full = m_tag.group(0)
        if 'style="' in tag_full:
            updated = re.sub(r'style="([^"]*)"', lambda sm: 'style="' + sm.group(1).rstrip(';') + ';' + style_rule + '"', tag_full, count=1)
        else:
            updated = tag_full[:-1] + ' style="' + style_rule + '">'
        return html_str[:pos] + updated + html_str[pos + len(tag_full):]

    def wrap_section(m, marker_pos, cond, order_key=None):
        if marker_pos == -1:
            return m
        sec = enclosing_tag(m, marker_pos, 'section')
        if not sec:
            return m
        inner = m[sec[0]:sec[1]]
        anchors = ['id="mempelai-section"', 'id="inv-countdown"', '@@RSVP_FORM@@', 'invCopy(this)', '@@GALLERY@@']
        if sum(a in inner for a in anchors) > 1:
            return m  # bagian campuran (mis. tiket): biarkan selalu tampil
        if slug != 'tiket-kenangan' and order_key:
            inner = add_style(inner, "order:{{ $secOrd('%s') }}" % order_key)
        return m[:sec[0]] + '@if(%s)\n' % cond + inner + '\n@endif' + m[sec[1]:]

    if slug != 'tiket-kenangan':
        h1_pos = m.find('<h1')
        hero_sec = enclosing(m, h1_pos, ('header', 'section')) if h1_pos != -1 else None
        if hero_sec:
            hero_inner = add_style(m[hero_sec[0]:hero_sec[1]], "order:{{ $secOrd('hero') }}")
            m = m[:hero_sec[0]] + "@if($on('hero'))\n" + hero_inner + "\n@endif" + m[hero_sec[1]:]

    if slug == 'senja-pesisir':
        m = re.sub(r'\s*<!-- Couple & Parents -->\s*<section\b[^>]*>.*?Dua Keluarga, Satu Tujuan.*?</section>', '', m, flags=re.S)

    if slug == 'arsip-kertas':
        m = m.replace('{{ $cityLabel }} Pusat 10350', '{{ $cityLabel }}')
        sched = re.search(r'<section class="grid grid-cols-2 border-b border-obsidian-ink">.*?</section>', m, flags=re.S)
        if sched:
            sched_inner = add_style(sched.group(0), "order:{{ $secOrd('events') }}")
            m = m[:sched.start()] + "@if($on('events'))\n" + sched_inner + "\n@endif" + m[sched.end():]
        loc_bar = re.search(r'<section class="px-gutter-lg py-gutter-lg border-b border-obsidian-ink flex items-center justify-between gap-gutter-md bg-alabaster">', m)
        if loc_bar:
            m = m.replace(loc_bar.group(0), loc_bar.group(0).replace('flex items-center', 'flex flex-wrap items-center'))

    if slug == 'galeri-monolith':
        m = m.replace('>KARYA NO. 06<', ">{{ $date?->format('Y') ?: 'GALERI' }}<")
        m = m.replace(' • KAPEL KACA', "@if($venueName) • {{ mb_strtoupper($venueName) }}@endif")
        m = m.replace(' • JAMUAN KARYA', "@if($invitation->resepsi_venue ?: $venueName) • {{ mb_strtoupper($invitation->resepsi_venue ?: $venueName) }}@endif")
        m = re.sub(
            r'(<article id="panel-resepsi"[\s\S]*?)Kehadiran dan doa restu Anda merupakan kehormatan bagi kami\.',
            "\\1{{ $invitation->resepsi_address ?: $venueAddress ?: 'Kehadiran dan doa restu Anda merupakan kehormatan bagi kami.' }}",
            m,
        )

    if slug == 'studio-brutalis':
        m = m.replace(
            'Pemberkatan diikuti koktail malam dan musik elektronik ambient.',
            "{{ $invitation->opening_message ?: ($venueName ? $venueName . ' · Akad & Resepsi Pernikahan' : 'Kehadiran dan doa restu Anda merupakan kehormatan bagi kami.') }}",
        )

    if slug == 'taman-tropis':
        m = m.replace('DAGO {{ mb_strtoupper($cityLabel) }}', '{{ mb_strtoupper($cityLabel) }}')

    if slug == 'pendopo-klasik':
        m = m.replace('SUGENG RAWUH • {{ mb_strtoupper($cityLabel) }}', "{{ mb_strtoupper($invitation->opening_title ?: $cityLabel) }}")

    m = wrap_section(m, m.find('id="mempelai-section"'), "$on('couple')", 'couple')
    cd_before = m
    m = wrap_section(m, m.find('id="inv-countdown"'), "$on('countdown')", 'countdown')
    if m == cd_before and m.find('id="inv-countdown"') != -1:
        cd_blk = enclosing(m, m.find('id="inv-countdown"'), ('div',))
        if cd_blk:
            m = m[:cd_blk[0]] + "@if($on('countdown'))\n" + m[cd_blk[0]:cd_blk[1]] + "\n@endif" + m[cd_blk[1]:]

    m = wrap_section(m, m.find('invCopy(this)'), "$on('events')", 'events')

    rsvp_before = m
    m = wrap_section(m, m.find('@@RSVP_FORM@@'), "$on('rsvp')", 'rsvp')
    if m == rsvp_before and m.find('@@RSVP_FORM@@') != -1:
        rsvp_blk = enclosing(m, m.find('@@RSVP_FORM@@'), ('div',))
        if rsvp_blk:
            m = m[:rsvp_blk[0]] + "@if($on('rsvp'))\n" + m[rsvp_blk[0]:rsvp_blk[1]] + "\n@endif" + m[rsvp_blk[1]:]

    # --- blok tambahan bergaya sama: kutipan, kisah, acara kedua, amplop
    def block(heading, label, inner, order_key=None):
        s_attr = (' style="order:{{ $secOrd(\'%s\') }}"' % order_key) if (slug != 'tiket-kenangan' and order_key) else ''
        return ('<section class="%s"%s>\n  <div class="flex flex-col gap-gutter-xs text-center">\n    <span class="%s">%s</span>\n'
                '    <h2 class="%s">%s</h2>\n  </div>\n%s\n</section>') % (sec_cls, s_attr, label_cls, label, h2_cls, heading, inner)

    quote = ("@if($on('quote') && filled($invitation->quote_text))\n" + block(
        'Kutipan', 'Doa &amp; Harapan',
        '  <p class="%s" style="text-align:center;font-style:italic;font-size:17px;line-height:1.75">&ldquo;{{ $invitation->quote_text }}&rdquo;</p>\n'
        '  @if($invitation->quote_source)<p class="%s" style="text-align:center">{{ $invitation->quote_source }}</p>@endif' % (body_cls_p, label_cls),
        'quote') + '\n@endif')
    story = ("@if($on('story') && filled($invitation->love_story))\n" + block(
        'Kisah Cinta', 'Perjalanan Kami',
        '  <p class="%s" style="white-space:pre-line;line-height:1.8">{{ $invitation->love_story }}</p>' % body_cls_p,
        'story') + '\n@endif')
    events = ("@if($on('events'))\n" + block(
        'Detail Lokasi Acara', '{{ $date?->translatedFormat(\'l, d F Y\') }}',
        '  @foreach($eventList as $ev)\n  <article class="%s" style="padding:16px">\n'
        '    <span class="%s">{{ $ev[\'title\'] }}@if($ev[\'time\']) · {{ $ev[\'time\'] }}@endif</span>\n'
        '    @if($ev[\'venue\'])<h3 class="font-body text-title-md" style="margin-top:4px">{{ $ev[\'venue\'] }}</h3>@endif\n'
        '    @if($ev[\'address\'])<p class="%s">{{ $ev[\'address\'] }}</p>@endif\n  </article>\n  @endforeach' % (card_cls, label_cls, body_cls_p),
        'events') + '\n@endif')
    gift = ("@if($on('gift') && (filled($invitation->gift_account_number) || filled($invitation->gift_address)))\n" + block(
        'Amplop Digital', 'Tanda Kasih',
        '  <p class="%s" style="text-align:center">Doa restu Anda adalah hadiah terindah. Namun bila berkenan mengirimkan tanda kasih:</p>\n'
        '  @if($invitation->gift_account_number)\n  <article class="%s" style="padding:18px;text-align:center">\n'
        '    <span class="%s">{{ $invitation->gift_bank_name }}</span>\n'
        '    <p class="font-mono text-mono-metric" style="margin-top:6px">{{ $invitation->gift_account_number }}</p>\n'
        '    @if($invitation->gift_account_holder)<p class="%s">a.n. {{ $invitation->gift_account_holder }}</p>@endif\n'
        '    <button type="button" class="%s" style="margin-top:12px" data-copy="{{ $invitation->gift_account_number }}" onclick="invCopy(this)">Salin Nomor</button>\n'
        '  </article>\n  @endif\n'
        '  @if($invitation->gift_address)<p class="%s" style="text-align:center">Alamat kirim kado: {{ $invitation->gift_address }}</p>@endif'
        % (body_cls_p, card_cls, label_cls, body_cls_p, gift_btn_cls, body_cls_p),
        'gift') + '\n@endif')

    # sisipkan: kutipan sebelum mempelai; kisah sesudah mempelai; detail acara sesudah kartu lokasi; amplop di akhir
    mi = m.find('id="mempelai-section"')
    mem = enclosing_tag(m, mi, 'section')
    pre = m[:mem[0]]
    if pre.rstrip().endswith("@if($on('couple'))"):
        pre = pre.rstrip()[:-len("@if($on('couple'))")]
        m = pre + quote + "\n@if($on('couple'))\n" + m[mem[0]:]
    else:
        m = pre + quote + '\n' + m[mem[0]:]
    mi = m.find('id="mempelai-section"')
    mem = enclosing_tag(m, mi, 'section')
    after = mem[1]
    if m[after:].lstrip().startswith('@endif'):
        after = m.find('@endif', after) + len('@endif')
    m = m[:after] + '\n' + story + m[after:]
    ci = m.find('invCopy(this)')
    sec = enclosing_tag(m, ci, 'section') or enclosing_tag(m, ci, 'article') or enclosing(m, ci, ('div',))
    after = sec[1]
    if m[after:].lstrip().startswith('@endif'):
        after = m.find('@endif', after) + len('@endif')
    m = m[:after] + "\n@if($hasSecondEvent)\n" + events + "\n@endif\n" + m[after:]

    if slug != 'tiket-kenangan':
        gal_html = add_style(gal_html, "order:{{ $secOrd('gallery') }}")
        gal_link_pos = gal_html.rfind('<div style="text-align:center')
        if gal_link_pos != -1:
            gal_html = add_style(gal_html, "order:{{ $secOrd('gallery') }}", gal_link_pos)
        fpos_order = m.rfind('<footer')
        if fpos_order != -1:
            m = add_style(m, 'order:999', fpos_order)

    m = m.replace('@@RSVP_FORM@@', include)
    m = m.replace('@@GALLERY@@', "@if($on('gallery') && count($gallerySlots))\n" + gal_html + '\n@endif')

    # amplop sebelum footer (atau di akhir)
    fpos = m.rfind('<footer')
    m = (m[:fpos] + gift + '\n' + m[fpos:]) if fpos != -1 else (m + '\n' + gift)

    # 06: panel akad/resepsi bertab
    extra_js = ''
    if 'switchTab' in m:
        fn = re.search(r'function switchTab\(tab\) \{.*?\n    \}\n', js, re.S).group(0)
        extra_js = '<script>\n' + fn + '</script>\n'

    # sisa href ke anchor lama
    m = re.sub(r'href="#mempelai-section"', 'href="#mempelai"', m)

    gallery_only = '''<section class="%s">
  <div class="flex flex-col gap-gutter-xs text-center">
    <span class="%s">Galeri Pernikahan</span>
    <h1 class="%s">{{ $album?->title ?? ($groomDisplay . ' & ' . $brideDisplay) }}</h1>
    @if($album?->description)<p class="%s">{{ $album->description }}</p>@endif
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
  <p class="%s" style="text-align:center">Pemilik undangan menonaktifkan tampilan foto pribadi untuk menjaga privasi.</p>
  @else
  <p class="%s" style="text-align:center">Belum ada foto yang diunggah ke album ini.</p>
  @endif
  <div style="text-align:center"><a href="{{ $homeUrl }}" class="%s" style="text-decoration:underline">&larr; Kembali ke Undangan</a></div>
</section>''' % (sec_cls, label_cls, h2_cls, body_cls_p, body_cls_p, body_cls_p, label_cls)

    out = '''{{-- Template Kala "%(name)s" (Pro). Dibuat otomatis oleh tools/kala/convert.py dari desain Stitch; ubah konverternya, bukan file ini. --}}
@php(include resource_path('views/undangan/layouts/kala/_setup.php'))
<link rel="stylesheet" href="{{ asset('invitation-templates/kala/kala.css') }}?v={{ @filemtime(public_path('invitation-templates/kala/kala.css')) }}">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Plus+Jakarta+Sans:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<div class="kala %(body_cls)s" style="min-height:100vh">
<main class="%(main_cls)s">
@if($galleryOnly)
%(gallery_only)s
@else
%(main)s
@endif
<p class="%(label_cls)s" style="order:999;text-align:center;padding:18px 0 90px;opacity:.7">Undangan Digital oleh <a href="{{ url('/') }}" style="text-decoration:underline">{{ \\App\\Models\\Setting::value('site_name', 'Ans Wedding') }}</a></p>
</main>
</div>
%(extra_js)s''' % {
        'name': design_name, 'body_cls': body_cls, 'main_cls': main_cls, 'gallery_only': gallery_only,
        'main': m.replace('@@COVER@@', cover), 'label_cls': label_cls, 'extra_js': extra_js,
    }
    out = re.sub(r'\n\s*\n\s*\n+', '\n\n', out)

    VIEWS.mkdir(parents=True, exist_ok=True)
    (VIEWS / (slug + '.blade.php')).write_text(out, encoding='utf-8')

    # gambar contoh: 720px webp
    pdir = PUB / slug
    pdir.mkdir(parents=True, exist_ok=True)
    for img in sorted((folder / 'images').glob('image_*.png')):
        n = img.stem.split('_')[1]
        target = pdir / (n + '.webp')
        if not target.exists():
            im = Image.open(img).convert('RGB')
            im.thumbnail((720, 960))
            im.save(target, 'WEBP', quality=72, method=6)

    colors = palette_for(s, body_cls, cover)
    return key, {
        'name': design_name + ' — ' + english,
        'tagline': tagline_for(design_name, english),
        'primary_color': colors['primary'],
        'accent_color': colors['accent'],
        'surface_color': colors['surface'],
        'card_color': colors['card'],
        'text_color': colors['text'],
        'font_pair': 'cormorant',
        'hero_style': 'centered',
        'layout': 'kala.' + slug,
        'tier': 'pro',
        'thumbnail': 'invitation-templates/kala/%s/1.webp' % slug,
    }


TAILWIND = None


def tw_colors():
    global TAILWIND
    if TAILWIND is None:
        s = next(SRC.glob('*/code.html')).read_text(encoding='utf-8')
        cfg = re.search(r"colors: \{(.*?)\n      \}", s, re.S).group(1)
        TAILWIND = dict(re.findall(r"'([\w-]+)': '(#[0-9A-Fa-f]{6})'", cfg))
    return TAILWIND


def color_of(cls, prefix):
    for c in cls.split():
        if c.startswith(prefix) and c[len(prefix):] in tw_colors():
            return tw_colors()[c[len(prefix):]]
    return None


def palette_for(s, body_cls, cover):
    btn = re.search(r'<button type="button" onclick="openInvitation\(\)"([^>]*)>', cover).group(1)
    label = re.search(r'<span[^>]*text-label-sm[^>]*>', cover).group(0)
    surface = color_of(body_cls, 'bg-') or '#FAF9FE'
    return {
        'surface': surface,
        'text': color_of(body_cls, 'text-') or '#1A1B1F',
        'primary': color_of(attr(btn, 'class'), 'bg-') or '#002555',
        'accent': color_of(attr(label, 'class'), 'text-') or '#D97736',
        'card': color_of(attr(cover, 'class'), 'bg-') or '#FFFFFF',
    }


def tagline_for(name, english):
    return 'Desain editorial premium "%s" bergaya %s, lengkap dengan RSVP, hitung mundur & galeri.' % (name, english.lower())


def build_css():
    s = next(SRC.glob('*/code.html')).read_text(encoding='utf-8')
    cfg_js = re.search(r'<script id="tailwind-config">(.*?)</script>', s, re.S).group(1)
    cfg_js = cfg_js.replace("if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;", '')
    tmp = ROOT / 'tools/kala/.build'
    tmp.mkdir(exist_ok=True)
    (tmp / 'tailwind.config.cjs').write_text(
        cfg_js + '\nconst c = globalThis.tailwind.config;\nmodule.exports = { ...c, important: ".kala", '
        'content: [%s], corePlugins: { preflight: false }, '
        'plugins: [require(%s), require(%s)] };\n' % (
            json.dumps(str(VIEWS / '*.blade.php').replace('\\', '/')),
            json.dumps(str(ROOT / 'node_modules/@tailwindcss/forms').replace('\\', '/')),
            json.dumps(str(ROOT / 'node_modules/@tailwindcss/container-queries').replace('\\', '/'))),
        encoding='utf-8')
    (tmp / 'in.css').write_text('@tailwind components;\n@tailwind utilities;\n'
                                '.kala .material-symbols-outlined { display:inline-block; width:1em; height:1em; line-height:1 !important; box-sizing:content-box; overflow:hidden; white-space:nowrap; direction:ltr; vertical-align:middle; }\n'
                                '.kala [hidden] { display:none !important; }\n'
                                '.kala .kala-form { display:flex; flex-direction:column; gap:12px; }\n', encoding='utf-8')
    exe = str(ROOT / ('node_modules/.bin/tailwindcss' + ('.cmd' if os.name == 'nt' else '')))
    subprocess.run([exe, '-c', str(tmp / 'tailwind.config.cjs'), '-i', str(tmp / 'in.css'), '-o', str(PUB / 'kala.css'), '--minify'],
                   check=True, cwd=str(ROOT), shell=os.name == 'nt')


def write_php(entries):
    lines = ['<?php', '', 'namespace App\\Support;', '', '/**',
             ' * Template undangan "Kala" (tier Pro) hasil konversi desain Stitch.',
             ' * File ini dibuat otomatis oleh tools/kala/convert.py; jangan diubah manual.', ' */',
             'final class KalaTemplates', '{', '    public const TEMPLATES = [']
    for key, d in entries:
        lines.append("        '%s' => [" % key)
        for k, v in d.items():
            lines.append("            '%s' => '%s'," % (k, esc_php(v)))
        lines.append('        ],')
    lines += ['    ];', '}', '']
    PHP_OUT.write_text('\n'.join(lines), encoding='utf-8')


if __name__ == '__main__':
    only = sys.argv[1:]
    entries = []
    for folder in sorted(p for p in SRC.iterdir() if p.is_dir()):
        if only and not any(folder.name.startswith(o) for o in only):
            continue
        entries.append(convert(folder))
        print('ok', folder.name)
    if not only:
        write_php(entries)
    build_css()
    print('selesai:', len(entries))
