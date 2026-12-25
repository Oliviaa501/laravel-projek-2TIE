{{-- Daftar produk (hasil filter kategori dan pencarian) --}}
<div class="sec" id="produk">
    <h2>Produk Terlaris</h2>
</div>

<div class="g4">
    @forelse($produk as $p)
    <article class="card">
        <div class="pic" aria-hidden="true">{{ $p->ikon }}</div>
        <h3>{{ $p->nama }}</h3>
        <p class="u">{{ $p->keterangan }}</p>
        <div class="foot">
            <span>
                <span class="price">@rp($p->harga)</span>
                @include('partials.tren', ['p' => $p])
            </span>
            @include('partials.kontrol', ['p' => $p])
        </div>
    </article>
    @empty
    <div class="empty kolom-penuh">Barang tidak ditemukan. Coba kata lain atau pilih “Semua”.</div>
    @endforelse
</div>
