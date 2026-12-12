{{-- Param: $steps (koleksi kategori), $currentStep (1-based; count($steps)+1 = Review) --}}
@php
    $labels = $steps->pluck('name', 'slug')->all() + ['review' => 'Review'];
@endphp

<div class="mb-14 text-center">
    <h1 class="font-display-md text-display-md text-primary mb-2">Bangun Pernikahanmu</h1>
    <p class="font-body-md text-body-md text-on-surface-variant mb-12">Pilih satu layanan dari tiap kategori, atau lewati yang tidak Anda perlukan.</p>

    <div class="flex items-center justify-between w-full max-w-4xl mx-auto relative">
        <div class="absolute left-0 top-6 w-full h-px bg-border-subtle -z-10"></div>

        @foreach(array_keys($labels) as $i => $slug)
            @php $index = $i + 1; $label = $labels[$slug]; @endphp
            <a href="{{ url('/paket/custom/' . $slug) }}" class="flex flex-col items-center gap-2 px-2 bg-[#FFFDFB]">
                @if($index < $currentStep)
                    <div class="w-12 h-12 rounded-full bg-primary text-on-primary flex items-center justify-center shadow-md">
                        <span class="material-symbols-outlined text-[20px]">check</span>
                    </div>
                    <span class="font-label-sm text-label-sm text-on-surface">{{ $label }}</span>
                @elseif($index == $currentStep)
                    <div class="w-12 h-12 rounded-full border-2 border-primary bg-[#FFFDFB] text-primary flex items-center justify-center font-headline-sm text-headline-sm shadow-md">{{ $index }}</div>
                    <span class="font-label-sm text-label-sm text-primary font-bold">{{ $label }}</span>
                @else
                    <div class="w-12 h-12 rounded-full border border-border-subtle bg-[#FFFDFB] text-outline-variant flex items-center justify-center font-headline-sm text-headline-sm">{{ $index }}</div>
                    <span class="font-label-sm text-label-sm text-outline-variant">{{ $label }}</span>
                @endif
            </a>
        @endforeach
    </div>
</div>
