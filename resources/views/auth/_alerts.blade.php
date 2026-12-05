{{-- Pesan sesi untuk halaman masuk/daftar/lupa password --}}
@if (session('success'))
    <div class="alert alert-success auth-alert" role="alert">
        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif
@if (session('status'))
    <div class="alert alert-success auth-alert" role="alert">
        <i class="fa-solid fa-envelope-circle-check" aria-hidden="true"></i>
        <div>{{ session('status') }}</div>
    </div>
@endif
@if (session('error'))
    <div class="alert alert-warning auth-alert" role="alert">
        <i class="fa-solid fa-hourglass-half" aria-hidden="true"></i>
        <div>{{ session('error') }}</div>
    </div>
@endif
