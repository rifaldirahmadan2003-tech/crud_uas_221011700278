<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Merchandise Maternal Disaster')</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #111827;
            color: #f9fafb;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        /* =========================
           NAVBAR
        ========================= */

        .navbar {
            background: #0b0f19;
            border-bottom: 1px solid #374151;
            padding: 17px 0;
        }

        .navbar-brand {
            color: #ffffff !important;
            font-size: 22px;
            font-weight: bold;
        }

        .navbar-brand span {
            color: #818cf8;
        }

        .navbar-brand:hover {
            color: #ffffff !important;
        }

        /* PERBAIKAN WARNA MENU NAVBAR */
        .navbar .navbar-nav .nav-link {
            color: #f9fafb !important;
            margin-left: 18px;
            transition: .3s;
            font-weight: 500;
        }

        .navbar .navbar-nav .nav-link:hover {
            color: #818cf8 !important;
        }

        .navbar .navbar-nav .nav-link.active {
            color: #818cf8 !important;
        }

        .navbar-toggler {
            border: 1px solid #6366f1;
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 .2rem rgba(99, 102, 241, .25);
        }

        .navbar-toggler-icon {
            filter: invert(1);
        }

        /* =========================
           BUTTON
        ========================= */

        .btn-main {
            display: inline-block;
            background: #6366f1;
            color: white;
            border: none;
            padding: 12px 23px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: .2s;
        }

        .btn-main:hover {
            background: #4f46e5;
            color: white;
            transform: translateY(-2px);
        }

        /* =========================
           SECTION
        ========================= */

        .section {
            padding: 75px 0;
        }

        .section-label {
            color: #818cf8;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .section-title {
            font-size: 34px;
            font-weight: bold;
            margin: 12px 0;
        }

        .section-description {
            color: #9ca3af;
        }

        /* =========================
           PRODUCT CARD
        ========================= */

        .product-card {
            background: #1f2937;
            border: 1px solid #374151;
            border-radius: 13px;
            overflow: hidden;
            height: 100%;
            transition: .3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            border-color: #6366f1;
        }

        .product-image,
        .product-placeholder {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .product-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #273449;
            color: #818cf8;
            font-size: 60px;
        }

        .product-info {
            padding: 20px;
        }

        .event-label {
            display: inline-block;
            background: #312e81;
            color: #c7d2fe;
            border-radius: 20px;
            padding: 6px 11px;
            font-size: 12px;
        }

        .product-price {
            color: #a5b4fc;
            font-size: 19px;
            font-weight: bold;
            margin-top: 14px;
        }

        .muted {
            color: #9ca3af;
        }

        /* =========================
           FORM
        ========================= */

        .form-control,
        .form-select {
            background: #111827;
            color: white;
            border: 1px solid #374151;
            padding: 12px;
        }

        .form-control::placeholder {
            color: #9ca3af;
        }

        .form-control:focus,
        .form-select:focus {
            background: #111827;
            color: white;
            border-color: #818cf8;
            box-shadow: 0 0 0 .2rem rgba(99, 102, 241, .15);
        }

        .form-select option {
            background: #111827;
            color: white;
        }

        .form-label {
            color: #f9fafb;
            font-weight: 500;
        }

        /* =========================
           FOOTER
        ========================= */

        footer {
            background: #0b0f19;
            border-top: 1px solid #374151;
            padding: 35px 0;
            color: #9ca3af;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 768px) {

            .navbar .navbar-nav .nav-link {
                margin-left: 0;
                padding: 10px 0;
            }

            .section-title {
                font-size: 27px;
            }

            .navbar-brand {
                font-size: 19px;
            }
        }
    </style>

    @stack('styles')

</head>

<body>

    <!-- =========================
         NAVBAR
    ========================== -->

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">

            <!-- LOGO -->
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-shop"></i>
                Event <span>Maternal Disaster.</span>
            </a>

            <!-- TOGGLER MOBILE -->
            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- MENU -->
            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <!-- HOME -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                           href="{{ route('home') }}">
                            Home
                        </a>
                    </li>

                    <!-- TENTANG KAMI -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}"
                           href="{{ route('tentang') }}">
                            Tentang Kami
                        </a>
                    </li>

                    <!-- MERCHANDISE -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('merchandise.*') ? 'active' : '' }}"
                           href="{{ route('merchandise.index') }}">
                            Merchandise
                        </a>
                    </li>

                    <!-- PESAN -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pesan') || request()->routeIs('pesan.store') ? 'active' : '' }}"
                           href="{{ route('pesan') }}">
                            Pesan
                        </a>
                    </li>

                    <!-- ADMIN -->
                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ url('/login') }}">
                            <i class="bi bi-person-lock me-1"></i>
                            Admin
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

    <!-- =========================
         KONTEN HALAMAN
    ========================== -->

    <main>
        @yield('content')
    </main>

    <!-- =========================
         FOOTER
    ========================== -->

    <footer>
        <div class="container text-center">

            <h5 class="text-white fw-bold">
                 Maternal Disaster
            </h5>

            <p class="mb-2">
                Official Merchandise Maternal Disaster
            </p>

            <small>
                &copy; {{ date('Y') }} Maternal Disaster. All rights reserved.
            </small>

        </div>
    </footer>

    <!-- BOOTSTRAP JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
