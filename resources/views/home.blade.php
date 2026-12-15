@extends('layouts.public')

@section('title', 'Home - Merchandise Maternal Disaster')

@section('content')

<style>
    /* =====================================
       HERO SECTION
    ===================================== */

    .hero-section {
        min-height: 680px;
        position: relative;
        display: flex;
        align-items: center;
        overflow: hidden;
        isolation: isolate;
        padding: 90px 0;

        background:
            radial-gradient(
                ellipse at 82% 45%,
                rgba(79, 70, 229, .35),
                transparent 55%
            ),
            linear-gradient(
                110deg,
                #080b14 0%,
                #111827 55%,
                #25245c 100%
            );
    }

    .hero-title {
        font-size: clamp(42px, 5vw, 68px);
        font-weight: 800;
        line-height: 1.2;
        color: #f9fafb;
    }

    .hero-title span {
        color: #818cf8;
    }

    .hero-description {
        color: #9ca3af;
        font-size: 19px;
        line-height: 1.7;
        max-width: 650px;
    }


    /* =====================================
       BACKGROUND LOGO MATERNAL
    ===================================== */

    .hero-art {
        position: absolute;
        top: 0;
        right: -4%;
        width: 76%;
        height: 100%;
        z-index: 0;
        pointer-events: none;
    }

    .hero-art img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;

        /*
         * Membalik warna gambar:
         * logo hitam menjadi putih
         * latar putih menjadi hitam
         */
        filter: invert(1) contrast(1.15);

        /*
         * Menyatukan area hitam gambar
         * dengan background website.
         */
        mix-blend-mode: screen;

        opacity: .90;

        /*
         * Efek fade pada pinggiran gambar
         * agar tidak terlihat berbentuk kotak.
         */
        -webkit-mask-image: radial-gradient(
            ellipse 72% 76% at 55% 50%,
            #000 30%,
            rgba(0, 0, 0, .95) 52%,
            rgba(0, 0, 0, .55) 75%,
            transparent 100%
        );

        mask-image: radial-gradient(
            ellipse 72% 76% at 55% 50%,
            #000 30%,
            rgba(0, 0, 0, .95) 52%,
            rgba(0, 0, 0, .55) 75%,
            transparent 100%
        );
    }

    /* Cahaya ungu di belakang visual */
    .hero-glow {
        position: absolute;
        top: 50%;
        right: 8%;
        transform: translateY(-50%);
        width: 550px;
        height: 550px;
        border-radius: 50%;

        background: radial-gradient(
            circle,
            rgba(129, 140, 248, .28) 0%,
            rgba(99, 102, 241, .18) 35%,
            rgba(67, 56, 202, .08) 60%,
            transparent 75%
        );

        filter: blur(65px);
        z-index: 0;
        pointer-events: none;
    }

    /* Lapisan gelap dan vignette */
    .hero-overlay {
        position: absolute;
        inset: 0;
        z-index: 1;
        pointer-events: none;

        background:
            linear-gradient(
                90deg,
                #080b14 0%,
                rgba(8, 11, 20, .96) 25%,
                rgba(8, 11, 20, .72) 45%,
                rgba(8, 11, 20, .12) 100%
            ),
            radial-gradient(
                ellipse at center,
                transparent 35%,
                rgba(0, 0, 0, .28) 100%
            );
    }

    /* Konten selalu di atas background */
    .hero-content {
        position: relative;
        z-index: 2;
    }


    /* =====================================
       BUTTON HERO
    ===================================== */

    .btn-hero {
        background: #6366f1;
        color: white;
        padding: 16px 28px;
        border-radius: 10px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        transition: .3s;
    }

    .btn-hero:hover {
        background: #4f46e5;
        color: white;
        transform: translateY(-3px);
    }


    /* =====================================
       SECTION TITLE
    ===================================== */

    .section-title {
        color: #f9fafb;
        font-weight: 800;
    }


    /* =====================================
       PRODUCT CARD
    ===================================== */

    .product-card {
        background: #1f2937;
        border: 1px solid #374151;
        border-radius: 15px;
        overflow: hidden;
        height: 100%;
        transition: .3s;
    }

    .product-card:hover {
        transform: translateY(-6px);
        border-color: #6366f1;
    }

    .product-card img {
        width: 100%;
        height: 230px;
        object-fit: cover;
    }

    .product-card .card-body {
        padding: 22px;
        color: #f9fafb;
    }

    .product-price {
        color: #818cf8;
        font-weight: 700;
        font-size: 18px;
    }


    /* =====================================
       KEUNGGULAN
    ===================================== */

    .home-info {
        background: #1f2937;
        border: 1px solid #374151;
        border-radius: 15px;
        padding: 30px;
        height: 100%;
        transition: .3s;
    }

    .home-info:hover {
        transform: translateY(-5px);
        border-color: #6366f1;
    }

    .home-info i {
        color: #818cf8;
        font-size: 35px;
        margin-bottom: 15px;
    }


    /* =====================================
       RESPONSIVE TABLET DAN HP
    ===================================== */

    @media (max-width: 991px) {

        .hero-section {
            min-height: 760px;
            text-align: center;
            padding: 70px 0;
        }

        .hero-art {
            width: 100%;
            height: 55%;
            right: 0;
            top: auto;
            bottom: 0;
        }

        .hero-art img {
            object-fit: contain;
            object-position: center;
        }

        .hero-glow {
            width: 380px;
            height: 380px;
            right: 50%;
            top: 75%;
            transform: translate(50%, -50%);
        }

        .hero-overlay {
            background: linear-gradient(
                180deg,
                #080b14 0%,
                rgba(8, 11, 20, .95) 40%,
                rgba(8, 11, 20, .20) 100%
            );
        }

        .hero-description {
            margin-left: auto;
            margin-right: auto;
        }
    }

    @media (max-width: 576px) {

        .hero-section {
            min-height: 700px;
        }

        .hero-title {
            font-size: 40px;
        }

        .hero-description {
            font-size: 16px;
        }

        .hero-art {
            height: 45%;
        }

        .hero-glow {
            width: 300px;
            height: 300px;
        }
    }

