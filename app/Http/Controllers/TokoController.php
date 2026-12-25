<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Produk;
use App\Support\Keranjang;

class TokoController extends Controller
{
    // READ: halaman beranda (papan harga, paket, dan daftar produk)
    public function beranda(Request $request)
    {
        $kategori = $request->query('kategori', 'semua');
        $cari = $request->query('q', '');

        // Papan harga: semua produk kecuali paket
        $papan = Produk::where('kategori', '!=', 'paket')->orderBy('nama')->get();

        // Hitung berapa barang yang naik dan turun harganya
        $naik = 0;
        $turun = 0;
        foreach ($papan as $item) {
            if ($item->selisih > 0) {
                $naik++;
            }
            if ($item->selisih < 0) {
                $turun++;
            }
        }

        // Daftar produk, bisa difilter kategori dan dicari
        $produk = Produk::where('kategori', '!=', 'paket');

        if ($kategori != 'semua') {
            $produk->where('kategori', $kategori);
        }

        if ($cari != '') {
            $produk->where(function ($query) use ($cari) {
                $query->where('nama', 'like', '%' . $cari . '%')
                      ->orWhere('keterangan', 'like', '%' . $cari . '%');
            });
        }

        // Tombol kategori: "Semua" + kategori produk (paket punya bagian sendiri)
        $daftarKategori = Produk::KATEGORI;
        unset($daftarKategori['paket']);
        $daftarKategori = array_merge(['semua' => 'Semua'], $daftarKategori);

        $data['papan'] = $papan;
        $data['naik'] = $naik;
        $data['turun'] = $turun;
        $data['tanggal'] = now()->locale('id')->translatedFormat('j F Y');
        $data['paket'] = Produk::where('kategori', 'paket')->get();
        $data['produk'] = $produk->orderBy('nama')->get();
        $data['daftarKategori'] = $daftarKategori;
        $data['kategori'] = $kategori;
        $data['q'] = $cari;
        $data['keranjang'] = Keranjang::data();

        return view('beranda', $data);
    }
}
