<?php

namespace App\Support;

use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Support\Collection;

/**
 * Keranjang belanja disimpan di session: [produk_id => jumlah].
 */
class Keranjang
{
    public static function data(): array
    {
        return session('keranjang', []);
    }

    public static function jumlah(): int
    {
        return array_sum(self::data());
    }

    public static function items(): Collection
    {
        $data = self::data();

        return Produk::whereIn('id', array_keys($data))->get()->map(fn ($p) => (object) [
            'produk'   => $p,
            'jumlah'   => $data[$p->id],
            'subtotal' => $p->harga * $data[$p->id],
        ]);
    }

    public static function subtotal(): int
    {
        return (int) self::items()->sum('subtotal');
    }

    // Kode pesanan dibuat sekali per keranjang, supaya kode di halaman keranjang sama dengan kode saat dikirim
    public static function kode(): string
    {
        if (! session()->has('kode_pesanan')) {
            do {
                $kode = 'WB-' . random_int(1000, 9999);
            } while (Pesanan::where('kode', $kode)->exists());
            session(['kode_pesanan' => $kode]);
        }

        return session('kode_pesanan');
    }

    public static function kosongkan(): void
    {
        session()->forget(['keranjang', 'kode_pesanan']);
    }
}
