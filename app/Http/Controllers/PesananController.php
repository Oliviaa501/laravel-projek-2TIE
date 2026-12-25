<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Support\Keranjang;

class PesananController extends Controller
{
    // CREATE: kirim pesanan dari isi keranjang
    public function store(Request $request)
    {
        $request->validate([
            'nama'         => 'required|string|max:100',
            'hp'           => 'nullable|string|max:20',
            'mode'         => 'required|in:ambil,antar',
            'jam_ambil'    => 'required_if:mode,ambil|nullable|in:' . implode(',', config('toko.jam_ambil')),
            'alamat'       => 'required_if:mode,antar|nullable|string|max:255',
            'metode_bayar' => 'required|in:' . implode(',', array_keys(config('toko.metode_bayar'))),
            'catatan'      => 'nullable|string|max:300',
        ], [
            'nama.required'         => 'Isi nama pemesan.',
            'alamat.required_if'    => 'Isi alamat antar.',
            'jam_ambil.required_if' => 'Pilih jam ambil.',
        ]);

        // Keranjang tidak boleh kosong
        $items = Keranjang::items();
        if ($items->isEmpty()) {
            return redirect()->route('beranda')->with('error', 'Keranjang masih kosong.');
        }

        // Barang yang habis tidak boleh dipesan
        foreach ($items as $item) {
            if (!$item->produk->tersedia) {
                return redirect()->back()->withInput()
                    ->with('error', $item->produk->nama . ' sedang habis. Hapus dari keranjang dulu.');
            }
        }

        // Ongkir hanya kalau pesanan diantar
        $ongkir = 0;
        if ($request->mode == 'antar') {
            $ongkir = config('toko.ongkir');
        }

        // Simpan pesanan dan barang-barangnya sekaligus
        DB::beginTransaction();

        $data['kode'] = Keranjang::kode();
        $data['nama'] = $request->nama;
        $data['hp'] = $request->hp;
        $data['mode'] = $request->mode;
        $data['metode_bayar'] = $request->metode_bayar;
        $data['catatan'] = $request->catatan;
        $data['ongkir'] = $ongkir;
        $data['total'] = $items->sum('subtotal') + $ongkir;
        $data['status'] = 'baru';

        if ($request->mode == 'ambil') {
            $data['jam_ambil'] = $request->jam_ambil;
        } else {
            $data['alamat'] = $request->alamat;
        }

        $pesanan = Pesanan::create($data);

        foreach ($items as $item) {
            $barang['pesanan_id'] = $pesanan->id;
            $barang['produk_id'] = $item->produk->id;
            $barang['nama'] = $item->produk->nama . ' (' . $item->produk->keterangan . ')';
            $barang['harga'] = $item->produk->harga;
            $barang['jumlah'] = $item->jumlah;

            PesananItem::create($barang);
        }

        DB::commit();

        Keranjang::kosongkan();

        return redirect()->route('pesanan.show', $pesanan->kode)
            ->with('success', 'Pesanan ' . $pesanan->kode . ' diterima.');
    }

    // READ: halaman konfirmasi satu pesanan
    public function show(string $kode)
    {
        $data['pesanan'] = Pesanan::with('items')->where('kode', $kode)->firstOrFail();

        return view('pesanan.show', $data);
    }

    // READ: cek pesanan lewat satu kolom (isi kode pesanan, nama, atau nomor WhatsApp)
    public function cek(Request $request)
    {
        // ?kode= tetap dibaca supaya link lama masih jalan
        $q = trim((string) $request->query('q', $request->query('kode', '')));

        $hasil = collect();
        if ($q != '') {
            $hasil = Pesanan::with('items')->cari($q)->latest()->limit(10)->get();
        }

        // Kalau hasilnya tepat satu, langsung tampilkan detailnya
        $pesanan = null;
        if ($hasil->count() == 1) {
            $pesanan = $hasil->first();
        }

        $data['q'] = $q;
        $data['hasil'] = $hasil;
        $data['pesanan'] = $pesanan;

        return view('pesanan.cek', $data);
    }
}
