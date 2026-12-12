@extends('layouts.admin')

@section('title', 'Kelola Etalase - Admin ThriftVibe')
@section('page-title', 'Kelola Etalase Thrift')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0">Daftar kategori etalase pakaian thrift di toko Anda.</p>
    <a href="{{ route('admin.etalase.create') }}" class="btn btn-dark">
        <i class="bi bi-plus-lg me-1"></i>Tambah Etalase
    </a>
</div>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4" style="width: 60px;">No</th>
                    <th>Nama Etalase</th>
                    <th>Keterangan</th>
                    <th>Jumlah Barang</th>
                    <th class="text-end pe-4" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($etalases as $index => $etalase)
                    <tr>
                        <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $etalase->nama_etalase }}</td>
                        <td class="text-muted small">{{ $etalase->keterangan ?: '-' }}</td>
                        <td><span class="badge bg-dark">{{ $etalase->items_count }} barang</span></td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.etalase.edit', $etalase) }}" class="btn btn-sm btn-outline-dark">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('admin.etalase.destroy', $etalase) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus etalase ini? Barang di dalamnya akan ikut terhapus.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada etalase.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
