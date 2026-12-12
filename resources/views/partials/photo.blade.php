{{-- Foto dari database; bila kosong atau gagal dimuat tampil placeholder netral (bukan foto stok). Param: $src, $alt, $class --}}
@if(filled($src ?? null))
<img src="{{ $src }}" alt="{{ $alt ?? '' }}" class="{{ $class ?? '' }}" loading="lazy"
     onerror="this.onerror=null; this.nextElementSibling.classList.remove('hidden'); this.remove();">
@endif
<div class="{{ $class ?? '' }} {{ filled($src ?? null) ? 'hidden' : '' }} flex items-center justify-center bg-surface-container-high text-outline" role="img" aria-label="{{ $alt ?? 'Belum ada foto' }}">
    <span class="material-symbols-outlined text-[40px]">photo_camera</span>
</div>
