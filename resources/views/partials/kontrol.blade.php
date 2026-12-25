{{-- Tombol tambah / stepper jumlah. Butuh: $p (Produk), $keranjang (array), opsional $isPaket --}}
@php $q = $keranjang[$p->id] ?? 0; $isPaket = $isPaket ?? false; @endphp
@if(! $p->tersedia)
<span class="pill eq">Habis</span>
@elseif($q)
<span class="step">
    <form method="POST" action="{{ route('keranjang.ubah', $p) }}">@csrf @method('PATCH')<input type="hidden"
            name="jumlah" value="{{ $q - 1 }}"><button type="submit" aria-label="Kurangi {{ $p->nama }}">−</button>
    </form>
    <b>{{ $q }}</b>
    <form method="POST" action="{{ route('keranjang.ubah', $p) }}">@csrf @method('PATCH')<input type="hidden"
            name="jumlah" value="{{ $q + 1 }}"><button type="submit" aria-label="Tambah {{ $p->nama }}">+</button>
    </form>
</span>
@else
<form method="POST" action="{{ route('keranjang.tambah', $p) }}">@csrf<button type="submit"
        class="btn s {{ $isPaket ? 'o' : '' }}">{{ $isPaket ? 'Tambah Paket' : '+ Tambah' }}</button></form>
@endif