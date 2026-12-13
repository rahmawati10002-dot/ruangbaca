
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - RuangBaca</title>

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

        .register-container {
            width: 950px;
            max-width: 100%;
            display: flex;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(48,43,101,0.12);
        }

        .register-left {
            width: 42%;
            min-height: 620px;
            background:
                linear-gradient(
                    rgba(48,43,101,0.78),
                    rgba(48,43,101,0.82)
                ),
                url('/images/perpustakaan-login.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 45px 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .register-left h1 {
            font-size: 32px;
            margin-bottom: 17px;
        }

        .register-left p {
            line-height: 1.9;
            color: #f0edff;
            font-size: 14px;
        }

        .register-right {
            width: 58%;
            padding: 40px 45px;
        }

        .register-right h2 {
            color: #302B65;
            font-size: 25px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #888;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 500;
            color: #302B65;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            font-size: 12px;
        }

        input:focus {
            border-color: #6554B8;
            box-shadow: 0 0 0 3px rgba(101,84,184,0.08);
        }

        .field-error {
            color: #dc2626;
            font-size: 11px;
            margin-top: 5px;
        }

        .error-box {
            background: #fff0f0;
            border: 1px solid #ffcaca;
            color: #dc2626;
            padding: 11px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .register-button {
            width: 100%;
            padding: 13px;
            background: #302B65;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            margin-top: 7px;
            transition: 0.2s;
        }

        .register-button:hover {
            background: #6554B8;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #777;
        }

        .login-link a {
            color: #6554B8;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 650px) {
            body {
                padding: 15px;
            }

            .register-container {
                flex-direction: column;
            }

            .register-left {
                width: 100%;
                min-height: 190px;
                padding: 28px 25px;
            }

            .register-left h1 {
                font-size: 25px;
            }

            .register-left p {
                font-size: 12px;
            }

            .register-right {
                width: 100%;
                padding: 30px 25px;
            }

            .register-right h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<div class="register-container">

    <div class="register-left">
        <h1>RuangBaca</h1>

        <p>
            Bergabunglah dengan RuangBaca dan nikmati
            kemudahan mencari serta meminjam berbagai
            koleksi buku di perpustakaan sekolah.
        </p>
    </div>

    <div class="register-right">

        <h2>Daftar Akun Siswa</h2>

        <p class="subtitle">
            Silakan lengkapi data berikut untuk membuat akun.
        </p>

        @if ($errors->any())
            <div class="error-box">
                Terdapat kesalahan. Silakan periksa kembali data kamu.
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >
                @error('name')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Nomor Induk Siswa (NIS)</label>
                <input
                    type="text"
                    name="nis"
                    value="{{ old('nis') }}"
                    placeholder="Masukkan NIS"
                    required
                >
                @error('nis')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email aktif"
                    required
                >
                @error('email')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    required
                >
                @error('password')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <button type="submit" class="register-button">
                Daftar Sekarang
            </button>

        </form>

        <div class="login-link">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login di sini</a>
        </div>

    </div>

</div>

</body>
</html>
