@extends('layouts.admin')

@section('content')
@php
    $verifyTone = ['verified' => 'ok', 'pending' => 'warn', 'rejected' => 'bad'];
    $statusTone = ['active' => 'ok', 'suspended' => 'bad'];
    $field = 'px-4 py-2 rounded-full bg-surface-white border border-border-subtle focus:outline-none focus:border-[#6F1D33] text-[13px]';
@endphp
<div class="mb-8">
    <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519]">Manajemen Vendor</h2>
    <p class="text-[13px] text-on-surface-variant">{{ $vendors->total() }} vendor terdaftar.</p>
</div>

@include('admin._flash')

<form method="GET" class="flex flex-wrap gap-3 mb-6">
    <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama atau kota..." class="{{ $field }} w-64">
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
    @if(array_filter($filters))
    <a href="{{ route('admin.vendors') }}" class="px-3 py-2 text-[13px] text-on-surface-variant hover:text-[#6F1D33]">Reset</a>
    @endif
</form>

<div class="bg-surface-white border border-border-subtle rounded-2xl p-6 overflow-x-auto">
    <table class="w-full text-left text-[13px]">
        <thead>
            <tr class="text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-border-subtle">
                <th class="py-3 pr-4 font-semibold">Vendor</th>
                <th class="py-3 pr-4 font-semibold">Kota</th>
                <th class="py-3 pr-4 font-semibold text-right">Layanan</th>
                <th class="py-3 pr-4 font-semibold text-right">Rating</th>
                <th class="py-3 pr-4 font-semibold">Verifikasi</th>
                <th class="py-3 font-semibold">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vendors as $vendor)
            <tr class="border-b border-border-subtle last:border-0 hover:bg-[#fbf9f9]">
                <td class="py-3 pr-4">
                    <a href="{{ route('admin.vendors.show', $vendor->id) }}" class="font-semibold text-[#6F1D33] hover:underline">{{ $vendor->name }}</a>
                    <div class="text-on-surface-variant">{{ $vendor->email }}</div>
                </td>
                <td class="py-3 pr-4">{{ $vendor->city }}</td>
                <td class="py-3 pr-4 text-right">{{ $vendor->services_count }}</td>
                <td class="py-3 pr-4 text-right">{{ number_format($vendor->average_rating, 1) }}</td>
                <td class="py-3 pr-4">@include('admin._badge', ['text' => $verification[$vendor->verification_status] ?? $vendor->verification_status, 'tone' => $verifyTone[$vendor->verification_status] ?? 'muted'])</td>
                <td class="py-3">@include('admin._badge', ['text' => $statuses[$vendor->status] ?? $vendor->status, 'tone' => $statusTone[$vendor->status] ?? 'muted'])</td>
            </tr>
            @empty
            <tr><td colspan="6" class="py-6 text-center text-on-surface-variant">Tidak ada vendor yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $vendors->links() }}</div>
@endsection
