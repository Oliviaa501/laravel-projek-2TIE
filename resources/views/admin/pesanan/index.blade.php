@extends('layouts.admin.app')
@section('judul', 'Pesanan masuk – ' . config('toko.nama'))
@section('isi')
<h1 class="pt">Pesanan masuk</h1>
<div class="stats">
    @foreach(\App\Models\Pesanan::STATUS as $k => $nama)
    <div class="stat"><b>{{ $hitung[$k] ?? 0 }}</b>{{ $nama }}</div>
    @endforeach
</div>
<div class="chips" role="group" aria-label="Filter status">
    <a class="chip {{ ! $status ? 'on' : '' }}" href="{{ route('penjual.pesanan.index') }}">Semua</a>
    @foreach(\App\Models\Pesanan::STATUS as $k => $nama)
    <a class="chip {{ $status === $k ? 'on' : '' }}" href="{{ route('penjual.pesanan.index', ['status' => $k]) }}">{{
        $nama }}</a>
    @endforeach
</div>

@forelse($daftar as $o)
<article class="ord">
    <div class="row" style="justify-content:space-between">
        <b>{{ $o->kode }} · {{ $o->nama }}</b>
        <span class="pill {{ $o->status === 'selesai' ? 'dn' : 'am' }}">{{ \App\Models\Pesanan::STATUS[$o->status]
            }}</span>
    </div>
    <div class="mut">{{ $o->mode === 'ambil' ? 'Ambil jam ' . $o->jam_ambil : 'Antar ke ' . $o->alamat }} · {{
        $o->metode_bayar }}@if($o->hp) · WA {{ $o->hp }}@endif · {{ $o->created_at->format('d/m/Y H:i') }}</div>
    <ul>@foreach($o->items as $i)<li>{{ $i->nama }} × {{ $i->jumlah }}</li>@endforeach</ul>
    @if($o->catatan)<div>Catatan: {{ $o->catatan }}</div>@endif
    <div class="row" style="justify-content:space-between">
        <b>@rp($o->total)</b>
        <span class="row">
            @if($o->statusBerikut())
            <form method="POST" action="{{ route('penjual.pesanan.update', $o) }}">@csrf @method('PATCH')<input
                    type="hidden" name="status" value="{{ $o->statusBerikut() }}"><button class="btn s" type="submit">{{
                    \App\Models\Pesanan::AKSI[$o->statusBerikut()] }}</button></form>
            @endif
            <form method="POST" action="{{ route('penjual.pesanan.destroy', $o) }}"
                onsubmit="return confirm('Hapus pesanan {{ $o->kode }}?')">@csrf @method('DELETE')<button
                    class="btn s d" type="submit">Hapus</button></form>
        </span>
    </div>
</article>
@empty
<div class="empty" style="margin-top:16px">Belum ada pesanan. Pesanan dari halaman belanja akan muncul di sini.</div>
@endforelse
@endsection