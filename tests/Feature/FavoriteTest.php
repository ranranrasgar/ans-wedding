<?php

namespace Tests\Feature;

use App\Models\Favorite;
use App\Models\Package;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoriteTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_saves_and_removes_favorite_vendor(): void
    {
        $user = User::factory()->create();
        $vendor = Vendor::factory()->create(['status' => 'active']);

        $this->post('/favorit', ['type' => 'vendor', 'id' => $vendor->id])->assertRedirect('/login');

        $this->actingAs($user)->postJson('/favorit', ['type' => 'vendor', 'id' => $vendor->id])->assertOk()->assertJson(['saved' => true]);
        $this->assertTrue(Favorite::isSaved($user, 'vendor', $vendor->id));
        $this->actingAs($user)->get('/favorit')->assertOk()->assertSee($vendor->name);

        $this->actingAs($user)->postJson('/favorit', ['type' => 'vendor', 'id' => $vendor->id])->assertJson(['saved' => false]);
        $this->assertFalse(Favorite::isSaved($user, 'vendor', $vendor->id));
        $this->actingAs($user)->get('/favorit')->assertSee('Belum ada favorit');
    }

    public function test_invalid_favorite_target_is_rejected(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->postJson('/favorit', ['type' => 'user', 'id' => $user->id])->assertUnprocessable();
        $this->actingAs($user)->postJson('/favorit', ['type' => 'package', 'id' => (string) \Illuminate\Support\Str::uuid()])->assertNotFound();
    }
}
