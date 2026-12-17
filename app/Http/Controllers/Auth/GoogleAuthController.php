<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Support\GoogleOAuth;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

/**
 * Autentikasi Login & Daftar langsung menggunakan akun Google (Gmail) melalui OAuth 2.0.
 */
class GoogleAuthController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        $mode = in_array($request->query('mode'), ['login', 'customer', 'vendor'], true)
            ? (string) $request->query('mode')
            : 'login';

        $returnRoute = $this->returnRouteFor($mode);

        if (! GoogleOAuth::isConfigured()) {
            return redirect()->route($returnRoute)->withErrors([
                'oauth' => 'Login & daftar lewat Google (Gmail) belum dikonfigurasi. Admin dapat mengisi Google Client ID & Secret di Pengaturan Umum, atau silakan gunakan formulir email di bawah.',
            ]);
        }

        $request->session()->put('google_oauth_mode', $mode);
        GoogleOAuth::applyRuntimeConfig();

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        $mode = (string) $request->session()->pull('google_oauth_mode', 'login');
        $returnRoute = $this->returnRouteFor($mode);

        if (! GoogleOAuth::isConfigured()) {
            return redirect()->route($returnRoute)->withErrors([
                'oauth' => 'Login & daftar lewat Google (Gmail) belum diaktifkan.',
            ]);
        }

        if ($request->filled('error')) {
            return redirect()->route($returnRoute)->withErrors([
                'oauth' => 'Autentikasi Google dibatalkan. Silakan coba lagi atau masuk memakai email.',
            ]);
        }

        GoogleOAuth::applyRuntimeConfig();

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route($returnRoute)->withErrors([
                'oauth' => 'Gagal terhubung dengan akun Google Anda. Silakan coba lagi beberapa saat.',
            ]);
        }

        $googleId = trim((string) $googleUser->getId());
        $email = Str::lower(trim((string) $googleUser->getEmail()));
        $raw = method_exists($googleUser, 'getRaw') ? (array) $googleUser->getRaw() : (array) ($googleUser->user ?? []);
        $emailVerified = (bool) ($raw['email_verified'] ?? $raw['verified_email'] ?? true);

        if ($googleId === '' || $email === '' || ! $emailVerified) {
            return redirect()->route($returnRoute)->withErrors([
                'oauth' => 'Akun Google Anda tidak memiliki alamat email terverifikasi yang valid.',
            ]);
        }

        $user = User::withTrashed()
            ->where(function ($q) use ($googleId, $email) {
                $q->where('google_id', $googleId)
                    ->orWhereRaw('LOWER(email) = ?', [$email]);
            })
            ->first();

        if ($user && ($user->trashed() || $user->isSuspendedOrBlocked())) {
            return redirect()->route($returnRoute)->withErrors([
                'oauth' => $user->trashed()
                    ? 'Akun Anda sedang dinonaktifkan. Hubungi admin untuk bantuan.'
                    : ($user->status === 'suspended'
                        ? 'Akun Anda sedang ditangguhkan oleh admin. Hubungi admin untuk bantuan.'
                        : 'Akun Anda sedang diblokir. Hubungi admin untuk bantuan.'),
            ]);
        }

        $isNewUser = ! $user;

        $user = DB::transaction(function () use ($user, $googleId, $email, $googleUser) {
            $name = trim((string) $googleUser->getName());
            $avatar = trim((string) $googleUser->getAvatar());

            if ($user) {
                $updates = ['last_login_at' => now()];
                if (! filled($user->google_id)) {
                    $updates['google_id'] = $googleId;
                }
                if (! $user->email_verified_at) {
                    $updates['email_verified_at'] = now();
                }
                if (! filled($user->avatar_url) && $avatar !== '') {
                    $updates['avatar_url'] = $avatar;
                }
                $user->update($updates);

                return $user->fresh();
            }

            $created = User::create([
                'full_name' => $name !== '' ? Str::limit($name, 150, '') : Str::before($email, '@'),
                'email' => $email,
                'google_id' => $googleId,
                'avatar_url' => $avatar !== '' ? $avatar : null,
                'password' => null,
                'status' => 'active',
                'email_verified_at' => now(),
                'last_login_at' => now(),
            ]);

            $customerRole = Role::firstOrCreate(['name' => 'customer'], ['description' => 'Customer']);
            $created->roles()->syncWithoutDetaching([$customerRole->id]);

            return $created;
        });

        if ($isNewUser) {
            event(new Registered($user));
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        if ($mode === 'vendor' && ! $user->vendor) {
            return redirect('/mitra/daftar')->with('status', 'Akun Google terhubung! Lengkapi profil usaha vendor Anda di bawah ini.');
        }

        $default = match (true) {
            ! empty($request->session()->get('build_wedding')) => '/checkout',
            $user->hasRole('admin') => route('admin.dashboard', absolute: false),
            $user->hasRole('vendor') => route('mitra.dashboard', absolute: false),
            $isNewUser || $mode === 'customer' => '/',
            default => route('dashboard', absolute: false),
        };

        return redirect()->intended($default);
    }

    private function returnRouteFor(string $mode): string
    {
        return match ($mode) {
            'vendor' => 'vendor.register',
            'customer' => 'register',
            default => 'login',
        };
    }
}
