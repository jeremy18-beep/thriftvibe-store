@extends('layouts.admin')

@section('title', 'Tambah Barang Thrift - Admin ThriftVibe')
@section('page-title', 'Tambah Barang Thrift Baru')

@section('content')
<div class="row">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.item.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nama_barang" class="form-label fw-semibold">Nama Barang</label>
                            <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}"
                                   class="form-control @error('nama_barang') is-invalid @enderror" required>
                            @error('nama_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="etalase_id" class="form-label fw-semibold">Etalase</label>
                            <select id="etalase_id" name="etalase_id"
                                    class="form-select @error('etalase_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Etalase --</option>
                                @foreach ($etalases as $et)
                                    <option value="{{ $et->id }}" {{ old('etalase_id') == $et->id ? 'selected' : '' }}>
                                        {{ $et->nama_etalase }}
                                    </option>
                                @endforeach
                            </select>
                            @error('etalase_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="merek" class="form-label fw-semibold">Merek</label>
                            <input type="text" id="merek" name="merek" value="{{ old('merek') }}"
                                   class="form-control @error('merek') is-invalid @enderror" placeholder="Contoh: Carhartt" required>
                            @error('merek') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="ukuran" class="form-label fw-semibold">Ukuran</label>
                            <input type="text" id="ukuran" name="ukuran" value="{{ old('ukuran') }}"
                                   class="form-control @error('ukuran') is-invalid @enderror" placeholder="Contoh: L / 32 / 42" required>
                            @error('ukuran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="kondisi" class="form-label fw-semibold">Kondisi</label>
                            <input type="text" id="kondisi" name="kondisi" value="{{ old('kondisi', '9/10 Like New') }}"
                                   class="form-control @error('kondisi') is-invalid @enderror" placeholder="Contoh: 9/10 Like New" required>
                            @error('kondisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                            <input type="number" id="harga" name="harga" value="{{ old('harga') }}" min="0"
                                   class="form-control @error('harga') is-invalid @enderror" required>
                            @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="stok" class="form-label fw-semibold">Stok</label>
                            <input type="number" id="stok" name="stok" value="{{ old('stok', 1) }}" min="0"
                                   class="form-control @error('stok') is-invalid @enderror" required>
                            @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi Barang</label>
                            <textarea id="deskripsi" name="deskripsi" rows="4"
                                      class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label for="gambar" class="form-label fw-semibold">Upload Gambar (JPG/PNG, maks 2 MB)</label>
                            <input type="file" id="gambar" name="gambar" accept="image/*"
                                   class="form-control @error('gambar') is-invalid @enderror">
                            @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <img id="previewGambar" src="#" alt="Preview" class="img-thumbnail mt-2 d-none" style="max-height: 160px;">
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-dark px-4">Simpan Barang</button>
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
