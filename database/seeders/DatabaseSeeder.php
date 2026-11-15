<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        foreach ([
            ['nama' => 'Paket Sayur Segar', 'deskripsi' => 'Paket sayur pilihan untuk masak harian.', 'harga' => 25000, 'stok' => 20],
            ['nama' => 'Sambal Rumahan', 'deskripsi' => 'Sambal rumahan, pedasnya pas.', 'harga' => 18000, 'stok' => 15],
            ['nama' => 'Pisang Cokelat', 'deskripsi' => 'Camilan hangat isi pisang dan cokelat.', 'harga' => 12000, 'stok' => 25],
        ] as $product) {
            Produk::firstOrCreate(['nama' => $product['nama']], $product);
        }
    }
}
