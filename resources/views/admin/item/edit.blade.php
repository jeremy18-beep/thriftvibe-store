@extends('layouts.admin')

@section('title', 'Edit Barang Thrift - Admin ThriftVibe')
@section('page-title', 'Edit Data Barang Thrift')

@section('content')
<div class="row">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.item.update', $item) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nama_barang" class="form-label fw-semibold">Nama Barang</label>
                            <input type="text" id="nama_barang" name="nama_barang"
                                   value="{{ old('nama_barang', $item->nama_barang) }}"
                                   class="form-control @error('nama_barang') is-invalid @enderror" required>
                            @error('nama_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="etalase_id" class="form-label fw-semibold">Etalase</label>
                            <select id="etalase_id" name="etalase_id"
                                    class="form-select @error('etalase_id') is-invalid @enderror" required>
                                @foreach ($etalases as $et)
                                    <option value="{{ $et->id }}" {{ old('etalase_id', $item->etalase_id) == $et->id ? 'selected' : '' }}>
                                        {{ $et->nama_etalase }}
                                    </option>
                                @endforeach
                            </select>
                            @error('etalase_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="merek" class="form-label fw-semibold">Merek</label>
                            <input type="text" id="merek" name="merek" value="{{ old('merek', $item->merek) }}"
                                   class="form-control @error('merek') is-invalid @enderror" required>
                            @error('merek') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="ukuran" class="form-label fw-semibold">Ukuran</label>
                            <input type="text" id="ukuran" name="ukuran" value="{{ old('ukuran', $item->ukuran) }}"
                                   class="form-control @error('ukuran') is-invalid @enderror" required>
                            @error('ukuran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="kondisi" class="form-label fw-semibold">Kondisi</label>
                            <input type="text" id="kondisi" name="kondisi" value="{{ old('kondisi', $item->kondisi) }}"
                                   class="form-control @error('kondisi') is-invalid @enderror" required>
                            @error('kondisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                            <input type="number" id="harga" name="harga" min="0"
                                   value="{{ old('harga', $item->harga) }}"
                                   class="form-control @error('harga') is-invalid @enderror" required>
                            @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="stok" class="form-label fw-semibold">Stok</label>
                            <input type="number" id="stok" name="stok" min="0"
                                   value="{{ old('stok', $item->stok) }}"
                                   class="form-control @error('stok') is-invalid @enderror" required>
                            @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi Barang</label>
                            <textarea id="deskripsi" name="deskripsi" rows="4"
                                      class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label for="gambar" class="form-label fw-semibold">Ganti Gambar <span class="text-muted fw-normal">(Kosongkan jika tidak diubah)</span></label>
                            <input type="file" id="gambar" name="gambar" accept="image/*"
                                   class="form-control @error('gambar') is-invalid @enderror">
                            @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="mt-2">
                                @if ($item->gambar)
                                    <img id="previewGambar" src="{{ asset('storage/' . $item->gambar) }}"
                                         alt="{{ $item->nama_barang }}" class="img-thumbnail" style="max-height: 160px;">
                                @else
                                    <img id="previewGambar" src="#" alt="Preview" class="img-thumbnail d-none" style="max-height: 160px;">
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-dark px-4">Perbarui Barang</button>
                        <a href="{{ route('admin.item.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('gambar')?.addEventListener('change', function (e) {
    const file = e.target.files[0];
    const preview = document.getElementById('previewGambar');
    if (file && preview) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    }
});
</script>
@endpush
