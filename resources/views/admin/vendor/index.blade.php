@extends('layouts.admin')

@section('content')
@php
    $verifyTone = ['verified' => 'ok', 'pending' => 'warn', 'rejected' => 'bad'];
    $statusTone = ['active' => 'ok', 'suspended' => 'bad'];
    $field = 'px-4 py-2 rounded-full bg-surface-white border border-border-subtle focus:outline-none focus:border-[#6F1D33] text-[13px]';
    $hasActiveFilter = collect($filters)->only(['q', 'kategori', 'verifikasi', 'status'])->filter()->isNotEmpty();

    $sortUrl = function (string $col) use ($sort, $dir) {
        $nextDir = ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';

        return route('admin.vendors', array_merge(request()->except('page'), ['sort' => $col, 'dir' => $nextDir]));
    };

    $sortArrow = function (string $col) use ($sort, $dir) {
        if ($sort !== $col) {
            return '↕';
        }

        return $dir === 'asc' ? '↑' : '↓';
    };
@endphp

<div class="mb-8 flex flex-wrap justify-between items-end gap-4">
    <div>
        <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519]">Manajemen Vendor</h2>
        <p class="text-[13px] text-on-surface-variant">{{ $vendors->total() }} vendor terdaftar.</p>
    </div>
</div>

@include('admin._flash')

