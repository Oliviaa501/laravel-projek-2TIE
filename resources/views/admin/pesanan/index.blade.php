@extends('layouts.admin.app')
@section('judul', 'Pesanan masuk – ' . config('toko.nama'))
@section('isi')
<h1 class="pt">Pesanan masuk</h1>

<div class="stats">
    @foreach($semuaStatus as $kode => $nama)
    <div class="stat"><b>{{ $hitung[$kode] ?? 0 }}</b>{{ $nama }}</div>
    @endforeach
</div>

<div class="chips" role="group" aria-label="Filter status">
    <a class="chip {{ !$status ? 'on' : '' }}" href="{{ route('penjual.pesanan.index') }}">Semua</a>
    @foreach($semuaStatus as $kode => $nama)
    <a class="chip {{ $status == $kode ? 'on' : '' }}"
        href="{{ route('penjual.pesanan.index', ['status' => $kode]) }}">{{ $nama }}</a>
    @endforeach
</div>

@forelse($daftar as $o)
@include('admin.pesanan._kartu')
@empty
<div class="empty mt-16">Belum ada pesanan. Pesanan dari halaman belanja akan muncul di sini.</div>
@endforelse
@endsection
