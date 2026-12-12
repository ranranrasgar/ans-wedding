@extends('layouts.admin')

@section('content')
<div class="mb-8 flex justify-between items-end">
    <div>
        <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519]">Kategori Layanan</h2>
        <p class="text-[13px] text-on-surface-variant">Urutan di sini juga urutan langkah "Bangun Pernikahanmu".</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="px-5 py-2.5 rounded-full bg-[#6F1D33] text-white text-[13px] font-semibold">+ Tambah Kategori</a>
</div>

@include('admin._flash')

<div class="bg-surface-white border border-border-subtle rounded-2xl p-6 overflow-x-auto">
    <table class="w-full text-left text-[13px]">
        <thead>
            <tr class="text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-border-subtle">
                <th class="py-3 pr-4 font-semibold">Urutan</th>
                <th class="py-3 pr-4 font-semibold">Nama</th>
                <th class="py-3 pr-4 font-semibold">Slug</th>
                <th class="py-3 pr-4 font-semibold text-right">Layanan</th>
                <th class="py-3 pr-4 font-semibold">Status</th>
                <th class="py-3"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr class="border-b border-border-subtle last:border-0">
                <td class="py-3 pr-4">{{ $category->sort_order }}</td>
                <td class="py-3 pr-4 font-semibold">{{ $category->name }}</td>
                <td class="py-3 pr-4 text-on-surface-variant">{{ $category->slug }}</td>
                <td class="py-3 pr-4 text-right">{{ $category->services_count }}</td>
                <td class="py-3 pr-4">@include('admin._badge', ['text' => $category->status === 'active' ? 'Aktif' : 'Nonaktif', 'tone' => $category->status === 'active' ? 'ok' : 'muted'])</td>
                <td class="py-3 text-right"><a href="{{ route('admin.categories.edit', $category->id) }}" class="font-semibold text-[#6F1D33] hover:underline">Ubah</a></td>
            </tr>
            @empty
            <tr><td colspan="6" class="py-6 text-center text-on-surface-variant">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
