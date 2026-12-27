@extends('layouts.admin')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $field = 'px-4 py-2 rounded-full bg-surface-white border border-border-subtle focus:outline-none focus:border-[#6F1D33] text-[13px]';
    $tones = ['pending' => 'warn', 'approved' => 'muted', 'paid' => 'ok', 'rejected' => 'bad'];
@endphp

<div class="mb-8 flex flex-wrap justify-between items-end gap-4">
    <div>
        <h2 class="font-['Playfair_Display'] text-[28px] font-bold text-[#470519]">Pencairan Dana Vendor</h2>
        <p class="text-[13px] text-on-surface-variant">Verifikasi dan catat transfer pencairan hak vendor dari dana Midtrans yang masuk ke platform.</p>
    </div>
    <a href="{{ route('admin.settings.general') }}" class="px-4 py-2 rounded-full border border-border-subtle bg-surface-white text-[13px] font-semibold text-[#6F1D33] hover:bg-[#fbf9f9]">
        Komisi Platform: {{ $stats['commission_rate'] }}% (Ubah)
    </a>
</div>

@include('admin._flash')

<!-- KPI Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-surface-white border border-border-subtle rounded-2xl p-4 sm:p-5 min-w-0">
        <p class="text-[11px] uppercase tracking-wider text-on-surface-variant font-semibold">Total Masuk (Midtrans)</p>
        <p class="text-[17px] sm:text-[22px] font-bold text-[#470519] mt-1 break-words">{{ $rp($stats['gross_paid']) }}</p>
    </div>
    <div class="bg-surface-white border border-border-subtle rounded-2xl p-4 sm:p-5 min-w-0">
        <p class="text-[11px] uppercase tracking-wider text-on-surface-variant font-semibold">Komisi Platform</p>
        <p class="text-[17px] sm:text-[22px] font-bold text-on-surface mt-1 break-words">{{ $rp($stats['platform_fee']) }}</p>
    </div>
    <div class="bg-surface-white border border-border-subtle rounded-2xl p-4 sm:p-5 min-w-0">
        <p class="text-[11px] uppercase tracking-wider text-on-surface-variant font-semibold">Menunggu / Diproses ({{ $stats['pending_count'] }})</p>
        <p class="text-[17px] sm:text-[22px] font-bold text-[#6F1D33] mt-1 break-words">{{ $rp($stats['pending_total']) }}</p>
    </div>
    <div class="bg-surface-white border border-border-subtle rounded-2xl p-4 sm:p-5 min-w-0">
        <p class="text-[11px] uppercase tracking-wider text-on-surface-variant font-semibold">Sudah Ditransfer</p>
        <p class="text-[17px] sm:text-[22px] font-bold text-emerald-700 mt-1 break-words">{{ $rp($stats['paid_total']) }}</p>
    </div>
</div>

@if($pendingBanks->isNotEmpty())
<!-- Rekening menunggu verifikasi -->
<div id="rekening" class="bg-surface-white border border-amber-300 rounded-2xl p-6 overflow-x-auto mb-8">
    <h3 class="font-['Playfair_Display'] text-[20px] font-bold text-[#470519]">Rekening Vendor Menunggu Verifikasi ({{ $pendingBanks->count() }})</h3>
    <p class="text-[13px] text-on-surface-variant mb-4">Cocokkan nama pemilik rekening dengan data legal vendor sebelum menyetujui. Rekening yang belum terverifikasi tidak bisa dipakai untuk pencairan.</p>
    <table class="w-full text-left text-[13px] min-w-[760px]">
        <thead><tr class="text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-border-subtle">
            <th class="py-2 pr-4">Vendor</th><th class="py-2 pr-4">Rekening</th><th class="py-2 pr-4">Diajukan</th><th class="py-2">Keputusan</th>
        </tr></thead>
        <tbody>
        @foreach($pendingBanks as $bank)
            <tr class="border-b border-border-subtle last:border-0 align-top">
                <td class="py-3 pr-4 font-semibold"><a href="{{ route('admin.vendors.show', $bank->vendor_id) }}" class="text-[#6F1D33] hover:underline">{{ $bank->vendor?->name }}</a></td>
                <td class="py-3 pr-4">{{ $bank->bank_name }} — <span class="font-mono">{{ $bank->account_number }}</span><div class="text-on-surface-variant">a.n. {{ $bank->account_holder_name }}{{ $bank->branch_name ? ' · ' . $bank->branch_name : '' }}</div></td>
                <td class="py-3 pr-4 whitespace-nowrap">{{ $bank->created_at->translatedFormat('d M Y H:i') }}</td>
                <td class="py-3">
                    <form method="POST" action="{{ route('admin.banks.verify', $bank->id) }}" class="flex flex-wrap gap-2 items-center">
                        @csrf @method('PATCH')
                        <input name="verification_note" placeholder="Alasan bila ditolak" class="{{ $field }} w-52">
                        <button name="verification_status" value="verified" class="px-4 py-2 rounded-full bg-emerald-700 text-white text-[12px] font-semibold">Verifikasi</button>
                        <button name="verification_status" value="rejected" class="px-4 py-2 rounded-full border border-red-300 text-red-700 text-[12px] font-semibold">Tolak</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endif

