{{-- Form RSVP bersama; tiap layout memberi kelas gaya sendiri lewat $fieldClass, $buttonClass, $formClass --}}
<form method="POST" action="{{ $rsvpAction }}" class="{{ $formClass ?? '' }}">
    @csrf
    <input name="guest_name" value="{{ old('guest_name', $guestName) }}" required placeholder="Nama Lengkap Anda *" class="{{ $fieldClass }}">
    <select name="attendance" class="{{ $fieldClass }}">
        @foreach(\App\Models\InvitationRsvp::ATTENDANCE_LABELS as $ak => $al)
        <option value="{{ $ak }}">{{ $al }}</option>
        @endforeach
    </select>
    <input type="number" name="guest_count" min="1" max="20" value="1" class="{{ $fieldClass }}" title="Jumlah Tamu" aria-label="Jumlah Tamu">
    <textarea name="message" rows="3" placeholder="Tuliskan ucapan & doa restu..." class="{{ $fieldClass }}"></textarea>
    <button type="submit" class="{{ $buttonClass }}">{{ $buttonLabel ?? 'Kirim Konfirmasi & Ucapan' }}</button>
</form>
