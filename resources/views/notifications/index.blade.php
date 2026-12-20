@extends($isAdmin ? 'layouts.admin' : 'layouts.main')

@section('content')
<div class="{{ $isAdmin ? 'max-w-4xl' : 'max-w-4xl mx-auto px-margin-mobile md:px-gutter py-xl md:py-section-desktop' }}">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-xl">
        <div>
            <p class="font-title-caps text-title-caps uppercase text-secondary mb-xs">Pusat Pemberitahuan</p>
            <h1 class="font-headline-lg text-headline-lg md:font-display-lg md:text-display-lg text-primary">Notifikasi Anda</h1>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                @if($unreadCount > 0)
                    Anda memiliki <strong>{{ $unreadCount }}</strong> notifikasi yang belum dibaca.
                @else
                    Semua notifikasi sudah terbaca.
                @endif
            </p>
        </div>
        @if($unreadCount > 0)
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-primary text-primary font-label-md text-label-md hover:bg-primary hover:text-on-primary transition-colors">
                <span class="material-symbols-outlined text-[18px]">done_all</span>
                Tandai Semua Dibaca
            </button>
        </form>
        @endif
    </div>

    @if(session('status'))
    <div class="mb-lg rounded-xl bg-surface-container-low border border-border-subtle px-4 py-3 text-sm text-on-surface">{{ session('status') }}</div>
    @endif

    <div class="space-y-3">
        @forelse($notifications as $notif)
        <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
            @csrf
            <button type="submit"
                    class="w-full text-left rounded-[16px] border p-5 transition-colors flex items-start gap-4 {{ $notif->unread() ? 'bg-surface-white border-primary/40 shadow-sm' : 'bg-surface-white/75 border-border-subtle hover:border-secondary' }}">
                <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 {{ $notif->unread() ? 'bg-primary text-on-primary' : 'bg-surface-variant text-on-surface-variant' }}">
                    <span class="material-symbols-outlined text-[20px]">{{ $notif->data['icon'] ?? 'notifications' }}</span>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="font-headline-sm text-base text-on-surface font-semibold">{{ $notif->data['title'] ?? 'Notifikasi' }}</h2>
                        <div class="flex items-center gap-2 shrink-0">
                            @if($notif->unread())
                            <span class="px-2 py-0.5 rounded-full bg-primary/10 text-primary text-[11px] font-semibold">Baru</span>
                            @endif
                            <span class="text-xs text-on-surface-variant">{{ $notif->created_at->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-1 whitespace-pre-line">{{ $notif->data['message'] ?? '' }}</p>
                    @if(! empty($notif->data['action_url']))
                    <span class="inline-flex items-center gap-1 mt-2 text-xs font-semibold text-primary">
                        {{ $notif->data['meta']['action_label'] ?? 'Buka detail' }} &rarr;
                    </span>
                    @endif
                </div>
            </button>
        </form>
        @empty
        <div class="bg-surface-white border border-border-subtle rounded-[16px] p-10 text-center">
            <span class="material-symbols-outlined text-4xl text-on-surface-variant/50 mb-2">notifications_off</span>
            <p class="font-body-md text-body-md text-on-surface-variant">Belum ada notifikasi yang masuk ke akun Anda.</p>
        </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
    <div class="mt-lg">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
