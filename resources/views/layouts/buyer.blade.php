<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ThriftVibe Store — Curated Vintage & Branded Secondhand')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --tv-ink: #141414;
            --tv-charcoal: #262626;
            --tv-cream: #F5F2EB;
            --tv-sand: #E6E0D4;
            --tv-muted: #6C6A64;
        }
        body {
            background-color: var(--tv-cream);
            color: var(--tv-ink);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .navbar-thrift {
            background-color: var(--tv-ink);
            border-bottom: 2px solid #2e2e2e;
        }
        .brand-mono {
            letter-spacing: 0.12em;
            text-transform: uppercase;
            font-weight: 800;
        }
        .hero-thrift {
            background-color: var(--tv-ink);
            color: var(--tv-cream);
            border: 1px solid #2e2e2e;
        }
        .card-thrift {
            background-color: #fff;
            border: 1px solid var(--tv-sand);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-thrift:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(20, 20, 20, 0.1);
        }
        .item-img-box {
            height: 230px;
            background-color: #ece8df;
            overflow: hidden;
            position: relative;
        }
        .item-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .sold-out-overlay {
            position: absolute;
            inset: 0;
            background: rgba(20, 20, 20, 0.62);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .sold-out-stamp {
            border: 2px solid #fff;
            color: #fff;
            padding: 0.35rem 1rem;
            font-weight: 800;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            font-size: 0.85rem;
        }
        .badge-vintage {
            background-color: var(--tv-cream);
            color: var(--tv-ink);
            border: 1px solid var(--tv-sand);
            font-weight: 600;
        }
        main {
            flex: 1;
        }
        footer {
            background-color: var(--tv-ink);
            color: #c9c5bc;
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $bagSession = session('bag', []);
        $bagCount = collect($bagSession)->sum('qty');
    @endphp

    <nav class="navbar navbar-expand-lg navbar-dark navbar-thrift sticky-top">
        <div class="container py-1">
            <a class="navbar-brand brand-mono d-flex align-items-center gap-2" href="{{ route('shop.index') }}">
                <i class="bi bi-tag-fill"></i>
                <span>ThriftVibe</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navBuyer">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navBuyer">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('shop.index') || request()->routeIs('shop.show') ? 'active fw-semibold' : '' }}"
                           href="{{ route('shop.index') }}">
                            Katalog Thrift
                        </a>
                    </li>
                    @auth
                        @if (Auth::user()->isBuyer())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('bag.*') ? 'active fw-semibold' : '' }}"
                                   href="{{ route('bag.index') }}">
                                    <i class="bi bi-bag me-1"></i>Shopping Bag
                                    @if ($bagCount > 0)
                                        <span class="badge rounded-pill bg-light text-dark ms-1">{{ $bagCount }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('buyer.orders') ? 'active fw-semibold' : '' }}"
                                   href="{{ route('buyer.orders') }}">
                                    Riwayat Pesanan
                                </a>
                            </li>
                        @elseif (Auth::user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link text-warning fw-semibold" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-1"></i>Panel Admin
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-light btn-sm px-3 fw-semibold text-dark">Daftar</a>
                    @else
                        <div class="dropdown">
                            <button class="btn btn-outline-light btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i>
                                <span>{{ \Illuminate\Support\Str::before(Auth::user()->name, ' ') }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li class="dropdown-header small">
                                    <strong>{{ Auth::user()->name }}</strong><br>
                                    <span class="text-muted text-uppercase">{{ Auth::user()->role }}</span>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                @if (Auth::user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard Admin</a></li>
                                @else
                                    <li><a class="dropdown-item" href="{{ route('buyer.orders') }}"><i class="bi bi-receipt me-2"></i>Riwayat Pesanan</a></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear me-2"></i>Edit Profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-dark alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="py-4 mt-5">
        <div class="container">
            <div class="row align-items-center gy-2">
                <div class="col-md-6">
                    <div class="brand-mono text-white mb-1">ThriftVibe Store</div>
                    <small class="opacity-75">Curated Vintage &amp; Branded Secondhand Clothing.</small>
                </div>
                <div class="col-md-6 text-md-end">
                    <small class="opacity-75">Proyek UAS Mata Kuliah Pemrograman Internet &copy; {{ date('Y') }}</small>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
