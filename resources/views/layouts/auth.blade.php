<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#09395d">
    <title>@yield('title', 'Masuk') - Jalur ASN BPSDM Sultra</title>

    <!-- Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Ikon: Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
          integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- Gaya yang sama dengan landing page (Bootstrap + palet Jalur ASN) --}}
    @vite(['resources/css/landing.css', 'resources/js/auth.js'])
    @include('layouts.partials.favicon')
</head>
<body class="auth-body">
<div class="auth-shell">
    {{-- Panel merek (kiri di desktop, ringkas di atas pada HP) --}}
    <aside class="auth-brand" aria-label="Tentang Jalur ASN">
        <div class="auth-brand-inner">
            <a href="{{ route('welcome') }}" class="auth-logo">
                <img src="{{ asset('image/brand/jalur-asn-logo-horizontal.png') }}" alt="Jalur ASN - kembali ke beranda" width="117" height="44">
            </a>

            <div class="auth-brand-copy d-none d-lg-block">
                <span class="eyebrow">BPSDM Provinsi Sulawesi Tenggara</span>
                <h2 class="auth-brand-title">@yield('brand_title', 'Tingkatkan kompetensi Anda, kapan saja.')</h2>
                <ul class="auth-benefits">
                    <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Pelatihan teknis daring sesuai kebutuhan ASN</li>
                    <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Simulasi uji kompetensi berbasis CAT</li>
                    <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Sertifikat digital setelah pelatihan tuntas</li>
                </ul>
            </div>

            <img src="{{ asset('image/asn.png') }}" alt="" class="auth-illustration d-none d-lg-block" width="1080" height="1080">

            <a href="{{ route('welcome') }}" class="auth-back">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i><span>Kembali ke beranda</span>
            </a>
        </div>
    </aside>

    {{-- Formulir --}}
    <main class="auth-main" id="konten">
        <div class="auth-card">
            @yield('content')
        </div>
        <p class="auth-footnote">&copy; {{ date('Y') }} Jalur ASN &middot; BPSDM Provinsi Sulawesi Tenggara</p>
    </main>
</div>

@stack('scripts')
</body>
</html>
