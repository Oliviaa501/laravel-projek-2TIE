@extends('layouts.toko.app')
@section('judul', config('toko.nama') . ' – Sembako lengkap, tinggal pesan')
@section('isi')
@include('beranda._hero')
@include('beranda._papan')
@include('beranda._kategori')
@include('beranda._paket')
@include('beranda._produk')
@endsection
