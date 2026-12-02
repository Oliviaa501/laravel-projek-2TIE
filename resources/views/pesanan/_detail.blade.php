@php
$baris = $pesanan->items->map(fn ($i) => "- {$i->nama} x{$i->jumlah}")->implode("\n");
$teks = "Halo " . config('toko.nama') . ", saya {$pesanan->nama} (pesanan {$pesanan->kode}).\n{$baris}\nTotal Rp" .
number_format($pesanan->total, 0, ',', '.') . ". "
. ($pesanan->mode === 'ambil' ? "Ambil jam {$pesanan->jam_ambil}" : "Antar ke {$pesanan->alamat}") . ". Bayar:
{$pesanan->metode_bayar}.";
@endphp
<div class="panel" style="max-width:600px">
    <div class="row" style="justify-content:space-between">
        <h1 class="pt">Pesanan {{ $pesanan->kode }}</h1>
        <span class="pill {{ $pesanan->status === 'selesai' ? 'dn' : 'am' }}">{{
            \App\Models\Pesanan::STATUS[$pesanan->status] }}</span>
    </div>
    <p class="mut" style="margin:6px 0 12px">Atas nama {{ $pesanan->nama }} · {{ $pesanan->mode === 'ambil' ? 'Ambil di
        warung jam ' . $pesanan->jam_ambil : 'Diantar ke ' . $pesanan->alamat }} · {{ $pesanan->metode_bayar }}</p>
    @foreach($pesanan->items as $i)
    <div class="sm"><span>{{ $i->nama }} × {{ $i->jumlah }}</span><span>@rp($i->harga * $i->jumlah)</span></div>
    @endforeach
    @if($pesanan->ongkir)<div class="sm"><span>Biaya antar</span><span>@rp($pesanan->ongkir)</span></div>@endif
    <div class="tot"><span>Total</span><span>@rp($pesanan->total)</span></div>
    <div class="row">
        <a class="btn" target="_blank" rel="noopener"
            href="https://wa.me/{{ config('toko.wa') }}?text={{ rawurlencode($teks) }}">Kirim konfirmasi lewat
            WhatsApp</a>
        <a class="btn o" href="{{ route('beranda') }}">Belanja lagi</a>
    </div>
    <p class="mut" style="margin-top:12px">Simpan kode {{ $pesanan->kode }} untuk cek status atau jika pesanan diambil
        orang lain.</p>
</div>