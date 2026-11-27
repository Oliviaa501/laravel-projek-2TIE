<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = ['nama', 'keterangan', 'harga', 'harga_kemarin', 'kategori', 'ikon', 'tersedia'];

    protected $casts = ['tersedia' => 'boolean'];

    public const KATEGORI = [
        'beras'   => 'Beras & Tepung',
        'bumbu'   => 'Minyak & Bumbu',
        'telur'   => 'Telur & Protein',
        'mie'     => 'Mie & Instan',
        'minuman' => 'Minuman',
        'rumah'   => 'Kebutuhan Rumah',
        'paket'   => 'Paket Siap Olah',
    ];

    // Selisih harga hari ini dengan kemarin: positif = naik, negatif = turun (untuk papan harga)
    protected function selisih(): Attribute
    {
        return Attribute::get(fn () => $this->harga - $this->harga_kemarin);
    }
}
