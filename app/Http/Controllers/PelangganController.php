<?php
namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['dataPelanggan'] = Pelanggan::withCount(['pesanan as belanja_selesai' => fn($q) => $q->where('status', 'selesai')])->withSum(['pesanan as total_belanja' => fn($q) => $q->where('status', 'selesai')], 'total')->withSum(['pesanan as total_bon' => fn($q) => $q->where('bon', true)], DB::raw('total-dibayar'))->orderBy('first_name')->get();
        return view('seller.customers', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('seller.customer-form', ['dataPelanggan' => new Pelanggan]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'birthday' => 'nullable|date',
            'gender' => 'nullable|in:Male,Female,Other',
            'email' => 'nullable|email|unique:pelanggan,email',
            'phone' => 'nullable|string|max:20',
        ]);

        $values = $request->only([
            'first_name',
            'last_name',
            'birthday',
            'gender',
            'email',
            'phone',
        ]);
        $values['email'] = $values['email'] ?: ('pelanggan+'.uniqid().'@toko.local');
        Pelanggan::create($values);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $dataPelanggan = Pelanggan::findOrFail($id);
        return view('seller.customer-form', compact('dataPelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $dataPelanggan = Pelanggan::findOrFail($id);

        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'birthday' => 'nullable|date',
            'gender' => 'nullable|in:Male,Female,Other',
            'email' => 'nullable|email|unique:pelanggan,email,' . $id . ',pelanggan_id',
            'phone' => 'nullable|string|max:20',
        ]);

        $values = $request->only([
            'first_name',
            'last_name',
            'birthday',
            'gender',
            'email',
            'phone',
        ]);
        $values['email'] = $values['email'] ?: $dataPelanggan->email;
        $dataPelanggan->update($values);

        return redirect()
            ->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
