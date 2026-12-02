<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->foreignId('produk_id')->nullable()->constrained('produk')->nullOnDelete();
            $table->string('nama');                        // salinan nama saat dipesan
            $table->unsignedInteger('harga');              // salinan harga saat dipesan
            $table->unsignedInteger('jumlah');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan_item');
    }
};
