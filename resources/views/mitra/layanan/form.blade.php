@extends('layouts.main')

@section('content')
@php $input = 'w-full bg-surface-white border border-border-subtle rounded px-md py-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary font-body-md text-body-md'; @endphp
<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop">
    @include('mitra._nav')

    <a href="{{ url('/mitra/layanan') }}" class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary">&larr; Kembali</a>
    <h2 class="font-headline-md text-headline-md text-on-surface mt-2 mb-lg">{{ $service->exists ? 'Ubah Layanan' : 'Tambah Layanan' }}</h2>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $service->exists ? url('/mitra/layanan/' . $service->id) : url('/mitra/layanan') }}"
          class="max-w-3xl bg-surface-white border border-border-subtle rounded-[16px] p-lg space-y-md">
        @csrf
        @if($service->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
            <div>
                <label for="category_id" class="font-label-md text-label-md mb-xs block">Kategori</label>
                <select id="category_id" name="category_id" required class="{{ $input }}">
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $service->category_id) === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
            </div>
            <div>
                <label for="name" class="font-label-md text-label-md mb-xs block">Nama Layanan</label>
                <input id="name" name="name" value="{{ old('name', $service->name) }}" required class="{{ $input }}"/>
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>
        </div>

        <div>
            <label for="short_description" class="font-label-md text-label-md mb-xs block">Deskripsi Singkat</label>
            <input id="short_description" name="short_description" value="{{ old('short_description', $service->short_description) }}" maxlength="500" class="{{ $input }}"/>
        </div>
        <div>
            <label for="description" class="font-label-md text-label-md mb-xs block">Deskripsi Lengkap</label>
            <textarea id="description" name="description" rows="4" class="{{ $input }}">{{ old('description', $service->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-md">
            <div>
                <label for="price" class="font-label-md text-label-md mb-xs block">Harga (Rp)</label>
                <input id="price" name="price" type="number" min="0" value="{{ old('price', $service->price) }}" required class="{{ $input }}"/>
                <x-input-error :messages="$errors->get('price')" class="mt-1" />
            </div>
            <div>
                <label for="price_type" class="font-label-md text-label-md mb-xs block">Jenis Harga</label>
                <select id="price_type" name="price_type" class="{{ $input }}">
                    @foreach($priceTypes as $key => $label)
                    <option value="{{ $key }}" @selected(old('price_type', $service->price_type) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('price_type')" class="mt-1" />
            </div>
            <div>
                <label for="unit" class="font-label-md text-label-md mb-xs block">Satuan</label>
                <input id="unit" name="unit" value="{{ old('unit', $service->unit) }}" placeholder="event / pax / jam" class="{{ $input }}"/>
                <p class="text-[11px] text-on-surface-variant mt-1">Isi "pax" agar harga dikali jumlah tamu saat booking.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
            <div>
                <label for="photo" class="font-label-md text-label-md mb-xs block">Foto Utama</label>
                @if($service->exists && ($primaryPhoto = $service->media->sortBy('sort_order')->first()))
                    <img src="{{ $primaryPhoto->url }}" alt="{{ $service->name }}" class="h-16 w-28 rounded-lg object-cover border border-border-subtle mb-2">
                    <label class="inline-flex items-center gap-2 text-xs text-rose-700 mb-2 cursor-pointer">
                        <input type="checkbox" name="remove_photo" value="1" class="rounded border-border-subtle text-rose-600">
                        <span>Hapus foto layanan saat ini</span>
                    </label>
                @endif
                <input id="photo" name="photo" type="file" accept="image/*" class="block w-full font-body-sm text-body-sm"/>
                <p class="text-[11px] text-on-surface-variant mt-1">JPG/PNG maks. 3 MB (otomatis di-resize 1600px agar tajam). {{ $service->exists ? 'Kosongkan bila tidak diganti.' : '' }}</p>
                <x-input-error :messages="$errors->get('photo')" class="mt-1" />
            </div>
            <div>
                <label for="status" class="font-label-md text-label-md mb-xs block">Status</label>
                <select id="status" name="status" class="{{ $input }}">
                    <option value="active" @selected(old('status', $service->status) === 'active')>Aktif (tampil di katalog)</option>
                    <option value="inactive" @selected(old('status', $service->status) === 'inactive')>Nonaktif</option>
                </select>
            </div>
        </div>

        <button type="submit" class="bg-primary text-on-primary font-label-md text-label-md px-8 py-3 rounded-full hover:opacity-90">Simpan</button>
    </form>
</div>
@endsection
