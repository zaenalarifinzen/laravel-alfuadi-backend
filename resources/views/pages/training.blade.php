@extends('layouts.app')

@section('title', 'Kerja Sama & Pelatihan')

@push('style')
    <style>
        .training-page {
            --training-green: #176b55;
            --training-green-dark: #104c40;
            --training-ink: #20332e;
            --training-muted: #687873;
            padding-bottom: 2rem;
        }

        .training-hero {
            position: relative;
            overflow: hidden;
            padding: clamp(2rem, 5vw, 4rem);
            border-radius: 18px;
            background: linear-gradient(120deg, var(--training-green-dark), var(--training-green));
            color: #fff;
            box-shadow: 0 18px 42px rgba(16, 76, 64, 0.16);
        }

        .training-hero::after {
            position: absolute;
            right: -100px;
            bottom: -240px;
            width: 440px;
            height: 440px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .training-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            margin-bottom: 1rem;
            color: #e8d39b;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .training-hero h2 {
            position: relative;
            z-index: 1;
            max-width: 760px;
            margin: 0 0 1rem;
            color: #fff;
            font-size: clamp(2rem, 4.5vw, 3.25rem);
            font-weight: 700;
            line-height: 1.15;
        }

        .training-hero p {
            position: relative;
            z-index: 1;
            max-width: 720px;
            margin: 0;
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.05rem;
            line-height: 1.8;
        }

        .training-hero .btn {
            position: relative;
            z-index: 1;
            margin-top: 1.6rem;
            padding: 0.7rem 1.1rem;
            border-radius: 7px;
            color: var(--training-green-dark);
            font-weight: 600;
        }

        .training-section {
            margin-top: 3.25rem;
        }

        .training-section-heading {
            max-width: 680px;
            margin: 0 auto 1.75rem;
            text-align: center;
        }

        .training-section-heading .training-eyebrow {
            margin-bottom: 0.55rem;
            color: var(--training-green);
        }

        .training-section-heading h2 {
            margin-bottom: 0.65rem;
            color: var(--training-ink);
            font-size: clamp(1.6rem, 3vw, 2.15rem);
            font-weight: 700;
        }

        .training-section-heading p {
            margin-bottom: 0;
            color: var(--training-muted);
            line-height: 1.75;
        }

        .training-service-card {
            height: 100%;
            padding: 1.75rem;
            border: 1px solid #e8eeeb;
            border-radius: 12px;
            background: #fff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .training-service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(32, 51, 46, 0.08);
        }

        .training-service-icon {
            display: inline-flex;
            width: 48px;
            height: 48px;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            border-radius: 12px;
            background: #edf5f1;
            color: var(--training-green);
            font-size: 1.15rem;
        }

        .training-service-card h3 {
            margin-bottom: 0.7rem;
            color: var(--training-ink);
            font-size: 1.15rem;
            font-weight: 700;
        }

        .training-service-card p {
            margin-bottom: 0;
            color: var(--training-muted);
            line-height: 1.75;
        }

        .training-location {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-top: 1.25rem;
            padding-top: 1rem;
            border-top: 1px solid #e8eeeb;
            color: var(--training-ink);
            font-size: 0.9rem;
            font-weight: 600;
        }

        .training-location i {
            margin-top: 0.2rem;
            color: var(--training-green);
        }

        .training-process {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
            counter-reset: training-step;
        }

        .training-process-step {
            padding: 1.35rem;
            border: 1px solid #e8eeeb;
            border-radius: 10px;
            background: #f7faf8;
            counter-increment: training-step;
        }

        .training-process-step::before {
            display: inline-flex;
            width: 30px;
            height: 30px;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.8rem;
            border-radius: 50%;
            background: #e5f0eb;
            color: var(--training-green);
            content: counter(training-step, decimal-leading-zero);
            font-size: 0.75rem;
            font-weight: 700;
        }

        .training-process-step h3 {
            margin-bottom: 0.4rem;
            color: var(--training-ink);
            font-size: 1rem;
            font-weight: 700;
        }

        .training-process-step p {
            margin-bottom: 0;
            color: var(--training-muted);
            font-size: 0.92rem;
            line-height: 1.65;
        }

        .training-cta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
            margin-top: 3rem;
            padding: 1.75rem 2rem;
            border: 1px solid #e8eeeb;
            border-radius: 12px;
            background: #f7faf8;
        }

        .training-cta h2 {
            margin-bottom: 0.35rem;
            color: var(--training-ink);
            font-size: 1.25rem;
            font-weight: 700;
        }

        .training-cta p {
            margin-bottom: 0;
            color: var(--training-muted);
        }

        .training-cta .btn {
            flex-shrink: 0;
            border-radius: 7px;
            font-weight: 600;
        }

        @media (max-width: 767.98px) {
            .training-hero {
                padding: 2rem 1.5rem;
            }

            .training-section {
                margin-top: 2.75rem;
            }

            .training-process {
                grid-template-columns: 1fr;
            }

            .training-cta {
                align-items: flex-start;
                flex-direction: column;
                padding: 1.5rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .training-service-card {
                transition: none;
            }
        }
    </style>
@endpush

@section('main')
    <div class="main-content training-page">
        <section class="section">
            <div class="section-header">
                <h1>Kerja Sama & Pelatihan</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></div>
                    <div class="breadcrumb-item active">Kerja Sama & Pelatihan</div>
                </div>
            </div>

            <div class="section-body">
                <section class="training-hero" aria-labelledby="training-title">
                    <span class="training-eyebrow">
                        Kemitraan Al-Fuadi
                    </span>
                    <h2 id="training-title">Tumbuhkan pembelajaran bahasa Arab bersama kami.</h2>
                    <p>
                        Al-Fuadi membuka kesempatan kerja sama bagi lembaga pendidikan, komunitas, dan perusahaan
                        yang ingin menghadirkan pembelajaran Nahwu. Diskusikan kebutuhan pengadaan modul maupun
                        pelatihan untuk peserta dan tim Anda.
                    </p>
                    <a href="{{ route('contact') }}" class="btn btn-light">
                        Diskusikan kebutuhan Anda
                        <i class="fas fa-arrow-right ml-2" aria-hidden="true"></i>
                    </a>
                </section>

                <section class="training-section" aria-labelledby="training-services-title">
                    <div class="training-section-heading">
                        <span class="training-eyebrow">Layanan kerja sama</span>
                        <h2 id="training-services-title">Dukungan sesuai kebutuhan Anda</h2>
                        <p>
                            Ceritakan tujuan, jumlah peserta, dan kebutuhan lembaga Anda. Kami akan berdiskusi
                            bersama untuk membahas bentuk kerja sama yang sesuai.
                        </p>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 mb-4">
                            <article class="training-service-card">
                                <span class="training-service-icon">
                                    <i class="fas fa-book" aria-hidden="true"></i>
                                </span>
                                <h3>Pengadaan modul</h3>
                                <p>
                                    Ajukan kebutuhan modul pembelajaran Al-Fuadi untuk lembaga, program belajar,
                                    atau peserta Anda. Sampaikan jumlah dan tujuan penggunaan agar dapat kami
                                    diskusikan lebih lanjut.
                                </p>
                            </article>
                        </div>

                        <div class="col-lg-4 mb-4">
                            <article class="training-service-card">
                                <span class="training-service-icon">
                                    <i class="fas fa-chalkboard-teacher" aria-hidden="true"></i>
                                </span>
                                <h3>Training di tempat Anda</h3>
                                <p>
                                    Undang tim Al-Fuadi untuk mengisi training di kantor, sekolah, pesantren, atau
                                    lokasi yang disepakati bersama.
                                </p>
                                <div class="training-location">
                                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                                    <span>Pelaksanaan di lokasi mitra</span>
                                </div>
                            </article>
                        </div>

                        <div class="col-lg-4 mb-4">
                            <article class="training-service-card">
                                <span class="training-service-icon">
                                    <i class="fas fa-users" aria-hidden="true"></i>
                                </span>
                                <h3>Training di kantor Al-Fuadi</h3>
                                <p>
                                    Atur sesi training dengan berkunjung ke kantor Al-Fuadi. Jadwal dan kebutuhan
                                    pelaksanaan dapat dibicarakan saat mengajukan permintaan.
                                </p>
                                <div class="training-location">
                                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                                    <span>Pelaksanaan di kantor Al-Fuadi</span>
                                </div>
                            </article>
                        </div>
                    </div>
                </section>

                <section class="training-section" aria-labelledby="training-process-title">
                    <div class="training-section-heading">
                        <span class="training-eyebrow">Mulai berdiskusi</span>
                        <h2 id="training-process-title">Langkah awal yang sederhana</h2>
                    </div>

                    <div class="training-process">
                        <article class="training-process-step">
                            <h3>Sampaikan kebutuhan</h3>
                            <p>
                                Hubungi kami dan ceritakan jenis layanan, tujuan, jumlah peserta, serta lokasi yang
                                Anda rencanakan.
                            </p>
                        </article>
                        <article class="training-process-step">
                            <h3>Diskusikan rencana</h3>
                            <p>
                                Bersama-sama membahas materi, jadwal, lokasi, dan kebutuhan teknis pelaksanaan.
                            </p>
                        </article>
                        <article class="training-process-step">
                            <h3>Sepakati kerja sama</h3>
                            <p>
                                Setelah kebutuhan dan rencana dibicarakan, tim kami akan membantu menindaklanjuti
                                kesepakatan.
                            </p>
                        </article>
                    </div>
                </section>

                <section class="training-cta" aria-labelledby="training-cta-title">
                    <div>
                        <h2 id="training-cta-title">Punya rencana kerja sama?</h2>
                        <p>Hubungi kami untuk mulai membicarakan kebutuhan lembaga atau perusahaan Anda.</p>
                    </div>
                    <a href="{{ route('contact') }}" class="btn btn-primary">
                        <i class="fas fa-envelope mr-1" aria-hidden="true"></i> Hubungi Al-Fuadi
                    </a>
                </section>
            </div>
        </section>
    </div>
@endsection
