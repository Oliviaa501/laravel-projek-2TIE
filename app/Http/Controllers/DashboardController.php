<?php namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Pesanan, Pelanggan, Produk};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(){
        return view('seller.dashboard', ['jumlahPelanggan'=>Pelanggan::count(), 'jumlahProduk'=>Produk::count(), 'pesananAktif'=>Pesanan::whereIn('status',['pending','diproses'])->count(), 'bonAktif'=>Pesanan::where('bon',true)->sum(DB::raw('total-dibayar')), 'pesanan'=>Pesanan::latest()->take(8)->get()]);
    }
}
