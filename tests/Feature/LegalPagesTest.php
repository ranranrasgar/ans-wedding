<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_terms_page_uses_site_settings_and_real_payment_rules(): void
    {
        Setting::put(['contact_email' => 'halo@contoh.test']);

        $this->get('/syarat-ketentuan')
            ->assertOk()
            ->assertSee('Syarat &amp; Ketentuan', false)
            ->assertSee('Ans Wedding')
            ->assertSee('30%')
            ->assertSee('halo@contoh.test');
    }

    public function test_privacy_page_is_available(): void
    {
        $this->get('/kebijakan-privasi')->assertOk()->assertSee('Kebijakan Privasi')->assertSee('Midtrans');
    }

    public function test_register_links_to_both_pages_and_requires_agreement(): void
    {
        $this->get('/register')
            ->assertSee(url('/syarat-ketentuan'), false)
            ->assertSee(url('/kebijakan-privasi'), false);

        $this->post('/register', [
            'full_name' => 'Tanpa Setuju',
            'email' => 'tanpa@contoh.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('terms');
        $this->assertGuest();
    }

    public function test_footer_links_to_legal_pages(): void
    {
        $this->get('/')->assertSee(url('/syarat-ketentuan'), false)->assertSee(url('/kebijakan-privasi'), false);
    }
}
