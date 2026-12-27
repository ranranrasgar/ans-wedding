<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WeddingProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_onboarding_saves_profile_and_recommends_matching_packages(): void
    {
        $user = User::factory()->create();
        $vendor = Vendor::factory()->create(['status' => 'active']);
        Package::create(['vendor_id' => $vendor->id, 'name' => 'Rustic Murah', 'slug' => 'rustic-murah', 'base_price' => 40_000_000, 'wedding_style' => 'Rustic', 'guest_capacity' => 400, 'status' => 'active']);
        Package::create(['vendor_id' => $vendor->id, 'name' => 'Glamour Mahal', 'slug' => 'glamour-mahal', 'base_price' => 300_000_000, 'wedding_style' => 'Glamour', 'status' => 'active']);

        $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee('Personalisasi rencana pernikahan');
        $this->actingAs($user)->get('/mulai')->assertOk()->assertSee('Kapan Anda akan menikah?');

        $this->actingAs($user)->post('/mulai', [
            'wedding_date' => now()->addMonths(6)->toDateString(), 'budget' => '25-50', 'guest_count' => 300, 'wedding_style' => 'garden',
        ])->assertRedirect('/mulai/rencana');

        $profile = WeddingProfile::where('user_id', $user->id)->firstOrFail();
        $this->assertSame(25_000_000, (int) $profile->budget_min);
        $this->assertSame(50_000_000, (int) $profile->budget_max);
        $this->assertSame('garden', $profile->wedding_style);

        $this->actingAs($user)->get('/mulai/rencana')->assertOk()->assertSee('Rustic Murah')->assertDontSee('Glamour Mahal');
        $this->actingAs($user)->get('/dashboard')->assertOk()->assertDontSee('Personalisasi rencana pernikahan')
            ->assertSee('Timeline Pernikahan')->assertSee('Hari Pernikahan');
    }

    public function test_onboarding_validates_choices(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/mulai', ['budget' => 'xx', 'guest_count' => 1, 'wedding_style' => 'aneh'])
            ->assertSessionHasErrors(['budget', 'guest_count', 'wedding_style']);
    }
}
