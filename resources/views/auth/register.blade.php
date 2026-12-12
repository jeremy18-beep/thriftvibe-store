<x-guest-layout>
    <h5 class="fw-bold text-center mb-3">Daftar Akun Buyer</h5>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold small text-uppercase">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror" required autofocus>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold small text-uppercase">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="whatsapp" class="form-label fw-semibold small text-uppercase">WhatsApp <span class="text-muted fw-normal">(Opsional)</span></label>
            <input id="whatsapp" type="text" name="whatsapp" value="{{ old('whatsapp') }}"
                   class="form-control @error('whatsapp') is-invalid @enderror" placeholder="08xxxxxxxxxx">
            @error('whatsapp')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label fw-semibold small text-uppercase">Alamat <span class="text-muted fw-normal">(Opsional)</span></label>
            <textarea id="alamat" name="alamat" rows="2"
                      class="form-control @error('alamat') is-invalid @enderror" placeholder="Alamat pengiriman">{{ old('alamat') }}</textarea>
            @error('alamat')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold small text-uppercase">Password</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold small text-uppercase">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-dark w-100 fw-semibold py-2 text-uppercase">
            Buat Akun
        </button>

        <div class="text-center mt-3 small">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-dark fw-bold">Masuk di sini</a>
        </div>
    </form>
</x-guest-layout>
