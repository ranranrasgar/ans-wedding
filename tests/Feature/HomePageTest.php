<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_shows_active_top_level_categories(): void
    {
        $parent = Category::create(['name' => 'Dekorasi', 'slug' => 'dekorasi']);
        Category::create(['name' => 'Pelaminan', 'slug' => 'pelaminan', 'parent_id' => $parent->id]);
        Category::create(['name' => 'Kategori Mati', 'slug' => 'mati', 'status' => 'inactive']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Dekorasi')
            ->assertDontSee('Pelaminan')
            ->assertDontSee('Kategori Mati');
    }

    public function test_home_shows_only_active_verified_vendors(): void
    {
        Vendor::factory()->create(['name' => 'Vendor Terverifikasi', 'status' => 'active', 'verification_status' => 'verified']);
        Vendor::factory()->create(['name' => 'Vendor Belum Verifikasi', 'status' => 'active', 'verification_status' => 'unverified']);
        Vendor::factory()->create(['name' => 'Vendor Nonaktif', 'status' => 'inactive', 'verification_status' => 'verified']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Vendor Terverifikasi')
            ->assertDontSee('Vendor Belum Verifikasi')
            ->assertDontSee('Vendor Nonaktif');
    }

    public function test_home_shows_featured_portfolios_with_vendor(): void
    {
        $vendor = Vendor::factory()->create(['name' => 'Studio Bahagia', 'status' => 'active', 'verification_status' => 'verified']);
        Portfolio::factory()->create(['vendor_id' => $vendor->id, 'title' => 'Pernikahan Rizky & Aulia', 'is_featured' => true]);
        Portfolio::factory()->create(['vendor_id' => $vendor->id, 'title' => 'Pernikahan Biasa Saja', 'is_featured' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Pernikahan Rizky &amp; Aulia', false)
            ->assertDontSee('Pernikahan Biasa Saja');
    }
}
