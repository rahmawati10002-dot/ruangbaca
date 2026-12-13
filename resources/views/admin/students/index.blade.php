
@extends('layouts.admin')

@section('title', 'Data Siswa - RuangBaca')

@section('content')

<style>
    .page-title {
        margin-bottom: 10px;
    }

    .page-description {
        color: #555;
        margin-bottom: 20px;
    }

    .btn {
        display: inline-block;
        background: #6554b8;
        color: white;
        padding: 10px 16px;
        text-decoration: none;
        border-radius: 6px;
        margin-bottom: 5px;
        border: none;
        cursor: pointer;
    }

    .btn:hover {
        background: #50419c;
    }

    .search-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin: 15px 0 20px;
    }

    .search-form input {
        flex: 1;
        min-width: 200px;
        padding: 10px;
        border: 1px solid #d5d2e5;
        border-radius: 6px;
        font-size: 14px;
    }

    .btn-reset {
        display: inline-block;
        background: #eee;
        color: #302b65;
        padding: 10px 16px;
        text-decoration: none;
        border-radius: 6px;
    }

    .action-edit {
        color: #6554b8;
        text-decoration: none;
        margin-right: 8px;
    }

    .btn-password {
        background: #e9a23b;
        color: white;
        border: none;
        padding: 7px 12px;
        border-radius: 5px;
        cursor: pointer;
        margin-right: 8px;
    }

    .btn-password:hover {
        background: #c88725;
    }

    .btn-delete {
        background: #dc3545;
        color: white;
        border: none;
        padding: 7px 12px;
        border-radius: 5px;
        cursor: pointer;
    }

    .btn-delete:hover {
        background: #b02a37;
    }

    .success-message {
        background: #ecfdf3;
        color: #166534;
        border: 1px solid #bbf7d0;
        padding: 14px;
        border-radius: 8px;
        margin-bottom: 18px;
    }

    .password-result {
        background: #fff8e7;
        border: 1px solid #f4d28b;
        color: #754c00;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 18px;
    }

    .temporary-password {
        display: inline-block;
        background: white;
        padding: 8px 12px;
        border: 1px dashed #c88725;
        border-radius: 5px;
        font-weight: 700;
        letter-spacing: 1px;
        margin: 8px 0;
        color: #302b65;
    }

    .empty-data {
        text-align: center;
        color: #777;
    }

    .pagination-info {
        color: #666;
        font-size: 13px;
        margin-top: 15px;
    }

    .pagination-wrapper {
        margin-top: 15px;
    }
</style>

<div class="content-card">

    <h2 class="page-title">Data Siswa</h2>

    <p class="page-description">
        Daftar siswa perpustakaan RuangBaca.
    </p>

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if (session('temporary_password'))
        <div class="password-result">
            <strong>Password sementara berhasil dibuat!</strong>

            <p>
                Siswa: {{ session('temporary_password.name') }}
            </p>

            <p>Password sementara:</p>

            <div class="temporary-password">
                {{ session('temporary_password.password') }}
            </div>

            <p>
                Berikan password ini kepada siswa secara langsung.
                Minta siswa menggantinya setelah berhasil login.
            </p>
        </div>
    @endif

    <a href="{{ route('students.create') }}" class="btn">
        + Tambah Siswa
    </a>

    <!-- Form Pencarian -->
    <form action="{{ route('students.index') }}"
          method="GET"
          class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Cari nama siswa atau NIS..."
            value="{{ request('search') }}"
        >

        <button type="submit" class="btn">
            Cari
        </button>

        <a href="{{ route('students.index') }}" class="btn-reset">
            Reset
        </a>

    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>NIS</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $students->firstItem() + $loop->index }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->nis }}</td>
                    <td>{{ $student->email }}</td>

                    <td>
                        <a href="{{ route('students.edit', $student->id_user) }}"
                           class="action-edit">
                            Edit
                        </a>

                        <!-- Tombol Reset Password -->
                        <form action="{{ route('students.resetPassword', $student->id_user) }}"
                              method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Yakin ingin mereset password siswa ini? Password lama tidak akan bisa digunakan lagi.')">

                            @csrf

                            <button type="submit" class="btn-password">
                                Reset Password
                            </button>
                        </form>

                        <!-- Tombol Hapus -->
                        <form action="{{ route('students.destroy', $student->id_user) }}"
                              method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-delete">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-data">
                        @if(request('search'))
                            Data siswa tidak ditemukan.
                        @else
                            Belum ada data siswa.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination-info">
        Menampilkan {{ $students->firstItem() ?? 0 }}
        sampai {{ $students->lastItem() ?? 0 }}
        dari {{ $students->total() }} siswa.
    </div>

    <div class="pagination-wrapper">
        {{ $students->links() }}
    </div>

</div>

@endsection