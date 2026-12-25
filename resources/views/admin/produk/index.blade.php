@extends('layouts.admin.app')
@section('judul', 'Kelola produk – ' . config('toko.nama'))
@section('isi')
<div class="row antara mb-14">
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
            @include('admin.produk._baris')
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
