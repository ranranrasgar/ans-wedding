@extends('layouts.admin')

@section('content')
@php $input = 'w-full px-4 py-2.5 rounded-lg bg-surface-white border border-border-subtle focus:outline-none focus:border-[#6F1D33] text-[13px]'; @endphp
<a href="{{ route('admin.categories') }}" class="text-[13px] text-on-surface-variant hover:text-[#6F1D33]">&larr; Semua kategori</a>
<h2 class="mt-2 mb-8 font-['Playfair_Display'] text-[28px] font-bold text-[#470519]">{{ $category->exists ? 'Ubah Kategori' : 'Tambah Kategori' }}</h2>

<form method="POST" enctype="multipart/form-data" action="{{ $category->exists ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}"
      class="max-w-2xl bg-surface-white border border-border-subtle rounded-2xl p-6 space-y-5">
    @csrf
    @if($category->exists) @method('PUT') @endif

    <div>
        <label for="name" class="block text-[12px] font-semibold mb-1.5">Nama</label>
        <input id="name" name="name" value="{{ old('name', $category->name) }}" required class="{{ $input }}">
        <x-input-error :messages="$errors->get('name')" class="mt-1" />
        @if($category->exists)<p class="text-[11px] text-on-surface-variant mt-1">Slug tetap: {{ $category->slug }}</p>@endif
    </div>
    <div>
        <label for="description" class="block text-[12px] font-semibold mb-1.5">Deskripsi</label>
        <textarea id="description" name="description" rows="3" class="{{ $input }}">{{ old('description', $category->description) }}</textarea>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="icon" class="block text-[12px] font-semibold mb-1.5">Ikon (Material Symbols)</label>
            <input id="icon" name="icon" value="{{ old('icon', $category->icon) }}" placeholder="restaurant" class="{{ $input }}">
        </div>
        <div>
            <label for="image" class="block text-[12px] font-semibold mb-1.5">Upload Gambar Kategori (Opsional)</label>
            @if($category->image_url)
                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="h-14 w-24 rounded-lg object-cover border border-border-subtle mb-2">
                <label class="inline-flex items-center gap-2 text-[11px] text-rose-700 mb-2 cursor-pointer">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-border-subtle text-rose-600">
                    <span>Hapus gambar kategori saat ini</span>
                </label>
            @endif
            <input id="image" type="file" name="image" accept="image/*" class="text-[13px] w-full">
            <x-input-error :messages="$errors->get('image')" class="mt-1" />
        </div>
        <div>
            <label for="image_url" class="block text-[12px] font-semibold mb-1.5">Atau URL Gambar (Opsional)</label>
            <input id="image_url" name="image_url" value="{{ old('image_url', $category->image_url) }}" class="{{ $input }}">
            <x-input-error :messages="$errors->get('image_url')" class="mt-1" />
        </div>
        <div>
            <label for="sort_order" class="block text-[12px] font-semibold mb-1.5">Urutan</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order) }}" class="{{ $input }}">
        </div>
        <div>
            <label for="status" class="block text-[12px] font-semibold mb-1.5">Status</label>
            <select id="status" name="status" class="{{ $input }}">
                <option value="active" @selected(old('status', $category->status) === 'active')>Aktif</option>
                <option value="inactive" @selected(old('status', $category->status) === 'inactive')>Nonaktif</option>
            </select>
            <x-input-error :messages="$errors->get('status')" class="mt-1" />
        </div>
    </div>
    <button class="px-6 py-2.5 rounded-full bg-[#6F1D33] text-white text-[13px] font-semibold">Simpan</button>
</form>
@endsection
