{{-- Footer halaman pembeli --}}
<footer>
    <div class="wrap">
        <div>
            <b>{{ config('toko.nama') }}</b>
            <small>{{ config('toko.alamat') }} · Buka setiap hari {{ config('toko.jam_buka') }}</small>
        </div>
        <div>
            <b>Pesan lewat WhatsApp</b>
            <small>{{ config('toko.wa_tampil') }}</small>
        </div>
    </div>
</footer>
