@extends('layouts.buyer')

@section('title', 'ThriftVibe Store — Katalog Vintage & Branded Thrift')

@section('content')
{{-- Hero Monokrom Vintage --}}
<div class="hero-thrift rounded-3 p-4 p-md-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge bg-light text-dark text-uppercase mb-2 px-3 py-2" style="letter-spacing: 0.1em;">
                Curated Thrift Archive
            </span>
            <h1 class="fw-bold display-6 mb-2">Pakaian Vintage &amp; Branded Secondhand Pilihan</h1>
            <p class="mb-0 opacity-75">
                Setiap potongan dikurasi satu per satu, sudah dicuci bersih, lengkap dengan informasi ukuran dan kondisi asli.
            </p>
        </div>
        <div class="col-lg-5">
            <form action="{{ route('shop.index') }}" method="GET" class="bg-white p-2 rounded-2">
                @if ($etalaseId)
                    <input type="hidden" name="etalase_id" value="{{ $etalaseId }}">
                @endif
                <div class="input-group">
                    <input type="text" name="search" value="{{ $search }}" class="form-control border-0"
                           placeholder="Cari nama barang atau merek (Carhartt, Levi's)...">
                    <button class="btn btn-dark px-3" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Filter 4 Etalase --}}
<div class="d-flex flex-wrap align-items-center gap-2 mb-4">
    <a href="{{ route('shop.index', array_filter(['search' => $search])) }}"
       class="btn btn-sm px-3 {{ empty($etalaseId) ? 'btn-dark' : 'btn-outline-dark' }}">
        Semua Etalase
    </a>
    @foreach ($etalases as $et)
        <a href="{{ route('shop.index', array_filter(['etalase_id' => $et->id, 'search' => $search])) }}"
           class="btn btn-sm px-3 {{ (string) $etalaseId === (string) $et->id ? 'btn-dark' : 'btn-outline-dark' }}">
            {{ $et->nama_etalase }}
            <span class="badge bg-secondary ms-1">{{ $et->items_count }}</span>
        </a>
    @endforeach

    @if ($search || $etalaseId)
        <a href="{{ route('shop.index') }}" class="btn btn-sm btn-link text-danger text-decoration-none ms-auto">
            <i class="bi bi-x-circle me-1"></i>Reset Filter
        </a>
    @endif
</div>

{{-- Grid Barang Thrift --}}
@if ($items->isEmpty())
    <div class="card card-thrift text-center py-5">
        <div class="card-body">
            <i class="bi bi-search display-4 text-muted"></i>
            <h5 class="fw-bold mt-3">Barang tidak ditemukan</h5>
            <p class="text-muted mb-3">Coba kata kunci merek lain atau pilih etalase berbeda.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-dark btn-sm px-4">Lihat Semua Barang</a>
        </div>
    </div>
@else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
        @foreach ($items as $item)
            <div class="col">
                <div class="card h-100 card-thrift rounded-3 overflow-hidden">
                    <div class="item-img-box">
                        @if ($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_barang }}">
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                                <i class="bi bi-image fs-1"></i>
                            </div>
                        @endif

                        @if ($item->stok <= 0)
                            <div class="sold-out-overlay">
                                <span class="sold-out-stamp">Sold Out</span>
                            </div>
                        @endif

                        <span class="position-absolute top-0 start-0 m-2 badge bg-dark text-uppercase" style="font-size: 0.7rem;">
                            {{ $item->merek }}
                        </span>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <small class="text-muted text-uppercase mb-1" style="font-size: 0.7rem; letter-spacing: 0.06em;">
                            {{ $item->etalase->nama_etalase ?? '-' }}
                        </small>
                        <h6 class="fw-bold mb-2">
                            <a href="{{ route('shop.show', $item) }}" class="text-decoration-none text-dark">
                                {{ $item->nama_barang }}
                            </a>
                        </h6>

                        {{-- Badge Ukuran & Kondisi --}}
                        <div class="d-flex flex-wrap gap-1 mb-2">
                            <span class="badge badge-vintage">Size: {{ $item->ukuran }}</span>
                            <span class="badge badge-vintage">{{ $item->kondisi }}</span>
                        </div>

                        <div class="small text-muted mb-2">
                            @if ($item->stok > 0)
                                Stok: <strong class="text-dark">{{ $item->stok }} pcs</strong>
                            @else
                                <span class="badge bg-danger">Sold Out</span>
                            @endif
                        </div>

                        <div class="fs-5 fw-bold mb-3">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </div>

                        <div class="mt-auto d-grid gap-2">
                            <a href="{{ route('shop.show', $item) }}" class="btn btn-outline-dark btn-sm">
                                Detail Barang
                            </a>
                            @if ($item->stok > 0)
                                @guest
                                    <a href="{{ route('login') }}" class="btn btn-dark btn-sm">
                                        <i class="bi bi-bag-plus me-1"></i>Masuk untuk Beli
                                    </a>
                                @else
                                    @if (Auth::user()->isBuyer())
                                        <form action="{{ route('bag.add', $item) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="qty" value="1">
                                            <button type="submit" class="btn btn-dark btn-sm w-100">
                                                <i class="bi bi-bag-plus me-1"></i>+ Shopping Bag
                                            </button>
                                        </form>
                                    @endif
                                @endguest
                            @else
                                <button class="btn btn-secondary btn-sm" disabled>Sold Out</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
