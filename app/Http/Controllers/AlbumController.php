<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\WeddingProfile;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Album pengantin: halaman kelola milik pasangan dan halaman bagikan untuk keluarga. */
class AlbumController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $profile = WeddingProfile::where('user_id', $user->id)->latest()->first();
        $album = Album::with('media')->firstOrCreate(['user_id' => $user->id], [
            'wedding_profile_id' => $profile?->id,
            'title' => 'Album Pernikahan ' . ($profile?->bride_name ? $profile->bride_name . ' & ' . $profile->groom_name : $user->full_name),
            'description' => 'Momen bahagia perjalanan pernikahan kami.',
            'privacy' => 'family',
            'status' => 'active',
        ]);

        return view('album.index', ['album' => $album->load('media')]);
    }

    public function update(Request $request)
    {
        $album = Album::where('user_id', $request->user()->id)->firstOrFail();
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'privacy' => ['required', Rule::in(array_keys(Album::PRIVACY))],
        ]);
        $album->update($data);
        if ($request->boolean('reset_link')) {
            $album->update(['share_token' => null]);
        }

        return redirect()->route('album.index')->with('status', 'Pengaturan album disimpan.');
    }

    public function shared(string $token)
    {
        $album = Album::with('media')->where('share_token', $token)->firstOrFail();
        abort_unless($album->isShared(), 404);

        return response()->view('album.shared', ['album' => $album])->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
