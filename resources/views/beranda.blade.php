@extends('layouts.app')
@section('judul', config('toko.nama') . ' – Sembako lengkap, tinggal pesan')
@section('isi')
<section class="hero">
    <div>
        <span class="tag"style="position:relative; top:10px;">Ambil sore hari atau diantar ke rumah</span>
        <h1>Sembako lengkap, tinggal pesan.</h1>
        <p>Pilih belanjaan dari rumah, tentukan jam ambil atau minta diantar, lalu bayar sesuai cara yang paling mudah
            buat kamu.</p>
        <div class="row">
            <a class="btn" href="#produk">Mulai Belanja</a>
            <a class="btn o" target="_blank" rel="noopener" href="https://wa.me/{{ config('toko.wa') }}">Pesan lewat
                WhatsApp</a>
        </div>
    </div>
    <aside class="steps">
        <h2>Pesan dalam 3 langkah</h2>
        <ol>
            <li><i>1</i>
                <div><b>Pilih belanjaan</b><small>Cari produk atau pilih paket siap olah.</small></div>
            </li>
            <li><i>2</i>
                <div><b>Tentukan ambil atau antar</b><small>Pilih jam ambil sore hari atau minta diantar.</small></div>
            </li>
            <li><i>3</i>
                <div><b>Bayar sesuai kemampuan</b><small>Tunai, transfer bank, atau QRIS.</small></div>
            </li>
        </ol>
    </aside>
</section>

<div class="info">
    <div><b>Ambil sore hari</b><small>Pesanan siap saat kamu pulang kerja.</small></div>
    <div><b>Layanan antar</b><small>Diantar ke rumah atau kost.</small></div>
    <div><b>Bayar fleksibel</b><small>Tunai, transfer bank, atau QRIS.</small></div>
    <div><b>Beli eceran</b><small>Beli secukupnya, tanpa harus satu karung.</small></div>
</div>

<div class="sec" id="harga">
    <h2>Papan Harga Hari Ini</h2>
    <small>Diperbarui {{ $tanggal }} · <span class="pill up">{{ $naik }} naik</span> <span class="pill dn">{{ $turun }}
            turun</span></small>
</div>
<div class="panel board">
    @foreach($papan as $p)
    <div class="br">
        <div><b>{{ $p->nama }}</b><small>{{ $p->keterangan }}</small></div>
        @if($p->selisih != 0)<s>@rp($p->harga_kemarin)</s>@endif
        <b>@rp($p->harga)</b>
        @include('partials.tren', ['p' => $p, 'panjang' => true])
    </div>
    @endforeach
</div>

<div class="chips" style="margin-top:24px" role="group" aria-label="Kategori">
    @php $semua = ['semua' => 'Semua'] + collect(\App\Models\Produk::KATEGORI)->except('paket')->all(); @endphp
    @foreach($semua as $k => $nama)
    <a class="chip {{ $kategori === $k ? 'on' : '' }}"
        href="{{ route('beranda', ['kategori' => $k, 'q' => $q ?: null]) }}#produk">{{ $nama }}</a>
    @endforeach
</div>

<div class="sec" id="paket">
    <h2>Paket Siap Olah</h2>
</div>
<div class="g3">
    @foreach($paket as $p)
    <article class="card">
        <div class="row" style="justify-content:space-between"><span class="ic">{{ $p->ikon }}</span><span
                class="hemat">Hemat</span></div>
        <h3>{{ $p->nama }}</h3>
        <p class="u">{{ $p->keterangan }}</p>
        <div class="foot"><span class="price">@rp($p->harga)</span>@include('partials.kontrol', ['p' => $p, 'paket' =>
            true])</div>
    </article>
    @endforeach
</div>

<div class="sec" id="produk">
    <h2>Produk Terlaris</h2>
</div>
<div class="g4">
    @forelse($produk as $p)
    <article class="card">
        <div class="pic" aria-hidden="true">{{ $p->ikon }}</div>
        <h3>{{ $p->nama }}</h3>
        <p class="u">{{ $p->keterangan }}</p>
        <div class="foot"><span><span class="price">@rp($p->harga)</span> @include('partials.tren', ['p' =>
                $p])</span>@include('partials.kontrol', ['p' => $p])</div>
    </article>
    @empty
    <div class="empty" style="grid-column:1/-1">Barang tidak ditemukan. Coba kata lain atau pilih “Semua”.</div>
    @endforelse
</div>
@endsection