@extends('layouts.toko.app')
@section('judul', 'Pesanan ' . $pesanan->kode)
@section('isi')
@include('pesanan._detail')
@endsection
