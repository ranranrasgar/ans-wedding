<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Package;
use App\Models\PackageItem;
use App\Models\Review;
use App\Models\Role;
use App\Models\Service;
use App\Models\ServiceMedia;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WeddingProfile;
use App\Support\AnsBrochureCatalog;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnsBrochureImportTest extends TestCase
{
    use RefreshDatabase;

    private function seedCategories(): void
    {
        $cats = [
            ['name' => 'Catering', 'slug' => 'catering', 'sort_order' => 1],
            ['name' => 'Dekorasi', 'slug' => 'dekorasi', 'sort_order' => 2],
            ['name' => 'Make Up', 'slug' => 'make-up', 'sort_order' => 3],
            ['name' => 'Dokumentasi', 'slug' => 'dokumentasi', 'sort_order' => 4],
            ['name' => 'Hiburan', 'slug' => 'hiburan', 'sort_order' => 5],
            ['name' => 'Complete Wedding', 'slug' => 'complete-wedding', 'sort_order' => 6],
        ];
        foreach ($cats as $c) {
            Category::create($c + ['status' => 'active']);
        }
    }

    public function test_import_command_cleans_dummies_deduplicates_brochures_and_uploads_thumbnails(): void
    {
        $this->seedCategories();

        /** @var FilesystemAdapter $r2Disk */
        $r2Disk = Storage::fake('r2');
        Config::set('filesystems.media_disk', 'r2');
        Config::set('filesystems.disks.r2.key', 'test-r2-key');
        Config::set('filesystems.disks.r2.secret', 'test-r2-secret');
        Config::set('filesystems.disks.r2.bucket', 'ans-wedding-media');
        Config::set('filesystems.disks.r2.endpoint', 'https://example-account.r2.cloudflarestorage.com');
        Config::set('filesystems.disks.r2.url', 'https://answedding.com/media');

        $admin = User::factory()->create();
        $admin->roles()->attach(Role::firstOrCreate(['name' => 'admin'], ['description' => 'Admin']));

        $owner = User::factory()->create();
        $vendor = Vendor::factory()->create([
            'id' => AnsBrochureCatalog::TARGET_VENDOR_ID,
            'owner_user_id' => $owner->id,
            'name' => 'ANS',
            'slug' => 'ans',
            'email' => 'answeddingorganizer@gmail.com',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'verification_status' => 'verified',
            'status' => 'active',
        ]);

        // Seed 3 item dummy lama + synthetic review ala seeder awal
        $cateringCat = Category::where('slug', 'catering')->first();
        $dokCat = Category::where('slug', 'dokumentasi')->first();
        $completeCat = Category::where('slug', 'complete-wedding')->first();

        $dummySvc1 = Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $cateringCat->id,
            'name' => 'Paket Katering Prasmanan Gorontalo',
            'price' => 29_000_000,
            'status' => 'active',
        ]);
        ServiceMedia::create([
            'service_id' => $dummySvc1->id,
            'media_type' => 'image',
            'url' => 'https://answedding.com/media/services/old-dummy.jpg',
            'sort_order' => 1,
        ]);
        $r2Disk->put('services/old-dummy.jpg', 'old-bytes');

        $dummySvc2 = Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $dokCat->id,
            'name' => 'Dokumentasi Foto & Video Gorontalo',
            'price' => 15_000_000,
            'status' => 'active',
        ]);
        $dummyPkg = Package::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $completeCat->id,
            'name' => 'Paket Paket Hemat Bima',
            'base_price' => 137_900_000,
            'status' => 'active',
        ]);
        PackageItem::create(['package_id' => $dummyPkg->id, 'service_id' => $dummySvc1->id]);

        $reviewer = User::factory()->create();
        $profile = WeddingProfile::create([
            'user_id' => $reviewer->id,
            'bride_name' => 'Tari',
            'groom_name' => 'Rama',
            'wedding_date' => now()->subDays(5)->toDateString(),
        ]);
        $dummyBooking = Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $reviewer->id,
            'vendor_id' => $vendor->id,
            'wedding_profile_id' => $profile->id,
            'wedding_date' => $profile->wedding_date,
            'subtotal' => 29_000_000,
            'total_amount' => 29_000_000,
            'dp_amount' => 8_700_000,
            'paid_amount' => 29_000_000,
            'remaining_amount' => 0,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);
        Review::create([
            'user_id' => $reviewer->id,
            'booking_id' => $dummyBooking->id,
            'vendor_id' => $vendor->id,
            'service_id' => $dummySvc1->id,
            'rating' => 5,
            'comment' => 'Paket Katering Prasmanan Gorontalo sangat memuaskan.',
            'status' => 'published',
        ]);

        // Jalankan importer pertama kali
        $this->artisan('ans:import-brochures')->assertExitCode(0);

        // Pastikan dummy bersih beserta file R2 lama
        $this->assertDatabaseMissing('services', ['id' => $dummySvc1->id]);
        $this->assertDatabaseMissing('services', ['id' => $dummySvc2->id]);
        $this->assertDatabaseMissing('packages', ['id' => $dummyPkg->id]);
        $r2Disk->assertMissing('services/old-dummy.jpg');

        // Cek 5 layanan satuan aktif + 9 komponen paket + 6 paket aktif
        $this->assertSame(5, $vendor->services()->where('status', 'active')->count());
        $this->assertSame(9, $vendor->services()->where('status', 'inactive')->count());
        $this->assertSame(6, $vendor->packages()->where('status', 'active')->count());

        $rubby = Package::where('slug', 'ans-package-rubby-promo')->firstOrFail();
        $this->assertSame(25_000_000, (int) $rubby->base_price);
        $this->assertSame(30_000_000, (int) $rubby->original_price);
        $this->assertStringStartsWith('https://answedding.com/media/vendors/ans/', (string) $rubby->cover_url);
        $r2Disk->assertExists(substr((string) $rubby->cover_url, strlen('https://answedding.com/media/')));

        $mua = Service::where('slug', 'ans-paket-make-up-pengantin-lengkap')->firstOrFail();
        $this->assertSame(6_000_000, (int) $mua->price);
        $this->assertSame('make-up', $mua->category->slug);
        $this->assertSame(4, $mua->media()->count());

        // Pastikan idempoten jika dijalankan ulang
        $this->artisan('ans:import-brochures')->assertExitCode(0);
        $this->assertSame(5, $vendor->services()->where('status', 'active')->count());
        $this->assertSame(9, $vendor->services()->where('status', 'inactive')->count());
        $this->assertSame(6, $vendor->packages()->where('status', 'active')->count());

        // Cek render publik & admin detail
        $this->get('/vendor/ans')
            ->assertOk()
            ->assertSee('Paket Make Up Pengantin Lengkap')
            ->assertSee('Catering Paket 1 — Menu Ayam')
            ->assertSee('Package Rubby — Promo Wedding')
            ->assertSee('Intimate Wedding 100 Pax')
            ->assertDontSee('Gorontalo')
            ->assertDontSee('Paket Hemat Bima');

        $this->get('/kategori/catering')
            ->assertOk()
            ->assertSee('Catering Paket 1 — Menu Ayam')
            ->assertSee('Catering Paket 2 Spesial — Menu Sapi Premium')
            ->assertSee('Paket Catering Wedding');

        $this->get('/paket/ans-package-rubby-promo')
            ->assertOk()
            ->assertSee('Package Rubby — Promo Wedding')
            ->assertSee('Dekorasi Pelaminan Eksklusif');

        $this->actingAs($admin)->get('/admin/vendors/' . $vendor->id)
            ->assertOk()
            ->assertSee('Layanan & Harga (5)')
            ->assertSee('Komponen Rincian Paket (9)')
            ->assertSee('Paket Pernikahan (6)')
            ->assertSee('Paket Diamond — All-In + Catering 1000 Pax')
            ->assertDontSee('Gorontalo');
    }
}
