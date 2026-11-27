@extends('layouts.admin.app')
@section('judul', 'Kelola produk – ' . config('toko.nama'))
@section('isi')
<div class="row" style="justify-content:space-between;margin-bottom:14px">
    <h1 class="pt">Kelola produk</h1>
    <a class="btn" href="{{ route('penjual.produk.create') }}">+ Tambah produk</a>
</div>
@if($daftar->isEmpty())
<div class="empty">Belum ada produk. Klik “Tambah produk” untuk mulai.</div>
@else
<div class="scroll">
    <table class="tbl">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Kemarin</th>
                <th>Tren</th>
                <th>Stok</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($daftar as $p)
            <tr>
                <td>{{ $p->ikon }} <b>{{ $p->nama }}</b>
                    <div class="mut">{{ $p->keterangan }}</div>
                </td>
                <td>{{ \App\Models\Produk::KATEGORI[$p->kategori] ?? $p->kategori }}</td>
                <td>@rp($p->harga)</td>
                <td>@rp($p->harga_kemarin)</td>
                <td>@include('partials.tren', ['p' => $p, 'panjang' => true])</td>
                <td><span class="pill {{ $p->tersedia ? 'dn' : 'eq' }}">{{ $p->tersedia ? 'Tersedia' : 'Habis' }}</span>
                </td>
                <td>
                    <span class="row" style="flex-wrap:nowrap">
                        <a class="btn s o" href="{{ route('penjual.produk.edit', $p) }}">Edit</a>
                        <form method="POST" action="{{ route('penjual.produk.destroy', $p) }}"
                            onsubmit="return confirm('Hapus {{ addslashes($p->nama) }}?')">@csrf
                            @method('DELETE')<button class="btn s d" type="submit">Hapus</button></form>
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection