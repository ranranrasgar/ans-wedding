<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Service;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** Bug 1–3: double booking tanggal vendor, tagihan ganda, dan booking tak dibayar yang menggantung. */
class BookingIntegrityTest extends TestCase
{
    use RefreshDatabase;

    private const SERVER_KEY = 'SB-Mid-server-TEST';

    private Category $category;
    private string $date;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.midtrans.server_key' => self::SERVER_KEY, 'services.midtrans.is_production' => false]);

        $this->category = Category::create(['name' => 'Complete Wedding', 'slug' => 'complete-wedding']);
        $this->date = now()->addMonths(6)->toDateString();
    }

    private function package(array $vendor = []): Package
    {
        return Package::factory()->create([
            'vendor_id' => Vendor::factory()->create(['status' => 'active'] + $vendor)->id,
            'slug' => 'paket-uji',
            'base_price' => 100_000_000,
            'status' => 'active',
        ]);
    }

    private function form(array $overrides = []): array
    {
        return $overrides + [
            'bride_name' => 'Aulia',
            'groom_name' => 'Rizky',
            'wedding_date' => $this->date,
            'guest_count' => 300,
            'phone' => '0812' . random_int(10000000, 99999999),
        ];
    }

    private function book(User $user, string $slug = 'paket-uji'): Booking
    {
        $this->actingAs($user)->post('/checkout', $this->form(['package' => $slug]))->assertSessionHasNoErrors();

        return Booking::where('user_id', $user->id)->latest()->firstOrFail();
    }

    private function settle(Payment $payment, string $status = 'settlement'): void
    {
        $gross = $payment->amount . '.00';

        $this->postJson('/payments/midtrans/notification', [
            'order_id' => $payment->payment_number,
            'status_code' => '200',
            'gross_amount' => $gross,
            'transaction_status' => $status,
            'transaction_id' => 'trx-' . $payment->payment_number,
            'payment_type' => 'bank_transfer',
            'signature_key' => hash('sha512', $payment->payment_number . '200' . $gross . self::SERVER_KEY),
        ])->assertOk();
    }

    private function pendingPayment(Booking $booking, int $amount, string $number): Payment
    {
        return $booking->payments()->create([
            'user_id' => $booking->user_id, 'payment_number' => $number, 'amount' => $amount,
            'payment_type' => 'dp', 'method' => 'midtrans', 'provider' => 'midtrans', 'status' => 'pending',
            'payment_url' => 'https://example.test/' . $number, 'expired_at' => now()->addDay(),
        ]);
    }

    private function fakeMidtrans(string $cancelCode = '200', ?array $status = null): void
    {
        Http::fake([
            'api.sandbox.midtrans.com/v2/*/status' => $status
                ? Http::response($status)
                : Http::response(['status_code' => '404', 'status_message' => 'Transaction doesn\'t exist.'], 404),
            'api.sandbox.midtrans.com/v2/*/cancel' => Http::response(
                ['status_code' => $cancelCode, 'transaction_status' => $cancelCode === '200' ? 'cancel' : null],
                $cancelCode === '200' ? 200 : (int) $cancelCode
            ),
            'app.sandbox.midtrans.com/*' => Http::response(['token' => 'snap', 'redirect_url' => 'https://example.test/snap-baru'], 201),
        ]);
    }

    // ---- Bug 1: tanggal vendor ----

    public function test_confirmed_booking_closes_vendor_date_for_other_customers(): void
    {
        $this->package();
        $first = $this->book(User::factory()->create());
        $this->settle($this->pendingPayment($first, 30_000_000, 'PAY-A'));
        $this->assertSame('confirmed', $first->fresh()->status);

        $this->actingAs(User::factory()->create())
            ->post('/checkout', $this->form(['package' => 'paket-uji']))
            ->assertSessionHasErrors('wedding_date');

        $this->getJson('/paket/paket-uji/ketersediaan?tanggal=' . $this->date)->assertJson(['available' => false]);
        $this->assertSame(1, Booking::count());
    }

    public function test_unpaid_booking_does_not_close_the_date(): void
    {
        $this->package();
        $this->book(User::factory()->create());

        $this->getJson('/paket/paket-uji/ketersediaan?tanggal=' . $this->date)->assertJson(['available' => true]);
        $this->book(User::factory()->create());
        $this->assertSame(2, Booking::count());
    }

    public function test_vendor_capacity_allows_multiple_weddings_per_day(): void
    {
        $this->package(['daily_booking_capacity' => 2]);
        $first = $this->book(User::factory()->create());
        $this->settle($this->pendingPayment($first, 30_000_000, 'PAY-A'));

        $second = $this->book(User::factory()->create());
        $this->settle($this->pendingPayment($second, 30_000_000, 'PAY-B'));
        $this->assertSame('confirmed', $second->fresh()->status);

        $this->actingAs(User::factory()->create())
            ->post('/checkout', $this->form(['package' => 'paket-uji']))
            ->assertSessionHasErrors('wedding_date');
    }

    public function test_paying_is_refused_once_the_date_is_taken_by_someone_else(): void
    {
        $this->fakeMidtrans();
        $this->package();
        $first = $this->book($alice = User::factory()->create());
        $second = $this->book($budi = User::factory()->create());

        $this->settle($this->pendingPayment($first, 30_000_000, 'PAY-A'));

        $this->actingAs($budi)->post('/booking/' . $second->booking_number . '/bayar')->assertSessionHas('error');
        $this->assertSame(0, $second->payments()->count());
    }

    public function test_simultaneous_payment_for_a_full_date_is_recorded_but_not_confirmed(): void
    {
        $this->package();
        $first = $this->book(User::factory()->create());
        $second = $this->book(User::factory()->create());
        $payA = $this->pendingPayment($first, 30_000_000, 'PAY-A');
        $payB = $this->pendingPayment($second, 30_000_000, 'PAY-B');

        $this->settle($payA);
        $this->settle($payB);

        $this->assertSame('confirmed', $first->fresh()->status);
        $second->refresh();
        $this->assertSame('pending_payment', $second->status);
        $this->assertSame(30_000_000, (int) $second->paid_amount);
        $this->assertTrue($second->histories()->where('note', 'like', '%tanggal vendor sudah penuh%')->exists());
    }

    // ---- Bug 2: tagihan ganda ----

    private function collectiveBookings(User $user): array
    {
        $a = Vendor::factory()->create(['status' => 'active']);
        $b = Vendor::factory()->create(['status' => 'active']);
        $svcA = Service::factory()->create(['vendor_id' => $a->id, 'category_id' => $this->category->id, 'price' => 10_000_000, 'unit' => 'event', 'status' => 'active']);
        $svcB = Service::factory()->create(['vendor_id' => $b->id, 'category_id' => $this->category->id, 'price' => 20_000_000, 'unit' => 'event', 'status' => 'active']);

        $this->actingAs($user)
            ->withSession(['build_wedding' => ['c1' => [$svcA->id], 'c2' => [$svcB->id]]])
            ->post('/checkout', $this->form(['payment_mode' => 'collective']));

        return [
            Booking::where('vendor_id', $a->id)->firstOrFail(),
            Booking::where('vendor_id', $b->id)->firstOrFail(),
            Payment::whereNull('booking_id')->firstOrFail(),
        ];
    }

    public function test_paying_one_vendor_cancels_the_pending_collective_invoice(): void
    {
        $this->fakeMidtrans();
        $user = User::factory()->create();
        [$bookingA, , $collective] = $this->collectiveBookings($user);

        $this->actingAs($user)->post('/booking/' . $bookingA->booking_number . '/bayar')
            ->assertRedirect('https://example.test/snap-baru');

        $this->assertSame('cancelled', $collective->fresh()->status);
        $this->assertSame(1, $bookingA->payments()->where('status', 'pending')->count());
        Http::assertSent(fn ($req) => str_contains($req->url(), '/v2/' . $collective->payment_number . '/cancel'));
    }

    public function test_new_payment_is_refused_when_old_invoice_cannot_be_cancelled(): void
    {
        $this->fakeMidtrans('412', ['status_code' => '201', 'transaction_status' => 'pending', 'order_id' => 'x']);
        $user = User::factory()->create();
        [$bookingA, , $collective] = $this->collectiveBookings($user);

        $this->actingAs($user)->post('/booking/' . $bookingA->booking_number . '/bayar')->assertSessionHas('error');

        $this->assertSame('pending', $collective->fresh()->status);
        $this->assertSame(0, $bookingA->payments()->count());
    }

    public function test_overpayment_is_capped_and_flagged_for_refund(): void
    {
        $this->package();
        $booking = $this->book(User::factory()->create());
        $dp = $this->pendingPayment($booking, 30_000_000, 'PAY-DP');
        $full = $this->pendingPayment($booking, 100_000_000, 'PAY-FULL');

        $this->settle($dp);
        $this->settle($full);

        $booking->refresh();
        $this->assertSame(100_000_000, (int) $booking->paid_amount);
        $this->assertSame(0, (int) $booking->remaining_amount);
        $this->assertSame('paid', $booking->payment_status);
        $this->assertSame(30_000_000, $full->fresh()->metadata['excess'][$booking->booking_number]);
        $this->assertTrue($booking->histories()->where('note', 'like', '%Kelebihan bayar%')->exists());
    }

    // ---- Bug 3: booking & tagihan kedaluwarsa ----

    public function test_command_cancels_old_unpaid_bookings_and_expires_payments(): void
    {
        $this->fakeMidtrans();
        $this->package();
        $old = $this->book(User::factory()->create());
        $recent = $this->book(User::factory()->create());
        $old->forceFill(['created_at' => now()->subHours(49)])->save();
        $stale = $this->pendingPayment($old, 30_000_000, 'PAY-OLD');
        $stale->forceFill(['expired_at' => now()->subHour()])->save();

        $this->artisan('bookings:expire-unpaid')->assertSuccessful();

        $this->assertSame('expired', $stale->fresh()->status);
        $this->assertSame('cancelled', $old->fresh()->status);
        $this->assertNotNull($old->fresh()->cancelled_at);
        $this->assertSame('pending_payment', $recent->fresh()->status);
    }

    public function test_command_waits_while_a_valid_payment_is_still_open(): void
    {
        $this->fakeMidtrans();
        $this->package();
        $booking = $this->book(User::factory()->create());
        $booking->forceFill(['created_at' => now()->subHours(49)])->save();
        $this->pendingPayment($booking, 30_000_000, 'PAY-OPEN');

        $this->artisan('bookings:expire-unpaid')->assertSuccessful();

        $this->assertSame('pending_payment', $booking->fresh()->status);
    }

    public function test_command_cancels_unpaid_booking_whose_wedding_date_has_arrived(): void
    {
        $this->package();
        $booking = $this->book(User::factory()->create());
        $booking->forceFill(['wedding_date' => now()->toDateString()])->save();

        $this->artisan('bookings:expire-unpaid')->assertSuccessful();

        $this->assertSame('cancelled', $booking->fresh()->status);
    }

    public function test_late_payment_revives_cancelled_booking_when_date_is_still_free(): void
    {
        $this->package();
        $booking = $this->book(User::factory()->create());
        $payment = $this->pendingPayment($booking, 30_000_000, 'PAY-LATE');
        $payment->update(['status' => 'expired']);
        $booking->transitionTo('cancelled', null, 'uji');

        $this->settle($payment);

        $booking->refresh();
        $this->assertSame('confirmed', $booking->status);
        $this->assertSame(30_000_000, (int) $booking->paid_amount);
    }

    public function test_vendor_can_set_daily_capacity(): void
    {
        $owner = User::factory()->create();
        $vendor = Vendor::factory()->create(['status' => 'active', 'owner_user_id' => $owner->id]);

        $this->actingAs($owner)
            ->put('/mitra/profil/usaha', [
                'name' => $vendor->name, 'city' => 'Bandung', 'daily_booking_capacity' => 3,
            ])->assertSessionHasNoErrors();

        $this->assertSame(3, (int) $vendor->fresh()->daily_booking_capacity);
    }
}
