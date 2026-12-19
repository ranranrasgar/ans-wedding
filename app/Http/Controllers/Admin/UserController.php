<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public const STATUS = ['active' => 'Aktif', 'pending' => 'Menunggu', 'suspended' => 'Ditangguhkan', 'blocked' => 'Diblokir'];

    public function index(Request $request)
    {
        $roles = Role::orderBy('name')->get();

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'peran' => ['nullable', Rule::in($roles->pluck('name'))],
        ]);

        $users = User::with('roles')
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('full_name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")))
            ->when($filters['peran'] ?? null, fn ($q, $role) => $q->whereHas('roles', fn ($r) => $r->where('name', $role)))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.settings.users', [
            'users' => $users,
            'roles' => $roles,
            'filters' => $filters,
            'statuses' => self::STATUS,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'roles' => ['array'],
            'roles.*' => ['string', Rule::exists('roles', 'name')],
            'status' => ['required', Rule::in(array_keys(self::STATUS))],
        ]);
        $user = User::findOrFail($id);
        $roles = $data['roles'] ?? [];

        if ($user->is($request->user()) && (! in_array('admin', $roles, true) || $data['status'] !== 'active')) {
            return back()->with('error', 'Anda tidak bisa mencabut akses admin atau menonaktifkan akun Anda sendiri.');
        }

        $previousRoles = $user->roles()->pluck('name')->sort()->values()->all();
        $nextRoles = collect($roles)->sort()->values()->all();

        $user->roles()->sync(Role::whereIn('name', $roles)->pluck('id'));
        $user->update(['status' => $data['status']]);

        if ($user->isSuspendedOrBlocked() || $previousRoles !== $nextRoles) {
            $user->revokeSessions();
        }

        return back()->with('status', ($user->full_name ?: $user->email) . ' diperbarui.');
    }
}
