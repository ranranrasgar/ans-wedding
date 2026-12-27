<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Promo;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vendor;
use App\Services\VendorBalance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromoTest extends TestCase
{
    use RefreshDatabase;

    private function package(int $price = 20_000_000): Package
    {
        $vendor = Vendor::factory()->create(['status' => 'active', 'verification_status' => 'verified']);

        return Package::create([
            'vendor_id' => $vendor->id, 'name' => 'Paket Uji', 'slug' => 'paket-uji-' . $vendor->id,
            'base_price' => $price, 'status' => 'active',
        ]);
    }

    private function checkout(User $user, Package $package, ?string $code)
    {
        return $this->actingAs($user)->post('/checkout', [
            'package' => $package->slug, 'bride_name' => 'Ayu', 'groom_name' => 'Bima',
            'wedding_date' => now()->addMonths(4)->toDateString(), 'guest_count' => 200, 'phone' => '0812' . random_int(10000000, 99999999),
            'promo_code' => $code,
        ]);
    }

    public function test_admin_creates_promo_and_customer_gets_discount_funded_by_platform(): void
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Admin'])->id);
        $this->actingAs($admin)->post('/admin/promos', [
            'code' => 'nikah hemat', 'name' => 'Hemat Akhir Tahun', 'discount_type' => 'percent', 'discount_value' => 10,
            'max_discount' => 1_500_000, 'min_order' => 5_000_000, 'quota' => 2, 'per_user_limit' => 1,
        ])->assertRedirect('/admin/promos');
        $this->assertDatabaseHas('promos', ['code' => 'NIKAHHEMAT']);

        $package = $this->package();
        $user = User::factory()->create();

        // Pratinjau di checkout
        $this->actingAs($user)->postJson('/checkout/promo', ['promo_code' => 'nikahhemat', 'package' => $package->slug])
            ->assertOk()->assertJson(['discount' => 1_500_000, 'total' => 18_500_000]);

        $this->checkout($user, $package, 'NIKAHHEMAT')->assertRedirect('/checkout/selesai');
        $booking = Booking::where('user_id', $user->id)->firstOrFail();
        $this->assertSame(20_000_000, (int) $booking->subtotal);
        $this->assertSame(1_500_000, (int) $booking->discount_amount);
        $this->assertSame(18_500_000, (int) $booking->total_amount);
        $this->assertSame(Booking::dpFor(18_500_000), (int) $booking->dp_amount);
        $this->assertSame(1_500_000, (int) $booking->promo_subsidy);

        // Customer yang sama tidak bisa memakai lagi
        $this->checkout($user, $package, 'NIKAHHEMAT')->assertSessionHasErrors('promo_code');

        // Vendor tetap menerima harga penuh (sebelum komisi) setelah lunas & selesai
        Setting::put(['platform_commission_percent' => '10']);
        $booking->update(['paid_amount' => 18_500_000, 'remaining_amount' => 0, 'commission_rate' => 10, 'status' => 'completed']);
        $this->assertSame(18_000_000, app(VendorBalance::class)->summary($booking->vendor)['available_balance']);
    }

    public function test_admin_can_create_promo_with_blank_min_order(): void
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Admin'])->id);

        $this->actingAs($admin)->post('/admin/promos', [
            'code' => 'TANPAMINIMAL',
            'name' => 'Promo Tanpa Minimal',
            'discount_type' => 'fixed',
            'discount_value' => 250_000,
            'min_order' => '',
            'per_user_limit' => 1,
        ])->assertRedirect('/admin/promos');

        $this->assertDatabaseHas('promos', ['code' => 'TANPAMINIMAL', 'min_order' => 0]);
    }

    public function test_invalid_expired_and_vendor_specific_promos_are_rejected(): void
    {
        $package = $this->package();
        $user = User::factory()->create();
        Promo::create(['code' => 'LAMA', 'name' => 'Lama', 'discount_type' => 'fixed', 'discount_value' => 100_000, 'ends_at' => now()->subDay()]);
        Promo::create(['code' => 'VENDORLAIN', 'name' => 'Vendor lain', 'discount_type' => 'fixed', 'discount_value' => 100_000,
            'vendor_id' => Vendor::factory()->create()->id]);
        Promo::create(['code' => 'MINIMAL', 'name' => 'Min', 'discount_type' => 'fixed', 'discount_value' => 100_000, 'min_order' => 50_000_000]);

        foreach (['TIDAKADA', 'LAMA', 'VENDORLAIN', 'MINIMAL'] as $code) {
            $this->checkout($user, $package, $code)->assertSessionHasErrors('promo_code');
        }
        $this->assertSame(0, Booking::count());
    }
}
