<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Maternal')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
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

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #0b0f19;
            border-right: 1px solid #374151;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 1000;
        }

        /* BRAND */
        .sidebar-brand {
            color: white;
            font-size: 18px;
            font-weight: bold;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 35px;
        }

        .sidebar-brand:hover {
            color: white;
        }

        .sidebar-logo {
            width: 40px;
            height: 40px;
            object-fit: contain;
            border-radius: 6px;
        }

        .sidebar-brand span {
            color: #818cf8;
        }

        /* MENU SIDEBAR */
        .sidebar-menu {
            color: #9ca3af;
            font-size: 12px;
            font-weight: bold;
            margin: 22px 0 10px;
            text-transform: uppercase;
        }

        .sidebar .nav-link {
            color: #d1d5db;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 6px;
            display: block;
            text-decoration: none;
            transition: 0.2s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #312e81;
            color: #ffffff;
        }

        /* SIDEBAR BAWAH */
        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        /* LOGOUT */
        .logout-button {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dc3545;
            border-radius: 8px;
            background: transparent;
            color: #f87171;
            text-align: left;
            font-size: 15px;
            transition: 0.2s;
        }

        .logout-button:hover {
            background: #dc3545;
            color: white;
        }

        /* KONTEN */
        .main-content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            background: #1f2937;
            border: 1px solid #374151;
            padding: 17px 22px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        /* CARD */
        .card {
            background: #1f2937;
            color: #f9fafb;
            border: 1px solid #374151;
        }

        /* TABLE */
        .table {
            color: #f9fafb;
        }

        .table td,
        .table th {
            border-color: #374151;
        }

        /* FORM */
        .form-control,
        .form-select {
            background: #111827;
            color: white;
            border: 1px solid #374151;
        }

        .form-control:focus,
        .form-select:focus {
            background: #111827;
            color: white;
            border-color: #818cf8;
            box-shadow: none;
        }

        .form-select option {
            background: #111827;
            color: white;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                min-height: auto;
                position: relative;
            }

            .sidebar-bottom {
                margin-top: 20px;
                padding-top: 10px;
            }

            .main-content {
                margin-left: 0;
                padding: 18px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <!-- BRAND -->
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">

            <img src="{{ asset('images/logo.png') }}"
                 alt="Logo Maternal Disaster"
                 class="sidebar-logo">

            <span>Admin Maternal</span>

        </a>

        <!-- MENU UTAMA -->
        <div class="sidebar-menu">Menu Utama</div>

        <!-- DASHBOARD -->
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

            <i class="bi bi-speedometer2 me-2"></i>
            Dashboard

        </a>

        <!-- MERCHANDISE -->
        <a href="{{ route('admin.merchandise.index') }}"
           class="nav-link {{ request()->routeIs('admin.merchandise.*') ? 'active' : '' }}">

            <i class="bi bi-box-seam me-2"></i>
            Manajemen Merchandise

        </a>

        <!-- PESANAN -->
        <a href="{{ route('admin.pesanan.index') }}"
           class="nav-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">

            <i class="bi bi-cart-check me-2"></i>
            Manajemen Pesanan

        </a>

        <!-- LAPORAN -->
        <a href="{{ route('admin.laporan.index') }}"
           class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">

            <i class="bi bi-file-earmark-bar-graph me-2"></i>
            Laporan

        </a>

        <!-- HALAMAN WEBSITE -->
        <div class="sidebar-menu">Halaman Website</div>

        <a href="{{ route('home') }}" class="nav-link">

            <i class="bi bi-house me-2"></i>
            Kembali ke Website

        </a>

        <!-- AKUN ADMIN -->
        <div class="sidebar-bottom">

            <div class="sidebar-menu">Akun Admin</div>

            <form action="{{ route('logout') }}" method="POST"
                  onsubmit="return confirm('Apakah kamu yakin ingin logout?')">

                @csrf

                <button type="submit" class="logout-button">

                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout

                </button>

            </form>

        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- TOPBAR -->
        <div class="topbar d-flex justify-content-between align-items-center">

            <div>
                <h5 class="fw-bold mb-1">
                    @yield('page-title', 'Dashboard Admin')
                </h5>

                <small class="text-secondary">
                    Sistem Informasi Event Merchandise
                </small>
            </div>

            <span class="badge bg-primary">
                <i class="bi bi-person-circle me-1"></i>
                Administrator
            </span>

        </div>

        <!-- ISI HALAMAN -->
        @yield('content')

    </main>

    <!-- JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>