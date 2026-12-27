@extends('layouts.admin')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $f = 'w-full px-3 py-2 rounded-xl bg-surface-white border border-border-subtle focus:outline-none focus:border-[#6F1D33] text-[13px]';
    $p = $editing;
@endphp
<div class="mb-8">
    <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519]">Promo & Kode Kupon</h2>
    <p class="text-[13px] text-on-surface-variant">Promo semua vendor ditanggung platform (vendor tetap menerima harga penuh). Promo khusus satu vendor ditanggung vendor tersebut.</p>
</div>

@include('admin._flash')

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
    <section class="xl:col-span-2 bg-surface-white border border-border-subtle rounded-2xl p-6 overflow-x-auto">
        <table class="w-full text-left text-[13px] min-w-[720px]">
            <thead><tr class="text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-border-subtle">
                <th class="py-2 pr-4">Kode</th><th class="py-2 pr-4">Potongan</th><th class="py-2 pr-4">Berlaku</th><th class="py-2 pr-4">Dipakai</th><th class="py-2 pr-4">Status</th><th class="py-2"></th>
            </tr></thead>
            <tbody>
            @forelse($promos as $promo)
                <tr class="border-b border-border-subtle last:border-0 align-top">
                    <td class="py-3 pr-4"><span class="font-mono font-semibold text-[#470519]">{{ $promo->code }}</span><div class="text-on-surface-variant">{{ $promo->name }}</div></td>
                    <td class="py-3 pr-4">{{ $promo->label() }}<div class="text-on-surface-variant">{{ $promo->vendor ? 'Ditanggung ' . $promo->vendor->name : 'Ditanggung platform' }}{{ $promo->min_order ? ' · min ' . $rp($promo->min_order) : '' }}</div></td>
                    <td class="py-3 pr-4 whitespace-nowrap">{{ $promo->starts_at?->translatedFormat('d M Y') ?? 'Sekarang' }} – {{ $promo->ends_at?->translatedFormat('d M Y') ?? 'Seterusnya' }}</td>
                    <td class="py-3 pr-4 whitespace-nowrap">{{ $promo->usages_count }}{{ $promo->quota ? ' / ' . $promo->quota : '' }}<div class="text-on-surface-variant">{{ $rp($promo->usages_sum_discount_amount) }}</div></td>
                    <td class="py-3 pr-4">@include('admin._badge', ['text' => $promo->is_active ? 'Aktif' : 'Nonaktif', 'tone' => $promo->is_active ? 'ok' : 'muted'])</td>
                    <td class="py-3 whitespace-nowrap text-right">
                        <a href="{{ route('admin.promos.edit', $promo->id) }}" class="text-[#6F1D33] font-semibold hover:underline">Ubah</a>
                        <form method="POST" action="{{ route('admin.promos.toggle', $promo->id) }}" class="inline">@csrf @method('PATCH')<button class="ml-3 text-on-surface-variant hover:text-[#6F1D33]">{{ $promo->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
                        @if($promo->usages_count === 0)
                        <form method="POST" action="{{ route('admin.promos.destroy', $promo->id) }}" class="inline" onsubmit="return confirm('Hapus promo ini?')">@csrf @method('DELETE')<button class="ml-3 text-red-700">Hapus</button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-6 text-center text-on-surface-variant">Belum ada promo.</td></tr>
            @endforelse
            </tbody>
        </table>
    </section>

    <section class="bg-surface-white border border-border-subtle rounded-2xl p-6 text-[13px]">
        <h3 class="font-['Playfair_Display'] text-[18px] font-bold text-[#470519] mb-3">{{ $p ? 'Ubah ' . $p->code : 'Promo Baru' }}</h3>
        <form method="POST" action="{{ $p ? route('admin.promos.update', $p->id) : route('admin.promos.store') }}" class="grid gap-3" x-data="{ type: @js(old('discount_type', $p->discount_type ?? 'percent')) }">
            @csrf @if($p) @method('PUT') @endif
            @if($errors->any())<div class="text-red-700">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
            <label class="grid gap-1">Kode<input name="code" value="{{ old('code', $p->code ?? '') }}" required class="{{ $f }} uppercase font-mono" placeholder="NIKAHHEMAT"></label>
            <label class="grid gap-1">Nama promo<input name="name" value="{{ old('name', $p->name ?? '') }}" required class="{{ $f }}"></label>
            <div class="grid grid-cols-2 gap-3">
                <label class="grid gap-1">Jenis
                    <select name="discount_type" x-model="type" class="{{ $f }}"><option value="percent">Persen</option><option value="fixed">Nominal (Rp)</option></select>
                </label>
                <label class="grid gap-1"><span x-text="type === 'percent' ? 'Besar (%)' : 'Besar (Rp)'">Besar</span><input type="number" name="discount_value" value="{{ old('discount_value', $p->discount_value ?? '') }}" required min="1" class="{{ $f }}"></label>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <label class="grid gap-1" x-show="type === 'percent'">Maks potongan (Rp)<input type="number" name="max_discount" value="{{ old('max_discount', $p->max_discount ?? '') }}" min="1" class="{{ $f }}"></label>
                <label class="grid gap-1">Min. belanja (Rp)<input type="number" name="min_order" value="{{ old('min_order', $p->min_order ?? 0) }}" min="0" class="{{ $f }}"></label>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <label class="grid gap-1">Kuota total<input type="number" name="quota" value="{{ old('quota', $p->quota ?? '') }}" min="1" placeholder="Tanpa batas" class="{{ $f }}"></label>
                <label class="grid gap-1">Per customer<input type="number" name="per_user_limit" value="{{ old('per_user_limit', $p->per_user_limit ?? 1) }}" min="1" required class="{{ $f }}"></label>
            </div>
            <label class="grid gap-1">Berlaku untuk
                <select name="vendor_id" class="{{ $f }}">
                    <option value="">Semua vendor (ditanggung platform)</option>
                    @foreach($vendors as $v)<option value="{{ $v->id }}" @selected(old('vendor_id', $p->vendor_id ?? '') === $v->id)>{{ $v->name }} (ditanggung vendor)</option>@endforeach
                </select>
            </label>
            <div class="grid grid-cols-2 gap-3">
                <label class="grid gap-1">Mulai<input type="date" name="starts_at" value="{{ old('starts_at', $p?->starts_at?->toDateString()) }}" class="{{ $f }}"></label>
                <label class="grid gap-1">Berakhir<input type="date" name="ends_at" value="{{ old('ends_at', $p?->ends_at?->toDateString()) }}" class="{{ $f }}"></label>
            </div>
            <label class="grid gap-1">Keterangan<textarea name="description" rows="2" class="{{ $f }}">{{ old('description', $p->description ?? '') }}</textarea></label>
            <div class="flex gap-3 items-center">
                <button class="px-5 py-2 rounded-full bg-[#6F1D33] text-white font-semibold">{{ $p ? 'Simpan Perubahan' : 'Buat Promo' }}</button>
                @if($p)<a href="{{ route('admin.promos') }}" class="text-on-surface-variant">Batal</a>@endif
            </div>
        </form>
    </section>
</div>
@endsection
