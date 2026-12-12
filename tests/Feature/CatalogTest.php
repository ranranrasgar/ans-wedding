<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Package;
use App\Models\Service;
use App\Models\ServiceMedia;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    private function vendor(array $attrs = []): Vendor
    {
        return Vendor::factory()->create($attrs + ['status' => 'active', 'verification_status' => 'verified', 'city' => 'Jakarta']);
    }

    private function package(string $name, array $attrs = []): Package
    {
        // PackageFactory membutuhkan minimal satu kategori.
        Category::firstOrCreate(['slug' => 'complete-wedding'], ['name' => 'Complete Wedding']);

        return Package::factory()->create($attrs + [
            'name' => $name,
            'vendor_id' => $this->vendor()->id,
            'status' => 'active',
        ]);
    }

    // ---- /paket ----

    public function test_packages_hide_inactive(): void
    {
        $this->package('Paket Aktif');
        $this->package('Paket Nonaktif', ['status' => 'inactive']);

        $this->get('/paket')->assertOk()->assertSee('Paket Aktif')->assertDontSee('Paket Nonaktif');
    }

    public function test_packages_can_be_searched(): void
    {
        $this->package('Paket Garden Party');
        $this->package('Paket Ballroom Megah');

        $this->get('/paket?q=garden')->assertOk()->assertSee('Paket Garden Party')->assertDontSee('Paket Ballroom Megah');
    }

    public function test_packages_filter_by_price_range(): void
    {
        $this->package('Paket Murah', ['base_price' => 20_000_000]);
        $this->package('Paket Sedang', ['base_price' => 50_000_000]);
        $this->package('Paket Mahal', ['base_price' => 150_000_000]);

        $this->get('/paket?harga_min=30000000&harga_max=100000000')
            ->assertSee('Paket Sedang')->assertDontSee('Paket Murah')->assertDontSee('Paket Mahal');
    }

    public function test_packages_filter_by_style_guests_and_city(): void
    {
        $this->package('Paket Cocok', ['wedding_style' => 'Rustic', 'guest_capacity' => 200]);
        $this->package('Paket Gaya Lain', ['wedding_style' => 'Modern', 'guest_capacity' => 200]);
        $this->package('Paket Tamu Lain', ['wedding_style' => 'Rustic', 'guest_capacity' => 1000]);
        $this->package('Paket Kota Lain', ['wedding_style' => 'Rustic', 'guest_capacity' => 200, 'vendor_id' => $this->vendor(['city' => 'Bandung'])->id]);

        $this->get('/paket?gaya[]=Rustic&tamu=100-300&kota=jakarta')
            ->assertSee('Paket Cocok')
            ->assertDontSee('Paket Gaya Lain')
            ->assertDontSee('Paket Tamu Lain')
            ->assertDontSee('Paket Kota Lain');
    }

    public function test_packages_can_be_sorted_by_lowest_price(): void
    {
        $this->package('Paket Kedua', ['base_price' => 60_000_000]);
        $this->package('Paket Pertama', ['base_price' => 30_000_000]);

        $this->get('/paket?urut=harga_terendah')->assertSeeInOrder(['Paket Pertama', 'Paket Kedua']);
    }

    // ---- /vendor ----

    public function test_vendor_list_shows_only_active_vendors(): void
    {
        $this->vendor(['name' => 'Vendor Aktif']);
        $this->vendor(['name' => 'Vendor Tutup', 'status' => 'inactive']);

        $this->get('/vendor')->assertOk()->assertSee('Vendor Aktif')->assertDontSee('Vendor Tutup');
    }

    public function test_vendor_list_can_be_searched_and_filtered_by_category(): void
    {
        $dekorasi = Category::create(['name' => 'Dekorasi', 'slug' => 'dekorasi']);
        $makeup = Category::create(['name' => 'Make Up', 'slug' => 'make-up']);

        $a = $this->vendor(['name' => 'Bunga Indah Dekor']);
        $b = $this->vendor(['name' => 'Bunga Cantik MUA']);
        Service::factory()->create(['vendor_id' => $a->id, 'category_id' => $dekorasi->id]);
        Service::factory()->create(['vendor_id' => $b->id, 'category_id' => $makeup->id]);

        $this->get('/vendor?q=bunga&kategori=dekorasi')
            ->assertOk()->assertSee('Bunga Indah Dekor')->assertDontSee('Bunga Cantik MUA');
    }

    // ---- /kategori/{slug} ----

    public function test_category_page_lists_services_from_active_vendors(): void
    {
        $dekorasi = Category::create(['name' => 'Dekorasi', 'slug' => 'dekorasi']);
        $makeup = Category::create(['name' => 'Make Up', 'slug' => 'make-up']);

        $s1 = Service::factory()->create(['name' => 'Dekor Pelaminan', 'vendor_id' => $this->vendor()->id, 'category_id' => $dekorasi->id]);
        $s2 = Service::factory()->create(['name' => 'Rias Pengantin', 'vendor_id' => $this->vendor()->id, 'category_id' => $makeup->id]);
        $s3 = Service::factory()->create(['name' => 'Dekor Vendor Tutup', 'vendor_id' => $this->vendor(['status' => 'inactive'])->id, 'category_id' => $dekorasi->id]);
        $s4 = Service::factory()->create(['name' => 'Dekor Tanpa Foto', 'vendor_id' => $this->vendor()->id, 'category_id' => $dekorasi->id]);

        foreach ([$s1, $s2, $s3] as $svc) {
            ServiceMedia::create(['service_id' => $svc->id, 'media_type' => 'image', 'url' => 'https://example.test/foto.jpg', 'sort_order' => 1]);
        }

        $this->get('/kategori/dekorasi')
            ->assertOk()
            ->assertSee('Dekor Pelaminan')
            ->assertDontSee('Rias Pengantin')
            ->assertDontSee('Dekor Vendor Tutup')
            ->assertDontSee('Dekor Tanpa Foto');
    }

    public function test_unknown_category_returns_404(): void
    {
        $this->get('/kategori/tidak-ada')->assertNotFound();
    }

    public function test_home_category_cards_link_to_category_page(): void
    {
        Category::create(['name' => 'Dekorasi', 'slug' => 'dekorasi']);

        $this->get('/')->assertSee(url('/kategori/dekorasi'), false);
    }

    public function test_navbar_renders_layanan_dropdown_with_active_category_submenus(): void
    {
        $catering = Category::create(['name' => 'Catering', 'slug' => 'catering', 'icon' => 'restaurant']);
        Category::create(['name' => 'Complete Wedding', 'slug' => 'complete-wedding']);
        Category::create(['name' => 'Kategori Nonaktif', 'slug' => 'nonaktif', 'status' => 'inactive']);
        Category::create(['name' => 'Sub Catering', 'slug' => 'sub-catering', 'parent_id' => $catering->id]);

        $this->get('/paket')
            ->assertOk()
            ->assertSee('Layanan')
            ->assertSee(url('/kategori/catering'), false)
            ->assertSee('Catering')
            ->assertSee('Paket Pernikahan')
            ->assertDontSee('Kategori Nonaktif')
            ->assertDontSee('Sub Catering');
    }

    public function test_category_page_supports_search_city_filter_and_sort(): void
    {
        $cat = Category::create(['name' => 'Catering', 'slug' => 'catering']);
        $jakartaVendor = $this->vendor(['name' => 'Dapur Jakarta', 'city' => 'Jakarta']);
        $bandungVendor = $this->vendor(['name' => 'Rasa Bandung', 'city' => 'Bandung']);

        $s1 = Service::factory()->create(['name' => 'Prasmanan Gold', 'price' => 200_000, 'vendor_id' => $jakartaVendor->id, 'category_id' => $cat->id]);
        $s2 = Service::factory()->create(['name' => 'Prasmanan Silver', 'price' => 100_000, 'vendor_id' => $bandungVendor->id, 'category_id' => $cat->id]);

        foreach ([$s1, $s2] as $svc) {
            ServiceMedia::create(['service_id' => $svc->id, 'media_type' => 'image', 'url' => 'https://example.test/c.jpg', 'sort_order' => 1]);
        }

        $this->get('/kategori/catering?kota=Bandung')
            ->assertOk()
            ->assertSee('Prasmanan Silver')
            ->assertDontSee('Prasmanan Gold');

        $this->get('/kategori/catering?urut=harga_tertinggi')
            ->assertOk()
            ->assertSeeInOrder(['Prasmanan Gold', 'Prasmanan Silver']);
    }
}
