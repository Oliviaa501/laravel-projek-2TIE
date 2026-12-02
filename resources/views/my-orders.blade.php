<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Cek Pesanan & Nota — Warung Bu Ita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f6f5f1;
            color: #24332d;
        }

        .order-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 8px 25px #16382d0c;
        }

        .total-box {
            background: #eef6f2;
            border: 1px dashed #2f755c;
            border-radius: 12px;
        }
    </style>
</head>

<body>
    <nav class="navbar bg-white shadow-sm">
        <div class="container" style="max-width:850px">
            <a class="navbar-brand fw-bold text-success" href="/">Warung Bu Ita</a>
            <a href="/" class="btn btn-outline-success btn-sm">← Kembali belanja</a>
        </div>
    </nav>

    <main class="container py-4" style="max-width:850px">
        <div class="mb-3">
            <h1 class="h3 fw-bold mb-1">Cek Status & Nota Pesanan</h1>
            <p class="text-secondary small mb-0">Gunakan rincian nota di bawah ini untuk memantau status pesanan atau diteruskan kepada anggota keluarga yang mengambilkan titipan.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form class="card order-card card-body my-4" method="GET">
            <label class="form-label fw-semibold">Masukkan Nomor WhatsApp Pemesan</label>
            <div class="d-flex gap-2">
                <input class="form-control" name="phone" type="tel" placeholder="Contoh: 08123456789" value="{{ $phone }}" required>
                <button class="btn btn-success px-4">Cari</button>
            </div>
        </form>

        @forelse($orders as $order)
            @php
                $statusLabels = [
                    'pending' => ['badge' => 'warning', 'title' => 'Menunggu Konfirmasi', 'desc' => 'Pesanan sudah masuk dan menunggu dicek oleh Bu Ita.'],
                    'diproses' => ['badge' => 'primary', 'title' => 'Sedang Disiapkan', 'desc' => 'Barang sedang dibungkus / diolah sesuai catatan Anda.'],
                    'selesai' => ['badge' => 'success', 'title' => 'Siap Diambil / Selesai', 'desc' => 'Pesanan sudah siap diambil di warung atau telah diantar.'],
                ];
                $infoStatus = $statusLabels[$order->status] ?? ['badge' => 'secondary', 'title' => ucfirst($order->status), 'desc' => ''];
            @endphp

            <article class="card order-card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 border-bottom pb-3">
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h2 class="h5 fw-bold mb-0">Nota Pesanan #{{ $order->id }}</h2>
                                <span class="badge text-bg-{{ $infoStatus['badge'] }}">{{ $infoStatus['title'] }}</span>
                            </div>
                            <small class="text-secondary d-block mt-1">
                                Dipesan: {{ $order->created_at->format('d M Y, H:i') }} ·
                                Jadwal: <strong>{{ $order->jadwal?->format('d M Y, H:i') ?? 'Menyesuaikan warung' }}</strong>
                            </small>
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-sm copy-nota-btn"
                            data-nota="Nota Warung Bu Ita #{{ $order->id }} ({{ $infoStatus['title'] }}) - Total: Rp {{ number_format($order->total, 0, ',', '.') }}">
                            Salin Info Nota
                        </button>
                    </div>

                    @if($infoStatus['desc'])
                        <div class="small text-secondary mt-2">
                            <strong>Keterangan Status:</strong> {{ $infoStatus['desc'] }}
                        </div>
                    @endif

                    <div class="table-responsive mt-3">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Barang</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>{{ $item->nama_produk }}</td>
                                        <td class="text-center">{{ $item->jumlah }}</td>
                                        <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($order->catatan)
                        <div class="bg-light rounded p-2 px-3 mt-3 small text-secondary">
                            <strong>Catatan & Layanan Gratis:</strong> {{ $order->catatan }}
                        </div>
                    @endif

                    <div class="total-box p-3 mt-3 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-semibold d-block">Total yang Harus Dibayar</span>
                            <small class="text-secondary">Siapkan uang tunai pas saat pengambilan barang</small>
                        </div>
                        <span class="fw-bold text-success fs-5">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </article>
        @empty
            @if($phone)
                <div class="alert alert-info">
                    Belum ditemukan pesanan dengan nomor WhatsApp <strong>{{ $phone }}</strong>. Pastikan nomor yang dimasukkan sama seperti saat memesan.
                </div>
            @endif
        @endforelse
    </main>

    <script>
        document.querySelectorAll('.copy-nota-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const text = this.dataset.nota;
                navigator.clipboard.writeText(text).then(() => {
                    const original = this.textContent;
                    this.textContent = 'Tersalin!';
                    this.classList.replace('btn-outline-secondary', 'btn-success');
                    setTimeout(() => {
                        this.textContent = original;
                        this.classList.replace('btn-success', 'btn-outline-secondary');
                    }, 2000);
                });
            });
        });
    </script>
</body>

</html>
