@extends('layouts.app')

@section('title', 'Bundling Produk')

@push('style')
    <style>
        .module-page {
            --module-green: #176b55;
            --module-green-dark: #104c40;
            --module-accent: #176b55;
            --module-ink: #20332e;
            --module-muted: #687873;
            --module-card-bg: #fff;
            --module-border: #e8eeeb;
            --module-image-bg: #f0f7f3;
            padding-bottom: 2rem;
        }

        .module-hero {
            position: relative;
            overflow: hidden;
            padding: clamp(2rem, 5vw, 4rem);
            border-radius: 18px;
            background: linear-gradient(120deg, var(--module-green-dark), var(--module-green));
            color: #fff;
            box-shadow: 0 18px 42px rgba(16, 76, 64, 0.16);
        }

        .module-hero-content {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(200px, 0.7fr);
            align-items: center;
            gap: 2rem;
        }

        .module-hero-art {
            display: flex;
            justify-content: center;
        }

        .module-hero-art img {
            display: block;
            width: 100%;
            max-width: 320px;
            height: auto;
        }

        .module-hero::after {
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

        .module-hero h2 {
            position: relative;
            z-index: 1;
            max-width: 760px;
            margin: 0 0 0.8rem;
            color: #fff;
            font-size: clamp(2rem, 4.5vw, 3.25rem);
            font-weight: 700;
            line-height: 1.15;
        }

        .module-hero p {
            position: relative;
            z-index: 1;
            max-width: 700px;
            margin: 0;
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.05rem;
            line-height: 1.8;
        }

        .module-section {
            margin-top: 2.5rem;
        }

        .module-products {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .module-card {
            display: grid;
            grid-template-columns: minmax(220px, 0.8fr) minmax(0, 1.2fr);
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--module-border);
            border-radius: 14px;
            background: var(--module-card-bg);
            box-shadow: 0 12px 32px rgba(32, 51, 46, 0.06);
        }

        .module-image-wrap {
            position: relative;
            display: flex;
            min-height: 280px;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 1.25rem;
            background: var(--module-image-bg);
        }

        .module-image-wrap img {
            display: block;
            width: 100%;
            max-width: 360px;
            max-height: 260px;
            object-fit: contain;
        }

        .module-image-wrap .module-app-icon {
            width: 150px;
            height: 150px;
            border-radius: 24px;
        }

        .module-image-note {
            position: absolute;
            right: 1rem;
            bottom: 1rem;
            padding: 0.35rem 0.65rem;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.88);
            color: #53655f;
            font-size: 0.72rem;
        }

        .module-details {
            display: flex;
            flex-direction: column;
            padding: 1.5rem;
        }

        .module-kicker {
            margin-bottom: 0.55rem;
            color: var(--module-accent);
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .module-details h3 {
            margin-bottom: 1rem;
            color: var(--module-ink);
            font-size: 1.25rem;
            font-weight: 700;
        }

        .module-synopsis {
            color: var(--module-muted);
            line-height: 1.8;
        }

        .module-topics {
            display: grid;
            gap: 0.65rem;
            margin: 1rem 0 1.25rem;
            padding: 0;
            list-style: none;
        }

        .module-topics li {
            display: flex;
            align-items: flex-start;
            gap: 0.55rem;
            color: var(--module-ink);
            font-size: 0.9rem;
        }

        .module-topics i {
            margin-top: 0.22rem;
            color: var(--module-accent);
        }

        .module-marketplaces {
            margin-top: auto;
            padding-top: 1.35rem;
            border-top: 1px solid var(--module-border);
        }

        .module-marketplaces h4 {
            margin-bottom: 0.9rem;
            color: var(--module-ink);
            font-size: 1rem;
            font-weight: 700;
        }

        .module-marketplace-links {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
        }

        .module-marketplace-links .btn {
            border-radius: 7px;
            font-weight: 600;
        }

        .module-marketplace-links i {
            margin-right: 0.4rem;
        }

        .module-marketplace-note {
            margin: 0.85rem 0 0;
            color: var(--module-muted);
            font-size: 0.82rem;
        }

        @media (max-width: 767.98px) {
            .module-hero {
                padding: 2rem 1.5rem;
            }

            .module-hero-content {
                grid-template-columns: minmax(0, 1fr);
                gap: 1.25rem;
            }

            .module-hero-copy {
                text-align: center;
            }

            .module-hero h2 {
                font-size: clamp(1.7rem, 8vw, 2.25rem);
            }

            .module-hero p {
                margin-right: auto;
                margin-left: auto;
                font-size: 0.98rem;
            }

            .module-hero-art img {
                width: min(62vw, 240px);
            }

            .module-image-wrap {
                min-height: 220px;
                padding: 1rem;
            }

            .module-image-wrap img {
                max-height: 210px;
            }
        }

        @media (max-width: 575.98px) {
            .module-card {
                grid-template-columns: minmax(0, 1fr);
            }

            .module-image-wrap {
                min-height: 210px;
            }

            .module-image-wrap img {
                max-height: 200px;
            }

            .module-details {
                padding: 1.35rem;
            }
        }
    </style>
@endpush

@section('main')
    <div class="main-content module-page">
        <section class="section">
            <div class="section-header">
                <h1>Bundling Produk</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></div>
                    <div class="breadcrumb-item active">Bundling Produk</div>
                </div>
            </div>

            <div class="section-body">
                <section class="module-hero" aria-labelledby="module-page-title">
                    <div class="module-hero-content">
                        <div class="module-hero-copy">
                            <h2 id="module-page-title">Belajar Nahwu dengan Metode Al-Fuadi</h2>
                            <p>
                                Kenali modul pembelajaran Al-Fuadi dan bangun pemahaman bahasa Arab dari dasarnya.
                            </p>
                        </div>
                        <div class="module-hero-art">
                            <img src="{{ asset('img/products/product-alfuadi.png') }}" alt="modul-alfuadi"
                                class="img-fluid">
                        </div>
                    </div>
                </section>

                <section class="module-section" aria-label="Produk Al-Fuadi">
                    <div class="module-products">
                        <article class="module-card">
                            <div class="module-image-wrap">
                                <img src="{{ asset('img/products/mushaf.png') }}"
                                    alt="Mushaf Al-Qur'an dalam visual produk Al-Fuadi" class="img-fluid">
                            </div>
                            <div class="module-details">
                                <p class="module-kicker">Mushaf cetak</p>
                                <h3>Mushaf Al-Qur'an Al-Fuadi</h3>
                                <p class="module-synopsis">
                                    Mushaf cetak ukuran A4 pertama yang disertai analisa nahwu, terjemahan per kata, kode warna kalimat, dan rujuk.
                                </p>
                                <ul class="module-topics">
                                    <li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Terjemahan per kata</span></li>
                                    <li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Identifikasi Kalimat</span></li>
                                    <li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Rujuk kata</span></li>
                                    <li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Panduan Tahfidz</span></li>
                                </ul>
                                <div class="module-marketplaces">
                                    <h4>Dapatkan di marketplace</h4>
                                    <div class="module-marketplace-links">
                                        <a class="btn btn-outline-primary"
                                            href="https://shopee.co.id/search?keyword=mushaf%20alfuadi" target="_blank"
                                            rel="noopener noreferrer">
                                            <i class="fas fa-shopping-bag" aria-hidden="true"></i>Shopee
                                        </a>
                                        <a class="btn btn-outline-primary"
                                            href="https://www.tokopedia.com/search?st=product&q=mushaf%20alfuadi"
                                            target="_blank" rel="noopener noreferrer">
                                            <i class="fas fa-store" aria-hidden="true"></i>Tokopedia
                                        </a>
                                        <a class="btn btn-outline-primary"
                                            href="https://shop.tiktok.com/search?q=mushaf%20alfuadi" target="_blank"
                                            rel="noopener noreferrer">
                                            <i class="fab fa-tiktok" aria-hidden="true"></i>TikTok Shop
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>

                        <article class="module-card">
                            <div class="module-image-wrap">
                                <img src="{{ asset('img/products/modul-nahwu1.png') }}"
                                    alt="Modul Nahwu Dasar Metode Al-Fuadi" class="img-fluid">
                            </div>
                            <div class="module-details">
                                <p class="module-kicker">Modul pembelajaran</p>
                                <h3>Nahwu Dasar Metode Al-Fuadi</h3>
                                <p class="module-synopsis">
                                    Pelajari dasar Ilmu Nahwu secara bertahap: mengenali isim, fi'il, dan harf,
                                    memahami tanda i'rab, lalu berlatih membaca susunan kalimat bahasa Arab.
                                </p>
                                <ul class="module-topics">
                                    <li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Dasar i'rab</span></li>
                                    <li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Disertai syair</span></li>
                                    <li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Latihan analisis</span></li>
                                </ul>
                                <div class="module-marketplaces">
                                    <h4>Dapatkan di marketplace</h4>
                                    <div class="module-marketplace-links">
                                        <a class="btn btn-outline-primary"
                                            href="https://shopee.co.id/search?keyword=modul%20nahwu%20alfuadi"
                                            target="_blank" rel="noopener noreferrer">
                                            <i class="fas fa-shopping-bag" aria-hidden="true"></i>Shopee
                                        </a>
                                        <a class="btn btn-outline-primary"
                                            href="https://www.tokopedia.com/search?st=product&q=modul%20nahwu%20alfuadi"
                                            target="_blank" rel="noopener noreferrer">
                                            <i class="fas fa-store" aria-hidden="true"></i>Tokopedia
                                        </a>
                                        <a class="btn btn-outline-primary"
                                            href="https://shop.tiktok.com/search?q=modul%20nahwu%20alfuadi"
                                            target="_blank" rel="noopener noreferrer">
                                            <i class="fab fa-tiktok" aria-hidden="true"></i>TikTok Shop
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>

                        <article class="module-card">
                            <div class="module-image-wrap">
                                <img class="module-app-icon" src="{{ asset('img/products/android-app.png') }}"
                                    alt="Ikon aplikasi Qur'an Al-Fuadi">
                            </div>
                            <div class="module-details">
                                <p class="module-kicker">Aplikasi</p>
                                <h3>Qur'an Al-Fuadi App</h3>
                                <p class="module-synopsis">
                                    Baca dan pelajari Al-Qur'an melalui aplikasi Al-Fuadi. Jelajahi daftar surah
                                    serta akses fitur Qur'an langsung dari perangkat Anda.
                                </p>
                                <ul class="module-topics">
                                    <li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Al-Quran Al-Fuadi versi digital</span></li>
                                    <li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Disertai Modul Nahwu Dasar</span></li>
                                    <li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Video Pembelajaran</span></li>
                                </ul>
                                <div class="module-marketplaces">
                                    <h4>Unduh atau buka</h4>
                                    <div class="module-marketplace-links">
                                        <a class="btn btn-outline-primary"
                                            href="https://play.google.com/store/apps/details?id=com.fuadi.quran"
                                            target="_blank" rel="noopener noreferrer">
                                            <i class="fab fa-google-play" aria-hidden="true"></i>Google Play
                                        </a>
                                        <a class="btn btn-outline-primary" href="{{ route('quran.index') }}">
                                            <i class="fas fa-book-quran" aria-hidden="true"></i>Qur'an Web
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                </section>
            </div>
        </section>
    </div>
@endsection
