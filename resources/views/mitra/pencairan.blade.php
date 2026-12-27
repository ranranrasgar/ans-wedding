@extends('layouts.main')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $input = 'bg-surface-white border border-border-subtle rounded px-md py-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary font-body-md text-body-md w-full';
    $verifiedBanks = $bankAccounts->where('verification_status', 'verified');
    $primaryBank = $verifiedBanks->firstWhere('is_primary', true) ?? $verifiedBanks->first();
    $bankTone = ['verified' => 'background:#DCFCE7;color:#14532D', 'pending' => 'background:#FEF3C7;color:#78350F', 'rejected' => 'background:#FEE2E2;color:#7F1D1D'];
@endphp
<div class="max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop">
    @include('mitra._nav')

    <div class="mb-lg">
        <h2 class="font-headline-lg text-headline-lg text-on-surface">Pencairan Dana & Rekening Bank</h2>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
            Setiap pembayaran pelanggan melalui Midtrans diterima rekening platform Ans Wedding dan <strong>ditahan sampai acaranya selesai</strong>. Setelah booking Anda tandai "Selesai" (pada/sesudah hari acara), hak bersihnya pindah ke Saldo Siap Dicairkan.
        </p>
    </div>

    <!-- Ringkasan Saldo -->
    <section class="grid grid-cols-2 lg:grid-cols-5 gap-md mb-xl">
        <div class="bg-surface-white border border-border-subtle rounded-[16px] p-md sm:p-lg min-w-0">
            <p class="font-label-sm text-label-sm text-on-surface-variant">Hak Bersih Total</p>
            <p class="font-headline-lg text-[18px] sm:text-headline-lg text-on-surface mt-1 break-words">{{ $rp($summary['net_earned']) }}</p>
            <p class="text-xs text-on-surface-variant mt-1">Dari bruto {{ $rp($summary['gross_paid'] - $summary['refunded']) }} dikurangi komisi {{ $rp($summary['platform_fee']) }}</p>
        </div>
        <div class="bg-surface-white border border-border-subtle rounded-[16px] p-md sm:p-lg min-w-0">
            <p class="font-label-sm text-label-sm text-on-surface-variant">Ditahan (Acara Belum Selesai)</p>
            <p class="font-headline-lg text-[18px] sm:text-headline-lg text-on-surface mt-1 break-words">{{ $rp($summary['held_balance']) }}</p>
        </div>
        <div class="bg-surface-white border border-border-subtle rounded-[16px] p-md sm:p-lg min-w-0">
            <p class="font-label-sm text-label-sm text-on-surface-variant">Sudah Ditransfer</p>
            <p class="font-headline-lg text-[18px] sm:text-headline-lg text-on-surface mt-1 break-words">{{ $rp($summary['paid_payouts']) }}</p>
        </div>
        <div class="bg-surface-white border border-border-subtle rounded-[16px] p-md sm:p-lg min-w-0">
            <p class="font-label-sm text-label-sm text-on-surface-variant">Sedang Diproses</p>
            <p class="font-headline-lg text-[18px] sm:text-headline-lg text-secondary mt-1 break-words">{{ $rp($summary['pending_payouts']) }}</p>
        </div>
        <div class="col-span-2 lg:col-span-1 bg-surface-white border border-primary/40 rounded-[16px] p-md sm:p-lg min-w-0">
            <p class="font-label-sm text-label-sm text-primary">Saldo Siap Dicairkan</p>
            <p class="font-headline-lg text-[18px] sm:text-headline-lg text-primary mt-1 break-words">{{ $rp($summary['available_balance']) }}</p>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start mb-xl">
        <!-- Form Pengajuan Pencairan -->
        <section class="lg:col-span-5 bg-surface-white border border-border-subtle rounded-[16px] p-lg space-y-md">
            <h3 class="font-headline-md text-headline-md text-primary">Ajukan Pencairan Dana</h3>

            @if($verifiedBanks->isEmpty())
                <p class="font-body-sm text-body-sm text-on-surface-variant bg-surface p-4 rounded-lg border border-border-subtle">
                    {{ $bankAccounts->isEmpty() ? 'Tambahkan minimal satu rekening bank terlebih dahulu di panel sebelah kanan sebelum mengajukan pencairan.' : 'Rekening Anda sedang diverifikasi Admin. Pencairan bisa diajukan setelah rekening terverifikasi.' }}
                </p>
            @else
                <form method="POST" action="{{ route('mitra.payouts.store') }}" class="space-y-md">
                    @csrf
                    <div>
                        <label for="bank_account_id" class="font-label-md text-label-md mb-xs block">Rekening Tujuan *</label>
                        <select id="bank_account_id" name="bank_account_id" required class="{{ $input }}">
                            @foreach($verifiedBanks as $bank)
                            <option value="{{ $bank->id }}" @selected(old('bank_account_id', $primaryBank?->id) == $bank->id)>
                                {{ $bank->bank_name }} - {{ $bank->account_number }} ({{ $bank->account_holder_name }}){{ $bank->is_primary ? ' [Utama]' : '' }}
                            </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('bank_account_id')" class="mt-1" />
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-xs">
                            <label for="amount" class="font-label-md text-label-md">Nominal Pencairan (Rp) *</label>
                            @if($summary['available_balance'] >= $minPayout)
                            <button type="button" onclick="document.getElementById('amount').value = '{{ $summary['available_balance'] }}'" class="text-xs font-semibold text-primary hover:underline">Tarik Semua</button>
                            @endif
                        </div>
                        <input id="amount" name="amount" type="number" min="{{ $minPayout }}" max="{{ max($minPayout, $summary['available_balance']) }}" value="{{ old('amount', $summary['available_balance'] >= $minPayout ? $summary['available_balance'] : '') }}" required placeholder="Minimal {{ $rp($minPayout) }}" class="{{ $input }}"/>
                        <p class="text-xs text-on-surface-variant mt-1">Minimal {{ $rp($minPayout) }} · Maksimal {{ $rp($summary['available_balance']) }}</p>
                        <x-input-error :messages="$errors->get('amount')" class="mt-1" />
                    </div>

                    <div>
                        <label for="notes" class="font-label-md text-label-md mb-xs block">Catatan untuk Admin (Opsional)</label>
                        <textarea id="notes" name="notes" rows="2" placeholder="Contoh: Pencairan DP booking bulan ini" class="{{ $input }}">{{ old('notes') }}</textarea>
                        <x-input-error :messages="$errors->get('notes')" class="mt-1" />
                    </div>

                    <button type="submit" @disabled($summary['available_balance'] < $minPayout) class="w-full bg-primary text-on-primary font-label-md text-label-md py-3 rounded-full hover:opacity-90 disabled:opacity-40 disabled:cursor-not-allowed">
                        Ajukan Pencairan
                    </button>
                </form>
            @endif
        </section>

        <!-- Kelola Rekening Bank -->
        <section class="lg:col-span-7 bg-surface-white border border-border-subtle rounded-[16px] p-lg space-y-lg">
            <div>
                <h3 class="font-headline-md text-headline-md text-primary mb-md">Rekening Bank Terdaftar</h3>
                @forelse($bankAccounts as $bank)
                <div class="flex flex-wrap justify-between items-center gap-3 py-3 border-b border-border-subtle last:border-0">
                    <div>
                        <p class="font-label-md text-label-md text-on-surface">
                            {{ $bank->bank_name }} — {{ $bank->account_number }}
                            @if($bank->is_primary)
                            <span class="ml-1 px-2 py-0.5 rounded-full bg-primary-fixed text-primary text-xs">Utama</span>
                            @endif
                            <span class="ml-1 px-2 py-0.5 rounded-full text-xs" style="{{ $bankTone[$bank->verification_status] ?? '' }}">{{ $bank->verificationLabel() }}</span>
                        </p>
                        @if($bank->verification_status === 'rejected' && $bank->verification_note)
                        <p class="text-xs text-error mt-1">Alasan: {{ $bank->verification_note }}</p>
                        @endif
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            a.n. {{ $bank->account_holder_name }}{{ $bank->branch_name ? ' · Cabang ' . $bank->branch_name : '' }}
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        @if(! $bank->is_primary)
                        <form method="POST" action="{{ route('mitra.banks.primary', $bank->id) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="text-xs font-semibold text-primary hover:underline">Jadikan Utama</button>
                        </form>
                        @endif
                        <form method="POST" action="{{ route('mitra.banks.destroy', $bank->id) }}" onsubmit="return confirm('Hapus rekening ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-error hover:underline">Hapus</button>
                        </form>
                    </div>
                </div>
                @empty
                <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada rekening bank terdaftar.</p>
                @endforelse
            </div>

            <form method="POST" action="{{ route('mitra.banks.store') }}" class="pt-md border-t border-border-subtle space-y-md">
                @csrf
                <h4 class="font-label-md text-label-md text-primary">Tambah Rekening Baru</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <div>
                        <label for="bank_name" class="font-label-md text-label-md mb-xs block">Nama Bank / E-Wallet *</label>
                        <input id="bank_name" name="bank_name" value="{{ old('bank_name') }}" required placeholder="Contoh: BCA / Mandiri / BRI" class="{{ $input }}"/>
                        <x-input-error :messages="$errors->get('bank_name')" class="mt-1" />
                    </div>
                    <div>
                        <label for="account_number" class="font-label-md text-label-md mb-xs block">Nomor Rekening *</label>
                        <input id="account_number" name="account_number" value="{{ old('account_number') }}" required placeholder="1234567890" class="{{ $input }}"/>
                        <x-input-error :messages="$errors->get('account_number')" class="mt-1" />
                    </div>
                    <div>
                        <label for="account_holder_name" class="font-label-md text-label-md mb-xs block">Nama Pemilik Rekening *</label>
                        <input id="account_holder_name" name="account_holder_name" value="{{ old('account_holder_name') }}" required placeholder="Sesuai buku tabungan" class="{{ $input }}"/>
                        <x-input-error :messages="$errors->get('account_holder_name')" class="mt-1" />
                    </div>
                    <div>
                        <label for="branch_name" class="font-label-md text-label-md mb-xs block">Cabang (Opsional)</label>
                        <input id="branch_name" name="branch_name" value="{{ old('branch_name') }}" placeholder="KCP Jakarta Selatan" class="{{ $input }}"/>
                    </div>
                </div>
                <label class="inline-flex items-center gap-2 text-sm text-on-surface">
                    <input type="checkbox" name="is_primary" value="1" class="rounded border-border-subtle text-primary">
                    Jadikan rekening utama
                </label>
                <div>
                    <button type="submit" class="bg-secondary text-on-secondary font-label-md text-label-md px-6 py-2.5 rounded-full hover:opacity-90">
                        Simpan Rekening
                    </button>
                </div>
            </form>
        </section>
    </div>

    <!-- Riwayat Pencairan -->
    <section class="bg-surface-white border border-border-subtle rounded-[16px] p-lg overflow-x-auto">
        <h3 class="font-headline-md text-headline-md text-primary mb-md">Riwayat Pengajuan Pencairan</h3>
        <table class="w-full text-left font-body-sm text-body-sm min-w-[760px]">
            <thead>
                <tr class="border-b border-border-subtle text-on-surface-variant font-label-sm">
                    <th class="py-2.5 pr-4">No. Pencairan</th>
                    <th class="py-2.5 pr-4">Tanggal</th>
                    <th class="py-2.5 pr-4">Rekening Tujuan</th>
                    <th class="py-2.5 pr-4 text-right">Nominal</th>
                    <th class="py-2.5 pr-4">Status</th>
                    <th class="py-2.5">Keterangan Admin / Bukti</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payouts as $payout)
                @php $snap = $payout->bank_snapshot ?? []; @endphp
                <tr class="border-b border-border-subtle last:border-0">
                    <td class="py-3 pr-4 font-mono text-xs text-on-surface">{{ $payout->payout_number }}</td>
                    <td class="py-3 pr-4 whitespace-nowrap text-on-surface-variant">{{ $payout->created_at->translatedFormat('d M Y H:i') }}</td>
                    <td class="py-3 pr-4">
                        <div class="font-semibold">{{ $snap['bank_name'] ?? '-' }} {{ $snap['account_number'] ?? '' }}</div>
                        <div class="text-xs text-on-surface-variant">a.n. {{ $snap['account_holder_name'] ?? '-' }}</div>
                    </td>
                    <td class="py-3 pr-4 text-right whitespace-nowrap font-semibold text-primary">{{ $rp($payout->amount) }}</td>
                    <td class="py-3 pr-4">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold
                            {{ $payout->status === 'paid' ? 'bg-secondary-fixed/50 text-on-secondary-fixed' : ($payout->status === 'rejected' ? 'bg-error-container text-on-error-container' : 'bg-surface-variant text-on-surface-variant') }}">
                            {{ $payout->statusLabel() }}
                        </span>
                    </td>
                    <td class="py-3 text-xs text-on-surface-variant">
                        @if($payout->transfer_reference)<div>Ref: <strong class="text-on-surface">{{ $payout->transfer_reference }}</strong></div>@endif
                        @if($payout->admin_notes)<div>{{ $payout->admin_notes }}</div>@endif
                        @if($payout->proof_url)<div><a href="{{ $payout->proof_url }}" target="_blank" class="text-primary font-semibold hover:underline">Lihat Bukti Transfer</a></div>@endif
                        @if(! $payout->transfer_reference && ! $payout->admin_notes && ! $payout->proof_url) — @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-6 text-center text-on-surface-variant">Belum ada riwayat pengajuan pencairan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $payouts->links() }}</div>
    </section>
</div>
@endsection
