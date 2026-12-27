<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $favorites = Favorite::where('user_id', $request->user()->id)->latest()->get()->groupBy('target_type');
        $ids = fn (string $type) => ($favorites[$type] ?? collect())->pluck('target_id');

        return view('favorit.index', [
            'packages' => Package::with('vendor')->where('status', 'active')->whereIn('id', $ids('package'))->get(),
            'vendors' => Vendor::where('status', 'active')->whereIn('id', $ids('vendor'))->get(),
            'portfolios' => Portfolio::where('status', 'active')->whereIn('id', $ids('portfolio'))->get(),
        ]);
    }

    /** Simpan / hapus favorit (toggle). Membalas JSON untuk tombol hati, atau redirect bila tanpa JS. */
    public function toggle(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(Favorite::TYPES))],
            'id' => ['required', 'uuid'],
        ]);

        $model = Favorite::TYPES[$data['type']];
        abort_unless($model::whereKey($data['id'])->exists(), 404);

        $existing = Favorite::where('user_id', $request->user()->id)
            ->where('target_type', $data['type'])->where('target_id', $data['id'])->first();

        $existing ? $existing->delete() : Favorite::create([
            'user_id' => $request->user()->id, 'target_type' => $data['type'], 'target_id' => $data['id'],
        ]);

        $saved = ! $existing;

        return $request->expectsJson()
            ? response()->json(['saved' => $saved])
            : back()->with('status', $saved ? 'Disimpan ke Favorit.' : 'Dihapus dari Favorit.');
    }
}
