<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

/**
 * Pendaftaran langsung bagi calon vendor tanpa harus mendaftar sebagai pengantin terlebih dahulu.
 */
class VendorRegisterController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if ($user = $request->user()) {
            return redirect($user->vendor ? '/mitra' : '/mitra/daftar');
        }

        return view('auth.register-vendor');
    }

    public function store(Request $request): RedirectResponse
    {
        if ($user = $request->user()) {
            return redirect($user->vendor ? '/mitra' : '/mitra/daftar');
        }

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9][0-9 \-]{7,}$/', 'unique:' . User::class],
            'vendor_name' => ['required', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'terms' => ['accepted'],
        ], [
            'terms.accepted' => 'Anda perlu menyetujui Syarat & Ketentuan dan Kebijakan Privasi.',
            'phone.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda hubung, atau + di depan.',
            'phone.unique' => 'Nomor WhatsApp ini sudah terdaftar.',
        ]);

        [$user, $vendor] = DB::transaction(function () use ($data) {
            $phone = ! empty($data['phone']) ? trim($data['phone']) : null;

            $user = User::create([
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'phone' => $phone,
                'password' => Hash::make($data['password']),
            ]);

            $user->roles()->syncWithoutDetaching([
                Role::firstOrCreate(['name' => 'vendor'], ['description' => 'Vendor'])->id,
            ]);

            $vendor = Vendor::create([
                'owner_user_id' => $user->id,
                'name' => $data['vendor_name'],
                'slug' => Vendor::uniqueSlug($data['vendor_name']),
                'phone' => $phone,
                'email' => $user->email,
                'city' => $data['city'],
                'province' => $data['province'] ?? null,
                'address' => $data['address'] ?? null,
                'description' => $data['description'] ?? null,
                'verification_status' => 'pending',
                'status' => 'active',
            ]);

            return [$user, $vendor];
        });

        event(new Registered($user));

        Auth::login($user);

        app(\App\Services\NotificationHub::class)->vendorRegistered($vendor);

        return redirect(route('mitra.dashboard', absolute: false));
    }
}
