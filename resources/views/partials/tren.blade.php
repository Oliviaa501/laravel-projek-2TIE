{{-- Label naik / turun / tetap. Butuh: $p (Produk), opsional $panjang --}}
@php $panjang = $panjang ?? false; @endphp
@if($p->selisih > 0)<span class="pill up">▲ {{ $panjang ? 'Naik ' : '' }}@rp($p->selisih)</span>
@elseif($p->selisih < 0)<span class="pill dn">▼ {{ $panjang ? 'Turun ' : '' }}@rp(abs($p->selisih))</span>
    @elseif($panjang)<span class="pill eq">Tetap</span>
    @endif