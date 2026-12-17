@extends('layouts.admin')

@section('content')
@php
    $statusTone = ['active' => 'ok', 'pending' => 'warn', 'suspended' => 'bad', 'blocked' => 'bad'];
    $field = 'px-4 py-2 rounded-full bg-surface-white border border-border-subtle focus:outline-none focus:border-[#6F1D33] text-[13px]';
    $hasActiveFilter = collect($filters ?? [])->only(['q', 'status'])->filter()->isNotEmpty();

    $sortUrl = function (string $col) use ($sort, $dir) {
        $nextDir = ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';

        return route('admin.clients', array_merge(request()->except('page'), ['sort' => $col, 'dir' => $nextDir]));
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
        <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519]">Manajemen Client</h2>
        <p class="text-[13px] text-on-surface-variant">{{ $clients->total() }} klien terdaftar.</p>
    </div>
</div>

@include('admin._flash')

<form method="GET" class="flex flex-wrap gap-3 mb-6">
    @if($sort !== 'created_at')
    <input type="hidden" name="sort" value="{{ $sort }}">
    <input type="hidden" name="dir" value="{{ $dir }}">
    @endif
    <input type="text" name="q" value="{{ $term }}" placeholder="Cari nama, email, telepon, atau pasangan..." class="{{ $field }} w-72">
    <select name="status" class="{{ $field }}">
        <option value="">Semua status</option>
        @foreach($statuses as $key => $label)
        <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <button class="px-5 py-2 rounded-full bg-[#6F1D33] text-white text-[13px] font-semibold">Terapkan</button>
    @if($hasActiveFilter)
    <a href="{{ route('admin.clients') }}" class="px-3 py-2 text-[13px] text-on-surface-variant hover:text-[#6F1D33]">Reset</a>
    @endif
</form>

<div class="bg-surface-white border border-border-subtle rounded-2xl p-6 overflow-x-auto">
    <table class="w-full text-left text-[13px] min-w-[920px]">
        <thead>
            <tr class="text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-border-subtle">
                <th class="py-3 pr-3 font-semibold w-12">No.</th>
                <th class="py-3 pr-4 font-semibold">
                    <a href="{{ $sortUrl('full_name') }}" class="inline-flex items-center gap-1 hover:text-[#6F1D33]">
                        Nama <span class="text-[11px] opacity-75">{{ $sortArrow('full_name') }}</span>
                    </a>
                </th>
                <th class="py-3 pr-4 font-semibold">Kontak</th>
                <th class="py-3 pr-4 font-semibold">Rencana Pernikahan</th>
                <th class="py-3 pr-4 font-semibold text-right">
                    <a href="{{ $sortUrl('bookings_count') }}" class="inline-flex items-center gap-1 hover:text-[#6F1D33]">
                        Booking <span class="text-[11px] opacity-75">{{ $sortArrow('bookings_count') }}</span>
                    </a>
                </th>
                <th class="py-3 pr-4 font-semibold">
                    <a href="{{ $sortUrl('status') }}" class="inline-flex items-center gap-1 hover:text-[#6F1D33]">
                        Status <span class="text-[11px] opacity-75">{{ $sortArrow('status') }}</span>
                    </a>
                </th>
                <th class="py-3 pr-4 font-semibold">
                    <a href="{{ $sortUrl('created_at') }}" class="inline-flex items-center gap-1 hover:text-[#6F1D33]">
                        Bergabung <span class="text-[11px] opacity-75">{{ $sortArrow('created_at') }}</span>
                    </a>
                </th>
                <th class="py-3 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clients as $client)
            @php $profile = $client->weddingProfiles->first(); @endphp
            <tr class="border-b border-border-subtle last:border-0 hover:bg-[#fbf9f9]">
                <td class="py-3 pr-3 text-on-surface-variant font-medium">{{ ($clients->firstItem() ?? 1) + $loop->index }}</td>
                <td class="py-3 pr-4">
                    <a href="{{ route('admin.clients.show', $client->id) }}" class="font-semibold text-[#6F1D33] hover:underline">{{ $client->full_name ?: '-' }}</a>
                    @if($client->google_id)
                    <span class="ml-1 inline-block px-1.5 py-0.5 rounded bg-surface-container text-[10px] text-on-surface-variant font-medium">Google</span>
                    @endif
                </td>
                <td class="py-3 pr-4">
                    {{ $client->email }}
                    <div class="text-on-surface-variant text-[12px]">{{ $client->phone ?: 'tanpa telepon' }}</div>
                </td>
                <td class="py-3 pr-4">
                    @if($profile)
                    {{ $profile->bride_name }} &amp; {{ $profile->groom_name }}
                    <div class="text-on-surface-variant text-[12px]">{{ $profile->wedding_date?->translatedFormat('d M Y') }}</div>
                    @else
                    <span class="text-on-surface-variant">Belum ada</span>
                    @endif
                    @if($client->invitation)
                    <div class="font-mono text-[11px] text-[#6F1D33]">{{ $client->invitation->subdomain }}.{{ config('app.base_domain') }}</div>
                    @endif
                </td>
                <td class="py-3 pr-4 text-right">{{ $client->bookings_count }}</td>
                <td class="py-3 pr-4">@include('admin._badge', ['text' => $statuses[$client->status] ?? $client->status, 'tone' => $statusTone[$client->status] ?? 'muted'])</td>
                <td class="py-3 pr-4 text-on-surface-variant whitespace-nowrap">{{ $client->created_at->translatedFormat('d M Y') }}</td>
                <td class="py-3 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1.5">
                        <a href="{{ route('admin.clients.show', $client->id) }}" class="px-2.5 py-1 rounded-full border border-border-subtle text-on-surface-variant text-[11px] font-semibold hover:border-[#6F1D33] hover:text-[#6F1D33] transition-colors">
                            Detail
                        </a>
                        <a href="{{ route('admin.clients.edit', $client->id) }}" class="px-2.5 py-1 rounded-full border border-border-subtle text-on-surface text-[11px] font-semibold hover:border-[#6F1D33] transition-colors">
                            Edit
                        </a>
                        @if(in_array($client->status, ['suspended', 'blocked'], true))
                        <form method="POST" action="{{ route('admin.clients.status', $client->id) }}">
                            @csrf
                            <input type="hidden" name="status" value="active">
                            <button type="submit" class="px-2.5 py-1 rounded-full border border-emerald-200 text-emerald-700 text-[11px] font-semibold hover:bg-emerald-50 transition-colors">
                                Aktifkan
                            </button>
                        </form>
                        @else
                        <form method="POST" action="{{ route('admin.clients.status', $client->id) }}" onsubmit="return confirm('Tangguhkan (suspend) client {{ addslashes($client->full_name ?: $client->email) }}? Akun ini tidak akan bisa login sementara.')">
                            @csrf
                            <input type="hidden" name="status" value="suspended">
                            <button type="submit" class="px-2.5 py-1 rounded-full border border-amber-200 text-amber-800 text-[11px] font-semibold hover:bg-amber-50 transition-colors">
                                Suspend
                            </button>
                        </form>
                        @endif
                        <form method="POST" action="{{ route('admin.clients.destroy', $client->id) }}" onsubmit="return confirm('Hapus client {{ addslashes($client->full_name ?: $client->email) }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-2.5 py-1 rounded-full border border-red-200 text-red-700 text-[11px] font-semibold hover:bg-red-50 transition-colors">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="py-6 text-center text-on-surface-variant">Tidak ada klien yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $clients->links() }}</div>
@endsection
