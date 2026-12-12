<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Package;
use App\Models\PackageItem;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorAvailability;
use App\Models\WeddingProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageDetailTest extends TestCase
{
    use RefreshDatabase;

    private Vendor $vendor;

    private Package $package;

    protected function setUp(): void
    {
        parent::setUp();
        Category::firstOrCreate(['slug' => 'complete-wedding'], ['name' => 'Complete Wedding']);
        $this->vendor = Vendor::factory()->create(['status' => 'active', 'phone' => '0812-3456-7890', 'name' => 'Vendor Taman']);
        $this->package = Package::factory()->create(['vendor_id' => $this->vendor->id, 'status' => 'active', 'average_rating' => 0, 'total_reviews' => 0]);
    }

    private function url(string $suffix = ''): string
    {
        return '/paket/' . $this->package->slug . $suffix;
    }

    private function completedBooking(?User $customer = null, string $status = 'completed'): Booking
    {
        $customer ??= User::factory()->create(['full_name' => 'Aulia Rahma']);
        $profile = WeddingProfile::create([
            'user_id' => $customer->id, 'bride_name' => 'Aulia', 'groom_name' => 'Rizky',
            'wedding_date' => now()->subWeek()->toDateString(),
        ]);

        return Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $customer->id, 'wedding_profile_id' => $profile->id,
            'vendor_id' => $this->vendor->id, 'package_id' => $this->package->id,
            'wedding_date' => $profile->wedding_date,
            'subtotal' => 10_000_000, 'total_amount' => 10_000_000, 'dp_amount' => 3_000_000,
            'paid_amount' => 10_000_000, 'remaining_amount' => 0,
            'status' => $status, 'payment_status' => 'paid',
        ]);
    }

    // ---- Tampilan statis lama hilang ----

    public function test_detail_has_no_hardcoded_content(): void
    {
        $this->get($this->url())
            ->assertOk()
            ->assertDontSee('Amanda &amp; Reza', false)
            ->assertDontSee('Dekorasi Custom')
            ->assertSee('Belum ada ulasan');
    }

    public function test_highlights_list_categories_of_included_services(): void
    {
        $catering = Category::create(['name' => 'Catering', 'slug' => 'catering']);
        $service = Service::factory()->create(['vendor_id' => $this->vendor->id, 'category_id' => $catering->id]);
        PackageItem::create(['package_id' => $this->package->id, 'service_id' => $service->id, 'quantity' => 1]);

        $this->get($this->url())->assertSee('Catering');
    }

    public function test_chat_links_to_vendor_whatsapp(): void
    {
        $this->get($this->url())->assertSee('https://wa.me/6281234567890', false);
    }

    public function test_chat_hidden_when_vendor_has_no_phone(): void
    {
        $this->vendor->update(['phone' => null]);

        $this->get($this->url())->assertDontSee('wa.me', false);
    }

    // ---- Tanya ketersediaan ----

    public function test_availability_open_date(): void
    {
        $this->getJson($this->url('/ketersediaan?tanggal=' . now()->addMonth()->toDateString()))
            ->assertOk()->assertJson(['available' => true]);
    }

    public function test_availability_blocked_date(): void
    {
        $date = now()->addMonth()->toDateString();
        VendorAvailability::create(['vendor_id' => $this->vendor->id, 'date' => $date, 'status' => 'blocked']);

        $this->getJson($this->url('/ketersediaan?tanggal=' . $date))
            ->assertOk()->assertJson(['available' => false]);
    }

    public function test_availability_rejects_past_date(): void
    {
        $this->getJson($this->url('/ketersediaan?tanggal=' . now()->subDay()->toDateString()))
            ->assertStatus(422);
    }

    // ---- Ulasan ----

    public function test_customer_reviews_completed_booking_and_it_shows_on_package(): void
    {
        $booking = $this->completedBooking();

        $this->actingAs($booking->user)->post('/booking/' . $booking->booking_number . '/ulasan', [
            'rating' => 4, 'comment' => 'Dekorasinya rapi dan timnya ramah.',
        ])->assertRedirect();

        $review = Review::firstOrFail();
        $this->assertTrue((bool) $review->is_verified);
        $this->assertSame($this->package->id, $review->package_id);
        $this->assertEquals(4, $this->vendor->fresh()->average_rating);
        $this->assertSame(1, (int) $this->package->fresh()->total_reviews);

        $this->get($this->url())
            ->assertSee('Dekorasinya rapi dan timnya ramah.')
            ->assertSee('Aulia Rahma')
            ->assertDontSee('Belum ada ulasan');
    }

    public function test_cannot_review_unfinished_or_others_booking_or_twice(): void
    {
        $unfinished = $this->completedBooking(null, 'confirmed');
        $this->actingAs($unfinished->user)->post('/booking/' . $unfinished->booking_number . '/ulasan', ['rating' => 5])
            ->assertSessionHas('error');

        $done = $this->completedBooking();
        $this->actingAs(User::factory()->create())->post('/booking/' . $done->booking_number . '/ulasan', ['rating' => 5])
            ->assertNotFound();

        $this->actingAs($done->user)->post('/booking/' . $done->booking_number . '/ulasan', ['rating' => 5]);
        $this->actingAs($done->user)->post('/booking/' . $done->booking_number . '/ulasan', ['rating' => 1])
            ->assertSessionHas('error');

        $this->assertSame(1, Review::count());
        $this->assertSame(5, (int) Review::value('rating'));
    }

    public function test_rating_must_be_one_to_five(): void
    {
        $booking = $this->completedBooking();

        $this->actingAs($booking->user)->post('/booking/' . $booking->booking_number . '/ulasan', ['rating' => 9])
            ->assertSessionHasErrors('rating');
    }
}
