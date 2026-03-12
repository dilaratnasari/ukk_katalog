<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Katalog Produk') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --sage-main: #9daf91;
            --sage-dark: #7d8d73;
            --sage-soft: #e4ebe0;
            --bg-creme: #fcfaf7;
        }

        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Background dengan gradasi lembut Sage ke Creme */
        body {
            height: 100%;
            background: linear-gradient(135deg, #f0f4ec 0%, #fcfaf7 100%);
            background-attachment: fixed;
            color: #4a5446;
        }

        .auth-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
            /* Dekorasi elemen lingkaran di latar belakang */
            position: relative;
            overflow: hidden;
        }

        /* Ornamen Aesthetic */
        .auth-container::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(157, 175, 145, 0.2);
            border-radius: 50%;
            top: -100px;
            right: -100px;
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(15px); /* Efek Kaca Blur */
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            z-index: 10;
        }

        .auth-header {
            background: transparent;
            padding: 3rem 1.5rem 1.5rem;
            text-align: center;
        }

        .auth-logo {
            background: var(--sage-main);
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 2rem;
            box-shadow: 0 10px 20px rgba(157, 175, 145, 0.3);
        }

        .auth-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--sage-dark);
            letter-spacing: -0.5px;
        }

        .auth-subtitle {
            font-size: 0.9rem;
            color: #889284;
            margin-top: 5px;
        }

        .auth-body {
            padding: 1rem 2rem 2.5rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--sage-dark);
            font-size: 0.85rem;
            margin-left: 5px;
        }

        .form-control {
            border: 1px solid var(--sage-soft);
            border-radius: 15px;
            padding: 0.75rem 1.2rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            background-color: rgba(255, 255, 255, 0.5);
        }

        .form-control:focus {
            background-color: #fff;
            border-color: var(--sage-main);
            box-shadow: 0 0 0 4px rgba(157, 175, 145, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 0.9rem;
            font-size: 0.95rem;
            font-weight: 700;
            border: none;
            border-radius: 15px;
            background: var(--sage-main);
            color: #fff;
            transition: all 0.3s ease;
            margin-top: 1rem;
            box-shadow: 0 8px 15px rgba(157, 175, 145, 0.2);
        }

        .btn-login:hover {
            background: var(--sage-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(157, 175, 145, 0.3);
        }

        .auth-footer {
            padding: 1.5rem;
            text-align: center;
            border-top: 1px solid rgba(157, 175, 145, 0.1);
            font-size: 0.85rem;
        }

        .auth-link {
            color: var(--sage-main);
            text-decoration: none;
            font-weight: 700;
        }

        .auth-link:hover {
            color: var(--sage-dark);
            text-decoration: underline;
        }

        .form-check-input:checked {
            background-color: var(--sage-main);
            border-color: var(--sage-main);
        }

        /* Animasi masuk */
        .auth-card {
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo">
                    <i class="bi bi-leaf"></i>
                </div>
                <h2 class="auth-title">Selamat Datang</h2>
                <p class="auth-subtitle">Kelola produk dengan cara yang lebih indah.</p>
            </div>

            <div class="auth-body">
                {{ $slot }}
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>