<?php

namespace App\Support;

use App\Models\Pesanan;
use App\Models\Produk;

// Keranjang belanja disimpan di session dalam bentuk: [id_produk => jumlah]
// Contoh: [3 => 2, 7 => 1] artinya produk id 3 sebanyak 2, produk id 7 sebanyak 1
class Keranjang
{
    // Isi mentah keranjang
    public static function data()
    {
        return session('keranjang', []);
    }

    // Jumlah seluruh barang (angka di tombol Keranjang)
    public static function jumlah()
    {
        return array_sum(self::data());
    }

    // Daftar barang di keranjang lengkap dengan data produk dan subtotal
    public static function items()
    {
        $data = self::data();
        $daftarProduk = Produk::whereIn('id', array_keys($data))->get();

        $hasil = [];
        foreach ($daftarProduk as $produk) {
            $jumlah = $data[$produk->id];

            $hasil[] = (object) [
                'produk'   => $produk,
                'jumlah'   => $jumlah,
                'subtotal' => $produk->harga * $jumlah,
            ];
        }

        return collect($hasil);
    }

    // Total harga barang (belum termasuk ongkir)
    public static function subtotal()
    {
        return self::items()->sum('subtotal');
    }

    // Kode pesanan dibuat sekali per keranjang,
    // supaya kode yang tampil di halaman keranjang sama dengan kode saat pesanan dikirim
    public static function kode()
    {
        if (!session()->has('kode_pesanan')) {
            $kode = 'WB-' . rand(1000, 9999);

            // Ulangi kalau kode sudah dipakai pesanan lain
            while (Pesanan::where('kode', $kode)->exists()) {
                $kode = 'WB-' . rand(1000, 9999);
            }

            session()->put('kode_pesanan', $kode);
        }

        return session('kode_pesanan');
    }

    // Kosongkan keranjang setelah pesanan dikirim
    public static function kosongkan()
    {
        session()->forget(['keranjang', 'kode_pesanan']);
    }
}
