<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananItem extends Model
{
    protected $table = 'pesanan_item';

    public $timestamps = false;

    protected $fillable = ['pesanan_id', 'produk_id', 'nama', 'harga', 'jumlah'];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }
}
