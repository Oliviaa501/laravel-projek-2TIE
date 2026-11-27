{{-- Menu samping panel penjual. Mau tambah menu baru? Tambah satu <a> di sini. --}}
<aside class="sidebar" aria-label="Menu penjual">
    <a class="side-brand" href="{{ route('penjual.pesanan.index') }}"><span>W</span>{{ config('toko.nama') }}</a>

    <div class="side-menu">
        <a href="{{ route('penjual.pesanan.index') }}"
            class="{{ request()->routeIs('penjual.pesanan.*') ? 'on' : '' }}">Pesanan masuk</a>
        <a href="{{ route('penjual.produk.index') }}"
            class="{{ request()->routeIs('penjual.produk.*') ? 'on' : '' }}">Kelola produk</a>
    </div>

    <div class="side-menu side-bawah">
        <a href="{{ route('beranda') }}">← Lihat toko</a>
    </div>
</aside>
