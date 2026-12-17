<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\InvitationRsvp;
use App\Services\InvitationAccess;
use App\Support\InvitationTemplates;
use Illuminate\View\View;

/**
 * Halaman publik layanan Undangan Digital: penawaran sesuai mode Admin + demo setiap template di frame ponsel.
 */
class InvitationShowcaseController extends Controller
{
    public function index(InvitationAccess $access): View
    {
        return view('undangan.landing', [
            'templates' => InvitationTemplates::TEMPLATES,
            'offer' => $access->publicOffer(),
        ]);
    }

    /** Contoh undangan berisi data fiktif (tidak disimpan ke database) untuk dipratinjau calon pengguna. */
    public function demo(string $template): View
    {
        abort_unless(array_key_exists($template, InvitationTemplates::TEMPLATES), 404);

        $invitation = new Invitation([
            'subdomain' => 'contoh',
            'template_key' => $template,
            'theme_config' => [],
            'layout_sections' => InvitationTemplates::DEFAULT_SECTIONS,
            'opening_title' => 'The Wedding Of',
            'bride_name' => 'Nadia Putri Lestari',
            'bride_nickname' => 'Nadia',
            'bride_parents' => 'Putri dari Bapak Hadi & Ibu Ratna',
            'groom_name' => 'Arga Mahendra',
            'groom_nickname' => 'Arga',
            'groom_parents' => 'Putra dari Bapak Surya & Ibu Wulan',
            'quote_text' => 'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan-pasangan agar kamu cenderung dan merasa tenteram kepadanya.',
            'quote_source' => 'QS. Ar-Rum: 21',
            'opening_message' => 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk hadir di hari bahagia kami.',
            'event_date' => now()->addMonths(3)->startOfDay(),
            'akad_title' => 'Akad Nikah',
            'akad_time' => '08.00 WIB',
            'akad_venue' => 'Masjid Agung',
            'akad_address' => 'Jl. Contoh No. 1, Bandung',
            'resepsi_title' => 'Resepsi Pernikahan',
            'resepsi_time' => '11.00 - 14.00 WIB',
            'resepsi_venue' => 'Grand Ballroom',
            'resepsi_address' => 'Jl. Contoh No. 2, Bandung',
            'love_story' => "Kami bertemu di sebuah acara kampus tahun 2019.\nLima tahun kemudian, kami memutuskan melangkah bersama ke jenjang pernikahan.",
            'gift_bank_name' => 'Bank Contoh',
            'gift_account_number' => '0000000000',
            'gift_account_holder' => 'Nadia Putri',
            'use_personal_photos' => true,
            'cover_photo_url' => asset('images/hero-wedding.jpg'),
            'soundtrack_enabled' => false,
            'is_published' => true,
        ]);

        $rsvps = collect([
            new InvitationRsvp(['guest_name' => 'Rina & Keluarga', 'attendance' => 'hadir', 'guest_count' => 3, 'message' => 'Selamat menempuh hidup baru, semoga sakinah mawaddah warahmah!']),
            new InvitationRsvp(['guest_name' => 'Dimas', 'attendance' => 'hadir', 'guest_count' => 1, 'message' => 'Bahagia selalu untuk kalian berdua.']),
        ]);

        return view('undangan.show', [
            'invitation' => $invitation,
            'album' => null,
            'rsvps' => $rsvps,
            'guestName' => 'Tamu Undangan',
            'isPreview' => false,
            'embed' => true,
            'galleryOnly' => false,
            'rsvpAction' => '#',
            'galleryUrl' => '#',
            'homeUrl' => '#',
            'kalaDemo' => true,
        ]);
    }
}
