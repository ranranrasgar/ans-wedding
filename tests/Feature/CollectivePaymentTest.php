<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Models\Role;
use App\Models\Service;
use App\Models\ServiceMedia;
use App\Models\User;
use App\Models\Vendor;
use App\Services\VendorBalance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CollectivePaymentTest extends TestCase
{
    use RefreshDatabase;

    private const SERVER_KEY = 'SB-Mid-server-TEST';

    private User $customer;
    private User $vendorUserA;
    private User $vendorUserB;
    private User $admin;
    private Vendor $vendorA;
    private Vendor $vendorB;
    private Category $catering;
    private Category $dekorasi;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.midtrans.server_key' => self::SERVER_KEY, 'services.midtrans.is_production' => false]);

        $vendorRole = Role::firstOrCreate(['name' => 'vendor'], ['description' => 'Vendor']);
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['description' => 'Admin']);
        $customerRole = Role::firstOrCreate(['name' => 'customer'], ['description' => 'Customer']);

        $this->customer = User::factory()->create();
        $this->customer->roles()->attach($customerRole);

        $this->vendorUserA = User::factory()->create();
        $this->vendorUserA->roles()->attach($vendorRole);
        $this->vendorA = Vendor::factory()->create(['owner_user_id' => $this->vendorUserA->id, 'name' => 'Vendor Catering Nusantara', 'status' => 'active']);

        $this->vendorUserB = User::factory()->create();
        $this->vendorUserB->roles()->attach($vendorRole);
        $this->vendorB = Vendor::factory()->create(['owner_user_id' => $this->vendorUserB->id, 'name' => 'Vendor Dekor Estetik', 'status' => 'active']);

        $this->admin = User::factory()->create();
        $this->admin->roles()->attach($adminRole);

        $this->catering = Category::create(['name' => 'Catering', 'slug' => 'catering', 'sort_order' => 1, 'status' => 'active']);
        $this->dekorasi = Category::create(['name' => 'Dekorasi', 'slug' => 'dekorasi', 'sort_order' => 2, 'status' => 'active']);
    }

    private function service(Vendor $vendor, Category $category, string $name, int $price, array $attrs = []): Service
    {
        $service = Service::factory()->create($attrs + [
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
            'name' => $name,
            'price' => $price,
            'unit' => 'paket',
            'status' => 'active',
        ]);

        ServiceMedia::create([
            'service_id' => $service->id,
            'media_type' => 'image',
            'url' => 'https://example.test/photo.jpg',
            'sort_order' => 1,
        ]);

        return $service;
    }

    private function midtransPayload(Payment $payment, string $status = 'settlement', string $code = '200'): array
    {
        $gross = number_format($payment->amount, 2, '.', '');

        return [
            'order_id' => $payment->payment_number,
            'status_code' => $code,
            'gross_amount' => $gross,
            'transaction_status' => $status,
            'payment_type' => 'qris',
            'transaction_id' => 'mid-col-' . $payment->payment_number,
            'signature_key' => hash('sha512', $payment->payment_number . $code . $gross . self::SERVER_KEY),
        ];
    }

    public function test_custom_builder_supports_multi_select_per_step_and_checkout_groups_by_vendor(): void
    {
        $catPrasmanan = $this->service($this->vendorA, $this->catering, 'Prasmanan VIP', 50_000, ['unit' => 'pax']);
        $catCoffee = $this->service($this->vendorB, $this->catering, 'Coffee Stall', 3_000_000, ['unit' => 'paket']);
        $dekPelaminan = $this->service($this->vendorB, $this->dekorasi, 'Pelaminan Modern', 15_000_000, ['unit' => 'paket']);
        $dekBackdrop = $this->service($this->vendorA, $this->dekorasi, 'Photo Booth Florist', 5_000_000, ['unit' => 'paket']);

        // Pilih 2 layanan berbeda di step Catering dan 2 layanan di step Dekorasi
        $this->post('/paket/custom/catering', ['service_id' => $catPrasmanan->id])->assertRedirect('/paket/custom/catering');
        $this->post('/paket/custom/catering', ['service_id' => $catCoffee->id])->assertRedirect('/paket/custom/catering');
        $this->post('/paket/custom/dekorasi', ['service_id' => $dekPelaminan->id])->assertRedirect('/paket/custom/dekorasi');
        $this->post('/paket/custom/dekorasi', ['service_id' => $dekBackdrop->id])->assertRedirect('/paket/custom/dekorasi');

        $this->actingAs($this->customer)
            ->post('/checkout', [
                'bride_name' => 'Ayu',
                'groom_name' => 'Dimas',
                'phone' => '081234567890',
                'wedding_date' => now()->addMonths(4)->toDateString(),
                'guest_count' => 200,
                'venue_name' => 'Balai Sudirman',
            ])
            ->assertRedirect('/checkout/selesai');

        // Vendor A: (50.000 * 200) + 5.000.000 = 15.000.000 (DP 4.500.000)
        // Vendor B: 3.000.000 + 15.000.000 = 18.000.000 (DP 5.400.000)
        $bookingA = Booking::where('vendor_id', $this->vendorA->id)->firstOrFail();
        $bookingB = Booking::where('vendor_id', $this->vendorB->id)->firstOrFail();

        $this->assertSame(2, $bookingA->items()->count());
        $this->assertSame(15_000_000, (int) $bookingA->total_amount);
        $this->assertSame(4_500_000, (int) $bookingA->dp_amount);

        $this->assertSame(2, $bookingB->items()->count());
        $this->assertSame(18_000_000, (int) $bookingB->total_amount);
        $this->assertSame(5_400_000, (int) $bookingB->dp_amount);

        // /checkout/selesai menawarkan opsi Bayar Kolektif (1 Invoice) maupun Bayar Per Vendor
        $this->actingAs($this->customer)->get('/checkout/selesai')
            ->assertOk()
            ->assertSee('Bayar Kolektif (1 Invoice)')
            ->assertSee('Bayar Per Vendor (Rp 4.500.000)')
            ->assertSee('Bayar Per Vendor (Rp 5.400.000)');
    }

    public function test_collective_checkout_and_settlement_allocates_bookings_and_prevents_double_counting(): void
    {
        Http::fake(['https://app.sandbox.midtrans.com/*' => Http::response([
            'token' => 'snap-collective-1',
            'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-collective-1',
        ])]);

        $svcA = $this->service($this->vendorA, $this->catering, 'Catering Gold', 10_000_000);
        $svcB = $this->service($this->vendorB, $this->dekorasi, 'Dekor Ballroom', 20_000_000);

        $this->post('/paket/custom/catering', ['service_id' => $svcA->id]);
        $this->post('/paket/custom/dekorasi', ['service_id' => $svcB->id]);

        // Langsung pilih "Buat Booking & Bayar Kolektif (1 Invoice)" di checkout
        $response = $this->actingAs($this->customer)->post('/checkout', [
            'bride_name' => 'Rina',
            'groom_name' => 'Budi',
            'phone' => '081234567891',
            'wedding_date' => now()->addMonths(5)->toDateString(),
            'guest_count' => 100,
            'payment_mode' => 'collective',
        ]);

        // DP A = 3.000.000, DP B = 6.000.000 => 1 invoice platform = 9.000.000
        $payment = Payment::whereNull('booking_id')->firstOrFail();
        $response->assertRedirect(route('invoices.show', $payment->payment_number));

        $this->assertSame(9_000_000, (int) $payment->amount);
        $this->assertSame('dp', $payment->payment_type);
        $this->assertSame(2, $payment->allocations()->count());

        Http::assertSentCount(1);
        Http::assertSent(fn ($req) => $req['transaction_details']['order_id'] === $payment->payment_number
            && $req['transaction_details']['gross_amount'] === 9_000_000);

        // Reuse invoice pending yang sama bila submit kolektif ulang untuk booking identik
        $bookingA = Booking::where('vendor_id', $this->vendorA->id)->firstOrFail();
        $bookingB = Booking::where('vendor_id', $this->vendorB->id)->firstOrFail();

        $this->actingAs($this->customer)->post(route('payments.collective.pay'), [
            'booking_ids' => [$bookingA->id, $bookingB->id],
        ])->assertRedirect(route('invoices.show', $payment->payment_number));
        Http::assertSentCount(1); // Tidak panggil Midtrans lagi

        // Halaman invoice menampilkan kedua booking dan tombol Bayar via Midtrans
        $this->actingAs($this->customer)->get(route('invoices.show', $payment->payment_number))
            ->assertOk()
            ->assertSee($payment->payment_number)
            ->assertSee('Vendor Catering Nusantara')
            ->assertSee('Vendor Dekor Estetik')
            ->assertSee('Rp 3.000.000')
            ->assertSee('Rp 6.000.000')
            ->assertSee('Rp 9.000.000')
            ->assertSee('Bayar 1 Invoice via Midtrans');

        // Notifikasi settlement dari Midtrans (dikirim 2x -> idempoten)
        $this->postJson('/payments/midtrans/notification', $this->midtransPayload($payment))->assertOk();
        $this->postJson('/payments/midtrans/notification', $this->midtransPayload($payment))->assertOk();

        $payment->refresh();
        $bookingA->refresh();
        $bookingB->refresh();

        $this->assertSame('paid', $payment->status);
        $this->assertSame(3_000_000, (int) $bookingA->paid_amount);
        $this->assertSame(7_000_000, (int) $bookingA->remaining_amount);
        $this->assertSame('partially_paid', $bookingA->payment_status);
        $this->assertSame('confirmed', $bookingA->status);

        $this->assertSame(6_000_000, (int) $bookingB->paid_amount);
        $this->assertSame(14_000_000, (int) $bookingB->remaining_amount);
        $this->assertSame('partially_paid', $bookingB->payment_status);
        $this->assertSame('confirmed', $bookingB->status);

        // Saldo per vendor hanya menghitung hak vendor masing-masing
        $balanceService = app(VendorBalance::class);
        $this->assertSame(3_000_000, $balanceService->summary($this->vendorA)['gross_paid']);
        $this->assertSame(6_000_000, $balanceService->summary($this->vendorB)['gross_paid']);

        // Dashboard customer menampilkan form kolektif untuk sisa tagihan & riwayat invoice
        $this->actingAs($this->customer)->get('/dashboard')
            ->assertOk()
            ->assertSee($payment->payment_number)
            ->assertSee('Bayar Kolektif Beberapa Vendor')
            ->assertSee('Rp 21.000.000');

        // Halaman booking tunggal menampilkan referensi invoice kolektif & nominal alokasi
        $this->actingAs($this->customer)->get('/booking/' . $bookingA->booking_number)
            ->assertOk()
            ->assertSee($payment->payment_number)
            ->assertSee('Kolektif (1 Invoice)')
            ->assertSee('Rp 3.000.000');

        // Riwayat transaksi Mitra A hanya menampilkan porsi Mitra A (3jt), tidak bocor ke Mitra B
        $this->actingAs($this->vendorUserA)->get('/mitra/transaksi')
            ->assertOk()
            ->assertSee($payment->payment_number)
            ->assertSee($bookingA->booking_number)
            ->assertDontSee($bookingB->booking_number)
            ->assertSee('Rp 3.000.000')
            ->assertSee('Invoice Kolektif Platform');

        // Laporan Keuangan Admin menghitung dana masuk platform SEKALI (Rp 9.000.000)
        $this->actingAs($this->admin)->get('/admin/finance')
            ->assertOk()
            ->assertSee($payment->payment_number)
            ->assertSee('Rp 9.000.000')
            ->assertSee('Kolektif (2 vendor)');

        // Customer melunasi sisa tagihan keduanya (7jt + 14jt = 21jt) dalam 1 invoice kolektif lagi
        $this->actingAs($this->customer)->post(route('payments.collective.pay'), [
            'booking_ids' => [$bookingA->id, $bookingB->id],
        ]);
        $settlementPayment = Payment::whereNull('booking_id')->where('id', '!=', $payment->id)->firstOrFail();
        $this->assertSame(21_000_000, (int) $settlementPayment->amount);
        $this->assertSame('full_payment', $settlementPayment->payment_type);

        $this->postJson('/payments/midtrans/notification', $this->midtransPayload($settlementPayment))->assertOk();

        $this->assertSame('paid', $bookingA->fresh()->payment_status);
        $this->assertSame(0, (int) $bookingA->fresh()->remaining_amount);
        $this->assertSame('paid', $bookingB->fresh()->payment_status);
        $this->assertSame(0, (int) $bookingB->fresh()->remaining_amount);
        $this->assertSame(30_000_000, (int) Payment::where('status', 'paid')->sum('amount'));
    }

    public function test_per_vendor_payment_remains_independent_when_customer_has_multiple_bookings(): void
    {
        Http::fake(['https://app.sandbox.midtrans.com/*' => Http::response([
            'token' => 'snap-single-1',
            'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-single-1',
        ])]);

        $svcA = $this->service($this->vendorA, $this->catering, 'Catering Single', 10_000_000);
        $svcB = $this->service($this->vendorB, $this->dekorasi, 'Dekor Single', 20_000_000);

        $this->post('/paket/custom/catering', ['service_id' => $svcA->id]);
        $this->post('/paket/custom/dekorasi', ['service_id' => $svcB->id]);

        $this->actingAs($this->customer)->post('/checkout', [
            'bride_name' => 'Siti',
            'groom_name' => 'Andi',
            'phone' => '081234567892',
            'wedding_date' => now()->addMonths(3)->toDateString(),
            'guest_count' => 100,
        ])->assertRedirect('/checkout/selesai');

        $bookingA = Booking::where('vendor_id', $this->vendorA->id)->firstOrFail();
        $bookingB = Booking::where('vendor_id', $this->vendorB->id)->firstOrFail();

        // Bayar Vendor A saja secara terpisah
        $this->actingAs($this->customer)->post('/booking/' . $bookingA->booking_number . '/bayar')
            ->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-single-1');

        $paymentA = $bookingA->payments()->firstOrFail();
        $this->assertSame(3_000_000, (int) $paymentA->amount);
        $this->assertFalse($paymentA->isCollective());

        $this->postJson('/payments/midtrans/notification', $this->midtransPayload($paymentA))->assertOk();

        $this->assertSame('confirmed', $bookingA->fresh()->status);
        $this->assertSame('pending_payment', $bookingB->fresh()->status);
        $this->assertSame(0, PaymentAllocation::count());
    }

    public function test_other_user_cannot_view_or_bundle_foreign_bookings_into_collective_invoice(): void
    {
        Http::fake(['https://app.sandbox.midtrans.com/*' => Http::response([
            'token' => 'snap-sec-1',
            'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-sec-1',
        ])]);

        $svcA = $this->service($this->vendorA, $this->catering, 'Catering A', 10_000_000);
        $svcB = $this->service($this->vendorB, $this->dekorasi, 'Dekor B', 20_000_000);

        $this->post('/paket/custom/catering', ['service_id' => $svcA->id]);
        $this->post('/paket/custom/dekorasi', ['service_id' => $svcB->id]);

        $this->actingAs($this->customer)->post('/checkout', [
            'bride_name' => 'Lia',
            'groom_name' => 'Rafi',
            'phone' => '081234567893',
            'wedding_date' => now()->addMonths(4)->toDateString(),
            'guest_count' => 100,
            'payment_mode' => 'collective',
        ]);

        $payment = Payment::whereNull('booking_id')->firstOrFail();
        $intruder = User::factory()->create();

        $this->actingAs($intruder)->get(route('invoices.show', $payment->payment_number))->assertForbidden();

        $bookingIds = Booking::pluck('id')->all();
        $this->actingAs($intruder)->post(route('payments.collective.pay'), ['booking_ids' => $bookingIds])
            ->assertSessionHas('error');
    }

    public function test_google_user_checkout_with_existing_phone_does_not_fail_with_unique_constraint(): void
    {
        Http::fake(['https://app.sandbox.midtrans.com/*' => Http::response([
            'token' => 'snap-google-1',
            'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-google-1',
        ])]);

        User::factory()->create(['phone' => '081333335871']);
        $googleUser = User::factory()->create(['phone' => null, 'google_id' => 'google-oauth-123']);

        $svcA = $this->service($this->vendorA, $this->catering, 'Catering Google', 10_000_000);
        $svcB = $this->service($this->vendorB, $this->dekorasi, 'Dekor Google', 20_000_000);

        $this->post('/paket/custom/catering', ['service_id' => $svcA->id]);
        $this->post('/paket/custom/dekorasi', ['service_id' => $svcB->id]);

        $response = $this->actingAs($googleUser)->post('/checkout', [
            'bride_name' => 'Maya',
            'groom_name' => 'Raka',
            'phone' => '081333335871',
            'wedding_date' => now()->addMonths(4)->toDateString(),
            'guest_count' => 100,
            'payment_mode' => 'collective',
        ]);

        $payment = Payment::whereNull('booking_id')->firstOrFail();
        $response->assertRedirect(route('invoices.show', $payment->payment_number));

        $this->assertNull($googleUser->fresh()->phone);
        $booking = Booking::where('user_id', $googleUser->id)->firstOrFail();
        $this->assertStringContainsString('Kontak WA: 081333335871', (string) $booking->customer_notes);

        Http::assertSent(fn ($req) => ! array_key_exists('phone', $req['customer_details'] ?? []));
    }

    public function test_admin_and_vendor_visiting_booking_or_invoice_route_redirect_cleanly_instead_of_404(): void
    {
        Http::fake(['https://app.sandbox.midtrans.com/*' => Http::response([
            'token' => 'snap-route-1',
            'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-route-1',
        ])]);

        $svcA = $this->service($this->vendorA, $this->catering, 'Catering Route', 10_000_000);
        $svcB = $this->service($this->vendorB, $this->dekorasi, 'Dekor Route', 20_000_000);

        $this->post('/paket/custom/catering', ['service_id' => $svcA->id]);
        $this->post('/paket/custom/dekorasi', ['service_id' => $svcB->id]);

        $this->actingAs($this->customer)->post('/checkout', [
            'bride_name' => 'Ani',
            'groom_name' => 'Bambang',
            'phone' => '081234567894',
            'wedding_date' => now()->addMonths(4)->toDateString(),
            'guest_count' => 100,
            'payment_mode' => 'collective',
        ]);

        $payment = Payment::whereNull('booking_id')->firstOrFail();
        $bookingA = Booking::where('vendor_id', $this->vendorA->id)->firstOrFail();

        // Admin membuka halaman invoice melihat link ke /admin/bookings/{number}
        $this->actingAs($this->admin)->get(route('invoices.show', $payment->payment_number))
            ->assertOk()
            ->assertSee(route('admin.bookings.show', $bookingA->booking_number), false);

        // Admin membuka langsung /booking/{number} -> diarahkan ke halaman admin, bukan 404
        $this->actingAs($this->admin)->get('/booking/' . $bookingA->booking_number)
            ->assertRedirect(route('admin.bookings.show', $bookingA->booking_number));

        // Vendor pemilik booking membuka langsung /booking/{number} -> diarahkan ke portal mitra
        $this->actingAs($this->vendorUserA)->get('/booking/' . $bookingA->booking_number)
            ->assertRedirect('/mitra/booking/' . $bookingA->booking_number);

        // Customer lain tetap mendapat 404
        $this->actingAs(User::factory()->create())->get('/booking/' . $bookingA->booking_number)
            ->assertNotFound();
    }
}
