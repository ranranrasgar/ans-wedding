<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Package;
use App\Models\PackageItem;
use App\Models\Review;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WeddingProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminVendorManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
        $this->admin->roles()->attach(Role::firstOrCreate(['name' => 'admin'], ['description' => 'Admin']));
    }

    public function test_vendor_list_shows_numbering_category_filter_and_column_sorting(): void
    {
        $catering = Category::create(['name' => 'Catering', 'slug' => 'catering', 'sort_order' => 1]);
        $dekorasi = Category::create(['name' => 'Dekorasi', 'slug' => 'dekorasi', 'sort_order' => 2]);

        $vAlpha = Vendor::factory()->create(['name' => 'Alpha Catering', 'city' => 'Bandung', 'average_rating' => 4.2]);
        $vBeta = Vendor::factory()->create(['name' => 'Zeta Dekorasi', 'city' => 'Jakarta', 'average_rating' => 4.9]);

        Service::factory()->create(['vendor_id' => $vAlpha->id, 'category_id' => $catering->id, 'name' => 'Prasmanan 1']);
        Service::factory()->create(['vendor_id' => $vBeta->id, 'category_id' => $dekorasi->id, 'name' => 'Dekor 1']);

        // Kolom No. dan dropdown kategori muncul
        $this->actingAs($this->admin)->get('/admin/vendors')
            ->assertOk()
            ->assertSee('No.')
            ->assertSee('Catering')
            ->assertSee('Dekorasi');

        // Filter kategori
        $this->actingAs($this->admin)->get('/admin/vendors?kategori=catering')
            ->assertOk()
            ->assertSee('Alpha Catering')
            ->assertDontSee('Zeta Dekorasi');

        // Sorting nama ascending & descending
        $this->actingAs($this->admin)->get('/admin/vendors?sort=name&dir=asc')
            ->assertOk()
            ->assertSeeInOrder(['Alpha Catering', 'Zeta Dekorasi']);

        $this->actingAs($this->admin)->get('/admin/vendors?sort=name&dir=desc')
            ->assertOk()
            ->assertSeeInOrder(['Zeta Dekorasi', 'Alpha Catering']);

        // Sorting rating descending
        $this->actingAs($this->admin)->get('/admin/vendors?sort=average_rating&dir=desc')
            ->assertOk()
            ->assertSeeInOrder(['Zeta Dekorasi', 'Alpha Catering']);
    }

    public function test_admin_can_edit_and_soft_delete_vendor(): void
    {
        Storage::fake('public');
        $vendor = Vendor::factory()->create(['name' => 'Vendor Lama', 'city' => 'Depok']);

        $this->actingAs($this->admin)->get('/admin/vendors/' . $vendor->id . '/edit')
            ->assertOk()
            ->assertSee('Edit Data Vendor');

        $this->actingAs($this->admin)->put('/admin/vendors/' . $vendor->id, [
            'name' => 'Vendor Baru Eksklusif',
            'city' => 'Surabaya',
            'province' => 'Jawa Timur',
            'address' => 'Jl. Basuki Rahmat No. 88',
            'phone' => '081233445566',
            'email' => 'baru@vendor.test',
            'website_url' => 'https://vendorbaru.test',
            'description' => 'Vendor profesional Surabaya.',
            'verification_status' => 'verified',
            'status' => 'active',
            'logo' => UploadedFile::fake()->image('logo.png', 200, 200),
            'cover' => UploadedFile::fake()->image('cover.jpg', 1200, 600),
        ])->assertRedirect('/admin/vendors/' . $vendor->id);

        $vendor->refresh();
        $this->assertSame('Vendor Baru Eksklusif', $vendor->name);
        $this->assertSame('Surabaya', $vendor->city);
        $this->assertSame('verified', $vendor->verification_status);
        $this->assertStringStartsWith('/storage/vendors/logos/', $vendor->logo_url);
        $this->assertStringStartsWith('/storage/vendors/covers/', $vendor->cover_url);

        // Hapus vendor (soft delete)
        $this->actingAs($this->admin)->delete('/admin/vendors/' . $vendor->id)
            ->assertRedirect('/admin/vendors')
            ->assertSessionHas('status');

        $this->assertSoftDeleted('vendors', ['id' => $vendor->id]);
        $this->actingAs($this->admin)->get('/admin/vendors')
            ->assertOk()
            ->assertViewHas('vendors', fn ($list) => $list->doesntContain('id', $vendor->id));
    }

    public function test_admin_can_generate_client_ready_vendor_pdf(): void
    {
        $cat = Category::create(['name' => 'Dekorasi', 'slug' => 'dekorasi']);
        $vendor = Vendor::factory()->create([
            'name' => 'Cendana Wedding Art',
            'city' => 'Yogyakarta',
            'verification_status' => 'verified',
            'status' => 'active',
            'description' => 'Dekorasi elegan bernuansa floral tropis.',
        ]);

        $service = Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $cat->id,
            'name' => 'Dekorasi Pelaminan Royal',
            'price' => 25_000_000,
            'status' => 'active',
        ]);

        $package = Package::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $cat->id,
            'name' => 'Paket Intimate Jogja',
            'base_price' => 45_000_000,
            'original_price' => 55_000_000,
            'guest_capacity' => 300,
            'status' => 'active',
        ]);
        PackageItem::create(['package_id' => $package->id, 'service_id' => $service->id, 'quantity' => 1]);

        $customer = User::factory()->create(['full_name' => 'Sari Kusuma']);
        $profile = WeddingProfile::create([
            'user_id' => $customer->id,
            'bride_name' => 'Sari',
            'groom_name' => 'Dimas',
            'wedding_date' => now()->subWeek()->toDateString(),
        ]);
        $booking = Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $customer->id,
            'wedding_profile_id' => $profile->id,
            'vendor_id' => $vendor->id,
            'wedding_date' => $profile->wedding_date,
            'subtotal' => 25_000_000,
            'total_amount' => 25_000_000,
            'dp_amount' => 7_500_000,
            'paid_amount' => 25_000_000,
            'remaining_amount' => 0,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);
        Review::create([
            'user_id' => $customer->id,
            'booking_id' => $booking->id,
            'vendor_id' => $vendor->id,
            'rating' => 5,
            'comment' => 'Hasil dekorasi luar biasa rapi dan tepat waktu.',
            'is_verified' => true,
            'status' => 'published',
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/vendors/' . $vendor->id . '/pdf');
        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());

        // Non-admin dilarang cetak PDF admin
        $this->actingAs($customer)->get('/admin/vendors/' . $vendor->id . '/pdf')->assertForbidden();
    }

    public function test_high_resolution_vendor_logo_and_cover_are_resized_crisply_and_old_files_cleaned(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('vendors/logos/old-logo.jpg', 'old');
        Storage::disk('public')->put('vendors/covers/old-cover.jpg', 'old');

        $vendor = Vendor::factory()->create([
            'name' => 'Vendor HD Studio',
            'city' => 'Bandung',
            'logo_url' => '/storage/vendors/logos/old-logo.jpg',
            'cover_url' => '/storage/vendors/covers/old-cover.jpg',
        ]);

        $this->actingAs($this->admin)->put('/admin/vendors/' . $vendor->id, [
            'name' => 'Vendor HD Studio',
            'city' => 'Bandung',
            'verification_status' => 'verified',
            'status' => 'active',
            'logo' => UploadedFile::fake()->image('huge-logo.png', 1400, 1000),
            'cover' => UploadedFile::fake()->image('huge-cover.jpg', 2400, 1600),
        ])->assertRedirect('/admin/vendors/' . $vendor->id);

        $vendor->refresh();
        Storage::disk('public')->assertMissing('vendors/logos/old-logo.jpg');
        Storage::disk('public')->assertMissing('vendors/covers/old-cover.jpg');

        $logoRel = substr($vendor->logo_url, strlen('/storage/'));
        $coverRel = substr($vendor->cover_url, strlen('/storage/'));
        Storage::disk('public')->assertExists($logoRel);
        Storage::disk('public')->assertExists($coverRel);

        [$logoW, $logoH] = getimagesizefromstring(Storage::disk('public')->get($logoRel));
        [$coverW, $coverH] = getimagesizefromstring(Storage::disk('public')->get($coverRel));

        $this->assertLessThanOrEqual(800, max($logoW, $logoH));
        $this->assertGreaterThanOrEqual(500, $logoW);
        $this->assertSame(1600, $coverW);
        $this->assertSame(1067, $coverH);
    }
}
