<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = ['pelanggan_id', 'nama_pelanggan', 'nomor_telepon', 'total', 'catatan', 'jadwal', 'status', 'bon', 'dibayar'];
    protected function casts(): array { return ['jadwal' => 'datetime', 'bon' => 'boolean']; }
    public function pelanggan() { return $this->belongsTo(Pelanggan::class, 'pelanggan_id', 'pelanggan_id'); }
    public function items() { return $this->hasMany(ItemPesanan::class); }
}
