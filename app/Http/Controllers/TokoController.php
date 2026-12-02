<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Support\Keranjang;
use Illuminate\Http\Request;

class TokoController extends Controller
{
    // READ: beranda, papan harga, paket, dan daftar produk (dengan filter kategori dan pencarian)
    public function beranda(Request $request)
    {
        $kategori = $request->query('kategori', 'semua');
        $q = trim((string) $request->query('q', ''));

        $papan = Produk::where('kategori', '!=', 'paket')->orderBy('nama')->get();

        $produk = Produk::where('kategori', '!=', 'paket')
            ->when($kategori !== 'semua', fn ($x) => $x->where('kategori', $kategori))
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w
                ->where('nama', 'like', "%{$q}%")
                ->orWhere('keterangan', 'like', "%{$q}%")))
            ->orderBy('nama')
            ->get();

        return view('beranda', [
            'papan'     => $papan,
            'naik'      => $papan->filter(fn ($p) => $p->selisih > 0)->count(),
            'turun'     => $papan->filter(fn ($p) => $p->selisih < 0)->count(),
            'tanggal'   => now()->locale('id')->translatedFormat('j F Y'),
            'paket'     => Produk::where('kategori', 'paket')->get(),
            'produk'    => $produk,
            'kategori'  => $kategori,
            'q'         => $q,
            'keranjang' => Keranjang::data(),
        ]);
    }
}
