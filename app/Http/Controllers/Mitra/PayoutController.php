<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Models\VendorBankAccount;
use App\Models\VendorPayout;
use App\Services\VendorBalance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Pengelolaan rekening bank vendor dan pengajuan pencairan dana dari platform ke vendor.
 */
class PayoutController extends Controller
{
    public function __construct(private VendorBalance $balance)
    {
    }

    public function index(Request $request): View
    {
        $vendor = $request->user()->vendor;
        $summary = $this->balance->summary($vendor);
        $bankAccounts = $vendor->bankAccounts()->orderByDesc('is_primary')->latest()->get();
        $payouts = $vendor->payouts()->latest()->paginate(15);

        return view('mitra.pencairan', [
            'vendor' => $vendor,
            'summary' => $summary,
            'bankAccounts' => $bankAccounts,
            'payouts' => $payouts,
            'minPayout' => VendorBalance::MIN_PAYOUT_AMOUNT,
        ]);
    }

    public function storeBankAccount(Request $request): RedirectResponse
    {
        $vendor = $request->user()->vendor;

        $data = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:50', 'regex:/^[0-9 \-]+$/'],
            'account_holder_name' => ['required', 'string', 'max:150'],
            'branch_name' => ['nullable', 'string', 'max:100'],
            'is_primary' => ['nullable', 'boolean'],
        ], [
            'account_number.regex' => 'Nomor rekening hanya boleh berisi angka, spasi, atau tanda hubung.',
        ]);

        $account = DB::transaction(function () use ($vendor, $data, $request) {
            $hasAny = $vendor->bankAccounts()->exists();
            $makePrimary = ! $hasAny || $request->boolean('is_primary');

            if ($makePrimary) {
                $vendor->bankAccounts()->update(['is_primary' => false]);
            }

            return $vendor->bankAccounts()->create([
                'bank_name' => trim($data['bank_name']),
                'account_number' => trim($data['account_number']),
                'account_holder_name' => trim($data['account_holder_name']),
                'branch_name' => ! empty($data['branch_name']) ? trim($data['branch_name']) : null,
                'is_primary' => $makePrimary,
                // Rekening baru dicek admin dulu agar dana tidak terkirim ke rekening yang salah/disusupkan.
                'verification_status' => 'pending',
            ]);
        });

        app(\App\Services\NotificationHub::class)->notifyAdmins(
            eventKey: 'bank_account.submitted.admin',
            title: 'Rekening Vendor Perlu Diverifikasi',
            message: "Vendor {$vendor->name} menambahkan rekening {$account->bank_name} {$account->account_number} a.n. {$account->account_holder_name}.",
            actionUrl: url('/admin/payouts#rekening'),
            options: ['icon' => 'account_balance', 'action_label' => 'Verifikasi Rekening'],
        );

        return back()->with('status', 'Rekening bank ditambahkan dan menunggu verifikasi Admin sebelum bisa dipakai untuk pencairan.');
    }

    public function setPrimaryBankAccount(Request $request, string $id): RedirectResponse
    {
        $vendor = $request->user()->vendor;
        $account = $vendor->bankAccounts()->findOrFail($id);

        DB::transaction(function () use ($vendor, $account) {
            $vendor->bankAccounts()->update(['is_primary' => false]);
            $account->update(['is_primary' => true]);
        });

        return back()->with('status', 'Rekening utama diperbarui.');
    }

    public function destroyBankAccount(Request $request, string $id): RedirectResponse
    {
        $vendor = $request->user()->vendor;
        $account = $vendor->bankAccounts()->findOrFail($id);

        DB::transaction(function () use ($vendor, $account) {
            $wasPrimary = $account->is_primary;
            $account->delete();

            if ($wasPrimary) {
                $vendor->bankAccounts()->latest()->first()?->update(['is_primary' => true]);
            }
        });

        return back()->with('status', 'Rekening bank dihapus.');
    }

    public function requestPayout(Request $request): RedirectResponse
    {
        $vendor = $request->user()->vendor;

        $data = $request->validate([
            'bank_account_id' => ['required', 'uuid'],
            'amount' => ['required', 'integer', 'min:' . VendorBalance::MIN_PAYOUT_AMOUNT],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'bank_account_id.required' => 'Pilih rekening bank tujuan pencairan.',
            'amount.min' => 'Nominal pencairan minimal Rp ' . number_format(VendorBalance::MIN_PAYOUT_AMOUNT, 0, ',', '.') . '.',
        ]);

        $payout = DB::transaction(function () use ($vendor, $data, $request) {
            $lockedVendor = Vendor::whereKey($vendor->id)->lockForUpdate()->firstOrFail();

            /** @var VendorBankAccount|null $bank */
            $bank = $lockedVendor->bankAccounts()->find($data['bank_account_id']);
            if (! $bank) {
                throw ValidationException::withMessages([
                    'bank_account_id' => 'Rekening bank tidak ditemukan pada akun vendor Anda.',
                ]);
            }

            if (! $bank->isVerified()) {
                throw ValidationException::withMessages([
                    'bank_account_id' => 'Rekening ini belum diverifikasi Admin. Pilih rekening yang sudah terverifikasi.',
                ]);
            }

            $summary = $this->balance->summary($lockedVendor);
            if ($data['amount'] > $summary['available_balance']) {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal pencairan melebihi saldo siap tarik (Rp ' . number_format($summary['available_balance'], 0, ',', '.') . '). '
                        . 'Dana booking baru bisa dicairkan setelah acaranya selesai.',
                ]);
            }

            return VendorPayout::create([
                'payout_number' => VendorPayout::generateNumber(),
                'vendor_id' => $lockedVendor->id,
                'bank_account_id' => $bank->id,
                'amount' => $data['amount'],
                'commission_rate' => $summary['commission_rate'],
                'bank_snapshot' => $bank->toSnapshot(),
                'status' => 'pending',
                'notes' => ! empty($data['notes']) ? trim($data['notes']) : null,
                'requested_by' => $request->user()->id,
            ]);
        });

        app(\App\Services\NotificationHub::class)->payoutRequested($payout);

        return redirect('/mitra/pencairan')->with('status', 'Pengajuan pencairan dana berhasil dikirim ke Admin Platform.');
    }
}
