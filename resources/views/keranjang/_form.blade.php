{{-- Kolom kanan halaman keranjang: form data pemesan, cara terima, dan pembayaran --}}
<aside class="panel">
    <form id="formPesan" method="POST" action="{{ route('pesanan.store') }}"
        data-subtotal="{{ $subtotal }}" data-ongkir="{{ config('toko.ongkir') }}">
        @csrf
        <b>Pengambilan &amp; Pembayaran</b>

        <label for="nama">Nama pemesan</label>
        <input id="nama" name="nama" value="{{ old('nama') }}" autocomplete="name" required>

        <label for="hp">Nomor WhatsApp (opsional)</label>
        <input id="hp" name="hp" type="tel" inputmode="tel" value="{{ old('hp') }}" autocomplete="tel">

        <div class="lb">Cara terima</div>
        <div class="seg">
            <label class="opt">
                <input type="radio" name="mode" value="ambil" {{ old('mode', 'ambil') == 'ambil' ? 'checked' : '' }}>Ambil di warung
            </label>
            <label class="opt">
                <input type="radio" name="mode" value="antar" {{ old('mode') == 'antar' ? 'checked' : '' }}>Diantar
            </label>
        </div>

        {{-- Muncul kalau pilih "Ambil di warung" --}}
        <div id="bAmbil">
            <div class="lb">Jam ambil</div>
            <div class="seg">
                @foreach(config('toko.jam_ambil') as $jam)
                <label class="opt">
                    <input type="radio" name="jam_ambil" value="{{ $jam }}" {{ old('jam_ambil', '17.00') == $jam ? 'checked' : '' }}>{{ $jam }}
                </label>
                @endforeach
            </div>
        </div>

        {{-- Muncul kalau pilih "Diantar" --}}
        <div id="bAntar" class="hidden">
            <label for="alamat">Alamat antar</label>
            <textarea id="alamat" name="alamat" rows="2">{{ old('alamat') }}</textarea>
        </div>

        <div class="lb">Metode bayar</div>
        @foreach(config('toko.metode_bayar') as $nama => $keterangan)
        <label class="opt pay">
            <input type="radio" name="metode_bayar" value="{{ $nama }}" {{ old('metode_bayar', 'Tunai saat ambil') == $nama ? 'checked' : '' }}>
            <i></i>
            <span><b>{{ $nama }}</b><small>{{ $keterangan }}</small></span>
        </label>
        @endforeach

        <div class="sm mt-12"><span>Subtotal ({{ array_sum($keranjang) }} barang)</span><span>@rp($subtotal)</span></div>
        <div class="sm"><span>Biaya antar</span><span id="ongkir">Rp0</span></div>
        <div class="tot"><span>Total</span><span id="total">@rp($subtotal)</span></div>

        <button class="btn w" type="submit">Kirim Pesanan</button>
    </form>
</aside>
