@extends('layouts.main')

@section('content')
@php
    $editing = $package->exists;
    $input = 'bg-surface-white border border-border-subtle rounded px-md py-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary font-body-md text-body-md w-full';
@endphp
<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop">
    @include('mitra._nav')

    <div class="max-w-3xl">
        <a href="{{ url('/mitra/paket') }}" class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary">&larr; Kembali ke Paket & Pricelist</a>
        <h2 class="font-headline-lg text-headline-lg text-on-surface mt-2 mb-lg">{{ $editing ? 'Ubah Paket & Pricelist' : 'Tambah Paket Pernikahan' }}</h2>

        <form method="POST" action="{{ $editing ? url('/mitra/paket/' . $package->id) : url('/mitra/paket') }}" enctype="multipart/form-data" class="bg-surface-white border border-border-subtle rounded-[16px] p-lg space-y-md">
            @csrf
            @if($editing) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                <div>
                    <label for="name" class="font-label-md text-label-md mb-xs block">Nama Paket *</label>
                    <input id="name" name="name" value="{{ old('name', $package->name) }}" required placeholder="Contoh: Paket Intimate Garden 200 Pax" class="{{ $input }}"/>
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>
                <div>
                    <label for="category_id" class="font-label-md text-label-md mb-xs block">Kategori *</label>
                    <select id="category_id" name="category_id" required class="{{ $input }}">
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $package->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                <div>
                    <label for="base_price" class="font-label-md text-label-md mb-xs block">Harga Paket (Rp) *</label>
                    <input id="base_price" name="base_price" type="number" min="0" step="1000" value="{{ old('base_price', $package->base_price) }}" required class="{{ $input }}"/>
                    <x-input-error :messages="$errors->get('base_price')" class="mt-1" />
                </div>
                <div>
                    <label for="original_price" class="font-label-md text-label-md mb-xs block">Harga Coret / Normal (Opsional, Rp)</label>
                    <input id="original_price" name="original_price" type="number" min="0" step="1000" value="{{ old('original_price', $package->original_price) }}" placeholder="Untuk menampilkan diskon" class="{{ $input }}"/>
                    <x-input-error :messages="$errors->get('original_price')" class="mt-1" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-md">
                <div>
                    <label for="guest_capacity" class="font-label-md text-label-md mb-xs block">Kapasitas Tamu (Pax)</label>
                    <input id="guest_capacity" name="guest_capacity" type="number" min="1" value="{{ old('guest_capacity', $package->guest_capacity) }}" placeholder="300" class="{{ $input }}"/>
                </div>
                <div>
                    <label for="duration_days" class="font-label-md text-label-md mb-xs block">Durasi (Hari)</label>
                    <input id="duration_days" name="duration_days" type="number" min="1" value="{{ old('duration_days', $package->duration_days ?? 1) }}" class="{{ $input }}"/>
                </div>
                <div>
                    <label for="wedding_style" class="font-label-md text-label-md mb-xs block">Konsep / Gaya</label>
                    <select id="wedding_style" name="wedding_style" class="{{ $input }}">
                        <option value="">Pilih Konsep (Opsional)</option>
                        @foreach($styles as $style)
                        <option value="{{ $style }}" @selected(old('wedding_style', $package->wedding_style) === $style)>{{ $style }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="short_description" class="font-label-md text-label-md mb-xs block">Ringkasan Singkat</label>
                <input id="short_description" name="short_description" value="{{ old('short_description', $package->short_description) }}" placeholder="Satu kalimat keunggulan paket ini..." class="{{ $input }}"/>
                <x-input-error :messages="$errors->get('short_description')" class="mt-1" />
            </div>

            <div>
                <label for="description" class="font-label-md text-label-md mb-xs block">Deskripsi Lengkap & Fasilitas</label>
                <textarea id="description" name="description" rows="4" class="{{ $input }}">{{ old('description', $package->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-1" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                <div>
                    <label for="cover" class="font-label-md text-label-md mb-xs block">Upload Foto Sampul Paket (Opsional)</label>
                    @if($package->cover_url)
                    <img src="{{ $package->cover_url }}" alt="Cover Paket" class="h-16 w-28 object-cover rounded border border-border-subtle mb-2">
                    <label class="inline-flex items-center gap-2 text-xs text-rose-700 mb-2 cursor-pointer">
                        <input type="checkbox" name="remove_cover" value="1" class="rounded border-border-subtle text-rose-600">
                        <span>Hapus foto sampul saat ini</span>
                    </label>
                    @endif
                    <input id="cover" type="file" name="cover" accept="image/*" class="text-sm w-full"/>
                    <x-input-error :messages="$errors->get('cover')" class="mt-1" />
                </div>
                <div>
                    <label for="cover_url" class="font-label-md text-label-md mb-xs block">Atau URL Gambar Sampul (Opsional)</label>
                    <input id="cover_url" name="cover_url" value="{{ old('cover_url', $package->cover_url) }}" placeholder="https://..." class="{{ $input }}"/>
                    <x-input-error :messages="$errors->get('cover_url')" class="mt-1" />
                </div>
            </div>

            @if($services->isNotEmpty())
            <div class="pt-3 border-t border-border-subtle">
                <h3 class="font-headline-md text-headline-md text-primary mb-xs">Komponen Layanan di Dalam Paket</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-md">Centang layanan satuan yang termasuk di paket ini agar calon pengantin tahu rinciannya.</p>
                <div class="space-y-2 max-h-72 overflow-y-auto pr-1">
                    @foreach($services as $service)
                    @php
                        $existingItem = $selectedItems->get($service->id);
                        $isSelected = (bool) old("items.{$service->id}.selected", $existingItem ? true : false);
                        $qty = old("items.{$service->id}.quantity", $existingItem?->quantity ?? 1);
                        $note = old("items.{$service->id}.notes", $existingItem?->notes);
                    @endphp
                    <div class="flex flex-wrap items-center justify-between gap-3 p-3 rounded-lg border border-border-subtle bg-surface">
                        <label class="flex items-center gap-2.5 cursor-pointer flex-1 min-w-[200px]">
                            <input type="checkbox" name="items[{{ $service->id }}][selected]" value="1" @checked($isSelected) class="rounded border-border-subtle text-primary focus:ring-primary h-4 w-4">
                            <span>
                                <span class="font-semibold text-sm text-on-surface block">{{ $service->name }}</span>
                                <span class="text-xs text-on-surface-variant">Harga satuan: Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                            </span>
                        </label>
                        <div class="flex items-center gap-2">
                            <input type="number" name="items[{{ $service->id }}][quantity]" min="1" value="{{ $qty }}" class="w-20 px-2.5 py-1.5 rounded border border-border-subtle bg-surface-white text-sm" title="Jumlah"/>
                            <input type="text" name="items[{{ $service->id }}][notes]" value="{{ $note }}" placeholder="Catatan item" class="w-40 px-2.5 py-1.5 rounded border border-border-subtle bg-surface-white text-sm"/>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div>
                <label for="status" class="font-label-md text-label-md mb-xs block">Status Publikasi</label>
                <select id="status" name="status" class="{{ $input }}">
                    @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(old('status', $package->status ?? 'active') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-md pt-2">
                <button type="submit" class="bg-primary text-on-primary font-label-md text-label-md px-8 py-3 rounded-full hover:opacity-90">Simpan Paket</button>
                <a href="{{ url('/mitra/paket') }}" class="font-label-md text-label-md text-on-surface-variant px-4 py-3 hover:text-primary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
