{{-- Satu baris tabel produk. Butuh: $p (Produk) --}}
<tr>
    <td>{{ $p->ikon }} <b>{{ $p->nama }}</b>
        <div class="mut">{{ $p->keterangan }}</div>
    </td>
    <td>{{ $p->namaKategori() }}</td>
    <td>@rp($p->harga)</td>
    <td>@rp($p->harga_kemarin)</td>
    <td>@include('partials.tren', ['p' => $p, 'panjang' => true])</td>
    <td><span class="pill {{ $p->tersedia ? 'dn' : 'eq' }}">{{ $p->tersedia ? 'Tersedia' : 'Habis' }}</span></td>
    <td>
        <span class="row tanpa-bungkus">
            <a class="btn s o" href="{{ route('penjual.produk.edit', $p->id) }}">Edit</a>
            <form method="POST" action="{{ route('penjual.produk.destroy', $p->id) }}"
                onsubmit="return confirm('Hapus {{ addslashes($p->nama) }}?')">
                @csrf
                @method('DELETE')
                <button class="btn s d" type="submit">Hapus</button>
            </form>
        </span>
    </td>
</tr>
