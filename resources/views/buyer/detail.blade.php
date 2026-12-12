@extends('layouts.buyer')

@section('title', $item->nama_barang . ' - ThriftVibe Store')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('shop.index') }}" class="text-dark text-decoration-none">Katalog</a></li>
        <li class="breadcrumb-item active">{{ $item->nama_barang }}</li>
    </ol>
</nav>

<div class="card card-thrift rounded-3 overflow-hidden mb-5">
    <div class="row g-0">
        <div class="col-md-5 bg-light d-flex align-items-center justify-content-center p-3 position-relative">
            @if ($item->gambar)
                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_barang }}"
                     class="img-fluid rounded-2" style="max-height: 420px; object-fit: cover;">
            @else
                <div class="text-muted py-5 text-center"><i class="bi bi-image display-1"></i></div>
            @endif

            @if ($item->stok <= 0)
                <div class="sold-out-overlay">
                    <span class="sold-out-stamp">Sold Out</span>
                </div>
            @endif
        </div>
        <div class="col-md-7">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge bg-dark text-uppercase">{{ $item->merek }}</span>
                    <span class="badge badge-vintage">{{ $item->etalase->nama_etalase ?? '-' }}</span>
                </div>
                <h2 class="fw-bold mb-2">{{ $item->nama_barang }}</h2>
                <h3 class="fw-bold mb-3">Rp {{ number_format($item->harga, 0, ',', '.') }}</h3>

                <div class="row g-2 mb-4">
                    <div class="col-sm-4">
                        <div class="p-2 border rounded-2 bg-light">
                            <div class="small text-muted">Ukuran</div>
                            <div class="fw-semibold">{{ $item->ukuran }}</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-2 border rounded-2 bg-light">
                            <div class="small text-muted">Kondisi</div>
                            <div class="fw-semibold">{{ $item->kondisi }}</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-2 border rounded-2 bg-light">
                            <div class="small text-muted">Status Stok</div>
                            <div class="fw-semibold">
                                @if ($item->stok > 0)
                                    {{ $item->stok }} pcs tersedia
                                @else
                                    <span class="text-danger">Sold Out</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <p class="text-secondary lh-lg mb-4">
                    {{ $item->deskripsi ?: 'Barang thrift kurasi pilihan dalam kondisi siap pakai.' }}
                </p>

                @if ($item->stok > 0)
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-dark px-4 py-2">
                            Masuk untuk Membeli
                        </a>
                    @else
                        @if (Auth::user()->isBuyer())
                            <form action="{{ route('bag.add', $item) }}" method="POST" class="row g-3 align-items-end">
                                @csrf
                                <div class="col-sm-4">
                                    <label for="qty" class="form-label fw-semibold small text-uppercase">Qty</label>
                                    <div class="input-group">
                                        <button type="button" class="btn btn-outline-dark" id="btnMinus">-</button>
                                        <input type="number" id="qty" name="qty" value="1"
                                               min="1" max="{{ $item->stok }}"
                                               class="form-control text-center" required>
                                        <button type="button" class="btn btn-outline-dark" id="btnPlus">+</button>
                                    </div>
                                </div>
                                <div class="col-sm-8">
                                    <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">
                                        <i class="bi bi-bag-plus me-2"></i>Masukkan ke Shopping Bag
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="alert alert-secondary small mb-0">
                                Anda login sebagai Admin. Transaksi hanya tersedia untuk akun Buyer.
                            </div>
                        @endif
                    @endguest
                @else
                    <button class="btn btn-secondary px-4 py-2" disabled>Sold Out</button>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($rekomendasi->isNotEmpty())
    <h5 class="fw-bold mb-3">Koleksi Sejenis di Etalase Ini</h5>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach ($rekomendasi as $rek)
            <div class="col">
                <div class="card h-100 card-thrift rounded-3 overflow-hidden">
                    <div class="item-img-box">
                        @if ($rek->gambar)
                            <img src="{{ asset('storage/' . $rek->gambar) }}" alt="{{ $rek->nama_barang }}">
                        @endif
                        @if ($rek->stok <= 0)
                            <div class="sold-out-overlay"><span class="sold-out-stamp">Sold Out</span></div>
                        @endif
                    </div>
                    <div class="card-body">
                        <small class="text-muted">{{ $rek->merek }} &bull; {{ $rek->ukuran }}</small>
                        <h6 class="fw-bold mb-1">{{ $rek->nama_barang }}</h6>
                        <div class="fw-bold mb-2">Rp {{ number_format($rek->harga, 0, ',', '.') }}</div>
                        <a href="{{ route('shop.show', $rek) }}" class="btn btn-outline-dark btn-sm w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('qty');
    const btnMinus = document.getElementById('btnMinus');
    const btnPlus = document.getElementById('btnPlus');
    if (!input || !btnMinus || !btnPlus) return;

    const maxStok = parseInt(input.getAttribute('max'), 10) || 1;
    btnMinus.addEventListener('click', () => {
        const v = parseInt(input.value, 10) || 1;
        if (v > 1) input.value = v - 1;
    });
    btnPlus.addEventListener('click', () => {
        const v = parseInt(input.value, 10) || 1;
        if (v < maxStok) input.value = v + 1;
    });
});
</script>
@endpush
