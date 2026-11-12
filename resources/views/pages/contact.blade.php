@extends('layouts.app')

@section('title', 'Kontak')

@push('style')
    <style>
        .contact-card {
            height: 100%;
            border: 1px solid #e4e6fc;
            border-radius: 8px;
            box-shadow: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .contact-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        .contact-card-link {
            display: block;
            height: 100%;
            color: inherit;
            text-decoration: none !important;
        }

        .contact-card-link:hover {
            color: inherit;
        }

        .contact-icon {
            display: inline-flex;
            width: 48px;
            height: 48px;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            border-radius: 50%;
            background: rgba(103, 119, 239, 0.1);
            color: #6777ef;
            font-size: 1.25rem;
        }
    </style>
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Kontak</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></div>
                    <div class="breadcrumb-item active">Kontak</div>
                </div>
            </div>

            <div class="section-body">
                <h2 class="section-title">Hubungi Al-Fuadi</h2>
                <p class="section-lead">
                    Ada pertanyaan atau masukan? Hubungi kami melalui kanal resmi berikut.
                </p>

                <div class="row">
                    <div class="col-12 col-md-4 mb-4">
                        <a class="contact-card-link" href="https://www.instagram.com/ngajifuadi/"
                            target="_blank" rel="noopener noreferrer">
                            <div class="card contact-card">
                                <div class="card-body text-center">
                                    <span class="contact-icon">
                                        <i class="fab fa-instagram" aria-hidden="true"></i>
                                    </span>
                                    <h3 class="h5">Instagram</h3>
                                    <p class="text-muted mb-0">Ikuti dan kirim pesan melalui akun @ngajifuadi.</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-md-4 mb-4">
                        <a class="contact-card-link" href="https://www.youtube.com/@ngajifuadi"
                            target="_blank" rel="noopener noreferrer">
                            <div class="card contact-card">
                                <div class="card-body text-center">
                                    <span class="contact-icon">
                                        <i class="fab fa-youtube" aria-hidden="true"></i>
                                    </span>
                                    <h3 class="h5">YouTube</h3>
                                    <p class="text-muted mb-0">Kunjungi kanal YouTube Ngaji Fuadi.</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-md-4 mb-4">
                        <a class="contact-card-link" href="https://www.tiktok.com/@ngajialfuadi"
                            target="_blank" rel="noopener noreferrer">
                            <div class="card contact-card">
                                <div class="card-body text-center">
                                    <span class="contact-icon">
                                        <i class="fab fa-tiktok" aria-hidden="true"></i>
                                    </span>
                                    <h3 class="h5">TikTok</h3>
                                    <p class="text-muted mb-0">Ikuti konten Al-Fuadi di TikTok @ngajialfuadi.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="mb-0">Kirim Pesan</h4>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">
                                    Isi formulir berikut untuk menghubungi tim Al-Fuadi.
                                </p>

                                <form id="contactForm" action="#" method="POST">
                                    <div class="form-group">
                                        <label for="contactName">Nama</label>
                                        <input id="contactName" name="name" type="text" class="form-control"
                                            value="{{ auth()->user() ? auth()->user()->name : "" }}"
                                            maxlength="100" autocomplete="name" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="contactEmail">Alamat email</label>
                                        <input id="contactEmail" name="email" type="email" class="form-control"
                                            value="{{ auth()->user() ? auth()->user()->email : "" }}"
                                            maxlength="255" autocomplete="email" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="contactSubject">Subjek</label>
                                        <input id="contactSubject" name="subject" type="text" class="form-control"
                                            maxlength="150" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="contactMessage">Pesan</label>
                                        <textarea id="contactMessage" name="message" class="form-control" rows="5"
                                            maxlength="5000" required></textarea>
                                    </div>

                                    <button type="submit" class="btn px-4 bg-large btn-primary">
                                        Kirim
                                    </button>
                                    <p id="contactFormStatus" class="text-muted mt-3 mb-0" role="status"
                                        aria-live="polite">
                                        <small>*Formulir belum terhubung ke layanan pengiriman pesan.</small>
                                    </p>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('contactForm')?.addEventListener('submit', function(event) {
            event.preventDefault();
            document.getElementById('contactFormStatus').textContent =
                'Pesan belum dikirim karena formulir ini belum terhubung ke layanan pengiriman.';
        });
    </script>
@endpush
