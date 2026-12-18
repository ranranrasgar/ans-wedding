<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PwaTest extends TestCase
{
    use RefreshDatabase;

    public function test_manifest_uses_site_settings_and_installable_fields(): void
    {
        Setting::put(['site_name' => 'Ans Wedding Services']);

        $response = $this->get('/manifest.webmanifest')->assertOk();

        $this->assertStringStartsWith('application/manifest+json', $response->headers->get('Content-Type'));
        $manifest = $response->json();
        $this->assertSame('Ans Wedding Services', $manifest['name']);
        $this->assertSame('standalone', $manifest['display']);
        $this->assertSame('/', $manifest['start_url']);
        $sizes = collect($manifest['icons'])->pluck('sizes')->all();
        $this->assertContains('192x192', $sizes);
        $this->assertContains('512x512', $sizes);
        $this->assertTrue(collect($manifest['icons'])->contains('purpose', 'maskable'));
        foreach ($manifest['icons'] as $icon) {
            $this->assertFileExists(public_path(ltrim($icon['src'], '/')));
        }
    }

    public function test_service_worker_and_offline_page_exist(): void
    {
        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('offline.html'));
        $this->assertStringContainsString('/offline.html', file_get_contents(public_path('sw.js')));
    }

    public function test_public_admin_and_auth_pages_link_the_manifest(): void
    {
        $this->get('/')->assertSee('rel="manifest"', false)->assertSee('name="theme-color"', false);
        $this->get('/login')->assertSee('rel="manifest"', false);

        $admin = User::factory()->create();
        $admin->roles()->attach(\App\Models\Role::firstOrCreate(['name' => 'admin']));
        $this->actingAs($admin)->get('/admin/dashboard')->assertSee('rel="manifest"', false)->assertSee('apple-touch-icon', false);
    }

    public function test_mobile_app_bar_shows_search_and_funnel_filter_on_paket_and_vendor_only(): void
    {
        $this->get('/paket?kota=Bandung')
            ->assertOk()
            ->assertSee('class="ma-search"', false)
            ->assertSee('placeholder="Cari paket..."', false)
            ->assertSee('filter_alt', false)
            ->assertSee('toggle-catalog-filter', false)
            ->assertSee('name="kota" value="Bandung"', false)
            ->assertSee('ma-filter-dot', false)
            ->assertSee('hidden md:block', false)
            ->assertSee('Filter Paket');

        $this->get('/vendor?kota=Jakarta')
            ->assertOk()
            ->assertSee('class="ma-search"', false)
            ->assertSee('placeholder="Cari vendor..."', false)
            ->assertSee('filter_alt', false)
            ->assertSee('toggle-catalog-filter', false)
            ->assertSee('hidden md:grid', false)
            ->assertSee('Filter Vendor');

        // Halaman lain tetap menampilkan logo, tanpa kolom pencarian & tombol corong
        $this->get('/undangan')
            ->assertOk()
            ->assertDontSee('class="ma-search"', false)
            ->assertDontSee('toggle-catalog-filter', false);
    }
}
