@extends('layouts.admin')

@section('title', 'Dashboard Admin - ThriftVibe Store')
@section('page-title', 'Dashboard Ringkasan Toko')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-dark text-white p-3"><i class="bi bi-collection fs-4"></i></div>
                <div>
                    <div class="small text-muted">Total Etalase</div>
                    <div class="fs-3 fw-bold">{{ $totalEtalase }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-secondary text-white p-3"><i class="bi bi-box-seam fs-4"></i></div>
                <div>
                    <div class="small text-muted">Barang Tersedia</div>
                    <div class="fs-3 fw-bold">{{ $totalBarangTersedia }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-dark text-white p-3"><i class="bi bi-receipt-cutoff fs-4"></i></div>
                <div>
                    <div class="small text-muted">Total Pesanan</div>
                    <div class="fs-3 fw-bold">{{ $totalPesanan }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-success text-white p-3"><i class="bi bi-cash-stack fs-4"></i></div>
                <div>
                    <div class="small text-muted">Total Omzet</div>
                    <div class="fs-5 fw-bold">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">5 Pesanan Terbaru</h6>
                <a href="{{ route('admin.penjualan.index') }}" class="btn btn-sm btn-outline-dark">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Pembeli</th>
                            <th>Barang</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pesananTerbaru as $ord)
                            <tr>
                                <td class="fw-semibold">{{ $ord->user->name ?? '-' }}</td>
                                <td>{{ $ord->item->nama_barang ?? '-' }}</td>
                                <td>{{ $ord->qty }}</td>
                                <td class="fw-bold">Rp {{ number_format($ord->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada transaksi masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Stok Tipis / Sold Out (&le; 2)</h6>
                <a href="{{ route('admin.item.index') }}" class="btn btn-sm btn-outline-dark">Kelola</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Barang</th>
                            <th class="text-end">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($barangStokTipis as $b)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $b->nama_barang }}</div>
                                    <small class="text-muted">{{ $b->merek }} &bull; {{ $b->ukuran }}</small>
                                </td>
                                <td class="text-end">
                                    @if ($b->stok == 0)
                                        <span class="badge bg-danger">Sold Out</span>
                                    @else
                                        <span class="badge bg-warning text-dark">{{ $b->stok }} pcs</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-4">Semua stok dalam kondisi aman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
