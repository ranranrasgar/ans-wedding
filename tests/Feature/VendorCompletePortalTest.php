<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Role;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorBankAccount;
use App\Models\VendorPayout;
use App\Models\WeddingProfile;
use App\Services\VendorBalance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VendorCompletePortalTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::create([
            'name' => 'Complete Wedding',
            'slug' => 'complete-wedding',
        ]);
    }

    private function createVendorUser(string $name = 'Studio Cahaya', string $email = 'owner@studiocahaya.test'): array
    {
        $user = User::factory()->create(['email' => $email]);
        $user->roles()->attach(Role::firstOrCreate(['name' => 'vendor'], ['description' => 'Vendor']));

        $vendor = Vendor::factory()->create([
            'owner_user_id' => $user->id,
            'name' => $name,
            'status' => 'active',
            'verification_status' => 'verified',
        ]);

        return [$user, $vendor];
    }

    private function createAdminUser(): User
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::firstOrCreate(['name' => 'admin'], ['description' => 'Admin']));

        return $admin;
    }

    private function createPaidBooking(Vendor $vendor, int $totalAmount, int $paidAmount, string $number = 'ANS-BK-01'): Booking
    {
        $customer = User::factory()->create();
        $profile = WeddingProfile::create([
            'user_id' => $customer->id,
            'bride_name' => 'Dina',
            'groom_name' => 'Rafi',
            'wedding_date' => now()->addMonths(3)->toDateString(),
        ]);

        $booking = Booking::create([
            'booking_number' => $number,
            'user_id' => $customer->id,
            'wedding_profile_id' => $profile->id,
            'vendor_id' => $vendor->id,
            'wedding_date' => now()->addMonths(3)->toDateString(),
            'guest_count' => 250,
            'subtotal' => $totalAmount,
            'total_amount' => $totalAmount,
            'dp_amount' => (int) round($totalAmount * 0.3),
            'paid_amount' => $paidAmount,
            'remaining_amount' => max(0, $totalAmount - $paidAmount),
            'status' => $paidAmount > 0 ? 'confirmed' : 'pending_payment',
            'payment_status' => $paidAmount >= $totalAmount ? 'paid' : ($paidAmount > 0 ? 'partially_paid' : 'unpaid'),
        ]);

        if ($paidAmount > 0) {
            $booking->payments()->create([
                'payment_number' => Payment::generateNumber(),
                'amount' => $paidAmount,
                'payment_type' => $paidAmount >= $totalAmount ? 'full_payment' : 'dp',
                'method' => 'midtrans',
                'provider' => 'midtrans',
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        }

        return $booking;
    }

    public function test_public_vendor_registration_renders_and_is_linked_from_auth_pages(): void
    {
        $this->get('/register')->assertOk()->assertSee('/daftar-vendor');
        $this->get('/login')->assertOk()->assertSee('/daftar-vendor');
        $this->get('/')->assertOk()->assertSee('/daftar-vendor');
        $this->get('/daftar-vendor')->assertOk()->assertSee('Profil Usaha Vendor');
    }

    public function test_guest_can_register_directly_as_vendor(): void
    {
        $response = $this->post('/daftar-vendor', [
            'full_name' => 'Rama Wijaya',
            'email' => 'rama@anggrekwedding.id',
            'phone' => '081299887766',
            'vendor_name' => 'Anggrek Wedding Organizer',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'address' => 'Jl. Dago No. 45',
            'description' => 'Spesialis outdoor & garden wedding.',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
            'terms' => '1',
        ]);

        $response->assertRedirect('/mitra');
        $this->assertAuthenticated();

        $user = User::where('email', 'rama@anggrekwedding.id')->firstOrFail();
        $this->assertTrue($user->hasRole('vendor'));
        $this->assertNotNull($user->vendor);
        $this->assertSame('Anggrek Wedding Organizer', $user->vendor->name);
        $this->assertSame('Bandung', $user->vendor->city);
        $this->assertSame('pending', $user->vendor->verification_status);
        $this->assertSame('active', $user->vendor->status);
    }

    public function test_vendor_can_update_business_profile_owner_account_and_password(): void
    {
        Storage::fake('public');
        [$user, $vendor] = $this->createVendorUser();

        $this->actingAs($user)->get('/mitra/profil')->assertOk();

        $this->actingAs($user)->put('/mitra/profil/usaha', [
            'name' => 'Studio Cahaya Luxury',
            'city' => 'Surabaya',
            'province' => 'Jawa Timur',
            'address' => 'Jl. Tunjungan No. 12',
            'phone' => '081344556677',
            'email' => 'halo@studiocahaya.test',
            'website_url' => 'https://studiocahaya.example.com',
            'description' => 'Dekorasi premium Jawa Timur.',
            'logo' => UploadedFile::fake()->image('logo.png', 200, 200),
            'cover' => UploadedFile::fake()->image('cover.jpg', 1200, 600),
        ])->assertRedirect();

        $vendor->refresh();
        $this->assertSame('Studio Cahaya Luxury', $vendor->name);
        $this->assertSame('Surabaya', $vendor->city);
        $this->assertStringStartsWith('/storage/vendors/logos/', $vendor->logo_url);
        $this->assertStringStartsWith('/storage/vendors/covers/', $vendor->cover_url);
        Storage::disk('public')->assertExists(substr($vendor->logo_url, strlen('/storage/')));
        Storage::disk('public')->assertExists(substr($vendor->cover_url, strlen('/storage/')));

        $this->actingAs($user)->put('/mitra/profil/akun', [
            'full_name' => 'Citra Dewi',
            'email' => 'citra@studiocahaya.test',
            'phone' => '081900112233',
        ])->assertRedirect();

        $user->refresh();
        $this->assertSame('Citra Dewi', $user->full_name);
        $this->assertSame('citra@studiocahaya.test', $user->email);

        $this->actingAs($user)->put('/mitra/profil/sandi', [
            'current_password' => 'salah',
            'password' => 'PasswordBaru123!',
            'password_confirmation' => 'PasswordBaru123!',
        ])->assertSessionHasErrors('current_password');

        $this->actingAs($user)->put('/mitra/profil/sandi', [
            'current_password' => 'password',
            'password' => 'PasswordBaru123!',
            'password_confirmation' => 'PasswordBaru123!',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('PasswordBaru123!', $user->fresh()->password));
    }

    public function test_vendor_can_crud_packages_pricelist_and_package_items_strictly_owned(): void
    {
        [$userA, $vendorA] = $this->createVendorUser('Vendor A', 'va@test.com');
        [$userB, $vendorB] = $this->createVendorUser('Vendor B', 'vb@test.com');

        $serviceA = Service::factory()->create([
            'vendor_id' => $vendorA->id,
            'category_id' => $this->category->id,
            'name' => 'Dekor Pelaminan',
            'price' => 15_000_000,
            'status' => 'active',
        ]);
        $serviceB = Service::factory()->create([
            'vendor_id' => $vendorB->id,
            'category_id' => $this->category->id,
            'name' => 'Layanan Orang Lain',
            'price' => 5_000_000,
            'status' => 'active',
        ]);

        $this->actingAs($userA)->post('/mitra/paket', [
            'category_id' => $this->category->id,
            'name' => 'Paket Royal Garden 300 Pax',
            'short_description' => 'Paket lengkap outdoor romantis',
            'description' => 'Termasuk dekorasi utama, lighting, dan sound system.',
            'base_price' => 45_000_000,
            'original_price' => 52_000_000,
            'guest_capacity' => 300,
            'duration_days' => 1,
            'wedding_style' => 'Rustic',
            'status' => 'active',
            'items' => [
                $serviceA->id => ['selected' => '1', 'quantity' => 2, 'notes' => 'Area akad & resepsi'],
                $serviceB->id => ['selected' => '1', 'quantity' => 1], // tidak dimiliki vendor A -> diabaikan
            ],
        ])->assertRedirect('/mitra/paket');

        $package = Package::where('vendor_id', $vendorA->id)->firstOrFail();
        $this->assertSame(45_000_000, (int) $package->base_price);
        $this->assertCount(1, $package->items);
        $this->assertSame($serviceA->id, $package->items->first()->service_id);
        $this->assertSame(2, (int) $package->items->first()->quantity);

        $this->actingAs($userA)->get('/mitra/paket')
            ->assertOk()
            ->assertSee('Paket Royal Garden 300 Pax')
            ->assertSee('Dekor Pelaminan');

        // Pembaruan paket
        $this->actingAs($userA)->put('/mitra/paket/' . $package->id, [
            'category_id' => $this->category->id,
            'name' => 'Paket Royal Garden Updated',
            'base_price' => 48_000_000,
            'status' => 'active',
            'items' => [
                $serviceA->id => ['selected' => '1', 'quantity' => 1],
            ],
        ])->assertRedirect('/mitra/paket');

        $this->assertSame(48_000_000, (int) $package->fresh()->base_price);
        $this->assertSame(1, (int) $package->fresh()->items->first()->quantity);

        // Vendor B tidak boleh edit / update / hapus paket milik Vendor A
        $this->actingAs($userB)->get('/mitra/paket/' . $package->id . '/edit')->assertNotFound();
        $this->actingAs($userB)->put('/mitra/paket/' . $package->id, [
            'category_id' => $this->category->id,
            'name' => 'Hijack',
            'base_price' => 1_000_000,
            'status' => 'active',
        ])->assertNotFound();
        $this->actingAs($userB)->delete('/mitra/paket/' . $package->id)->assertNotFound();

        $this->actingAs($userA)->delete('/mitra/paket/' . $package->id)->assertRedirect('/mitra/paket');
        $this->assertNull(Package::find($package->id));
    }

    public function test_vendor_transaction_history_shows_own_bookings_and_midtrans_payments(): void
    {
        [$userA, $vendorA] = $this->createVendorUser('Vendor Transaksi', 'vtrx@test.com');
        [, $vendorB] = $this->createVendorUser('Vendor Lain', 'vlain@test.com');

        $bookingA = $this->createPaidBooking($vendorA, 20_000_000, 6_000_000, 'BK-VENDORA-01');
        $this->createPaidBooking($vendorB, 50_000_000, 50_000_000, 'BK-VENDORB-99');

        $paymentNumber = $bookingA->payments()->firstOrFail()->payment_number;

        $this->actingAs($userA)->get('/mitra/transaksi')
            ->assertOk()
            ->assertSee('BK-VENDORA-01')
            ->assertSee($paymentNumber)
            ->assertSee('Rp 6.000.000')
            ->assertDontSee('BK-VENDORB-99');
    }

    public function test_midtrans_payment_prefix_is_ans_and_gateway_callback_works(): void
    {
        config(['services.midtrans.server_key' => 'SB-Mid-server-TEST']);
        $paymentNumber = Payment::generateNumber();
        $this->assertStringStartsWith('ANS-', $paymentNumber);

        [, $vendor] = $this->createVendorUser('Vendor Gateway', 'vgw@test.com');
        $booking = $this->createPaidBooking($vendor, 10_000_000, 0, 'BK-GW-01');

        $payment = $booking->payments()->create([
            'payment_number' => $paymentNumber,
            'amount' => 3_000_000,
            'payment_type' => 'dp',
            'method' => 'midtrans',
            'provider' => 'midtrans',
            'status' => 'pending',
        ]);

        $gross = '3000000.00';
        $payload = [
            'order_id' => $paymentNumber,
            'status_code' => '200',
            'gross_amount' => $gross,
            'transaction_status' => 'settlement',
            'transaction_id' => 'gw-trx-001',
            'payment_type' => 'qris',
            'signature_key' => hash('sha512', $paymentNumber . '200' . $gross . 'SB-Mid-server-TEST'),
        ];

        $this->postJson('/api/webhooks/midtrans/callback', ['signature_key' => 'invalid'] + $payload)
            ->assertForbidden();

        $this->postJson('/api/webhooks/midtrans/callback', $payload)
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertSame(3_000_000, (int) $booking->fresh()->paid_amount);
        $this->assertSame('confirmed', $booking->fresh()->status);
    }

    public function test_vendor_bank_account_payout_request_and_admin_approval_flow(): void
    {
        Storage::fake('public');
        [$vendorUser, $vendor] = $this->createVendorUser('Vendor Payout', 'vpayout@test.com');
        [$otherUser, $otherVendor] = $this->createVendorUser('Vendor Other', 'vother@test.com');
        $admin = $this->createAdminUser();

        Setting::put(['platform_commission_percent' => '10']);
        $booking = $this->createPaidBooking($vendor, 10_000_000, 10_000_000, 'BK-PAYOUT-01');
        $booking->update(['commission_rate' => 10]);

        // Gross 10jt, Komisi 10% (1jt), Hak bersih = 9jt, masih ditahan karena acara belum selesai
        $balanceService = app(VendorBalance::class);
        $summary = $balanceService->summary($vendor);
        $this->assertSame(10_000_000, $summary['gross_paid']);
        $this->assertSame(1_000_000, $summary['platform_fee']);
        $this->assertSame(9_000_000, $summary['net_earned']);
        $this->assertSame(9_000_000, $summary['held_balance']);
        $this->assertSame(0, $summary['available_balance']);

        // Vendor tidak bisa menandai selesai sebelum hari acara
        $booking->update(['status' => 'in_preparation']);
        $this->actingAs($vendorUser)->post('/mitra/booking/BK-PAYOUT-01/status', ['status' => 'completed'])->assertSessionHas('error');
        $this->assertSame('in_preparation', $booking->fresh()->status);

        // Hari acara tiba -> vendor tandai selesai -> dana dilepas
        $booking->update(['wedding_date' => today()->toDateString()]);
        $this->actingAs($vendorUser)->post('/mitra/booking/BK-PAYOUT-01/status', ['status' => 'completed'])->assertSessionHas('status');
        $this->assertSame('completed', $booking->fresh()->status);

        // Persen komisi di pengaturan berubah, transaksi lama tetap memakai 10%
        Setting::put(['platform_commission_percent' => '20']);
        $this->assertSame(9_000_000, $balanceService->summary($vendor)['available_balance']);

        // Tambah 2 rekening bank
        $this->actingAs($vendorUser)->post('/mitra/rekening', [
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_holder_name' => 'PT Studio Cahaya',
        ])->assertRedirect();

        $this->actingAs($vendorUser)->post('/mitra/rekening', [
            'bank_name' => 'Mandiri',
            'account_number' => '9876543210',
            'account_holder_name' => 'PT Studio Cahaya',
        ])->assertRedirect();

        $bca = VendorBankAccount::where('vendor_id', $vendor->id)->where('bank_name', 'BCA')->firstOrFail();
        $mandiri = VendorBankAccount::where('vendor_id', $vendor->id)->where('bank_name', 'Mandiri')->firstOrFail();
        $this->assertSame('pending', $bca->verification_status);

        // Rekening yang belum diverifikasi admin tidak bisa dipakai
        $this->actingAs($vendorUser)->post('/mitra/pencairan', ['bank_account_id' => $bca->id, 'amount' => 1_000_000])
            ->assertSessionHasErrors('bank_account_id');

        // Admin menolak tanpa alasan -> ditolak validasi; dengan alasan -> rejected; lalu verifikasi keduanya
        $this->actingAs($admin)->get('/admin/payouts')->assertOk()->assertSee('Menunggu Verifikasi')->assertSee('9876543210');
        $this->actingAs($admin)->patch('/admin/bank-accounts/' . $bca->id, ['verification_status' => 'rejected'])->assertSessionHasErrors('verification_note');
        $this->actingAs($admin)->patch('/admin/bank-accounts/' . $bca->id, ['verification_status' => 'rejected', 'verification_note' => 'Nama tidak cocok'])->assertRedirect();
        $this->assertSame('rejected', $bca->fresh()->verification_status);
        $this->actingAs($admin)->patch('/admin/bank-accounts/' . $bca->id, ['verification_status' => 'verified'])->assertRedirect();
        $this->actingAs($admin)->patch('/admin/bank-accounts/' . $mandiri->id, ['verification_status' => 'verified'])->assertRedirect();
        $this->assertTrue($bca->fresh()->isVerified());
        $this->actingAs($otherUser)->patch('/admin/bank-accounts/' . $bca->id, ['verification_status' => 'rejected', 'verification_note' => 'x'])->assertForbidden();
        $this->assertTrue($bca->is_primary);
        $this->assertFalse($mandiri->is_primary);

        $this->actingAs($vendorUser)->patch('/mitra/rekening/' . $mandiri->id . '/utama')->assertRedirect();
        $this->assertFalse($bca->fresh()->is_primary);
        $this->assertTrue($mandiri->fresh()->is_primary);

        // Tidak boleh tarik lebih dari saldo (9jt)
        $this->actingAs($vendorUser)->post('/mitra/pencairan', [
            'bank_account_id' => $mandiri->id,
            'amount' => 9_000_001,
        ])->assertSessionHasErrors('amount');

        // Rekening vendor lain ditolak
        $otherBank = $otherVendor->bankAccounts()->create([
            'bank_name' => 'BRI',
            'account_number' => '555666777',
            'account_holder_name' => 'Orang Lain',
            'verification_status' => 'verified',
        ]);
        $this->actingAs($vendorUser)->post('/mitra/pencairan', [
            'bank_account_id' => $otherBank->id,
            'amount' => 1_000_000,
        ])->assertSessionHasErrors('bank_account_id');

        // Ajukan pencairan valid 4jt
        $this->actingAs($vendorUser)->post('/mitra/pencairan', [
            'bank_account_id' => $mandiri->id,
            'amount' => 4_000_000,
            'notes' => 'Pencairan tahap 1',
        ])->assertRedirect('/mitra/pencairan');

        $payout1 = VendorPayout::where('vendor_id', $vendor->id)->firstOrFail();
        $this->assertSame('pending', $payout1->status);
        $this->assertSame('Mandiri', $payout1->bank_snapshot['bank_name']);
        $this->assertSame(5_000_000, $balanceService->summary($vendor)['available_balance']);

        // Vendor non-admin dilarang akses admin payouts
        $this->actingAs($otherUser)->get('/admin/payouts')->assertForbidden();

        // Admin tolak pencairan pertama -> saldo 4jt kembali tersedia (jadi 9jt lagi)
        $this->actingAs($admin)->get('/admin/payouts')->assertOk()->assertSee($payout1->payout_number);
        $this->actingAs($admin)->patch('/admin/payouts/' . $payout1->id, [
            'status' => 'rejected',
            'admin_notes' => 'Nomor rekening perlu verifikasi ulang',
        ])->assertRedirect();

        $this->assertSame('rejected', $payout1->fresh()->status);
        $this->assertSame(9_000_000, $balanceService->summary($vendor)['available_balance']);

        // Vendor ajukan pencairan kedua 5jt, Admin proses sampai paid dengan bukti transfer
        $this->actingAs($vendorUser)->post('/mitra/pencairan', [
            'bank_account_id' => $bca->id,
            'amount' => 5_000_000,
        ])->assertRedirect('/mitra/pencairan');

        $payout2 = VendorPayout::where('vendor_id', $vendor->id)->where('status', 'pending')->firstOrFail();

        $this->actingAs($admin)->patch('/admin/payouts/' . $payout2->id, [
            'status' => 'paid',
            'transfer_reference' => 'TRF-BCA-20261212-01',
            'admin_notes' => 'Sudah ditransfer ke BCA',
            'proof' => UploadedFile::fake()->image('bukti-transfer.jpg', 800, 600),
        ])->assertRedirect();

        $payout2->refresh();
        $this->assertSame('paid', $payout2->status);
        $this->assertSame('TRF-BCA-20261212-01', $payout2->transfer_reference);
        $this->assertNotNull($payout2->paid_at);
        $this->assertStringStartsWith('/storage/payouts/proofs/', $payout2->proof_url);
        Storage::disk('public')->assertExists(substr($payout2->proof_url, strlen('/storage/')));

        $finalSummary = $balanceService->summary($vendor);
        $this->assertSame(5_000_000, $finalSummary['paid_payouts']);
        $this->assertSame(4_000_000, $finalSummary['available_balance']);

        // Status yang sudah paid tidak bisa dimutasi lagi
        $this->actingAs($admin)->patch('/admin/payouts/' . $payout2->id, [
            'status' => 'rejected',
        ])->assertSessionHas('error');
        $this->assertSame('paid', $payout2->fresh()->status);
    }

    public function test_admin_cancels_booking_with_partial_refund_and_rest_goes_to_vendor(): void
    {
        [$vendorUser, $vendor] = $this->createVendorUser('Vendor Refund', 'vrefund@test.com');
        $admin = $this->createAdminUser();
        $booking = $this->createPaidBooking($vendor, 10_000_000, 3_000_000, 'BK-REFUND-01');
        $booking->update(['commission_rate' => 10]);
        $balance = app(VendorBalance::class);
        $this->assertSame(0, $balance->summary($vendor)['available_balance']);

        // Validasi: refund melebihi dana masuk dan refund tanpa referensi ditolak
        $this->actingAs($admin)->post('/admin/bookings/BK-REFUND-01/batal', ['refund_amount' => 3_000_001, 'reason' => 'x'])
            ->assertSessionHasErrors('refund_amount');
        $this->actingAs($admin)->post('/admin/bookings/BK-REFUND-01/batal', ['refund_amount' => 2_000_000, 'reason' => 'x'])
            ->assertSessionHasErrors('transfer_reference');
        $this->actingAs($vendorUser)->post('/admin/bookings/BK-REFUND-01/batal', ['refund_amount' => 0, 'reason' => 'x'])->assertForbidden();

        // Refund 2jt, 1jt ditahan sebagai biaya pembatalan untuk vendor
        $this->actingAs($admin)->get('/admin/bookings/BK-REFUND-01')->assertOk()->assertSee('Batalkan &amp; Refund', false);
        $this->actingAs($admin)->post('/admin/bookings/BK-REFUND-01/batal', [
            'refund_amount' => 2_000_000, 'reason' => 'Customer membatalkan acara', 'transfer_reference' => 'TRF-RF-01',
        ])->assertSessionHas('status');

        $booking->refresh();
        $this->assertSame('cancelled', $booking->status);
        $this->assertSame(2_000_000, (int) $booking->refunded_amount);
        $this->assertSame(0, (int) $booking->remaining_amount);
        $this->assertSame(1, $booking->refunds()->count());
        $this->assertSame(900_000, $balance->summary($vendor)['available_balance']);
        $this->actingAs($admin)->get('/admin/bookings/BK-REFUND-01')->assertOk()->assertSee('TRF-RF-01')->assertDontSee('Batalkan Booking');

        // Booking yang sudah dibatalkan tidak bisa dibatalkan lagi
        $this->actingAs($admin)->post('/admin/bookings/BK-REFUND-01/batal', ['refund_amount' => 0, 'reason' => 'lagi'])->assertSessionHas('error');

        // Refund penuh -> status Dikembalikan, tidak ada hak vendor
        $full = $this->createPaidBooking($vendor, 5_000_000, 1_500_000, 'BK-REFUND-02');
        $this->actingAs($admin)->post('/admin/bookings/BK-REFUND-02/batal', [
            'refund_amount' => 1_500_000, 'reason' => 'Vendor berhalangan', 'transfer_reference' => 'TRF-RF-02',
        ])->assertSessionHas('status');
        $this->assertSame('refunded', $full->fresh()->status);
        $this->assertSame(900_000, $balance->summary($vendor)['available_balance']);
    }

    public function test_admin_can_configure_platform_commission_percentage(): void
    {
        $admin = $this->createAdminUser();

        $this->actingAs($admin)->put('/admin/settings/general', [
            'site_name' => 'Ans Wedding',
            'platform_commission_percent' => '12.5',
        ])->assertRedirect('/admin/settings/general');

        $this->assertSame('12.5', Setting::value('platform_commission_percent'));
        $this->assertSame(12.5, app(VendorBalance::class)->commissionRate());
    }
}
