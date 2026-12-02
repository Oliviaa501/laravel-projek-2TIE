@extends('layouts.app')
@section('judul', 'Cek Pesanan – ' . config('toko.nama'))
@section('isi')
<h1 class="pt">Cek Pesanan</h1>
<div class="panel" style="max-width:520px;margin:16px 0">
    <form method="GET" action="{{ route('pesanan.cek') }}">
        <label for="kode" style="margin-top:0">Kode pesanan</label>
        <div class="cek"><input id="kode" name="kode" placeholder="Contoh: WB-2411" value="{{ $kode }}"><button
                class="btn" type="submit">Cek</button></div>
    </form>
    @if($kode !== '' && ! $pesanan)<p class="flash err" style="margin:12px 0 0">Kode tidak ditemukan. Periksa lagi
        kodenya.</p>@endif
</div>
@if($pesanan)@include('pesanan._detail')@endif
@endsection