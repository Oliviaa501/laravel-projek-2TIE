<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Pesanan Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container py-5" style="max-width:850px"><a href="/" class="text-decoration-none">← Kembali ke toko</a>
        <h1 class="h2 mt-3">Pesanan saya</h1>@if(session('success'))<div class="alert alert-success">{{
            session('success') }}</div>@endif<form class="card card-body my-4" method="GET"><label
                class="form-label">Masukkan nomor WhatsApp untuk melihat pesanan</label>
            <div class="d-flex gap-2"><input class="form-control" name="phone" value="{{ $phone }}" required><button
                    class="btn btn-success">Cari</button></div>
        </form>@foreach($orders as $order)<article class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h2 class="h5 mb-1">Pesanan #{{ $order->id }}</h2><small class="text-secondary">{{
                            $order->created_at->format('d M Y, H:i') }} · {{ $order->jadwal?->format('d M Y, H:i') ??
                            'Tanpa jadwal' }}</small>
                    </div><span
                        class="badge text-bg-{{ ['pending'=>'warning','diproses'=>'primary','selesai'=>'success'][$order->status] }} align-self-start">{{
                        ucfirst($order->status) }}</span>
                </div>
                <ul class="mt-3">@foreach($order->items as $item)<li>{{ $item->jumlah }} × {{ $item->nama_produk }} — Rp
                        {{ number_format($item->subtotal,0,',','.') }}</li>@endforeach</ul><strong>Total Rp {{
                    number_format($order->total,0,',','.') }}</strong>@if($order->catatan)<p
                    class="mb-0 mt-2 text-secondary">Catatan: {{ $order->catatan }}</p>@endif
            </div>
        </article>@endforeach
    </main>
</body>

</html>