@extends('admin.settings.layout')

@section('settings_title', 'Log Pengiriman Notifikasi')
@section('settings_subtitle', 'Pantau antrean, status terkirim, kegagalan Email SMTP & WhatsApp Gateway, serta kirim ulang pesan yang gagal.')

@section('settings_actions')
    <a href="{{ route('admin.settings.general') }}#wa-gateway" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border-subtle bg-surface-white text-[12px] font-semibold text-[#6F1D33] hover:bg-surface-variant transition-colors">
        <span class="material-symbols-outlined text-[16px]">settings</span>
        Konfigurasi WA Gateway &rarr;
    </a>
@endsection

@section('settings_content')
@include('admin._flash')

<!-- Statistik Ringkas -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
    @foreach([
        ['Terkirim', $counts['sent'], 'bg-emerald-50 text-emerald-900 border-emerald-200'],
        ['Dalam Antrean', $counts['queued'], 'bg-amber-50 text-amber-900 border-amber-200'],
        ['Gagal', $counts['failed'], 'bg-rose-50 text-rose-900 border-rose-200'],
        ['Dilewati', $counts['skipped'], 'bg-surface border-border-subtle text-on-surface-variant'],
    ] as [$label, $val, $cls])
    <div class="rounded-xl border p-4 {{ $cls }}">
        <p class="text-[11px] font-semibold uppercase tracking-wider opacity-80">{{ $label }}</p>
        <p class="font-['Playfair_Display'] text-2xl font-bold mt-1">{{ number_format($val) }}</p>
    </div>
    @endforeach
</div>

<!-- Tes Pengiriman Langsung -->
<form method="POST" action="{{ route('admin.settings.notifications.test') }}" class="bg-surface-white border border-border-subtle rounded-[16px] p-5 mb-6 flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
    @csrf
    <div class="sm:w-44">
        <label for="test_channel" class="block text-[12px] font-semibold text-on-surface mb-1">Saluran Uji</label>
        <select id="test_channel" name="channel" class="w-full px-3 py-2 rounded-lg border border-border-subtle text-[13px] bg-surface-white">
            <option value="whatsapp">WhatsApp Gateway</option>
            <option value="email">Email SMTP</option>
        </select>
    </div>
    <div class="flex-1 min-w-0">
        <label for="test_recipient" class="block text-[12px] font-semibold text-on-surface mb-1">Nomor WA atau Email Tujuan</label>
        <input id="test_recipient" name="recipient" required placeholder="0812xxxx atau email@domain.com" class="w-full px-3 py-2 rounded-lg border border-border-subtle text-[13px] bg-surface-white">
    </div>
    <button type="submit" class="px-4 py-2 bg-[#470519] text-white rounded-lg text-[13px] font-semibold hover:bg-[#6F1D33] shrink-0">
        Kirim Tes Sekarang
    </button>
</form>

<!-- Filter Log -->
<form method="GET" action="{{ route('admin.settings.notifications') }}" class="mb-4 flex flex-wrap gap-2 items-center">
    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari penerima, judul, event..." class="px-3 py-2 rounded-lg border border-border-subtle text-[13px] bg-surface-white flex-1 min-w-[200px]">
    <select name="channel" class="px-3 py-2 rounded-lg border border-border-subtle text-[13px] bg-surface-white">
        <option value="">Semua Saluran</option>
        @foreach($channels as $k => $lbl)
            <option value="{{ $k }}" @selected(($filters['channel'] ?? '') === $k)>{{ $lbl }}</option>
        @endforeach
    </select>
    <select name="status" class="px-3 py-2 rounded-lg border border-border-subtle text-[13px] bg-surface-white">
        <option value="">Semua Status</option>
        @foreach($statuses as $k => $lbl)
            <option value="{{ $k }}" @selected(($filters['status'] ?? '') === $k)>{{ $lbl }}</option>
        @endforeach
    </select>
    <button type="submit" class="px-4 py-2 rounded-lg border border-border-subtle bg-surface-white text-[13px] font-semibold hover:border-primary">Filter</button>
</form>

<!-- Tabel Log -->
<div class="bg-surface-white border border-border-subtle rounded-[16px] overflow-x-auto">
    <table class="w-full text-left text-[13px] min-w-[780px]">
        <thead>
            <tr class="border-b border-border-subtle bg-[#fbf9f9] text-on-surface-variant text-[11px] uppercase tracking-wider">
                <th class="py-3 px-4">Waktu</th>
                <th class="py-3 px-4">Saluran</th>
                <th class="py-3 px-4">Penerima</th>
                <th class="py-3 px-4">Judul &amp; Event</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-border-subtle">
            @forelse($logs as $log)
            <tr>
                <td class="py-3 px-4 whitespace-nowrap text-xs text-on-surface-variant">
                    {{ $log->created_at->format('d/m/Y H:i') }}
                    <div class="text-[11px]">Percobaan: {{ $log->attempts }}</div>
                </td>
                <td class="py-3 px-4 whitespace-nowrap">
                    <span class="font-semibold">{{ $channels[$log->channel] ?? $log->channel }}</span>
                    @if($log->driver)<div class="text-[11px] text-on-surface-variant">{{ $log->driver }}</div>@endif
                </td>
                <td class="py-3 px-4">
                    <div class="font-mono text-xs break-all">{{ $log->recipient ?: '-' }}</div>
                    @if($log->user)<div class="text-[11px] text-on-surface-variant">{{ $log->user->full_name }}</div>@endif
                </td>
                <td class="py-3 px-4 max-w-xs">
                    <div class="font-semibold text-on-surface truncate">{{ $log->title }}</div>
                    <div class="text-[11px] text-on-surface-variant font-mono">{{ $log->event_key }}</div>
                    @if($log->error_message)
                        <div class="text-[11px] text-rose-700 mt-1 break-words">{{ $log->error_message }}</div>
                    @endif
                </td>
                <td class="py-3 px-4 whitespace-nowrap">
                    @php
                        $badge = match ($log->status) {
                            'sent' => 'bg-emerald-100 text-emerald-800',
                            'failed' => 'bg-rose-100 text-rose-800',
                            'queued' => 'bg-amber-100 text-amber-800',
                            default => 'bg-gray-100 text-gray-700',
                        };
                    @endphp
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $badge }}">
                        {{ $statuses[$log->status] ?? $log->status }}
                    </span>
                </td>
                <td class="py-3 px-4 text-right whitespace-nowrap">
                    @if(in_array($log->status, ['failed', 'skipped'], true))
                    <form method="POST" action="{{ route('admin.settings.notifications.retry', $log->id) }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1 rounded-full border border-primary text-primary text-xs font-semibold hover:bg-primary hover:text-white transition-colors">
                            Kirim Ulang
                        </button>
                    </form>
                    @else
                        <span class="text-xs text-on-surface-variant">{{ $log->sent_at?->format('H:i') ?: '-' }}</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="py-8 text-center text-on-surface-variant">Belum ada log pengiriman notifikasi eksternal.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($logs->hasPages())
<div class="mt-4">{{ $logs->links() }}</div>
@endif
@endsection
