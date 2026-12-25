{{-- Kolom kiri halaman keranjang: barang, catatan, dan kode pesanan --}}
<div>
    <div class="panel panel-daftar">
        @foreach($items as $i)
        <div class="ln">
            <span class="ic">{{ $i->produk->ikon }}</span>
            <div>
                <b>{{ $i->produk->nama }}</b><small>{{ $i->produk->keterangan }}</small>
                <form method="POST" action="{{ route('keranjang.hapus', $i->produk->id) }}">
                    @csrf
                    @method('DELETE')
                    <button class="del" type="submit">Hapus</button>
                </form>
            </div>
            @include('partials.kontrol', ['p' => $i->produk])
            <b class="harga-baris">@rp($i->subtotal)</b>
        </div>
        @endforeach
    </div>

    <div class="panel mt-14">
        <label class="label-judul" for="catatan">Catatan untuk penjual</label>
        {{-- form="formPesan": kolom ini ikut terkirim bersama form pesanan di sebelah kanan --}}
        <textarea id="catatan" name="catatan" form="formPesan" rows="2"
            placeholder="Contoh: telur yang masih segar ya, Bu. Saya ambil jam 5 sore.">{{ old('catatan') }}</textarea>
    </div>

    <div class="kode">
        <div>
            <b>Pesanan akan diambil orang lain?</b>
            <p class="mut">Bagikan kode pesanan ke keluarga atau teman. Mereka cukup menyebutkan kode saat mengambil di warung.</p>
        </div>
        <b class="c">{{ $kode }}</b>
    </div>
</div>
