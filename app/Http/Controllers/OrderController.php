<?php

namespace App\Http\Controllers;

use App\Models\{ItemPesanan, Pelanggan, Pesanan, Produk};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function place(Request $request) {
        $data = $request->validate(['nama'=>'required|string|max:150','telepon'=>'required|string|max:20','catatan'=>'nullable|string|max:1000','jadwal'=>'nullable|date|after_or_equal:now','cart'=>'required|array|min:1','cart.*'=>'integer|min:0']);
        $order = DB::transaction(function () use ($data) {
            $products = Produk::whereIn('id', array_keys(array_filter($data['cart'])))->where('aktif', true)->lockForUpdate()->get()->keyBy('id');
            abort_if($products->isEmpty(), 422, 'Pilih setidaknya satu produk.');
            $rows=[]; $total=0;
            foreach ($data['cart'] as $id=>$qty) { if (!$qty) continue; $p=$products->get($id); abort_unless($p && $p->stok >= $qty, 422, 'Stok produk '.$p?->nama.' tidak mencukupi.'); $sub=$p->harga*$qty; $total += $sub; $rows[]=[$p,(int)$qty,$sub]; $p->decrement('stok',$qty); }
            $customer = Pelanggan::where('phone', $data['telepon'])->first();
            if (!$customer && !empty($data['telepon'])) { $email='pelanggan+'.preg_replace('/\D/','',$data['telepon']).'@toko.local'; $customer=Pelanggan::firstOrCreate(['email'=>$email], ['first_name'=>$data['nama'],'last_name'=>'','phone'=>$data['telepon']]); }
            $order=Pesanan::create(['pelanggan_id'=>$customer?->pelanggan_id,'nama_pelanggan'=>$data['nama'],'nomor_telepon'=>$data['telepon']??null,'catatan'=>$data['catatan']??null,'jadwal'=>$data['jadwal']??null,'total'=>$total]);
            foreach ($rows as [$p,$qty,$sub]) $order->items()->create(['produk_id'=>$p->id,'nama_produk'=>$p->nama,'harga'=>$p->harga,'jumlah'=>$qty,'subtotal'=>$sub]);
            return $order;
        });
        return redirect()->route('orders.mine')->with('phone', $order->nomor_telepon)->with('success','Pesanan berhasil dikirim.');
    }
    public function mine(Request $request) { $phone=$request->input('phone', session('phone')); $orders=$phone ? Pesanan::with('items')->where('nomor_telepon',$phone)->latest()->get() : collect(); return view('my-orders',compact('orders','phone')); }
    public function index(Request $request) { $orders=Pesanan::with('items')->when($request->status,fn($q)=>$q->where('status',$request->status))->latest()->get(); return view('seller.orders',compact('orders')); }
    public function status(Request $request, Pesanan $order) { $request->validate(['status'=>'required|in:pending,diproses,selesai']); $order->update(['status'=>$request->status]); return back()->with('success','Status pesanan diperbarui.'); }
    public function debt(Pesanan $order) { abort_if(!$order->pelanggan_id || $order->pelanggan()->withCount(['pesanan' => fn($q)=>$q->where('status','selesai')])->first()->pesanan_count < 5, 422, 'Bon terbuka setelah pelanggan menyelesaikan 5 pesanan.'); $order->update(['bon'=>true]); return back()->with('success','Pesanan dicatat sebagai bon.'); }
    public function repay(Request $request, Pesanan $order) { $data=$request->validate(['jumlah'=>'required|numeric|min:1']); $order->update(['dibayar'=>min($order->total,$order->dibayar+$data['jumlah'])]); if ($order->dibayar >= $order->total) $order->update(['bon'=>false]); return back()->with('success','Pembayaran dicatat.'); }
}
