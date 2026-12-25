@extends('layouts.toko.app')
@section('judul', 'Keranjang Belanja – ' . config('toko.nama'))
@section('isi')
<h1 class="pt">Keranjang Belanja</h1>

@if($items->isEmpty())
<div class="empty mt-16">
    Keranjang masih kosong. <a class="link-hijau" href="{{ route('beranda') }}">Pilih belanjaan dulu</a>.
</div>
@else
<p class="mut teks-biasa">{{ $items->count() }} barang siap dipesan. Cek lagi sebelum dikirim ke warung.</p>

<div class="two">
    @include('keranjang._daftar')
    @include('keranjang._form')
</div>
@endif
@endsection
