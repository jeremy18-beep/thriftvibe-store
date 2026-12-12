<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - ThriftVibe Store')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #F5F2EB;
            color: #141414;
            min-height: 100vh;
        }
        .sidebar-admin {
            background-color: #141414;
            min-height: 100vh;
            width: 250px;
            flex-shrink: 0;
        }
        .sidebar-admin .nav-link {
            color: rgba(255, 255, 255, 0.72);
            border-radius: 0.45rem;
            padding: 0.65rem 1rem;
            margin-bottom: 0.25rem;
            font-weight: 500;
        }
        .sidebar-admin .nav-link:hover,
        .sidebar-admin .nav-link.active {
            background-color: #2b2b2b;
            color: #fff;
        }
        .brand-mono {
            letter-spacing: 0.12em;
            text-transform: uppercase;
            font-weight: 800;
        }
        @media (max-width: 991.98px) {
            .sidebar-admin {
                width: 100%;
                min-height: auto;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex flex-column flex-lg-row">
        <aside class="sidebar-admin text-white p-3 d-flex flex-column">
            <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none d-flex align-items-center gap-2 mb-4 px-2">
                <i class="bi bi-tag-fill fs-4"></i>
                <div>
                    <div class="brand-mono lh-1">ThriftVibe</div>
                    <small class="text-white-50">Admin Studio</small>
                </div>
            </a>

            <ul class="nav flex-column mb-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.etalase.index') }}" class="nav-link {{ request()->routeIs('admin.etalase.*') ? 'active' : '' }}">
                        <i class="bi bi-collection me-2"></i>Etalase Thrift
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.item.index') }}" class="nav-link {{ request()->routeIs('admin.item.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam me-2"></i>Barang Thrift
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.penjualan.index') }}" class="nav-link {{ request()->routeIs('admin.penjualan.*') ? 'active' : '' }}">
                        <i class="bi bi-receipt-cutoff me-2"></i>Daftar Penjualan
                    </a>
                </li>
                <li class="nav-item mt-2 pt-2 border-top border-secondary">
                    <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <i class="bi bi-person-gear me-2"></i>Profil Admin
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('shop.index') }}" class="nav-link">
                        <i class="bi bi-globe me-2"></i>Lihat Etalase Toko
                    </a>
                </li>
            </ul>

            <div class="mt-4 pt-3 border-top border-secondary px-2">
                <div class="small fw-semibold">{{ Auth::user()->name }}</div>
                <div class="small text-white-50 mb-2">{{ Auth::user()->email }}</div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-grow-1 d-flex flex-column min-vh-100">
            <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">@yield('page-title', 'Dashboard Admin')</h5>
                <span class="badge bg-dark px-3 py-2">
                    <i class="bi bi-shield-lock me-1"></i>Admin: {{ Auth::user()->name }}
                </span>
            </header>

            <main class="p-4 flex-grow-1">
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
            </main>

            <footer class="bg-white border-top text-muted small px-4 py-3 text-center">
                ThriftVibe Store &copy; {{ date('Y') }} &mdash; Curated Vintage &amp; Branded Secondhand
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
