<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Payment;
use App\Models\Role;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WeddingProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
        $this->admin->roles()->attach(Role::firstOrCreate(['name' => 'admin']));
    }

    private function booking(array $attrs = [], ?User $customer = null): Booking
    {
        $customer ??= User::factory()->create();
        $profile = WeddingProfile::create([
            'user_id' => $customer->id, 'bride_name' => 'Aulia', 'groom_name' => 'Rizky',
            'wedding_date' => now()->addMonths(2)->toDateString(),
        ]);

        return Booking::create($attrs + [
            'booking_number' => Booking::generateNumber(),
            'user_id' => $customer->id, 'wedding_profile_id' => $profile->id,
            'vendor_id' => Vendor::factory()->create()->id,
            'wedding_date' => $profile->wedding_date,
            'subtotal' => 10_000_000, 'total_amount' => 10_000_000, 'dp_amount' => 3_000_000,
            'paid_amount' => 3_000_000, 'remaining_amount' => 7_000_000,
            'status' => 'confirmed', 'payment_status' => 'partially_paid',
        ]);
    }

    public function test_vendor_role_cannot_access_admin_pages(): void
    {
        $vendor = User::factory()->create();
        $vendor->roles()->attach(Role::firstOrCreate(['name' => 'vendor']));

        foreach (['/admin/dashboard', '/admin/vendors', '/admin/finance', '/admin/clients', '/admin/categories'] as $url) {
            $this->actingAs($vendor)->get($url)->assertForbidden();
        }
    }

    public function test_dashboard_shows_real_counts_and_recent_bookings(): void
    {
        Vendor::factory()->create(['verification_status' => 'pending', 'name' => 'Vendor Antre']);
        $booking = $this->booking();

        $this->actingAs($this->admin)->get('/admin/dashboard')
            ->assertOk()
            ->assertSee($booking->booking_number)
            ->assertSee('Rp 3.000.000')   // dana masuk
            ->assertSee('Vendor Antre')    // menunggu verifikasi
            ->assertDontSee('Rp 1.2M');
    }

    public function test_vendor_list_filters_by_verification(): void
    {
        Vendor::factory()->create(['verification_status' => 'pending', 'name' => 'Dekor Menunggu']);
        Vendor::factory()->create(['verification_status' => 'verified', 'name' => 'Dekor Resmi']);

        $this->actingAs($this->admin)->get('/admin/vendors?verifikasi=pending')
            ->assertOk()->assertSee('Dekor Menunggu')->assertDontSee('Dekor Resmi');

        $this->actingAs($this->admin)->get('/admin/vendors?q=Resmi')
            ->assertOk()->assertSee('Dekor Resmi')->assertDontSee('Dekor Menunggu');
    }

    public function test_admin_verifies_and_suspends_vendor(): void
    {
        $vendor = Vendor::factory()->create(['verification_status' => 'pending', 'status' => 'active']);

        $this->actingAs($this->admin)->get('/admin/vendors/' . $vendor->id)->assertOk()->assertSee($vendor->name);

        $this->actingAs($this->admin)->post('/admin/vendors/' . $vendor->id . '/verification', ['verification_status' => 'verified'])
            ->assertRedirect();
        $this->assertSame('verified', $vendor->fresh()->verification_status);

        $this->actingAs($this->admin)->post('/admin/vendors/' . $vendor->id . '/status', ['status' => 'suspended'])
            ->assertRedirect();
        $this->assertSame('suspended', $vendor->fresh()->status);

        $this->actingAs($this->admin)->post('/admin/vendors/' . $vendor->id . '/status', ['status' => 'hapus-semua'])
            ->assertSessionHasErrors('status');
    }

    public function test_finance_lists_bookings_payments_and_totals(): void
    {
        $paid = $this->booking();
        Payment::create([
            'booking_id' => $paid->id, 'payment_number' => Payment::generateNumber(), 'amount' => 3_000_000,
            'payment_type' => 'dp', 'method' => 'bank_transfer', 'provider' => 'midtrans', 'status' => 'paid', 'paid_at' => now(),
        ]);
        $cancelled = $this->booking(['status' => 'cancelled', 'paid_amount' => 0, 'remaining_amount' => 10_000_000, 'payment_status' => 'unpaid']);

        $this->actingAs($this->admin)->get('/admin/finance')
            ->assertOk()
            ->assertSee($paid->booking_number)
            ->assertSee('Rp 7.000.000'); // piutang: sisa tagihan booking aktif saja

        $this->actingAs($this->admin)->get('/admin/finance?status=cancelled')
            ->assertViewHas('bookings', fn ($page) => $page->pluck('id')->all() === [$cancelled->id]);

        $this->actingAs($this->admin)->get('/admin/bookings/' . $paid->booking_number)
            ->assertOk()->assertSee('Rp 3.000.000')->assertSee('Berhasil');
    }

    public function test_clients_list_and_detail_show_bookings(): void
    {
        $customer = User::factory()->create(['full_name' => 'Klien Pertama']);
        $customer->roles()->attach(Role::firstOrCreate(['name' => 'customer']));
        $booking = $this->booking([], $customer);

        $this->actingAs($this->admin)->get('/admin/clients')->assertOk()->assertSee('Klien Pertama')
            ->assertViewHas('clients', fn ($page) => ! $page->pluck('id')->contains($this->admin->id));
        $this->actingAs($this->admin)->get('/admin/clients/' . $customer->id)
            ->assertOk()->assertSee('Aulia')->assertSee($booking->booking_number);
    }

    public function test_admin_manages_categories(): void
    {
        $this->actingAs($this->admin)->post('/admin/categories', ['name' => 'Undangan', 'sort_order' => 7, 'status' => 'active'])
            ->assertRedirect('/admin/categories');
        $category = Category::where('name', 'Undangan')->firstOrFail();
        $this->assertSame('undangan', $category->slug);
        $this->get('/')->assertSee('Undangan');

        $this->actingAs($this->admin)->put('/admin/categories/' . $category->id, ['name' => 'Undangan Digital', 'sort_order' => 7, 'status' => 'inactive'])
            ->assertRedirect('/admin/categories');
        $this->assertSame('inactive', $category->fresh()->status);
        $this->get('/')->assertDontSee('Undangan Digital');

        $this->actingAs($this->admin)->post('/admin/categories', ['name' => ''])->assertSessionHasErrors(['name', 'status']);
    }
}
