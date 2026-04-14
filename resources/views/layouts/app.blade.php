<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan')</title>
    
    <link href="https://googleapis.com" rel="stylesheet">
    
    <style>
        :root {
            --red-main: #e63946;
            --bg-light: #f8f9fa;
            --white: #ffffff;
            --text-dark: #2d3436;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Quicksand', sans-serif;
            background-color: var(--bg-light);
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* SIDEBAR NEMPEL (FULL HEIGHT) */
        .sidebar {
            width: 250px;
            background: var(--red-main);
            display: flex;
            flex-direction: column;
            height: 100%; /* Tinggi full */
        }

        .sidebar-brand {
            padding: 25px;
            text-align: center;
            color: var(--white);
            font-weight: 700;
            font-size: 20px;
            background: rgba(0,0,0,0.1); /* Biar ada beda warna dikit di header */
        }

        .nav-menu {
            padding: 10px 0;
            display: flex;
            flex-direction: column;
        }

        .nav-item {
            padding: 15px 25px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
            border-left: 5px solid transparent;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: var(--white);
        }

        .nav-item.active {
            background: rgba(255, 255, 255, 0.15);
            color: var(--white);
            border-left: 5px solid var(--white); /* Indikator aktif simpel */
        }

        /* AREA KONTEN */
        .main-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .topbar {
            height: 70px;
            background: var(--white);
            display: flex;
            align-items: center;
            padding: 0 30px;
            border-bottom: 1px solid #dee2e6;
        }

        .topbar h2 {
            font-size: 20px;
            color: var(--text-dark);
        }

        .content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        /* Style Card di dalam konten (buat nanti) */
        .card-standar {
            background: white;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
    </style>
</head>
<body>

    <!-- SIDEBAR NEMPEL KE KIRI -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            PERPUS APP
        </div>
        
        <nav class="nav-menu">
            <a href="/dashboard" class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="/buku" class="nav-item {{ request()->is('buku*') ? 'active' : '' }}">Data Buku</a>
            <a href="/anggota" class="nav-item {{ request()->is('anggota*') ? 'active' : '' }}">Data Anggota</a>
            <a href="/transaksi" class="nav-item {{ request()->is('transaksi*') ? 'active' : '' }}">Transaksi</a>
        </nav>
    </aside>

    <div class="main-container">
        <header class="topbar">
            <h2>@yield('page-title', 'Dashboard Utama')</h2>
        </header>

        <main class="content">
            @yield('content')
        </main>
    </div>

</body>
</html>
