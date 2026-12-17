@extends('admin.settings.layout')

@section('settings_title', 'Manajemen User')
@section('settings_subtitle', 'Atur peran dan status akun. User mendaftar sendiri lewat halaman Daftar.')

@section('settings_content')
@php
    $field = 'px-4 py-2 rounded-full bg-surface-white border border-border-subtle focus:outline-none focus:border-[#6F1D33] text-[13px]';
    $statusTone = ['active' => 'ok', 'pending' => 'warn', 'suspended' => 'bad', 'blocked' => 'bad'];
@endphp
@include('admin._flash')

<form method="GET" class="flex flex-wrap gap-3 mb-6">
    <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama atau email..." class="{{ $field }} w-64">
    <select name="peran" class="{{ $field }}">
        <option value="">Semua peran</option>
        @foreach($roles as $role)
        <option value="{{ $role->name }}" @selected(($filters['peran'] ?? '') === $role->name)>{{ ucfirst($role->name) }}</option>
        @endforeach
    </select>
    <button class="px-5 py-2 rounded-full bg-[#6F1D33] text-white text-[13px] font-semibold">Terapkan</button>
    @if(array_filter($filters))
    <a href="{{ route('admin.settings.users') }}" class="px-3 py-2 text-[13px] text-on-surface-variant hover:text-[#6F1D33]">Reset</a>
    @endif
</form>

<div class="bg-surface-white border border-border-subtle rounded-2xl p-6 overflow-x-auto">
    <table class="w-full text-left text-[13px] min-w-[700px]">
        <thead>
            <tr class="text-[11px] uppercase tracking-wider text-on-surface-variant border-b border-border-subtle">
                <th class="py-3 pr-4 font-semibold">Nama & Email</th>
                <th class="py-3 pr-4 font-semibold">Status</th>
                <th class="py-3 font-semibold">Peran & Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr class="border-b border-border-subtle last:border-0 align-top">
                <td class="py-3 pr-4">
                    <p class="font-semibold text-on-surface">{{ $user->full_name ?: '-' }}</p>
                    <p class="text-on-surface-variant">{{ $user->email }}</p>
                    <p class="text-on-surface-variant text-[11px]">Terdaftar {{ $user->created_at->translatedFormat('d M Y') }}</p>
                </td>
                <td class="py-3 pr-4">@include('admin._badge', ['text' => $statuses[$user->status] ?? $user->status, 'tone' => $statusTone[$user->status] ?? 'muted'])</td>
                <td class="py-3">
                    <form method="POST" action="{{ route('admin.settings.users.update', $user->id) }}" class="flex flex-wrap items-center gap-3">
                        @csrf @method('PATCH')
                        @foreach($roles as $role)
                        <label class="flex items-center gap-1 text-[12px]">
                            <input type="checkbox" name="roles[]" value="{{ $role->name }}" @checked($user->roles->contains('id', $role->id))> {{ ucfirst($role->name) }}
                        </label>
                        @endforeach
                        <select name="status" class="px-2 py-1 rounded-lg border border-border-subtle text-[12px]" aria-label="Status {{ $user->email }}">
                            @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" @selected($user->status === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button class="px-3 py-1 rounded-full bg-[#6F1D33] text-white text-[12px] font-semibold">Simpan</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" class="py-6 text-center text-on-surface-variant">Tidak ada user yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $users->links() }}</div>
@endsection
