@php
    $steps = [
        1 => 'Catering',
        2 => 'Dekorasi',
        3 => 'Makeup',
        4 => 'Foto',
        5 => 'Hiburan',
        6 => 'Review'
    ];
@endphp

<div class="mb-14 text-center">
    <h1 class="font-display-md text-display-md text-primary mb-2">Bangun Pernikahanmu</h1>
    <p class="font-body-md text-body-md text-on-surface-variant mb-12">Personalisasi setiap detail untuk hari istimewa Anda.</p>
    
    <!-- Horizontal Stepper 6 Steps -->
    <div class="flex items-center justify-between w-full max-w-4xl mx-auto relative">
        <!-- Connecting Line -->
        <div class="absolute left-0 top-6 w-full h-px bg-border-subtle -z-10"></div>
        
        @foreach($steps as $index => $label)
            <div class="flex flex-col items-center gap-2 px-2 bg-[#FFFDFB]">
                @if($index < $currentStep)
                    <!-- Completed Step -->
                    <div class="w-12 h-12 rounded-full bg-primary text-on-primary flex items-center justify-center shadow-md">
                        <span class="material-symbols-outlined text-[20px]">check</span>
                    </div>
                    <span class="font-label-sm text-label-sm text-on-surface">{{ $label }}</span>
                
                @elseif($index == $currentStep)
                    <!-- Active Step -->
                    <div class="w-12 h-12 rounded-full border-2 border-primary bg-[#FFFDFB] text-primary flex items-center justify-center font-headline-sm text-headline-sm shadow-md">
                        {{ $index }}
                    </div>
                    <span class="font-label-sm text-label-sm text-primary font-bold">{{ $label }}</span>
                
                @else
                    <!-- Pending Step -->
                    <div class="w-12 h-12 rounded-full border border-border-subtle bg-[#FFFDFB] text-outline-variant flex items-center justify-center font-headline-sm text-headline-sm">
                        {{ $index }}
                    </div>
                    <span class="font-label-sm text-label-sm text-outline-variant">{{ $label }}</span>
                @endif
            </div>
        @endforeach

    </div>
</div>
