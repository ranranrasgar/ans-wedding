<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::firstOrCreate(['name' => $role]));

        return $user;
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_customer_cannot_access_admin(): void
    {
        $this->actingAs($this->userWithRole('customer'))
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_admin_can_access_admin(): void
    {
        $this->actingAs($this->userWithRole('admin'))
            ->get('/admin/dashboard')
            ->assertOk();
    }

    public function test_admin_is_redirected_to_admin_dashboard_after_login(): void
    {
        $admin = $this->userWithRole('admin');

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_registered_user_gets_customer_role(): void
    {
        $this->post('/register', [
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => '1',
        ]);

        $user = User::where('email', 'test@example.com')->first();
        $this->assertTrue($user->hasRole('customer'));
        $this->assertSame('Test User', $user->full_name);
    }
}
