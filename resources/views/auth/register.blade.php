<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | Modern Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            /* Menghapus warna biru tua background bawaan */
            background-color: #fdfaf5; 
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 40px 20px; /* Padding lebih besar untuk scroll di mobile */
        }

        .register-card {
            background: white;
            width: 100%;
            max-width: 450px; /* Ukuran kotak proporsional */
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(157, 175, 145, 0.1);
            border: 1px solid #f0f4ec;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .icon-box {
            width: 60px;
            height: 60px;
            background: #fdfaf5;
            color: #d4a373; /* Warna aksen cokelat pastel agar beda dengan login */
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .title {
            color: #555e50;
            font-size: 24px;
            font-weight: 700;
        }

        .subtitle {
            color: #8e8d8a;
            font-size: 14px;
            margin-top: 4px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #555e50;
            margin-bottom: 6px;
            margin-left: 4px;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            background: #fcfaf7;
            border: 1px solid #eaddcf;
            border-radius: 12px;
            outline: none;
            transition: all 0.3s;
            color: #555e50;
            font-size: 14px;
        }

        input:focus {
            border-color: #9daf91;
            background: white;
            box-shadow: 0 0 0 4px rgba(157, 175, 145, 0.1);
        }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: #9daf91;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
        }

        .btn-register:hover {
            background: #829477;
            transform: translateY(-2px);
        }

        .footer {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #f0f4ec;
            text-align: center;
            font-size: 14px;
            color: #8e8d8a;
        }

        .footer a {
            color: #9daf91;
            font-weight: 700;
            text-decoration: none;
        }

        /* Error message style */
        .error-msg {
            color: #e63946;
            font-size: 11px;
            margin-top: 4px;
            padding-left: 4px;
            list-style: none;
        }
    </style>
</head>
<body>

    <div class="register-card">
        <div class="header">
            <div class="icon-box">
                <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h1 class="title">Daftar Akun</h1>
            <p class="subtitle">Bergabunglah dengan komunitas kami</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Masukkan nama lengkap">
                @if($errors->has('name'))
                    <ul class="error-msg"><li>{{ $errors->first('name') }}</li></ul>
                @endif
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com">
                @if($errors->has('email'))
                    <ul class="error-msg"><li>{{ $errors->first('email') }}</li></ul>
                @endif
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Buat password minimal 8 karakter">
                @if($errors->has('password'))
                    <ul class="error-msg"><li>{{ $errors->first('password') }}</li></ul>
                @endif
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required placeholder="Ulangi password Anda">
            </div>

            <button type="submit" class="btn-register">DAFTAR SEKARANG</button>
        </form>

        <div class="footer">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>

</body>
</html>