<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => '1',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }
    public function test_registration_saves_phone_and_wedding_date(): void
    {
        $this->post('/register', [
            'full_name' => 'Anisa Maharani',
            'email' => 'anisa@example.com',
            'phone' => '0812 3456 7890',
            'wedding_date' => now()->addYear()->toDateString(),
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => '1',
        ]);

        $user = User::where('email', 'anisa@example.com')->firstOrFail();
        $this->assertSame('0812 3456 7890', $user->phone);
        $this->assertSame(now()->addYear()->toDateString(), $user->weddingProfiles()->first()->wedding_date->toDateString());
    }

    public function test_phone_and_wedding_date_are_optional(): void
    {
        $this->post('/register', [
            'full_name' => 'Tanpa Data',
            'email' => 'tanpa@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => '1',
        ]);

        $user = User::where('email', 'tanpa@example.com')->firstOrFail();
        $this->assertNull($user->phone);
        $this->assertSame(0, $user->weddingProfiles()->count());
    }

    public function test_invalid_phone_duplicate_phone_and_past_date_are_rejected(): void
    {
        User::factory()->create(['phone' => '081211112222']);

        $this->post('/register', [
            'full_name' => 'Salah Isi',
            'email' => 'salah@example.com',
            'phone' => '081211112222',
            'wedding_date' => now()->subDay()->toDateString(),
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => '1',
        ])->assertSessionHasErrors(['phone', 'wedding_date']);

        $this->post('/register', ['phone' => 'telepon saya'])->assertSessionHasErrors('phone');
        $this->assertGuest();
    }

    public function test_registration_preserves_intended_checkout_redirect(): void
    {
        $response = $this->withSession([
            'url.intended' => url('/checkout?package=intimate'),
        ])->post('/register', [
            'full_name' => 'Rina & Adi',
            'email' => 'rina@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => '1',
        ]);

        $response->assertRedirect(url('/checkout?package=intimate'));
    }
}
