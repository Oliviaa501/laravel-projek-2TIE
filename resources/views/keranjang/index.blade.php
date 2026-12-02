@extends('layouts.app')
@section('judul', 'Keranjang Belanja – ' . config('toko.nama'))
@section('isi')
<h1 class="pt">Keranjang Belanja</h1>
@if($items->isEmpty())
<div class="empty" style="margin-top:16px">Keranjang masih kosong. <a href="{{ route('beranda') }}"
    style="color:var(--g);font-weight:700">Pilih belanjaan dulu</a>.</div>
@else
<p class="mut" style="font-size:15px">{{ $items->count() }} barang siap dipesan. Cek lagi sebelum dikirim ke warung.</p>
<div class="two">
  <div>
    <div class="panel" style="padding:4px 18px">
      @foreach($items as $i)
      <div class="ln">
        <span class="ic">{{ $i->produk->ikon }}</span>
        <div>
          <b>{{ $i->produk->nama }}</b><small>{{ $i->produk->keterangan }}</small>
          <form method="POST" action="{{ route('keranjang.hapus', $i->produk) }}">@csrf @method('DELETE')<button
              class="del" type="submit">Hapus</button></form>
        </div>
        @include('partials.kontrol', ['p' => $i->produk])
        <b style="min-width:84px;text-align:right">@rp($i->subtotal)</b>
      </div>
      @endforeach
    </div>
    <div class="panel" style="margin-top:14px">
      <label for="catatan" style="margin-top:0;font-size:14px;color:var(--ink)">Catatan untuk penjual</label>
      <textarea id="catatan" name="catatan" form="formPesan" rows="2"
        placeholder="Contoh: telur yang masih segar ya, Bu. Saya ambil jam 5 sore.">{{ old('catatan') }}</textarea>
    </div>
    <div class="kode">
      <div><b>Pesanan akan diambil orang lain?</b>
        <p class="mut" style="color:inherit">Bagikan kode pesanan ke keluarga atau teman. Mereka cukup menyebutkan kode
          saat mengambil di warung.</p>
      </div>
      <b class="c">{{ $kode }}</b>
    </div>
  </div>

  <aside class="panel">
    <form id="formPesan" method="POST" action="{{ route('pesanan.store') }}">
      @csrf
      <b>Pengambilan &amp; Pembayaran</b>
      <label for="nama">Nama pemesan</label>
      <input id="nama" name="nama" value="{{ old('nama') }}" autocomplete="name" required>
      <label for="hp">Nomor WhatsApp (opsional)</label>
      <input id="hp" name="hp" type="tel" inputmode="tel" value="{{ old('hp') }}" autocomplete="tel">

      <div class="lb">Cara terima</div>
      <div class="seg">
        <label class="opt"><input type="radio" name="mode" value="ambil" {{ old('mode', 'ambil' )==='ambil' ? 'checked'
            : '' }}>Ambil di warung</label>
        <label class="opt"><input type="radio" name="mode" value="antar" {{ old('mode')==='antar' ? 'checked' : ''
            }}>Diantar</label>
      </div>

      <div id="bAmbil">
        <div class="lb">Jam ambil</div>
        <div class="seg">
          @foreach(config('toko.jam_ambil') as $j)
          <label class="opt"><input type="radio" name="jam_ambil" value="{{ $j }}" {{ old('jam_ambil', '17.00' )===$j
              ? 'checked' : '' }}>{{ $j }}</label>
          @endforeach
        </div>
      </div>
      <div id="bAntar" class="hidden">
        <label for="alamat">Alamat antar</label>
        <textarea id="alamat" name="alamat" rows="2">{{ old('alamat') }}</textarea>
      </div>

      <div class="lb">Metode bayar</div>
      @foreach(config('toko.metode_bayar') as $nama => $ket)
      <label class="opt pay"><input type="radio" name="metode_bayar" value="{{ $nama }}" {{
          old('metode_bayar', 'Tunai saat ambil' )===$nama ? 'checked' : '' }}><i></i><span><b>{{ $nama }}</b><small>{{
            $ket }}</small></span></label>
      @endforeach

      <div class="sm" style="margin-top:12px"><span>Subtotal ({{ array_sum($keranjang) }}
          barang)</span><span>@rp($subtotal)</span></div>
      <div class="sm"><span>Biaya antar</span><span id="ongkir">Rp0</span></div>
      <div class="tot"><span>Total</span><span id="total">@rp($subtotal)</span></div>
      <button class="btn w" type="submit">Kirim Pesanan</button>
    </form>
  </aside>
</div>
@push('skrip')
<script>
  const sub = {{ $subtotal }}, ong = {{ config('toko.ongkir') }};
  const rp = n => 'Rp' + n.toLocaleString('id-ID');
  function ubahMode() {
    const antar = document.querySelector('input[name=mode]:checked').value === 'antar';
    document.getElementById('bAmbil').classList.toggle('hidden', antar);
    document.getElementById('bAntar').classList.toggle('hidden', !antar);
    document.getElementById('ongkir').textContent = rp(antar ? ong : 0);
    document.getElementById('total').textContent = rp(sub + (antar ? ong : 0));
  }
  document.querySelectorAll('input[name=mode]').forEach(r => r.addEventListener('change', ubahMode));
  ubahMode();
</script>
@endpush
@endif
@endsection