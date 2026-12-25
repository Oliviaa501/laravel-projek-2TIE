{{-- Isian produk, dipakai form tambah dan form edit. Butuh: $produk, $daftarKategori --}}
<div class="fgrid">
    <div>
        <label for="nama">Nama produk</label>
        <input id="nama" name="nama" value="{{ old('nama', $produk->nama) }}" required>
    </div>

    <div>
        <label for="keterangan">Keterangan / ukuran</label>
        <input id="keterangan" name="keterangan" value="{{ old('keterangan', $produk->keterangan) }}"
            placeholder="Contoh: 5 kg / karung">
    </div>

    <div>
        <label for="harga">Harga (Rp)</label>
        <input id="harga" name="harga" type="number" min="0" step="500" value="{{ old('harga', $produk->harga) }}" required>
        @if($produk->exists)
        <p class="mut mt-4">Jika harga diubah, harga lama otomatis menjadi harga kemarin di papan harga.</p>
        @endif
    </div>

    <div>
        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori">
            @foreach($daftarKategori as $kode => $nama)
            <option value="{{ $kode }}" {{ old('kategori', $produk->kategori) == $kode ? 'selected' : '' }}>{{ $nama }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="ikon">Ikon (emoji)</label>
        <input id="ikon" name="ikon" maxlength="8" value="{{ old('ikon', $produk->ikon) }}">
    </div>

    <div>
        <div class="lb">Stok</div>
        <label class="label-cek">
            <input type="checkbox" name="tersedia" value="1" {{ old('tersedia', $produk->tersedia) ? 'checked' : '' }}>
            Tersedia (hilangkan centang jika habis)
        </label>
    </div>
</div>
