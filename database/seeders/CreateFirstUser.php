<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\User;

class CreateFirstUser extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Akun penjual pertama untuk login. Ganti password-nya setelah berhasil masuk!
        // firstOrCreate: kalau email ini sudah ada, tidak dibuat lagi.
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            ['name' => 'Admin Toko', 'password' => Hash::make('password')]
        );
    }
}
