@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519]">Manajemen Client</h2>
    <p class="text-[13px] text-on-surface-variant">{{ $clients->total() }} klien terdaftar.</p>
</div>

<form method="GET" class="flex gap-3 mb-6">
    <input type="text" name="q" value="{{ $term }}" placeholder="Cari nama atau email..." class="px-4 py-2 rounded-full bg-surface-white border border-border-subtle focus:outline-none focus:border-[#6F1D33] text-[13px] w-72">
    <button class="px-5 py-2 rounded-full bg-[#6F1D33] text-white text-[13px] font-semibold">Cari</button>
</form>

<div class="bg-surface-white border border-border-subtle rounded-2xl p-6 overflow-x-auto">
    <table class="w-full text-left text-[13px]">
        <thead>
            <tr class="text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-border-subtle">
                <th class="py-3 pr-4 font-semibold">Nama</th>
                <th class="py-3 pr-4 font-semibold">Kontak</th>
                <th class="py-3 pr-4 font-semibold">Rencana Pernikahan</th>
                <th class="py-3 pr-4 font-semibold text-right">Booking</th>
                <th class="py-3 font-semibold">Bergabung</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clients as $client)
            @php $profile = $client->weddingProfiles->first(); @endphp
            <tr class="border-b border-border-subtle last:border-0 hover:bg-[#fbf9f9]">
                <td class="py-3 pr-4"><a href="{{ route('admin.clients.show', $client->id) }}" class="font-semibold text-[#6F1D33] hover:underline">{{ $client->full_name }}</a></td>
                <td class="py-3 pr-4">{{ $client->email }}<div class="text-on-surface-variant">{{ $client->phone }}</div></td>
                <td class="py-3 pr-4">
                    @if($profile)
                    {{ $profile->bride_name }} & {{ $profile->groom_name }}
                    <div class="text-on-surface-variant">{{ $profile->wedding_date?->translatedFormat('d M Y') }}</div>
                    @else
                    <span class="text-on-surface-variant">Belum ada</span>
                    @endif
                </td>
                <td class="py-3 pr-4 text-right">{{ $client->bookings_count }}</td>
                <td class="py-3 text-on-surface-variant">{{ $client->created_at->translatedFormat('d M Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="py-6 text-center text-on-surface-variant">Tidak ada klien yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $clients->links() }}</div>
@endsection
