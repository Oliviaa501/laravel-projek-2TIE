<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('barangs')->insert([
            [
                'nama_barang' => 'Cabai Merah (1 Kg)',
                'harga' => 45000,
                'stok' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_barang' => 'Bawang Merah (250 gr)',
                'harga' => 12000,
                'stok' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_barang' => 'Ikan Segar Bersih (1 Kg)',
                'harga' => 38000,
                'stok' => 15,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_barang' => 'Sarden Kaleng Kecil',
                'harga' => 10000,
                'stok' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_barang' => 'Sayur Bayam Kemasan',
                'harga' => 5000,
                'stok' => 18,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}