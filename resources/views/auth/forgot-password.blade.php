<x-guest-layout>
    <h5 class="fw-bold text-center mb-2">Lupa Password</h5>
    <p class="small text-muted text-center mb-4">Masukkan email Anda untuk menerima tautan reset password.</p>

    @if (session('status'))
        <div class="alert alert-dark small">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold small text-uppercase">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-dark w-100 py-2">Kirim Tautan Reset</button>
        <div class="text-center mt-3">
            <a href="{{ route('login') }}" class="small text-muted text-decoration-none">Kembali ke Login</a>
        </div>
    </form>
</x-guest-layout>
