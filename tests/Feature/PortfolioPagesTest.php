<?php

namespace Tests\Feature;

use App\Models\Portfolio;
use App\Models\PortfolioMedia;
use App\Models\Setting;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPagesTest extends TestCase
{
    use RefreshDatabase;

    private function portfolio(array $attrs = []): Portfolio
    {
        $vendor = Vendor::factory()->create(['status' => 'active', 'name' => $attrs['vendor_name'] ?? 'Vendor Dokumentasi']);
        unset($attrs['vendor_name']);

        return Portfolio::create($attrs + [
            'vendor_id' => $vendor->id,
            'title' => 'Pernikahan Taman',
            'slug' => 'pernikahan-taman-' . uniqid(),
            'couple_name' => 'Nadia & Bima',
            'location' => 'Bogor',
            'wedding_style' => 'Rustic',
            'status' => 'active',
        ]);
    }

    public function test_portfolio_index_lists_active_portfolios_only(): void
    {
        $this->portfolio(['couple_name' => 'Nadia & Bima']);
        $this->portfolio(['couple_name' => 'Pasangan Tersembunyi', 'status' => 'inactive']);

        $this->get('/portofolio')
            ->assertOk()
            ->assertSee('Nadia &amp; Bima', false)
            ->assertDontSee('Pasangan Tersembunyi')
            ->assertDontSee('Aulia &amp; Rizky', false); // kartu contoh lama
    }

    public function test_portfolio_index_filters_by_style(): void
    {
        $this->portfolio(['couple_name' => 'Pasangan Rustic', 'wedding_style' => 'Rustic']);
        $this->portfolio(['couple_name' => 'Pasangan Modern', 'wedding_style' => 'Modern']);

        $this->get('/portofolio?gaya=Modern')
            ->assertSee('Pasangan Modern')
            ->assertDontSee('Pasangan Rustic');
    }

    public function test_portfolio_detail_shows_story_vendor_and_gallery(): void
    {
        $portfolio = $this->portfolio(['description' => 'Cerita hari bahagia kami.', 'vendor_name' => 'Lensa Abadi']);
        PortfolioMedia::create(['portfolio_id' => $portfolio->id, 'media_type' => 'image', 'url' => 'https://example.test/foto-1.jpg', 'sort_order' => 0]);

        $this->get('/portofolio/' . $portfolio->slug)
            ->assertOk()
            ->assertSee('Nadia &amp; Bima', false)
            ->assertSee('Cerita hari bahagia kami.')
            ->assertSee('Lensa Abadi')
            ->assertSee('https://example.test/foto-1.jpg', false)
            ->assertDontSee('Andra &amp; Sarah', false); // isi contoh lama
    }

    public function test_inactive_portfolio_detail_is_not_found(): void
    {
        $portfolio = $this->portfolio(['status' => 'inactive']);

        $this->get('/portofolio/' . $portfolio->slug)->assertNotFound();
    }

    public function test_inspiration_shows_media_from_active_portfolios(): void
    {
        $active = $this->portfolio();
        PortfolioMedia::create(['portfolio_id' => $active->id, 'media_type' => 'image', 'url' => 'https://example.test/aktif.jpg', 'caption' => 'Dekor pelaminan bunga']);
        $hidden = $this->portfolio(['status' => 'inactive']);
        PortfolioMedia::create(['portfolio_id' => $hidden->id, 'media_type' => 'image', 'url' => 'https://example.test/tersembunyi.jpg']);

        $this->get('/inspirasi')
            ->assertOk()
            ->assertSee('https://example.test/aktif.jpg', false)
            ->assertSee(url('/portofolio/' . $active->slug), false)
            ->assertDontSee('https://example.test/tersembunyi.jpg', false)
            ->assertDontSee('Intimate Royal Heritage'); // kartu contoh lama
    }

    public function test_layout_has_no_dead_links_and_uses_site_settings(): void
    {
        Setting::put(['site_name' => 'Ans Wedding Bandung', 'contact_email' => 'halo@contoh.test']);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('/vanue', false)
            ->assertDontSee('href="#"', false)
            ->assertSee('Ans Wedding Bandung')
            ->assertSee('halo@contoh.test')
            ->assertSee('© ' . now()->year, false);
    }
}
