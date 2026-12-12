<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Package;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceMedia;
use App\Models\Setting;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewsAndHeroTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_custom_hero_image_instead_of_legacy_external_url(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('images/hero-wedding.jpg')
            ->assertDontSee('lh3.googleusercontent.com');

        Setting::put(['site_hero_image' => 'https://answedding.com/media/site/hero-wedding.jpg']);

        $this->get('/')
            ->assertOk()
            ->assertSee('https://answedding.com/media/site/hero-wedding.jpg');
    }

    public function test_artisan_command_seeds_over_100_indonesian_reviews_with_stars_for_all_services_and_packages(): void
    {
        $catering = Category::create(['name' => 'Catering', 'slug' => 'catering']);
        $dekorasi = Category::create(['name' => 'Dekorasi', 'slug' => 'dekorasi']);
        $paketCat = Category::create(['name' => 'Complete Wedding', 'slug' => 'complete-wedding']);

        $vendor = Vendor::factory()->create([
            'name' => 'Pesona Nusantara Wedding',
            'city' => 'Bandung',
            'status' => 'active',
            'verification_status' => 'verified',
        ]);

        $svc1 = Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $catering->id,
            'name' => 'Prasmanan VIP Bandung',
            'status' => 'active',
        ]);
        ServiceMedia::create(['service_id' => $svc1->id, 'media_type' => 'image', 'url' => 'https://answedding.com/media/seeded/cat.jpg', 'sort_order' => 1]);

        $svc2 = Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $dekorasi->id,
            'name' => 'Dekorasi Taman Bunga',
            'status' => 'active',
        ]);
        ServiceMedia::create(['service_id' => $svc2->id, 'media_type' => 'image', 'url' => 'https://answedding.com/media/seeded/dek.jpg', 'sort_order' => 1]);

        $pkg = Package::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $paketCat->id,
            'name' => 'Paket Sakral Bandung',
            'status' => 'active',
            'featured' => true,
        ]);

        $this->artisan('reviews:seed-indonesian --min=105')
            ->assertSuccessful();

        $this->assertGreaterThanOrEqual(105, Review::where('status', 'published')->count());
        $this->assertGreaterThan(0, Review::where('service_id', $svc1->id)->count());
        $this->assertGreaterThan(0, Review::where('service_id', $svc2->id)->count());
        $this->assertGreaterThan(0, Review::where('package_id', $pkg->id)->count());

        $vendor->refresh();
        $pkg->refresh();
        $this->assertGreaterThanOrEqual(4.0, (float) $vendor->average_rating);
        $this->assertGreaterThanOrEqual(4.0, (float) $pkg->average_rating);
        $this->assertGreaterThan(0, $vendor->total_reviews);
        $this->assertGreaterThan(0, $pkg->total_reviews);

        // Bintang & ulasan muncul di halaman kategori, paket, dan detail vendor
        $this->get('/kategori/catering')
            ->assertOk()
            ->assertSee('★')
            ->assertSee('ulasan');

        $this->get('/paket/' . $pkg->slug)
            ->assertOk()
            ->assertSee('★')
            ->assertSee('Paket Sakral Bandung');

        $this->get('/vendor/' . $vendor->slug)
            ->assertOk()
            ->assertSee('★')
            ->assertSee('Booking terverifikasi');
    }
}
