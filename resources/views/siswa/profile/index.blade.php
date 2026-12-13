
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - RuangBaca</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f5f4fa;
            color: #333;
        }

        header {
            background: #302b65;
            color: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            font-size: 22px;
        }

        main {
            max-width: 850px;
            margin: auto;
            padding: 35px 20px;
        }

        .profile-card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,.04);
        }

        .profile-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .avatar {
            width: 105px;
            height: 105px;
            border-radius: 50%;
            background: #eeeafd;
            color: #6554b8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: 0 auto 12px;
            overflow: hidden;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hidden {
            display: none;
        }

        .profile-header h1 {
            color: #302b65;
            font-size: 23px;
        }

        .profile-header p {
            color: #888;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            color: #302b65;
            font-size: 13px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #ddd9ec;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
        }

        .form-group input:focus {
            border-color: #6554b8;
        }

        .help-text {
            color: #888;
            font-size: 11px;
            margin-top: 6px;
        }

        .btn-save {
            background: #6554b8;
            color: white;
            border: none;
            padding: 11px 22px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-save:hover {
            background: #50419c;
        }

        .btn-back {
            display: inline-block;
            margin-left: 8px;
            background: #eeeaf9;
            color: #6554b8;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .error {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
        }

        @media (max-width: 600px) {
            .profile-card {
                padding: 22px;
            }

            header {
                padding: 16px 5%;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>📚 RuangBaca</h2>
    <span>Profil Siswa</span>
</header>

<main>

    <div class="profile-card">

        <div class="profile-header">

            <div class="avatar">

                <img
                    id="preview-foto"
                    src="{{ $user->foto_profil ? asset('storage/' . $user->foto_profil) : '' }}"
                    alt="Foto profil"
                    class="{{ $user->foto_profil ? '' : 'hidden' }}"
                >

                <span
                    id="avatar-default"
                    class="{{ $user->foto_profil ? 'hidden' : '' }}"
                >
                    👤
                </span>

            </div>

            <h1>{{ $user->name }}</h1>
            <p>Profil Anggota Perpustakaan</p>

        </div>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <form
            action="{{ route('siswa.profile.update') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lengkap</label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                >

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Nomor Induk Siswa (NIS)</label>

                <input
                    type="text"
                    name="nis"
                    value="{{ old('nis', $user->nis) }}"
                >

                @error('nis')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                >

                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Foto Profil</label>

                <input
                    type="file"
                    name="foto_profil"
                    id="foto_profil"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <p class="help-text">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </p>

                @error('foto_profil')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-save">
                Simpan Perubahan
            </button>

            <a href="{{ route('siswa.dashboard') }}" class="btn-back">
                Kembali
            </a>

        </form>

<hr style="margin: 30px 0; border: none; border-top: 1px solid #eee;">

<h2 style="color: #302b65; font-size: 19px; margin-bottom: 18px;">
    Ubah Password
</h2>

@if(session('password_success'))
    <div class="success">
        {{ session('password_success') }}
    </div>
@endif

<form
    action="{{ route('siswa.profile.password') }}"
    method="POST"
>
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Password Lama</label>
        <input
            type="password"
            name="current_password"
            placeholder="Masukkan password lama"
            required
        >
        @error('current_password')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label>Password Baru</label>
        <input
            type="password"
            name="password"
            placeholder="Minimal 8 karakter"
            required
        >
        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label>Konfirmasi Password Baru</label>
        <input
            type="password"
            name="password_confirmation"
            placeholder="Ulangi password baru"
            required
        >
    </div>

    <button type="submit" class="btn-save">
        Ubah Password
    </button>
</form>


    </div>

</main>

<script>
    const inputFoto = document.getElementById('foto_profil');
    const previewFoto = document.getElementById('preview-foto');
    const avatarDefault = document.getElementById('avatar-default');

    inputFoto.addEventListener('change', function(event) {

        const file = event.target.files[0];

        if (!file) {
            return;
        }

        if (!file.type.startsWith('image/')) {
            alert('Silakan pilih file gambar.');
            inputFoto.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            inputFoto.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function(e) {
            previewFoto.src = e.target.result;
            previewFoto.classList.remove('hidden');
            avatarDefault.classList.add('hidden');
        };

        reader.readAsDataURL(file);
    });
</script>

</body>
</html>
