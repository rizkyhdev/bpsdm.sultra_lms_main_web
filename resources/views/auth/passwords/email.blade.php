@extends('layouts.auth')

@section('title', 'Lupa Password')
@section('brand_title', 'Lupa password? Kami bantu atur ulang.')

@section('content')
    <div class="auth-heading">
        <h1>Lupa Password</h1>
        <p>Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat password baru.</p>
    </div>

    @include('auth._alerts')

    <form method="POST" action="{{ route('password.email') }}" class="auth-form" novalidate data-auth-form>
        @csrf
        <div class="mb-4" data-anim>
            <label for="email" class="form-label">Email</label>
            <div class="input-icon-wrap">
                <i class="fa-solid fa-envelope input-icon" aria-hidden="true"></i>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control form-control-lg @error('email') is-invalid @enderror"
                       placeholder="nama@instansi.go.id" required autocomplete="email" autofocus>
            </div>
            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100" data-anim data-submit>
            <span class="btn-label">Kirim Tautan Atur Ulang</span>
            <span class="spinner-border spinner-border-sm d-none" aria-hidden="true"></span>
        </button>
    </form>

    <p class="auth-switch" data-anim>
        Ingat password Anda? <a href="{{ route('login') }}">Kembali masuk</a>
    </p>
@endsection
