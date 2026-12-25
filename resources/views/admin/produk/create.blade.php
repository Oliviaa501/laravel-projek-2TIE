@extends('layouts.admin.app')
@section('judul', 'Tambah produk – ' . config('toko.nama'))
@section('isi')
<h1 class="pt">Tambah produk</h1>

<form class="panel kotak-form" method="POST" action="{{ route('penjual.produk.store') }}">
    @csrf
    @include('admin.produk._form')

    <div class="row mt-18">
        <button class="btn" type="submit">Simpan produk</button>
        <a class="btn o" href="{{ route('penjual.produk.index') }}">Batal</a>
    </div>
</form>
@endsection
