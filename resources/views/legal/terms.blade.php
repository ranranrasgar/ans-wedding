@php
    $name = \App\Models\Setting::value('site_name');
    $dp = \App\Models\Booking::DP_PERCENT;
@endphp
@extends('legal._layout', [
    'title' => 'Syarat & Ketentuan',
    'intro' => "Syarat ini mengatur penggunaan platform {$name} oleh calon pengantin (customer) dan vendor mitra. Dengan membuat akun atau melakukan pemesanan, Anda dianggap telah membaca dan menyetujuinya.",
])

@section('legal')
<section>
    <h2>1. Tentang Layanan</h2>
    <p>{{ $name }} adalah platform yang mempertemukan customer dengan vendor pernikahan. Customer dapat memilih paket siap pakai atau menyusun pernikahan sendiri dari layanan beberapa vendor, lalu memesan dan membayar melalui platform. Layanan di hari acara dilaksanakan oleh vendor yang dipesan.</p>
</section>

<section>
    <h2>2. Akun</h2>
    <ul>
        <li>Anda wajib memberikan data yang benar dan menjaga kerahasiaan kata sandi. Aktivitas di akun Anda menjadi tanggung jawab Anda.</li>
        <li>Satu akun dapat berperan sebagai customer, vendor, atau keduanya sesuai pendaftaran.</li>
        <li>Kami dapat menangguhkan atau memblokir akun yang memberikan data palsu, menyalahgunakan platform, atau melanggar syarat ini.</li>
    </ul>
</section>

<section>
    <h2>3. Pemesanan</h2>
    <ul>
        <li>Pemesanan dibuat untuk tanggal pernikahan tertentu. Fitur cek ketersediaan membantu, tetapi kepastian jadwal baru berlaku setelah pembayaran DP diterima.</li>
        <li>Satu pemesanan berlaku untuk satu vendor. Jika Anda memilih layanan dari beberapa vendor, sistem membuat pemesanan terpisah untuk masing-masing vendor.</li>
        <li>Harga yang tampil adalah harga yang ditetapkan vendor. Penyesuaian di luar layanan yang dipesan disepakati langsung dengan vendor.</li>
    </ul>
</section>

<section>
    <h2>4. Pembayaran</h2>
    <ul>
        <li>Pembayaran diproses oleh Midtrans sebagai penyedia layanan pembayaran. Metode yang tersedia mengikuti yang ditampilkan di halaman pembayaran.</li>
        <li>Pemesanan terkonfirmasi setelah uang muka (DP) sebesar {{ $dp }}% dari total diterima. Tautan pembayaran berlaku 24 jam; setelah itu Anda dapat membuat tautan baru dari halaman pemesanan.</li>
        <li>Sisa tagihan dilunasi sebelum hari acara sesuai jadwal yang tertera di halaman pemesanan.</li>
    </ul>
</section>

<section>
    <h2>5. Pembatalan dan Pengembalian Dana</h2>
    <ul>
        <li>Permintaan pembatalan diajukan kepada kami melalui kontak di bawah dengan menyebutkan nomor pemesanan.</li>
        <li>Besar pengembalian dana bergantung pada jarak waktu ke tanggal acara dan biaya yang sudah dikeluarkan vendor, dan diputuskan bersama vendor. Status pemesanan akan berubah menjadi <em>Dibatalkan</em> atau <em>Dikembalikan</em>.</li>
        <li>Jika vendor membatalkan layanan, Anda berhak atas pengembalian penuh atas pembayaran untuk layanan tersebut.</li>
    </ul>
</section>

<section>
    <h2>6. Ketentuan untuk Vendor</h2>
    <ul>
        <li>Vendor wajib menampilkan informasi layanan, harga, foto, dan portofolio yang benar serta miliknya sendiri.</li>
        <li>Vendor wajib menjaga kalender ketersediaan tetap mutakhir dan melaksanakan layanan sesuai pemesanan yang telah dibayar.</li>
        <li>Kami dapat memverifikasi, menonaktifkan, atau menangguhkan vendor yang tidak memenuhi ketentuan.</li>
    </ul>
</section>

<section>
    <h2>7. Ulasan</h2>
    <p>Ulasan hanya dapat ditulis oleh customer untuk pemesanan yang telah selesai, satu ulasan per pemesanan. Ulasan harus jujur dan tidak memuat kata-kata kasar, data pribadi orang lain, atau promosi. Kami dapat menyembunyikan ulasan yang melanggar.</p>
</section>

<section>
    <h2>8. Konten</h2>
    <p>Merek, logo, dan tampilan platform adalah milik {{ $name }}. Foto dan konten yang diunggah vendor tetap milik vendor; dengan mengunggahnya, vendor mengizinkan kami menampilkannya di platform untuk keperluan promosi layanannya.</p>
</section>

<section>
    <h2>9. Batasan Tanggung Jawab</h2>
    <p>Kami berupaya menjaga platform tetap berjalan dan informasi tetap akurat, namun pelaksanaan layanan pernikahan adalah tanggung jawab vendor. Kami membantu penyelesaian bila terjadi perselisihan antara customer dan vendor.</p>
</section>

<section>
    <h2>10. Perubahan dan Hukum yang Berlaku</h2>
    <p>Syarat ini dapat diperbarui sewaktu-waktu; tanggal pembaruan tercantum di atas. Syarat ini tunduk pada hukum Republik Indonesia.</p>
</section>
@endsection