<!-- Filter -->
<form method="GET" class="flex flex-wrap gap-3 mb-6">
    <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari no. pencairan atau nama vendor..." class="{{ $field }} w-72">
    <select name="status" class="{{ $field }}">
        <option value="">Semua Status</option>
        @foreach($statuses as $key => $label)
        <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <button class="px-5 py-2 rounded-full bg-[#6F1D33] text-white text-[13px] font-semibold">Terapkan</button>
    @if(array_filter($filters))
    <a href="{{ route('admin.payouts') }}" class="px-3 py-2 text-[13px] text-on-surface-variant hover:text-[#6F1D33]">Reset</a>
    @endif
</form>

<!-- Daftar Pengajuan Pencairan -->
<div class="bg-surface-white border border-border-subtle rounded-2xl p-6 overflow-x-auto mb-8">
    <h3 class="font-['Playfair_Display'] text-[20px] font-bold text-[#470519] mb-4">Pengajuan Pencairan</h3>
    <table class="w-full text-left text-[13px] min-w-[920px]">
        <thead>
            <tr class="text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-border-subtle">
                <th class="py-3 pr-4 font-semibold">No. Pencairan</th>
                <th class="py-3 pr-4 font-semibold">Vendor</th>
                <th class="py-3 pr-4 font-semibold">Rekening Tujuan</th>
                <th class="py-3 pr-4 font-semibold text-right">Nominal</th>
                <th class="py-3 pr-4 font-semibold">Status</th>
                <th class="py-3 font-semibold">Proses Admin</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payouts as $payout)
            @php $snap = $payout->bank_snapshot ?? []; @endphp
            <tr class="border-b border-border-subtle last:border-0 hover:bg-[#fbf9f9] align-top">
                <td class="py-3 pr-4">
                    <div class="font-mono font-semibold text-on-surface">{{ $payout->payout_number }}</div>
                    <div class="text-[11px] text-on-surface-variant">{{ $payout->created_at->translatedFormat('d M Y H:i') }}</div>
                    @if($payout->notes)<div class="text-[11px] text-on-surface-variant mt-1">Catatan vendor: {{ $payout->notes }}</div>@endif
                </td>
                <td class="py-3 pr-4">
                    @if($payout->vendor)
                    <a href="{{ route('admin.vendors.show', $payout->vendor->id) }}" class="font-semibold text-[#6F1D33] hover:underline">{{ $payout->vendor->name }}</a>
                    @endif
                </td>
                <td class="py-3 pr-4">
                    <div class="font-semibold">{{ $snap['bank_name'] ?? '-' }} · {{ $snap['account_number'] ?? '-' }}</div>
                    <div class="text-[12px] text-on-surface-variant">a.n. {{ $snap['account_holder_name'] ?? '-' }}</div>
                </td>
                <td class="py-3 pr-4 text-right font-semibold whitespace-nowrap">{{ $rp($payout->amount) }}</td>
                <td class="py-3 pr-4">
                    @include('admin._badge', ['text' => $payout->statusLabel(), 'tone' => $tones[$payout->status] ?? 'muted'])
                    @if($payout->paid_at)
                    <div class="text-[11px] text-on-surface-variant mt-1">Transfer: {{ $payout->paid_at->translatedFormat('d M Y H:i') }}</div>
                    @endif
                </td>
                <td class="py-3">
                    @if(in_array($payout->status, ['pending', 'approved'], true))
                    <form method="POST" action="{{ route('admin.payouts.update', $payout->id) }}" enctype="multipart/form-data" class="space-y-2 max-w-xs">
                        @csrf @method('PATCH')
                        <div class="flex gap-2">
                            <select name="status" class="px-2.5 py-1.5 rounded-lg border border-border-subtle text-[12px] flex-1">
                                @if($payout->status === 'pending')
                                <option value="approved">Disetujui (Diproses)</option>
                                @endif
                                <option value="paid" selected>Sudah Ditransfer</option>
                                <option value="rejected">Tolak (Kembalikan Saldo)</option>
                            </select>
                            <button class="px-3 py-1.5 rounded-lg bg-[#6F1D33] text-white text-[12px] font-semibold">Simpan</button>
                        </div>
                        <input type="text" name="transfer_reference" value="{{ $payout->transfer_reference }}" placeholder="No. Ref / Bukti Mutasi" class="w-full px-2.5 py-1 rounded-lg border border-border-subtle text-[12px]"/>
                        <input type="text" name="admin_notes" value="{{ $payout->admin_notes }}" placeholder="Catatan / Alasan penolakan" class="w-full px-2.5 py-1 rounded-lg border border-border-subtle text-[12px]"/>
                        <input type="file" name="proof" accept=".jpg,.jpeg,.png,.webp,.pdf" class="text-[11px] w-full"/>
                    </form>
                    @else
                    <div class="text-[12px] text-on-surface-variant space-y-0.5">
                        @if($payout->transfer_reference)<div>Ref: <strong class="text-on-surface">{{ $payout->transfer_reference }}</strong></div>@endif
                        @if($payout->admin_notes)<div>{{ $payout->admin_notes }}</div>@endif
                        @if($payout->proof_url)<div><a href="{{ $payout->proof_url }}" target="_blank" class="text-[#6F1D33] font-semibold hover:underline">Bukti Transfer</a></div>@endif
                    </div>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="py-8 text-center text-on-surface-variant">Belum ada pengajuan pencairan dari vendor.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-4">{{ $payouts->links() }}</div>
