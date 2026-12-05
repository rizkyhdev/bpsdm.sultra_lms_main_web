@extends('layouts.auth')

@section('title', 'Atur Ulang Password')
@section('brand_title', 'Buat password baru untuk akun Anda.')

@section('content')
    <div class="auth-heading">
        <h1>Atur Ulang Password</h1>
        <p>Buat password baru minimal 8 karakter berisi huruf dan angka.</p>
    </div>

    @include('auth._alerts')

    <form method="POST" action="{{ route('password.update') }}" class="auth-form" novalidate data-auth-form>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3" data-anim>
            <label for="email" class="form-label">Email</label>
            <div class="input-icon-wrap">
                <i class="fa-solid fa-envelope input-icon" aria-hidden="true"></i>
                <input id="email" type="email" name="email" value="{{ $email ?? old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
            </div>
            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3" data-anim>
            <label for="password" class="form-label">Password baru</label>
            <div class="input-icon-wrap">
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required autocomplete="new-password" autofocus data-strength-source>
                <button type="button" class="toggle-password" data-toggle-password="password" aria-label="Tampilkan password" aria-pressed="false">
                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                </button>
            </div>
            <div class="password-meter mt-2" aria-hidden="true"><span data-strength-bar></span></div>
            <div class="form-text" data-strength-text>Minimal 8 karakter, berisi huruf dan angka.</div>
            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4" data-anim>
            <label for="password-confirm" class="form-label">Ulangi password baru</label>
            <div class="input-icon-wrap">
                <input id="password-confirm" type="password" name="password_confirmation"
                       class="form-control" required autocomplete="new-password" data-confirm-of="password">
                <button type="button" class="toggle-password" data-toggle-password="password-confirm" aria-label="Tampilkan password" aria-pressed="false">
                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                </button>
            </div>
            <div class="form-text" data-confirm-status aria-live="polite"></div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100" data-anim data-submit>
            <span class="btn-label">Simpan Password Baru</span>
            <span class="spinner-border spinner-border-sm d-none" aria-hidden="true"></span>
        </button>
    </form>
@endsection
