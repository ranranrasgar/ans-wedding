<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Package;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceMedia;
use App\Models\Setting;
use App\Models\Vendor;
use App\Services\VendorBalance;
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

    public function test_vendor_per_product_testimonials_seed_at_least_100_per_service_and_package_without_fake_bookings(): void
    {
        $catering = Category::create(['name' => 'Catering', 'slug' => 'catering']);
        $makeUp = Category::create(['name' => 'Make Up', 'slug' => 'make-up']);
        $paketCat = Category::create(['name' => 'Complete Wedding', 'slug' => 'complete-wedding']);

        $vendor = Vendor::factory()->create([
            'name' => 'ANS',
            'slug' => 'ans',
            'email' => 'answeddingorganizer@gmail.com',
            'city' => 'Bandung',
            'status' => 'active',
            'verification_status' => 'verified',
        ]);

        $svc1 = Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $catering->id,
            'name' => 'Catering Paket 1 — Menu Ayam',
            'price' => 30_000,
            'status' => 'active',
        ]);
        $svc2 = Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $makeUp->id,
            'name' => 'Paket Make Up Pengantin Lengkap',
            'price' => 6_000_000,
            'status' => 'active',
        ]);
        $inactiveComponent = Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $catering->id,
            'name' => 'Komponen Paket Internal',
            'price' => 0,
            'status' => 'inactive',
        ]);

        $pkg1 = Package::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $paketCat->id,
            'name' => 'Package Bronze — Promo Wedding',
            'status' => 'active',
        ]);
        $pkg2 = Package::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $paketCat->id,
            'name' => 'Paket Diamond — All-In',
            'status' => 'active',
        ]);

        $this->artisan('reviews:seed-indonesian --vendor=answeddingorganizer@gmail.com --per-product=100')
            ->assertSuccessful();

        $this->assertGreaterThanOrEqual(100, Review::where('service_id', $svc1->id)->count());
        $this->assertGreaterThanOrEqual(100, Review::where('service_id', $svc2->id)->count());
        $this->assertGreaterThanOrEqual(100, Review::where('package_id', $pkg1->id)->count());
        $this->assertGreaterThanOrEqual(100, Review::where('package_id', $pkg2->id)->count());
        $this->assertSame(0, Review::where('service_id', $inactiveComponent->id)->count());

        // Tidak boleh mencemari tabel bookings atau saldo vendor
        $this->assertSame(0, Booking::where('vendor_id', $vendor->id)->count());
        $this->assertSame(0, app(VendorBalance::class)->summary($vendor)['gross_paid']);

        $vendor->refresh();
        $pkg1->refresh();
        $pkg2->refresh();
        $this->assertGreaterThanOrEqual(400, $vendor->total_reviews);
        $this->assertGreaterThanOrEqual(100, $pkg1->total_reviews);
        $this->assertGreaterThanOrEqual(100, $pkg2->total_reviews);

        // Idempoten saat dijalankan ulang
        $countBefore = Review::where('vendor_id', $vendor->id)->count();
        $this->artisan('reviews:seed-indonesian --vendor=answeddingorganizer@gmail.com --per-product=100')
            ->assertSuccessful();
        $this->assertSame($countBefore, Review::where('vendor_id', $vendor->id)->count());

        // Halaman publik tetap cepat & menampilkan ulasan
        $this->get('/vendor/ans')->assertOk()->assertSee('★')->assertSee('ulasan');
        $this->get('/paket/' . $pkg1->slug)->assertOk()->assertSee('★')->assertSee('Booking terverifikasi');
    }
}
