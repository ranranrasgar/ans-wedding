{{-- Tombol mulai chat. Param: $type (support|vendor), $vendorId (opsional), $bookingId (opsional), $label --}}
@php $btn = 'display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:999px;border:1px solid #E3D4D6;background:#fff;color:#470519;font-size:13px;font-weight:600'; @endphp
@auth
<form method="POST" action="{{ route('chat.start') }}" class="inline-flex">
    @csrf
    <input type="hidden" name="type" value="{{ $type }}">
    @if(! empty($vendorId))<input type="hidden" name="vendor_id" value="{{ $vendorId }}">@endif
    @if(! empty($bookingId))<input type="hidden" name="booking_id" value="{{ $bookingId }}">@endif
    <button type="submit" style="{{ $btn }}"><span class="material-symbols-outlined" style="font-size:19px">{{ $type === 'support' ? 'support_agent' : 'chat' }}</span>{{ $label }}</button>
</form>
@else
<a href="{{ route('login') }}" style="{{ $btn }}"><span class="material-symbols-outlined" style="font-size:19px">chat</span>{{ $label }}</a>
@endauth
