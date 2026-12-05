@extends('layouts.auth')

@section('title', 'Masuk')
@section('brand_title', 'Selamat datang kembali di Jalur ASN.')

@section('content')
    <div class="auth-heading">
        <h1>Masuk ke akun Anda</h1>
        <p>Gunakan NIP atau email yang terdaftar.</p>
    </div>

    @include('auth._alerts')

    {{-- Pengunjung diarahkan ke sini saat membuka detail pelatihan --}}
    @if (session('url.intended') && str_contains(session('url.intended'), '/courses/'))
        <div class="alert alert-info auth-alert" role="status">
            <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
            <div><strong>Login diperlukan.</strong> Silakan masuk untuk melihat detail pelatihan.</div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="auth-form" novalidate data-auth-form>
        @csrf

        <div class="mb-3" data-anim>
            <label for="login" class="form-label">NIP atau Email</label>
            <div class="input-icon-wrap">
                <i class="fa-solid fa-id-card input-icon" aria-hidden="true"></i>
                <input id="login" type="text" name="login" value="{{ old('login') }}"
                       class="form-control form-control-lg @error('login') is-invalid @enderror"
                       placeholder="Mis. 199001012020011001 atau nama@instansi.go.id"
                       required autocomplete="username" autocapitalize="off" spellcheck="false" autofocus
                       @error('login') aria-describedby="login-error" @enderror>
            </div>
            @error('login')
                <div id="login-error" class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3" data-anim>
            <div class="d-flex justify-content-between align-items-baseline">
                <label for="password" class="form-label">Password</label>
                @if (Route::has('password.request'))
                    <a class="small fw-semibold" href="{{ route('password.request') }}">Lupa password?</a>
                @endif
            </div>
            <div class="input-icon-wrap">
                <i class="fa-solid fa-lock input-icon" aria-hidden="true"></i>
                <input id="password" type="password" name="password"
                       class="form-control form-control-lg @error('password') is-invalid @enderror"
                       placeholder="Masukkan password" required autocomplete="current-password"
                       @error('password') aria-describedby="password-error" @enderror>
                <button type="button" class="toggle-password" data-toggle-password="password" aria-label="Tampilkan password" aria-pressed="false">
                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                </button>
            </div>
            @error('password')
                <div id="password-error" class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4" data-anim>
            <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
            <label class="form-check-label" for="remember">Ingat saya di perangkat ini</label>
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100" data-anim data-submit>
            <span class="btn-label">Masuk</span>
            <span class="spinner-border spinner-border-sm d-none" aria-hidden="true"></span>
        </button>
    </form>

    <p class="auth-switch" data-anim>
        Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
    </p>
@endsection
