<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Service;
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

    private function service(Category $category, string $name, int $price, array $vendor = []): Service
    {
        $vendor = Vendor::factory()->create($vendor + ['status' => 'active']);

        return Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $category->id,
            'name' => $name,
            'price' => $price,
            'status' => 'active',
        ]);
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

        $this->post('/paket/custom/dekorasi', ['service_id' => $dekor->id])->assertRedirect('/paket/custom/make-up');
        $this->post('/paket/custom/make-up', ['service_id' => $rias->id])->assertRedirect('/paket/custom/review');

        $this->get('/paket/custom/review')
            ->assertOk()
            ->assertSee('Dekor Taman')
            ->assertSee('Rias Adat')
            ->assertSee('Rp 15.000.000');
    }

    public function test_selecting_again_in_same_category_replaces_choice(): void
    {
        $a = $this->service($this->dekorasi, 'Dekor Taman', 10_000_000);
        $b = $this->service($this->dekorasi, 'Dekor Ballroom', 20_000_000);

        $this->post('/paket/custom/dekorasi', ['service_id' => $a->id]);
        $this->post('/paket/custom/dekorasi', ['service_id' => $b->id]);

        $this->get('/paket/custom/review')
            ->assertSee('Dekor Ballroom')
            ->assertDontSee('Dekor Taman')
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
}
