{{-- Field filter vendor (dipakai desktop bar & laci filter mobile).
     Param: $categories, $filters, $showSearch (bool), $idPrefix (string) --}}
@php $input = 'w-full bg-surface border border-border-subtle text-on-surface font-body-sm text-body-sm rounded-lg px-3 py-2.5 focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-colors placeholder:text-outline-variant'; @endphp

@if($showSearch ?? true)
<div>
    <label for="{{ $idPrefix }}q" class="font-label-md text-label-md text-on-surface block mb-2">Cari Vendor</label>
    <input id="{{ $idPrefix }}q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Nama vendor..." class="{{ $input }}"/>
</div>
@elseif(! empty($filters['q']))
<input type="hidden" name="q" value="{{ $filters['q'] }}"/>
@endif

<div>
    <label for="{{ $idPrefix }}kategori" class="font-label-md text-label-md text-on-surface block mb-2">Kategori Layanan</label>
    <select id="{{ $idPrefix }}kategori" name="kategori" class="{{ $input }}">
        <option value="">Semua Kategori</option>
        @foreach($categories as $category)
        <option value="{{ $category->slug }}" @selected(($filters['kategori'] ?? '') === $category->slug)>{{ $category->name }}</option>
        @endforeach
    </select>
</div>

<div>
    <label for="{{ $idPrefix }}kota" class="font-label-md text-label-md text-on-surface block mb-2">Kota</label>
    <input id="{{ $idPrefix }}kota" name="kota" type="text" value="{{ $filters['kota'] ?? '' }}" placeholder="Contoh: Jakarta" class="{{ $input }}"/>
</div>

<div class="flex gap-2">
    <button type="submit" class="flex-1 bg-primary text-on-primary font-label-md text-label-md py-2.5 rounded-full hover:bg-primary-container transition-colors">
        {{ ($showSearch ?? true) ? 'Cari' : 'Terapkan Filter' }}
    </button>
    <a href="{{ url('/vendor') }}" class="px-4 py-2.5 text-primary font-label-md text-label-md hover:underline flex items-center">Reset</a>
</div>
