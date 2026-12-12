<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\AlbumMedia;
use App\Models\Booking;
use App\Models\Invitation;
use App\Models\Role;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WeddingProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CloudflareR2StorageTest extends TestCase
{
    use RefreshDatabase;

    private function enableFakeR2Disk(): void
    {
        Storage::fake('public');
        Storage::fake('r2');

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

        Storage::disk('public')->assertMissing('vendors/logos/legacy-logo.jpg');
        Storage::disk('r2')->assertMissing('vendors/covers/old-r2-cover.jpg');

        $logoRel = substr($vendor->logo_url, strlen('https://pub-test123.r2.dev/'));
        $coverRel = substr($vendor->cover_url, strlen('https://pub-test123.r2.dev/'));
        Storage::disk('r2')->assertExists($logoRel);
        Storage::disk('r2')->assertExists($coverRel);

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
        Storage::disk('r2')->assertExists($audioRel);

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
        Storage::disk('r2')->assertExists($videoRel);

        $this->actingAs($user)->get('/u/nadia-putra')
            ->assertOk()
            ->assertSee('<video src="' . $videoMedia->url . '"', false)
            ->assertSee($invitation->soundtrack_url, false);

        // Hapus video dari galeri -> ikut terhapus di R2
        $this->actingAs($user)->delete('/undangan-saya/galeri/' . $videoMedia->id)
            ->assertRedirect('/undangan-saya#galeri');
        Storage::disk('r2')->assertMissing($videoRel);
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
        Storage::disk('r2')->assertExists('vendors/logos/local-v.jpg');
        Storage::disk('r2')->assertExists('invitations/audio/local-song.mp3');
        Storage::disk('public')->assertMissing('vendors/logos/local-v.jpg');
        Storage::disk('public')->assertMissing('invitations/audio/local-song.mp3');
    }
}
