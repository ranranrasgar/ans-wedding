<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\AlbumMedia;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Invitation;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\PortfolioMedia;
use App\Models\Role;
use App\Models\Service;
use App\Models\ServiceMedia;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WeddingProfile;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CloudflareR2StorageTest extends TestCase
{
    use RefreshDatabase;

    private FilesystemAdapter $publicDisk;

    private FilesystemAdapter $r2Disk;

    private function enableFakeR2Disk(): void
    {
        /** @var FilesystemAdapter $publicDisk */
        $publicDisk = Storage::fake('public');
        /** @var FilesystemAdapter $r2Disk */
        $r2Disk = Storage::fake('r2');

        $this->publicDisk = $publicDisk;
        $this->r2Disk = $r2Disk;

        Config::set('filesystems.media_disk', 'r2');
        Config::set('filesystems.disks.r2.key', 'test-r2-key');
        Config::set('filesystems.disks.r2.secret', 'test-r2-secret');
        Config::set('filesystems.disks.r2.bucket', 'ans-wedding-media');
        Config::set('filesystems.disks.r2.endpoint', 'https://example-account.r2.cloudflarestorage.com');
        Config::set('filesystems.disks.r2.url', 'https://pub-test123.r2.dev');
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::firstOrCreate(['name' => 'admin'], ['description' => 'Admin']));

        return $admin;
    }

    private function createPaidCustomer(): User
    {
        $user = User::factory()->create(['full_name' => 'Nadia & Putra']);
        $user->roles()->attach(Role::firstOrCreate(['name' => 'customer'], ['description' => 'Customer']));

        $profile = WeddingProfile::create([
            'user_id' => $user->id,
            'bride_name' => 'Nadia',
            'groom_name' => 'Putra',
            'wedding_date' => now()->addMonths(3)->toDateString(),
        ]);

        Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $user->id,
            'wedding_profile_id' => $profile->id,
            'vendor_id' => Vendor::factory()->create(['status' => 'active'])->id,
            'wedding_date' => $profile->wedding_date,
            'subtotal' => 15_000_000,
            'total_amount' => 15_000_000,
            'dp_amount' => 4_500_000,
            'paid_amount' => 4_500_000,
            'remaining_amount' => 10_500_000,
            'status' => 'confirmed',
            'payment_status' => 'partially_paid',
        ]);

        return $user;
    }

    public function test_vendor_uploads_go_to_r2_clean_up_old_files_and_render_in_pdf(): void
    {
        $this->enableFakeR2Disk();
        Storage::disk('public')->put('vendors/logos/legacy-logo.jpg', 'legacy');
        Storage::disk('r2')->put('vendors/covers/old-r2-cover.jpg', 'old-cover');

        $admin = $this->createAdmin();
        $vendor = Vendor::factory()->create([
            'name' => 'Mahligai R2 Couture',
            'city' => 'Bandung',
            'logo_url' => '/storage/vendors/logos/legacy-logo.jpg',
            'cover_url' => 'https://pub-test123.r2.dev/vendors/covers/old-r2-cover.jpg',
        ]);

        $this->actingAs($admin)->put('/admin/vendors/' . $vendor->id, [
            'name' => 'Mahligai R2 Couture',
            'city' => 'Bandung',
            'verification_status' => 'verified',
            'status' => 'active',
            'logo' => UploadedFile::fake()->image('logo.png', 1000, 1000),
            'cover' => UploadedFile::fake()->image('cover.jpg', 2000, 1200),
        ])->assertRedirect('/admin/vendors/' . $vendor->id);

        $vendor->refresh();
        $this->assertStringStartsWith('https://pub-test123.r2.dev/vendors/logos/', $vendor->logo_url);
        $this->assertStringStartsWith('https://pub-test123.r2.dev/vendors/covers/', $vendor->cover_url);

        $this->publicDisk->assertMissing('vendors/logos/legacy-logo.jpg');
        $this->r2Disk->assertMissing('vendors/covers/old-r2-cover.jpg');

        $logoRel = substr($vendor->logo_url, strlen('https://pub-test123.r2.dev/'));
        $coverRel = substr($vendor->cover_url, strlen('https://pub-test123.r2.dev/'));
        $this->r2Disk->assertExists($logoRel);
        $this->r2Disk->assertExists($coverRel);

        $pdfResp = $this->actingAs($admin)->get('/admin/vendors/' . $vendor->id . '/pdf');
        $pdfResp->assertOk();
        $pdfResp->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdfResp->getContent());
    }

    public function test_invitation_audio_photo_and_video_gallery_upload_to_r2_and_render_cleanly(): void
    {
        $this->enableFakeR2Disk();
        $user = $this->createPaidCustomer();

        $this->actingAs($user)->put('/undangan-saya', [
            'subdomain' => 'nadia-putra',
            'template_key' => 'classic-burgundy',
            'primary_feature' => 'invitation',
            'opening_title' => 'The Wedding Of',
            'bride_name' => 'Nadia Putri',
            'groom_name' => 'Putra Pratama',
            'use_personal_photos' => '1',
            'soundtrack_enabled' => '1',
            'soundtrack_preset' => 'custom',
            'soundtrack_file' => UploadedFile::fake()->create('akad-song.mp3', 1200, 'audio/mpeg'),
            'cover_photo' => UploadedFile::fake()->image('hero.jpg', 1800, 1200),
        ])->assertRedirect('/undangan-saya');

        $invitation = Invitation::where('user_id', $user->id)->firstOrFail();
        $this->assertStringStartsWith('https://pub-test123.r2.dev/invitations/audio/', $invitation->soundtrack_url);
        $this->assertStringStartsWith('https://pub-test123.r2.dev/invitations/photos/', $invitation->cover_photo_url);

        $audioRel = substr($invitation->soundtrack_url, strlen('https://pub-test123.r2.dev/'));
        $this->r2Disk->assertExists($audioRel);

        // Upload foto + video ke galeri album
        $this->actingAs($user)->post('/undangan-saya/galeri', [
            'category' => 'prewedding',
            'photos' => [
                UploadedFile::fake()->image('prewed.jpg', 1400, 900),
                UploadedFile::fake()->create('teaser.mp4', 2048, 'video/mp4'),
            ],
        ])->assertRedirect('/undangan-saya#galeri');

        $album = Album::where('user_id', $user->id)->with('media')->firstOrFail();
        $this->assertCount(2, $album->media);

        $videoMedia = $album->media->first(fn (AlbumMedia $m) => $m->isVideo());
        $photoMedia = $album->media->first(fn (AlbumMedia $m) => ! $m->isVideo());
        $this->assertNotNull($videoMedia);
        $this->assertNotNull($photoMedia);
        $this->assertSame($photoMedia->url, $album->cover_url);
        $this->assertStringStartsWith('https://pub-test123.r2.dev/albums/media/', $videoMedia->url);

        $videoRel = substr($videoMedia->url, strlen('https://pub-test123.r2.dev/'));
        $this->r2Disk->assertExists($videoRel);

        $this->actingAs($user)->get('/u/nadia-putra')
            ->assertOk()
            ->assertSee('<video src="' . $videoMedia->url . '"', false)
            ->assertSee($invitation->soundtrack_url, false);

        // Hapus video dari galeri -> ikut terhapus di R2
        $this->actingAs($user)->delete('/undangan-saya/galeri/' . $videoMedia->id)
            ->assertRedirect('/undangan-saya#galeri');
        $this->r2Disk->assertMissing($videoRel);
    }

    public function test_artisan_command_migrates_local_media_to_r2_and_updates_database(): void
    {
        $this->enableFakeR2Disk();

        Storage::disk('public')->put('vendors/logos/local-v.jpg', 'img-bytes');
        Storage::disk('public')->put('invitations/audio/local-song.mp3', 'audio-bytes');

        $vendor = Vendor::factory()->create([
            'logo_url' => '/storage/vendors/logos/local-v.jpg',
        ]);

        $user = $this->createPaidCustomer();
        $invitation = Invitation::create([
            'user_id' => $user->id,
            'subdomain' => 'migrasi-r2',
            'template_key' => 'classic-burgundy',
            'layout_sections' => \App\Support\InvitationTemplates::DEFAULT_SECTIONS,
            'bride_name' => 'Rina',
            'groom_name' => 'Budi',
            'soundtrack_url' => '/storage/invitations/audio/local-song.mp3',
        ]);

        $this->artisan('media:migrate-to-r2 --delete-local')
            ->assertSuccessful();

        $vendor->refresh();
        $invitation->refresh();

        $this->assertSame('https://pub-test123.r2.dev/vendors/logos/local-v.jpg', $vendor->logo_url);
        $this->assertSame('https://pub-test123.r2.dev/invitations/audio/local-song.mp3', $invitation->soundtrack_url);
        $this->r2Disk->assertExists('vendors/logos/local-v.jpg');
        $this->r2Disk->assertExists('invitations/audio/local-song.mp3');
        $this->publicDisk->assertMissing('vendors/logos/local-v.jpg');
        $this->publicDisk->assertMissing('invitations/audio/local-song.mp3');
    }

    public function test_include_remote_syncs_seeded_external_images_once_and_reference_safe_cleanup_deletes_on_edit_and_delete(): void
    {
        $this->enableFakeR2Disk();

        // Buat fake JPEG bytes valid agar GD optimizer dapat memprosesnya.
        $img = imagecreatetruecolor(800, 600);
        ob_start();
        imagejpeg($img, null, 85);
        $jpegBytes = ob_get_clean();

        $unsplashUrl1 = 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=800&q=80';
        $unsplashUrl2 = 'https://images.unsplash.com/photo-1555244162-803834f70033?w=800&q=80';

        Http::fake([
            'images.unsplash.com/*' => Http::response($jpegBytes, 200, ['Content-Type' => 'image/jpeg']),
        ]);

        $cat = Category::create(['name' => 'Catering', 'slug' => 'catering']);
        $vendorOwner = User::factory()->create();
        $vendorOwner->roles()->attach(Role::firstOrCreate(['name' => 'vendor'], ['description' => 'Vendor']));
        $vendor = Vendor::factory()->create([
            'owner_user_id' => $vendorOwner->id,
            'cover_url' => $unsplashUrl1,
        ]);

        $service1 = Service::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $cat->id,
            'name' => 'Catering Royal',
            'status' => 'active',
        ]);
        ServiceMedia::create([
            'service_id' => $service1->id,
            'media_type' => 'image',
            'url' => $unsplashUrl2,
            'sort_order' => 1,
        ]);

        $package1 = Package::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $cat->id,
            'cover_url' => $unsplashUrl1, // berbagi URL seeded yang sama dengan vendor
        ]);

        $portfolio = Portfolio::factory()->create([
            'vendor_id' => $vendor->id,
            'cover_url' => $unsplashUrl2,
        ]);
        PortfolioMedia::create([
            'portfolio_id' => $portfolio->id,
            'media_type' => 'image',
            'url' => $unsplashUrl2,
            'sort_order' => 1,
        ]);

        $this->artisan('media:migrate-to-r2 --include-remote')
            ->assertSuccessful();

        $vendor->refresh();
        $package1->refresh();
        $portfolio->refresh();
        $serviceMedia = $service1->media()->firstOrFail();

        $expected1 = 'https://pub-test123.r2.dev/seeded/' . sha1($unsplashUrl1) . '.jpg';
        $expected2 = 'https://pub-test123.r2.dev/seeded/' . sha1($unsplashUrl2) . '.jpg';
        $rel1 = 'seeded/' . sha1($unsplashUrl1) . '.jpg';
        $rel2 = 'seeded/' . sha1($unsplashUrl2) . '.jpg';

        $this->assertSame($expected1, $vendor->cover_url);
        $this->assertSame($expected1, $package1->cover_url);
        $this->assertSame($expected2, $serviceMedia->url);
        $this->assertSame($expected2, $portfolio->cover_url);
        $this->r2Disk->assertExists($rel1);
        $this->r2Disk->assertExists($rel2);

        // 1) Hapus paket 1 -> file seeded #1 TIDAK boleh terhapus karena $vendor masih memakainya
        $this->actingAs($vendorOwner)->delete('/mitra/paket/' . $package1->id)
            ->assertRedirect('/mitra/paket');
        $this->r2Disk->assertExists($rel1);

        // 2) Edit layanan (ganti foto baru), lalu hapus layanan -> foto baru ikut terhapus dari R2 tanpa jadi sampah
        $this->actingAs($vendorOwner)->put('/mitra/layanan/' . $service1->id, [
            'category_id' => $cat->id,
            'name' => 'Catering Royal Edit',
            'price' => 150000,
            'price_type' => 'fixed',
            'status' => 'active',
            'photo' => UploadedFile::fake()->image('custom-catering.jpg', 1200, 900),
        ])->assertRedirect('/mitra/layanan');

        $customUrl = $service1->fresh()->media()->firstOrFail()->url;
        $customRel = substr($customUrl, strlen('https://pub-test123.r2.dev/'));
        $this->r2Disk->assertExists($customRel);
        // Seeded #2 tetap aman karena portfolio masih memakainya
        $this->r2Disk->assertExists($rel2);

        $this->actingAs($vendorOwner)->delete('/mitra/layanan/' . $service1->id)
            ->assertRedirect('/mitra/layanan');
        $this->r2Disk->assertMissing($customRel);

        // 3) Admin hapus vendor -> seluruh media tersisa milik vendor ($rel1 logo/cover & $rel2 portfolio) ikut bersih dari R2!
        $admin = $this->createAdmin();
        $this->actingAs($admin)->delete('/admin/vendors/' . $vendor->id)
            ->assertRedirect('/admin/vendors');

        $this->r2Disk->assertMissing($rel1);
        $this->r2Disk->assertMissing($rel2);
    }

    public function test_removing_media_explicitly_via_edit_form_deletes_r2_object(): void
    {
        $this->enableFakeR2Disk();
        Storage::disk('r2')->put('vendors/logos/to-remove.jpg', 'old-logo');
        Storage::disk('r2')->put('categories/cat-old.jpg', 'old-cat');

        $admin = $this->createAdmin();
        $vendor = Vendor::factory()->create([
            'name' => 'Vendor Hapus Logo',
            'city' => 'Solo',
            'logo_url' => 'https://pub-test123.r2.dev/vendors/logos/to-remove.jpg',
        ]);
        $cat = Category::create([
            'name' => 'MC',
            'slug' => 'mc-test',
            'image_url' => 'https://pub-test123.r2.dev/categories/cat-old.jpg',
            'status' => 'active',
        ]);

        $this->actingAs($admin)->put('/admin/vendors/' . $vendor->id, [
            'name' => 'Vendor Hapus Logo',
            'city' => 'Solo',
            'verification_status' => 'verified',
            'status' => 'active',
            'remove_logo' => '1',
        ])->assertRedirect('/admin/vendors/' . $vendor->id);

        $this->assertNull($vendor->fresh()->logo_url);
        $this->r2Disk->assertMissing('vendors/logos/to-remove.jpg');

        $this->actingAs($admin)->put('/admin/categories/' . $cat->id, [
            'name' => 'MC',
            'status' => 'active',
            'remove_image' => '1',
        ])->assertRedirect('/admin/categories');

        $this->assertNull($cat->fresh()->image_url);
        $this->r2Disk->assertMissing('categories/cat-old.jpg');
    }
}
