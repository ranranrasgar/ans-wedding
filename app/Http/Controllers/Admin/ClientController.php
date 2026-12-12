<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\WeddingProfile;
use Illuminate\Http\Request;

/** Klien = user dengan role customer. */
class ClientController extends Controller
{
    public function index(Request $request)
    {
        $term = $request->string('q')->trim()->value();

        $clients = User::whereHas('roles', fn ($q) => $q->where('name', 'customer'))
            ->withCount('bookings')
            ->with(['weddingProfiles' => fn ($q) => $q->latest()])
            ->when($term, fn ($q) => $q->where(fn ($w) => $w
                ->where('full_name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.client.index', compact('clients', 'term'));
    }

    public function show(string $id)
    {
        $client = User::findOrFail($id);

        return view('admin.client.show', [
            'client' => $client,
            'profile' => WeddingProfile::where('user_id', $client->id)->latest()->first(),
            'bookings' => Booking::with(['vendor', 'weddingProfile'])->where('user_id', $client->id)->latest()->get(),
        ]);
    }
}
