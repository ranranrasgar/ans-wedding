<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Vendor;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Pengelolaan profil usaha vendor (logo, sampul, kontak, alamat) dan akun pengelola (PIC & kata sandi).
 */
class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $vendor = $user->vendor;

        return view('mitra.profil', compact('vendor', 'user'));
    }

    public function updateVendor(Request $request): RedirectResponse
    {
        $vendor = $request->user()->vendor;

        $data = $request->validateWithBag('vendorProfile', [
            'name' => ['required', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9][0-9 \-]{7,}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'daily_booking_capacity' => ['nullable', 'integer', 'min:1', 'max:50'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'cover' => ['nullable', 'image', 'max:4096'],
        ], [
            'phone.regex' => 'Nomor telepon vendor hanya boleh berisi angka, spasi, tanda hubung, atau + di depan.',
        ]);

        $payload = [
            'name' => $data['name'],
            'city' => $data['city'],
            'province' => $data['province'] ?? null,
            'address' => $data['address'] ?? null,
            'phone' => ! empty($data['phone']) ? trim($data['phone']) : null,
            'email' => $data['email'] ?? null,
            'website_url' => $data['website_url'] ?? null,
            'description' => $data['description'] ?? null,
            'daily_booking_capacity' => (int) ($data['daily_booking_capacity'] ?? $vendor->daily_booking_capacity ?? 1),
        ];

        if ($data['name'] !== $vendor->name) {
            $payload['slug'] = Vendor::uniqueSlug($data['name'], $vendor->id);
        }

        if ($request->hasFile('logo')) {
            $payload['logo_url'] = ImageUploader::replacePublic($request->file('logo'), 'vendors/logos', $vendor->logo_url, 800, 88);
        } elseif ($request->boolean('remove_logo')) {
            $payload['logo_url'] = null;
        }

        if ($request->hasFile('cover')) {
            $payload['cover_url'] = ImageUploader::replacePublic($request->file('cover'), 'vendors/covers', $vendor->cover_url, 1600, 88);
        } elseif ($request->boolean('remove_cover')) {
            $payload['cover_url'] = null;
        }

        $vendor->update($payload);

        return back()->with('status', 'Profil usaha vendor berhasil diperbarui.');
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validateWithBag('accountProfile', [
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9][0-9 \-]{7,}$/', Rule::unique(User::class)->ignore($user->id)],
        ], [
            'phone.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda hubung, atau + di depan.',
            'phone.unique' => 'Nomor WhatsApp ini sudah digunakan akun lain.',
        ]);

        $emailChanged = $data['email'] !== $user->email;

        $user->update([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => ! empty($data['phone']) ? trim($data['phone']) : null,
            'email_verified_at' => $emailChanged ? null : $user->email_verified_at,
        ]);

        return back()->with('status', 'Data akun pengelola berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('status', 'Kata sandi akun berhasil diperbarui.');
    }
}
