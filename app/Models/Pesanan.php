<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'kode',
        'nama',
        'hp',
        'mode',
        'jam_ambil',
        'alamat',
        'metode_bayar',
        'catatan',
        'ongkir',
        'total',
        'status',
    ];

    // Urutan status pesanan: kode => nama yang ditampilkan
    public const STATUS = [
        'baru'      => 'Baru',
        'disiapkan' => 'Disiapkan',
        'siap'      => 'Siap diambil atau diantar',
        'selesai'   => 'Selesai',
    ];

    // Tulisan tombol untuk pindah ke status berikutnya
    public const AKSI = [
        'disiapkan' => 'Mulai siapkan',
        'siap'      => 'Tandai siap',
        'selesai'   => 'Tandai selesai',
    ];

    // Satu pesanan punya banyak barang
    public function items()
    {
        return $this->hasMany(PesananItem::class, 'pesanan_id');
    }

    // Cara pakai: Pesanan::cari('WB-2411')  atau  Pesanan::cari('Budi')  atau  Pesanan::cari('08123456789')
    public function scopeCari($query, $kata)
    {
        $kata = trim($kata);
        $angka = preg_replace('/\D/', '', $kata);   // sisakan angka saja (untuk nomor WhatsApp)

        $query->where(function ($q) use ($kata, $angka) {
            // 1) kode pesanan: harus sama persis
            $q->where('kode', strtoupper($kata));

            // 2) nama pemesan: dicari sebagian, minimal 3 huruf
            if (mb_strlen($kata) >= 3) {
                $q->orWhere('nama', 'like', '%' . addcslashes($kata, '%_') . '%');
            }

            // 3) nomor WhatsApp: cocokkan 9 angka terakhir
            if (strlen($angka) >= 9) {
                $q->orWhereRaw("REPLACE(REPLACE(REPLACE(hp, ' ', ''), '-', ''), '+', '') LIKE ?", ['%' . substr($angka, -9)]);
            }
        });
    }

    // Nama status untuk ditampilkan, contoh: 'siap' menjadi 'Siap diambil atau diantar'
    public function namaStatus()
    {
        return self::STATUS[$this->status];
    }

    // Status sesudah status sekarang (kosong kalau sudah 'selesai')
    public function statusBerikut()
    {
        $kunci = array_keys(self::STATUS);
        $urutan = array_search($this->status, $kunci);

        return $kunci[$urutan + 1] ?? null;
    }

    // Tulisan tombol untuk pindah ke status berikutnya
    public function namaAksi()
    {
        $berikut = $this->statusBerikut();

        if ($berikut == null) {
            return '';
        }

        return self::AKSI[$berikut];
    }

    // Isi pesan WhatsApp untuk konfirmasi pesanan
    public function teksWhatsApp()
    {
        $teks = 'Halo ' . config('toko.nama') . ', saya ' . $this->nama . ' (pesanan ' . $this->kode . ").\n";

        foreach ($this->items as $item) {
            $teks .= '- ' . $item->nama . ' x' . $item->jumlah . "\n";
        }

        $teks .= 'Total Rp' . number_format($this->total, 0, ',', '.') . '. ';

        if ($this->mode == 'ambil') {
            $teks .= 'Ambil jam ' . $this->jam_ambil;
        } else {
            $teks .= 'Antar ke ' . $this->alamat;
        }

        $teks .= '. Bayar: ' . $this->metode_bayar . '.';

        return $teks;
    }
}
