{{-- Lonceng notifikasi In-App bersama. Param: $variant ('desktop' | 'admin' | 'mobile') --}}
@auth
@php
    $bellVariant = $variant ?? 'desktop';
    $bellUser = auth()->user();
    $bellUnread = $bellUser->unreadNotifications()->count();
    $bellBadge = $bellUnread > 99 ? '99+' : (string) $bellUnread;
@endphp

@if($bellVariant === 'mobile')
    <a href="{{ route('notifications.index') }}" class="ma-iconbtn" aria-label="Notifikasi">
        <span class="material-symbols-outlined">notifications</span>
        @if($bellUnread > 0)
            <span style="position:absolute;top:5px;right:4px;min-width:16px;height:16px;padding:0 4px;border-radius:999px;background:#6F1D33;color:#fff;font-size:10px;line-height:16px;font-weight:700;text-align:center">{{ $bellBadge }}</span>
        @endif
    </a>
@else
    @php $bellRecent = $bellUser->notifications()->latest()->limit(5)->get(); @endphp
    <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
        <button type="button" @click="open = !open" aria-label="Notifikasi" :aria-expanded="open"
                class="relative p-2 rounded-full text-on-surface-variant hover:text-[#470519] hover:bg-surface-variant transition-colors flex items-center justify-center">
            <span class="material-symbols-outlined {{ $bellVariant === 'admin' ? 'text-[22px]' : '' }}">notifications</span>
            @if($bellUnread > 0)
                <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#6F1D33] text-white text-[10px] font-bold leading-[18px] text-center shadow-sm">
                    {{ $bellBadge }}
                </span>
            @endif
        </button>

        <div x-show="open" x-cloak x-transition
             class="absolute right-0 mt-2 w-80 sm:w-96 bg-surface-white rounded-2xl shadow-xl border border-border-subtle z-50 overflow-hidden text-left">
            <div class="px-4 py-3 border-b border-border-subtle flex items-center justify-between gap-2 bg-[#fbf9f9]">
                <span class="font-label-md text-[13px] font-semibold text-on-surface">Notifikasi @if($bellUnread > 0)({{ $bellUnread }} baru)@endif</span>
                @if($bellUnread > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="text-[11px] font-semibold text-primary hover:underline">Tandai semua dibaca</button>
                </form>
                @endif
            </div>

            <div class="max-h-80 overflow-y-auto divide-y divide-border-subtle">
                @forelse($bellRecent as $notif)
                <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-3 flex items-start gap-3 hover:bg-surface transition-colors {{ $notif->unread() ? 'bg-[#FFF8F8]' : 'bg-surface-white' }}">
                        <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5 {{ $notif->unread() ? 'text-primary' : 'text-on-surface-variant' }}">
                            {{ $notif->data['icon'] ?? 'notifications' }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[13px] font-semibold text-on-surface truncate">{{ $notif->data['title'] ?? 'Notifikasi' }}</p>
                                @if($notif->unread())<span class="w-2 h-2 rounded-full bg-primary shrink-0"></span>@endif
                            </div>
                            <p class="text-[12px] text-on-surface-variant line-clamp-2 mt-0.5">{{ $notif->data['message'] ?? '' }}</p>
                            <p class="text-[11px] text-on-surface-variant/75 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                        </div>
                    </button>
                </form>
                @empty
                <div class="px-4 py-8 text-center text-[13px] text-on-surface-variant">
                    Belum ada notifikasi.
                </div>
                @endforelse
            </div>

            <a href="{{ route('notifications.index') }}" class="block text-center py-2.5 text-[12px] font-semibold text-primary bg-[#fbf9f9] border-t border-border-subtle hover:underline">
                Lihat semua notifikasi &rarr;
            </a>
        </div>
    </div>
@endif
@endauth
