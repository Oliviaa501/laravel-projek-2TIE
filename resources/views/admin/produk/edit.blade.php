@extends('layouts.admin.app')
@section('judul', 'Edit produk – ' . config('toko.nama'))
@section('isi')
<h1 class="pt">Edit produk</h1>

<form class="panel kotak-form" method="POST" action="{{ route('penjual.produk.update', $produk->id) }}">
    @csrf
    @method('PUT')
    @include('admin.produk._form')

    <div class="row mt-18">
        <button class="btn" type="submit">Simpan perubahan</button>
        <a class="btn o" href="{{ route('penjual.produk.index') }}">Batal</a>
    </div>
</form>
@endsection
