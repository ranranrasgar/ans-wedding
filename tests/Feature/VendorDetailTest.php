<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorAvailability;
use App\Models\WeddingProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorDetailTest extends TestCase
{
    use RefreshDatabase;

    private Vendor $vendor;

    protected function setUp(): void
    {
        parent::setUp();
        Category::firstOrCreate(['slug' => 'complete-wedding'], ['name' => 'Complete Wedding']);
        $this->vendor = Vendor::factory()->create(['status' => 'active', 'name' => 'Rias Ayu', 'phone' => '081299990000', 'cover_url' => null]);
    }

    private function url(string $suffix = ''): string
    {
        return '/vendor/' . $this->vendor->slug . $suffix;
    }

    public function test_inactive_vendor_is_not_found(): void
    {
        $this->vendor->update(['status' => 'suspended']);

        $this->get($this->url())->assertNotFound();
    }

    public function test_shows_real_prices_packages_and_portfolios(): void
    {
        $category = Category::create(['name' => 'Make Up', 'slug' => 'make-up']);
        Service::factory()->create(['vendor_id' => $this->vendor->id, 'category_id' => $category->id, 'name' => 'Rias Akad', 'price' => 7_500_000, 'unit' => 'event', 'status' => 'active']);
        Service::factory()->create(['vendor_id' => $this->vendor->id, 'category_id' => $category->id, 'name' => 'Layanan Lama', 'status' => 'inactive']);
        $package = Package::factory()->create(['vendor_id' => $this->vendor->id, 'name' => 'Paket Rias Lengkap', 'status' => 'active', 'cover_url' => null]);
        $portfolio = Portfolio::create(['vendor_id' => $this->vendor->id, 'title' => 'Akad di Taman', 'slug' => 'akad-di-taman', 'status' => 'active']);

        $this->get($this->url())
            ->assertOk()
            ->assertSee('Rias Akad')
            ->assertSee('Rp 7.500.000')
            ->assertDontSee('Layanan Lama')
            ->assertSee(url('/paket/' . $package->slug), false)
            ->assertSee(url('/portofolio/' . $portfolio->slug), false)
            ->assertDontSee('unsplash', false)
            ->assertDontSee('Alina S.')                    // ulasan contoh lama
            ->assertDontSee('Biasanya merespons dalam 1 jam');
    }

    public function test_shows_real_reviews(): void
    {
        $customer = User::factory()->create(['full_name' => 'Dewi Lestari']);
        $profile = WeddingProfile::create(['user_id' => $customer->id, 'bride_name' => 'Dewi', 'groom_name' => 'Arif', 'wedding_date' => now()->subMonth()->toDateString()]);
        $booking = Booking::create([
            'booking_number' => Booking::generateNumber(), 'user_id' => $customer->id, 'wedding_profile_id' => $profile->id,
            'vendor_id' => $this->vendor->id, 'wedding_date' => $profile->wedding_date,
            'subtotal' => 1, 'total_amount' => 1, 'dp_amount' => 0, 'paid_amount' => 1, 'remaining_amount' => 0,
            'status' => 'completed', 'payment_status' => 'paid',
        ]);
        Review::create(['user_id' => $customer->id, 'booking_id' => $booking->id, 'vendor_id' => $this->vendor->id, 'rating' => 5, 'comment' => 'Riasannya awet seharian.', 'is_verified' => true, 'status' => 'published']);

        $this->get($this->url())->assertSee('Riasannya awet seharian.')->assertSee('Dewi Lestari');
    }

    public function test_sidebar_links_to_whatsapp_and_checks_availability(): void
    {
        $this->get($this->url())->assertSee('https://wa.me/6281299990000', false);

        $date = now()->addMonths(2)->toDateString();
        VendorAvailability::create(['vendor_id' => $this->vendor->id, 'date' => $date, 'status' => 'booked']);

        $this->getJson($this->url('/ketersediaan?tanggal=' . $date))->assertOk()->assertJson(['available' => false]);
        $this->getJson($this->url('/ketersediaan?tanggal=' . now()->addMonths(3)->toDateString()))->assertJson(['available' => true]);
    }
}
