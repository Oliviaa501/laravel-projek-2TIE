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

        // READ: cek pesanan lewat SATU kolom input.
    // Pemesan cukup mengetik kode pesanan, nama, atau nomor WhatsApp.
    public function cek(Request $request)
    {
        // ?kode= tetap dibaca supaya link lama yang memakai ?kode=... masih jalan
        $q = trim((string) $request->query('q', $request->query('kode', '')));

        $dicari  = $q !== '';   // sudah mencari atau belum
        $pesanan = null;        // kalau hasilnya tepat 1 pesanan
        $daftar  = collect();   // kalau hasilnya lebih dari 1 pesanan

        if ($dicari) {
            $kode  = strtoupper($q);
            $angka = preg_replace('/[\s\-+]/', '', $q);   // untuk cek apakah ini nomor HP

            $daftar = Pesanan::with('items')
                ->where(function ($w) use ($q, $kode, $angka) {
                    // 1) kode pesanan (harus sama persis)
                    $w->where('kode', $kode);

                    // 2) nama pemesan (dicari sebagian, minimal 3 huruf)
                    if (mb_strlen($q) >= 3) {
                        $w->orWhere('nama', 'like', '%' . addcslashes($q, '%_\\') . '%');
                    }

                    // 3) nomor WhatsApp: hanya kalau yang diketik berupa angka (minimal 8 digit)
                    if (ctype_digit($angka) && strlen($angka) >= 8) {
                        [$hp08, $hp62] = $this->variasiHp($q);

                        $w->orWhereRaw("REPLACE(REPLACE(REPLACE(hp, ' ', ''), '-', ''), '+', '') IN (?, ?)", [$hp08, $hp62]);
                    }
                })
                ->latest()
                ->limit(10)
                ->get();

            // Kalau hanya ada satu, langsung tampilkan detailnya.
            if ($daftar->count() === 1) {
                $pesanan = $daftar->first();
                $daftar  = collect();
            }
        }

        return view('pesanan.cek', compact('q', 'pesanan', 'daftar', 'dicari'));
    }

    // Ubah nomor apa pun (0812-3456, +62 812 3456, 62812...) menjadi dua bentuk: 08xxx dan 628xxx
    private function variasiHp(string $hp): array
    {
        $angka = preg_replace('/\D+/', '', $hp);   // sisakan angka saja

        if (str_starts_with($angka, '62')) {
            $angka = substr($angka, 2);
        }
        $angka = ltrim($angka, '0');

        return ['0' . $angka, '62' . $angka];
    }

}
