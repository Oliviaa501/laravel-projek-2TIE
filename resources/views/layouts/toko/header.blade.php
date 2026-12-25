{{-- Bar atas halaman pembeli: logo, pencarian, menu, tombol keranjang --}}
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
            <a href="{{ route('pesanan.cek') }}" class="{{ request()->routeIs('pesanan.cek') ? 'on' : '' }}">Cek Pesanan</a>
            <a class="btn" href="{{ route('keranjang.index') }}">Keranjang ({{ $jumlahKeranjang ?? 0 }})</a>
            @auth
            <a class="btn o" href="{{ route('penjual.pesanan.index') }}">Dashboard</a>
            @else
            <a class="btn o" href="{{ route('login') }}">Login</a>
            @endauth
        </nav>
    </div>
</header>
