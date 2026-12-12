{{-- Baris tabel booking untuk admin. Param: $bookings --}}
@php
    $statusTone = ['pending_payment' => 'warn', 'confirmed' => 'ok', 'in_preparation' => 'ok', 'completed' => 'muted', 'cancelled' => 'bad', 'refunded' => 'bad'];
@endphp
<table class="w-full text-left text-[13px]">
    <thead>
        <tr class="text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-border-subtle">
            <th class="py-3 pr-4 font-semibold">Booking</th>
            <th class="py-3 pr-4 font-semibold">Pasangan</th>
            <th class="py-3 pr-4 font-semibold">Vendor</th>
            <th class="py-3 pr-4 font-semibold text-right">Total</th>
            <th class="py-3 pr-4 font-semibold text-right">Dibayar</th>
            <th class="py-3 font-semibold">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($bookings as $booking)
        <tr class="border-b border-border-subtle last:border-0 hover:bg-[#fbf9f9]">
            <td class="py-3 pr-4">
                <a href="{{ url('/admin/bookings/' . $booking->booking_number) }}" class="font-semibold text-[#6F1D33] hover:underline">{{ $booking->booking_number }}</a>
                <div class="text-on-surface-variant">{{ $booking->wedding_date->translatedFormat('d M Y') }}</div>
            </td>
            <td class="py-3 pr-4">{{ $booking->weddingProfile?->bride_name }} & {{ $booking->weddingProfile?->groom_name }}</td>
            <td class="py-3 pr-4">{{ $booking->vendor?->name }}</td>
            <td class="py-3 pr-4 text-right whitespace-nowrap">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
            <td class="py-3 pr-4 text-right whitespace-nowrap">Rp {{ number_format($booking->paid_amount, 0, ',', '.') }}</td>
            <td class="py-3">@include('admin._badge', ['text' => $booking->statusLabel(), 'tone' => $statusTone[$booking->status] ?? 'muted'])</td>
        </tr>
        @empty
        <tr><td colspan="6" class="py-6 text-center text-on-surface-variant">Belum ada booking.</td></tr>
        @endforelse
    </tbody>
</table>
