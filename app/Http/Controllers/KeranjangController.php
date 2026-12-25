<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Produk;
use App\Support\Keranjang;

class KeranjangController extends Controller
{
    // READ: halaman keranjang
    public function index()
    {
        $data['items'] = Keranjang::items();
        $data['subtotal'] = Keranjang::subtotal();
        $data['keranjang'] = Keranjang::data();
        $data['kode'] = Keranjang::kode();

        return view('keranjang.index', $data);
    }

    // CREATE: tambah 1 barang ke keranjang
    public function tambah(string $id)
    {
        $produk = Produk::findOrFail($id);

        if (!$produk->tersedia) {
            return redirect()->back()->with('error', $produk->nama . ' sedang habis.');
        }

        $keranjang = Keranjang::data();

        if (isset($keranjang[$produk->id])) {
            $keranjang[$produk->id] = $keranjang[$produk->id] + 1;
        } else {
            $keranjang[$produk->id] = 1;
        }

        session()->put('keranjang', $keranjang);

        return redirect()->back();
    }

    // UPDATE: ubah jumlah barang (jumlah 0 berarti dihapus)
    public function ubah(Request $request, string $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:0|max:99',
        ]);

        $produk = Produk::findOrFail($id);
        $keranjang = Keranjang::data();

        if ($request->jumlah > 0) {
            $keranjang[$produk->id] = $request->jumlah;
        } else {
            unset($keranjang[$produk->id]);
        }

        session()->put('keranjang', $keranjang);

        return redirect()->back();
    }

    // DELETE: hapus barang dari keranjang
    public function hapus(string $id)
    {
        $keranjang = Keranjang::data();
        unset($keranjang[$id]);

        session()->put('keranjang', $keranjang);

        return redirect()->back();
    }
}
