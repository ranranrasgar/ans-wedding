<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Invitation;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Portfolio;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WeddingProfile;
use App\Services\BookingPaymentService;
use App\Services\Midtrans;
use App\Support\InvitationTemplates;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AuditRegressionTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $roleName, array $attrs = []): User
    {
        $role = Role::firstOrCreate(['name' => $roleName], ['description' => ucfirst($roleName)]);
        $user = User::factory()->create($attrs);
        $user->roles()->attach($role);

        return $user;
    }

    public function test_midtrans_webhook_rejects_unconfigured_key_and_non_scalar_payload(): void
    {
        $midtrans = app(Midtrans::class);

        config(['services.midtrans.server_key' => null]);
        $forgedWithEmptyKey = hash('sha512', 'PAY-EMPTY-12001000.00');
        $this->assertFalse($midtrans->isValidSignature([
            'order_id' => 'PAY-EMPTY-1',
            'status_code' => '200',
            'gross_amount' => '1000.00',
            'signature_key' => $forgedWithEmptyKey,
        ]));

        config(['services.midtrans.server_key' => 'test-secret-key']);
        $this->postJson('/payments/midtrans/notification', [
            'order_id' => ['non-scalar-array'],
            'status_code' => '200',
            'gross_amount' => '1000.00',
            'signature_key' => 'anything',
        ])->assertForbidden();
    }

    public function test_booking_allocation_amount_for_returns_exact_share_when_not_preloaded(): void
    {
        $user = $this->createUserWithRole('customer');
        $profile = WeddingProfile::create([
            'user_id' => $user->id,
            'bride_name' => 'Dina',
            'groom_name' => 'Raka',
            'wedding_date' => now()->addMonths(3)->toDateString(),
        ]);

        $vendorA = Vendor::factory()->create(['status' => 'active']);
        $vendorB = Vendor::factory()->create(['status' => 'active']);

        $bookingA = Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $user->id,
            'wedding_profile_id' => $profile->id,
            'vendor_id' => $vendorA->id,
            'wedding_date' => $profile->wedding_date,
            'guest_count' => 100,
            'subtotal' => 1_000_000,
            'total_amount' => 1_000_000,
            'dp_amount' => 300_000,
            'paid_amount' => 0,
            'remaining_amount' => 1_000_000,
            'status' => 'pending_payment',
            'payment_status' => 'unpaid',
        ]);

        $bookingB = Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $user->id,
            'wedding_profile_id' => $profile->id,
            'vendor_id' => $vendorB->id,
            'wedding_date' => $profile->wedding_date,
            'guest_count' => 100,
            'subtotal' => 2_500_000,
            'total_amount' => 2_500_000,
            'dp_amount' => 750_000,
            'paid_amount' => 0,
            'remaining_amount' => 2_500_000,
            'status' => 'pending_payment',
            'payment_status' => 'unpaid',
        ]);

        $payment = Payment::create([
            'booking_id' => null,
            'user_id' => $user->id,
            'payment_number' => Payment::generateNumber(),
            'amount' => 1_050_000,
            'payment_type' => 'dp',
            'method' => 'midtrans',
            'provider' => 'midtrans',
            'status' => 'pending',
        ]);

        $payment->allocations()->create(['booking_id' => $bookingA->id, 'amount' => 300_000, 'payment_type' => 'dp']);
        $payment->allocations()->create(['booking_id' => $bookingB->id, 'amount' => 750_000, 'payment_type' => 'dp']);

        $freshB = Booking::findOrFail($bookingB->id);
        $this->assertFalse($freshB->relationLoaded('paymentAllocations'));
        $this->assertSame(750_000, $freshB->allocationAmountFor($payment->fresh('allocations')));
    }

    public function test_dp_completed_booking_remains_payable_and_counts_in_dashboard_remaining(): void
    {
        config(['services.midtrans.server_key' => 'test-secret']);
        Http::fake(['*' => Http::response(['token' => 'tok', 'redirect_url' => 'https://snap.test/pay'], 201)]);

        $user = $this->createUserWithRole('customer');
        $vendor = Vendor::factory()->create(['status' => 'active']);
        $profile = WeddingProfile::create([
            'user_id' => $user->id,
            'bride_name' => 'Siti',
            'groom_name' => 'Budi',
            'wedding_date' => now()->addMonths(2)->toDateString(),
        ]);

        $booking = Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $user->id,
            'wedding_profile_id' => $profile->id,
            'vendor_id' => $vendor->id,
            'wedding_date' => $profile->wedding_date,
            'guest_count' => 200,
            'subtotal' => 1_000_000,
            'total_amount' => 1_000_000,
            'dp_amount' => 300_000,
            'paid_amount' => 300_000,
            'remaining_amount' => 700_000,
            'status' => 'completed',
            'payment_status' => 'partially_paid',
        ]);

        $this->assertTrue($booking->canBePaid());
        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('remainingTotal', 700_000);

        $this->actingAs($user)
            ->post('/booking/' . $booking->booking_number . '/bayar')
            ->assertRedirect('https://snap.test/pay');
    }

    public function test_cached_snap_payment_cannot_bypass_date_availability_when_quota_fills(): void
    {
        config(['services.midtrans.server_key' => 'test-secret']);
        Http::fake(['*' => Http::response(['token' => 'tok', 'redirect_url' => 'https://snap.test/cached'], 201)]);

        $vendor = Vendor::factory()->create(['status' => 'active', 'daily_booking_capacity' => 1]);
        $date = now()->addMonths(3)->toDateString();

        $custA = $this->createUserWithRole('customer');
        $profA = WeddingProfile::create(['user_id' => $custA->id, 'bride_name' => 'A', 'groom_name' => 'B', 'wedding_date' => $date]);
        $bookingA = Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $custA->id,
            'wedding_profile_id' => $profA->id,
            'vendor_id' => $vendor->id,
            'wedding_date' => $date,
            'guest_count' => 100,
            'subtotal' => 1_000_000,
            'total_amount' => 1_000_000,
            'dp_amount' => 300_000,
            'paid_amount' => 0,
            'remaining_amount' => 1_000_000,
            'status' => 'pending_payment',
            'payment_status' => 'unpaid',
        ]);

        $service = app(BookingPaymentService::class);
        $cached = $service->paySingle($bookingA);
        $this->assertSame('https://snap.test/cached', $cached->payment_url);

        $custB = $this->createUserWithRole('customer');
        $profB = WeddingProfile::create(['user_id' => $custB->id, 'bride_name' => 'C', 'groom_name' => 'D', 'wedding_date' => $date]);
        Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $custB->id,
            'wedding_profile_id' => $profB->id,
            'vendor_id' => $vendor->id,
            'wedding_date' => $date,
            'guest_count' => 100,
            'subtotal' => 1_000_000,
            'total_amount' => 1_000_000,
            'dp_amount' => 300_000,
            'paid_amount' => 300_000,
            'remaining_amount' => 700_000,
            'status' => 'confirmed',
            'payment_status' => 'partially_paid',
        ]);

        $this->expectException(\RuntimeException::class);
        $service->paySingle($bookingA->fresh());
    }

    public function test_inactive_vendor_packages_portfolios_and_availability_are_hidden(): void
    {
        $category = Category::create(['name' => 'Catering', 'slug' => 'catering', 'status' => 'active']);
        $inactiveVendor = Vendor::factory()->create(['status' => 'inactive', 'verification_status' => 'verified']);
        $activeVendor = Vendor::factory()->create(['status' => 'active', 'verification_status' => 'verified']);

        Package::create([
            'vendor_id' => $inactiveVendor->id,
            'category_id' => $category->id,
            'name' => 'Paket Vendor Nonaktif',
            'slug' => 'paket-vendor-nonaktif',
            'base_price' => 5_000_000,
            'cover_url' => 'https://example.test/cover.jpg',
            'status' => 'active',
            'featured' => true,
        ]);

        Portfolio::create([
            'vendor_id' => $inactiveVendor->id,
            'title' => 'Portofolio Nonaktif',
            'slug' => 'portofolio-nonaktif',
            'cover_url' => 'https://example.test/p.jpg',
            'status' => 'active',
            'is_featured' => true,
        ]);

        Service::factory()->create([
            'vendor_id' => $activeVendor->id,
            'category_id' => $category->id,
            'name' => 'Layanan Aktif',
            'slug' => 'layanan-aktif',
            'price' => 1_000_000,
            'status' => 'active',
        ]);
        Service::factory()->create([
            'vendor_id' => $activeVendor->id,
            'category_id' => $category->id,
            'name' => 'Layanan Draft',
            'slug' => 'layanan-draft',
            'price' => 1_000_000,
            'status' => 'inactive',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Paket Vendor Nonaktif')
            ->assertDontSee('Portofolio Nonaktif');

        $this->get('/paket')
            ->assertOk()
            ->assertDontSee('Paket Vendor Nonaktif');

        $this->getJson('/paket/paket-vendor-nonaktif/ketersediaan?tanggal=' . now()->addMonth()->toDateString())
            ->assertNotFound();

        $this->get('/vendor')
            ->assertOk()
            ->assertViewHas('vendors', fn ($v) => (int) $v->first()->services_count === 1);
    }

    public function test_array_query_parameters_do_not_trigger_500_on_checkout_or_invitation(): void
    {
        $user = $this->createUserWithRole('customer');
        $inv = Invitation::create([
            'user_id' => $user->id,
            'subdomain' => 'array-guard-test',
            'template_key' => 'classic-burgundy',
            'layout_sections' => InvitationTemplates::normalizeSections(null),
            'is_published' => true,
            'admin_complimentary' => true,
        ]);

        $this->actingAs($user)->get('/checkout?package[]=bad')->assertNotFound();
        $this->actingAs($user)->get('/undangan-saya/preview?to[]=bad')->assertOk();
        $this->get('/u/' . $inv->subdomain . '?to[]=bad')->assertOk();
    }

    public function test_admin_can_clear_nullable_client_wedding_profile_fields_and_revoke_sessions(): void
    {
        $admin = $this->createUserWithRole('admin');
        $client = $this->createUserWithRole('customer', ['status' => 'active']);
        $profile = WeddingProfile::create([
            'user_id' => $client->id,
            'bride_name' => 'Lama',
            'groom_name' => 'LamaPria',
            'venue_name' => 'Gedung Lama',
            'wedding_location' => 'Bandung',
        ]);

        $this->actingAs($admin)
            ->put('/admin/clients/' . $client->id, [
                'full_name' => $client->full_name,
                'email' => $client->email,
                'status' => 'active',
                'bride_name' => '',
                'venue_name' => '',
                'wedding_location' => '',
            ])
            ->assertRedirect();

        $profile->refresh();
        $this->assertNull($profile->bride_name);
        $this->assertNull($profile->venue_name);
        $this->assertNull($profile->wedding_location);
        $this->assertSame('LamaPria', $profile->groom_name);

        if (\Illuminate\Support\Facades\Schema::hasTable('sessions')) {
            DB::table('sessions')->insert([
                'id' => 'sess-user-revoke',
                'user_id' => $client->id,
                'payload' => base64_encode('test'),
                'last_activity' => time(),
            ]);
        }

        $this->actingAs($admin)
            ->patch('/admin/settings/users/' . $client->id, [
                'roles' => ['customer'],
                'status' => 'suspended',
            ])
            ->assertRedirect();

        if (\Illuminate\Support\Facades\Schema::hasTable('sessions')) {
            $this->assertDatabaseMissing('sessions', ['id' => 'sess-user-revoke']);
        }

        $this->actingAs($client->fresh())
            ->get('/mitra')
            ->assertForbidden();
    }

    public function test_mitra_profile_separates_vendor_and_account_validation_bags(): void
    {
        $user = $this->createUserWithRole('vendor');
        Vendor::factory()->create(['owner_user_id' => $user->id, 'status' => 'active', 'email' => 'bisnis@test.id']);

        $response = $this->actingAs($user)
            ->from('/mitra/profil')
            ->put('/mitra/profil/usaha', [
                'name' => 'Vendor Test',
                'city' => 'Bandung',
                'email' => 'bukan-email-valid',
            ]);

        $response->assertRedirect('/mitra/profil');
        $response->assertSessionHasErrorsIn('vendorProfile', ['email']);
        $this->assertFalse(session('errors')?->getBag('accountProfile')->has('email') ?? false);
    }

    public function test_kala_templates_render_cleanly_without_base_blank_and_show_rsvp_confirmation(): void
    {
        $user = $this->createUserWithRole('customer');
        $inv = Invitation::create([
            'user_id' => $user->id,
            'subdomain' => 'kala-regression',
            'template_key' => 'kala-senja-pesisir',
            'layout_sections' => InvitationTemplates::normalizeSections(null),
            'is_published' => true,
            'admin_complimentary' => true,
        ]);

        $this->actingAs($user)
            ->get('/undangan-saya/preview?template=kala-senja-pesisir&embed=1')
            ->assertOk()
            ->assertDontSee('<base target="_blank">', false)
            ->assertDontSee('Dua Keluarga, Satu Tujuan');

        $response = $this->followingRedirects()->post('/u/' . $inv->subdomain . '/rsvp', [
            'guest_name' => 'Tamu Audit',
            'attendance' => 'hadir',
            'guest_count' => 1,
            'message' => 'Selamat menempuh hidup baru!',
        ]);

        $response->assertOk()->assertSee('inv-rsvp-toast');

        $inv->update([
            'template_key' => 'kala-tiket-kenangan',
            'layout_sections' => [
                ['key' => 'countdown', 'enabled' => false],
                ['key' => 'rsvp', 'enabled' => false],
            ],
        ]);

        $this->get('/u/' . $inv->subdomain)
            ->assertOk()
            ->assertDontSee('POTONGAN RSVP')
            ->assertDontSee('id="inv-countdown"', false);
    }
}
