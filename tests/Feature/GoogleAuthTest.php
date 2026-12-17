<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vendor;
use App\Support\GoogleOAuth;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    private function enableGoogleOAuth(): void
    {
        Setting::put([
            'google_login_enabled' => '1',
            'google_client_id' => 'test-google-client-id.apps.googleusercontent.com',
            'google_client_secret' => GoogleOAuth::encryptSecret('test-google-secret-value'),
        ]);
    }

    private function fakeGoogleUser(
        string $id = 'google-uid-12345',
        string $email = 'anisa.pengantin@gmail.com',
        string $name = 'Anisa Maharani',
        bool $verified = true,
    ): SocialiteUser {
        $socialiteUser = new SocialiteUser();
        $socialiteUser->map([
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'avatar' => 'https://example.com/avatar.jpg',
        ]);
        $socialiteUser->setRaw([
            'sub' => $id,
            'email' => $email,
            'email_verified' => $verified,
            'name' => $name,
        ]);

        return $socialiteUser;
    }

    public function test_login_register_and_vendor_register_pages_render_google_gmail_buttons(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk dengan Google (Gmail)')
            ->assertSee(route('auth.google.redirect', ['mode' => 'login']), false);

        $this->get('/register')
            ->assertOk()
            ->assertSee('Daftar Cepat dengan Google (Gmail)')
            ->assertSee(route('auth.google.redirect', ['mode' => 'customer']), false);

        $this->get('/daftar-vendor')
            ->assertOk()
            ->assertSee('Daftar Vendor dengan Google (Gmail)')
            ->assertSee(route('auth.google.redirect', ['mode' => 'vendor']), false);
    }

    public function test_google_redirect_handles_unconfigured_credentials_gracefully(): void
    {
        $this->get('/auth/google/redirect?mode=customer')
            ->assertRedirect('/register')
            ->assertSessionHasErrors('oauth');

        $this->get('/auth/google/redirect?mode=vendor')
            ->assertRedirect('/daftar-vendor')
            ->assertSessionHasErrors('oauth');
    }

    public function test_admin_can_configure_google_oauth_without_exposing_or_overwriting_secret(): void
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::firstOrCreate(['name' => 'admin'], ['description' => 'Admin']));

        $this->actingAs($admin)->put('/admin/settings/general', [
            'site_name' => 'Ans Wedding',
            'google_settings_present' => '1',
            'google_login_enabled' => '1',
            'google_client_id' => 'my-client-id.apps.googleusercontent.com',
            'google_client_secret' => 'super-secret-token',
        ])->assertRedirect('/admin/settings/general');

        $this->assertTrue(GoogleOAuth::isConfigured());
        $this->assertSame('my-client-id.apps.googleusercontent.com', GoogleOAuth::clientId());
        $this->assertSame('super-secret-token', GoogleOAuth::clientSecret());

        // HTML settings form tidak membocorkan plaintext secret
        $this->actingAs($admin)->get('/admin/settings/general')
            ->assertOk()
            ->assertSee('Login & Daftar lewat Google (Gmail)')
            ->assertSee(route('auth.google.callback'))
            ->assertDontSee('super-secret-token');

        // Submit ulang tanpa mengisi secret mempertahankan secret lama
        $this->actingAs($admin)->put('/admin/settings/general', [
            'site_name' => 'Ans Wedding',
            'google_settings_present' => '1',
            'google_login_enabled' => '1',
            'google_client_id' => 'my-client-id.apps.googleusercontent.com',
            'google_client_secret' => '',
        ])->assertRedirect('/admin/settings/general');

        $this->assertSame('super-secret-token', GoogleOAuth::clientSecret());
    }

    public function test_new_customer_can_register_via_google_and_preserve_custom_checkout_draft(): void
    {
        $this->enableGoogleOAuth();

        Socialite::fake('google', $this->fakeGoogleUser());

        $this->withSession([
            'google_oauth_mode' => 'customer',
            'build_wedding' => ['catering' => ['service_id' => 'svc-1']],
        ])->get('/auth/google/callback')
            ->assertRedirect('/checkout');

        $this->assertAuthenticated();
        $user = User::where('email', 'anisa.pengantin@gmail.com')->firstOrFail();
        $this->assertSame('google-uid-12345', $user->google_id);
        $this->assertSame('Anisa Maharani', $user->full_name);
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue($user->hasRole('customer'));
    }

    public function test_existing_vendor_user_with_same_email_is_linked_and_redirected_to_mitra(): void
    {
        $this->enableGoogleOAuth();

        $vendorUser = User::factory()->create([
            'email' => 'mitra.ans@gmail.com',
            'full_name' => 'Owner Mitra',
            'google_id' => null,
        ]);
        $vendorUser->roles()->attach(Role::firstOrCreate(['name' => 'vendor'], ['description' => 'Vendor']));
        Vendor::factory()->create(['owner_user_id' => $vendorUser->id, 'name' => 'Studio Mitra']);

        Socialite::fake('google', $this->fakeGoogleUser('google-uid-vendor', 'MITRA.ANS@gmail.com', 'Owner Mitra'));

        $this->withSession(['google_oauth_mode' => 'login'])
            ->get('/auth/google/callback')
            ->assertRedirect('/mitra');

        $this->assertAuthenticatedAs($vendorUser);
        $this->assertSame('google-uid-vendor', $vendorUser->fresh()->google_id);
    }

    public function test_new_vendor_signing_up_via_google_lands_on_vendor_profile_completion(): void
    {
        $this->enableGoogleOAuth();

        Socialite::fake('google', $this->fakeGoogleUser('google-new-vendor', 'new.vendor@gmail.com', 'Raka Putra'));

        $this->withSession(['google_oauth_mode' => 'vendor'])
            ->get('/auth/google/callback')
            ->assertRedirect('/mitra/daftar');

        $this->assertAuthenticated();
        $user = User::where('email', 'new.vendor@gmail.com')->firstOrFail();
        $this->assertSame('google-new-vendor', $user->google_id);
        $this->assertNull($user->vendor);
    }

    public function test_blocked_user_and_cancelled_oauth_cannot_authenticate(): void
    {
        $this->enableGoogleOAuth();

        User::factory()->create([
            'email' => 'blocked@gmail.com',
            'google_id' => 'google-blocked',
            'status' => 'blocked',
        ]);

        Socialite::fake('google', $this->fakeGoogleUser('google-blocked', 'blocked@gmail.com', 'Blocked'));

        $this->withSession(['google_oauth_mode' => 'login'])
            ->get('/auth/google/callback')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('oauth');
        $this->assertGuest();

        $this->withSession(['google_oauth_mode' => 'customer'])
            ->get('/auth/google/callback?error=access_denied')
            ->assertRedirect('/register')
            ->assertSessionHasErrors('oauth');
        $this->assertGuest();
    }

    public function test_soft_deleted_user_with_google_email_is_rejected_cleanly_without_500(): void
    {
        $this->enableGoogleOAuth();

        $trashed = User::factory()->create([
            'email' => 'trashed.user@gmail.com',
            'google_id' => null,
        ]);
        $trashed->delete();

        Socialite::fake('google', $this->fakeGoogleUser('google-trashed-1', 'trashed.user@gmail.com', 'Trashed User'));

        $this->withSession(['google_oauth_mode' => 'customer'])
            ->get('/auth/google/callback')
            ->assertRedirect('/register')
            ->assertSessionHasErrors('oauth');
        $this->assertGuest();
    }

    public function test_new_customer_registering_via_google_without_draft_redirects_to_home(): void
    {
        $this->enableGoogleOAuth();

        Socialite::fake('google', $this->fakeGoogleUser('google-home-1', 'bunga.rahayu@gmail.com', 'Bunga Rahayu'));

        $this->withSession(['google_oauth_mode' => 'login'])
            ->get('/auth/google/callback')
            ->assertRedirect('/');

        $this->assertAuthenticated();
    }
}
