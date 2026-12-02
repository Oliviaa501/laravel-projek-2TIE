<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Warung Bu Ita — Sembako & Kebutuhan Dapur</title>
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

        .info-banner {
            background: #fff8e6;
            border-left: 4px solid #f0ad4e;
            border-radius: 12px;
        }
    </style>
</head>

<body>
    <nav class="navbar bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="/">Warung Bu Ita</a>
            <a class="btn btn-outline-success" href="{{ route('orders.mine') }}">Cek pesanan & nota</a>
        </div>
    </nav>
    <main class="container py-4">
        <section class="hero p-4 p-md-5 mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <small class="text-warning fw-semibold">PESAN TERSTRUKTUR · HEMAT WAKTU</small>
                    <h1 class="display-5 fw-bold mt-2">Belanja kebutuhan dapur hari ini</h1>
                    <p class="mb-0 text-white-50">Tersedia porsi eceran ramah anak kost & layanan olah gratis (giling cabai, bersihkan ikan/ayam, petik sayur).</p>
                </div>
                <div class="col-md-4 text-md-end mt-3">
                    <a class="btn btn-light" href="{{ route('login') }}">Masuk penjual →</a>
                </div>
            </div>
        </section>

        {{-- Fitur IMK F-02 & C6: Pengumuman Stok, Saran Waktu Belanja & Perkiraan Respons --}}
        <div class="info-banner p-3 mb-4 small">
            <div class="fw-bold text-dark mb-1">Info & Saran Waktu Belanja (Warung Bu Ita):</div>
            <ul class="mb-0 ps-3 text-secondary">
                <li><strong>Saran waktu belanja:</strong> Sayuran segar dan bahan porsi eceran cenderung cepat habis bila datang terlalu siang atau sore.</li>
                <li><strong>Barang belum tersedia:</strong> Jika stok habis hari ini, Anda tetap dapat menuliskan titipan di kolom catatan untuk dibelikan di pasar besar keesokan harinya.</li>
                <li><strong>Perkiraan respons:</strong> Pada jam ramai (terutama pagi hari), konfirmasi mungkin memerlukan waktu sedikit lebih lama karena penjual melayani pembeli langsung di kedai.</li>
            </ul>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="row g-3">
                    @forelse($produk as $item)
                        <div class="col-md-6">
                            <div class="card product h-100">
                                <div class="card-body p-4 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center gap-2">
                                            @if ($item->stok <= 0)
                                                <span class="badge text-bg-danger">Stok Habis</span>
                                            @elseif ($item->stok <= 5)
                                                <span class="badge text-bg-warning">Stok Terbatas ({{ $item->stok }})</span>
                                            @else
                                                <span class="badge text-bg-light text-success border">Tersedia · Stok {{ $item->stok }}</span>
                                            @endif
                                            <span class="badge bg-success-subtle text-success">Bisa Eceran</span>
                                        </div>
                                        <h3 class="h5 mt-3">{{ $item->nama }}</h3>
                                        <p class="text-secondary small">{{ $item->deskripsi ?: 'Bahan segar pilihan. Gratis jasa bersih/potong/giling sesuai catatan.' }}</p>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                        <span class="price">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                        <input form="order-form"
                                            class="form-control qty-input"
                                            style="width:85px"
                                            type="number"
                                            min="0"
                                            max="{{ $item->stok }}"
                                            value="0"
                                            data-price="{{ $item->harga }}"
                                            name="cart[{{ $item->id }}]"
                                            aria-label="Jumlah {{ $item->nama }}"
                                            {{ $item->stok <= 0 ? 'disabled' : '' }}>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info">Belum ada produk yang tersedia.</div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-4">
                <form id="order-form" action="{{ route('orders.place') }}" method="POST" class="card product sticky">
                    <div class="card-body p-4">
                        @csrf
                        <h2 class="h5 fw-bold">Formulir Pemesanan</h2>
                        <p class="small text-secondary mb-3">Pesanan tercatat rapi agar tidak terlewat saat kedai ramai.</p>

                        <label class="form-label mt-1">Nama Pemesan <span class="text-danger">*</span></label>
                        <input class="form-control" name="nama" required placeholder="Contoh: Ibu Siti / Rian" value="{{ old('nama') }}">

                        <label class="form-label mt-3">Nomor WhatsApp</label>
                        <input class="form-control" name="telepon" type="tel" placeholder="Contoh: 08123456789" value="{{ old('telepon') }}">
                        <div class="form-text">Gunakan nomor yang sama untuk mengecek status & nota rincian pesanan.</div>

                        <label class="form-label mt-3">Jadwal Ambil / Kirim</label>
                        <input class="form-control" type="datetime-local" name="jadwal" min="{{ now()->format('Y-m-d\TH:i') }}">
                        <div class="form-text">Pengantaran menyesuaikan waktu luang Bu Ita & penjaga kedai.</div>

                        <label class="form-label mt-3">Catatan, Layanan Gratis & Titipan Pasar</label>
                        <textarea class="form-control" name="catatan" rows="3" placeholder="Contoh: Ambil sendiri sore, cabai digiling halus, ikan dibersihkan, atau titip dibelikan besok di pasar">{{ old('catatan') }}</textarea>

                        {{-- Fitur IMK F-06 / C4: Estimasi Total Belanja Otomatis --}}
                        <div class="bg-light rounded p-3 mt-3 d-flex justify-content-between align-items-center">
                            <span class="small fw-semibold">Estimasi Total:</span>
                            <span class="fw-bold text-success fs-5" id="estimasi-total">Rp 0</span>
                        </div>

                        <button class="btn btn-success w-100 mt-3 fw-semibold">Kirim Pesanan</button>
                        @if ($errors->any())
                            <div class="text-danger small mt-2">{{ $errors->first() }}</div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer class="container text-center text-secondary py-4 small">
        Warung Bu Ita · Belanja dekat, praktis, dan transparan
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const qtyInputs = document.querySelectorAll('.qty-input');
            const totalDisplay = document.getElementById('estimasi-total');

            function updateTotal() {
                let total = 0;
                qtyInputs.forEach(input => {
                    const qty = parseInt(input.value) || 0;
                    const price = parseInt(input.dataset.price) || 0;
                    if (qty > 0) {
                        total += qty * price;
                    }
                });
                totalDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
            }

            qtyInputs.forEach(input => {
                input.addEventListener('input', updateTotal);
            });
        });
    </script>
</body>

</html>
