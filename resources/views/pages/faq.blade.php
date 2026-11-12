@extends('layouts.app')

@section('title', 'Pertanyaan yang Sering Ditanyakan')

@push('style')
    <style>
        .faq-section .section-lead {
            margin-bottom: 1.5rem;
        }

        .faq-accordion .card {
            margin-bottom: 0.75rem;
            border: 1px solid #e4e6fc;
            border-radius: 6px;
            box-shadow: none;
        }

        .faq-accordion .card-header {
            padding: 0;
            background: #fff;
            border-bottom: 0;
        }

        .faq-question {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.25rem;
            color: #34395e;
            font-size: 1rem;
            font-weight: 600;
            text-align: left;
            text-decoration: none !important;
            white-space: normal;
        }

        .faq-question:hover,
        .faq-question:focus {
            color: #6777ef;
        }

        .faq-question .fa-chevron-down {
            margin-left: 1rem;
            color: #98a6ad;
            font-size: 0.8rem;
            transition: transform 0.2s ease;
        }

        .faq-question[aria-expanded="true"] .fa-chevron-down {
            transform: rotate(180deg);
        }

        .faq-answer {
            padding: 0 1.25rem 1.25rem;
            color: #6c757d;
            line-height: 1.7;
        }

        .faq-answer p:last-child {
            margin-bottom: 0;
        }
    </style>
@endpush

@section('main')
    <div class="main-content faq-section">
        <section class="section">
            <div class="section-header">
                <h1>FAQ</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></div>
                    <div class="breadcrumb-item active">FAQ</div>
                </div>
            </div>

            <div class="p-1">
                <p>
                    Temukan jawaban dari apa yang ingin anda tanyakan.
                </p>
            </div>

            <div class="section-body">
                <div id="accordion">
                    <div class="accordion">
                        <div class="accordion-header collapsed" role="button" data-toggle="collapse"
                            data-target="#panel-body-1" aria-expanded="false">
                            <h4>Bagaimana cara mengikuti sebuah kelas?</h4>
                        </div>
                        <div class="accordion-body collapse" id="panel-body-1" data-parent="#accordion" style="">
                            <p class="mb-0">Buka halaman kelas yang diinginkan dan ikuti proses pendaftaran yang
                                tersedia.
                                Kelas akan dapat diakses melalui menu <strong>Kelas Saya</strong> setelah pendaftaran
                                berhasil.</p>
                        </div>
                    </div>
                    <div class="accordion">
                        <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-2">
                            <h4>Bagaimana jika pembayaran kelas belum terkonfirmasi?</h4>
                        </div>
                        <div class="accordion-body collapse" id="panel-body-2" data-parent="#accordion">
                            <p class="mb-0">Pastikan pembayaran dilakukan sesuai instruksi pada halaman checkout. Jika
                                status
                                pendaftaran belum berubah setelah pembayaran, simpan bukti transaksi dan hubungi
                                pengelola melalui kanal kontak resmi yang tersedia.</p>
                        </div>
                    </div>
                    <div class="accordion">
                        <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-3">
                            <h4>Di mana saya bisa membuka materi kelas?</h4>
                        </div>
                        <div class="accordion-body collapse" id="panel-body-3" data-parent="#accordion">
                            <p class="mb-0">Masuk ke akun yang terdaftar, buka menu <strong>Kelas Saya</strong>, lalu
                                pilih kelas.
                                Materi tersedia di halaman belajar kelas tersebut.</p>
                        </div>
                    </div>
                    <div class="accordion">
                        <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-4">
                            <h4>Bagaimana cara mengerjakan kuis?</h4>
                        </div>
                        <div class="accordion-body collapse" id="panel-body-4" data-parent="#accordion">
                            <p class="mb-0">Jika sebuah materi memiliki kuis, tombol untuk memulai kuis akan tersedia pada
                                halaman
                                materi tersebut. Tekan tombol itu untuk membuka dan mengerjakan kuis.</p>
                        </div>
                    </div>
                    <div class="accordion">
                        <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-5">
                            <h4>Mengapa saya tidak saya bisa mengakses latihan?</h4>
                        </div>
                        <div class="accordion-body collapse" id="panel-body-5" data-parent="#accordion">
                            <p class="mb-0">Jika sebelumnya akun anda belum terverifikasi, maka Anda perlu memverifikasi
                                akun terlebih dahulu. Cek inbox pada email yang anda gunakan untuk mendaftar akun.</p>
                        </div>
                    </div>
                    <div class="accordion">
                        <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-6">
                            <h4>Mengapa saya tidak menerima email verifikasi?</h4>
                        </div>
                        <div class="accordion-body collapse" id="panel-body-6" data-parent="#accordion">
                            <p class="mb-0">Pastikan email yang anda daftarkan valid dan bisa diakses. Cek email yang anda
                                dafatarkan pada menu <b>Profil</b>. Jika alamat emailnya benar namun anda tidak menerima
                                email, periksa juga di menu <b>Spam</b>.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
