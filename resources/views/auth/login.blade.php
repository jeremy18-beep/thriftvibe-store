<x-guest-layout>
    <h5 class="fw-bold text-center mb-3">Masuk ke ThriftVibe</h5>

    @if (session('status'))
        <div class="alert alert-dark small">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold small text-uppercase">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="buyer@thriftvibe.com" required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold small text-uppercase">Password</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Masukkan password" required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                <label class="form-check-label small" for="remember_me">Ingat saya</label>
            </div>
            @if (Route::has('password.request'))
                <a class="small text-decoration-none text-dark" href="{{ route('password.request') }}">Lupa password?</a>
            @endif
        </div>

        <button type="submit" class="btn btn-dark w-100 fw-semibold py-2 text-uppercase">
            Masuk
        </button>

        <div class="text-center mt-3 small">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-dark fw-bold">Daftar Buyer</a>
        </div>
        <div class="text-center mt-2">
            <a href="{{ route('shop.index') }}" class="small text-muted text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Katalog
            </a>
        </div>
    </form>
</x-guest-layout>
