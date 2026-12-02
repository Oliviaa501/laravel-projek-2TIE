<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Support\Keranjang;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index()
    {
        return view('keranjang.index', [
            'items'     => Keranjang::items(),
            'subtotal'  => Keranjang::subtotal(),
            'keranjang' => Keranjang::data(),
            'kode'      => Keranjang::kode(),
        ]);
    }

    // CREATE: tambah barang ke keranjang
    public function tambah(Produk $produk)
    {
        if (! $produk->tersedia) {
            return back()->with('galat', "{$produk->nama} sedang habis.");
        }

        $k = Keranjang::data();
        $k[$produk->id] = ($k[$produk->id] ?? 0) + 1;
        session(['keranjang' => $k]);

        return back();
    }

    // UPDATE: ubah jumlah (0 = hapus)
    public function ubah(Request $request, Produk $produk)
    {
        $jumlah = $request->validate(['jumlah' => 'required|integer|min:0|max:99'])['jumlah'];

        $k = Keranjang::data();
        if ($jumlah > 0) {
            $k[$produk->id] = $jumlah;
        } else {
            unset($k[$produk->id]);
        }
        session(['keranjang' => $k]);

        return back();
    }

    // DELETE: hapus barang dari keranjang
    public function hapus(Produk $produk)
    {
        session(['keranjang' => array_diff_key(Keranjang::data(), [$produk->id => 1])]);

        return back();
    }
}
