{{-- Param: $steps, $selection ([category_id => Collection<Service>]), $nextUrl --}}
@php
    $selectedFlat = $selection->flatten(1);
    $totalEstimate = $selectedFlat->sum('price');
@endphp
<aside class="w-full lg:w-1/3">
    <div class="bg-surface-white border border-border-subtle rounded-2xl p-6 shadow-sm sticky top-24">
        <div class="flex items-center justify-between gap-2 mb-6">
            <h3 class="font-headline-md text-headline-md text-primary">Ringkasan Pilihan</h3>
            @if($selectedFlat->isNotEmpty())
            <span class="px-2.5 py-0.5 rounded-full bg-surface-container text-primary text-[11px] font-semibold">{{ $selectedFlat->count() }} layanan</span>
            @endif
        </div>

        <div class="space-y-4 mb-6">
            @foreach($steps as $step)
            @php $items = $selection->get($step->id, collect()); @endphp
            <div class="border-b border-border-subtle pb-4">
                <div class="flex justify-between items-start mb-1">
                    <span class="font-label-sm text-label-sm text-on-surface uppercase tracking-wider">
                        {{ $step->name }}@if($items->count() > 1) <span class="text-primary">({{ $items->count() }})</span>@endif
                    </span>
                    <span class="font-label-sm text-label-sm text-on-surface whitespace-nowrap">{{ $items->isNotEmpty() ? 'Rp ' . number_format($items->sum('price'), 0, ',', '.') : '-' }}</span>
                </div>
                @if($items->isEmpty())
                <p class="font-body-sm text-body-sm text-on-surface-variant">Belum dipilih</p>
                @else
                <ul class="space-y-1">
                    @foreach($items as $item)
                    <li class="font-body-sm text-body-sm text-on-surface-variant flex justify-between gap-2">
                        <span class="truncate">{{ $item->name }}</span>
                        @if($items->count() > 1)
                        <span class="text-[11px] shrink-0">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                        @endif
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>
            @endforeach
        </div>

        <div>
            <div class="flex justify-between items-end mb-6">
                <span class="font-label-sm text-label-sm text-on-surface">Estimasi Total</span>
                <span class="font-headline-md text-headline-md text-primary">Rp {{ number_format($totalEstimate, 0, ',', '.') }}</span>
            </div>
            <a href="{{ $nextUrl }}" class="block w-full bg-primary hover:bg-primary-container text-on-primary text-center font-label-md text-label-md py-4 rounded-lg transition-colors">
                Lanjut &rarr;
            </a>
        </div>
    </div>
</aside>
