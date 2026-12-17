<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Invitation;
use App\Models\InvitationOrder;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WeddingProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DigitalInvitationTest extends TestCase
{
    use RefreshDatabase;

    private function createMember(string $name = 'Aulia & Rizky', string $email = 'aulia@example.com'): User
    {
        $user = User::factory()->create(['full_name' => $name, 'email' => $email]);
        $user->roles()->attach(Role::firstOrCreate(['name' => 'customer'], ['description' => 'Customer']));

        return $user;
    }

    private function createPaidBooking(User $user): Booking
    {
        $profile = WeddingProfile::create([
            'user_id' => $user->id,
            'bride_name' => 'Aulia',
            'groom_name' => 'Rizky',
            'wedding_date' => now()->addMonths(4)->toDateString(),
        ]);

        return Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $user->id,
            'wedding_profile_id' => $profile->id,
            'vendor_id' => Vendor::factory()->create(['status' => 'active'])->id,
            'wedding_date' => $profile->wedding_date,
            'subtotal' => 20_000_000,
            'total_amount' => 20_000_000,
            'dp_amount' => 6_000_000,
            'paid_amount' => 6_000_000,
            'remaining_amount' => 14_000_000,
            'status' => 'confirmed',
            'payment_status' => 'partially_paid',
        ]);
    }

    public function test_member_can_customize_template_layout_soundtrack_photos_and_subdomain(): void
    {
        Storage::fake('public');
        $user = $this->createMember();

        $this->actingAs($user)->get('/undangan-saya')->assertOk()->assertSee('Undangan Digital');

        // Reserved subdomain ditolak
        $this->actingAs($user)->put('/undangan-saya', [
            'subdomain' => 'admin',
            'template_key' => 'classic-burgundy',
            'primary_feature' => 'invitation',
        ])->assertSessionHasErrors('subdomain');

        // Subdomain custom (wa_bu -> wa-bu), template, custom section order, soundtrack upload, personal photos
        $this->actingAs($user)->put('/undangan-saya', [
            'subdomain' => 'wa_bu',
            'template_key' => 'botanical-sage',
            'primary_feature' => 'invitation',
            'use_personal_photos' => '1',
            'is_published' => '1',
            'opening_title' => 'Walimatul Ursy',
            'bride_name' => 'Wati Putri',
            'bride_nickname' => 'Wa',
            'groom_name' => 'Budi Santoso',
            'groom_nickname' => 'Bu',
            'event_date' => now()->addMonths(3)->toDateString(),
            'akad_venue' => 'Masjid Istiqlal',
            'resepsi_venue' => 'Balai Kartini',
            'soundtrack_enabled' => '1',
            'soundtrack_preset' => 'custom',
            'soundtrack_title' => 'Lagu Spesial Kami',
            'soundtrack_file' => UploadedFile::fake()->create('music.mp3', 200, 'audio/mpeg'),
            'cover_photo' => UploadedFile::fake()->image('cover.jpg', 1200, 800),
            'theme_config' => [
                'primary_color' => '#264638',
                'accent_color' => '#9E7D4B',
                'font_pair' => 'cormorant',
                'hero_style' => 'split',
            ],
            'layout_sections' => [
                ['key' => 'hero', 'enabled' => '1'],
                ['key' => 'events', 'enabled' => '1'],
                ['key' => 'gallery', 'enabled' => '1'],
                ['key' => 'rsvp', 'enabled' => '1'],
                ['key' => 'quote', 'enabled' => '0'],
            ],
        ])->assertRedirect('/undangan-saya');

        $invitation = $user->invitation()->firstOrFail();
        $this->assertSame('wa-bu', $invitation->subdomain);
        $this->assertSame('botanical-sage', $invitation->template_key);
        $this->assertTrue($invitation->soundtrack_enabled);
        $this->assertTrue($invitation->use_personal_photos);
        $this->assertStringStartsWith('/storage/invitations/audio/', $invitation->soundtrack_url);
        $this->assertStringStartsWith('/storage/invitations/photos/', $invitation->cover_photo_url);

        $orderedKeys = collect($invitation->orderedSections())->pluck('key')->take(4)->all();
        $this->assertSame(['hero', 'events', 'gallery', 'rsvp'], $orderedKeys);

        // Upload foto ke galeri album
        $this->actingAs($user)->post('/undangan-saya/galeri', [
            'photos' => [UploadedFile::fake()->image('galeri1.jpg', 800, 600)],
            'category' => 'prewedding',
        ])->assertRedirect('/undangan-saya#galeri');

        $this->assertSame(1, $user->albums()->firstOrFail()->media()->count());
    }

    public function test_access_modes_free_client_only_and_paid_control_public_subdomain(): void
    {
        $user = $this->createMember();
        $this->actingAs($user)->get('/undangan-saya')->assertOk();
        $this->actingAs($user)->put('/undangan-saya', [
            'subdomain' => 'my',
            'template_key' => 'minimalist-ivory',
            'primary_feature' => 'invitation',
            'is_published' => '1',
        ])->assertRedirect('/undangan-saya');

        // 1. Mode client_only (default): member belum bayar -> publik terkunci (403), preview pemilik (200)
        Setting::put(['invitation_billing_mode' => 'client_only']);
        $this->actingAs($user)->get('/undangan-saya/preview')->assertOk();

        auth()->logout();
        $this->get('/u/my')->assertForbidden();
        $this->get('http://my.answedding.com/')->assertForbidden();

        // 2. Mode free: member mana pun otomatis bisa publikasi subdomain
        Setting::put(['invitation_billing_mode' => 'free']);
        $this->get('/u/my')->assertOk()->assertSee('Buka Undangan');
        $this->get('http://my.answedding.com/')->assertOk()->assertSee('Buka Undangan');

        // 3. Mode client_only setelah menjadi client (melakukan pembayaran booking)
        Setting::put(['invitation_billing_mode' => 'client_only']);
        $this->createPaidBooking($user);
        $this->get('http://my.answedding.com/')->assertOk();
    }

    public function test_paid_addon_via_midtrans_unlocks_invitation_subdomain(): void
    {
        config(['services.midtrans.server_key' => 'SB-Mid-server-TEST', 'services.midtrans.is_production' => false]);
        Http::fake(['app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
            'token' => 'snap-inv',
            'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v4/redirection/snap-inv',
        ], 201)]);

        Setting::put([
            'invitation_billing_mode' => 'paid',
            'invitation_price' => '149000',
            'invitation_free_for_booking_client' => '1',
        ]);

        $user = $this->createMember();
        $this->actingAs($user)->get('/undangan-saya')->assertOk();
        $this->actingAs($user)->put('/undangan-saya', [
            'subdomain' => 'dina-rafi',
            'template_key' => 'javanese-royal',
            'primary_feature' => 'invitation',
            'is_published' => '1',
        ])->assertRedirect('/undangan-saya');

        $this->actingAs($user)->post('/undangan-saya/bayar')
            ->assertRedirect('https://app.sandbox.midtrans.com/snap/v4/redirection/snap-inv');

        $order = InvitationOrder::where('user_id', $user->id)->firstOrFail();
        $this->assertStringStartsWith('ANS-INV-', $order->order_number);
        $this->assertSame(149000, (int) $order->amount);

        auth()->logout();
        $this->get('http://dina-rafi.answedding.com/')->assertForbidden();

        // Simulasikan callback Midtrans via gateway (/api/webhooks/midtrans/callback)
        $gross = '149000.00';
        $payload = [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => $gross,
            'transaction_status' => 'settlement',
            'transaction_id' => 'trx-inv-01',
            'payment_type' => 'qris',
            'signature_key' => hash('sha512', $order->order_number . '200' . $gross . 'SB-Mid-server-TEST'),
        ];

        $this->postJson('/api/webhooks/midtrans/callback', $payload)->assertOk();
        $this->assertSame('paid', $order->fresh()->status);

        // Sekarang subdomain aktif 200!
        $this->get('http://dina-rafi.answedding.com/')->assertOk();
    }

    public function test_use_personal_photos_toggle_controls_photo_visibility_and_rsvp_works(): void
    {
        Storage::fake('public');
        Setting::put(['invitation_billing_mode' => 'free']);
        $user = $this->createMember();

        $this->actingAs($user)->put('/undangan-saya', [
            'subdomain' => 'syari-couple',
            'template_key' => 'classic-burgundy',
            'primary_feature' => 'invitation',
            'use_personal_photos' => '0',
            'cover_photo' => UploadedFile::fake()->image('cover.jpg', 800, 600),
        ])->assertRedirect('/undangan-saya');

        $this->actingAs($user)->post('/undangan-saya/galeri', [
            'photos' => [UploadedFile::fake()->image('album.jpg', 800, 600)],
        ]);

        $invitation = $user->invitation()->firstOrFail();
        auth()->logout();

        // Foto pribadi disembunyikan pada mode tanpa foto
        $this->get('http://syari-couple.answedding.com/?to=Tamu+VIP')
            ->assertOk()
            ->assertSee('Tamu VIP')
            ->assertDontSee($invitation->cover_photo_url, false);

        $this->get('http://syari-couple.answedding.com/galeri')
            ->assertOk()
            ->assertSee('menonaktifkan tampilan foto pribadi');

        // Tamu kirim RSVP melalui subdomain
        $this->post('http://syari-couple.answedding.com/rsvp', [
            'guest_name' => 'Hendra Wijaya',
            'attendance' => 'hadir',
            'guest_count' => 2,
            'message' => 'Barakallahu lakuma!',
        ])->assertRedirect();

        $this->get('http://syari-couple.answedding.com/')
            ->assertOk()
            ->assertSee('Hendra Wijaya')
            ->assertSee('Barakallahu lakuma!');
    }

    public function test_admin_can_configure_invitation_settings_and_grant_manual_access(): void
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::firstOrCreate(['name' => 'admin'], ['description' => 'Admin']));

        $this->actingAs($admin)->put('/admin/settings/general', [
            'site_name' => 'Ans Wedding',
            'invitation_billing_mode' => 'paid',
            'invitation_price' => '199000',
            'invitation_free_for_booking_client' => '1',
        ])->assertRedirect('/admin/settings/general');

        $this->assertSame('paid', Setting::value('invitation_billing_mode'));
        $this->assertSame('199000', Setting::value('invitation_price'));

        $client = $this->createMember('Pasangan VIP', 'vip@example.com');
        $this->actingAs($client)->get('/undangan-saya')->assertOk();
        $subdomain = $client->invitation()->firstOrFail()->subdomain;

        // Belum bayar -> terkunci
        $this->actingAs($client)->get('/u/' . $subdomain)->assertOk(); // pemilik ok
        auth()->logout();
        $this->get('/u/' . $subdomain)->assertForbidden();

        // Admin aktifkan manual
        $this->actingAs($admin)->patch('/admin/clients/' . $client->id . '/invitation-access')->assertRedirect();
        auth()->logout();
        $this->get('/u/' . $subdomain)->assertOk();
    }

    public static function layoutTemplates(): array
    {
        return [
            'noir' => ['noir-cinematic', 'nx-cover'],
            'editorial' => ['editorial-vogue', 'ed-cover'],
            'arch' => ['garden-arch', 'ar-cover'],
            'scrapbook' => ['boho-scrapbook', 'sb-cover'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('layoutTemplates')]
    public function test_each_new_template_renders_its_own_layout_publicly(string $templateKey, string $coverClass): void
    {
        Storage::fake('public');
        Setting::put(['invitation_billing_mode' => 'free']);
        $user = $this->createMember();

        $this->actingAs($user)->put('/undangan-saya', [
            'subdomain' => 'layout-test',
            'template_key' => $templateKey,
            'primary_feature' => 'invitation',
            'use_personal_photos' => '1',
            'is_published' => '1',
            'bride_nickname' => 'Aulia',
            'groom_nickname' => 'Rizky',
            'event_date' => now()->addMonths(2)->toDateString(),
            'love_story' => 'Bertemu di kampus.',
            'gift_bank_name' => 'BCA',
            'gift_account_number' => '1234567890',
        ])->assertRedirect('/undangan-saya');

        $this->actingAs($user)->post('/undangan-saya/galeri', [
            'photos' => [UploadedFile::fake()->image('album.jpg', 800, 600)],
        ]);
        auth()->logout();

        $this->post('/u/layout-test/rsvp', [
            'guest_name' => 'Hendra Wijaya',
            'attendance' => 'hadir',
            'guest_count' => 2,
            'message' => 'Barakallahu lakuma!',
        ])->assertRedirect();

        $this->get('/u/layout-test?to=Tamu+VIP')
            ->assertOk()
            ->assertSee($coverClass, false)
            ->assertSee('Buka Undangan')
            ->assertSee('Tamu VIP')
            ->assertSee('id="inv-countdown"', false)
            ->assertSee('1234567890')
            ->assertSee('Hendra Wijaya')
            ->assertSee('Barakallahu lakuma!');

        $this->get('/u/layout-test/galeri')->assertOk()->assertDontSee('Buka Undangan');
    }

    public function test_studio_preview_applies_template_from_query_without_saving(): void
    {
        $user = $this->createMember();
        $this->actingAs($user)->get('/undangan-saya')->assertOk()->assertSee('Pratinjau undangan di ponsel');

        $this->actingAs($user)->get('/undangan-saya/preview?embed=1&template=noir-cinematic&primary=%23ff0000&font=plus-jakarta')
            ->assertOk()
            ->assertSee('nx-cover', false)
            ->assertSee('--inv-primary: #ff0000', false)
            ->assertDontSee('Mode Preview Pemilik');

        // Query yang tidak valid diabaikan dan tidak ada yang tersimpan
        $this->actingAs($user)->get('/undangan-saya/preview?template=tidak-ada&primary=red')
            ->assertOk()
            ->assertSee('Mode Preview Pemilik');

        $this->assertSame('classic-burgundy', $user->invitation()->firstOrFail()->template_key);
    }

    public function test_youtube_link_can_be_used_as_soundtrack(): void
    {
        foreach ([
            'https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=10s',
            'https://youtu.be/dQw4w9WgXcQ?si=abc',
            'https://youtube.com/shorts/dQw4w9WgXcQ',
            'https://music.youtube.com/watch?v=dQw4w9WgXcQ&list=RD',
            'https://m.youtube.com/watch?feature=share&v=dQw4w9WgXcQ',
        ] as $url) {
            $this->assertSame('dQw4w9WgXcQ', \App\Support\InvitationTemplates::youtubeId($url), $url);
        }
        $this->assertNull(\App\Support\InvitationTemplates::youtubeId('https://example.com/lagu.mp3'));

        Setting::put(['invitation_billing_mode' => 'free']);
        $user = $this->createMember();
        $this->actingAs($user)->put('/undangan-saya', [
            'subdomain' => 'musik-yt',
            'template_key' => 'classic-burgundy',
            'primary_feature' => 'invitation',
            'is_published' => '1',
            'soundtrack_enabled' => '1',
            'soundtrack_preset' => 'custom',
            'soundtrack_url' => 'https://youtu.be/dQw4w9WgXcQ',
        ])->assertRedirect('/undangan-saya');
        auth()->logout();

        $this->get('/u/musik-yt')
            ->assertOk()
            ->assertSee('data-video="dQw4w9WgXcQ"', false)
            ->assertSee('youtube.com/iframe_api', false)
            ->assertDontSee('id="inv-audio"', false);
    }

    public function test_public_showcase_follows_admin_billing_mode_and_is_in_main_menu(): void
    {
        Setting::put(['invitation_billing_mode' => 'free']);
        $this->get('/')->assertOk()
            ->assertSee('/undangan', false)
            ->assertSee('Gratis untuk semua member');
        $this->get('/undangan')->assertOk()
            ->assertSee('Gratis untuk semua member')
            ->assertSee('Midnight Noir Cinematic')
            ->assertSee('Daftar Gratis &amp; Buat Undangan', false);

        Setting::put(['invitation_billing_mode' => 'client_only']);
        $this->get('/undangan')->assertOk()
            ->assertSee('Gratis untuk klien Ans Wedding')
            ->assertDontSee('Gratis untuk semua member');

        $this->get('/undangan/demo/garden-arch')->assertOk()->assertSee('ar-cover', false)->assertSee('Nadia');
        $this->get('/undangan/demo/tidak-ada')->assertNotFound();
        $this->get('/undangan-digital')->assertRedirect('/undangan');
        $this->get('/undangan-digital/demo/garden-arch')->assertRedirect('/undangan/demo/garden-arch');
        $this->assertSame(0, Invitation::count());
    }

    public function test_pro_kala_templates_need_pro_or_one_package_even_in_free_mode(): void
    {
        Storage::fake('public');
        Setting::put(['invitation_billing_mode' => 'free']);
        $user = $this->createMember();
        $payload = [
            'subdomain' => 'kala-test',
            'template_key' => 'kala-senja-pesisir',
            'primary_feature' => 'invitation',
            'is_published' => '1',
            'use_personal_photos' => '1',
            'bride_nickname' => 'Aulia',
            'groom_nickname' => 'Rizky',
            'event_date' => now()->addMonths(2)->toDateString(),
            'akad_time' => '08.00 WIB',
            'akad_venue' => 'Masjid Raya',
            'akad_address' => 'Jl. Merdeka No. 5, Cirebon',
            'gift_bank_name' => 'BCA',
            'gift_account_number' => '1234567890',
        ];

        $this->actingAs($user)->get('/undangan-saya')->assertOk()->assertSee('Template Pro')->assertSee('PRO 🔒');
        $this->actingAs($user)->put('/undangan-saya', $payload)->assertSessionHasErrors('template_key');
        $this->assertNotSame('kala-senja-pesisir', Invitation::where('user_id', $user->id)->value('template_key'));

        // Pratinjau tetap boleh dicoba tanpa Pro
        $this->actingAs($user)->get('/undangan-saya/preview?template=kala-senja-pesisir&embed=1')->assertOk()->assertSee('kala.css', false);

        // Setelah memesan 1 paket (bayar DP), template Pro bisa disimpan
        $this->createPaidBooking($user);
        $this->actingAs($user)->put('/undangan-saya', $payload)->assertSessionHasNoErrors()->assertRedirect('/undangan-saya');
        auth()->logout();

        $this->post('/u/kala-test/rsvp', ['guest_name' => 'Hendra Wijaya', 'attendance' => 'hadir', 'guest_count' => 2, 'message' => 'Barakallah!'])->assertRedirect();
        $this->get('/u/kala-test?to=Tamu+VIP')->assertOk()
            ->assertSee('id="inv-cover"', false)
            ->assertSee('id="inv-countdown"', false)
            ->assertSee('Tamu VIP')
            ->assertSee('Rizky')
            ->assertSee('Masjid Raya')
            ->assertSee('CIREBON')
            ->assertSee('1234567890')
            ->assertSee('Hendra Wijaya')
            ->assertDontSee('Kirana')       // nama fiktif dari desain asli
            ->assertDontSee('Uluwatu');
        $this->get('/u/kala-test/galeri')->assertOk()->assertDontSee('Buka Undangan');
    }

    public function test_every_kala_template_demo_renders(): void
    {
        $keys = collect(\App\Support\InvitationTemplates::TEMPLATES)->filter(fn ($t) => ($t['tier'] ?? null) === 'pro')->keys();
        $this->assertCount(50, $keys);

        foreach ($keys as $key) {
            $this->get('/undangan/demo/' . $key)->assertOk()
                ->assertSee('id="inv-cover"', false)
                ->assertSee('id="inv-countdown"', false)
                ->assertSee('name="guest_name"', false)
                ->assertSee('Nadia');
        }

        $this->get('/undangan')->assertOk()->assertSee('Koleksi Pro');
    }

    public function test_guest_gets_qr_pass_and_owner_scans_attendance(): void
    {
        Setting::put(['invitation_billing_mode' => 'free']);
        $owner = $this->createMember();
        $this->actingAs($owner)->put('/undangan-saya', [
            'subdomain' => 'qr-test',
            'template_key' => 'classic-burgundy',
            'primary_feature' => 'invitation',
            'is_published' => '1',
            'bride_nickname' => 'Aulia',
            'groom_nickname' => 'Rizky',
        ])->assertRedirect('/undangan-saya');
        $this->actingAs($owner)->get('/undangan-saya')->assertSee('Scan Kehadiran Tamu');
        // Pemilik bisa mencoba tampilan QR lewat link bernama, tapi tidak lewat nama di sesi
        $this->actingAs($owner)->get('/u/qr-test?to=Coba+Pemilik')->assertOk()->assertSee('id="inv-qr"', false);
        \App\Models\InvitationGuest::query()->delete();
        auth()->logout();

        // Tamu dengan link bernama mendapat QR; link yang sama tidak membuat tamu ganda
        $this->get('/u/qr-test?to=Budi+Santoso')->assertOk()->assertSee('QR Masuk')->assertSee('id="inv-qr"', false);
        $this->get('/u/qr-test?to=Budi+Santoso')->assertOk();
        $this->assertSame(1, \App\Models\InvitationGuest::count());
        $guest = \App\Models\InvitationGuest::first();
        $this->assertMatchesRegularExpression('/^AW-[2-9A-HJ-NP-Z]{8}$/', $guest->code);

        // Tamu tanpa nama diminta mengisi nama dulu; setelah RSVP, QR muncul untuk namanya
        $this->get('/u/qr-test')->assertOk()->assertDontSee('id="inv-qr"', false)->assertSee('QR Masuk')->assertSee('Tampilkan QR Saya');
        $this->post('/u/qr-test/rsvp', ['guest_name' => 'Sari', 'attendance' => 'hadir', 'guest_count' => 1]);
        $this->get('/u/qr-test')->assertOk()->assertSee('id="inv-qr"', false)->assertSee('Sari');

        // Pemilik memindai: hadir, lalu scan ulang terdeteksi sudah hadir, kode asing ditolak
        $this->actingAs($owner)->get('/undangan-saya/kehadiran')->assertOk()->assertSee('Budi Santoso')->assertSee($guest->code);
        $this->actingAs($owner)->postJson('/undangan-saya/kehadiran/scan', ['code' => strtolower($guest->code) . "\n"])
            ->assertOk()->assertJson(['status' => 'ok', 'name' => 'Budi Santoso', 'present' => 1]);
        $this->assertNotNull($guest->fresh()->checked_in_at);
        $this->actingAs($owner)->postJson('/undangan-saya/kehadiran/scan', ['code' => 'https://x.test/?c=' . $guest->code])
            ->assertOk()->assertJson(['status' => 'duplicate']);
        $this->actingAs($owner)->postJson('/undangan-saya/kehadiran/scan', ['code' => 'AW-ZZZZZZZZ'])
            ->assertNotFound()->assertJson(['status' => 'not_found']);

        // Pengguna lain tidak bisa mencatat tamu undangan ini
        $other = $this->createMember('Lain', 'lain@example.com');
        $this->actingAs($other)->postJson('/undangan-saya/kehadiran/scan', ['code' => $guest->code])->assertNotFound();
    }
}
