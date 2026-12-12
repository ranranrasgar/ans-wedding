@php $name = \App\Models\Setting::value('site_name'); @endphp
@extends('legal._layout', [
    'title' => 'Kebijakan Privasi',
    'intro' => "Kebijakan ini menjelaskan data apa yang dikumpulkan {$name}, untuk apa digunakan, dan hak Anda atas data tersebut, sejalan dengan Undang-Undang No. 27 Tahun 2022 tentang Pelindungan Data Pribadi.",
])

@section('legal')
<section>
    <h2>1. Data yang Kami Kumpulkan</h2>
    <ul>
        <li><strong>Akun:</strong> nama lengkap, email, nomor telepon, dan kata sandi (disimpan dalam bentuk terenkripsi satu arah, tidak dapat dibaca oleh siapa pun).</li>
        <li><strong>Profil pernikahan:</strong> nama mempelai, tanggal dan lokasi acara, perkiraan jumlah tamu, anggaran, serta checklist persiapan yang Anda buat.</li>
        <li><strong>Pemesanan dan pembayaran:</strong> layanan yang dipesan, jumlah tagihan, dan status pembayaran. Data kartu atau rekening Anda diproses langsung oleh Midtrans; kami tidak menyimpan nomor kartu.</li>
        <li><strong>Ulasan</strong> yang Anda tulis, beserta nama Anda yang ditampilkan bersama ulasan.</li>
        <li><strong>Data vendor:</strong> nama usaha, kontak, alamat, layanan, foto, dan portofolio.</li>
        <li><strong>Data teknis:</strong> cookie sesi untuk menjaga Anda tetap masuk, serta alamat IP dan jenis peramban yang tercatat saat Anda menggunakan platform.</li>
    </ul>
</section>

<section>
    <h2>2. Penggunaan Data</h2>
    <ul>
        <li>Menjalankan akun, pemesanan, pembayaran, dan checklist Anda.</li>
        <li>Menghubungkan Anda dengan vendor yang Anda pesan.</li>
        <li>Mengirim informasi terkait pemesanan, seperti konfirmasi dan pengingat pembayaran.</li>
        <li>Menjaga keamanan platform dan mencegah penyalahgunaan.</li>
    </ul>
</section>

<section>
    <h2>3. Pembagian Data</h2>
    <ul>
        <li><strong>Vendor yang Anda pesan</strong> menerima nama, kontak, dan detail acara yang diperlukan untuk melaksanakan layanan.</li>
        <li><strong>Midtrans</strong> menerima data yang diperlukan untuk memproses pembayaran.</li>
        <li>Pihak berwenang, bila diwajibkan oleh hukum.</li>
    </ul>
    <p>Kami tidak menjual data pribadi Anda kepada pihak mana pun.</p>
</section>

<section>
    <h2>4. Penyimpanan dan Keamanan</h2>
    <p>Data disimpan selama akun Anda aktif dan selama diperlukan untuk kewajiban hukum, misalnya catatan transaksi. Akses ke data dibatasi sesuai peran (customer, vendor, admin), dan koneksi ke platform dienkripsi.</p>
</section>

<section>
    <h2>5. Hak Anda</h2>
    <ul>
        <li>Melihat dan memperbarui data akun Anda melalui halaman Profil.</li>
        <li>Menghapus akun Anda melalui halaman Profil. Catatan transaksi yang wajib disimpan menurut hukum dapat tetap kami simpan.</li>
        <li>Meminta salinan data atau mengajukan keberatan atas pemrosesan data melalui kontak di bawah.</li>
    </ul>
</section>

<section>
    <h2>6. Perubahan Kebijakan</h2>
    <p>Kebijakan ini dapat diperbarui sewaktu-waktu; tanggal pembaruan tercantum di atas.</p>
</section>
@endsection
