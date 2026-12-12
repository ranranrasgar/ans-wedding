@extends('layouts.main')

@section('content')
<div class="bg-surface-white pb-xl pt-6 md:pt-16">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter">

        @include('components.paket-stepper', ['currentStep' => $steps->count() + 1])

        <h2 class="font-display-lg text-3xl md:text-[56px] text-primary">Review & Ringkasan</h2>
        <hr class="border-t-[3px] border-primary mt-4 mb-8 md:mt-6 md:mb-12">

        <div class="flex flex-col lg:flex-row gap-8 lg:gap-10 items-start">

            <!-- Detail Pilihan -->
            <div class="w-full lg:w-2/3">
                <h3 class="font-headline-md text-headline-md text-on-surface mb-6 md:mb-8">Detail Pilihan Vendor</h3>

                <div class="space-y-4 md:space-y-6">
                    @foreach($steps as $step)
                    @php $chosen = $selection->get($step->id); @endphp
                    <div class="bg-surface-white border border-border-subtle rounded-2xl md:rounded-3xl p-4 md:p-6 shadow-sm flex items-center gap-4 md:gap-6">
                        <div class="w-20 h-20 md:w-40 md:h-28 rounded-xl md:rounded-2xl overflow-hidden flex-shrink-0 bg-surface-dim">
                            @if($chosen && ($image = $chosen->media->sortBy('sort_order')->first()))
                            <img src="{{ $image->url }}" alt="{{ $chosen->name }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="flex-1 min-w-0 text-left">
                            <span class="font-label-sm text-[11px] md:text-label-sm text-on-surface-variant uppercase tracking-wider">{{ $step->name }}</span>
                            @if($chosen)
                            <h4 class="font-headline-sm text-base md:text-headline-sm text-on-surface mb-0.5 truncate">{{ $chosen->name }}</h4>
                            <p class="font-body-sm text-xs md:text-body-sm text-on-surface-variant">{{ $chosen->vendor->name }} · Rp {{ number_format($chosen->price, 0, ',', '.') }}@if($chosen->unit) / {{ $chosen->unit }}@endif</p>
                            @else
                            <p class="font-body-sm text-xs md:text-body-sm text-on-surface-variant">Belum dipilih</p>
                            @endif
                        </div>
                        <a href="{{ url('/paket/custom/' . $step->slug) }}" class="font-label-sm text-xs md:text-label-sm text-on-surface-variant underline hover:text-primary transition-colors shrink-0">{{ $chosen ? 'Ubah' : 'Pilih' }}</a>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Estimasi Total -->
            <aside class="w-full lg:w-1/3">
                <div class="bg-surface-white border border-border-subtle rounded-3xl p-6 lg:p-8 sticky top-24 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                    <h3 class="font-headline-lg text-headline-lg text-on-surface mb-8">Estimasi Total</h3>

                    <div class="space-y-4 mb-8">
                        @forelse($selection as $chosen)
                        <div class="flex justify-between items-center gap-4">
                            <span class="font-body-sm text-body-sm text-on-surface-variant">{{ $steps->firstWhere('id', $chosen->category_id)->name }}</span>
                            <span class="font-label-md text-label-md text-on-surface">Rp {{ number_format($chosen->price, 0, ',', '.') }}</span>
                        </div>
                        @empty
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada layanan yang dipilih.</p>
                        @endforelse
                    </div>

                    <div class="border-t border-border-subtle pt-6">
                        <div class="flex justify-between items-end mb-2">
                            <span class="font-label-md text-label-md text-on-surface pb-1.5">Total Sementara</span>
                            <span class="font-headline-lg text-headline-lg text-primary whitespace-nowrap">Rp {{ number_format($selection->sum('price'), 0, ',', '.') }}</span>
                        </div>
                        <p class="text-right text-[10px] text-on-surface-variant mb-10">*Estimasi awal berdasarkan harga dasar tiap layanan</p>

                        <div class="space-y-3">
                            @if($selection->isNotEmpty())
                            <a href="{{ url('/checkout') }}" class="block w-full bg-primary hover:bg-primary-container text-on-primary text-center font-label-md text-label-md py-4 rounded-full transition-colors">
                                Lanjut ke Pemesanan
                            </a>
                            @guest
                            <a href="{{ route('register') }}" class="block w-full border border-primary text-primary hover:bg-primary hover:text-on-primary text-center font-label-md text-xs md:text-label-md py-3 rounded-full transition-colors">
                                Belum Punya Akun? Daftar &amp; Lanjut Bayar
                            </a>
                            @endguest
                            <form method="POST" action="{{ url('/paket/custom') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full border border-border-subtle hover:bg-surface-variant text-on-surface font-label-md text-label-md py-4 rounded-full transition-colors">Mulai Ulang</button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </aside>

        </div>
    </div>
</div>
@endsection
