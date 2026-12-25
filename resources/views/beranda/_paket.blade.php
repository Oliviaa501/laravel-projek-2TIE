{{-- Paket siap olah --}}
<div class="sec" id="paket">
    <h2>Paket Siap Olah</h2>
</div>

<div class="g3">
    @foreach($paket as $p)
    <article class="card">
        <div class="row antara">
            <span class="ic">{{ $p->ikon }}</span>
            <span class="hemat">Hemat</span>
        </div>
        <h3>{{ $p->nama }}</h3>
        <p class="u">{{ $p->keterangan }}</p>
        <div class="foot">
            <span class="price">@rp($p->harga)</span>
            @include('partials.kontrol', ['p' => $p, 'isPaket' => true])
        </div>
    </article>
    @endforeach
</div>
