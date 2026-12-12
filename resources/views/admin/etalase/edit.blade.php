@extends('layouts.admin')

@section('title', 'Edit Etalase - Admin ThriftVibe')
@section('page-title', 'Edit Etalase')

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.etalase.update', $etalase) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="nama_etalase" class="form-label fw-semibold">Nama Etalase</label>
                        <input type="text" id="nama_etalase" name="nama_etalase"
                               value="{{ old('nama_etalase', $etalase->nama_etalase) }}"
                               class="form-control @error('nama_etalase') is-invalid @enderror" required>
                        @error('nama_etalase')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="keterangan" class="form-label fw-semibold">Keterangan</label>
                        <textarea id="keterangan" name="keterangan" rows="3"
                                  class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $etalase->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-dark px-4">Perbarui</button>
                        <a href="{{ route('admin.etalase.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
