<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorAvailability;
use App\Models\WeddingProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VendorPortalTest extends TestCase
{
    use RefreshDatabase;

    private Category $dekorasi;

    protected function setUp(): void
    {
        parent::setUp();
        $this->dekorasi = Category::create(['name' => 'Dekorasi', 'slug' => 'dekorasi']);
    }

    /** User yang sudah punya vendor. */
    private function vendorUser(): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::firstOrCreate(['name' => 'vendor']));
        Vendor::factory()->create(['owner_user_id' => $user->id, 'status' => 'active', 'name' => 'Dekor Saya']);

        return $user;
    }

    private function bookingFor(Vendor $vendor, string $status = 'confirmed'): Booking
    {
        $customer = User::factory()->create();
        $profile = WeddingProfile::create([
            'user_id' => $customer->id, 'bride_name' => 'Aulia', 'groom_name' => 'Rizky',
            'wedding_date' => now()->addMonths(3)->toDateString(),
        ]);

        return Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $customer->id, 'wedding_profile_id' => $profile->id, 'vendor_id' => $vendor->id,
            'wedding_date' => $profile->wedding_date, 'guest_count' => 300,
            'subtotal' => 20_000_000, 'total_amount' => 20_000_000, 'dp_amount' => 6_000_000,
            'paid_amount' => 6_000_000, 'remaining_amount' => 14_000_000,
            'status' => $status, 'payment_status' => 'partially_paid',
        ]);
    }

    // ---- Pendaftaran ----

    public function test_guest_must_login_to_register_as_vendor(): void
    {
        $this->get('/mitra/daftar')->assertRedirect('/login');
    }

    public function test_user_can_register_as_vendor(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/mitra/daftar', [
            'name' => 'Bunga Indah Dekor',
            'city' => 'Bandung',
            'phone' => '08111111111',
            'description' => 'Dekorasi pernikahan bernuansa taman.',
        ])->assertRedirect('/mitra');

        $vendor = Vendor::where('owner_user_id', $user->id)->firstOrFail();
        $this->assertSame('Bunga Indah Dekor', $vendor->name);
        $this->assertSame('active', $vendor->status);
        $this->assertSame('pending', $vendor->verification_status);
        $this->assertNotEmpty($vendor->slug);
        $this->assertTrue($user->hasRole('vendor'));
    }

    public function test_portal_redirects_users_without_vendor_to_registration(): void
    {
        $this->actingAs(User::factory()->create())->get('/mitra')->assertRedirect('/mitra/daftar');
    }

    public function test_existing_vendor_skips_registration(): void
    {
        $this->actingAs($this->vendorUser())->get('/mitra/daftar')->assertRedirect('/mitra');
    }

    public function test_vendor_login_redirects_to_portal(): void
    {
        $user = $this->vendorUser();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('mitra.dashboard', absolute: false));
    }

    // ---- Dashboard & Booking ----

    public function test_dashboard_shows_only_own_bookings(): void
    {
        $user = $this->vendorUser();
        $mine = $this->bookingFor($user->vendor);
        $other = $this->bookingFor(Vendor::factory()->create());

        $this->actingAs($user)->get('/mitra')
            ->assertOk()
            ->assertSee('Dekor Saya')
            ->assertSee($mine->booking_number)
            ->assertDontSee($other->booking_number);
    }

    public function test_vendor_cannot_open_other_vendors_booking(): void
    {
        $user = $this->vendorUser();
        $other = $this->bookingFor(Vendor::factory()->create());

        $this->actingAs($user)->get('/mitra/booking/' . $other->booking_number)->assertNotFound();
    }

    public function test_vendor_moves_booking_through_preparation_to_completed(): void
    {
        $user = $this->vendorUser();
        $booking = $this->bookingFor($user->vendor, 'confirmed');
        $url = '/mitra/booking/' . $booking->booking_number . '/status';

        $this->actingAs($user)->post($url, ['status' => 'in_preparation'])->assertRedirect();
        $this->assertSame('in_preparation', $booking->fresh()->status);

        // Belum hari acara: belum boleh selesai
        $booking->update(['wedding_date' => today()->addDay()->toDateString()]);
        $this->actingAs($user)->post($url, ['status' => 'completed'])->assertSessionHas('error');
        $this->assertSame('in_preparation', $booking->fresh()->status);

        $booking->update(['wedding_date' => today()->toDateString()]);
        $this->actingAs($user)->post($url, ['status' => 'completed'])->assertRedirect();
        $booking->refresh();
        $this->assertSame('completed', $booking->status);
        $this->assertNotNull($booking->completed_at);
        $this->assertSame($user->id, $booking->histories()->where('to_status', 'completed')->value('changed_by'));
    }

    public function test_vendor_cannot_skip_payment_step(): void
    {
        $user = $this->vendorUser();
        $booking = $this->bookingFor($user->vendor, 'pending_payment');

        $this->actingAs($user)->post('/mitra/booking/' . $booking->booking_number . '/status', ['status' => 'completed'])
            ->assertSessionHas('error');

        $this->assertSame('pending_payment', $booking->fresh()->status);
    }

    // ---- Layanan ----

    public function test_vendor_can_create_service_with_photo(): void
    {
        Storage::fake('public');
        $user = $this->vendorUser();

        $this->actingAs($user)->post('/mitra/layanan', [
            'category_id' => $this->dekorasi->id,
            'name' => 'Dekor Garden Party',
            'short_description' => 'Dekor taman dengan bunga segar.',
            'price' => 25_000_000,
            'price_type' => 'starting_from',
            'unit' => 'event',
            'status' => 'active',
            'photo' => UploadedFile::fake()->image('dekor.jpg', 800, 600),
        ])->assertRedirect('/mitra/layanan');

        $service = Service::where('name', 'Dekor Garden Party')->firstOrFail();
        $this->assertSame($user->vendor->id, $service->vendor_id);
        $this->assertSame(25_000_000, (int) $service->price);
        $media = $service->media()->firstOrFail();
        Storage::disk('public')->assertExists(\Illuminate\Support\Str::after($media->url, '/storage/'));

        $this->get('/kategori/dekorasi')->assertSee('Dekor Garden Party');
    }

    public function test_service_validation(): void
    {
        $user = $this->vendorUser();

        $this->actingAs($user)->post('/mitra/layanan', ['name' => '', 'price' => -5, 'category_id' => 'tidak-ada'])
            ->assertSessionHasErrors(['name', 'price', 'category_id', 'price_type']);
    }

    public function test_vendor_can_deactivate_own_service_but_not_edit_others(): void
    {
        $user = $this->vendorUser();
        $mine = Service::factory()->create(['vendor_id' => $user->vendor->id, 'category_id' => $this->dekorasi->id, 'name' => 'Dekor Lama', 'status' => 'active']);
        $theirs = Service::factory()->create(['vendor_id' => Vendor::factory()->create()->id, 'category_id' => $this->dekorasi->id]);

        $this->actingAs($user)->put('/mitra/layanan/' . $mine->id, [
            'category_id' => $this->dekorasi->id, 'name' => 'Dekor Lama', 'price' => 1_000_000,
            'price_type' => 'fixed', 'status' => 'inactive',
        ])->assertRedirect('/mitra/layanan');
        $this->assertSame('inactive', $mine->fresh()->status);
        $this->get('/kategori/dekorasi')->assertDontSee('Dekor Lama');

        $this->actingAs($user)->get('/mitra/layanan/' . $theirs->id . '/edit')->assertNotFound();
    }

    // ---- Ketersediaan ----

    public function test_vendor_can_block_and_unblock_dates(): void
    {
        $user = $this->vendorUser();
        $date = now()->addMonth()->toDateString();

        $this->actingAs($user)->post('/mitra/ketersediaan', ['date' => $date, 'notes' => 'Libur'])->assertRedirect();
        $this->actingAs($user)->post('/mitra/ketersediaan', ['date' => $date])->assertRedirect();

        $this->assertSame(1, VendorAvailability::where('vendor_id', $user->vendor->id)->count());
        $blocked = VendorAvailability::firstOrFail();
        $this->assertSame('blocked', $blocked->status);

        $this->actingAs($user)->delete('/mitra/ketersediaan/' . $blocked->id)->assertRedirect();
        $this->assertSame(0, VendorAvailability::count());
    }

    public function test_cannot_block_past_dates(): void
    {
        $this->actingAs($this->vendorUser())
            ->post('/mitra/ketersediaan', ['date' => now()->subDay()->toDateString()])
            ->assertSessionHasErrors('date');
    }
}
