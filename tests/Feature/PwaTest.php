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
}