<form method="GET" class="flex flex-wrap gap-3 mb-6">
    @if($sort !== 'created_at')
    <input type="hidden" name="sort" value="{{ $sort }}">
    <input type="hidden" name="dir" value="{{ $dir }}">
    @endif
    <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama, kota, atau email..." class="{{ $field }} w-64">
    <select name="kategori" class="{{ $field }}">
        <option value="">Semua kategori</option>
        @foreach($categories as $category)
        <option value="{{ $category->slug }}" @selected(($filters['kategori'] ?? '') === $category->slug)>{{ $category->name }}</option>
        @endforeach
    </select>
    <select name="verifikasi" class="{{ $field }}">
        <option value="">Semua verifikasi</option>
        @foreach($verification as $key => $label)
        <option value="{{ $key }}" @selected(($filters['verifikasi'] ?? '') === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <select name="status" class="{{ $field }}">
        <option value="">Semua status</option>
        @foreach($statuses as $key => $label)
        <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <button class="px-5 py-2 rounded-full bg-[#6F1D33] text-white text-[13px] font-semibold">Terapkan</button>
    @if($hasActiveFilter)
    <a href="{{ route('admin.vendors') }}" class="px-3 py-2 text-[13px] text-on-surface-variant hover:text-[#6F1D33]">Reset</a>
    @endif
</form>

<div class="bg-surface-white border border-border-subtle rounded-2xl p-6 overflow-x-auto">
    <table class="w-full text-left text-[13px] min-w-[960px]">
        <thead>
            <tr class="text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-border-subtle">
                <th class="py-3 pr-3 font-semibold w-12">No.</th>
                <th class="py-3 pr-4 font-semibold">
                    <a href="{{ $sortUrl('name') }}" class="inline-flex items-center gap-1 hover:text-[#6F1D33]">
                        Vendor <span class="text-[11px] opacity-75">{{ $sortArrow('name') }}</span>
                    </a>
                </th>
                <th class="py-3 pr-4 font-semibold">Kategori</th>
                <th class="py-3 pr-4 font-semibold">
                    <a href="{{ $sortUrl('city') }}" class="inline-flex items-center gap-1 hover:text-[#6F1D33]">
                        Kota <span class="text-[11px] opacity-75">{{ $sortArrow('city') }}</span>
                    </a>
                </th>
                <th class="py-3 pr-4 font-semibold text-right">
                    <a href="{{ $sortUrl('services_count') }}" class="inline-flex items-center gap-1 hover:text-[#6F1D33]">
                        Layanan <span class="text-[11px] opacity-75">{{ $sortArrow('services_count') }}</span>
                    </a>
                </th>
                <th class="py-3 pr-4 font-semibold text-right">
                    <a href="{{ $sortUrl('average_rating') }}" class="inline-flex items-center gap-1 hover:text-[#6F1D33]">
                        Rating <span class="text-[11px] opacity-75">{{ $sortArrow('average_rating') }}</span>
                    </a>
                </th>
                <th class="py-3 pr-4 font-semibold">
                    <a href="{{ $sortUrl('verification_status') }}" class="inline-flex items-center gap-1 hover:text-[#6F1D33]">
                        Verifikasi <span class="text-[11px] opacity-75">{{ $sortArrow('verification_status') }}</span>
                    </a>
                </th>
                <th class="py-3 pr-4 font-semibold">
                    <a href="{{ $sortUrl('status') }}" class="inline-flex items-center gap-1 hover:text-[#6F1D33]">
                        Status <span class="text-[11px] opacity-75">{{ $sortArrow('status') }}</span>
                    </a>
                </th>
                <th class="py-3 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vendors as $vendor)
            @php
                $vendorCats = $vendor->services->pluck('category.name')
                    ->merge($vendor->packages->pluck('category.name'))
                    ->filter()->unique()->values();
            @endphp
            <tr class="border-b border-border-subtle last:border-0 hover:bg-[#fbf9f9]">
                <td class="py-3 pr-3 text-on-surface-variant font-medium">{{ ($vendors->firstItem() ?? 1) + $loop->index }}</td>
                <td class="py-3 pr-4">
                    <a href="{{ route('admin.vendors.show', $vendor->id) }}" class="font-semibold text-[#6F1D33] hover:underline">{{ $vendor->name }}</a>
                    <div class="text-on-surface-variant text-[12px]">{{ $vendor->email ?: '-' }}</div>
                </td>
                <td class="py-3 pr-4">
                    <div class="flex flex-wrap gap-1 max-w-[190px]">
                        @forelse($vendorCats->take(3) as $catName)
                        <span class="px-2 py-0.5 rounded-full bg-surface-container text-[11px] text-on-surface-variant">{{ $catName }}</span>
                        @empty
                        <span class="text-on-surface-variant text-[12px]">—</span>
                        @endforelse
                        @if($vendorCats->count() > 3)
                        <span class="text-[11px] text-on-surface-variant">+{{ $vendorCats->count() - 3 }}</span>
                        @endif
                    </div>
                </td>
                <td class="py-3 pr-4">{{ $vendor->city ?: '-' }}</td>
                <td class="py-3 pr-4 text-right">{{ $vendor->services_count }}</td>
                <td class="py-3 pr-4 text-right">{{ number_format($vendor->average_rating, 1) }}</td>
                <td class="py-3 pr-4">@include('admin._badge', ['text' => $verification[$vendor->verification_status] ?? $vendor->verification_status, 'tone' => $verifyTone[$vendor->verification_status] ?? 'muted'])</td>
                <td class="py-3 pr-4">@include('admin._badge', ['text' => $statuses[$vendor->status] ?? $vendor->status, 'tone' => $statusTone[$vendor->status] ?? 'muted'])</td>
                <td class="py-3 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-2">
                        <a href="{{ route('admin.vendors.pdf', $vendor->id) }}" target="_blank" class="px-2.5 py-1 rounded-full border border-[#6F1D33]/30 text-[#6F1D33] text-[11px] font-semibold hover:bg-[#6F1D33] hover:text-white transition-colors" title="Cetak Brosur PDF Client">
                            PDF
                        </a>
                        <a href="{{ route('admin.vendors.edit', $vendor->id) }}" class="px-2.5 py-1 rounded-full border border-border-subtle text-on-surface text-[11px] font-semibold hover:border-[#6F1D33] transition-colors">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.vendors.destroy', $vendor->id) }}" onsubmit="return confirm('Hapus vendor {{ addslashes($vendor->name) }} dari direktori?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-2.5 py-1 rounded-full border border-red-200 text-red-700 text-[11px] font-semibold hover:bg-red-50 transition-colors">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="9" class="py-6 text-center text-on-surface-variant">Tidak ada vendor yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $vendors->links() }}</div>
@endsection
