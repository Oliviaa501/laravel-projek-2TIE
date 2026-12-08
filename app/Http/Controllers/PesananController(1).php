<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Support\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    // CREATE: kirim pesanan dari keranjang
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'         => 'required|string|max:100',
            'hp'           => 'nullable|string|max:20',
            'mode'         => ['required', Rule::in(['ambil', 'antar'])],
            'jam_ambil'    => ['required_if:mode,ambil', 'nullable', Rule::in(config('toko.jam_ambil'))],
            'alamat'       => 'required_if:mode,antar|nullable|string|max:255',
            'metode_bayar' => ['required', Rule::in(array_keys(config('toko.metode_bayar')))],
            'catatan'      => 'nullable|string|max:300',
        ], [
            'nama.required'      => 'Isi nama pemesan.',
            'alamat.required_if' => 'Isi alamat antar.',
            'jam_ambil.required_if' => 'Pilih jam ambil.',
        ]);

        $items = Keranjang::items();

        if ($items->isEmpty()) {
            return redirect()->route('beranda')->with('galat', 'Keranjang masih kosong.');
        }

        if ($habis = $items->first(fn ($i) => ! $i->produk->tersedia)) {
            return back()->withInput()->with('galat', "{$habis->produk->nama} sedang habis. Hapus dari keranjang dulu.");
        }

        $antar = $data['mode'] === 'antar';

        $pesanan = DB::transaction(function () use ($data, $items, $antar) {
            $ongkir = $antar ? config('toko.ongkir') : 0;

            $pesanan = Pesanan::create([
                'kode'         => Keranjang::kode(),
                'nama'         => $data['nama'],
                'hp'           => $data['hp'] ?? null,
                'mode'         => $data['mode'],
                'jam_ambil'    => $antar ? null : $data['jam_ambil'],
                'alamat'       => $antar ? $data['alamat'] : null,
                'metode_bayar' => $data['metode_bayar'],
                'catatan'      => $data['catatan'] ?? null,
                'ongkir'       => $ongkir,
                'total'        => $items->sum('subtotal') + $ongkir,
                'status'       => 'baru',
            ]);

            foreach ($items as $i) {
                $pesanan->items()->create([
                    'produk_id' => $i->produk->id,
                    'nama'      => $i->produk->nama . ' (' . $i->produk->keterangan . ')',
                    'harga'     => $i->produk->harga,
                    'jumlah'    => $i->jumlah,
                ]);
            }

            return $pesanan;
        });

        Keranjang::kosongkan();

        return redirect()->route('pesanan.show', $pesanan->kode)->with('sukses', "Pesanan {$pesanan->kode} diterima.");
    }

    // READ: halaman konfirmasi pesanan
    public function show(Pesanan $pesanan)
    {
        return view('pesanan.show', ['pesanan' => $pesanan->load('items')]);
    }

    // READ: cek pesanan lewat satu kolom (kode, nama, atau nomor WhatsApp)
    public function cek(Request $request)
    {
        $q = trim((string) $request->query('q', $request->query('kode', '')));

        $hasil = $q === '' ? collect() : Pesanan::with('items')->cari($q)->latest()->limit(10)->get();

        return view('pesanan.cek', [
            'q'       => $q,
            'hasil'   => $hasil,
            'pesanan' => $hasil->count() === 1 ? $hasil->first() : null,
        ]);
    }
}
