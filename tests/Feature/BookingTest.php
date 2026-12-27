<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Service;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorAvailability;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private const SERVER_KEY = 'SB-Mid-server-TEST';

    private User $user;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.midtrans.server_key' => self::SERVER_KEY, 'services.midtrans.is_production' => false]);

        $this->user = User::factory()->create();
        $this->category = Category::create(['name' => 'Complete Wedding', 'slug' => 'complete-wedding']);
    }

    private function vendor(): Vendor
    {
        return Vendor::factory()->create(['status' => 'active']);
    }

    private function package(int $price = 100_000_000): Package
    {
        return Package::factory()->create([
            'vendor_id' => $this->vendor()->id,
            'name' => 'Paket Elegant Garden',
            'slug' => 'elegant-garden',
            'base_price' => $price,
            'status' => 'active',
        ]);
    }

    private function service(Vendor $vendor, string $name, int $price, string $unit = 'event'): Service
    {
        return Service::factory()->create([
            'vendor_id' => $vendor->id, 'category_id' => $this->category->id,
            'name' => $name, 'price' => $price, 'unit' => $unit, 'status' => 'active',
        ]);
    }

    private function form(array $overrides = []): array
    {
        return $overrides + [
            'bride_name' => 'Aulia',
            'groom_name' => 'Rizky',
            'wedding_date' => now()->addMonths(6)->toDateString(),
            'guest_count' => 300,
            'venue_name' => 'Gedung Serbaguna',
            'phone' => '081234567890',
        ];
    }

    private function bookPackage(): Booking
    {
        $package = $this->package();
        $this->actingAs($this->user)->post('/checkout', $this->form(['package' => $package->slug]));

        return Booking::firstOrFail();
    }

    private function notification(Payment $payment, string $status, ?string $signature = null): array
    {
        $gross = $payment->amount . '.00';

        return [
            'order_id' => $payment->payment_number,
            'status_code' => '200',
            'gross_amount' => $gross,
            'transaction_status' => $status,
            'transaction_id' => 'trx-123',
            'payment_type' => 'bank_transfer',
            'signature_key' => $signature ?? hash('sha512', $payment->payment_number . '200' . $gross . self::SERVER_KEY),
        ];
    }

    // ---- Checkout ----

    public function test_guest_must_login_to_checkout(): void
    {
        $this->get('/checkout?package=apa-saja')->assertRedirect('/login');
    }

    public function test_checkout_page_shows_package_and_dp(): void
    {
        $this->package(100_000_000);

        $this->actingAs($this->user)->get('/checkout?package=elegant-garden')
            ->assertOk()
            ->assertSee('Paket Elegant Garden')
            ->assertSee('Rp 30.000.000'); // DP 30%
    }

    public function test_checkout_without_selection_goes_back_to_builder(): void
    {
        $this->actingAs($this->user)->get('/checkout')->assertRedirect('/paket/custom');
    }

    public function test_booking_a_package_creates_pending_booking(): void
    {
        $booking = $this->bookPackage();

        $this->assertSame(100_000_000, (int) $booking->total_amount);
        $this->assertSame(30_000_000, (int) $booking->dp_amount);
        $this->assertSame(100_000_000, (int) $booking->remaining_amount);
        $this->assertSame('pending_payment', $booking->status);
        $this->assertSame('unpaid', $booking->payment_status);
        $this->assertSame($this->user->id, $booking->user_id);
        $this->assertSame('Aulia', $booking->weddingProfile->bride_name);
        $this->assertCount(1, $booking->items);
        $this->assertSame('Paket Elegant Garden', $booking->items->first()->service_name);
        $this->assertSame('pending_payment', $booking->histories()->first()->to_status);
    }

    public function test_custom_checkout_creates_one_booking_per_vendor(): void
    {
        $a = $this->vendor();
        $b = $this->vendor();
        $catering = $this->service($a, 'Catering Prasmanan', 100_000, 'pax');
        $dekor = $this->service($a, 'Dekor Taman', 20_000_000);
        $makeup = $this->service($b, 'Rias Adat', 5_000_000);

        $this->actingAs($this->user)
            ->withSession(['build_wedding' => [
                'c1' => $catering->id, 'c2' => $dekor->id, 'c3' => $makeup->id,
            ]])
            ->post('/checkout', $this->form(['guest_count' => 300]))
            ->assertRedirect('/checkout/selesai');

        $this->assertSame(2, Booking::count());

        $bookingA = Booking::where('vendor_id', $a->id)->firstOrFail();
        // 100.000 x 300 pax + 20.000.000
        $this->assertSame(50_000_000, (int) $bookingA->total_amount);
        $this->assertSame(300, $bookingA->items->firstWhere('service_name', 'Catering Prasmanan')->quantity);
        $this->assertSame(5_000_000, (int) Booking::where('vendor_id', $b->id)->value('total_amount'));

        $this->assertEmpty(session('build_wedding'));
    }

    public function test_cannot_book_vendor_unavailable_on_that_date(): void
    {
        $package = $this->package();
        $date = now()->addMonths(6)->toDateString();
        VendorAvailability::create(['vendor_id' => $package->vendor_id, 'date' => $date, 'status' => 'booked']);

        $this->actingAs($this->user)
            ->post('/checkout', $this->form(['package' => $package->slug, 'wedding_date' => $date]))
            ->assertSessionHasErrors('wedding_date');

        $this->assertSame(0, Booking::count());
    }

    public function test_wedding_date_must_be_in_the_future(): void
    {
        $package = $this->package();

        $this->actingAs($this->user)
            ->post('/checkout', $this->form(['package' => $package->slug, 'wedding_date' => now()->toDateString()]))
            ->assertSessionHasErrors('wedding_date');
    }

    public function test_success_page_lists_new_bookings(): void
    {
        $booking = $this->bookPackage();

        $this->actingAs($this->user)->withSession(['new_bookings' => [$booking->id]])
            ->get('/checkout/selesai')
            ->assertOk()
            ->assertSee($booking->booking_number);
    }

    public function test_booking_page_is_only_visible_to_its_owner(): void
    {
        $booking = $this->bookPackage();

        $this->actingAs($this->user)->get('/booking/' . $booking->booking_number)->assertOk();
        $this->actingAs(User::factory()->create())->get('/booking/' . $booking->booking_number)->assertNotFound();
    }

    // ---- Pembayaran (Midtrans Snap) ----

    public function test_paying_creates_dp_payment_and_redirects_to_midtrans(): void
    {
        Http::fake(['app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
            'token' => 'snap-token', 'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token',
        ], 201)]);
        $booking = $this->bookPackage();

        $this->actingAs($this->user)->post('/booking/' . $booking->booking_number . '/bayar')
            ->assertRedirect('https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token');

        $payment = $booking->payments()->firstOrFail();
        $this->assertSame('dp', $payment->payment_type);
        $this->assertSame(30_000_000, (int) $payment->amount);
        $this->assertSame('pending', $payment->status);

        Http::assertSent(fn ($request) => $request['transaction_details']['order_id'] === $payment->payment_number
            && $request['transaction_details']['gross_amount'] === 30_000_000
            && $request->hasHeader('Authorization', 'Basic ' . base64_encode(self::SERVER_KEY . ':')));
    }

    public function test_paying_without_midtrans_key_shows_error(): void
    {
        config(['services.midtrans.server_key' => null]);
        Http::fake();
        $booking = $this->bookPackage();

        $this->actingAs($this->user)->post('/booking/' . $booking->booking_number . '/bayar')
            ->assertSessionHas('error');

        Http::assertNothingSent();
        $this->assertSame(0, $booking->payments()->count());
    }

    public function test_settlement_notification_confirms_booking_once(): void
    {
        $booking = $this->bookPackage();
        $payment = $booking->payments()->create([
            'payment_number' => 'PAY-TEST-1', 'amount' => 30_000_000, 'payment_type' => 'dp',
            'method' => 'midtrans', 'provider' => 'midtrans', 'status' => 'pending',
        ]);

        $this->postJson('/payments/midtrans/notification', $this->notification($payment, 'settlement'))->assertOk();
        $this->postJson('/payments/midtrans/notification', $this->notification($payment, 'settlement'))->assertOk();

        $booking->refresh();
        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertSame(30_000_000, (int) $booking->paid_amount);
        $this->assertSame(70_000_000, (int) $booking->remaining_amount);
        $this->assertSame('partially_paid', $booking->payment_status);
        $this->assertSame('confirmed', $booking->status);
        $this->assertSame(1, $booking->histories()->where('to_status', 'confirmed')->count());

        // Komisi dikunci saat dana pertama masuk; perubahan pengaturan sesudahnya tidak berpengaruh.
        $lockedRate = (float) $booking->commission_rate;
        $this->assertSame((float) app(\App\Services\VendorBalance::class)->commissionRate(), $lockedRate);
        \App\Models\Setting::put(['platform_commission_percent' => '25']);
        $this->assertSame($lockedRate, (float) $booking->fresh()->commission_rate);
    }

    public function test_notification_with_bad_signature_is_rejected(): void
    {
        $booking = $this->bookPackage();
        $payment = $booking->payments()->create([
            'payment_number' => 'PAY-TEST-2', 'amount' => 30_000_000, 'payment_type' => 'dp',
            'method' => 'midtrans', 'provider' => 'midtrans', 'status' => 'pending',
        ]);

        $this->postJson('/payments/midtrans/notification', $this->notification($payment, 'settlement', 'palsu'))->assertForbidden();

        $this->assertSame('pending', $payment->fresh()->status);
        $this->assertSame(0, (int) $booking->fresh()->paid_amount);
    }

    public function test_expired_notification_marks_payment_expired(): void
    {
        $booking = $this->bookPackage();
        $payment = $booking->payments()->create([
            'payment_number' => 'PAY-TEST-3', 'amount' => 30_000_000, 'payment_type' => 'dp',
            'method' => 'midtrans', 'provider' => 'midtrans', 'status' => 'pending',
        ]);

        $this->postJson('/payments/midtrans/notification', $this->notification($payment, 'expire'))->assertOk();

        $this->assertSame('expired', $payment->fresh()->status);
        $this->assertSame('pending_payment', $booking->fresh()->status);
    }

    public function test_after_dp_next_payment_is_the_remaining_amount(): void
    {
        Http::fake(['*' => Http::response(['token' => 't', 'redirect_url' => 'https://example.test/pay'], 201)]);
        $booking = $this->bookPackage();
        $dp = $booking->payments()->create([
            'payment_number' => 'PAY-TEST-4', 'amount' => 30_000_000, 'payment_type' => 'dp',
            'method' => 'midtrans', 'provider' => 'midtrans', 'status' => 'pending',
        ]);
        $this->postJson('/payments/midtrans/notification', $this->notification($dp, 'settlement'));

        $this->actingAs($this->user)->post('/booking/' . $booking->booking_number . '/bayar');

        $next = $booking->payments()->where('payment_type', 'full_payment')->firstOrFail();
        $this->assertSame(70_000_000, (int) $next->amount);
    }
}
