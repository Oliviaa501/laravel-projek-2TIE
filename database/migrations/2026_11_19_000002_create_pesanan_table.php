<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('hp', 20)->nullable();
            $table->string('mode');                       // ambil / antar
            $table->string('jam_ambil', 10)->nullable();
            $table->text('alamat')->nullable();
            $table->string('metode_bayar');
            $table->text('catatan')->nullable();
            $table->unsignedInteger('ongkir')->default(0);
            $table->unsignedInteger('total');
            $table->string('status')->default('baru');    // baru / disiapkan / siap / selesai
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
