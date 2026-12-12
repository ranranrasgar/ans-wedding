<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminStaticContentTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $roleName): User
    {
        $user = User::factory()->create();
        $role = Role::firstOrCreate(['name' => $roleName], ['description' => ucfirst($roleName)]);
        $user->roles()->attach($role);

        return $user;
    }

    public function test_admin_can_view_static_content_settings_page(): void
    {
        $admin = $this->createUserWithRole('admin');

        $this->actingAs($admin)->get('/admin/settings/content')
            ->assertOk()
            ->assertSee('Konten & Halaman Statis')
            ->assertSee('Foto Hero Beranda')
            ->assertSee('Logo Header')
            ->assertSee('Syarat, Privasi & Footer');
    }

    public function test_non_admin_and_guest_cannot_access_static_content_settings(): void
    {
        $this->get('/admin/settings/content')->assertRedirect('/login');
        $this->put('/admin/settings/content', ['home_hero_title' => 'Hack'])->assertRedirect('/login');

        $customer = $this->createUserWithRole('customer');
        $this->actingAs($customer)->get('/admin/settings/content')->assertForbidden();
        $this->actingAs($customer)->put('/admin/settings/content', ['home_hero_title' => 'Hack'])->assertForbidden();

        $vendor = $this->createUserWithRole('vendor');
        $this->actingAs($vendor)->get('/admin/settings/content')->assertForbidden();
        $this->actingAs($vendor)->put('/admin/settings/content', ['home_hero_title' => 'Hack'])->assertForbidden();
    }

    public function test_admin_can_customize_all_texts_and_static_pages_safely(): void
    {
        $admin = $this->createUserWithRole('admin');

        $payload = [
            'nav_cta_text' => 'Konsultasi Sekarang',
            'footer_copyright' => '© :year Hak Cipta :site_name Studio.',
            'home_hero_title' => 'Momen Sakral Tanpa Ribet',
            'home_hero_subtitle' => 'Kurasi terbaik bersama tim profesional di seluruh Indonesia.',
            'home_hero_cta_primary' => 'Jelajahi Katalog',
            'home_hero_cta_secondary' => 'Rangkai Paket Sendiri',
            'home_hero_badge_title' => 'Mitra Resmi 2026',
            'home_hero_badge_text' => 'Setiap vendor melewati verifikasi ketat.',
            'home_packages_title' => 'Koleksi Paket Favorit',
            'home_packages_subtitle' => 'Pilihan lengkap dengan harga transparan.',
            'home_categories_title' => 'Layanan Spesialis Acara',
            'home_categories_subtitle' => 'Gabungkan dekorasi, katering, dan dokumentasi terbaik.',
            'home_vendors_title' => 'Rekomendasi Mitra Utama',
            'home_vendors_subtitle' => 'Diulas ratusan pasangan bahagia.',
            'home_portfolios_title' => 'Galeri Pernikahan Terpilih',
            'home_portfolios_subtitle' => 'Lihat detail hasil kerja nyata vendor kami.',
            'home_how_title' => 'Langkah Praktis :site_name',
            'home_step_1_title' => 'Cari',
            'home_step_1_desc' => 'Bandingkan paket unggulan.',
            'home_step_2_title' => 'Susun',
            'home_step_2_desc' => 'Sesuaikan kebutuhan acara.',
            'home_step_3_title' => 'Konfirmasi',
            'home_step_3_desc' => 'Kunci tanggal secara instan.',
            'home_step_4_title' => 'Bahagia',
            'home_step_4_desc' => 'Nikmati perayaan berkesan.',
            'home_cta_title' => 'Siap Memulai Persiapan?',
            'home_cta_subtitle' => 'Jadwalkan sesi diskusi gratis bersama tim kami.',
            'home_cta_button' => 'Hubungi Konsultan',
            'packages_page_title' => 'Daftar Paket Terpilih',
            'packages_page_subtitle' => 'Terdapat :total paket unggulan siap dipesan.',
            'vendors_page_title' => 'Direktori Mitra Resmi',
            'vendors_page_subtitle' => 'Menampilkan :total mitra aktif :site_name.',
            'portfolio_page_kicker' => 'Arsip Momen Pilihan',
            'portfolio_page_title' => 'Kisah Nyata Para Pengantin',
            'portfolio_page_subtitle' => 'Dokumentasi autentik dari pernikahan di berbagai kota.',
            'inspiration_page_title' => 'Galeri Inspirasi Acara',
            'inspiration_page_subtitle' => 'Temukan gaya visual terbaik untuk konsep pernikahan Anda.',
            'legal_terms_title' => 'Aturan Resmi Platform',
            'legal_terms_updated' => '20 Desember 2026',
            'legal_terms_intro' => 'Ketentuan ini mengikat seluruh pengguna :site_name.',
            'legal_terms_body' => "## Aturan DP\n- Pembayaran awal **Wajib** minimal :dp_percent%.\n\n<script>alert(\"xss\")</script>",
            'legal_privacy_title' => 'Jaminan Privasi Pelanggan',
            'legal_privacy_updated' => '20 Desember 2026',
            'legal_privacy_intro' => 'Kami melindungi seluruh data di :site_name.',
            'legal_privacy_body' => "## Keamanan\nSeluruh transaksi diproses terenkripsi melalui **Midtrans**.",
        ];

        $this->actingAs($admin)->put('/admin/settings/content', $payload)
            ->assertRedirect(route('admin.settings.content'))
            ->assertSessionHas('status');

        $this->get('/')
            ->assertOk()
            ->assertSee('Konsultasi Sekarang')
            ->assertSee('Momen Sakral Tanpa Ribet')
            ->assertSee('Jelajahi Katalog')
            ->assertSee('Rangkai Paket Sendiri')
            ->assertSee('Mitra Resmi 2026')
            ->assertSee('Koleksi Paket Favorit')
            ->assertSee('Langkah Praktis Ans Wedding')
            ->assertSee('Siap Memulai Persiapan?')
            ->assertSee('Hubungi Konsultan')
            ->assertSee('Hak Cipta Ans Wedding Studio.');

        $this->get('/paket')
            ->assertOk()
            ->assertSee('Daftar Paket Terpilih')
            ->assertSee('paket unggulan siap dipesan.');

        $this->get('/vendor')
            ->assertOk()
            ->assertSee('Direktori Mitra Resmi')
            ->assertSee('mitra aktif Ans Wedding.');

        $this->get('/portofolio')
            ->assertOk()
            ->assertSee('Arsip Momen Pilihan')
            ->assertSee('Kisah Nyata Para Pengantin');

        $this->get('/inspirasi')
            ->assertOk()
            ->assertSee('Galeri Inspirasi Acara')
            ->assertSee('Temukan gaya visual terbaik untuk konsep pernikahan Anda.');

        $this->get('/syarat-ketentuan')
            ->assertOk()
            ->assertSee('Aturan Resmi Platform')
            ->assertSee('20 Desember 2026')
            ->assertSee('Aturan DP')
            ->assertSee('<strong>Wajib</strong> minimal 30%.', false)
            ->assertDontSee('<script>alert("xss")</script>', false);

        $this->get('/kebijakan-privasi')
            ->assertOk()
            ->assertSee('Jaminan Privasi Pelanggan')
            ->assertSee('<strong>Midtrans</strong>', false);
    }

    public function test_admin_can_upload_replace_and_reset_hero_image_and_logo_with_cleanup(): void
    {
        /** @var FilesystemAdapter $r2Disk */
        $r2Disk = Storage::fake('r2');
        Config::set('filesystems.media_disk', 'r2');
        Config::set('filesystems.disks.r2.key', 'test-r2-key');
        Config::set('filesystems.disks.r2.secret', 'test-r2-secret');
        Config::set('filesystems.disks.r2.bucket', 'ans-wedding-media');
        Config::set('filesystems.disks.r2.endpoint', 'https://example-account.r2.cloudflarestorage.com');
        Config::set('filesystems.disks.r2.url', 'https://answedding.com/media');

        $admin = $this->createUserWithRole('admin');
        $vendor = Vendor::factory()->create(['name' => 'Mahligai Test Vendor', 'city' => 'Bandung']);

        // 1. Upload hero & logo custom pertama kali
        $this->actingAs($admin)->put('/admin/settings/content', [
            'site_hero_image' => UploadedFile::fake()->image('hero-1.jpg', 1800, 1200),
            'site_logo_url' => UploadedFile::fake()->image('logo-1.png', 700, 700),
        ])->assertRedirect(route('admin.settings.content'));

        $firstHeroUrl = Setting::value('site_hero_image');
        $firstLogoUrl = Setting::value('site_logo_url');

        $this->assertNotNull($firstHeroUrl);
        $this->assertNotNull($firstLogoUrl);
        $this->assertStringStartsWith('https://answedding.com/media/site/', $firstHeroUrl);
        $this->assertStringStartsWith('https://answedding.com/media/site/', $firstLogoUrl);

        $firstHeroRel = substr($firstHeroUrl, strlen('https://answedding.com/media/'));
        $firstLogoRel = substr($firstLogoUrl, strlen('https://answedding.com/media/'));
        $r2Disk->assertExists($firstHeroRel);
        $r2Disk->assertExists($firstLogoRel);

        $this->get('/')->assertOk()->assertSee($firstHeroUrl, false)->assertSee($firstLogoUrl, false);

        // Kop PDF memakai logo custom tanpa gagal render
        $pdfResp = $this->actingAs($admin)->get('/admin/vendors/' . $vendor->id . '/pdf');
        $pdfResp->assertOk();
        $pdfResp->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdfResp->getContent());

        // 2. Ganti hero tanpa mengubah teks lain (teks custom atau default tetap aman, hero lama terhapus)
        $this->actingAs($admin)->put('/admin/settings/content', [
            'home_hero_title' => 'Judul Tetap Terjaga',
        ])->assertRedirect(route('admin.settings.content'));

        $this->actingAs($admin)->put('/admin/settings/content', [
            'site_hero_image' => UploadedFile::fake()->image('hero-2.jpg', 1600, 1000),
        ])->assertRedirect(route('admin.settings.content'));

        $secondHeroUrl = Setting::value('site_hero_image');
        $secondHeroRel = substr((string) $secondHeroUrl, strlen('https://answedding.com/media/'));

        $this->assertNotSame($firstHeroUrl, $secondHeroUrl);
        $r2Disk->assertMissing($firstHeroRel);
        $r2Disk->assertExists($secondHeroRel);
        $this->assertSame('Judul Tetap Terjaga', Setting::value('home_hero_title'));

        // 3. Reset hero & logo -> file custom terhapus bersih dan kolom kembali null
        $this->actingAs($admin)->put('/admin/settings/content', [
            'reset_hero_image' => '1',
            'reset_logo' => '1',
        ])->assertRedirect(route('admin.settings.content'));

        $this->assertNull(Setting::value('site_hero_image'));
        $this->assertNull(Setting::value('site_logo_url'));
        $r2Disk->assertMissing($secondHeroRel);
        $r2Disk->assertMissing($firstLogoRel);
    }
}
