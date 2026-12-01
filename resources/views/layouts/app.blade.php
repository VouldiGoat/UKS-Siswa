<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistem Informasi UKS')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-brand">
            UKS PPLG
        </div>

        <div class="nav-menu">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('siswa.index') }}">Data Siswa</a>
            <a href="{{ route('obat.index') }}">Data Obat</a>
            <a href="{{ route('kunjungan.index') }}">Kunjungan</a>
        </div>
    </nav>

    <!-- Konten -->
    <main class="container">

        <div class="page-header">
            <h1>@yield('heading', 'Dashboard')</h1>
        </div>

        <!-- Pesan berhasil -->
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Pesan error -->
        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <!-- Isi halaman -->
        @yield('content')

    </main>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} Sistem Informasi UKS PPLG</p>
    </footer>

</body>
</html>
