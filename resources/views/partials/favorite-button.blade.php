{{-- Tombol hati simpan favorit. Param: $type (package|vendor|portfolio), $id, $class (opsional) --}}
@php $saved = \App\Models\Favorite::isSaved(auth()->user(), $type, $id); @endphp
@auth
<form method="POST" action="{{ route('favorites.toggle') }}" class="inline-flex"
      x-data="{ saved: @js($saved), busy: false }"
      @submit.prevent="if (busy) return; busy = true;
        fetch($el.action, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }, body: new FormData($el) })
          .then(r => r.json()).then(d => saved = d.saved).finally(() => busy = false)">
    @csrf
    <input type="hidden" name="type" value="{{ $type }}"><input type="hidden" name="id" value="{{ $id }}">
    <button type="submit" class="{{ $class ?? '' }}" :aria-pressed="saved" :title="saved ? 'Hapus dari Favorit' : 'Simpan ke Favorit'"
            style="display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:999px;border:1px solid #E3D4D6;background:#fff;color:#470519;font-size:13px;font-weight:600">
        <span class="material-symbols-outlined" style="font-size:20px" :style="saved ? `font-variation-settings:'FILL' 1` : `font-variation-settings:'FILL' 0`">favorite</span>
        <span x-text="saved ? 'Tersimpan' : 'Simpan'">{{ $saved ? 'Tersimpan' : 'Simpan' }}</span>
    </button>
</form>
@else
<a href="{{ route('login') }}" class="{{ $class ?? '' }}" style="display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:999px;border:1px solid #E3D4D6;background:#fff;color:#470519;font-size:13px;font-weight:600">
    <span class="material-symbols-outlined" style="font-size:20px">favorite</span>Simpan
</a>
@endauth
