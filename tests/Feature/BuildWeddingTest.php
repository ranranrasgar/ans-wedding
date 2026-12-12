<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Service;
use App\Models\ServiceMedia;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuildWeddingTest extends TestCase
{
    use RefreshDatabase;

    private Category $dekorasi;
    private Category $makeup;

    protected function setUp(): void
    {
        parent::setUp();

        $this->dekorasi = Category::create(['name' => 'Dekorasi', 'slug' => 'dekorasi', 'sort_order' => 1]);
        $this->makeup = Category::create(['name' => 'Make Up', 'slug' => 'make-up', 'sort_order' => 2]);
        Category::create(['name' => 'Complete Wedding', 'slug' => 'complete-wedding']);
    }

    private function service(Category $category, string $name, int $price, array $vendor = [], bool $withPhoto = true): Service
    {
        $vendor = Vendor::factory()->create($vendor + ['status' => 'active']);

        $service = Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
            'name' => $name,
            'price' => $price,
            'status' => 'active',
        ]);

        if ($withPhoto) {
            ServiceMedia::create([
                'service_id' => $service->id,
                'media_type' => 'image',
                'url' => 'https://example.test/service.jpg',
                'sort_order' => 1,
            ]);
        }

        return $service;
    }

    public function test_start_redirects_to_first_category_step(): void
    {
        $this->get('/paket/custom')->assertRedirect('/paket/custom/dekorasi');
    }

    public function test_step_lists_services_of_that_category_only(): void
    {
        $this->service($this->dekorasi, 'Dekor Taman', 10_000_000);
        $this->service($this->makeup, 'Rias Adat', 5_000_000);
        $this->service($this->dekorasi, 'Dekor Vendor Tutup', 9_000_000, ['status' => 'inactive']);

        $this->get('/paket/custom/dekorasi')
            ->assertOk()
            ->assertSee('Dekor Taman')
            ->assertDontSee('Rias Adat')
            ->assertDontSee('Dekor Vendor Tutup')
            ->assertSee('Make Up')               // stepper
            ->assertDontSee('Complete Wedding'); // bukan langkah
    }

    public function test_unknown_or_package_category_step_returns_404(): void
    {
        $this->get('/paket/custom/tidak-ada')->assertNotFound();
        $this->get('/paket/custom/complete-wedding')->assertNotFound();
    }

    public function test_selecting_services_builds_estimated_total(): void
    {
        $dekor = $this->service($this->dekorasi, 'Dekor Taman', 10_000_000);
        $rias = $this->service($this->makeup, 'Rias Adat', 5_000_000);

        $this->post('/paket/custom/dekorasi', ['service_id' => $dekor->id])->assertRedirect('/paket/custom/dekorasi');
        $this->post('/paket/custom/dekorasi', ['service_id' => $dekor->id, 'go_next' => 1])->assertRedirect('/paket/custom/make-up');
        $this->post('/paket/custom/make-up', ['service_id' => $rias->id, 'go_next' => 1])->assertRedirect('/paket/custom/review');

        $this->get('/paket/custom/review')
            ->assertOk()
            ->assertSee('Dekor Taman')
            ->assertSee('Rias Adat')
            ->assertSee('Rp 15.000.000');
    }

    public function test_selecting_multiple_services_in_same_category_accumulates_and_can_remove_individually(): void
    {
        $a = $this->service($this->dekorasi, 'Dekor Taman', 10_000_000);
        $b = $this->service($this->dekorasi, 'Dekor Ballroom', 20_000_000);

        $this->post('/paket/custom/dekorasi', ['service_id' => $a->id])->assertRedirect('/paket/custom/dekorasi');
        $this->post('/paket/custom/dekorasi', ['service_id' => $b->id])->assertRedirect('/paket/custom/dekorasi');

        $this->get('/paket/custom/review')
            ->assertSee('Dekor Taman')
            ->assertSee('Dekor Ballroom')
            ->assertSee('Rp 30.000.000');

        // Hapus hanya 1 layanan dari kategori yang sama, sisanya tetap ada
        $this->delete('/paket/custom/dekorasi', ['service_id' => $a->id, 'redirect' => 'review'])
            ->assertRedirect('/paket/custom/review');

        $this->get('/paket/custom/review')
            ->assertDontSee('Dekor Taman')
            ->assertSee('Dekor Ballroom')
            ->assertSee('Rp 20.000.000');
    }

    public function test_cannot_select_service_from_another_category(): void
    {
        $rias = $this->service($this->makeup, 'Rias Adat', 5_000_000);

        $this->post('/paket/custom/dekorasi', ['service_id' => $rias->id])->assertNotFound();
        $this->assertEmpty(session('build_wedding', []));
    }

    public function test_choice_can_be_removed_and_all_reset(): void
    {
        $dekor = $this->service($this->dekorasi, 'Dekor Taman', 10_000_000);
        $rias = $this->service($this->makeup, 'Rias Adat', 5_000_000);
        $this->post('/paket/custom/dekorasi', ['service_id' => $dekor->id]);
        $this->post('/paket/custom/make-up', ['service_id' => $rias->id]);

        $this->delete('/paket/custom/dekorasi')->assertRedirect('/paket/custom/dekorasi');
        $this->get('/paket/custom/review')->assertDontSee('Dekor Taman')->assertSee('Rias Adat');

        $this->delete('/paket/custom')->assertRedirect('/paket/custom');
        $this->get('/paket/custom/review')->assertDontSee('Rias Adat');
    }

    public function test_services_without_photo_are_hidden_from_steps(): void
    {
        $this->service($this->dekorasi, 'Dekor Dengan Foto', 10_000_000, [], true);
        $this->service($this->dekorasi, 'Dekor Tanpa Foto', 8_000_000, [], false);

        $this->get('/paket/custom/dekorasi')
            ->assertOk()
            ->assertSee('Dekor Dengan Foto')
            ->assertDontSee('Dekor Tanpa Foto');
    }

    public function test_guest_registering_after_custom_selection_redirects_to_checkout_keeping_items(): void
    {
        $dekor = $this->service($this->dekorasi, 'Dekor Taman', 10_000_000);
        $rias = $this->service($this->makeup, 'Rias Adat', 5_000_000);

        $this->post('/paket/custom/dekorasi', ['service_id' => $dekor->id]);
        $this->post('/paket/custom/make-up', ['service_id' => $rias->id]);

        // Klik Lanjut ke Pemesanan saat belum login -> ke /login dengan url.intended=/checkout
        $this->get('/checkout')->assertRedirect('/login');

        // Daftar calon pengantin -> langsung masuk kembali ke /checkout dengan pilihan lengkap
        $this->post('/register', [
            'full_name' => 'Nadia Putri',
            'email' => 'nadia@example.com',
            'phone' => '081234567800',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'terms' => '1',
        ])->assertRedirect('/checkout');

        $this->get('/checkout')
            ->assertOk()
            ->assertSee('Dekor Taman')
            ->assertSee('Rias Adat')
            ->assertSee('Rp 15.000.000');
    }
}
