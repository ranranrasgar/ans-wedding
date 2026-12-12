@extends('layouts.admin')

@section('content')
@php $field = 'px-4 py-2 rounded-full bg-surface-white border border-border-subtle focus:outline-none focus:border-[#6F1D33] text-[13px]'; @endphp
<div class="mb-8">
    <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519]">Paket Pernikahan</h2>
    <p class="text-[13px] text-on-surface-variant">{{ $packages->total() }} paket dari vendor. Paket dibuat oleh vendor; admin mengatur tampil/tidaknya dan paket unggulan.</p>
</div>

@include('admin._flash')

<form method="GET" class="flex flex-wrap gap-3 mb-6">
    <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari paket atau vendor..." class="{{ $field }} w-64">
    <select name="status" class="{{ $field }}">
        <option value="">Semua status</option>
        @foreach($statuses as $key => $label)
        <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <button class="px-5 py-2 rounded-full bg-[#6F1D33] text-white text-[13px] font-semibold">Terapkan</button>
    @if(array_filter($filters))
    <a href="{{ route('admin.packages') }}" class="px-3 py-2 text-[13px] text-on-surface-variant hover:text-[#6F1D33]">Reset</a>
    @endif
</form>

<div class="bg-surface-white border border-border-subtle rounded-2xl p-6 overflow-x-auto">
    <table class="w-full text-left text-[13px] min-w-[760px]">
        <thead>
            <tr class="text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-border-subtle">
                <th class="py-3 pr-4 font-semibold">Paket</th>
                <th class="py-3 pr-4 font-semibold">Vendor</th>
                <th class="py-3 pr-4 font-semibold text-right">Harga Mulai</th>
                <th class="py-3 pr-4 font-semibold">Status</th>
                <th class="py-3 font-semibold">Atur</th>
            </tr>
        </thead>
        <tbody>
            @forelse($packages as $package)
            <tr class="border-b border-border-subtle last:border-0 hover:bg-[#fbf9f9]">
                <td class="py-3 pr-4">
                    <a href="{{ url('/paket/' . $package->slug) }}" target="_blank" class="font-semibold text-[#6F1D33] hover:underline">{{ $package->name }}</a>
                    <div class="text-on-surface-variant">{{ $package->category?->name }}</div>
                </td>
                <td class="py-3 pr-4">
                    @if($package->vendor)<a href="{{ route('admin.vendors.show', $package->vendor->id) }}" class="hover:text-[#6F1D33]">{{ $package->vendor->name }}</a>@endif
                </td>
                <td class="py-3 pr-4 text-right whitespace-nowrap">Rp {{ number_format($package->base_price, 0, ',', '.') }}</td>
                <td class="py-3 pr-4 space-x-1">
                    @include('admin._badge', ['text' => $statuses[$package->status] ?? $package->status, 'tone' => $package->status === 'active' ? 'ok' : 'muted'])
                    @if($package->featured)@include('admin._badge', ['text' => 'Unggulan', 'tone' => 'warn'])@endif
                </td>
                <td class="py-3">
                    <form method="POST" action="{{ route('admin.packages.update', $package->id) }}" class="flex items-center gap-2">
                        @csrf @method('PATCH')
                        <select name="status" class="px-2 py-1 rounded-lg border border-border-subtle text-[12px]" aria-label="Status {{ $package->name }}">
                            @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" @selected($package->status === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <label class="flex items-center gap-1 text-[12px]"><input type="checkbox" name="featured" value="1" @checked($package->featured)> Unggulan</label>
                        <button class="px-3 py-1 rounded-full bg-[#6F1D33] text-white text-[12px] font-semibold">Simpan</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="py-6 text-center text-on-surface-variant">Tidak ada paket yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $packages->links() }}</div>
@endsection
