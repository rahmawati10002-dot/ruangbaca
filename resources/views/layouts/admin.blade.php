
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RuangBaca')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f8fc;
            color: #302b65;
        }

       .sidebar {
    width: 230px;
    height: 100vh;
    background: #302b65;
    color: white;
    position: fixed;
    top: 0;
    left: 0;
    padding: 25px 18px;
    display: flex;
    flex-direction: column;
}
        .logo {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .menu a {
            display: block;
            padding: 13px;
            margin-bottom: 8px;
            border-radius: 7px;
            color: white;
            text-decoration: none;
        }

        .menu a:hover,
        .menu a.active {
            background: #6554b8;
        }

        .main-content {
            margin-left: 230px;
            padding: 35px 30px;
            min-height: 100vh;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-header h2 {
            margin-bottom: 10px;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f0eef9;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 180px;
            }

            .main-content {
                margin-left: 180px;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="logo">📚 RuangBaca</div>
        

        <nav class="menu">
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('books.index') }}"
               class="{{ request()->routeIs('books.*') ? 'active' : '' }}">
                Data Buku
            </a>

            <a href="{{ route('students.index') }}"
               class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                Data Siswa
            </a>

            <a href="{{ route('borrowings.index') }}"
   class="{{ request()->routeIs('borrowings.*') ? 'active' : '' }}">
    Peminjaman
</a>
            <a href="{{ route('returns.index') }}"
   class="{{ request()->routeIs('returns.*') ? 'active' : '' }}">
    Pengembalian
</a>
            <a href="{{ route('reports.index') }}"
   class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
    Laporan
</a>
                </nav>

        <form action="{{ route('logout') }}" method="POST" style="margin-top: auto;">
            @csrf
            <button type="submit" style="
                width: 100%;
                padding: 12px;
                background: #ffffff;
                color: #302b65;
                border: none;
                border-radius: 7px;
                cursor: pointer;
                font-weight: bold;
            ">
                Logout
            </button>
        </form>

    </aside>

       <main class="main-content">
        @yield('content')
    </main>

    @stack('scripts')

</body>
</html>
