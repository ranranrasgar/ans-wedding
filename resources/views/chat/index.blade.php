@extends($layout)

@section('content')
@php
    $myRole = $scope;
    $title = ['customer' => 'Pesan', 'vendor' => 'Pesan Customer', 'admin' => 'Pesan Support'][$scope];
@endphp
<style>
    .ch { display: grid; gap: 16px; min-height: 60vh; }
    @media (min-width: 900px) { .ch { grid-template-columns: 320px minmax(0, 1fr); } }
    .ch-list, .ch-room { background: #fff; border: 1px solid #EFE5E6; border-radius: 18px; overflow: hidden; }
    .ch-item { display: flex; gap: 12px; align-items: center; padding: 14px 16px; border-bottom: 1px solid #F3ECEC; }
    .ch-item.on { background: #FBF5F5; }
    .ch-av { width: 40px; height: 40px; border-radius: 50%; flex-shrink: 0; display: flex; align-items: center; justify-content: center; background: #F3E9EA; color: #470519; font-family: 'Playfair Display', serif; }
    .ch-room { display: flex; flex-direction: column; height: min(72vh, 680px); }
    .ch-head { padding: 14px 18px; border-bottom: 1px solid #F3ECEC; }
    .ch-msgs { flex: 1; overflow-y: auto; padding: 18px; display: flex; flex-direction: column; gap: 10px; background: #FFFBFB; }
    .ch-b { max-width: 78%; padding: 10px 14px; border-radius: 16px; font-size: 14px; line-height: 1.5; white-space: pre-wrap; word-wrap: break-word; }
    .ch-b.me { align-self: flex-end; background: #470519; color: #fff; border-bottom-right-radius: 4px; }
    .ch-b.them { align-self: flex-start; background: #fff; border: 1px solid #EFE5E6; color: #2a1c1f; border-bottom-left-radius: 4px; }
    .ch-b small { display: block; font-size: 10.5px; opacity: .7; margin-top: 4px; }
    .ch-form { display: flex; gap: 8px; padding: 12px; border-top: 1px solid #F3ECEC; }
    .ch-form textarea { flex: 1; resize: none; border: 1px solid #EDE2E3; border-radius: 14px; padding: 10px 12px; font-size: 14px; outline: none; }
    .ch-form button { width: 46px; border-radius: 14px; background: #470519; color: #fff; border: 0; }
    @media (max-width: 899px) { .ch.has-active .ch-list { display: none; } .ch:not(.has-active) .ch-room { display: none; } }
</style>
<div class="{{ $scope === 'admin' ? '' : 'max-w-container-max mx-auto px-margin-mobile md:px-gutter py-xl' }}">
    @if($vendor)@include('mitra._nav', ['vendor' => $vendor])@endif
    <div class="flex flex-wrap justify-between items-end gap-3 mb-4">
        <div>
            <h1 class="font-headline-lg text-headline-lg text-primary" style="font-family:'Playfair Display',serif">{{ $title }}</h1>
            @if($scope === 'customer')<p class="text-on-surface-variant" style="font-size:13px">Tanya Ans Wedding Support soal booking, pembayaran, atau komplain. Chat vendor bisa dimulai dari halaman vendor.</p>@endif
        </div>
        @if($scope === 'customer')
        <form method="POST" action="{{ route('chat.start') }}">@csrf<input type="hidden" name="type" value="support">
            <button style="display:inline-flex;align-items:center;gap:6px;padding:10px 18px;border-radius:999px;background:#470519;color:#fff;font-size:13px;font-weight:600"><span class="material-symbols-outlined" style="font-size:18px">support_agent</span>Hubungi Support</button>
        </form>
        @endif
    </div>

    <div class="ch {{ $active ? 'has-active' : '' }}">
        <div class="ch-list">
            @forelse($conversations as $c)
            @php $unread = $c->unreadCountFor($myRole); @endphp
            <a href="{{ route($routes['show'], $c->id) }}" class="ch-item {{ $active && $active->id === $c->id ? 'on' : '' }}">
                <span class="ch-av">{{ mb_strtoupper(mb_substr($c->titleFor($myRole), 0, 1)) }}</span>
                <span style="min-width:0;flex:1">
                    <span style="display:flex;justify-content:space-between;gap:8px"><strong style="font-size:14px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $c->titleFor($myRole) }}</strong>
                        <small style="color:#8a7a7d;white-space:nowrap">{{ $c->last_message_at?->diffForHumans(short: true) }}</small></span>
                    <span style="display:flex;justify-content:space-between;gap:8px;font-size:12.5px;color:#8a7a7d">
                        <span style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $c->latestMessage?->body ?? 'Belum ada pesan' }}</span>
                        @if($unread)<span style="flex-shrink:0;min-width:20px;height:20px;border-radius:10px;background:#470519;color:#fff;font-size:11px;display:flex;align-items:center;justify-content:center;padding:0 6px">{{ $unread }}</span>@endif
                    </span>
                </span>
            </a>
            @empty
            <p style="padding:24px;text-align:center;color:#8a7a7d;font-size:13px">Belum ada percakapan.</p>
            @endforelse
        </div>

        <div class="ch-room">
            @if($active)
            <div class="ch-head flex items-center gap-3">
                <a href="{{ route($routes['index']) }}" class="lg:hidden material-symbols-outlined" style="color:#470519" aria-label="Kembali">arrow_back</a>
                <div style="min-width:0">
                    <p style="font-weight:600">{{ $active->titleFor($myRole) }}</p>
                    <p style="font-size:12px;color:#8a7a7d">
                        {{ $active->type === 'support' ? 'Ans Wedding Support' : 'Chat vendor' }}
                        @if($active->booking) · Booking {{ $active->booking->booking_number }}@endif
                        @if($scope !== 'customer' && $active->customer?->email) · {{ $active->customer->email }}@endif
                    </p>
                </div>
            </div>
            <div class="ch-msgs" x-data="chatRoom({ me: @js($myRole), poll: @js(route($routes['poll'], $active->id)), send: @js(route($routes['send'], $active->id)),
                    initial: @js($active->messages->map->toChatArray()->values()) })" x-init="start()" x-ref="box">
                <template x-if="!messages.length"><p style="margin:auto;color:#8a7a7d;font-size:13px">Tulis pesan pertama Anda.</p></template>
                <template x-for="m in messages" :key="m.id">
                    <div class="ch-b" :class="m.role === me ? 'me' : 'them'"><span x-text="m.body"></span><small x-text="(m.role === me ? '' : m.name + ' · ') + m.time"></small></div>
                </template>
            </div>
            <form class="ch-form" method="POST" action="{{ route($routes['send'], $active->id) }}"
                  x-data @submit.prevent="$dispatch('chat-send', { el: $el })">
                @csrf
                <textarea name="body" rows="1" required maxlength="3000" placeholder="Tulis pesan…" @keydown.enter.prevent="if (!$event.shiftKey) $dispatch('chat-send', { el: $el.form })"></textarea>
                <button type="submit" aria-label="Kirim"><span class="material-symbols-outlined">send</span></button>
            </form>
            @else
            <div style="margin:auto;text-align:center;color:#8a7a7d;padding:40px">
                <span class="material-symbols-outlined" style="font-size:40px;font-variation-settings:'wght' 300;color:#470519">forum</span>
                <p style="margin-top:6px">Pilih percakapan untuk mulai membaca.</p>
            </div>
            @endif
        </div>
    </div>
</div>
<script>
function chatRoom(o) {
    return {
        me: o.me, messages: o.initial, timer: null, sending: false,
        last() { return this.messages.length ? this.messages[this.messages.length - 1].ts : 0 },
        scroll() { this.$nextTick(() => { if (this.$refs.box) this.$refs.box.scrollTop = this.$refs.box.scrollHeight }) },
        start() {
            this.scroll();
            window.addEventListener('chat-send', (e) => this.send(e.detail.el));
            this.timer = setInterval(() => this.fetchNew(), 5000);
        },
        async fetchNew() {
            try {
                const r = await fetch(o.poll + '?after=' + this.last(), { headers: { 'Accept': 'application/json' } });
                if (!r.ok) return;
                const d = await r.json();
                const known = new Set(this.messages.map(m => m.id));
                const fresh = d.messages.filter(m => !known.has(m.id));
                if (fresh.length) { this.messages.push(...fresh); this.scroll(); }
            } catch (e) {}
        },
        async send(form) {
            if (this.sending) return;
            const ta = form.querySelector('textarea'); const body = ta.value.trim(); if (!body) return;
            this.sending = true; ta.value = '';
            try {
                const f = new FormData(); f.append('body', body);
                const r = await fetch(o.send, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }, body: f });
                if (r.ok) { const d = await r.json(); this.messages.push(d.message); this.scroll(); } else { ta.value = body; alert('Pesan gagal dikirim.'); }
            } catch (e) {
                ta.value = body; alert('Koneksi bermasalah. Pesan gagal dikirim.');
            } finally {
                this.sending = false; ta.focus();
            }
        },
    };
}
</script>
@endsection
