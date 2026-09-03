<aside class="w-full lg:w-1/3">
    <div class="bg-surface-white border border-border-subtle rounded-2xl p-6 shadow-sm sticky top-24">
        <h3 class="font-headline-md text-headline-md text-primary mb-6">Ringkasan Pilihan</h3>
        
        <div class="space-y-4 mb-6">
            <!-- Catering -->
            <div class="border-b border-border-subtle pb-4">
                <div class="flex justify-between items-start mb-1">
                    <span class="font-label-sm text-label-sm text-on-surface uppercase tracking-wider">Catering</span>
                    <span class="font-label-sm text-label-sm text-on-surface">{{ $cateringPrice ?? 'Rp 0' }}</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $cateringName ?? 'Belum dipilih' }}</p>
            </div>
            
            <!-- Dekorasi -->
            <div class="border-b border-border-subtle pb-4">
                <div class="flex justify-between items-start mb-1">
                    <span class="font-label-sm text-label-sm text-on-surface uppercase tracking-wider">Dekorasi</span>
                    <span class="font-label-sm text-label-sm text-on-surface">{{ $dekorasiPrice ?? '-' }}</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $dekorasiName ?? '' }}</p>
            </div>

            <!-- Makeup & Busana -->
            <div class="border-b border-border-subtle pb-4">
                <div class="flex justify-between items-start mb-1">
                    <span class="font-label-sm text-label-sm text-on-surface uppercase tracking-wider">Makeup</span>
                    <span class="font-label-sm text-label-sm text-on-surface">{{ $makeupPrice ?? '-' }}</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $makeupName ?? '' }}</p>
            </div>

            <!-- Dokumentasi -->
            <div class="border-b border-border-subtle pb-4">
                <div class="flex justify-between items-start mb-1">
                    <span class="font-label-sm text-label-sm text-on-surface uppercase tracking-wider">Foto</span>
                    <span class="font-label-sm text-label-sm text-on-surface">{{ $dokumentasiPrice ?? '-' }}</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $dokumentasiName ?? '' }}</p>
            </div>

            <!-- Hiburan -->
            <div class="border-b border-border-subtle pb-4">
                <div class="flex justify-between items-start mb-1">
                    <span class="font-label-sm text-label-sm text-on-surface uppercase tracking-wider">Hiburan</span>
                    <span class="font-label-sm text-label-sm text-on-surface">{{ $hiburanPrice ?? '-' }}</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $hiburanName ?? '' }}</p>
            </div>
        </div>

        <!-- Total & Action -->
        <div>
            <div class="flex justify-between items-end mb-6">
                <span class="font-label-sm text-label-sm text-on-surface">Estimasi Total</span>
                <span class="font-headline-md text-headline-md text-primary">{{ $totalPrice ?? 'Rp 0' }}</span>
            </div>
            <!-- Action Button -->
            <a href="{{ $nextUrl ?? '#' }}" class="block w-full bg-primary hover:bg-primary-container text-on-primary text-center font-label-md text-label-md py-4 rounded-lg transition-colors">
                Lanjutkan ke {{ $nextStepName ?? 'Selanjutnya' }} &rarr;
            </a>
        </div>
    </div>
</aside>
