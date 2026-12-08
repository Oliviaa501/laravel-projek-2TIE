@extends('layouts.app')
@section('judul', 'Cek Pesanan · ' . config('toko.nama'))
@section('isi')
<h1 class="pt">Cek Pesanan</h1>
<div class="panel" style="max-width:520px;margin:16px 0">
    <form method="GET" action="{{ route('pesanan.cek') }}">
        <label for="q" style="margin-top:0">Kode pesanan, nama, atau nomor WhatsApp</label>
        <div class="cek"><input id="q" name="q" placeholder="Contoh: WB-2411, Budi, atau 08123456789" value="{{ $q }}"><button class="btn" type="submit">Cek</button></div>
    </form>
    @if($q !== '' && $hasil->isEmpty())<p class="flash err" style="margin:12px 0 0">Pesanan tidak ditemukan. Periksa lagi kode, nama, atau nomor WhatsApp-nya.</p>@endif
</div>
@if($hasil->count() > 1)@include('pesanan._daftar')@endif
@if($pesanan)@include('pesanan._detail')@endif
@endsection
