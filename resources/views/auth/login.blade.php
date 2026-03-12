<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Modern Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            /* Ini akan menghapus warna biru tua di belakang */
            background-color: #fdfaf5; 
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 420px; /* Lebar maksimal kotak agar tidak terlalu lebar */
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(157, 175, 145, 0.1);
            border: 1px solid #f0f4ec;
        }

        .header {
            text-align: center;
            margin-bottom: 32px;
        }

        .icon-box {
            width: 60px;
            height: 60px;
            background: #f0f4ec;
            color: #9daf91;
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
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #555e50;
            margin-bottom: 8px;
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
        }

        input:focus {
            border-color: #9daf91;
            background: white;
            box-shadow: 0 0 0 4px rgba(157, 175, 145, 0.1);
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            font-size: 13px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            color: #8e8d8a;
        }

        .checkbox-group input {
            width: auto;
            margin-right: 8px;
            accent-color: #9daf91;
        }

        .forgot-link {
            color: #9daf91;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #9daf91;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-login:hover {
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
            font-size: 12px;
            margin-top: 4px;
            list-style: none;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="header">
            <div class="icon-box">
                <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h1 class="title">Selamat Datang</h1>
            <p class="subtitle">Silakan masuk untuk melanjutkan</p>
        </div>

        @if (session('status'))
            <div style="background: #f0f4ec; color: #9daf91; padding: 10px; border-radius: 8px; font-size: 13px; margin-bottom: 16px;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com">
                @if($errors->has('email'))
                    <ul class="error-msg"><li>{{ $errors->first('email') }}</li></ul>
                @endif
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="••••••••">
                @if($errors->has('password'))
                    <ul class="error-msg"><li>{{ $errors->first('password') }}</li></ul>
                @endif
            </div>

            <div class="options">
                <label class="checkbox-group">
                    <input type="checkbox" name="remember"> Ingat saya
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
                @endif
            </div>

            <button type="submit" class="btn-login">MASUK SEKARANG</button>
        </form>

        <div class="footer">
            Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
        </div>
    </div>

</body>
</html>