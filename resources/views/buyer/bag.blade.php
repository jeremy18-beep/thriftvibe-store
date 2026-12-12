@extends('layouts.buyer')

@section('title', 'Shopping Bag - ThriftVibe Store')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0"><i class="bi bi-bag me-2"></i>Shopping Bag</h3>
        <small class="text-muted">Keranjang belanja tersimpan pada Laravel Session Anda.</small>
    </div>
    <a href="{{ route('shop.index') }}" class="btn btn-outline-dark btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Lanjut Hunting
    </a>
</div>

@if (empty($bagItems))
    <div class="card card-thrift text-center py-5">
        <div class="card-body">
            <i class="bi bi-bag-x display-3 text-muted"></i>
            <h5 class="fw-bold mt-3">Shopping Bag masih kosong</h5>
            <p class="text-muted mb-4">Temukan koleksi vintage &amp; branded favoritmu sebelum Sold Out!</p>
            <a href="{{ route('shop.index') }}" class="btn btn-dark px-4">Lihat Katalog</a>
        </div>
    </div>
@else
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card card-thrift overflow-hidden">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Barang</th>
                                <th>Harga</th>
                                <th style="width: 165px;">Qty</th>
                                <th>Subtotal</th>
                                <th class="text-end pe-4">Hapus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bagItems as $entry)
                                @php $item = $entry['item']; @endphp
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            @if ($item->gambar)
                                                <img src="{{ asset('storage/' . $item->gambar) }}"
                                                     alt="{{ $item->nama_barang }}"
                                                     class="rounded-2 border"
                                                     style="width: 58px; height: 58px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <div class="fw-bold">{{ $item->nama_barang }}</div>
                                                <small class="text-muted">
                                                    {{ $item->merek }} &bull; Size {{ $item->ukuran }} &bull;
                                                    @if ($item->stok > 0)
                                                        Stok: {{ $item->stok }}
                                                    @else
                                                        <span class="text-danger fw-bold">Sold Out</span>
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('bag.update', $item) }}" method="POST" class="d-flex gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="qty" value="{{ $entry['qty'] }}"
                                                   min="1" max="{{ max($item->stok, 1) }}"
                                                   class="form-control form-control-sm text-center" style="width: 68px;">
                                            <button type="submit" class="btn btn-outline-dark btn-sm" title="Ubah qty">
                                                <i class="bi bi-arrow-repeat"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="fw-bold">Rp {{ number_format($entry['subtotal'], 0, ',', '.') }}</td>
                                    <td class="text-end pe-4">
                                        <form action="{{ route('bag.remove', $item) }}" method="POST"
                                              onsubmit="return confirm('Hapus barang ini dari Shopping Bag?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-thrift">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>
                    <div class="d-flex justify-content-between mb-2 text-muted">
                        <span>Total Qty</span>
                        <span>{{ collect($bagItems)->sum('qty') }} pcs</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold">Total Bayar</span>
                        <span class="fs-4 fw-bold">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                    </div>

                    <form action="{{ route('bag.checkout') }}" method="POST"
                          onsubmit="return confirm('Proses checkout sekarang? Stok barang akan otomatis berkurang.')">
                        @csrf
                        <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold text-uppercase">
                            <i class="bi bi-bag-check-fill me-2"></i>Checkout Sekarang
                        </button>
                    </form>
                    <p class="small text-muted text-center mt-3 mb-0">
                        Stok diverifikasi otomatis; barang habis tidak dapat di-checkout.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
