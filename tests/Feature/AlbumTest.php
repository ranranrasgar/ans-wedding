<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\AlbumMedia;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlbumTest extends TestCase
{
    use RefreshDatabase;

    public function test_couple_manages_album_privacy_and_family_link(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/album')->assertOk()->assertSee('Album Pengantin')->assertSee('Link khusus keluarga');

        $album = Album::where('user_id', $user->id)->firstOrFail();
        AlbumMedia::create(['album_id' => $album->id, 'url' => 'https://example.test/akad.jpg', 'category' => 'akad', 'sort_order' => 1]);
        $token = $album->fresh()->share_token;
        $this->assertNotEmpty($token);

        auth()->logout();
        $this->get('/album/bagikan/' . $token)->assertOk()->assertSee('akad.jpg')->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        // Privat: link tidak bisa dibuka
        $this->actingAs($user)->put('/album', ['title' => 'Album Kami', 'privacy' => 'private'])->assertRedirect('/album');
        auth()->logout();
        $this->get('/album/bagikan/' . $token)->assertNotFound();

        // Buat link baru: link lama mati
        $this->actingAs($user)->put('/album', ['title' => 'Album Kami', 'privacy' => 'family', 'reset_link' => 1]);
        $this->actingAs($user)->get('/album')->assertOk();
        $new = $album->fresh()->share_token;
        $this->assertNotSame($token, $new);
        auth()->logout();
        $this->get('/album/bagikan/' . $token)->assertNotFound();
        $this->get('/album/bagikan/' . $new)->assertOk()->assertSee('Album Kami');
    }

    public function test_album_privacy_is_validated(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/album');
        $this->actingAs($user)->put('/album', ['title' => 'X', 'privacy' => 'semua'])->assertSessionHasErrors('privacy');
    }
}
