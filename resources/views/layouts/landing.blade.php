<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        $pageTitle = trim($__env->yieldContent('title')) ?: 'Jalur ASN - Portal Pengembangan Kompetensi ASN BPSDM Sultra';
        $pageDescription = trim($__env->yieldContent('description')) ?: 'Portal resmi Jalur ASN BPSDM Sulawesi Tenggara. Platform pembelajaran mandiri terintegrasi untuk meningkatkan profesionalisme ASN secara digital.';
        $pageImage = trim($__env->yieldContent('og_image')) ?: asset('image/brand/jalur-asn-og.png');
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="keywords" content="BPSDM Sultra, Jalur ASN, Pelatihan ASN, Sultra, LMS ASN, Kompetensi ASN, Sulawesi Tenggara, Pengembangan Kompetensi">
    <meta name="author" content="BPSDM Provinsi Sulawesi Tenggara">
    <meta name="theme-color" content="#09395d">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Twitter -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:image" content="{{ $pageImage }}">
    <meta property="og:image:alt" content="Jalur ASN">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $pageImage }}">

    <!-- Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Ikon: Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
          integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Bootstrap + AOS + GSAP (lewat Vite, tanpa Tailwind) -->
    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
    @include('layouts.partials.favicon')
    @stack('head')
</head>
<body>
<a href="#konten" class="skip-link">Langsung ke konten</a>
{{-- Bilah progres baca (diisi oleh landing.js) --}}
<div class="scroll-progress" aria-hidden="true"><span></span></div>

@php
    $isHome = request()->routeIs('welcome');
    // Di halaman lain, tautan section mengarah kembali ke beranda.
    $section = fn (string $id) => $isHome ? "#{$id}" : route('welcome')."#{$id}";
@endphp

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg sticky-top site-nav" aria-label="Navigasi utama">
    <div class="container">
        <a class="navbar-brand me-lg-4" href="{{ route('welcome') }}">
            <img src="{{ asset('image/brand/jalur-asn-logo-horizontal.png') }}" alt="Jalur ASN" width="117" height="44">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama"
                aria-controls="navUtama" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navUtama">
            {{-- Urutan menu mengikuti urutan section di beranda; data-section dipakai penanda section aktif (ScrollSpy). --}}
            <ul class="navbar-nav mx-auto mb-3 mb-lg-0">
                <li class="nav-item"><a @class(['nav-link', 'active' => $isHome]) @if ($isHome) aria-current="page" @endif href="{{ route('welcome') }}" data-section="beranda">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ $section('alur') }}" data-section="alur">Panduan</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ $section('simulasi') }}" data-section="simulasi">Simulasi</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ $section('jadwal') }}" data-section="jadwal">Jadwal</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('courses.index') }}">Pelatihan</a></li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('artikel.*')]) href="{{ $isHome ? '#artikel' : route('artikel.index') }}" data-section="artikel">Artikel</a>
                </li>
            </ul>
            <div class="d-flex flex-column flex-lg-row gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">
                        <i class="fa-solid fa-gauge-high me-1" aria-hidden="true"></i> Dasbor
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main id="konten">
    @yield('content')
</main>

{{-- Footer --}}
<footer class="site-footer">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-4">
                <a href="{{ route('welcome') }}" class="footer-logo mb-3">
                    <img src="{{ asset('image/brand/jalur-asn-logo-horizontal.png') }}" alt="Jalur ASN" width="107" height="40">
                </a>
                <p class="mb-4">
                    Sistem Informasi Pengembangan Kompetensi Aparatur Sigap Terintegrasi &mdash; platform belajar mandiri
                    untuk ASN di lingkungan Pemerintah Provinsi Sulawesi Tenggara.
                </p>
                <div class="d-flex gap-2">
                    <a href="https://www.instagram.com/bpsdmsultra" class="social-btn" target="_blank" rel="noopener" aria-label="Instagram BPSDM Sultra">
                        <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.facebook.com/bpsdm.sultra.3" class="social-btn" target="_blank" rel="noopener" aria-label="Facebook BPSDM Sultra">
                        <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                    </a>
                    <a href="https://bpsdmsultra.my.id/" class="social-btn" target="_blank" rel="noopener" aria-label="Situs resmi BPSDM Sultra">
                        <i class="fa-solid fa-globe" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <div class="col-sm-5 col-lg-2">
                <h3>Tautan</h3>
                <ul class="footer-links">
                    <li><a href="{{ $section('tentang') }}">Tentang</a></li>
                    <li><a href="{{ $section('alur') }}">Panduan</a></li>
                    <li><a href="{{ route('courses.index') }}">Katalog Pelatihan</a></li>
                    <li><a href="{{ $section('simulasi') }}">Simulasi CAT</a></li>
                    <li><a href="{{ route('artikel.index') }}">Artikel</a></li>
                </ul>
            </div>

            <div class="col-sm-7 col-lg-3">
                <h3>Kontak</h3>
                <ul class="footer-links footer-contact">
                    <li><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>Jl. Chairil Anwar No. 8A, Puuwatu, Kendari</span></li>
                    <li><i class="fa-solid fa-envelope" aria-hidden="true"></i><a href="mailto:bpsdmprovsultra@gmail.com">bpsdmprovsultra@gmail.com</a></li>
                    <li><i class="fa-solid fa-phone" aria-hidden="true"></i><span>Telp. 3124061</span></li>
                    <li><i class="fa-solid fa-fax" aria-hidden="true"></i><span>Fax. 312595</span></li>
                </ul>
            </div>

            <div class="col-lg-3">
                <h3>Lokasi Kantor</h3>
                <div class="footer-map ratio ratio-4x3">
                    <iframe title="Peta lokasi kantor BPSDM Provinsi Sulawesi Tenggara"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1990.124375520206!2d122.46603083858034!3d-3.9691188990011566!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d98f3b6f79f5443%3A0x1abd21e5a25d0c41!2sBPSDM%20Propinsi%20Sulawesi%20Tenggara!5e0!3m2!1sid!2sid!4v1755157089327!5m2!1sid!2sid"
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            </div>
        </div>

        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} Jalur ASN &middot; BPSDM Provinsi Sulawesi Tenggara</span>
            <a href="https://bpsdmsultra.my.id/" target="_blank" rel="noopener">bpsdmsultra.my.id</a>
        </div>
    </div>
</footer>

{{-- Tombol kembali ke atas dengan cincin progres scroll --}}
<button type="button" class="back-to-top" aria-label="Kembali ke atas">
    <svg viewBox="0 0 48 48" aria-hidden="true">
        <circle class="ring-track" cx="24" cy="24" r="21"></circle>
        <circle class="ring-progress" cx="24" cy="24" r="21"></circle>
    </svg>
    <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
</button>

@stack('scripts')
</body>
</html>
