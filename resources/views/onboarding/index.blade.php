@extends('layouts.main')

@section('content')
@php
    $budgets = \App\Support\WeddingPlan::BUDGETS;
    $styles = \App\Support\WeddingPlan::STYLES;
@endphp
<style>
    .ob { max-width: 560px; margin: 0 auto; padding: 32px 18px 48px; }
    .ob-progress { display: flex; gap: 6px; margin-bottom: 26px; }
    .ob-progress span { flex: 1; height: 3px; border-radius: 3px; background: #EDE2E3; transition: background .2s; }
    .ob-progress span.on { background: #470519; }
    .ob h1 { font-family: 'Playfair Display', serif; font-size: 28px; line-height: 1.2; color: #470519; }
    .ob .sub { font-size: 14px; color: #8a7a7d; margin-top: 6px; }
    .ob-opts { display: grid; gap: 10px; margin-top: 22px; }
    .ob-opt { display: flex; align-items: center; gap: 12px; width: 100%; padding: 15px 16px; border-radius: 14px; border: 1px solid #EDE2E3; background: #fff; font-size: 15px; color: #2a1c1f; text-align: left; }
    .ob-opt.on { border-color: #470519; box-shadow: inset 0 0 0 1px #470519; }
    .ob-opt .material-symbols-outlined { color: #470519; font-variation-settings: 'wght' 300; }
    .ob-in { width: 100%; margin-top: 22px; padding: 15px 16px; border-radius: 14px; border: 1px solid #EDE2E3; background: #fff; font-size: 16px; }
    .ob-nav { display: flex; gap: 10px; margin-top: 28px; }
    .ob-nav button { flex: 1; padding: 14px; border-radius: 14px; font-weight: 600; font-size: 15px; }
    .ob-next { background: #470519; color: #fff; border: 0; }
    .ob-next:disabled { opacity: .35; }
    .ob-back { background: transparent; border: 1px solid #E3D4D6; color: #470519; }
</style>
<div class="ob" x-data="{ step: 1, date: @js(old('wedding_date', $profile?->wedding_date?->toDateString())), budget: @js(old('budget', $budgetKey)),
        guests: @js(old('guest_count', $profile?->guest_count)), style: @js(old('wedding_style', array_key_exists((string) $profile?->wedding_style, $styles) ? $profile->wedding_style : null)),
        ok() { return [true, !!this.budget, this.guests >= 10, !!this.style][this.step - 1] } }">
    <div class="ob-progress"><template x-for="i in 4"><span :class="i <= step && 'on'"></span></template></div>

    @if($errors->any())<div style="margin-bottom:16px;color:#B91C1C;font-size:13px">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif

    <form method="POST" action="{{ route('onboarding.store') }}">
        @csrf
        <input type="hidden" name="budget" :value="budget"><input type="hidden" name="wedding_style" :value="style">

        <section x-show="step === 1">
            <p class="sub">Langkah 1 dari 4</p>
            <h1>Kapan Anda akan menikah?</h1>
            <p class="sub">Belum pasti? Lewati saja, bisa diisi nanti.</p>
            <input type="date" name="wedding_date" x-model="date" min="{{ now()->addDay()->toDateString() }}" class="ob-in">
        </section>

        <section x-show="step === 2" x-cloak>
            <p class="sub">Langkah 2 dari 4</p>
            <h1>Berapa perkiraan anggaran Anda?</h1>
            <div class="ob-opts">
                @foreach($budgets as $key => $b)
                <button type="button" class="ob-opt" :class="budget === @js($key) && 'on'" @click="budget = @js($key)">
                    <span class="material-symbols-outlined" x-text="budget === @js($key) ? 'radio_button_checked' : 'radio_button_unchecked'">radio_button_unchecked</span>{{ $b['label'] }}
                </button>
                @endforeach
            </div>
        </section>

        <section x-show="step === 3" x-cloak>
            <p class="sub">Langkah 3 dari 4</p>
            <h1>Berapa tamu yang diundang?</h1>
            <input type="number" name="guest_count" x-model.number="guests" min="10" max="10000" placeholder="Contoh: 300" class="ob-in" inputmode="numeric">
            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:12px">
                @foreach([100, 300, 500, 1000] as $n)
                <button type="button" @click="guests = {{ $n }}" style="padding:8px 14px;border-radius:999px;border:1px solid #EDE2E3;background:#fff;font-size:13px">{{ $n }} tamu</button>
                @endforeach
            </div>
        </section>

        <section x-show="step === 4" x-cloak>
            <p class="sub">Langkah 4 dari 4</p>
            <h1>Seperti apa gaya pernikahan Anda?</h1>
            <div class="ob-opts" style="grid-template-columns:1fr 1fr">
                @foreach($styles as $key => $st)
                <button type="button" class="ob-opt" :class="style === @js($key) && 'on'" @click="style = @js($key)">
                    <span class="material-symbols-outlined">{{ $st['icon'] }}</span>{{ $st['label'] }}
                </button>
                @endforeach
            </div>
        </section>

        <div class="ob-nav">
            <button type="button" class="ob-back" x-show="step > 1" @click="step--">Kembali</button>
            <button type="button" class="ob-next" x-show="step < 4" :disabled="!ok()" @click="step++" x-text="step === 1 && !date ? 'Lewati' : 'Lanjut'">Lanjut</button>
            <button type="submit" class="ob-next" x-show="step === 4" x-cloak :disabled="!ok()">Lihat Rencana Saya</button>
        </div>
    </form>
</div>
@endsection
