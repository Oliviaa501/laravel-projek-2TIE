<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemPesanan extends Model
{
    protected $fillable = ['produk_id', 'nama_produk', 'harga', 'jumlah', 'subtotal'];
    public function pesanan() { return $this->belongsTo(Pesanan::class); }
}
