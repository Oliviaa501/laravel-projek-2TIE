<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', config('toko.nama'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/toko.css') }}">
</head>

<body>
    <header class="top">
        <div class="bar wrap">
            <a class="logo" href="{{ route('beranda') }}"><span>W</span>{{ config('toko.nama') }}</a>
            <form class="cari" action="{{ route('beranda') }}" method="GET">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari beras, minyak, telur..."
                    aria-label="Cari barang">
            </form>
            <nav aria-label="Menu utama">
                <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'on' : '' }}">Beranda</a>
                <a href="{{ route('beranda') }}#paket">Paket Hemat</a>
                <a href="{{ route('pesanan.cek') }}" class="{{ request()->routeIs('pesanan.cek') ? 'on' : '' }}">Cek
                    Pesanan</a>
                <a class="btn" href="{{ route('keranjang.index') }}">Keranjang ({{ $jumlahKeranjang ?? 0 }})</a>
                @auth
                <a class="btn o" href="{{ route('penjual.pesanan.index') }}">Dashboard</a>
                @else
                <a class="btn o" href="{{ route('login') }}">Login</a>
                @endauth
            </nav>
        </div>
    </header>
    <main class="wrap">
        @if(session('sukses'))<div class="flash" role="status">{{ session('sukses') }}</div>@endif
        @if(session('galat'))<div class="flash err" role="alert">{{ session('galat') }}</div>@endif
        @if($errors->any())<div class="flash err" role="alert">
            <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>@endif
        @yield('isi')
    </main>
    <footer>
        <div class="wrap">
            <div><b>{{ config('toko.nama') }}</b><small>{{ config('toko.alamat') }} · Buka setiap hari {{
                    config('toko.jam_buka') }}</small></div>
            <div><b>Pesan lewat WhatsApp</b><small>{{ config('toko.wa_tampil') }}</small></div>
        </div>
    </footer>
    @stack('skrip')
</body>

</html>
