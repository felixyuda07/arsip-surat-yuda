<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Arsip Surat - Desa Karangduren</title>
    <!-- Bootstrap CDN cepat -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }

        .sidebar {
            width: 230px;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            background: #fff;
            border-right: 1px solid #ddd;
            padding: 20px;
        }

        .main {
            margin-left: 250px;
            padding: 24px;
        }

        .menu-item {
            display: block;
            padding: 8px 0;
            color: #000;
            text-decoration: none;
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="sidebar">
        <h5>Menu</h5>
        <hr>
        <a href="{{ route('surat.index') }}" class="menu-item">★ Arsip</a>
        <a href="{{ route('kategori.index') }}" class="menu-item">⚙ Kategori Surat</a>
        <a href="{{ route('about') }}" class="menu-item">ℹ About</a>
    </div>

    <div class="main">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>

</html>
