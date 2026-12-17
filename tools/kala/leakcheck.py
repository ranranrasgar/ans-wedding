"""Cek sisa data fiktif desain asli (nama, tempat, tanggal) di layout hasil konversi."""
import re, html, sys
from pathlib import Path
sys.path.insert(0, str(Path(__file__).parent))
import convert
bad = 0
for folder in sorted(p for p in convert.SRC.iterdir() if p.is_dir()):
    s = (folder / 'code.html').read_text(encoding='utf-8')
    title = re.search(r'<title>(.*?)</title>', s).group(1)
    nm = re.search(r'Undangan Pernikahan (.+?) &amp; (.+)$', title)
    js = s[s.rfind('<script'):]
    addr = re.search(r"writeText\('([^']+)'", js).group(1)
    y = re.search(r"new Date\('(\d{4})", js).group(1)
    slug = re.sub(r'[^a-z0-9]+', '-', '-'.join(folder.name.split('_', 1)[1].split('_')[:2]).lower()).strip('-')
    out = (convert.VIEWS / (slug + '.blade.php')).read_text(encoding='utf-8')
    text = ' '.join(re.findall(r'>([^<>]+)<', re.sub(r'\{\{.*?\}\}|@\w+\(.*?\)', ' ', out)))
    text = html.unescape(text)
    tokens = {nm.group(1), nm.group(2), y} | {w for w in re.findall(r'[A-Za-z]{4,}', addr) if w.upper() not in convert.GENERIC_WORDS}
    tokens |= {'WIB', 'WITA'}
    hits = sorted({t for t in tokens if re.search(r'(?i)\b%s\b' % re.escape(t), text)})
    if hits:
        bad += 1
        print(folder.name[:2], slug, hits)
        for t in hits:
            for m in re.finditer(r'(?i)[^|]{0,60}\b%s\b[^|]{0,40}' % re.escape(t), text):
                print('    ', ' '.join(m.group(0).split()))
                break
print('templates with leaks:', bad)
