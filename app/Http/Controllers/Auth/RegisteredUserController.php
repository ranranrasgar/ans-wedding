<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9][0-9 \-]{7,}$/', 'unique:'.User::class],
            'wedding_date' => ['nullable', 'date', 'after:today'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'terms' => ['accepted'],
        ], [
            'terms.accepted' => 'Anda perlu menyetujui Syarat & Ketentuan dan Kebijakan Privasi.',
            'phone.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda hubung, atau + di depan.',
            'phone.unique' => 'Nomor WhatsApp ini sudah terdaftar.',
            'wedding_date.after' => 'Tanggal pernikahan harus setelah hari ini.',
        ]);

        $user = User::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->filled('phone') ? trim($request->phone) : null,
            'password' => Hash::make($request->password),
        ]);

        $user->roles()->attach(Role::firstOrCreate(['name' => 'customer'], ['description' => 'Customer']));

        if ($request->filled('wedding_date')) {
            $user->weddingProfiles()->create(['wedding_date' => $request->wedding_date]);
        }

        event(new Registered($user));

        Auth::login($user);

        $default = ! empty($request->session()->get('build_wedding'))
            ? '/checkout'
            : route('dashboard', absolute: false);

        return redirect()->intended($default);
    }
}
