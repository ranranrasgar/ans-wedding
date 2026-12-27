<?php

namespace Tests\Feature;

use App\Mail\PlatformAlertMail;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Invitation;
use App\Models\InvitationOrder;
use App\Models\NotificationLog;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorBankAccount;
use App\Models\VendorPayout;
use App\Models\WeddingProfile;
use App\Services\BookingPaymentService;
use App\Services\Midtrans;
use App\Services\NotificationHub;
use App\Services\WhatsAppGateway;
use App\Support\InvitationTemplates;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class NotificationSystemTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $roleName, array $attrs = []): User
    {
        $role = Role::firstOrCreate(['name' => $roleName], ['description' => ucfirst($roleName)]);
        $user = User::factory()->create($attrs);
        $user->roles()->attach($role);

        return $user;
    }

    private function enableWaGateway(string $driver = 'wablast', string $url = 'https://wa.test/send'): void
    {
        Setting::put([
            'wa_gateway_enabled' => '1',
            'wa_gateway_driver' => $driver,
            'wa_gateway_url' => $url,
            'wa_gateway_api_key' => 'secret-wa-token',
            'wa_gateway_sender' => 'ans-session',
            'contact_email' => 'admin-alert@answedding.test',
            'contact_phone' => '081122334455',
        ]);
    }

    public function test_whatsapp_gateway_normalizes_phones_and_supports_all_drivers(): void
    {
        $this->assertSame('6281234567890', WhatsAppGateway::normalizePhone('0812-3456-7890'));
        $this->assertSame('6281234567890', WhatsAppGateway::normalizePhone('+62 812 3456 7890'));
        $this->assertSame('6281234567890', WhatsAppGateway::normalizePhone('81234567890'));
        $this->assertNull(WhatsAppGateway::normalizePhone('12345'));

        Http::fake([
            'https://wa.test/send' => Http::response(['status' => true, 'id' => 'msg-1'], 200),
            'https://api.fonnte.com/send' => Http::response(['status' => true], 200),
            'https://pati.wablas.com/api/send-message' => Http::response(['status' => true], 200),
            'https://hook.test/notify' => Http::response(['ok' => true], 200),
        ]);

        $gw = app(WhatsAppGateway::class);

        $this->enableWaGateway('wablast', 'https://wa.test/send');
        $res = $gw->send('08123456789', 'Halo Tes');
        $this->assertTrue($res['ok']);
        Http::assertSent(fn ($req) => $req->url() === 'https://wa.test/send'
            && $req->hasHeader('X-Api-Key', 'secret-wa-token')
            && $req['number'] === '628123456789');

        Setting::put(['wa_gateway_driver' => 'fonnte', 'wa_gateway_url' => null]);
        $this->assertTrue($gw->send('08123456789', 'Halo Fonnte')['ok']);
        Http::assertSent(fn ($req) => $req->url() === 'https://api.fonnte.com/send'
            && $req->header('Authorization')[0] === 'secret-wa-token'
            && $req['target'] === '628123456789');

        Setting::put(['wa_gateway_driver' => 'wablas', 'wa_gateway_url' => null]);
        $this->assertTrue($gw->send('08123456789', 'Halo Wablas')['ok']);
        Http::assertSent(fn ($req) => $req->url() === 'https://pati.wablas.com/api/send-message');

        Setting::put(['wa_gateway_driver' => 'webhook', 'wa_gateway_url' => 'https://hook.test/notify']);
        $this->assertTrue($gw->send('08123456789', 'Halo Webhook', ['event_key' => 'test.event'])['ok']);
        Http::assertSent(fn ($req) => $req->url() === 'https://hook.test/notify' && $req['event'] === 'test.event');
    }

    public function test_booking_and_midtrans_payment_dispatch_in_app_email_and_wa_notifications(): void
    {
        Mail::fake();
        Http::fake(['*' => Http::response(['status' => true], 200)]);
        $this->enableWaGateway();
        config(['services.midtrans.server_key' => 'SB-TEST-KEY']);

        $admin = $this->userWithRole('admin', ['email' => 'super@answedding.test']);
        $vendorUser = $this->userWithRole('vendor', ['email' => 'vendor-pic@test.id', 'phone' => '081299988877']);
        $vendor = Vendor::factory()->create([
            'owner_user_id' => $vendorUser->id,
            'name' => 'Dekorasi Anggrek',
            'email' => 'dekor@test.id',
            'phone' => '081377766655',
            'status' => 'active',
        ]);
        $cat = Category::create(['name' => 'Complete Wedding', 'slug' => 'complete-wedding', 'status' => 'active']);
        $pkg = Package::factory()->create([
            'vendor_id' => $vendor->id,
            'category_id' => $cat->id,
            'base_price' => 10_000_000,
            'status' => 'active',
        ]);

        $customer = $this->userWithRole('customer', ['email' => 'pengantin@test.id', 'phone' => '081211122233']);
        WeddingProfile::create(['user_id' => $customer->id, 'bride_name' => 'Lia', 'groom_name' => 'Adi']);

        $this->actingAs($customer)->post('/checkout', [
            'package' => $pkg->slug,
            'bride_name' => 'Lia',
            'groom_name' => 'Adi',
            'wedding_date' => now()->addMonths(2)->toDateString(),
            'guest_count' => 150,
            'phone' => '081211122233',
            'terms' => '1',
        ])->assertRedirect();

        $booking = Booking::where('user_id', $customer->id)->firstOrFail();

        $this->assertGreaterThanOrEqual(1, $customer->fresh()->unreadNotifications()->count());
        $this->assertGreaterThanOrEqual(1, $vendorUser->fresh()->unreadNotifications()->count());

        Mail::assertSent(PlatformAlertMail::class, fn ($m) => $m->hasTo('pengantin@test.id'));
        Mail::assertSent(PlatformAlertMail::class, fn ($m) => $m->hasTo('dekor@test.id'));

        $this->assertDatabaseHas('notification_logs', [
            'event_key' => 'booking.created.customer',
            'channel' => 'whatsapp',
            'recipient' => '6281211122233',
            'status' => 'sent',
        ]);

        // Simulasikan pembayaran DP sukses via Midtrans webhook
        $payment = $booking->payments()->create([
            'user_id' => $customer->id,
            'payment_number' => Payment::generateNumber(),
            'amount' => $booking->dp_amount,
            'payment_type' => 'dp',
            'method' => 'midtrans',
            'provider' => 'midtrans',
            'status' => 'pending',
        ]);
        $gross = (string) ((int) $payment->amount) . '.00';
        $sig = hash('sha512', $payment->payment_number . '200' . $gross . 'SB-TEST-KEY');

        $this->postJson('/payments/midtrans/notification', [
            'order_id' => $payment->payment_number,
            'status_code' => '200',
            'gross_amount' => $gross,
            'transaction_status' => 'settlement',
            'signature_key' => $sig,
        ])->assertOk();

        $this->assertDatabaseHas('notification_logs', [
            'event_key' => 'payment.booking_paid.admin',
            'channel' => 'whatsapp',
            'recipient' => '6281122334455',
            'status' => 'sent',
        ]);
        $this->assertGreaterThanOrEqual(1, $admin->fresh()->unreadNotifications()->count());
    }

    public function test_vendor_events_payouts_reviews_and_invitation_activation_trigger_notifications(): void
    {
        Mail::fake();
        Http::fake(['*' => Http::response(['status' => true], 200)]);
        $this->enableWaGateway();

        $admin = $this->userWithRole('admin');
        $vendorUser = $this->userWithRole('vendor', ['phone' => '081200011122']);
        $vendor = Vendor::factory()->create([
            'owner_user_id' => $vendorUser->id,
            'verification_status' => 'pending',
            'status' => 'active',
        ]);
        $customer = $this->userWithRole('customer', ['phone' => '081233344455']);
        $profile = WeddingProfile::create(['user_id' => $customer->id, 'bride_name' => 'Rina', 'groom_name' => 'Dani']);

        // 1. Verifikasi vendor -> notifikasi vendor
        $this->actingAs($admin)->post("/admin/vendors/{$vendor->id}/verification", [
            'verification_status' => 'verified',
        ])->assertRedirect();
        $this->assertSame(1, $vendorUser->fresh()->unreadNotifications()->count());

        // 2. Vendor update status booking -> notifikasi customer
        $booking = Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $customer->id,
            'wedding_profile_id' => $profile->id,
            'vendor_id' => $vendor->id,
            'wedding_date' => today()->toDateString(), // selesai baru boleh pada/sesudah hari acara
            'subtotal' => 10_000_000,
            'total_amount' => 10_000_000,
            'dp_amount' => 3_000_000,
            'paid_amount' => 10_000_000,
            'remaining_amount' => 0,
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ]);

        $this->actingAs($vendorUser)->post("/mitra/booking/{$booking->booking_number}/status", [
            'status' => 'in_preparation',
            'note' => 'Tim mulai menyiapkan moodboard.',
        ])->assertRedirect();

        $this->actingAs($vendorUser)->post("/mitra/booking/{$booking->booking_number}/status", [
            'status' => 'completed',
        ])->assertRedirect();

        $this->assertSame(2, $customer->fresh()->unreadNotifications()->count());

        // 3. Review -> notifikasi vendor
        $this->actingAs($customer)->post("/booking/{$booking->booking_number}/ulasan", [
            'rating' => 5,
            'comment' => 'Sangat rapi dan tepat waktu!',
        ])->assertRedirect();
        $this->assertSame(2, $vendorUser->fresh()->unreadNotifications()->count());

        // 4. Payout request & approval -> admin lalu vendor
        $bank = VendorBankAccount::create([
            'vendor_id' => $vendor->id,
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_holder_name' => $vendor->name,
            'is_primary' => true,
            'verification_status' => 'verified',
        ]);

        $this->actingAs($vendorUser)->post('/mitra/pencairan', [
            'bank_account_id' => $bank->id,
            'amount' => 1_000_000,
        ])->assertRedirect();
        $this->assertGreaterThanOrEqual(1, $admin->fresh()->unreadNotifications()->count());

        $payout = VendorPayout::latest()->firstOrFail();
        $this->actingAs($admin)->patch("/admin/payouts/{$payout->id}", [
            'status' => 'paid',
            'transfer_reference' => 'TRF-999',
        ])->assertRedirect();
        $this->assertSame(3, $vendorUser->fresh()->unreadNotifications()->count());

        // 5. Admin aktifkan akses undangan klien -> notifikasi customer
        $inv = Invitation::create([
            'user_id' => $customer->id,
            'subdomain' => 'rina-dani-notif',
            'template_key' => 'classic-burgundy',
            'layout_sections' => InvitationTemplates::normalizeSections(null),
            'is_published' => true,
            'admin_complimentary' => false,
        ]);

        $this->actingAs($admin)->patch("/admin/clients/{$customer->id}/invitation-access")->assertRedirect();
        $this->assertSame(3, $customer->fresh()->unreadNotifications()->count());
        $this->assertDatabaseHas('notification_logs', [
            'event_key' => 'invitation.activated.customer',
            'channel' => 'whatsapp',
            'status' => 'sent',
        ]);
    }

    public function test_rsvp_notifies_in_app_always_and_respects_cooldown_and_toggle_for_gateway(): void
    {
        Mail::fake();
        Http::fake(['*' => Http::response(['status' => true], 200)]);
        $this->enableWaGateway();

        $owner = $this->userWithRole('customer', ['email' => 'couple@test.id', 'phone' => '081255566677']);
        $inv = Invitation::create([
            'user_id' => $owner->id,
            'subdomain' => 'rsvp-cooldown-test',
            'template_key' => 'classic-burgundy',
            'layout_sections' => InvitationTemplates::normalizeSections(null),
            'is_published' => true,
            'admin_complimentary' => true,
            'notify_rsvp_via_gateway' => true,
        ]);

        // RSVP ke-1: masuk In-App + Email + WA
        $this->post("/u/{$inv->subdomain}/rsvp", [
            'guest_name' => 'Tamu Satu',
            'attendance' => 'hadir',
            'guest_count' => 2,
            'message' => 'Selamat!',
        ])->assertRedirect();

        // RSVP ke-2 (dalam cooldown 15 menit): HANYA masuk In-App, tidak kirim WA/Email ulang
        $this->post("/u/{$inv->subdomain}/rsvp", [
            'guest_name' => 'Tamu Dua',
            'attendance' => 'hadir',
            'guest_count' => 1,
            'message' => 'Lancar!',
        ])->assertRedirect();

        // Matikan toggle & reset cooldown -> RSVP ke-3 tetap In-App saja
        $inv->update(['notify_rsvp_via_gateway' => false, 'last_rsvp_gateway_notified_at' => now()->subHour()]);
        $this->post("/u/{$inv->subdomain}/rsvp", [
            'guest_name' => 'Tamu Tiga',
            'attendance' => 'tidak_hadir',
            'guest_count' => 1,
        ])->assertRedirect();

        $this->assertSame(3, $owner->fresh()->unreadNotifications()->count());
        $this->assertSame(1, NotificationLog::where('event_key', 'invitation.rsvp_received')->where('channel', 'whatsapp')->count());
        $this->assertSame(1, NotificationLog::where('event_key', 'invitation.rsvp_received')->where('channel', 'email')->count());
    }

    public function test_scheduled_reminders_send_unpaid_dp_and_h7_h1_once(): void
    {
        Mail::fake();
        Http::fake(['*' => Http::response(['status' => true], 200)]);
        $this->enableWaGateway();
        config(['booking.unpaid_expiry_hours' => 24]);

        $vendorUser = $this->userWithRole('vendor', ['phone' => '081200000111']);
        $vendor = Vendor::factory()->create(['owner_user_id' => $vendorUser->id, 'status' => 'active']);
        $customer = $this->userWithRole('customer', ['phone' => '081200000222']);
        $profile = WeddingProfile::create(['user_id' => $customer->id, 'bride_name' => 'Tari', 'groom_name' => 'Yoga']);

        $unpaidBooking = Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $customer->id,
            'wedding_profile_id' => $profile->id,
            'vendor_id' => $vendor->id,
            'wedding_date' => now()->addMonths(2)->toDateString(),
            'subtotal' => 5_000_000,
            'total_amount' => 5_000_000,
            'dp_amount' => 1_500_000,
            'paid_amount' => 0,
            'remaining_amount' => 5_000_000,
            'status' => 'pending_payment',
            'payment_status' => 'unpaid',
        ]);
        Booking::whereKey($unpaidBooking->id)->update(['created_at' => now()->subHours(20)]);

        $h7Booking = Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $customer->id,
            'wedding_profile_id' => $profile->id,
            'vendor_id' => $vendor->id,
            'wedding_date' => now()->addDays(7)->toDateString(),
            'subtotal' => 5_000_000,
            'total_amount' => 5_000_000,
            'dp_amount' => 1_500_000,
            'paid_amount' => 1_500_000,
            'remaining_amount' => 3_500_000,
            'status' => 'confirmed',
            'payment_status' => 'partially_paid',
        ]);

        $h1Booking = Booking::create([
            'booking_number' => Booking::generateNumber(),
            'user_id' => $customer->id,
            'wedding_profile_id' => $profile->id,
            'vendor_id' => $vendor->id,
            'wedding_date' => now()->addDay()->toDateString(),
            'subtotal' => 5_000_000,
            'total_amount' => 5_000_000,
            'dp_amount' => 1_500_000,
            'paid_amount' => 5_000_000,
            'remaining_amount' => 0,
            'status' => 'in_preparation',
            'payment_status' => 'paid',
        ]);

        $this->artisan('notifications:send-reminders')->assertSuccessful();

        $this->assertNotNull($unpaidBooking->fresh()->unpaid_reminder_sent_at);
        $this->assertNotNull($h7Booking->fresh()->h7_reminder_sent_at);
        $this->assertNotNull($h1Booking->fresh()->h1_reminder_sent_at);
        $this->assertSame(3, $customer->fresh()->unreadNotifications()->count());
        $this->assertSame(2, $vendorUser->fresh()->unreadNotifications()->count());

        // Jalankan ulang: idempoten, tidak menambah notifikasi
        $this->artisan('notifications:send-reminders')->assertSuccessful();
        $this->assertSame(3, $customer->fresh()->unreadNotifications()->count());
        $this->assertSame(2, $vendorUser->fresh()->unreadNotifications()->count());
    }

    public function test_in_app_feed_mark_read_and_admin_settings_logs_retry_work_end_to_end(): void
    {
        Mail::fake();
        Http::fake(['*' => Http::response(['status' => true], 200)]);

        $admin = $this->userWithRole('admin');
        $customer = $this->userWithRole('customer', ['phone' => '081277788899']);

        // Admin simpan pengaturan WA Gateway
        $this->actingAs($admin)->put('/admin/settings/general', [
            'site_name' => 'Ans Wedding',
            'wa_settings_present' => '1',
            'wa_gateway_enabled' => '1',
            'wa_gateway_driver' => 'wablast',
            'wa_gateway_url' => 'https://wa.test/api/send',
            'wa_gateway_api_key' => 'rahasia-super-token',
            'wa_gateway_sender' => 'device-01',
        ])->assertRedirect('/admin/settings/general');

        $this->assertNotSame('rahasia-super-token', Setting::value('wa_gateway_api_key'));
        $this->assertSame('rahasia-super-token', app(WhatsAppGateway::class)->apiKey());

        // Tes kirim dari Admin
        $this->actingAs($admin)->post('/admin/settings/notifications/test', [
            'channel' => 'whatsapp',
            'recipient' => '081234567890',
        ])->assertRedirect();
        $this->assertDatabaseHas('notification_logs', [
            'event_key' => 'admin.test_delivery',
            'channel' => 'whatsapp',
            'status' => 'sent',
        ]);

        // Admin retry log failed
        $failedLog = NotificationLog::create([
            'user_id' => $customer->id,
            'event_key' => 'booking.created.customer',
            'channel' => 'whatsapp',
            'driver' => 'wablast',
            'recipient' => '6281277788899',
            'title' => 'Retry Test',
            'message' => 'Pesan uji retry',
            'status' => 'failed',
            'error_message' => 'Timeout sementara',
        ]);

        $this->actingAs($admin)->get('/admin/settings/notifications')->assertOk()->assertSee('Retry Test');
        $this->actingAs($admin)->post("/admin/settings/notifications/{$failedLog->id}/retry")->assertRedirect();
        $this->assertSame('sent', $failedLog->fresh()->status);

        // Customer baca notifikasi In-App
        app(NotificationHub::class)->sendToUser(
            $customer,
            'booking.created.customer',
            'Pesanan Uji In-App',
            'Halo test in-app',
            url('/dashboard'),
            ['channels' => ['in_app']],
        );

        $this->actingAs($customer)->get('/notifikasi')->assertOk()->assertSee('Pesanan Uji In-App');
        $notif = $customer->unreadNotifications()->firstOrFail();

        $this->actingAs($customer)->post("/notifikasi/{$notif->id}/baca")
            ->assertRedirect(url('/dashboard'));
        $this->assertSame(0, $customer->fresh()->unreadNotifications()->count());

        // Tandai semua dibaca
        app(NotificationHub::class)->sendToUser($customer, 'x', 'Satu', 'Isi', null, ['channels' => ['in_app']]);
        app(NotificationHub::class)->sendToUser($customer, 'y', 'Dua', 'Isi', null, ['channels' => ['in_app']]);
        $this->assertSame(2, $customer->fresh()->unreadNotifications()->count());
        $this->actingAs($customer)->from('/notifikasi')->post('/notifikasi/baca-semua')->assertRedirect('/notifikasi');
        $this->assertSame(0, $customer->fresh()->unreadNotifications()->count());
    }
}
