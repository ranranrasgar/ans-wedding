{{-- Label status kecil. Param: $text, $tone (ok|warn|bad|muted) --}}
@php
    $tones = [
        'ok' => 'bg-[#E3F1E6] text-[#1E5B2D]',
        'warn' => 'bg-[#FFF1D6] text-[#7A4B00]',
        'bad' => 'bg-[#FFE1E1] text-[#93000A]',
        'muted' => 'bg-surface-variant text-on-surface-variant',
    ];
@endphp
<span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-semibold whitespace-nowrap {{ $tones[$tone ?? 'muted'] }}">{{ $text }}</span>
