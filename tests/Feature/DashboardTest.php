<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WeddingProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function profile(User $user, int $daysAhead = 30): WeddingProfile
    {
        return WeddingProfile::create([
            'user_id' => $user->id, 'bride_name' => 'Aulia', 'groom_name' => 'Rizky',
            'wedding_date' => now()->addDays($daysAhead)->toDateString(), 'guest_count' => 300,
        ]);
    }

    private function booking(User $user, WeddingProfile $profile, array $attrs = []): Booking
    {
        return Booking::create($attrs + [
            'booking_number' => Booking::generateNumber(),
            'user_id' => $user->id,
            'wedding_profile_id' => $profile->id,
            'vendor_id' => Vendor::factory()->create(['status' => 'active'])->id,
            'wedding_date' => $profile->wedding_date,
            'subtotal' => 50_000_000, 'total_amount' => 50_000_000, 'dp_amount' => 15_000_000,
            'paid_amount' => 0, 'remaining_amount' => 50_000_000,
            'status' => 'pending_payment', 'payment_status' => 'unpaid',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_new_user_sees_name_and_empty_state(): void
    {
        $user = User::factory()->create(['full_name' => 'Anisa Maharani']);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Anisa Maharani')
            ->assertSee('Belum ada booking')
            ->assertDontSee('72%');
    }

    public function test_dashboard_shows_couple_and_countdown(): void
    {
        $user = User::factory()->create();
        $this->profile($user, 30);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Aulia &amp; Rizky', false)
            ->assertSee('30')
            ->assertSee('Hari Lagi');
    }

    public function test_dashboard_lists_only_own_bookings_with_remaining_total(): void
    {
        $user = User::factory()->create();
        $profile = $this->profile($user);
        $mine = $this->booking($user, $profile, ['remaining_amount' => 35_000_000, 'paid_amount' => 15_000_000]);
        $this->booking($user, $profile, ['remaining_amount' => 20_000_000]);
        $this->booking($user, $profile, ['status' => 'cancelled', 'remaining_amount' => 99_000_000]);

        $other = User::factory()->create();
        $theirs = $this->booking($other, $this->profile($other));

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee($mine->booking_number)
            ->assertSee(url('/booking/' . $mine->booking_number), false)
            ->assertDontSee($theirs->booking_number)
            ->assertSee('Rp 55.000.000'); // sisa tagihan booking aktif saja
    }

    public function test_recommendations_skip_booked_and_inactive_vendors(): void
    {
        $user = User::factory()->create();
        $profile = $this->profile($user);
        $booked = Vendor::factory()->create(['name' => 'Vendor Sudah Dipesan', 'status' => 'active', 'verification_status' => 'verified', 'average_rating' => 5]);
        $this->booking($user, $profile, ['vendor_id' => $booked->id]);
        Vendor::factory()->create(['name' => 'Vendor Rekomendasi', 'status' => 'active', 'verification_status' => 'verified']);
        Vendor::factory()->create(['name' => 'Vendor Tutup', 'status' => 'inactive', 'verification_status' => 'verified']);

        $response = $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee('Vendor Rekomendasi')->assertDontSee('Vendor Tutup');

        // Vendor yang sudah dipesan muncul di daftar booking/timeline, bukan di bagian rekomendasi.
        $recommendations = \Illuminate\Support\Str::after($response->getContent(), '<!-- Rekomendasi Vendor -->');
        $this->assertStringNotContainsString('Vendor Sudah Dipesan', $recommendations);
        $this->assertStringContainsString('Vendor Rekomendasi', $recommendations);
    }

    public function test_dashboard_and_booking_page_handle_soft_deleted_vendor_gracefully(): void
    {
        $user = User::factory()->create();
        $profile = $this->profile($user);
        $vendor = Vendor::factory()->create(['name' => 'Vendor Lama Arsip', 'status' => 'active']);
        $booking = $this->booking($user, $profile, ['vendor_id' => $vendor->id]);

        $vendor->delete();

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee($booking->booking_number)
            ->assertSee('Vendor Lama Arsip');

        $this->actingAs($user)->get('/booking/' . $booking->booking_number)
            ->assertOk()
            ->assertSee('Vendor Lama Arsip');
    }
}
