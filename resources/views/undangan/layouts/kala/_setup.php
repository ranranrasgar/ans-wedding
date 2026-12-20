<?php
/**
 * Data bersama untuk semua template Kala (Pro); di-include dari tiap layout agar variabelnya ada di cakupan view.
 *
 * Variabel berasal dari view pemanggil (resources/views/undangan/show.blade.php):
 *
 * @var \App\Models\Invitation $invitation
 * @var bool $showPhotos
 * @var \Illuminate\Support\Collection<int, \App\Models\AlbumMedia> $galleryPhotos
 * @var string $layoutKey
 */
if (! isset($invitation)) {
    return;
}

$showPhotos ??= (bool) $invitation->use_personal_photos;
$galleryPhotos ??= collect();
$layoutKey ??= 'classic';

    $date = $invitation->event_date;
    $kalaDemo = ! empty($kalaDemo);
    $sectionsOn = collect($invitation->orderedSections())->where('enabled', true)->pluck('key')->all();
    $on = fn (string $key) => in_array($key, $sectionsOn, true);
    $sectionOrder = collect($invitation->orderedSections())->pluck('key')->values()->flip()->map(fn ($i) => $i + 1)->all();
    $secOrd = fn (string $key) => $sectionOrder[$key] ?? 99;

    $akadTime = $invitation->akad_time ?: ($invitation->resepsi_time ?: '');
    $resepsiTime = $invitation->resepsi_time ?: $akadTime;
    $venueName = $invitation->akad_venue ?: ($invitation->resepsi_venue ?: 'Lokasi Acara');
    $venueAddress = $invitation->akad_address ?: ($invitation->resepsi_address ?: '');
    $venueAddressFull = trim($venueName . ($venueAddress ? ', ' . $venueAddress : ''));

    $eventList = collect([
        ['title' => $invitation->akad_title ?: 'Akad Nikah', 'time' => $invitation->akad_time, 'venue' => $invitation->akad_venue, 'address' => $invitation->akad_address],
        ['title' => $invitation->resepsi_title ?: 'Resepsi', 'time' => $invitation->resepsi_time, 'venue' => $invitation->resepsi_venue, 'address' => $invitation->resepsi_address],
    ])->filter(fn ($e) => filled($e['time']) || filled($e['venue']))->values()->all();
    // Kartu lokasi desain hanya memuat satu tempat; tampilkan rincian kedua acara bila tempatnya berbeda.
    $hasSecondEvent = filled($invitation->resepsi_venue) && filled($invitation->akad_venue)
        && mb_strtolower(trim($invitation->resepsi_venue)) !== mb_strtolower(trim($invitation->akad_venue));
    $eventSummary = collect($eventList)->map(fn ($e) => $e['title'] . ($e['time'] ? ': ' . $e['time'] : ''))->implode(' · ')
        . ($venueAddress ? '. ' . $venueAddress : '');

    $cityLabel = (function () use ($invitation) {
        foreach ([$invitation->akad_address, $invitation->resepsi_address] as $address) {
            $parts = array_values(array_filter(array_map('trim', explode(',', (string) $address))));
            if ($parts) {
                return end($parts);
            }
        }
        return 'Indonesia';
    })();

    $countdownTime = preg_match('/(\d{1,2})[.:](\d{2})/', (string) $invitation->akad_time, $tm) ? sprintf('%02d:%s', $tm[1], $tm[2]) : '09:00';
    $countdownTarget = ($date ?? now())->format('Y-m-d') . 'T' . $countdownTime . ':00';

    $gallerySlots = ($showPhotos ? $galleryPhotos->reject(fn ($p) => $p->isVideo())->pluck('url')->values()->all() : []);
    if (! $gallerySlots && $kalaDemo) {
        $kalaSlug = \Illuminate\Support\Str::after($layoutKey, 'kala.');
        $gallerySlots = collect(range(4, 7))->map(fn ($n) => asset("invitation-templates/kala/{$kalaSlug}/{$n}.webp"))->all();
    }
    $galleryTotal = $showPhotos && $galleryPhotos->isNotEmpty() ? $galleryPhotos->count() : count($gallerySlots);
