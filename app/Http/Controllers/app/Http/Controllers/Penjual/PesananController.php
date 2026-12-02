<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    // READ: pesanan masuk
    public function index(Request $request)
    {
        $status = $request->query('status');

        return view('penjual.pesanan.index', [
            'daftar' => Pesanan::with('items')
                ->when($status, fn ($q) => $q->where('status', $status))
                ->latest()->get(),
            'hitung' => Pesanan::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
            'status' => $status,
        ]);
    }

    // UPDATE: ubah status pesanan
    public function update(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Pesanan::STATUS))],
        ]);

        $pesanan->update($data);

        return back()->with('sukses', "Status {$pesanan->kode} diubah menjadi " . Pesanan::STATUS[$pesanan->status] . '.');
    }

    // DELETE: hapus pesanan (item ikut terhapus)
    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();

        return back()->with('sukses', "Pesanan {$pesanan->kode} dihapus.");
    }
}
