{{-- Field filter paket pernikahan (dipakai sidebar desktop & laci filter mobile).
     Param: $styles, $guestRanges, $sorts, $filters, $showSearch (bool), $idPrefix (string) --}}
@php $input = 'w-full bg-surface border border-border-subtle text-on-surface font-body-sm text-body-sm rounded-lg px-3 py-2.5 focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-colors placeholder:text-outline-variant'; @endphp

@if($showSearch ?? true)
<div class="space-y-3">
    <label for="{{ $idPrefix }}q" class="font-label-md text-label-md text-on-surface block">Cari Paket</label>
    <input id="{{ $idPrefix }}q" name="q" value="{{ $filters['q'] ?? '' }}" class="{{ $input }}" placeholder="Nama paket..." type="search"/>
</div>
@elseif(! empty($filters['q']))
<input type="hidden" name="q" value="{{ $filters['q'] }}"/>
@endif

<div class="space-y-3">
    <label for="{{ $idPrefix }}kota" class="font-label-md text-label-md text-on-surface block">Lokasi Vendor</label>
    <input id="{{ $idPrefix }}kota" name="kota" value="{{ $filters['kota'] ?? '' }}" class="{{ $input }}" placeholder="Contoh: Jakarta" type="text"/>
</div>

<div class="space-y-3">
    <label class="font-label-md text-label-md text-on-surface block">Rentang Harga (Rp)</label>
    <div class="flex items-center gap-2">
        <input name="harga_min" value="{{ $filters['harga_min'] ?? '' }}" class="{{ $input }}" placeholder="Min" type="number" min="0" step="1000000"/>
        <span class="text-outline">-</span>
        <input name="harga_max" value="{{ $filters['harga_max'] ?? '' }}" class="{{ $input }}" placeholder="Max" type="number" min="0" step="1000000"/>
    </div>
</div>

@if($styles->isNotEmpty())
<div class="space-y-3">
    <label class="font-label-md text-label-md text-on-surface block">Gaya Pernikahan</label>
    <div class="space-y-2">
        @foreach($styles as $style)
        <label class="flex items-center gap-3 cursor-pointer group">
            <div class="relative flex items-center justify-center w-5 h-5">
                <input name="gaya[]" value="{{ $style }}" @checked(in_array($style, $filters['gaya'] ?? [])) class="peer appearance-none w-5 h-5 border border-outline rounded-[4px] checked:bg-primary checked:border-primary transition-all cursor-pointer" type="checkbox"/>
                <span class="material-symbols-outlined absolute text-on-primary text-[14px] opacity-0 peer-checked:opacity-100 pointer-events-none icon-fill">check</span>
            </div>
            <span class="font-body-sm text-body-sm text-text-variant group-hover:text-on-surface transition-colors">{{ $style }}</span>
        </label>
        @endforeach
    </div>
</div>
@endif

<div class="space-y-3">
    <label for="{{ $idPrefix }}tamu" class="font-label-md text-label-md text-on-surface block">Jumlah Tamu</label>
    <select id="{{ $idPrefix }}tamu" name="tamu" class="{{ $input }}">
        <option value="">Semua</option>
        @foreach($guestRanges as $key => [$label])
        <option value="{{ $key }}" @selected(($filters['tamu'] ?? '') === $key)>{{ $label }}</option>
        @endforeach
    </select>
</div>

<div class="space-y-3">
    <label for="{{ $idPrefix }}urut" class="font-label-md text-label-md text-on-surface block">Urutkan</label>
    <select id="{{ $idPrefix }}urut" name="urut" class="{{ $input }}">
        @foreach($sorts as $key => $label)
        <option value="{{ $key }}" @selected(($filters['urut'] ?? 'rekomendasi') === $key)>{{ $label }}</option>
        @endforeach
    </select>
</div>

<button class="w-full bg-primary text-on-primary font-label-md text-label-md py-3 rounded-full hover:bg-primary-container transition-colors mt-4" type="submit">
    Terapkan Filter
</button>
