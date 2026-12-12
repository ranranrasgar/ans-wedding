{{-- Param: $steps, $selection ([category_id => Service]), $nextUrl --}}
<aside class="w-full lg:w-1/3">
    <div class="bg-surface-white border border-border-subtle rounded-2xl p-6 shadow-sm sticky top-24">
        <h3 class="font-headline-md text-headline-md text-primary mb-6">Ringkasan Pilihan</h3>

        <div class="space-y-4 mb-6">
            @foreach($steps as $step)
            @php $chosen = $selection->get($step->id); @endphp
            <div class="border-b border-border-subtle pb-4">
                <div class="flex justify-between items-start mb-1">
                    <span class="font-label-sm text-label-sm text-on-surface uppercase tracking-wider">{{ $step->name }}</span>
                    <span class="font-label-sm text-label-sm text-on-surface">{{ $chosen ? 'Rp ' . number_format($chosen->price, 0, ',', '.') : '-' }}</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $chosen?->name ?? 'Belum dipilih' }}</p>
            </div>
            @endforeach
        </div>

        <div>
            <div class="flex justify-between items-end mb-6">
                <span class="font-label-sm text-label-sm text-on-surface">Estimasi Total</span>
                <span class="font-headline-md text-headline-md text-primary">Rp {{ number_format($selection->sum('price'), 0, ',', '.') }}</span>
            </div>
            <a href="{{ $nextUrl }}" class="block w-full bg-primary hover:bg-primary-container text-on-primary text-center font-label-md text-label-md py-4 rounded-lg transition-colors">
                Lanjut &rarr;
            </a>
        </div>
    </div>
</aside>
