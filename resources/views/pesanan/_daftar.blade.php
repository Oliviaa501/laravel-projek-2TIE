<div class="panel" style="max-width:520px;margin:16px 0">
    <strong>Ditemukan {{ $hasil->count() }} pesanan</strong>
    @foreach($hasil as $p)
    <div class="sm">
        <span><a href="{{ route('pesanan.show', $p->kode) }}">{{ $p->kode }}</a> · {{ $p->nama }}</span>
        <span>@rp($p->total) · {{ \App\Models\Pesanan::STATUS[$p->status] }}</span>
    </div>
    @endforeach
</div>
