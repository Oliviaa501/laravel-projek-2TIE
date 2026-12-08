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

    // Pesanan::cari('WB-2411') / cari('Budi') / cari('08123456789')
    public function scopeCari($query, string $kata)
    {
        $kata  = trim($kata);
        $angka = preg_replace('/\D/', '', $kata);   // angka saja, untuk mencocokkan nomor WhatsApp

        return $query->where(function ($q) use ($kata, $angka) {
            $q->where('kode', strtoupper($kata));                                  // kode: harus sama persis

            if (mb_strlen($kata) >= 3) {                                           // nama: dicari sebagian
                $q->orWhere('nama', 'like', '%' . addcslashes($kata, '%_') . '%');
            }

            if (strlen($angka) >= 9) {                                             // WhatsApp: cocokkan 9 digit terakhir
                $q->orWhereRaw("REPLACE(REPLACE(REPLACE(hp, ' ', ''), '-', ''), '+', '') LIKE ?", ['%' . substr($angka, -9)]);
            }
        });
    }

    public function statusBerikut(): ?string
    {
        $kunci = array_keys(self::STATUS);
        $i = array_search($this->status, $kunci);

        return $kunci[$i + 1] ?? null;
    }
}
