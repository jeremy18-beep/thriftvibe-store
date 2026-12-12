@extends('layouts.admin')

@section('title', 'Daftar Penjualan - Admin ThriftVibe')
@section('page-title', 'Daftar Transaksi Penjualan')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Total Omzet Penjualan</div>
                    <div class="fs-4 fw-bold">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
                </div>
                <i class="bi bi-cash-coin fs-1 text-muted"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Total Barang Terjual</div>
                    <div class="fs-4 fw-bold">{{ $totalTerjual }} pcs</div>
                </div>
                <i class="bi bi-bag-check fs-1 text-muted"></i>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">No</th>
                    <th>Nama Pembeli</th>
                    <th>Barang Dibeli</th>
                    <th>Ukuran</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Status</th>
                    <th class="pe-4">Tanggal Transaksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $index => $order)
                    <tr>
                        <td class="ps-4 text-muted">{{ $orders->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-semibold">{{ $order->user->name ?? 'User dihapus' }}</div>
                            <small class="text-muted">{{ $order->user->whatsapp ?: ($order->user->email ?? '-') }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $order->item->nama_barang ?? 'Barang dihapus' }}</div>
                            <small class="text-muted">{{ $order->item->merek ?? '-' }}</small>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $order->item->ukuran ?? '-' }}</span></td>
                        <td>{{ $order->qty }} pcs</td>
                        <td class="fw-bold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                        <td><span class="badge bg-dark">{{ $order->status_order }}</span></td>
                        <td class="pe-4 small text-muted">{{ $order->created_at->format('d M Y, H:i') }} WIB</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">Belum ada transaksi penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($orders->hasPages())
        <div class="card-footer bg-white">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
