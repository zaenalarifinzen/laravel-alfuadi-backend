@extends('layouts.app')

@section('title', 'Kebijakan Privasi')

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Kebijakan Privasi</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></div>
                    <div class="breadcrumb-item active">Kebijakan Privasi</div>
                </div>
            </div>

            <div class="section-body">
                <div class="mb-12">
                    <p>
                        Dengan menggunakan situs ini, Anda memahami praktik pengelolaan informasi yang dijelaskan di
                        bawah. Jika Anda tidak setuju, mohon hentikan penggunaan fitur yang memerlukan informasi
                        tersebut.
                    </p>

                    <h5 class="mt-4">Informasi yang kami kelola</h5>
                    <p>Informasi dapat mencakup:</p>
                    <ul>
                        <li>
                            <strong>Informasi akun:</strong> nama, alamat email, nomor telepon, dan informasi
                            autentikasi yang diperlukan untuk membuat serta mengelola akun.
                        </li>
                        <li>
                            <strong>Aktivitas pembelajaran:</strong> kelas yang diikuti, materi yang ditandai selesai,
                            jawaban latihan atau kuis, dan ulasan yang Anda kirimkan.
                        </li>
                        <li>
                            <strong>Informasi transaksi:</strong> identitas pembeli, email, nomor telepon, kelas yang
                            dipesan, kode transaksi, nominal, metode, dan status pembayaran. Informasi rekening yang
                            ditampilkan pada instruksi transfer digunakan untuk membantu proses pembayaran.
                        </li>
                        <li>
                            <strong>Informasi teknis dan penggunaan:</strong> data yang dikirim browser ketika
                            mengakses situs, seperti alamat IP, jenis perangkat atau browser, halaman yang dibuka,
                            serta informasi diagnostik dan penggunaan yang dikumpulkan melalui layanan analitik atau
                            pemantauan.
                        </li>
                    </ul>

                    <h5 class="mt-4">Tujuan penggunaan informasi</h5>
                    <p>Informasi digunakan untuk:</p>
                    <ul>
                        <li>membuat dan mengamankan akun serta memverifikasi alamat email;</li>
                        <li>memberikan akses ke kelas, materi, latihan, kuis, dan fitur terkait;</li>
                        <li>mencatat pendaftaran, memproses dan memverifikasi transaksi, serta memberikan bantuan;</li>
                        <li>menampilkan progres belajar yang tersimpan pada akun Anda;</li>
                        <li>menjaga, menganalisis, dan memperbaiki kinerja serta keamanan layanan.</li>
                    </ul>

                    <h5 class="mt-4">Layanan pihak ketiga</h5>
                    <p>
                        Situs ini memuat Google Analytics untuk analisis penggunaan dan Sentry untuk pemantauan
                        kesalahan atau kinerja. Layanan tersebut dapat menerima informasi teknis tentang kunjungan
                        Anda. Pada halaman yang mendukungnya, informasi akun seperti identitas pengguna, nama, atau
                        email juga dapat dikirim ke Sentry untuk membantu mendiagnosis masalah. Penggunaan informasi
                        oleh penyedia tersebut mengikuti kebijakan privasi masing-masing.
                    </p>

                    <h5 class="mt-4">Cookies dan penyimpanan browser</h5>
                    <p>
                        Situs dapat menggunakan cookie atau penyimpanan browser yang diperlukan untuk sesi login,
                        keamanan permintaan, preferensi, dan fungsi layanan. Layanan analitik pihak ketiga juga dapat
                        menggunakan teknologi serupa. Anda dapat mengatur browser untuk membatasi cookie, tetapi
                        beberapa fitur situs mungkin tidak berfungsi dengan baik.
                    </p>

                    <h5 class="mt-4">Penyimpanan dan keamanan</h5>
                    <p>
                        Kami menerapkan langkah-langkah yang wajar untuk melindungi informasi dari akses atau
                        perubahan yang tidak sah. Tidak ada metode penyimpanan maupun pengiriman melalui internet
                        yang dapat dijamin sepenuhnya aman. Informasi disimpan selama diperlukan untuk menyediakan
                        layanan, mengelola akun dan transaksi, serta memenuhi kewajiban yang berlaku.
                    </p>

                    <h5 class="mt-4">Hak dan pilihan Anda</h5>
                    <p>
                        Anda dapat memperbarui informasi akun melalui fitur profil yang tersedia. Untuk meminta
                        akses, koreksi, atau penghapusan informasi, atau menyampaikan pertanyaan tentang kebijakan
                        ini, silakan hubungi kami melalui halaman <a href="{{ route('contact') }}">Kontak</a>.
                        Permintaan dapat memerlukan verifikasi dan mungkin dibatasi apabila informasi masih
                        diperlukan untuk keamanan, penyelesaian transaksi, atau kewajiban yang berlaku.
                    </p>

                    <h5 class="mt-4">Perubahan kebijakan</h5>
                    <p>
                        Kebijakan ini dapat diperbarui ketika layanan atau cara pengelolaan informasi berubah.
                        Versi terbaru akan ditampilkan di halaman ini. Kami menganjurkan Anda meninjau halaman ini
                        secara berkala.
                    </p>
                </div>
            </div>
        </section>
    </div>
@endsection
