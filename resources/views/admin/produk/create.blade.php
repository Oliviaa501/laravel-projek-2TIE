@extends('layouts.admin.app')
@section('judul', 'Tambah produk – ' . config('toko.nama'))
@section('isi')
<h1 class="pt">Tambah produk</h1>
<form class="panel" style="max-width:640px;margin-top:16px" method="POST" action="{{ route('penjual.produk.store') }}">
    @csrf
    @include('admin.produk._form')
    <div class="row" style="margin-top:18px">
        <button class="btn" type="submit">Simpan produk</button>
        <a class="btn o" href="{{ route('penjual.produk.index') }}">Batal</a>
    </div>
</form>
@endsection