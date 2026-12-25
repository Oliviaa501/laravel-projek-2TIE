{{-- Rincian satu pesanan. Butuh: $pesanan --}}
<div class="panel kotak-detail">
    <div class="row antara">
        <h1 class="pt">Pesanan {{ $pesanan->kode }}</h1>
        <span class="pill {{ $pesanan->status == 'selesai' ? 'dn' : 'am' }}">{{ $pesanan->namaStatus() }}</span>
    </div>

    <p class="mut mt-8 mb-12">
        Atas nama {{ $pesanan->nama }} ·
        {{ $pesanan->mode == 'ambil' ? 'Ambil di warung jam ' . $pesanan->jam_ambil : 'Diantar ke ' . $pesanan->alamat }} ·
        {{ $pesanan->metode_bayar }}
    </p>

    @foreach($pesanan->items as $i)
    <div class="sm"><span>{{ $i->nama }} × {{ $i->jumlah }}</span><span>@rp($i->harga * $i->jumlah)</span></div>
    @endforeach

    @if($pesanan->ongkir)
    <div class="sm"><span>Biaya antar</span><span>@rp($pesanan->ongkir)</span></div>
    @endif

    <div class="tot"><span>Total</span><span>@rp($pesanan->total)</span></div>

    <div class="row">
        <a class="btn" target="_blank" rel="noopener"
            href="https://wa.me/{{ config('toko.wa') }}?text={{ rawurlencode($pesanan->teksWhatsApp()) }}">Kirim konfirmasi lewat WhatsApp</a>
        <a class="btn o" href="{{ route('beranda') }}">Belanja lagi</a>
    </div>

    <p class="mut mt-12">Simpan kode {{ $pesanan->kode }} untuk cek status atau jika pesanan diambil orang lain.</p>
</div>
