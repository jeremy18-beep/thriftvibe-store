@extends('layouts.buyer')

@section('title', '403 Akses Ditolak - ThriftVibe Store')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-7 text-center">
        <div class="card card-thrift p-5">
            <div class="display-1 fw-bold">403</div>
            <h3 class="fw-bold mb-2">Akses Ditolak</h3>
            <p class="text-muted mb-4">
                {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman ini.' }}
            </p>
            <div class="d-flex justify-content-center gap-2">
                @auth
                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-dark px-4">Dashboard Admin</a>
                    @else
                        <a href="{{ route('shop.index') }}" class="btn btn-dark px-4">Kembali ke Katalog</a>
                    @endif
                @else
                    <a href="{{ route('shop.index') }}" class="btn btn-dark px-4">Kembali ke Katalog</a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
