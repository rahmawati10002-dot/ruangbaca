
@extends('layouts.admin')

@section('title', 'Tambah Siswa - RuangBaca')

@section('content')

<style>
    .form-card {
        background: white;
        max-width: 800px;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
    }

    .form-card h2 {
        margin-top: 0;
        margin-bottom: 10px;
    }

    .form-description {
        color: #666;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-group label {
        display: block;
        margin-bottom: 7px;
        font-weight: bold;
    }

    .form-group input {
        width: 100%;
        padding: 11px;
        border: 1px solid #d5d2e5;
        border-radius: 6px;
        box-sizing: border-box;
        font-size: 14px;
        color: #302b65;
    }

    .form-group input:focus {
        outline: none;
        border-color: #6554b8;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
    }

    .btn-save, .btn-back {
        padding: 10px 17px;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-save {
        background: #6554b8;
        color: white;
    }

    .btn-back {
        background: #eee;
        color: #302b65;
    }

    .error {
        color: #b42318;
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }

    .error-box {
        background: #fff0f0;
        padding: 12px 15px;
        border-radius: 6px;
        margin-bottom: 20px;
        color: #b42318;
    }
</style>

<div class="form-card">

    <h2>Tambah Siswa</h2>

    <p class="form-description">
        Masukkan informasi siswa yang akan ditambahkan.
    </p>

    @if ($errors->any())
        <div class="error-box" role="alert">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Nama Siswa</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                autocomplete="name"
                required
                @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
            >
            @error('name')
                <span class="error" id="name-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="nis">NIS</label>
            <input
                type="text"
                id="nis"
                name="nis"
                value="{{ old('nis') }}"
                required
                @error('nis') aria-invalid="true" aria-describedby="nis-error" @enderror
            >
            @error('nis')
                <span class="error" id="nis-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="email"
                required
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
            >
            @error('email')
                <span class="error" id="email-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="new-password"
                required
                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
            >
            @error('password')
                <span class="error" id="password-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-actions">
            <a href="{{ route('students.index') }}" class="btn-back">
                Kembali
            </a>

            <button type="submit" class="btn-save">
                Simpan Siswa
            </button>
        </div>

    </form>

</div>

@endsection
