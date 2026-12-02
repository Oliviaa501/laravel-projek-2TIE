<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = ['kode', 'nama', 'hp', 'mode', 'jam_ambil', 'alamat', 'metode_bayar', 'catatan', 'ongkir', 'total', 'status'];

    public const STATUS = [
        'baru'      => 'Baru',
        'disiapkan' => 'Disiapkan',
        'siap'      => 'Siap diambil atau diantar',
        'selesai'   => 'Selesai',
    ];

    // Label tombol untuk pindah ke status berikutnya
    public const AKSI = [
        'disiapkan' => 'Mulai siapkan',
        'siap'      => 'Tandai siap',
        'selesai'   => 'Tandai selesai',
    ];

    public function items()
    {
        return $this->hasMany(PesananItem::class, 'pesanan_id');
    }

    public function statusBerikut(): ?string
    {
        $kunci = array_keys(self::STATUS);
        $i = array_search($this->status, $kunci);

        return $kunci[$i + 1] ?? null;
    }
}
