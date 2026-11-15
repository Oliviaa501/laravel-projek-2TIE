<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pesanans', function (Blueprint $table) { $table->id(); $table->unsignedInteger('pelanggan_id')->nullable(); $table->string('nama_pelanggan'); $table->string('nomor_telepon', 30)->nullable(); $table->decimal('total', 12, 2); $table->text('catatan')->nullable(); $table->dateTime('jadwal')->nullable(); $table->enum('status', ['pending', 'diproses', 'selesai'])->default('pending'); $table->boolean('bon')->default(false); $table->decimal('dibayar', 12, 2)->default(0); $table->timestamps(); $table->foreign('pelanggan_id')->references('pelanggan_id')->on('pelanggan')->nullOnDelete(); });
        Schema::create('item_pesanans', function (Blueprint $table) { $table->id(); $table->foreignId('pesanan_id')->constrained('pesanans')->cascadeOnDelete(); $table->foreignId('produk_id')->nullable()->constrained('produks')->nullOnDelete(); $table->string('nama_produk'); $table->decimal('harga', 12, 2); $table->unsignedInteger('jumlah'); $table->decimal('subtotal', 12, 2); $table->timestamps(); });
    }
    public function down(): void { Schema::dropIfExists('item_pesanans'); Schema::dropIfExists('pesanans'); }
};
