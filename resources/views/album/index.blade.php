@extends('layouts.main')

@section('content')
@php
    $categories = ['prewedding' => 'Pre-wedding', 'akad' => 'Akad', 'resepsi' => 'Resepsi', 'keluarga' => 'Keluarga'];
    $groups = $album->media->groupBy(fn ($m) => $m->category ?: 'prewedding');
    $shareUrl = $album->isShared() ? route('album.shared', $album->shareToken()) : null;
    $in = 'width:100%;padding:11px 13px;border-radius:12px;border:1px solid #EDE2E3;background:#fff;font-size:14px';
@endphp
<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl">
    <div class="flex flex-wrap justify-between items-end gap-3 mb-6">
        <div>
            <p style="font-size:12px;letter-spacing:.16em;text-transform:uppercase;color:#8A6B3F">Album Pengantin</p>
            <h1 class="font-headline-lg text-headline-lg text-primary" style="font-family:'Playfair Display',serif">{{ $album->title }}</h1>
            <p class="text-on-surface-variant" style="font-size:13px">{{ $album->media->count() }} foto &amp; video · {{ \App\Models\Album::PRIVACY[$album->privacy]['label'] ?? 'Keluarga & Tamu' }}</p>
        </div>
        <a href="{{ route('invitation.edit') }}#galeri" style="font-size:13px;color:#470519;font-weight:600">Atur galeri di undangan &rarr;</a>
    </div>

    @if(session('status'))<p style="margin-bottom:16px;padding:12px 16px;border-radius:12px;background:#ECFDF3;color:#166534;font-size:14px">{{ session('status') }}</p>@endif
    @if($errors->any())<div style="margin-bottom:16px;color:#B91C1C;font-size:13px">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif

    <style>.al-grid{display:grid;gap:16px}@media(min-width:1024px){.al-grid{grid-template-columns:340px minmax(0,1fr);align-items:start}}</style>
    <div class="al-grid">
        <form method="POST" action="{{ route('album.update') }}" style="background:#fff;border:1px solid #EFE5E6;border-radius:18px;padding:20px;display:grid;gap:12px;align-content:start" x-data="{ privacy: @js($album->privacy ?: 'family') }">
            @csrf @method('PUT')
            <h2 style="font-weight:700;color:#470519">Privasi &amp; Info</h2>
            <label style="display:grid;gap:4px;font-size:13px">Judul album<input name="title" value="{{ old('title', $album->title) }}" required maxlength="150" style="{{ $in }}"></label>
            <label style="display:grid;gap:4px;font-size:13px">Keterangan<textarea name="description" rows="2" maxlength="1000" style="{{ $in }}">{{ old('description', $album->description) }}</textarea></label>
            <div style="display:grid;gap:8px">
                @foreach(\App\Models\Album::PRIVACY as $key => $opt)
                <label style="display:flex;gap:10px;padding:12px;border-radius:12px;border:1px solid #EDE2E3;cursor:pointer" :style="privacy === @js($key) ? { borderColor: '#470519', boxShadow: 'inset 0 0 0 1px #470519' } : {}">
                    <input type="radio" name="privacy" value="{{ $key }}" x-model="privacy" style="accent-color:#470519;margin-top:3px">
                    <span><strong style="font-size:14px">{{ $opt['label'] }}</strong><span style="display:block;font-size:12px;color:#8a7a7d">{{ $opt['hint'] }}</span></span>
                </label>
                @endforeach
            </div>
            @if($shareUrl)
            <div x-data="{ copied: false }" style="display:grid;gap:6px">
                <span style="font-size:13px">Link khusus keluarga</span>
                <div style="display:flex;gap:6px">
                    <input readonly value="{{ $shareUrl }}" style="{{ $in }};font-size:12px" onfocus="this.select()">
                    <button type="button" @click="navigator.clipboard.writeText(@js($shareUrl)); copied = true; setTimeout(() => copied = false, 1500)" style="padding:0 14px;border-radius:12px;background:#F3E9EA;color:#470519;font-size:13px;font-weight:600" x-text="copied ? 'Disalin' : 'Salin'">Salin</button>
                </div>
                <label style="font-size:12px;color:#8a7a7d;display:flex;gap:6px;align-items:center"><input type="checkbox" name="reset_link" value="1"> Buat link baru (link lama tidak berlaku)</label>
            </div>
            @endif
            <button style="padding:12px;border-radius:999px;background:#470519;color:#fff;font-weight:600;font-size:14px">Simpan</button>
        </form>

        <div style="display:grid;gap:16px;align-content:start">
            <form method="POST" action="{{ route('invitation.gallery.store') }}" enctype="multipart/form-data" style="background:#fff;border:1px solid #EFE5E6;border-radius:18px;padding:16px;display:flex;flex-wrap:wrap;gap:10px;align-items:end">
                @csrf <input type="hidden" name="return" value="album">
                <label style="flex:1 1 220px;display:grid;gap:4px;font-size:13px">Tambah foto / video (maks 10 file, video ≤ 40MB)
                    <input type="file" name="photos[]" accept="image/*,video/mp4,video/webm,video/quicktime" multiple required style="font-size:13px"></label>
                <label style="display:grid;gap:4px;font-size:13px">Kategori
                    <select name="category" style="{{ $in }};width:auto">@foreach($categories as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></label>
                <button style="padding:11px 20px;border-radius:999px;background:#470519;color:#fff;font-weight:600;font-size:13px">Unggah</button>
            </form>

            @forelse($groups as $cat => $items)
            <section>
                <h3 style="font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:#8A6B3F;font-weight:600;margin-bottom:8px">{{ $categories[$cat] ?? ucfirst($cat) }} · {{ $items->count() }}</h3>
                <div style="display:grid;gap:8px;grid-template-columns:repeat(auto-fill,minmax(140px,1fr))">
                    @foreach($items as $m)
                    <div style="position:relative;aspect-ratio:1;border-radius:12px;overflow:hidden;background:#F3EAEA">
                        @if($m->isVideo())<video src="{{ $m->url }}" preload="metadata" playsinline controls style="width:100%;height:100%;object-fit:cover"></video>
                        @else<img src="{{ $m->url }}" alt="{{ $m->caption ?? 'Foto album' }}" loading="lazy" style="width:100%;height:100%;object-fit:cover">@endif
                        <form method="POST" action="{{ route('invitation.gallery.destroy', $m->id) }}" onsubmit="return confirm('Hapus dari album?')" style="position:absolute;top:6px;right:6px">
                            @csrf @method('DELETE') <input type="hidden" name="return" value="album">
                            <button aria-label="Hapus" style="width:28px;height:28px;border-radius:50%;background:rgba(0,0,0,.55);color:#fff;display:flex;align-items:center;justify-content:center"><span class="material-symbols-outlined" style="font-size:16px">close</span></button>
                        </form>
                    </div>
                    @endforeach
                </div>
            </section>
            @empty
            <p style="padding:40px;text-align:center;color:#8a7a7d;background:#fff;border:1px dashed #E3D4D6;border-radius:18px">Belum ada foto. Unggah momen pre-wedding, akad, resepsi, dan keluarga Anda.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
