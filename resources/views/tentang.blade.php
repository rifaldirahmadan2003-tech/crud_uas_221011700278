@extends('layouts.public')

@section('title', 'Tentang Kami - Merchandise Maternal Disaster')

@section('content')

<style>
    .about-hero {
        background:
            radial-gradient(circle at 80% 40%, rgba(99, 102, 241, .3), transparent 40%),
            linear-gradient(110deg, #111827, #25245c);
        padding: 100px 0;
        text-align: center;
    }

    .about-title {
        color: #f9fafb;
        font-size: clamp(38px, 5vw, 58px);
        font-weight: 800;
    }

    .about-title span {
        color: #818cf8;
    }

    .about-description {
        color: #9ca3af;
        font-size: 18px;
        max-width: 750px;
        margin: auto;
        line-height: 1.8;
    }

    .about-content {
        background: #1f2937;
        border: 1px solid #374151;
        padding: 35px;
        border-radius: 15px;
        height: 100%;
    }

    .about-content h3 {
        color: #818cf8;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .about-content p {
        color: #d1d5db;
        line-height: 1.8;
        margin-bottom: 0;
    }

    .about-icon {
        font-size: 45px;
        color: #818cf8;
        margin-bottom: 20px;
    }

    .about-highlight {
        background: #0b0f19;
        padding: 65px 0;
    }
</style>

<!-- ABOUT HERO -->
<section class="about-hero">
    <div class="container">
        <span class="badge rounded-pill px-3 py-2 mb-4"
            style="background:#3730a3;color:white;">
            <i class="bi bi-info-circle me-2"></i>
            TENTANG KAMI
        </span>

        <h1 class="about-title mb-4">
            Mengenal Lebih Dekat
            <span>Maternal Disaster</span>
        </h1>

        <p class="about-description">
            Maternal Disaster merupakan sebuah brand clothing yang hadir dengan mengusung konsep streetwear dan budaya musik, khususnya musik keras seperti hardcore dan punk. Maternal Disaster dikenal melalui desain merchandise yang memiliki karakter kuat, unik, dan berani dalam mengekspresikan identitas serta kebebasan berekspresi.

Seiring perkembangannya, Maternal Disaster menjadi salah satu brand lokal yang memiliki ciri khas tersendiri melalui berbagai produk merchandise, seperti kaos, hoodie, dan aksesoris. Setiap produknya tidak hanya berfungsi sebagai pakaian, tetapi juga menjadi bentuk ekspresi diri dan representasi dari budaya musik serta komunitas yang berkembang di dalamnya.
        </p>
    </div>
</section>

<!-- PROFIL -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <div class="about-content">
                    <i class="bi bi-shop about-icon"></i>

                    <h3>Siapa Kami?</h3>

                    <p>
                        Merchandise Maternal Disaster merupakan website
                        yang dirancang untuk menampilkan berbagai koleksi
                        merchandise Maternal Disaster. Melalui website ini,
                        pengunjung dapat melihat informasi produk, harga,
                        event terkait, dan ketersediaan stok secara lebih
                        praktis.
                    </p>

                    <p class="mt-3">
                        Website ini juga menyediakan fasilitas pemesanan
                        sehingga pengunjung dapat mengirimkan pesanan
                        merchandise secara online.
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <h2 class="section-title mb-4">
                    Mengenal Merchandise Kami
                </h2>

                <p style="color:#9ca3af;line-height:1.9;">
                    Kami menghadirkan informasi merchandise dalam satu
                    platform yang mudah digunakan. Setiap produk dilengkapi
                    dengan informasi nama barang, event terkait, harga,
                    gambar, dan stok yang tersedia.
                </p>

                <p style="color:#9ca3af;line-height:1.9;">
                    Dengan adanya website ini, pengunjung dapat memperoleh
                    informasi merchandise tanpa harus mencari informasi
                    produk secara terpisah.
                </p>

                <a href="{{ route('merchandise.index') }}"
                    class="btn btn-primary mt-3"
                    style="background:#6366f1;border:0;padding:13px 24px;">
                    Lihat Merchandise
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- VISI MISI -->
<section class="about-highlight">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Tujuan Kami</h2>
            <p style="color:#9ca3af;">
                Hal yang ingin kami hadirkan melalui website ini.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="about-content text-center">
                    <i class="bi bi-eye about-icon"></i>
                    <h3>Visi</h3>

                    <p>
                        Menjadi platform informasi merchandise yang
                        memudahkan pengunjung dalam mengenal, menemukan,
                        dan memperoleh merchandise Maternal Disaster.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="about-content text-center">
                    <i class="bi bi-bullseye about-icon"></i>
                    <h3>Misi</h3>

                    <p>
                        Menyediakan informasi produk yang jelas,
                        menampilkan ketersediaan stok, serta memberikan
                        kemudahan dalam proses pemesanan merchandise
                        melalui website.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PENUTUP -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="section-title mb-3">
            Temukan Koleksi Favoritmu
        </h2>

        <p style="color:#9ca3af;">
            Jelajahi berbagai merchandise Maternal Disaster sekarang.
        </p>

        <a href="{{ route('merchandise.index') }}"
            class="btn btn-primary mt-2"
            style="background:#6366f1;border:0;padding:13px 25px;">
            Jelajahi Merchandise
            <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
</section>

@endsection