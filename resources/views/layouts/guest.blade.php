<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'ThriftVibe Store') }} - Autentikasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #141414;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        .auth-card {
            width: 100%;
            max-width: 460px;
            background-color: #F5F2EB;
            border: 1px solid #333;
            border-radius: 0.75rem;
        }
        .brand-mono {
            letter-spacing: 0.14em;
            text-transform: uppercase;
            font-weight: 800;
        }
    </style>
</head>
<body>
    <div class="card auth-card shadow-lg">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <a href="{{ route('shop.index') }}" class="text-decoration-none text-dark">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-dark text-white mb-2" style="width: 54px; height: 54px;">
                        <i class="bi bi-tag-fill fs-4"></i>
                    </div>
                    <h4 class="brand-mono mb-0">ThriftVibe Store</h4>
                </a>
                <p class="text-muted small mb-0">Curated Vintage &amp; Branded Secondhand</p>
            </div>

            {{ $slot }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
