<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Package;
use App\Models\PackageItem;
use App\Models\Portfolio;
use App\Models\PortfolioMedia;
use App\Models\Review;
use App\Models\Role;
use App\Models\Service;
use App\Models\ServiceMedia;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WeddingProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminVendorManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
        $this->admin->roles()->attach(Role::firstOrCreate(['name' => 'admin'], ['description' => 'Admin']));
    }

    public function test_vendor_list_shows_numbering_category_filter_and_column_sorting(): void
    {
        $catering = Category::create(['name' => 'Catering', 'slug' => 'catering', 'sort_order' => 1]);
        $dekorasi = Category::create(['name' => 'Dekorasi', 'slug' => 'dekorasi', 'sort_order' => 2]);

        $vAlpha = Vendor::factory()->create(['name' => 'Alpha Catering', 'city' => 'Bandung', 'average_rating' => 4.2]);
        $vBeta = Vendor::factory()->create(['name' => 'Zeta Dekorasi', 'city' => 'Jakarta', 'average_rating' => 4.9]);

        Service::factory()->create(['vendor_id' => $vAlpha->id, 'category_id' => $catering->id, 'name' => 'Prasmanan 1']);
        Service::factory()->create(['vendor_id' => $vBeta->id, 'category_id' => $dekorasi->id, 'name' => 'Dekor 1']);

        // Kolom No. dan dropdown kategori muncul
        $this->actingAs($this->admin)->get('/admin/vendors')
            ->assertOk()
            ->assertSee('No.')
            ->assertSee('Catering')
            ->assertSee('Dekorasi');

        // Filter kategori
        $this->actingAs($this->admin)->get('/admin/vendors?kategori=catering')
            ->assertOk()
            ->assertSee('Alpha Catering')
            ->assertDontSee('Zeta Dekorasi');

        // Sorting nama ascending & descending
        $this->actingAs($this->admin)->get('/admin/vendors?sort=name&dir=asc')
            ->assertOk()
            ->assertSeeInOrder(['Alpha Catering', 'Zeta Dekorasi']);

        $this->actingAs($this->admin)->get('/admin/vendors?sort=name&dir=desc')
            ->assertOk()
            ->assertSeeInOrder(['Zeta Dekorasi', 'Alpha Catering']);

        // Sorting rating descending
        $this->actingAs($this->admin)->get('/admin/vendors?sort=average_rating&dir=desc')
            ->assertOk()
            ->assertSeeInOrder(['Zeta Dekorasi', 'Alpha Catering']);
    }

    public function test_admin_can_edit_and_soft_delete_vendor(): void
    {
        Storage::fake('public');
        $vendor = Vendor::factory()->create(['name' => 'Vendor Lama', 'city' => 'Depok']);

        $this->actingAs($this->admin)->get('/admin/vendors/' . $vendor->id . '/edit')
            ->assertOk()
            ->assertSee('Edit Data Vendor');

        $this->actingAs($this->admin)->put('/admin/vendors/' . $vendor->id, [
            'name' => 'Vendor Baru Eksklusif',
            'city' => 'Surabaya',
            'province' => 'Jawa Timur',
            'address' => 'Jl. Basuki Rahmat No. 88',
            'phone' => '081233445566',
            'email' => 'baru@vendor.test',
            'website_url' => 'https://vendorbaru.test',
            'description' => 'Vendor profesional Surabaya.',
            'verification_status' => 'verified',
            'status' => 'active',
            'logo' => UploadedFile::fake()->image('logo.png', 200, 200),
            'cover' => UploadedFile::fake()->image('cover.jpg', 1200, 600),
        ])->assertRedirect('/admin/vendors/' . $vendor->id);

        $vendor->refresh();
        $this->assertSame('Vendor Baru Eksklusif', $vendor->name);
        $this->assertSame('Surabaya', $vendor->city);
        $this->assertSame('verified', $vendor->verification_status);
        $this->assertStringStartsWith('/storage/vendors/logos/', $vendor->logo_url);
        $this->assertStringStartsWith('/storage/vendors/covers/', $vendor->cover_url);

        // Hapus vendor (soft delete)
        $this->actingAs($this->admin)->delete('/admin/vendors/' . $vendor->id)
            ->assertRedirect('/admin/vendors')
            ->assertSessionHas('status');

        $this->assertSoftDeleted('vendors', ['id' => $vendor->id]);
        $this->actingAs($this->admin)->get('/admin/vendors')
            ->assertOk()
            ->assertViewHas('vendors', fn ($list) => $list->doesntContain('id', $vendor->id));
    }

    public function test_admin_can_generate_client_ready_vendor_pdf(): void
    {
        $cat = Category::create(['name' => 'Dekorasi', 'slug' => 'dekorasi']);
        $vendor = Vendor::factory()->create([
            'name' => 'Cendana Wedding Art',
            'city' => 'Yogyakarta',
            'verification_status' => 'verified',
            'status' => 'active',
            'description' => 'Dekorasi elegan bernuansa floral tropis.',
        ]);

        $service = Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $cat->id,
            'name' => 'Dekorasi Pelaminan Royal',
            'price' => 25_000_000,
            'status' => 'active',
        ]);

        $package = Package::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $cat->id,
            'name' => 'Paket Intimate Jogja',
            'base_price' => 45_000_000,
            'original_price' => 55_000_000,
            'guest_capacity' => 300,
            'status' => 'active',
        ]);
        PackageItem::create(['package_id' => $package->id, 'service_id' => $service->id, 'quantity' => 1]);

        $customer = User::factory()->create(['full_name' => 'Sari Kusuma']);
        $profile = WeddingProfile::create([
            'user_id' => $customer->id,
            'bride_name' => 'Sari',
            'groom_name' => 'Dimas',
            'wedding_date' => now()->subWeek()->toDateString(),
        ]);
        $booking = Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $customer->id,
            'wedding_profile_id' => $profile->id,
            'vendor_id' => $vendor->id,
            'wedding_date' => $profile->wedding_date,
            'subtotal' => 25_000_000,
            'total_amount' => 25_000_000,
            'dp_amount' => 7_500_000,
            'paid_amount' => 25_000_000,
            'remaining_amount' => 0,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);
        Review::create([
            'user_id' => $customer->id,
            'booking_id' => $booking->id,
            'vendor_id' => $vendor->id,
            'rating' => 5,
            'comment' => 'Hasil dekorasi luar biasa rapi dan tepat waktu.',
            'is_verified' => true,
            'status' => 'published',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/vendors/' . $vendor->id . '/pdf');
        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());

        // Non-admin dilarang cetak PDF admin
        $this->actingAs($customer)->get('/admin/vendors/' . $vendor->id . '/pdf')->assertForbidden();
    }

    public function test_high_resolution_vendor_logo_and_cover_are_resized_crisply_and_old_files_cleaned(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('vendors/logos/old-logo.jpg', 'old');
        Storage::disk('public')->put('vendors/covers/old-cover.jpg', 'old');

        $vendor = Vendor::factory()->create([
            'name' => 'Vendor HD Studio',
            'city' => 'Bandung',
            'logo_url' => '/storage/vendors/logos/old-logo.jpg',
            'cover_url' => '/storage/vendors/covers/old-cover.jpg',
        ]);

        $this->actingAs($this->admin)->put('/admin/vendors/' . $vendor->id, [
            'name' => 'Vendor HD Studio',
            'city' => 'Bandung',
            'verification_status' => 'verified',
            'status' => 'active',
            'logo' => UploadedFile::fake()->image('huge-logo.png', 1400, 1000),
            'cover' => UploadedFile::fake()->image('huge-cover.jpg', 2400, 1600),
        ])->assertRedirect('/admin/vendors/' . $vendor->id);

        $vendor->refresh();
        Storage::disk('public')->assertMissing('vendors/logos/old-logo.jpg');
        Storage::disk('public')->assertMissing('vendors/covers/old-cover.jpg');

        $logoRel = substr($vendor->logo_url, strlen('/storage/'));
        $coverRel = substr($vendor->cover_url, strlen('/storage/'));
        Storage::disk('public')->assertExists($logoRel);
        Storage::disk('public')->assertExists($coverRel);

        [$logoW, $logoH] = getimagesizefromstring(Storage::disk('public')->get($logoRel));
        [$coverW, $coverH] = getimagesizefromstring(Storage::disk('public')->get($coverRel));

        $this->assertLessThanOrEqual(800, max($logoW, $logoH));
        $this->assertGreaterThanOrEqual(500, $logoW);
        $this->assertSame(1600, $coverW);
        $this->assertSame(1067, $coverH);
    }

    public function test_admin_vendor_detail_displays_public_profile_products_thumbnails_portfolios_and_reviews(): void
    {
        $catering = Category::create(['name' => 'Catering', 'slug' => 'catering', 'sort_order' => 1]);
        $paketCat = Category::create(['name' => 'Paket Lengkap', 'slug' => 'paket-lengkap', 'sort_order' => 2]);

        $vendor = Vendor::factory()->create([
            'name' => 'Galeri Rasa Catering',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'address' => 'Jl. Riau No. 45 Bandung',
            'website_url' => 'https://galerirasa.example.com',
            'description' => 'Spesialis katering pernikahan premium dengan cita rasa autentik.',
            'logo_url' => 'https://answedding.com/media/vendors/logos/galeri-logo.png',
            'cover_url' => 'https://answedding.com/media/vendors/covers/galeri-cover.jpg',
            'verification_status' => 'verified',
            'status' => 'active',
        ]);

        $activeService = Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $catering->id,
            'name' => 'Buffet Nusantara 500 Pax',
            'price' => 28_000_000,
            'price_type' => 'starting_from',
            'unit' => 'event',
            'status' => 'active',
        ]);
        ServiceMedia::create([
            'service_id' => $activeService->id,
            'media_type' => 'image',
            'url' => 'https://answedding.com/media/services/buffet-1.jpg',
            'sort_order' => 1,
        ]);
        ServiceMedia::create([
            'service_id' => $activeService->id,
            'media_type' => 'image',
            'url' => 'https://answedding.com/media/services/buffet-2.jpg',
            'sort_order' => 2,
        ]);

        Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $catering->id,
            'name' => 'Stall Zuppa Soup',
            'price' => 4_500_000,
            'status' => 'inactive',
        ]);

        $package = Package::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $paketCat->id,
            'name' => 'Paket Resepsi Royal',
            'base_price' => 55_000_000,
            'cover_url' => 'https://answedding.com/media/packages/royal-cover.jpg',
            'status' => 'active',
        ]);
        $packageOnlyService = Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $catering->id,
            'name' => 'Gubukan Es Puter Spesial',
            'price' => 2_500_000,
            'status' => 'active',
        ]);
        PackageItem::create([
            'package_id' => $package->id,
            'service_id' => $packageOnlyService->id,
            'quantity' => 2,
            'notes' => 'Termasuk pelengkap prasmanan',
        ]);

        $portfolio = Portfolio::create([
            'vendor_id' => $vendor->id,
            'title' => 'Resepsi Adat Sunda Gedung Putih',
            'slug' => 'resepsi-adat-sunda-gedung-putih',
            'couple_name' => 'Rafi & Nisa',
            'location' => 'Bandung',
            'cover_url' => 'https://answedding.com/media/portfolios/rafi-nisa.jpg',
            'status' => 'active',
        ]);
        PortfolioMedia::create([
            'portfolio_id' => $portfolio->id,
            'media_type' => 'image',
            'url' => 'https://answedding.com/media/portfolios/rafi-nisa-1.jpg',
            'sort_order' => 1,
        ]);
        PortfolioMedia::create([
            'portfolio_id' => $portfolio->id,
            'media_type' => 'image',
            'url' => 'https://answedding.com/media/portfolios/rafi-nisa-2.jpg',
            'sort_order' => 2,
        ]);

        $customer = User::factory()->create(['full_name' => 'Nisa Kartika']);
        $profile = WeddingProfile::create([
            'user_id' => $customer->id,
            'bride_name' => 'Nisa',
            'groom_name' => 'Rafi',
            'wedding_date' => now()->subDays(10)->toDateString(),
        ]);
        $booking = Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $customer->id,
            'vendor_id' => $vendor->id,
            'wedding_profile_id' => $profile->id,
            'wedding_date' => $profile->wedding_date,
            'subtotal' => 28_000_000,
            'total_amount' => 28_000_000,
            'dp_amount' => 8_400_000,
            'paid_amount' => 28_000_000,
            'remaining_amount' => 0,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);
        Review::create([
            'user_id' => $customer->id,
            'booking_id' => $booking->id,
            'vendor_id' => $vendor->id,
            'service_id' => $activeService->id,
            'rating' => 5,
            'comment' => 'Hidangan sangat lezat dan penyajian tepat waktu.',
            'is_verified' => true,
            'status' => 'published',
        ]);

        $this->actingAs($this->admin)->get('/admin/vendors/' . $vendor->id)
            ->assertOk()
            ->assertSee('https://answedding.com/media/vendors/logos/galeri-logo.png', false)
            ->assertSee('https://answedding.com/media/vendors/covers/galeri-cover.jpg', false)
            ->assertSee('Jl. Riau No. 45 Bandung')
            ->assertSee('https://galerirasa.example.com', false)
            ->assertSee('Buffet Nusantara 500 Pax')
            ->assertSee('Stall Zuppa Soup')
            ->assertSee('https://answedding.com/media/services/buffet-1.jpg', false)
            ->assertSee('https://answedding.com/media/services/buffet-2.jpg', false)
            ->assertSee('Paket Resepsi Royal')
            ->assertSee('https://answedding.com/media/packages/royal-cover.jpg', false)
            ->assertSee('2x Gubukan Es Puter Spesial')
            ->assertSee('Rafi &amp; Nisa', false)
            ->assertSee('https://answedding.com/media/portfolios/rafi-nisa.jpg', false)
            ->assertSee('2 foto')
            ->assertSee('Hidangan sangat lezat dan penyajian tepat waktu.')
            ->assertSee('Nisa Kartika');
    }

    public function test_admin_vendor_detail_shows_clean_empty_states_like_public_page(): void
    {
        $vendor = Vendor::factory()->create([
            'name' => 'Toong72 photography',
            'city' => 'bandung',
            'province' => 'jawa barat',
            'description' => 'KERJA IKHLAS UTAMAKAN SILATURAHIM',
            'logo_url' => null,
            'cover_url' => null,
            'verification_status' => 'verified',
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)->get('/admin/vendors/' . $vendor->id)
            ->assertOk()
            ->assertSee('Toong72 photography')
            ->assertSee('KERJA IKHLAS UTAMAKAN SILATURAHIM')
            ->assertSee('Belum ada layanan aktif.')
            ->assertSee('Belum ada paket pernikahan.')
            ->assertSee('Belum ada portofolio.')
            ->assertSee('Belum ada ulasan.');
    }

    public function test_admin_vendor_service_cards_link_to_service_detail_with_gallery_menu_and_reviews(): void
    {
        $catering = Category::create(['name' => 'Catering', 'slug' => 'catering', 'sort_order' => 1]);
        $paketCat = Category::create(['name' => 'Complete Wedding', 'slug' => 'complete-wedding', 'sort_order' => 2]);

        $vendor = Vendor::factory()->create(['name' => 'ANS', 'slug' => 'ans', 'city' => 'Bandung']);
        $otherVendor = Vendor::factory()->create(['name' => 'Vendor Lain', 'slug' => 'vendor-lain', 'city' => 'Jakarta']);

        $service = Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $catering->id,
            'name' => 'Catering Paket 1 — Menu Ayam',
            'slug' => 'catering-paket-1-menu-ayam',
            'short_description' => 'Ringkasan singkat.',
            'description' => "Detail Menu Lengkap:\n- Nasi Putih\n- Chicken Mushroom Nuts\n- Kakap Asam Manis",
            'price' => 30_000,
            'price_type' => 'fixed',
            'unit' => 'pax',
            'status' => 'active',
        ]);
        ServiceMedia::create([
            'service_id' => $service->id,
            'media_type' => 'image',
            'url' => 'https://answedding.com/media/vendors/ans/catering_table_setting.jpg',
            'sort_order' => 1,
        ]);
        ServiceMedia::create([
            'service_id' => $service->id,
            'media_type' => 'image',
            'url' => 'https://answedding.com/media/vendors/ans/flyer_catering_menu.jpg',
            'sort_order' => 2,
        ]);

        $otherService = Service::factory()->create([
            'vendor_id' => $otherVendor->id,
            'category_id' => $catering->id,
            'name' => 'Layanan Milik Vendor Lain',
            'status' => 'active',
        ]);

        $package = Package::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $paketCat->id,
            'name' => 'Special Wedding Promo',
            'base_price' => 35_000_000,
            'status' => 'active',
        ]);
        PackageItem::create(['package_id' => $package->id, 'service_id' => $service->id, 'quantity' => 1]);

        $reviewer = User::factory()->create(['full_name' => 'Ayu Lestari']);
        Review::create([
            'user_id' => $reviewer->id,
            'booking_id' => null,
            'vendor_id' => $vendor->id,
            'service_id' => $service->id,
            'rating' => 5,
            'comment' => 'Hidangan prasmanan hangat dan lezat.',
            'is_verified' => true,
            'status' => 'published',
        ]);

        $detailUrl = route('admin.vendors.services.show', [$vendor->id, $service->id]);

        $this->actingAs($this->admin)->get('/admin/vendors/' . $vendor->id)
            ->assertOk()
            ->assertSee($detailUrl, false)
            ->assertSee('Lihat detail');

        $this->actingAs($this->admin)->get($detailUrl)
            ->assertOk()
            ->assertSee('Catering Paket 1 — Menu Ayam')
            ->assertSee('Chicken Mushroom Nuts')
            ->assertSee('Kakap Asam Manis')
            ->assertSee('catering_table_setting.jpg', false)
            ->assertSee('flyer_catering_menu.jpg', false)
            ->assertSee('Special Wedding Promo')
            ->assertSee('Hidangan prasmanan hangat dan lezat.')
            ->assertSee('Ayu Lestari');

        // Isolasi vendor: service milik vendor lain mengembalikan 404
        $this->actingAs($this->admin)
            ->get(route('admin.vendors.services.show', [$vendor->id, $otherService->id]))
            ->assertNotFound();

        // Non-admin ditolak (403)
        $this->actingAs($reviewer)->get($detailUrl)->assertForbidden();
    }

    public function test_public_service_detail_page_renders_full_menu_gallery_reviews_and_blocks_inactive(): void
    {
        $catering = Category::create(['name' => 'Catering', 'slug' => 'catering', 'sort_order' => 1]);
        $vendor = Vendor::factory()->create(['name' => 'ANS', 'slug' => 'ans', 'city' => 'Bandung', 'status' => 'active']);

        $active = Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $catering->id,
            'name' => 'Catering Paket 2 Spesial',
            'slug' => 'catering-paket-2-spesial',
            'description' => "Detail Rincian Menu:\n- Rendang Sapi\n- Baso Tahu & Thai Tea",
            'price' => 40_000,
            'unit' => 'pax',
            'status' => 'active',
        ]);
        ServiceMedia::create([
            'service_id' => $active->id,
            'media_type' => 'image',
            'url' => 'https://answedding.com/media/vendors/ans/catering_chef_live.jpg',
            'sort_order' => 1,
        ]);

        $inactive = Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $catering->id,
            'name' => 'Komponen Paket Internal',
            'slug' => 'komponen-paket-internal',
            'price' => 0,
            'status' => 'inactive',
        ]);

        $this->get('/vendor/ans')
            ->assertOk()
            ->assertSee('/layanan/catering-paket-2-spesial', false);

        $this->get('/kategori/catering')
            ->assertOk()
            ->assertSee('/layanan/catering-paket-2-spesial', false);

        $this->get('/layanan/catering-paket-2-spesial')
            ->assertOk()
            ->assertSee('Catering Paket 2 Spesial')
            ->assertSee('Rendang Sapi')
            ->assertSee('Baso Tahu &amp; Thai Tea', false)
            ->assertSee('catering_chef_live.jpg', false);

        $this->get('/layanan/komponen-paket-internal')->assertNotFound();
    }
}
