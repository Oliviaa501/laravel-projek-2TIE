{{-- Tombol filter kategori --}}
<div class="chips mt-24" role="group" aria-label="Kategori">
    @foreach($daftarKategori as $kode => $nama)
    <a class="chip {{ $kategori == $kode ? 'on' : '' }}"
        href="{{ route('beranda', ['kategori' => $kode, 'q' => $q ?: null]) }}#produk">{{ $nama }}</a>
    @endforeach
</div>
