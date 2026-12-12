<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Package;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Admin: paket, pengaturan aplikasi, dan manajemen user dari database. */
class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Category::firstOrCreate(['slug' => 'complete-wedding'], ['name' => 'Complete Wedding']);
        $this->admin = User::factory()->create(['full_name' => 'Rina Pengelola']);
        $this->admin->roles()->attach(Role::firstOrCreate(['name' => 'admin']));
        Role::firstOrCreate(['name' => 'vendor']);
        Role::firstOrCreate(['name' => 'customer']);
    }

    public function test_packages_page_lists_real_packages_and_filters(): void
    {
        $vendor = Vendor::factory()->create(['name' => 'Vendor Taman']);
        Package::factory()->create(['vendor_id' => $vendor->id, 'name' => 'Paket Taman Asri', 'status' => 'active']);
        Package::factory()->create(['vendor_id' => $vendor->id, 'name' => 'Paket Lama', 'status' => 'inactive']);

        $this->actingAs($this->admin)->get('/admin/packages')
            ->assertOk()->assertSee('Paket Taman Asri')->assertSee('Paket Lama')->assertSee('Vendor Taman')
            ->assertDontSee('Elegant Garden'); // isi contoh lama

        $this->actingAs($this->admin)->get('/admin/packages?status=inactive')
            ->assertSee('Paket Lama')->assertDontSee('Paket Taman Asri');
    }

    public function test_admin_can_change_package_status_and_featured(): void
    {
        $package = Package::factory()->create(['status' => 'active', 'featured' => false]);

        $this->actingAs($this->admin)->patch('/admin/packages/' . $package->id, ['status' => 'inactive', 'featured' => '1'])
            ->assertRedirect();

        $package->refresh();
        $this->assertSame('inactive', $package->status);
        $this->assertTrue((bool) $package->featured);
    }

    public function test_general_settings_are_saved_and_used_on_site(): void
    {
        $this->actingAs($this->admin)->get('/admin/settings/general')->assertOk()->assertSee('Ans Wedding');

        $this->actingAs($this->admin)->put('/admin/settings/general', [
            'site_name' => 'Ans Wedding Bandung',
            'site_tagline' => 'Pernikahan tanpa repot.',
            'contact_email' => 'halo@contoh.test',
            'contact_phone' => '0812 0000 1111',
            'instagram_url' => 'https://instagram.com/contoh',
        ])->assertRedirect('/admin/settings/general');

        $this->assertSame('Ans Wedding Bandung', Setting::value('site_name'));
        $this->get('/')->assertSee('Pernikahan tanpa repot.')->assertSee('halo@contoh.test');
    }

    public function test_general_settings_validate_input(): void
    {
        $this->actingAs($this->admin)->put('/admin/settings/general', ['site_name' => '', 'contact_email' => 'bukan-email'])
            ->assertSessionHasErrors(['site_name', 'contact_email']);
    }

    public function test_users_page_lists_and_searches_real_users(): void
    {
        $customer = User::factory()->create(['full_name' => 'Citra Pelanggan', 'email' => 'citra@contoh.test']);
        $customer->roles()->attach(Role::where('name', 'customer')->first());

        $this->actingAs($this->admin)->get('/admin/settings/users')
            ->assertOk()->assertSee('Citra Pelanggan')->assertSee('Rina Pengelola')
            ->assertDontSee('Budi Santoso'); // isi contoh lama

        $ids = fn ($response) => $response->viewData('users')->pluck('id')->all();
        $this->assertSame([$customer->id], $ids($this->actingAs($this->admin)->get('/admin/settings/users?q=citra')));
        $this->assertSame([$this->admin->id], $ids($this->actingAs($this->admin)->get('/admin/settings/users?peran=admin')));
    }

    public function test_admin_can_update_user_roles_and_status(): void
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', 'customer')->first());

        $this->actingAs($this->admin)->patch('/admin/settings/users/' . $user->id, ['roles' => ['customer', 'admin'], 'status' => 'blocked'])
            ->assertRedirect();

        $this->assertTrue($user->fresh()->hasRole('admin'));
        $this->assertSame('blocked', $user->fresh()->status);
    }

    public function test_admin_cannot_remove_own_admin_role(): void
    {
        $this->actingAs($this->admin)->patch('/admin/settings/users/' . $this->admin->id, ['roles' => ['customer'], 'status' => 'active'])
            ->assertSessionHas('error');

        $this->assertTrue($this->admin->fresh()->hasRole('admin'));
    }

    public function test_blocked_user_cannot_log_in(): void
    {
        $user = User::factory()->create(['status' => 'blocked']);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_fake_database_settings_page_is_gone(): void
    {
        $this->actingAs($this->admin)->get('/admin/settings/database')->assertNotFound();
    }
}