</div>

<!-- Rekap Saldo Per Vendor -->
<div class="bg-surface-white border border-border-subtle rounded-2xl p-6 overflow-x-auto">
    <h3 class="font-['Playfair_Display'] text-[20px] font-bold text-[#470519] mb-4">Rekap Saldo Vendor</h3>
    <table class="w-full text-left text-[13px] min-w-[760px]">
        <thead>
            <tr class="text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-border-subtle">
                <th class="py-3 pr-4 font-semibold">Vendor</th>
                <th class="py-3 pr-4 font-semibold text-right">Uang Masuk</th>
                <th class="py-3 pr-4 font-semibold text-right">Komisi Platform</th>
                <th class="py-3 pr-4 font-semibold text-right">Hak Bersih</th>
                <th class="py-3 pr-4 font-semibold text-right">Ditahan</th>
                <th class="py-3 pr-4 font-semibold text-right">Sudah Dicairkan</th>
                <th class="py-3 pr-4 font-semibold text-right">Diproses</th>
                <th class="py-3 font-semibold text-right">Saldo Siap Tarik</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vendors as $vendor)
            @php $b = $vendorBalances->get($vendor->id); @endphp
            @if($b && ($b['gross_paid'] > 0 || $b['paid_payouts'] > 0 || $b['pending_payouts'] > 0))
            <tr class="border-b border-border-subtle last:border-0">
                <td class="py-3 pr-4 font-semibold"><a href="{{ route('admin.vendors.show', $vendor->id) }}" class="text-[#6F1D33] hover:underline">{{ $vendor->name }}</a></td>
                <td class="py-3 pr-4 text-right whitespace-nowrap">{{ $rp($b['gross_paid']) }}</td>
                <td class="py-3 pr-4 text-right whitespace-nowrap">{{ $rp($b['platform_fee']) }}</td>
                <td class="py-3 pr-4 text-right whitespace-nowrap">{{ $rp($b['net_earned']) }}</td>
                <td class="py-3 pr-4 text-right whitespace-nowrap">{{ $rp($b['held_balance']) }}</td>
                <td class="py-3 pr-4 text-right whitespace-nowrap">{{ $rp($b['paid_payouts']) }}</td>
                <td class="py-3 pr-4 text-right whitespace-nowrap">{{ $rp($b['pending_payouts']) }}</td>
                <td class="py-3 text-right whitespace-nowrap font-bold text-[#470519]">{{ $rp($b['available_balance']) }}</td>
            </tr>
            @endif
            @empty
            <tr>
                <td colspan="8" class="py-6 text-center text-on-surface-variant">Belum ada data vendor.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
