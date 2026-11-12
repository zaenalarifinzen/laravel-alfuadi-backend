@extends('layouts.app')

@section('title', 'Tentang Al-Fuadi')

@push('style')
    <style>
        .about-page {
            --about-green: #176b55;
            --about-green-dark: #104c40;
            --about-gold: #d7b66a;
            --about-ink: #20332e;
            --about-muted: #687873;
            padding-bottom: 2rem;
        }

        .about-page .section-header {
            margin-bottom: 1.5rem;
        }

        .about-hero {
            position: relative;
            overflow: hidden;
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(250px, 0.65fr);
            align-items: center;
            gap: 2rem;
            padding: clamp(2rem, 5vw, 4.5rem);
            border-radius: 18px;
            background: linear-gradient(120deg, var(--about-green-dark), var(--about-green));
            color: #fff;
            box-shadow: 0 18px 42px rgba(16, 76, 64, 0.16);
        }

        .about-hero::after {
            position: absolute;
            right: -85px;
            bottom: -180px;
            width: 360px;
            height: 360px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .about-eyebrow {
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

        .about-hero h2 {
            max-width: 650px;
            margin: 0 0 1rem;
            color: #fff;
            font-size: clamp(2rem, 4.5vw, 3.35rem);
            font-weight: 700;
            line-height: 1.15;
        }

        .about-hero-copy {
            max-width: 620px;
            margin: 0;
            color: rgba(255, 255, 255, 0.78);
            font-size: 1.05rem;
            line-height: 1.8;
        }

        .about-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-top: 1.75rem;
        }

        .about-hero .btn {
            padding: 0.7rem 1.1rem;
            border-radius: 7px;
            font-weight: 600;
        }

        .about-hero .btn-light {
            color: var(--about-green-dark);
        }

        .about-hero .btn-outline-light:hover {
            color: var(--about-green-dark);
        }

        .about-learning-card {
            position: relative;
            z-index: 1;
            padding: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.09);
            backdrop-filter: blur(8px);
        }

        .about-learning-label {
            margin-bottom: 1rem;
            color: rgba(255, 255, 255, 0.68);
            font-size: 0.8rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .about-learning-card h3 {
            margin-bottom: 1.25rem;
            color: #fff;
            font-size: 1.35rem;
        }

        .about-learning-step {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.8rem 0;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
        }

        .about-learning-step span {
            display: inline-flex;
            width: 28px;
            height: 28px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(215, 182, 106, 0.2);
            color: #f0d99e;
            font-size: 0.75rem;
        }

        .about-section {
            margin-top: 3.5rem;
        }

        .about-section-heading {
            max-width: 680px;
            margin: 0 auto 1.75rem;
            text-align: center;
        }

        .about-section-heading .about-eyebrow {
            margin-bottom: 0.55rem;
            color: var(--about-green);
        }

        .about-section-heading h2 {
            margin-bottom: 0.65rem;
            color: var(--about-ink);
            font-size: clamp(1.6rem, 3vw, 2.15rem);
            font-weight: 700;
        }

        .about-section-heading p {
            margin-bottom: 0;
            color: var(--about-muted);
            line-height: 1.75;
        }

        .about-feature-card {
            height: 100%;
            padding: 1.6rem;
            border: 1px solid #e8eeeb;
            border-radius: 12px;
            background: #fff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .about-feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(32, 51, 46, 0.08);
        }

        .about-feature-icon {
            display: inline-flex;
            width: 46px;
            height: 46px;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.2rem;
            border-radius: 12px;
            background: #edf5f1;
            color: var(--about-green);
            font-size: 1.1rem;
        }

        .about-feature-card h3 {
            margin-bottom: 0.65rem;
            color: var(--about-ink);
            font-size: 1.08rem;
            font-weight: 700;
        }

        .about-feature-card p {
            margin-bottom: 0;
            color: var(--about-muted);
            line-height: 1.75;
        }

        .about-cta {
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

        .about-cta h2 {
            margin-bottom: 0.35rem;
            color: var(--about-ink);
            font-size: 1.25rem;
            font-weight: 700;
        }

        .about-cta p {
            margin-bottom: 0;
            color: var(--about-muted);
        }

        .about-cta-actions {
            display: flex;
            flex-shrink: 0;
            flex-wrap: wrap;
            gap: 0.65rem;
        }

        .about-cta-actions .btn {
            border-radius: 7px;
            font-weight: 600;
        }

        @media (max-width: 767.98px) {
            .about-hero {
                grid-template-columns: 1fr;
                gap: 1.75rem;
                padding: 2rem 1.5rem;
            }

            .about-hero-copy {
                font-size: 0.98rem;
            }

            .about-section {
                margin-top: 2.75rem;
            }

            .about-cta {
                align-items: flex-start;
                flex-direction: column;
                padding: 1.5rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .about-feature-card {
                transition: none;
            }
        }
    </style>
@endpush

@section('main')
    <div class="main-content about-page">
        <section class="section">
            <div class="section-header">
                <h1>Tentang Kami</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></div>
                    <div class="breadcrumb-item active">Tentang Kami</div>
                </div>
            </div>

            <div class="section-body">
                <section class="about-hero" aria-labelledby="about-title">
                    <div>
                        <span class="about-eyebrow">
                            Al-Fuadi Learning Center
                        </span>
                        <h2 id="about-title">Memahami bahasa Arab, selangkah demi selangkah.</h2>
                        <p class="about-hero-copy">
                            Al-Fuadi menghadirkan pembelajaran Ilmu Nahwu yang terarah untuk membantu Anda memahami
                            struktur bahasa Arab dan mendalami ayat Al-Qur'an.
                        </p>
                        <div class="about-hero-actions">
                            <a href="{{ route('metode-alfuadi') }}" class="btn btn-light">
                                Kenali metode kami <i class="fas fa-arrow-right ml-2" aria-hidden="true"></i>
                            </a>
                            <a href="{{ route('contact') }}" class="btn btn-outline-light">
                                Hubungi kami
                            </a>
                        </div>
                    </div>

                    <div class="about-learning-card" aria-label="Tahapan dasar belajar nahwu">
                        <p class="about-learning-label">Mulai dari fondasi</p>
                        <h3>Memahami susunan kalimat</h3>
                        <div class="about-learning-step"><span>01</span> Isim</div>
                        <div class="about-learning-step"><span>02</span> Fi'il</div>
                        <div class="about-learning-step"><span>03</span> Harf</div>
                    </div>
                </section>

                <section class="about-section" aria-labelledby="about-approach-title">
                    <div class="about-section-heading">
                        <span class="about-eyebrow">Cara belajar</span>
                        <h2 id="about-approach-title text-primary">Ilmu yang terasa lebih dekat</h2>
                        <p>
                            Materi disusun untuk membantu pembelajar memahami kaidah sekaligus melihat bagaimana
                            kaidah itu bekerja dalam sebuah kalimat.
                        </p>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <article class="about-feature-card">
                                <span class="about-feature-icon">
                                    <i class="fas fa-route" aria-hidden="true"></i>
                                </span>
                                <h3>Terstruktur</h3>
                                <p>
                                    Belajar dimulai dari mengenali jenis kata, lalu berlanjut ke pola dan kedudukan
                                    kata dalam kalimat, sehingga setiap tahap memiliki fondasi yang jelas.
                                </p>
                            </article>
                        </div>

                        <div class="col-md-4 mb-4">
                            <article class="about-feature-card">
                                <span class="about-feature-icon">
                                    <i class="fas fa-project-diagram" aria-hidden="true"></i>
                                </span>
                                <h3>Mudah dipetakan</h3>
                                <p>
                                    Skema visual membantu menggambarkan hubungan antarkonsep dan melihat susunan
                                    bahasa Arab dengan lebih utuh.
                                </p>
                            </article>
                        </div>

                        <div class="col-md-4 mb-4">
                            <article class="about-feature-card">
                                <span class="about-feature-icon">
                                    <i class="fas fa-pen-nib" aria-hidden="true"></i>
                                </span>
                                <h3>Langsung dipraktikkan</h3>
                                <p>
                                    Syair membantu mengingat kaidah, sementara latihan analisis dan simbol i'rab
                                    mengajak pembelajar menerapkannya pada teks.
                                </p>
                            </article>
                        </div>
                    </div>
                </section>

                <section class="about-cta" aria-labelledby="about-cta-title">
                    <div>
                        <h2 id="about-cta-title">Siap memulai perjalanan belajar?</h2>
                        <p>Jelajahi Metode Al-Fuadi atau sampaikan pertanyaan kepada tim kami.</p>
                    </div>
                    <div class="about-cta-actions">
                        <a href="{{ route('metode-alfuadi') }}" class="btn btn-primary">
                            Lihat metode
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-primary">
                            Hubungi kami
                        </a>
                    </div>
                </section>
            </div>
        </section>
    </div>
@endsection
