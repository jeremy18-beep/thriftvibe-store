@extends('layouts.admin')

@section('title', 'Kelola Barang Thrift - Admin ThriftVibe')
@section('page-title', 'Kelola Barang Thrift')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('admin.item.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ $search }}" class="form-control"
                       placeholder="Cari berdasarkan nama barang atau merek...">
            </div>
            <div class="col-md-3">
                <select name="etalase_id" class="form-select">
                    <option value="">-- Semua Etalase --</option>
                    @foreach ($etalases as $et)
                        <option value="{{ $et->id }}" {{ (string) $etalaseId === (string) $et->id ? 'selected' : '' }}>
                            {{ $et->nama_etalase }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-outline-dark">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
            </div>
            <div class="col-md-2 d-grid">
                <a href="{{ route('admin.item.create') }}" class="btn btn-dark">
                    <i class="bi bi-plus-lg me-1"></i>Barang Baru
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Gambar</th>
                    <th>Barang &amp; Merek</th>
                    <th>Etalase</th>
                    <th>Ukuran &amp; Kondisi</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th class="text-end pe-4" style="width: 165px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td class="ps-4">
                            @if ($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_barang }}"
                                     class="rounded-2 border" style="width: 56px; height: 56px; object-fit: cover;">
                            @else
                                <div class="rounded-2 bg-light border d-flex align-items-center justify-content-center text-muted"
                                     style="width: 56px; height: 56px;"><i class="bi bi-image"></i></div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $item->nama_barang }}</div>
                            <small class="text-muted text-uppercase">{{ $item->merek }}</small>
                        </td>
                        <td><span class="badge bg-secondary-subtle text-dark">{{ $item->etalase->nama_etalase ?? '-' }}</span></td>
                        <td>
                            <div class="small fw-semibold">Size: {{ $item->ukuran }}</div>
                            <small class="text-muted">{{ $item->kondisi }}</small>
                        </td>
                        <td class="fw-bold">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>
                            @if ($item->stok <= 0)
                                <span class="badge bg-danger">Sold Out (0)</span>
                            @elseif ($item->stok <= 2)
                                <span class="badge bg-warning text-dark">{{ $item->stok }} pcs</span>
                            @else
                                <span class="badge bg-dark">{{ $item->stok }} pcs</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.item.edit', $item) }}" class="btn btn-sm btn-outline-dark">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('admin.item.destroy', $item) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada barang yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($items->hasPages())
        <div class="card-footer bg-white">
            {{ $items->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
