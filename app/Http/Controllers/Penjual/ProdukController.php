<?php

namespace App\Http\Controllers\Penjual;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\Produk;

class ProdukController extends Controller
{
    // READ: daftar semua produk
    public function index()
    {
        $data['daftar'] = Produk::orderBy('kategori')->orderBy('nama')->get();

        return view('admin.produk.index', $data);
    }

    // Form tambah produk
    public function create()
    {
        $data['produk'] = new Produk(['kategori' => 'beras', 'ikon' => '🛒', 'tersedia' => true]);
        $data['daftarKategori'] = Produk::KATEGORI;

        return view('admin.produk.create', $data);
    }

    // CREATE: simpan produk baru
    public function store(Request $request)
    {
        $request->validate($this->aturan());

        $data['nama'] = $request->nama;
        $data['keterangan'] = $request->keterangan;
        $data['harga'] = $request->harga;
        $data['harga_kemarin'] = $request->harga;   // produk baru: harga kemarin = harga sekarang
        $data['kategori'] = $request->kategori;
        $data['ikon'] = $request->ikon ?: '🛒';
        $data['tersedia'] = $request->boolean('tersedia');

        Produk::create($data);

        return redirect()->route('penjual.produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    // Form edit produk
    public function edit(string $id)
    {
        $data['produk'] = Produk::findOrFail($id);
        $data['daftarKategori'] = Produk::KATEGORI;

        return view('admin.produk.edit', $data);
    }

    // UPDATE: simpan perubahan produk
    public function update(Request $request, string $id)
    {
        $request->validate($this->aturan());

        $produk = Produk::findOrFail($id);

        // Kalau harga berubah, harga lama disimpan sebagai "harga kemarin" (dipakai papan harga)
        if ($request->harga != $produk->harga) {
            $produk->harga_kemarin = $produk->harga;
        }

        $produk->nama = $request->nama;
        $produk->keterangan = $request->keterangan;
        $produk->harga = $request->harga;
        $produk->kategori = $request->kategori;
        $produk->ikon = $request->ikon ?: '🛒';
        $produk->tersedia = $request->boolean('tersedia');

        $produk->save();

        return redirect()->route('penjual.produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    // DELETE: hapus produk
    public function destroy(string $id)
    {
        $produk = Produk::findOrFail($id);

        $produk->delete();

        return redirect()->route('penjual.produk.index')->with('success', 'Produk berhasil dihapus!');
    }

    // Aturan isian yang sama untuk tambah dan edit
    private function aturan()
    {
        return [
            'nama'       => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:150',
            'harga'      => 'required|integer|min:0',
            'kategori'   => 'required|in:' . implode(',', array_keys(Produk::KATEGORI)),
            'ikon'       => 'nullable|string|max:8',
        ];
    }
}
