@php
    $avg = round((float) ($rating ?? 0), 1);
    $count = (int) ($count ?? 0);
    $full = max(0, min(5, (int) round($avg)));
@endphp
<div class="inline-flex items-center gap-1.5 text-xs {{ $class ?? '' }}">
    <span class="text-secondary tracking-tight text-[14px] leading-none" aria-label="Rating {{ number_format($avg, 1) }} dari 5">
        {{ str_repeat('★', $full) }}<span class="text-outline-variant">{{ str_repeat('★', 5 - $full) }}</span>
    </span>
    <span class="font-semibold text-on-surface">{{ number_format($avg, 1) }}</span>
    @if($count > 0)
        <span class="text-on-surface-variant">({{ $count }} ulasan)</span>
    @endif
</div>
