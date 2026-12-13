<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RuangBaca</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f5f4fa;
            padding: 25px;
        }

        .login-container {
            width: 950px;
            max-width: 100%;
            display: flex;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(48,43,101,0.12);
        }

        .login-left {
            width: 45%;
            min-height: 530px;
            background:
                linear-gradient(
                    rgba(48,43,101,0.78),
                    rgba(48,43,101,0.82)
                ),
                url('/images/perpustakaan-login.jpg');

            background-size: cover;
            background-position: center;
            color: white;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-left h1 {
            font-size: 34px;
            margin-bottom: 18px;
            font-weight: 700;
        }

        .login-left p {
            line-height: 1.9;
            color: #f0edff;
            font-size: 15px;
        }

        .login-right {
            width: 55%;
            padding: 55px 45px;
        }

        .login-right h2 {
            color: #302B65;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #888;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #302B65;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            font-size: 13px;
        }

        input:focus {
            border-color: #6554B8;
            box-shadow: 0 0 0 3px rgba(101,84,184,0.08);
        }

        button {
            width: 100%;
            padding: 13px;
            background: #302B65;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 10px;
            transition: 0.2s;
        }

        button:hover {
            background: #6554B8;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .success {
            color: #15803d;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            padding: 11px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .login-links {
            margin-top: 22px;
            text-align: center;
            font-size: 13px;
            color: #777;
            line-height: 2;
        }

        .login-links a {
            color: #6554B8;
            font-weight: 600;
            text-decoration: none;
        }

        .login-links a:hover {
            text-decoration: underline;
        }

        .forgot-info {
            margin-top: 12px;
            color: #999;
            font-size: 12px;
        }

        @media (max-width: 650px) {
            body {
                padding: 15px;
            }

            .login-container {
                flex-direction: column;
            }

            .login-left {
                width: 100%;
                min-height: 220px;
                padding: 35px 25px;
            }

            .login-left h1 {
                font-size: 27px;
            }

            .login-left p {
                font-size: 13px;
            }

            .login-right {
                width: 100%;
                padding: 35px 25px;
            }

            .login-right h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="login-left">
        <h1>RuangBaca</h1>

        <p>
            Selamat Datang di Sistem Informasi Perpustakaan.
            Kelola dan temukan berbagai koleksi buku dengan
            mudah melalui RuangBaca.
        </p>
    </div>

    <div class="login-right">

        <h2>Selamat Datang!</h2>
        <p class="subtitle">Silakan login untuk melanjutkan.</p>

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                >
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit">Login</button>
        </form>

        <div class="login-links">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar Sekarang</a>

            <p class="forgot-info">
                Lupa password? Fitur pemulihan password akan segera tersedia.
            </p>
        </div>

    </div>

</div>

</body>
</html>
