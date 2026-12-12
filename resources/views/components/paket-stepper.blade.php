{{-- Param: $steps (koleksi kategori), $currentStep (1-based; count($steps)+1 = Review) --}}
@php
    $labels = $steps->pluck('name', 'slug')->all() + ['review' => 'Review'];
    $currentLabel = array_values($labels)[$currentStep - 1] ?? '';
@endphp

<div class="mb-8 md:mb-14 text-center">
    <h1 class="font-display-md text-3xl md:text-display-md text-primary mb-2">Bangun Pernikahanmu</h1>
    <p class="font-body-md text-sm md:text-body-md text-on-surface-variant mb-4 md:mb-12">Pilih satu atau lebih layanan dari tiap kategori, atau lewati yang tidak Anda perlukan.</p>

    <div class="md:hidden inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-surface-container text-primary font-label-sm text-xs mb-4">
        Langkah {{ $currentStep }} dari {{ count($labels) }} · {{ $currentLabel }}
    </div>

    <div class="overflow-x-auto pb-2 -mx-4 px-4 md:mx-0 md:px-0">
        <div class="flex items-start justify-start md:justify-between min-w-max md:min-w-0 w-full max-w-4xl mx-auto gap-4 md:gap-0 relative">
            <div class="hidden md:block absolute left-0 top-6 w-full h-px bg-border-subtle -z-10"></div>

            @foreach(array_keys($labels) as $i => $slug)
                @php $index = $i + 1; $label = $labels[$slug]; @endphp
                <a href="{{ url('/paket/custom/' . $slug) }}" class="flex flex-col items-center gap-1.5 md:gap-2 px-1.5 md:px-2 bg-[#FFFDFB] shrink-0 min-w-[68px] md:min-w-0">
                    @if($index < $currentStep)
                        <div class="w-9 h-9 md:w-12 md:h-12 rounded-full bg-primary text-on-primary flex items-center justify-center shadow-md">
                            <span class="material-symbols-outlined text-[18px] md:text-[20px]">check</span>
                        </div>
                        <span class="font-label-sm text-[11px] md:text-label-sm text-on-surface whitespace-nowrap">{{ $label }}</span>
                    @elseif($index == $currentStep)
                        <div class="w-9 h-9 md:w-12 md:h-12 rounded-full border-2 border-primary bg-[#FFFDFB] text-primary flex items-center justify-center font-headline-sm text-sm md:text-headline-sm shadow-md">{{ $index }}</div>
                        <span class="font-label-sm text-[11px] md:text-label-sm text-primary font-bold whitespace-nowrap">{{ $label }}</span>
                    @else
                        <div class="w-9 h-9 md:w-12 md:h-12 rounded-full border border-border-subtle bg-[#FFFDFB] text-outline-variant flex items-center justify-center font-headline-sm text-sm md:text-headline-sm">{{ $index }}</div>
                        <span class="font-label-sm text-[11px] md:text-label-sm text-outline-variant whitespace-nowrap">{{ $label }}</span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</div>
