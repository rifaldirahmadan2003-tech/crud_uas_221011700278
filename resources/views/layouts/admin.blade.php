<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Event Merchandise')</title>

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

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #0b0f19;
            border-right: 1px solid #374151;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;
        }

        .sidebar-brand {
            color: white;
            font-size: 20px;
            font-weight: bold;
            text-decoration: none;
            display: block;
            margin-bottom: 35px;
        }

        .sidebar-brand span {
            color: #818cf8;
        }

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
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #312e81;
            color: #ffffff;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }

        .topbar {
            background: #1f2937;
            border: 1px solid #374151;
            padding: 17px 22px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .card {
            background: #1f2937;
            color: #f9fafb;
            border: 1px solid #374151;
        }

        .table {
            color: #f9fafb;
        }

        .table td,
        .table th {
            border-color: #374151;
        }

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

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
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

        <a href="{{ route('admin.merchandise.index') }}" class="sidebar-brand">
            <i class="bi bi-shop"></i>
            Event <span>Admin.</span>
        </a>

        <div class="sidebar-menu">Menu Utama</div>

        <a href="{{ route('admin.merchandise.index') }}"
           class="nav-link {{ request()->routeIs('admin.merchandise.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam me-2"></i>
            Manajemen Merchandise
        </a>

        <a href="{{ route('admin.pesanan.index') }}"
           class="nav-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
            <i class="bi bi-cart-check me-2"></i>
            Manajemen Pesanan
        </a>

        <div class="sidebar-menu">Halaman Website</div>

        <a href="{{ route('home') }}" class="nav-link">
            <i class="bi bi-house me-2"></i>
            Kembali ke Website
        </a>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <div class="topbar d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1">Dashboard Admin</h5>
                <small class="text-secondary">Sistem Informasi Event Merchandise</small>
            </div>

            <span class="badge bg-primary">
                Administrator
            </span>
        </div>

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>