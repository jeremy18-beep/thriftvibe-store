<x-guest-layout>
    <h5 class="fw-bold text-center mb-2">Verifikasi Email</h5>
    <p class="small text-muted text-center mb-4">Silakan klik tautan verifikasi yang dikirim ke email Anda.</p>
    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-dark small">Tautan verifikasi baru telah dikirim.</div>
    @endif
    <div class="d-flex justify-content-between gap-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-dark btn-sm">Kirim Ulang</button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-dark btn-sm">Logout</button>
        </form>
    </div>
</x-guest-layout>