</style>


<!-- =====================================
     HERO SECTION
===================================== -->

<section class="hero-section">

    <!-- CAHAYA DI BELAKANG LOGO -->
    <div class="hero-glow"></div>

    <!-- BACKGROUND LOGO MATERNAL -->
    <div class="hero-art">
        <img
            src="{{ asset('images/maternal.png') }}"
            alt="Maternal Disaster"
        >
    </div>

    <!-- LAPISAN GELAP -->
    <div class="hero-overlay"></div>

    <!-- KONTEN HERO -->
    <div class="container hero-content">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <div class="mb-4">

                    <span
                        class="badge rounded-pill px-3 py-2"
                        style="background:#3730a3; color:white;"
                    >
                        <i class="bi bi-stars me-2"></i>
                        KOLEKSI MERCHANDISE EVENT
                    </span>

                </div>

                <h1 class="hero-title mb-4">
                    Temukan Merchandise
                    <span>Favoritmu.</span>
                </h1>

                <p class="hero-description mb-4">
                    Jelajahi berbagai koleksi merchandise menarik dari
                    Maternal Disaster. Temukan produk favoritmu dan lihat
                    ketersediaan stok secara mudah.
                </p>

                <a
                    href="{{ route('merchandise.index') }}"
                    class="btn-hero"
                >
                    Jelajahi Merchandise
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            </div>

        </div>

    </div>

</section>


<!-- =====================================
     KEUNGGULAN
===================================== -->

<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">
                Kenapa Memilih Kami?
            </h2>

            <p style="color:#9ca3af;">
                Temukan kemudahan dalam mendapatkan merchandise favoritmu.
            </p>

        </div>

        <div class="row g-4">

            <!-- KOLEKSI MENARIK -->
            <div class="col-md-4">

                <div class="home-info text-center">

                    <i class="bi bi-collection"></i>

                    <h5 class="text-white fw-bold">
                        Koleksi Menarik
                    </h5>

                    <p style="color:#9ca3af;">
                        Berbagai pilihan merchandise dengan koleksi yang
                        menarik untuk para penggemar.
                    </p>

                </div>

            </div>

            <!-- INFORMASI STOK -->
            <div class="col-md-4">

                <div class="home-info text-center">

                    <i class="bi bi-box-seam"></i>

                    <h5 class="text-white fw-bold">
                        Informasi Stok
                    </h5>

                    <p style="color:#9ca3af;">
                        Lihat informasi ketersediaan stok merchandise
                        sebelum melakukan pemesanan.
                    </p>

                </div>

            </div>

            <!-- PEMESANAN MUDAH -->
            <div class="col-md-4">

                <div class="home-info text-center">

                    <i class="bi bi-cart-check"></i>

                    <h5 class="text-white fw-bold">
                        Pemesanan Mudah
                    </h5>

                    <p style="color:#9ca3af;">
                        Lakukan pemesanan merchandise melalui halaman
                        pemesanan yang tersedia.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =====================================
     MERCHANDISE TERBARU
===================================== -->

<section class="py-5" style="background:#0b0f19;">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

            <div>

                <h2 class="section-title mb-2">
                    Merchandise Terbaru
                </h2>

                <p style="color:#9ca3af;" class="mb-0">
                    Lihat koleksi merchandise yang tersedia.
                </p>

            </div>

            <a
                href="{{ route('merchandise.index') }}"
                class="btn btn-outline-light"
            >
                Lihat Semua
                <i class="bi bi-arrow-right ms-2"></i>
            </a>

        </div>

        <div class="row g-4">

            @forelse($merchandises as $item)

                <div class="col-md-6 col-lg-3">

                    <div class="product-card">

                        <img
                            src="{{ asset('storage/' . $item->gambar) }}"
                            alt="{{ $item->nama_barang }}"
                        >

                        <div class="card-body">

                            <small style="color:#9ca3af;">
                                {{ $item->event_terkait }}
                            </small>

                            <h5 class="fw-bold mt-2">
                                {{ $item->nama_barang }}
                            </h5>

                            <p class="product-price mb-2">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </p>

                            <small style="color:#9ca3af;">
                                Stok: {{ $item->stok }}
                            </small>

                            <a
                                href="{{ route('merchandise.show', $item->id) }}"
                                class="btn btn-outline-light w-100 mt-3"
                            >
                                Lihat Detail
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center py-5">

                    <i
                        class="bi bi-box-seam"
                        style="font-size:50px;color:#6366f1;"
                    ></i>

                    <h5 class="text-white mt-3">
                        Belum Ada Merchandise
                    </h5>

                    <p style="color:#9ca3af;">
                        Merchandise akan ditampilkan setelah admin
                        menambahkan produk.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</section>


<!-- =====================================
     CALL TO ACTION
===================================== -->

<section class="py-5">

    <div class="container text-center">

        <h2 class="section-title mb-3">
            Temukan Merchandise Favoritmu!
        </h2>

        <p style="color:#9ca3af;">
            Jelajahi koleksi kami dan lakukan pemesanan dengan mudah.
        </p>

        <a
            href="{{ route('pesan') }}"
            class="btn-hero mt-2"
        >
            Pesan Sekarang
            <i class="bi bi-arrow-right ms-2"></i>
        </a>

    </div>

</section>

@endsection