<div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Pelanggan / jadwal</th>
                <th>Ringkasan</th>
                <th>Total</th>
                <th>Status</th>
                <th>Bon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>
                        <strong>{{ $order->nama_pelanggan }}</strong><br>
                        <small>{{ $order->nomor_telepon }} · {{ $order->jadwal?->format('d M, H:i') ?? 'Tanpa jadwal' }}</small>
                    </td>
                    <td>
                        @foreach ($order->items as $item)
                            {{ $item->jumlah }}× {{ $item->nama_produk }}@if (! $loop->last), @endif
                        @endforeach
                        @if ($order->catatan)
                            <br><small>“{{ $order->catatan }}”</small>
                        @endif
                    </td>
                    <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td>
                        <form method="POST" action="{{ route('orders.status', $order) }}">
                            @csrf
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="pending" @selected($order->status === 'pending')>Pending</option>
                                <option value="diproses" @selected($order->status === 'diproses')>Diproses</option>
                                <option value="selesai" @selected($order->status === 'selesai')>Selesai</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        @if ($order->bon)
                            <span class="badge text-bg-warning">Sisa Rp {{ number_format($order->total - $order->dibayar, 0, ',', '.') }}</span>
                            <form method="POST" action="{{ route('orders.repay', $order) }}" class="d-flex mt-1">
                                @csrf
                                <input class="form-control form-control-sm" name="jumlah" type="number" min="1" max="{{ $order->total - $order->dibayar }}" placeholder="Bayar">
                                <button class="btn btn-sm btn-outline-success">+</button>
                            </form>
                        @else
                            <span class="text-secondary">—</span>
                        @endif
                    </td>
                    <td>
                        @if (! $order->bon)
                            <form method="POST" action="{{ route('orders.debt', $order) }}">
                                @csrf
                                <button class="btn btn-sm btn-outline-warning">Catat bon</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
