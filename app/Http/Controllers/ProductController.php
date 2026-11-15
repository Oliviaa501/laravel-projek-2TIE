<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function storefront() { return view('storefront', ['produk' => Produk::where('aktif', true)->where('stok', '>', 0)->orderBy('nama')->get()]); }
    public function index() { return view('seller.products', ['produk' => Produk::orderBy('nama')->get()]); }
    public function create() { return view('seller.product-form', ['item' => new Produk]); }
    public function store(Request $request) { $data = $this->validateProduct($request); Produk::create($data + ['aktif' => $request->boolean('aktif')]); return redirect()->route('produk.index')->with('success', 'Produk ditambahkan.'); }
    public function edit(Produk $produk) { return view('seller.product-form', ['item' => $produk]); }
    public function update(Request $request, Produk $produk) { $produk->update($this->validateProduct($request) + ['aktif' => $request->boolean('aktif')]); return redirect()->route('produk.index')->with('success', 'Produk diperbarui.'); }
    public function destroy(Produk $produk) { $produk->delete(); return back()->with('success', 'Produk dihapus.'); }
    private function validateProduct(Request $request): array { return $request->validate(['nama'=>'required|string|max:150','deskripsi'=>'nullable|string|max:1000','harga'=>'required|numeric|min:0','stok'=>'required|integer|min:0']); }
}
