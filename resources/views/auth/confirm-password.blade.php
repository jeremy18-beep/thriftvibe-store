<x-guest-layout>
    <h5 class="fw-bold text-center mb-2">Konfirmasi Password</h5>
    <p class="small text-muted text-center mb-4">Masukkan password Anda untuk melanjutkan.</p>
    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="mb-3">
            <label for="password" class="form-label fw-semibold small">Password</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-dark w-100 py-2">Konfirmasi</button>
    </form>
</x-guest-layout>
