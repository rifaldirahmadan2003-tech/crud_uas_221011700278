<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin - Merchandise Maternal Disaster</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;

            background:
                linear-gradient(
                    120deg,
                    rgba(5, 10, 25, .92),
                    rgba(15, 12, 35, .78),
                    rgba(48, 24, 85, .72)
                ),
                url("{{ asset('images/bg.jpg') }}");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;

            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 450px;
            padding: 38px;

            background: rgba(24, 32, 49, .94);
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 22px;

            color: white;
            box-shadow: 0 25px 70px rgba(0,0,0,.5);
            backdrop-filter: blur(15px);
        }

        .login-logo {
            width: 115px;
            height: 115px;
            object-fit: contain;
            display: block;
            margin: 0 auto 18px;

            filter: drop-shadow(0 5px 15px rgba(139,92,246,.35));
        }

        .login-title {
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .login-subtitle {
            color: #9ca3af;
            font-size: 15px;
            margin-bottom: 28px;
        }

        .form-label {
            color: #f3f4f6;
            font-weight: 500;
        }

        .form-control {
            background: #111827;
            border: 1px solid #374151;
            color: white;
            padding: 13px;
            border-radius: 9px;
        }

        .form-control:focus {
            background: #111827;
            color: white;
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139,92,246,.15);
        }

        .form-control::placeholder {
            color: #9ca3af;
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 10px;

            background: linear-gradient(135deg, #7c3aed, #4f46e5);
            color: white;
            font-weight: bold;
            transition: .3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(124,58,237,.3);
            color: white;
        }

        .back-link {
            color: #a78bfa;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            color: white;
        }

        .form-check-label {
            color: #9ca3af;
        }

        /* INFORMASI AKUN DEMO */
        .demo-info {
            margin-top: 25px;
            padding: 17px;
            background: rgba(124, 58, 237, .10);
            border: 1px solid rgba(167, 139, 250, .35);
            border-radius: 12px;
        }

        .demo-title {
            color: #c4b5fd;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .demo-label {
            color: #9ca3af;
            font-size: 12px;
            margin-bottom: 4px;
        }

        .demo-value {
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            word-break: break-word;
            margin-bottom: 12px;
        }

        .demo-note {
            color: #9ca3af;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 0;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 28px 22px;
            }

            .login-logo {
                width: 95px;
                height: 95px;
            }
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center">

        <img
            src="{{ asset('images/logo.png') }}"
            alt="Logo Merchandise Maternal Disaster"
            class="login-logo"
        >

        <h4 class="login-title">Admin Login</h4>

        <p class="login-subtitle">
            Merchandise Maternal Disaster
        </p>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email Admin</label>

            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Masukkan email admin"
                value="{{ old('email') }}"
                required
                autofocus
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>

            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required
            >
        </div>

        <div class="form-check mb-4">
            <input
                type="checkbox"
                name="remember"
                class="form-check-input"
                id="remember"
            >

            <label class="form-check-label" for="remember">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="btn btn-login">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            Masuk sebagai Admin
        </button>

    </form>

    <!-- INFORMASI AKUN DEMO UAS -->
    <div class="demo-info">

        <div class="demo-title">
            <i class="bi bi-info-circle-fill me-2"></i>
            Sebelum masuk, gunakan akun demo berikut:
        </div>

        <div class="demo-label">Email Admin</div>
        <div class="demo-value">
            admin@gmail.com
        </div>

        <div class="demo-label">Password</div>
        <div class="demo-value">
            Admin12345
        </div>

        <p class="demo-note">
             Sistem Merchandise Maternal Disaster.
        </p>

    </div>

    <div class="text-center mt-4">
        <a href="{{ route('home') }}" class="back-link">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Website
        </a>
    </div>

</div>

</body>
</html>