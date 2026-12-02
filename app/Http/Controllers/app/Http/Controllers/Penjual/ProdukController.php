<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    // READ: daftar produk
    public function index()
    {
        return view('penjual.produk.index', [
            'daftar' => Produk::orderBy('kategori')->orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('penjual.produk.create', [
            'produk' => new Produk(['kategori' => 'beras', 'ikon' => '🛒', 'tersedia' => true]),
        ]);
    }

    // CREATE
    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['harga_kemarin'] = $data['harga'];

        Produk::create($data);

        return redirect()->route('penjual.produk.index')->with('sukses', 'Produk ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        return view('penjual.produk.edit', compact('produk'));
    }

    // UPDATE: kalau harga berubah, harga lama otomatis menjadi harga kemarin (dipakai papan harga)
    public function update(Request $request, Produk $produk)
    {
        $data = $this->validasi($request);

        if ((int) $data['harga'] !== $produk->harga) {
            $data['harga_kemarin'] = $produk->harga;
        }

        $produk->update($data);

        return redirect()->route('penjual.produk.index')->with('sukses', 'Produk diperbarui.');
    }

    // DELETE
    public function destroy(Produk $produk)
    {
        $produk->delete();

        return redirect()->route('penjual.produk.index')->with('sukses', 'Produk dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama'       => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:150',
            'harga'      => 'required|integer|min:0',
            'kategori'   => ['required', Rule::in(array_keys(Produk::KATEGORI))],
            'ikon'       => 'nullable|string|max:8',
        ]);

        $data['ikon'] = $data['ikon'] ?: '🛒';
        $data['tersedia'] = $request->boolean('tersedia');

        return $data;
    }
}
