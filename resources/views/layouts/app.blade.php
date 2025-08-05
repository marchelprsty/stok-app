<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Aplikasi Stok Gudang')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        display: flex;
    }
    .sidebar {
        width: 180px; /* semula 220px, kini lebih ramping */
        background-color: #343a40;
        height: 100vh;
        color: white;
        padding: 20px 15px;
    }
    .sidebar a {
        color: #fff;
        text-decoration: none;
        display: block;
        margin: 8px 0;
        font-size: 14px;
    }
    .sidebar a:hover {
        color: #ffc107;
    }
    .content {
        flex: 1;
        padding: 20px;
        background-color: #f8f9fa;
    }
</style>

    @stack('styles')
</head>
<body>

    <div class="sidebar">
        <h4>Menu</h4>
        <a href="{{ route('stok.index') }}">Stok Barang</a>
        <a href="{{ route('stock-in.index') }}">Barang Masuk</a>
        <a href="{{ route('stock-out.index') }}">Barang Keluar</a>
    </div>

    <div class="content">
        <h2>@yield('title')</h2>
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>
