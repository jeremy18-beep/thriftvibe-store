@extends('layouts.buyer')

@section('title', 'Riwayat Pesanan - ThriftVibe Store')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0"><i class="bi bi-receipt me-2"></i>Riwayat Pesanan Saya</h3>
        <small class="text-muted">Seluruh transaksi pembelian Anda di ThriftVibe Store.</small>
    </div>
    <a href="{{ route('shop.index') }}" class="btn btn-dark btn-sm">Belanja Lagi</a>
</div>

@if ($orders->isEmpty())
    <div class="card card-thrift text-center py-5">
        <div class="card-body">
            <i class="bi bi-receipt display-3 text-muted"></i>
            <h5 class="fw-bold mt-3">Belum ada pesanan</h5>
            <p class="text-muted mb-4">Riwayat transaksi akan muncul di sini setelah checkout berhasil.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-dark px-4">Mulai Hunting</a>
        </div>
    </div>
@else
    <div class="card card-thrift overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Barang</th>
                        <th>Ukuran</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Status</th>
                        <th class="pe-4">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $index => $order)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if ($order->item && $order->item->gambar)
                                        <img src="{{ asset('storage/' . $order->item->gambar) }}"
                                             alt="{{ $order->item->nama_barang }}"
                                             class="rounded-2 border"
                                             style="width: 48px; height: 48px; object-fit: cover;">
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $order->item->nama_barang ?? 'Barang dihapus' }}</div>
                                        <small class="text-muted">{{ $order->item->merek ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-vintage">{{ $order->item->ukuran ?? '-' }}</span></td>
                            <td>{{ $order->qty }} pcs</td>
                            <td class="fw-bold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                            <td><span class="badge bg-dark">{{ $order->status_order }}</span></td>
                            <td class="pe-4 small text-muted">{{ $order->created_at->format('d M Y, H:i') }} WIB</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
