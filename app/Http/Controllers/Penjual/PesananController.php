<?php

namespace App\Http\Controllers\Penjual;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;

class PesananController extends Controller
{
    // READ: daftar pesanan masuk (bisa difilter status)
    public function index(Request $request)
    {
        $status = $request->query('status');

        $pesanan = Pesanan::with('items');

        if ($status) {
            $pesanan->where('status', $status);
        }

        $data['daftar'] = $pesanan->latest()->get();
        $data['hitung'] = Pesanan::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');
        $data['semuaStatus'] = Pesanan::STATUS;
        $data['status'] = $status;

        return view('admin.pesanan.index', $data);
    }

    // UPDATE: ubah status pesanan
    public function update(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', array_keys(Pesanan::STATUS)),
        ]);

        $pesanan = Pesanan::findOrFail($id);

        $pesanan->status = $request->status;
        $pesanan->save();

        return redirect()->back()->with('success', 'Status ' . $pesanan->kode . ' diubah menjadi ' . $pesanan->namaStatus() . '.');
    }

    // DELETE: hapus pesanan (barang di dalamnya ikut terhapus)
    public function destroy(string $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        $pesanan->delete();

        return redirect()->back()->with('success', 'Pesanan ' . $pesanan->kode . ' berhasil dihapus!');
    }
}
