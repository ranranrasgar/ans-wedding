<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $album->title }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: Inter, sans-serif; background: #FFFBFB; color: #2a1c1f; }
        header { padding: 48px 20px 24px; text-align: center; }
        header p.k { font-size: 11px; letter-spacing: .2em; text-transform: uppercase; color: #8A6B3F; margin: 0; }
        h1 { font-family: 'Playfair Display', serif; color: #470519; font-size: clamp(26px, 5vw, 40px); margin: 10px 0 6px; }
        header p.d { color: #8a7a7d; font-size: 14px; max-width: 560px; margin: 0 auto; }
        main { max-width: 1100px; margin: 0 auto; padding: 0 14px 48px; }
        h2 { font-size: 12px; letter-spacing: .14em; text-transform: uppercase; color: #8A6B3F; margin: 24px 4px 10px; }
        .g { display: grid; gap: 6px; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); }
        .g > * { width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 10px; background: #F3EAEA; display: block; }
        footer { text-align: center; font-size: 12px; color: #a99; padding-bottom: 32px; }
    </style>
</head>
<body>
@php $categories = ['prewedding' => 'Pre-wedding', 'akad' => 'Akad', 'resepsi' => 'Resepsi', 'keluarga' => 'Keluarga']; @endphp
<header>
    <p class="k">Album Pengantin</p>
    <h1>{{ $album->title }}</h1>
    @if($album->description)<p class="d">{{ $album->description }}</p>@endif
</header>
<main>
    @forelse($album->media->groupBy(fn ($m) => $m->category ?: 'prewedding') as $cat => $items)
    <h2>{{ $categories[$cat] ?? ucfirst($cat) }}</h2>
    <div class="g">
        @foreach($items as $m)
            @if($m->isVideo())<video src="{{ $m->url }}" controls preload="metadata" playsinline></video>
            @else<a href="{{ $m->url }}" target="_blank" rel="noopener"><img src="{{ $m->url }}" alt="{{ $m->caption ?? 'Foto' }}" loading="lazy" style="width:100%;height:100%;object-fit:cover;border-radius:10px"></a>@endif
        @endforeach
    </div>
    @empty
    <p style="text-align:center;color:#8a7a7d">Belum ada foto di album ini.</p>
    @endforelse
</main>
<footer>Dibagikan melalui {{ config('app.name') }}</footer>
</body>
</html>
