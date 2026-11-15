<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = ['nama', 'deskripsi', 'harga', 'stok', 'aktif'];
    protected function casts(): array { return ['harga' => 'decimal:2', 'aktif' => 'boolean']; }
}
