<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Role;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    private function vendorUser(): array
    {
        $user = User::factory()->create();
        $vendor = Vendor::factory()->create(['owner_user_id' => $user->id, 'status' => 'active', 'verification_status' => 'verified']);
        $user->roles()->attach(Role::firstOrCreate(['name' => 'vendor'], ['display_name' => 'Vendor'])->id);

        return [$user, $vendor];
    }

    public function test_customer_chats_with_vendor_and_vendor_replies(): void
    {
        $customer = User::factory()->create();
        [$vendorUser, $vendor] = $this->vendorUser();

        $this->actingAs($customer)->post('/pesan/mulai', ['type' => 'vendor', 'vendor_id' => $vendor->id])->assertRedirect();
        $conversation = Conversation::firstOrFail();
        // Membuka lagi tidak membuat percakapan ganda
        $this->actingAs($customer)->post('/pesan/mulai', ['type' => 'vendor', 'vendor_id' => $vendor->id]);
        $this->assertSame(1, Conversation::count());

        $this->actingAs($customer)->postJson("/pesan/{$conversation->id}", ['body' => 'Apakah bisa 600 pax?'])
            ->assertOk()->assertJsonPath('message.role', 'customer');
        $this->assertSame(1, $vendorUser->fresh()->unreadNotifications()->count());

        $this->actingAs($vendorUser)->get('/mitra/pesan')->assertOk()->assertSee($customer->full_name);
        $this->actingAs($vendorUser)->get("/mitra/pesan/{$conversation->id}")->assertOk()->assertSee('Apakah bisa 600 pax?');
        $this->actingAs($vendorUser)->postJson("/mitra/pesan/{$conversation->id}", ['body' => 'Bisa, kak.'])->assertOk();

        $this->actingAs($customer)->getJson("/pesan/{$conversation->id}/baru")->assertOk()->assertJsonCount(2, 'messages');
        $this->assertSame(1, $customer->fresh()->unreadNotifications()->count());
    }

    public function test_support_chat_reaches_admin_and_is_private(): void
    {
        $customer = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Admin'])->id);
        [$vendorUser] = $this->vendorUser();

        $this->actingAs($customer)->post('/pesan/mulai', ['type' => 'support'])->assertRedirect();
        $conversation = Conversation::firstOrFail();
        $this->actingAs($customer)->post("/pesan/{$conversation->id}", ['body' => 'Pembayaran saya belum masuk'])->assertRedirect();

        $this->actingAs($admin)->get('/admin/pesan')->assertOk()->assertSee($customer->full_name);
        $this->actingAs($admin)->postJson("/admin/pesan/{$conversation->id}", ['body' => 'Kami cek ya.'])->assertOk()->assertJsonPath('message.name', 'Ans Wedding Support');

        $this->actingAs($other)->get("/pesan/{$conversation->id}")->assertNotFound();
        $this->actingAs($vendorUser)->get("/mitra/pesan/{$conversation->id}")->assertNotFound();
        $this->actingAs($customer)->get('/admin/pesan')->assertForbidden();
    }
}
