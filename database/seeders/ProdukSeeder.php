<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nama' => 'Beras Premium',       'keterangan' => '5 kg / karung',          'harga' => 68000, 'harga_kemarin' => 70000, 'kategori' => 'beras',   'ikon' => '🍚'],
            ['nama' => 'Minyak Goreng',       'keterangan' => '2 liter',                'harga' => 36000, 'harga_kemarin' => 34000, 'kategori' => 'bumbu',   'ikon' => '🧴'],
            ['nama' => 'Telur Ayam',          'keterangan' => '1 kg (sekitar 16 butir)', 'harga' => 31000, 'harga_kemarin' => 30000, 'kategori' => 'telur',   'ikon' => '🥚'],
            ['nama' => 'Mi Instan Goreng',    'keterangan' => 'per bungkus',            'harga' => 3500,  'harga_kemarin' => 3500,  'kategori' => 'mie',     'ikon' => '🍜'],
            ['nama' => 'Gula Pasir',          'keterangan' => '1 kg',                   'harga' => 17500, 'harga_kemarin' => 17500, 'kategori' => 'bumbu',   'ikon' => '🍬'],
            ['nama' => 'Kopi Bubuk',          'keterangan' => '200 g',                  'harga' => 15000, 'harga_kemarin' => 16000, 'kategori' => 'minuman', 'ikon' => '☕'],
            ['nama' => 'Garam Dapur',         'keterangan' => '250 g',                  'harga' => 3000,  'harga_kemarin' => 3000,  'kategori' => 'bumbu',   'ikon' => '🧂'],
            ['nama' => 'Bawang Merah',        'keterangan' => '500 g (bisa eceran)',    'harga' => 14000, 'harga_kemarin' => 15500, 'kategori' => 'bumbu',   'ikon' => '🧅'],
            ['nama' => 'Tepung Terigu',       'keterangan' => '1 kg',                   'harga' => 13000, 'harga_kemarin' => 13500, 'kategori' => 'beras',   'ikon' => '🥣'],
            ['nama' => 'Teh Celup',           'keterangan' => '25 kantong',             'harga' => 8500,  'harga_kemarin' => 8500,  'kategori' => 'minuman', 'ikon' => '🍵'],
            ['nama' => 'Sabun Cuci Piring',   'keterangan' => '400 ml',                 'harga' => 12000, 'harga_kemarin' => 11500, 'kategori' => 'rumah',   'ikon' => '🧼'],
            ['nama' => 'Deterjen Bubuk',      'keterangan' => '800 g',                  'harga' => 19000, 'harga_kemarin' => 18000, 'kategori' => 'rumah',   'ikon' => '🧺'],
            ['nama' => 'Paket Sup Ayam',      'keterangan' => 'Ayam, wortel, kentang, seledri, bawang putih',    'harga' => 38000, 'harga_kemarin' => 38000, 'kategori' => 'paket', 'ikon' => '🍲'],
            ['nama' => 'Paket Nasi Goreng',   'keterangan' => 'Beras 1 kg, telur, kecap, bawang merah, cabai',   'harga' => 42000, 'harga_kemarin' => 42000, 'kategori' => 'paket', 'ikon' => '🍳'],
            ['nama' => 'Paket Sarapan Hemat', 'keterangan' => 'Roti tawar, telur, susu kental manis, mentega',   'harga' => 29000, 'harga_kemarin' => 29000, 'kategori' => 'paket', 'ikon' => '🥞'],
        ];

        // updateOrCreate: kalau produk sudah ada, datanya diperbarui (tidak dobel)
        foreach ($data as $item) {
            Produk::updateOrCreate(
                ['nama' => $item['nama'], 'keterangan' => $item['keterangan']],
                $item
            );
        }
    }
}
