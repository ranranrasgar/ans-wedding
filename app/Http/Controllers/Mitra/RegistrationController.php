<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function create(Request $request)
    {
        if ($request->user()->vendor) {
            return redirect('/mitra');
        }

        return view('mitra.daftar');
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if ($user->vendor) {
            return redirect('/mitra');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $vendor = DB::transaction(function () use ($user, $data) {
            // Vendor langsung tampil di katalog; tanda "terverifikasi" diberikan admin setelah ditinjau.
            $vendor = Vendor::create($data + [
                'owner_user_id' => $user->id,
                'slug' => Str::slug($data['name']) . '-' . Str::lower(Str::random(5)),
                'email' => $user->email,
                'status' => 'active',
                'verification_status' => 'pending',
            ]);

            $user->roles()->syncWithoutDetaching([
                Role::firstOrCreate(['name' => 'vendor'], ['description' => 'Vendor Partner'])->id,
            ]);

            return $vendor;
        });

        app(\App\Services\NotificationHub::class)->vendorRegistered($vendor);

        return redirect('/mitra')->with('status', 'Selamat bergabung! Lengkapi layanan Anda agar tampil di katalog.');
    }
}
