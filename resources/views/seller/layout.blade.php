<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Toko Kita · Penjual')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f6f3; color: #25372f; }
        .sidebar { background: #183b32; min-height: 100vh; }
        .sidebar a { color: #e7f0eb; }
        .card { border: 0; box-shadow: 0 5px 20px #173b3010; border-radius: 16px; }
        .money { font-weight: 700; color: #267353; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-2 sidebar p-4">
                <a href="{{ route('dashboard') }}" class="h4 text-decoration-none d-block mb-4">Kebun & Dapur</a>
                <nav class="nav flex-column gap-2">
                    <a class="nav-link" href="{{ route('dashboard') }}">Ringkasan</a>
                    <a class="nav-link" href="{{ route('produk.index') }}">Produk</a>
                    <a class="nav-link" href="{{ route('pelanggan.index') }}">Pelanggan</a>
                    <a class="nav-link" href="{{ route('orders.index') }}">Pesanan & bon</a>
                    <a class="nav-link" href="/">Lihat toko ↗</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="nav-link border-0 bg-transparent">Keluar</button>
                    </form>
                </nav>
            </aside>
            <main class="col-md-10 p-4 p-lg-5">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
