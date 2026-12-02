<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        // [nama, keterangan, harga sekarang, harga kemarin, kategori, ikon]
        $data = [
            ['Beras Premium', '5 kg / karung', 68000, 70000, 'beras', '🍚'],
            ['Minyak Goreng', '2 liter', 36000, 34000, 'bumbu', '🧴'],
            ['Telur Ayam', '1 kg (sekitar 16 butir)', 31000, 30000, 'telur', '🥚'],
            ['Mi Instan Goreng', 'per bungkus', 3500, 3500, 'mie', '🍜'],
            ['Gula Pasir', '1 kg', 17500, 17500, 'bumbu', '🍬'],
            ['Kopi Bubuk', '200 g', 15000, 16000, 'minuman', '☕'],
            ['Garam Dapur', '250 g', 3000, 3000, 'bumbu', '🧂'],
            ['Bawang Merah', '500 g (bisa eceran)', 14000, 15500, 'bumbu', '🧅'],
            ['Tepung Terigu', '1 kg', 13000, 13500, 'beras', '🥣'],
            ['Teh Celup', '25 kantong', 8500, 8500, 'minuman', '🍵'],
            ['Sabun Cuci Piring', '400 ml', 12000, 11500, 'rumah', '🧼'],
            ['Deterjen Bubuk', '800 g', 19000, 18000, 'rumah', '🧺'],
            ['Paket Sup Ayam', 'Ayam, wortel, kentang, seledri, bawang putih', 38000, 38000, 'paket', '🍲'],
            ['Paket Nasi Goreng', 'Beras 1 kg, telur, kecap, bawang merah, cabai', 42000, 42000, 'paket', '🍳'],
            ['Paket Sarapan Hemat', 'Roti tawar, telur, susu kental manis, mentega', 29000, 29000, 'paket', '🥞'],
        ];

        foreach ($data as [$nama, $ket, $harga, $kemarin, $kategori, $ikon]) {
            Produk::updateOrCreate(
                ['nama' => $nama, 'keterangan' => $ket],
                ['harga' => $harga, 'harga_kemarin' => $kemarin, 'kategori' => $kategori, 'ikon' => $ikon, 'tersedia' => true]
            );
        }
    }
}
