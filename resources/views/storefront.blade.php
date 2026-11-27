<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Toko Kita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f6f5f1;
            color: #24332d
        }

        .hero {
            background: #183b32;
            color: white;
            border-radius: 24px
        }

        .product {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 8px 25px #16382d0c
        }

        .price {
            color: #2f755c;
            font-weight: 700
        }

        .sticky {
            position: sticky;
            top: 20px
        }
    </style>
</head>

<body>
    <nav class="navbar bg-white">
        <div class="container"><a class="navbar-brand fw-bold" href="/">Kebun & Dapur</a><a
                class="btn btn-outline-success" href="{{ route('orders.mine') }}">Cek pesanan</a></div>
    </nav>
    <main class="container py-4">
        <section class="hero p-4 p-md-5 mb-4">
            <div class="row align-items-center">
                <div class="col-md-8"><small class="text-warning">PESAN DENGAN MUDAH</small>
                    <h1 class="display-5 fw-bold mt-2">Belanja pilihan hari ini</h1>
                    <p class="mb-0 text-white-50">Pilih produk, tentukan waktu, lalu kirim catatan khususmu.</p>
                </div>
                <div class="col-md-4 text-md-end mt-3"><a class="btn btn-light" href="{{ route('login') }}">Masuk
                        penjual →</a></div>
            </div>
        </section>@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif<div
            class="row g-4">
            <div class="col-lg-8">
                <div class="row g-3">@forelse($produk as $item)<div class="col-md-6">
                        <div class="card product h-100">
                            <div class="card-body p-4"><span class="badge text-bg-light">Stok {{ $item->stok }}</span>
                                <h3 class="h5 mt-3">{{ $item->nama }}</h3>
                                <p class="text-secondary">{{ $item->deskripsi ?: 'Dibuat dengan bahan pilihan.' }}</p>
                                <div class="d-flex justify-content-between align-items-center"><span class="price">Rp {{
                                        number_format($item->harga,0,',','.') }}</span><input form="order-form"
                                        class="form-control" style="width:85px" type="number" min="0"
                                        max="{{ $item->stok }}" value="0" name="cart[{{ $item->id }}]"
                                        aria-label="Jumlah {{ $item->nama }}"></div>
                            </div>
                        </div>
                    </div>@empty<div class="col-12">
                        <div class="alert alert-info">Belum ada produk yang tersedia.</div>
                    </div>@endforelse</div>
            </div>
            <div class="col-lg-4">
                <form id="order-form" action="{{ route('orders.place') }}" method="POST" class="card product sticky">
                    <div class="card-body p-4">@csrf<h2 class="h5">Data pemesanan</h2><label
                            class="form-label mt-2">Nama</label><input class="form-control" name="nama" required
                            value="{{ old('nama') }}"><label class="form-label mt-3">Nomor WhatsApp</label><input
                            class="form-control" name="telepon" value="{{ old('telepon') }}"><label
                            class="form-label mt-3">Jadwal ambil / kirim</label><input class="form-control"
                            type="datetime-local" name="jadwal" min="{{ now()->format('Y-m-d\TH:i') }}"><label
                            class="form-label mt-3">Catatan untuk penjual</label><textarea class="form-control"
                            name="catatan" rows="2"
                            placeholder="Contoh: tanpa cabai">{{ old('catatan') }}</textarea><button
                            class="btn btn-success w-100 mt-4">Kirim pesanan</button>@if($errors->any())<div
                            class="text-danger small mt-2">{{ $errors->first() }}</div>@endif</div>
                </form>
            </div>
        </div>
    </main>
    <footer class="container text-center text-secondary py-4 small">Kebun & Dapur · Belanja dekat, terasa hangat
    </footer>
</body>

</html>