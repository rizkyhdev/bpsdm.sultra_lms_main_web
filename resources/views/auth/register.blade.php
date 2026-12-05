@extends('layouts.auth')

@section('title', 'Daftar Akun')
@section('brand_title', 'Daftar sekali, belajar di mana saja.')

@section('content')
    <div class="auth-heading">
        <h1>Buat akun Jalur ASN</h1>
        <p>Isi data sesuai identitas kepegawaian Anda. Akun akan diverifikasi admin sebelum dapat digunakan.</p>
    </div>

    @include('auth._alerts')

    @if ($errors->any())
        <div class="alert alert-danger auth-alert" role="alert">
            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
            <div>Periksa kembali isian yang ditandai merah.</div>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="auth-form" novalidate data-auth-form>
        @csrf

        {{-- Bagian 1: data kepegawaian --}}
        <fieldset class="auth-fieldset" data-anim>
            <legend><span class="legend-number">1</span> Data ASN</legend>

            <div class="mb-3">
                <label for="name" class="form-label">Nama lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="Sesuai data kepegawaian, tanpa gelar juga boleh" required autocomplete="name" autofocus>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-baseline">
                    <label for="nip" class="form-label">NIP</label>
                    <span class="form-text mt-0" data-nip-counter aria-live="polite">0/18 digit</span>
                </div>
                <input id="nip" type="text" name="nip" value="{{ old('nip') }}"
                       class="form-control @error('nip') is-invalid @enderror"
                       inputmode="numeric" maxlength="18" pattern="[0-9]{18}" placeholder="18 digit angka"
                       required autocomplete="off" data-nip aria-describedby="nip-help">
                <div id="nip-help" class="form-text">Spasi atau titik akan dihapus otomatis.</div>
                @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="jabatan" class="form-label">Jabatan</label>
                    <input id="jabatan" type="text" name="jabatan" value="{{ old('jabatan') }}"
                           class="form-control @error('jabatan') is-invalid @enderror"
                           placeholder="Mis. Analis Kebijakan" required autocomplete="organization-title">
                    @error('jabatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="unit_kerja" class="form-label">Unit kerja</label>
                    <input id="unit_kerja" type="text" name="unit_kerja" value="{{ old('unit_kerja') }}"
                           class="form-control @error('unit_kerja') is-invalid @enderror"
                           placeholder="Mis. Dinas Kominfo" required autocomplete="organization">
                    @error('unit_kerja')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </fieldset>

        {{-- Bagian 2: akun --}}
        <fieldset class="auth-fieldset" data-anim>
            <legend><span class="legend-number">2</span> Akun</legend>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-icon-wrap">
                    <i class="fa-solid fa-envelope input-icon" aria-hidden="true"></i>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="nama@instansi.go.id" required autocomplete="email" autocapitalize="off" spellcheck="false">
                </div>
                @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <span class="form-label d-block" id="role-label">Daftar sebagai</span>
                <div class="role-options" role="radiogroup" aria-labelledby="role-label">
                    @foreach ([
                        'student' => ['Peserta Pelatihan', 'Mengikuti pelatihan dan simulasi', 'fa-user-graduate'],
                        'instructor' => ['Instruktur', 'Mengelola materi; perlu persetujuan admin', 'fa-chalkboard-user'],
                    ] as $value => [$judul, $keterangan, $ikon])
                        <label class="role-option">
                            <input type="radio" name="role" value="{{ $value }}" class="visually-hidden"
                                   @checked(old('role', 'student') === $value) required>
                            <span class="role-card">
                                <i class="fa-solid {{ $ikon }}" aria-hidden="true"></i>
                                <span>
                                    <strong>{{ $judul }}</strong>
                                    <small>{{ $keterangan }}</small>
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('role')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-icon-wrap">
                        <input id="password" type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               required autocomplete="new-password" aria-describedby="password-help" data-strength-source>
                        <button type="button" class="toggle-password" data-toggle-password="password" aria-label="Tampilkan password" aria-pressed="false">
                            <i class="fa-solid fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="password-confirm" class="form-label">Ulangi password</label>
                    <div class="input-icon-wrap">
                        <input id="password-confirm" type="password" name="password_confirmation"
                               class="form-control" required autocomplete="new-password" data-confirm-of="password">
                        <button type="button" class="toggle-password" data-toggle-password="password-confirm" aria-label="Tampilkan password" aria-pressed="false">
                            <i class="fa-solid fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="form-text" data-confirm-status aria-live="polite"></div>
                </div>
            </div>

            <div class="password-meter mt-2" aria-hidden="true"><span data-strength-bar></span></div>
            <div id="password-help" class="form-text" data-strength-text>Minimal 8 karakter, berisi huruf dan angka.</div>
        </fieldset>

        <div class="form-check mb-4" data-anim>
            <input class="form-check-input @error('persetujuan') is-invalid @enderror" type="checkbox" name="persetujuan" id="persetujuan" value="1" @checked(old('persetujuan')) required>
            <label class="form-check-label small" for="persetujuan">
                Saya menyetujui data di atas digunakan oleh BPSDM Provinsi Sulawesi Tenggara untuk keperluan
                verifikasi akun dan administrasi pelatihan.
            </label>
            @error('persetujuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100" data-anim data-submit>
            <span class="btn-label">Daftar Akun</span>
            <span class="spinner-border spinner-border-sm d-none" aria-hidden="true"></span>
        </button>
    </form>

    <p class="auth-switch" data-anim>
        Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
    </p>
@endsection
