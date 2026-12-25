{{-- Papan harga hari ini: harga kemarin, harga sekarang, naik atau turun --}}
<div class="sec" id="harga">
    <h2>Papan Harga Hari Ini</h2>
    <small>Diperbarui {{ $tanggal }} ·
        <span class="pill up">{{ $naik }} naik</span>
        <span class="pill dn">{{ $turun }} turun</span>
    </small>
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
