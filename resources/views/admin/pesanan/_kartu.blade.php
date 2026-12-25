{{-- Kartu satu pesanan. Butuh: $o (Pesanan) --}}
<article class="ord">
    <div class="row antara">
        <b>{{ $o->kode }} · {{ $o->nama }}</b>
        <span class="pill {{ $o->status == 'selesai' ? 'dn' : 'am' }}">{{ $o->namaStatus() }}</span>
    </div>

    <div class="mut">
        {{ $o->mode == 'ambil' ? 'Ambil jam ' . $o->jam_ambil : 'Antar ke ' . $o->alamat }} ·
        {{ $o->metode_bayar }}
        @if($o->hp) · WA {{ $o->hp }}@endif
        · {{ $o->created_at->format('d/m/Y H:i') }}
    </div>

    <ul>
        @foreach($o->items as $i)
        <li>{{ $i->nama }} × {{ $i->jumlah }}</li>
        @endforeach
    </ul>

    @if($o->catatan)
    <div>Catatan: {{ $o->catatan }}</div>
    @endif

    <div class="row antara">
        <b>@rp($o->total)</b>
        <span class="row">
            {{-- Tombol pindah ke status berikutnya (hilang kalau sudah selesai) --}}
            @if($o->statusBerikut())
            <form method="POST" action="{{ route('penjual.pesanan.update', $o->id) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="{{ $o->statusBerikut() }}">
                <button class="btn s" type="submit">{{ $o->namaAksi() }}</button>
            </form>
            @endif

            <form method="POST" action="{{ route('penjual.pesanan.destroy', $o->id) }}"
                onsubmit="return confirm('Hapus pesanan {{ $o->kode }}?')">
                @csrf
                @method('DELETE')
                <button class="btn s d" type="submit">Hapus</button>
            </form>
        </span>
    </div>
</article>
