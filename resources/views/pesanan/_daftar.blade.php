{{-- Dipakai kalau hasil pencarian lebih dari satu pesanan --}}
<div class="panel kotak-cek">
    <strong>Ditemukan {{ $hasil->count() }} pesanan</strong>
    @foreach($hasil as $p)
    <div class="sm">
        <span><a href="{{ route('pesanan.show', $p->kode) }}">{{ $p->kode }}</a> · {{ $p->nama }}</span>
        <span>@rp($p->total) · {{ $p->namaStatus() }}</span>
    </div>
    @endforeach
</div>
