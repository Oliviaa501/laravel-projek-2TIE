<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = [
        'nama',
        'keterangan',
        'harga',
        'harga_kemarin',
        'kategori',
        'ikon',
        'tersedia',
    ];

    protected $casts = [
        'tersedia' => 'boolean',
    ];

    // Daftar kategori: kode => nama yang ditampilkan
    public const KATEGORI = [
        'beras'   => 'Beras & Tepung',
        'bumbu'   => 'Minyak & Bumbu',
        'telur'   => 'Telur & Protein',
        'mie'     => 'Mie & Instan',
        'minuman' => 'Minuman',
        'rumah'   => 'Kebutuhan Rumah',
        'paket'   => 'Paket Siap Olah',
    ];

    // Selisih harga hari ini dengan kemarin (dipakai papan harga)
    // Positif = naik, negatif = turun. Dipanggil dengan $produk->selisih
    public function getSelisihAttribute()
    {
        return $this->harga - $this->harga_kemarin;
    }

    // Nama kategori untuk ditampilkan, contoh: 'bumbu' menjadi 'Minyak & Bumbu'
    public function namaKategori()
    {
        return self::KATEGORI[$this->kategori] ?? $this->kategori;
    }
}
