<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WeddingProfile;
use App\Support\GoogleOAuth;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class AdminClientManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $client;
    private Role $customerRole;
    private Role $adminRole;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = Role::firstOrCreate(['name' => 'admin'], ['description' => 'Admin']);
        $this->customerRole = Role::firstOrCreate(['name' => 'customer'], ['description' => 'Customer']);

        $this->admin = User::factory()->create(['full_name' => 'Super Admin']);
        $this->admin->roles()->attach($this->adminRole);

        $this->client = User::factory()->create([
            'full_name' => 'Sari Wulandari',
            'email' => 'sari@example.com',
            'phone' => '081234567890',
            'status' => 'active',
        ]);
        $this->client->roles()->attach($this->customerRole);
    }

    public function test_admin_can_filter_sort_and_see_actions_on_clients_index(): void
    {
        $suspended = User::factory()->create([
            'full_name' => 'Andi Pratama',
            'email' => 'andi@example.com',
            'status' => 'suspended',
        ]);
        $suspended->roles()->attach($this->customerRole);

        WeddingProfile::create([
            'user_id' => $this->client->id,
            'bride_name' => 'Sari',
            'groom_name' => 'Dimas',
            'wedding_date' => now()->addMonths(3)->toDateString(),
            'guest_count' => 250,
        ]);

        $this->actingAs($this->admin)
            ->get('/admin/clients?sort=full_name&dir=asc')
            ->assertOk()
            ->assertSee('No.')
            ->assertSee('Sari Wulandari')
            ->assertSee('Andi Pratama')
            ->assertSee('Suspend')
            ->assertSee('Aktifkan')
            ->assertSee('Edit')
            ->assertSee('Hapus');

        // Filter berdasarkan status suspended & pencarian pasangan
        $this->actingAs($this->admin)
            ->get('/admin/clients?status=suspended')
            ->assertOk()
            ->assertSee('Andi Pratama')
            ->assertDontSee('Sari Wulandari');

        $this->actingAs($this->admin)
            ->get('/admin/clients?q=Dimas')
            ->assertOk()
            ->assertSee('Sari Wulandari')
            ->assertDontSee('Andi Pratama');
    }

    public function test_admin_can_edit_client_account_wedding_profile_and_password(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/clients/' . $this->client->id . '/edit')
            ->assertOk()
            ->assertSee('Edit Data Client')
            ->assertSee('Sari Wulandari');

        $this->actingAs($this->admin)
            ->put('/admin/clients/' . $this->client->id, [
                'full_name' => 'Sari Wijaya',
                'email' => 'sari.wijaya@example.com',
                'phone' => '081999888777',
                'gender' => 'female',
                'status' => 'active',
                'password' => 'NewSecret123!',
                'password_confirmation' => 'NewSecret123!',
                'bride_name' => 'Sari Wijaya',
                'groom_name' => 'Rizky Hidayat',
                'wedding_date' => now()->addMonths(6)->toDateString(),
                'guest_count' => 400,
                'venue_name' => 'Gedung Sabuga',
                'wedding_location' => 'Bandung',
            ])
            ->assertRedirect('/admin/clients/' . $this->client->id);

        $fresh = $this->client->fresh();
        $this->assertSame('Sari Wijaya', $fresh->full_name);
        $this->assertSame('sari.wijaya@example.com', $fresh->email);
        $this->assertSame('081999888777', $fresh->phone);

        $profile = WeddingProfile::where('user_id', $this->client->id)->firstOrFail();
        $this->assertSame('Rizky Hidayat', $profile->groom_name);
        $this->assertSame(400, (int) $profile->guest_count);

        // Client bisa login memakai password baru dari admin
        auth()->logout();
        $this->post('/login', [
            'email' => 'sari.wijaya@example.com',
            'password' => 'NewSecret123!',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($fresh);
    }

    public function test_admin_can_suspend_reactivate_and_block_client_across_email_and_google_auth(): void
    {
        Setting::put([
            'google_login_enabled' => '1',
            'google_client_id' => 'cid.apps.googleusercontent.com',
            'google_client_secret' => GoogleOAuth::encryptSecret('csecret'),
        ]);

        DB::table('sessions')->insert([
            'id' => 'sess-client-1',
            'user_id' => $this->client->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Test',
            'payload' => base64_encode('a:0:{}'),
            'last_activity' => time(),
        ]);

        // Suspend client
        $this->actingAs($this->admin)
            ->post('/admin/clients/' . $this->client->id . '/status', ['status' => 'suspended'])
            ->assertRedirect();

        $this->assertSame('suspended', $this->client->fresh()->status);
        $this->assertDatabaseMissing('sessions', ['id' => 'sess-client-1']);

        // Client yang disuspend tidak dapat login lewat email
        auth()->logout();
        $this->post('/login', [
            'email' => $this->client->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Client yang disuspend juga tidak dapat login lewat Google
        $socialUser = new SocialiteUser();
        $socialUser->map([
            'id' => 'google-suspended-1',
            'name' => $this->client->full_name,
            'email' => $this->client->email,
        ]);
        Socialite::fake('google', $socialUser);

        $this->withSession(['google_oauth_mode' => 'login'])
            ->get('/auth/google/callback')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('oauth');
        $this->assertGuest();

        // Admin mengaktifkan kembali -> login kembali berfungsi
        $this->actingAs($this->admin)
            ->post('/admin/clients/' . $this->client->id . '/status', ['status' => 'active'])
            ->assertRedirect();

        auth()->logout();
        $this->post('/login', [
            'email' => $this->client->email,
            'password' => 'password',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->client);
    }

    public function test_admin_can_delete_client_without_breaking_booking_finance_and_cannot_delete_admin(): void
    {
        $vendor = Vendor::factory()->create(['status' => 'active']);
        $profile = WeddingProfile::create([
            'user_id' => $this->client->id,
            'bride_name' => 'Sari',
            'groom_name' => 'Budi',
            'wedding_date' => now()->addMonths(2)->toDateString(),
            'guest_count' => 150,
        ]);
        $booking = Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $this->client->id,
            'wedding_profile_id' => $profile->id,
            'vendor_id' => $vendor->id,
            'wedding_date' => $profile->wedding_date,
            'subtotal' => 10_000_000,
            'total_amount' => 10_000_000,
            'dp_amount' => 3_000_000,
            'paid_amount' => 0,
            'remaining_amount' => 10_000_000,
            'status' => 'pending_payment',
            'payment_status' => 'unpaid',
        ]);

        // Tidak boleh menghapus/suspend akun admin
        $otherAdmin = User::factory()->create();
        $otherAdmin->roles()->attach($this->adminRole);

        $this->actingAs($this->admin)
            ->post('/admin/clients/' . $otherAdmin->id . '/status', ['status' => 'suspended'])
            ->assertSessionHas('error');
        $this->actingAs($this->admin)
            ->delete('/admin/clients/' . $otherAdmin->id)
            ->assertSessionHas('error');
        $this->assertNotSoftDeleted('users', ['id' => $otherAdmin->id]);

        // Hapus client biasa -> soft delete + histori booking finance admin tetap aman
        $this->actingAs($this->admin)
            ->delete('/admin/clients/' . $this->client->id)
            ->assertRedirect('/admin/clients')
            ->assertSessionHas('status');

        $this->assertSoftDeleted('users', ['id' => $this->client->id]);

        $this->actingAs($this->admin)
            ->get('/admin/clients')
            ->assertOk()
            ->assertDontSee('sari@example.com');

        $this->actingAs($this->admin)
            ->get('/admin/bookings/' . $booking->booking_number)
            ->assertOk()
            ->assertSee('Sari Wulandari');
    }

    public function test_non_admin_cannot_manage_clients(): void
    {
        $this->actingAs($this->client)
            ->get('/admin/clients/' . $this->client->id . '/edit')
            ->assertForbidden();

        $this->actingAs($this->client)
            ->post('/admin/clients/' . $this->client->id . '/status', ['status' => 'suspended'])
            ->assertForbidden();

        $this->actingAs($this->client)
            ->delete('/admin/clients/' . $this->client->id)
            ->assertForbidden();
    }
}
