
@extends('layouts.admin')

@section('title', 'Edit Siswa - RuangBaca')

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
        color: #dc3545;
        font-size: 13px;
    }
</style>

<div class="form-card">

    <h2>Edit Data Siswa</h2>

    <p class="form-description">
        Perbarui informasi siswa RuangBaca.
    </p>

    <form action="{{ route('students.update', $student->id_user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Siswa</label>
            <input type="text" name="name"
                   value="{{ old('name', $student->name) }}" required>
            @error('name')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>NIS</label>
            <input type="text" name="nis"
                   value="{{ old('nis', $student->nis) }}" required>
            @error('nis')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email"
                   value="{{ old('email', $student->email) }}" required>
            @error('email')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-actions">
            <a href="{{ route('students.index') }}" class="btn-back">
                Kembali
            </a>

            <button type="submit" class="btn-save">
                Simpan Perubahan
            </button>
        </div>

    </form>

</div>

@endsection
