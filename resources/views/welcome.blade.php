@extends('layouts.landing')

@section('content')

{{-- =====================================================================
     Hero
     ===================================================================== --}}
@php
    // Foto latar hero bergantian (gaya jabarprov.go.id): pesan tetap, foto berganti.
    // Ganti/tambah foto: simpan versi .webp (lebar ±1920px dan 800px) di public/image/hero/.
    $heroPhotos = [
        // w = lebar file besar (px); pos = titik fokus saat foto dipotong mengikuti layar.
        ['file' => 'peserta-pelatihan', 'w' => 1920, 'pos' => '60% 40%', 'caption' => 'Peserta mengikuti sesi pembelajaran di BPSDM Sultra'],
        ['file' => 'gedung-bpsdm', 'w' => 1280, 'pos' => 'center', 'caption' => 'Gedung BPSDM Provinsi Sulawesi Tenggara, Kendari'],
        ['file' => 'foto-bersama-peserta', 'w' => 1920, 'pos' => '55% 62%', 'caption' => 'Foto bersama peserta dan panitia pelatihan'],
        // Foto potret: versi lebar (pembicara di kanan) untuk layar lebar, versi asli untuk HP.
        ['file' => 'sambutan-pembukaan-lebar', 'w' => 1920, 'pos' => 'right center',
         'mobile' => 'sambutan-pembukaan', 'mobile_w' => 1312, 'pos_m' => '50% 24%',
         'caption' => 'Sambutan pada pembukaan pelatihan'],
        ['file' => 'ujian-cat', 'w' => 1920, 'pos' => '50% 55%', 'caption' => 'Ujian berbasis komputer (CAT) di laboratorium komputer BPSDM Sultra'],
    ];
    $populer = ($populer ?? []) ?: ['Latsar CPNS', 'Pengadaan Barang/Jasa', 'Kepemimpinan', 'Pelayanan Publik'];
@endphp
<section class="hero" aria-label="Sorotan" data-hero data-interval="6500">
    <div class="hero-slides" aria-hidden="true">
        @foreach ($heroPhotos as $i => $photo)
            @php
                $img = fn ($nama) => asset('image/hero/'.$nama.'.webp');
                $posisi = '--pos: '.$photo['pos'].'; --pos-m: '.($photo['pos_m'] ?? $photo['pos']).';';
            @endphp
            <picture>
                @isset($photo['mobile'])
                    <source media="(max-width: 767.98px)" sizes="100vw"
                            srcset="{{ $img($photo['mobile'].'-800') }} 800w, {{ $img($photo['mobile']) }} {{ $photo['mobile_w'] }}w">
                @endisset
                <img class="hero-slide {{ $i === 0 ? 'is-active' : '' }}"
                     src="{{ $img($photo['file']) }}"
                     srcset="{{ $img($photo['file'].'-800') }} 800w, {{ $img($photo['file']) }} {{ $photo['w'] }}w"
                     sizes="100vw" alt="" decoding="async" style="{{ $posisi }}"
                     @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif>
            </picture>
        @endforeach
    </div>
    <div class="hero-overlay" aria-hidden="true"></div>

    <div class="container hero-content">
        <div class="hero-copy">
            <span class="hero-badge" data-hero-anim>
                <i class="fa-solid fa-award" aria-hidden="true"></i> Portal Resmi BPSDM Provinsi Sulawesi Tenggara
            </span>
            <h1 class="hero-title" data-hero-anim>Belajar Kapan Saja untuk <span class="text-gold">ASN Sulawesi Tenggara</span></h1>
            <p class="hero-text" data-hero-anim>Temukan pelatihan, simulasi uji kompetensi CAT, dan sertifikat digital dari BPSDM Provinsi Sulawesi Tenggara.</p>

            <form class="hero-search" action="{{ route('courses.index') }}" method="GET" role="search" data-hero-anim>
                <label for="hero-q" class="visually-hidden">Cari pelatihan</label>
                <i class="fa-solid fa-magnifying-glass hero-search-icon" aria-hidden="true"></i>
                <input id="hero-q" type="search" name="q" placeholder="Cari pelatihan…" autocomplete="off" enterkeyhint="search">
                <button type="submit" class="btn btn-accent">Cari</button>
            </form>

            <div class="hero-popular" data-hero-anim>
                <span class="hero-popular-label">Pencarian populer:</span>
                @foreach ($populer as $kata)
                    <a href="{{ route('courses.index', ['q' => $kata]) }}" class="hero-chip">{{ $kata }}</a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Keterangan foto + kontrol (bisa dijeda, sesuai pedoman aksesibilitas) --}}
    <div class="hero-controls">
        <div class="container d-flex align-items-center justify-content-between gap-3">
            <p class="hero-caption mb-0" aria-live="polite">
                <i class="fa-solid fa-camera" aria-hidden="true"></i>
                <span data-hero-caption>{{ $heroPhotos[0]['caption'] }}</span>
            </p>
            <div class="hero-nav">
                <div class="hero-dots" role="group" aria-label="Pilih foto latar">
                    @foreach ($heroPhotos as $i => $photo)
                        <button type="button" class="hero-dot {{ $i === 0 ? 'is-active' : '' }}" data-hero-dot="{{ $i }}"
                                data-caption="{{ $photo['caption'] }}" aria-label="Foto {{ $i + 1 }}: {{ $photo['caption'] }}"
                                @if ($i === 0) aria-current="true" @endif><span></span></button>
                    @endforeach
                </div>
                <button type="button" class="hero-pause" data-hero-pause aria-label="Jeda pergantian foto" aria-pressed="false">
                    <i class="fa-solid fa-pause" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>
</section>

{{-- Statistik (angka nyata dari database) --}}
<div class="hero-stats">
    <div class="container">
        <div class="stats-card" data-aos="fade-up">
            <div class="row g-0">
                <div class="col-md-4 stat-item d-flex align-items-center gap-3">
                    <span class="icon-tile"><i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i></span>
                    <div>
                        <div class="stat-value" data-count-to="{{ $stats['pelatihan'] }}">{{ number_format($stats['pelatihan'], 0, ',', '.') }}</div>
                        <div class="stat-label">Pelatihan terjadwal</div>
                    </div>
                </div>
                <div class="col-md-4 stat-item d-flex align-items-center gap-3">
                    <span class="icon-tile icon-tile-gold"><i class="fa-solid fa-list-check" aria-hidden="true"></i></span>
                    <div>
                        <div class="stat-value" data-count-to="{{ $simulasi['bank_soal'] }}">{{ number_format($simulasi['bank_soal'], 0, ',', '.') }}</div>
                        <div class="stat-label">Soal simulasi CAT</div>
                    </div>
                </div>
                <div class="col-md-4 stat-item d-flex align-items-center gap-3">
                    <span class="icon-tile"><i class="fa-solid fa-certificate" aria-hidden="true"></i></span>
                    <div>
                        <div class="stat-value">Digital</div>
                        <div class="stat-label">Sertifikat kelulusan mandiri</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- =====================================================================
     Tentang
     ===================================================================== --}}
<section class="section" id="tentang" aria-labelledby="tentang-title">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="eyebrow">Tentang Jalur ASN</span>
                <h2 id="tentang-title" class="section-title">Belajar mandiri, terukur, dan bersertifikat</h2>
                <p class="section-lead mb-4">
                    Jalur ASN adalah portal pengembangan kompetensi BPSDM Provinsi Sulawesi Tenggara. Seluruh proses
                    &mdash; pendaftaran, pembelajaran, evaluasi, hingga sertifikat &mdash; dilakukan secara daring.
                </p>
                <ul class="check-list">
                    <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Pelatihan teknis sesuai kebutuhan pengembangan kompetensi ASN.</span></li>
                    <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Materi video dan dokumen yang bisa dipelajari sesuai jadwal Anda.</span></li>
                    <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Kuis di setiap modul dan sertifikat digital setelah progres 100%.</span></li>
                </ul>
                {{-- Video profil tetap bisa diputar lewat tombol ini (modal di bawah). --}}
                <button type="button" class="video-link mt-4" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-id="UxlcBiRu9p8">
                    <span class="video-link-icon" aria-hidden="true"><i class="fa-solid fa-play"></i></span>
                    <span>
                        <span class="d-block fw-bold">Tonton Video Profil Jalur ASN</span>
                        <span class="small text-muted">Kenali alur belajar dalam beberapa menit</span>
                    </span>
                </button>
            </div>
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="100">
                <figure class="leader-card mb-0">
                    <div class="leader-visual">
                        <span class="leader-ring" aria-hidden="true"></span>
                        <span class="leader-dots" aria-hidden="true"></span>
                        <img class="leader-photo"
                             src="{{ asset('image/kepala-bpsdm.webp') }}"
                             srcset="{{ asset('image/kepala-bpsdm-640.webp') }} 379w, {{ asset('image/kepala-bpsdm.webp') }} 711w"
                             sizes="(min-width: 992px) 360px, 60vw"
                             alt="Dr. Dra. Misnawati Lily, M.Si., Kepala BPSDM Provinsi Sulawesi Tenggara"
                             width="711" height="1200" loading="lazy" decoding="async">
                    </div>
                    <figcaption class="leader-plate">
                        <span class="leader-role">Kepala Badan</span>
                        <span class="leader-name">Dr. Dra. Misnawati Lily, M.Si.</span>
                        <span class="leader-org">BPSDM Provinsi Sulawesi Tenggara</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>

{{-- Modal video profil (iframe diisi landing.js saat modal dibuka, dikosongkan saat ditutup) --}}
<div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content video-modal">
            <div class="modal-header border-0">
                <h2 class="modal-title h6 text-white" id="videoModalLabel">Video Profil Jalur ASN</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="ratio ratio-16x9">
                <iframe title="Video profil Jalur ASN" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>

{{-- =====================================================================
     Panduan alur
     ===================================================================== --}}
@php
    $steps = [
        ['icon' => 'fa-user-plus', 'title' => 'Registrasi Mandiri', 'desc' => 'Daftarkan akun memakai NIP dan data identitas ASN yang valid di portal Jalur ASN.'],
        ['icon' => 'fa-id-card', 'title' => 'Verifikasi Profil', 'desc' => 'Unggah Surat Tugas atau bukti status ASN untuk memvalidasi kelayakan pendaftaran.'],
        ['icon' => 'fa-magnifying-glass', 'title' => 'Eksplorasi Katalog', 'desc' => 'Pilih pelatihan teknis yang sesuai dengan kebutuhan pengembangan kompetensi Anda.'],
        ['icon' => 'fa-play-circle', 'title' => 'Pembelajaran Digital', 'desc' => 'Pelajari modul video dan dokumen secara mandiri sesuai jadwal yang tersedia.'],
        ['icon' => 'fa-clipboard-check', 'title' => 'Evaluasi Belajar', 'desc' => 'Selesaikan kuis di setiap modul untuk memastikan penguasaan materi.'],
        ['icon' => 'fa-award', 'title' => 'Sertifikat Digital', 'desc' => 'Unduh sertifikat kelulusan setelah seluruh progres pembelajaran mencapai 100%.'],
    ];
@endphp
<section class="section section-sky" id="alur" aria-labelledby="alur-title">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="eyebrow">Panduan</span>
            <h2 id="alur-title" class="section-title">Alur Belajar di Jalur ASN</h2>
            <p class="section-lead">Enam langkah dari pendaftaran akun sampai sertifikat di tangan.</p>
        </div>

        <div class="row g-4 g-xl-5 align-items-start">
            <div class="col-lg-5 d-none d-lg-block">
                <div class="guide-illustration text-center" data-aos="fade-right">
                    <div class="guide-glow" aria-hidden="true"></div>
                    <img src="{{ asset('image/asn.png') }}" alt="Ilustrasi dua ASN berseragam" class="img-fluid guide-figure" width="1080" height="1080" loading="lazy">
                    <p class="small text-muted mb-3">Seluruh proses dilakukan daring melalui portal Jalur ASN.</p>
                    <a href="{{ route('register') }}" class="btn btn-primary w-100">Mulai Registrasi</a>
                </div>
            </div>
            <div class="col-lg-7">
                {{-- Timeline: garis emas tergambar mengikuti scroll, nomor langkah menyala saat dilewati. --}}
                <div class="timeline">
                <span class="timeline-track" aria-hidden="true"><span class="timeline-progress"></span></span>
                <ol class="timeline-list" aria-label="Langkah belajar">
                    @foreach ($steps as $index => $step)
                        <li class="timeline-item" data-aos="fade-up" data-aos-delay="50">
                            <span class="timeline-dot" aria-hidden="true">{{ $index + 1 }}</span>
                            <div class="timeline-card card-soft">
                                <span class="icon-tile icon-tile-gold"><i class="fa-solid {{ $step['icon'] }}" aria-hidden="true"></i></span>
                                <div>
                                    <h3><span class="visually-hidden">Langkah {{ $index + 1 }}: </span>{{ $step['title'] }}</h3>
                                    <p>{{ $step['desc'] }}</p>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ol>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =====================================================================
     Simulasi uji kompetensi
     ===================================================================== --}}
<section class="section section-navy" id="simulasi" aria-labelledby="simulasi-title">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="badge rounded-pill badge-new mb-3 px-3 py-2"><i class="fa-solid fa-star me-1" aria-hidden="true"></i>Fitur Baru</span>
                <h2 id="simulasi-title" class="section-title">Simulasi Uji Kompetensi Berbasis CAT</h2>
                <p class="mb-4">
                    Ukur kesiapan Anda sebelum mengikuti uji kompetensi. Kerjakan soal pilihan ganda dari bank soal
                    BPSDM Provinsi Sulawesi Tenggara dengan suasana seperti ujian sesungguhnya: soal acak, waktu terbatas,
                    dan skor yang langsung tersedia.
                </p>

                <h3 class="h6 text-uppercase fw-bold mb-3" style="letter-spacing: .08em;">Cara mengikuti</h3>
                <ol class="sim-steps">
                    <li>Masuk ke akun Anda, atau daftar terlebih dahulu.</li>
                    <li>Buka menu Simulasi Ujian pada dasbor peserta.</li>
                    <li>Masukkan token ujian yang dibagikan panitia/admin.</li>
                    <li>Kerjakan soal, lalu lihat skor Anda.</li>
                </ol>

                <div class="d-flex flex-wrap gap-2">
                    @auth
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('admin.simulasi.index') }}" class="btn btn-accent btn-lg">Kelola Simulasi</a>
                        @elseif (auth()->user()->role === 'student')
                            <a href="{{ route('student.simulasi.index') }}" class="btn btn-accent btn-lg">Mulai Simulasi</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn btn-accent btn-lg">Buka Dasbor</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-accent btn-lg">Masuk untuk Memulai</a>
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Daftar Akun</a>
                    @endauth
                </div>
            </div>

            <div class="col-lg-7">
                {{-- Contoh tampilan layar ujian (ilustrasi bergerak; bukan soal sungguhan). --}}
                <figure class="cat-mockup mb-4" data-aos="fade-left" aria-labelledby="cat-mockup-caption">
                    <div class="cat-window" aria-hidden="true">
                        <div class="cat-topbar">
                            <span class="cat-dots"><i></i><i></i><i></i></span>
                            <span class="cat-title">Simulasi CAT &middot; Soal <b data-cat-number>12</b> dari 50</span>
                            <span class="cat-timer"><i class="fa-regular fa-clock"></i> <b data-cat-timer>29:58</b></span>
                        </div>
                        <div class="cat-progress"><span data-cat-progress></span></div>
                        <div class="cat-body">
                            <div class="cat-question">
                                <p class="cat-label">Soal 12</p>
                                <p class="cat-text">Prinsip pengadaan barang/jasa yang mengharuskan semua ketentuan dan informasi pengadaan jelas serta dapat diketahui secara luas oleh penyedia dan masyarakat disebut&hellip;</p>
                                <ul class="cat-options">
                                    <li data-cat-option><span>A</span> Efisien</li>
                                    <li data-cat-option data-correct><span>B</span> Transparan</li>
                                    <li data-cat-option><span>C</span> Akuntabel</li>
                                    <li data-cat-option><span>D</span> Bersaing</li>
                                </ul>
                            </div>
                            <div class="cat-grid">
                                @for ($n = 1; $n <= 20; $n++)
                                    <span @class(['done' => $n < 12, 'current' => $n === 12])>{{ $n }}</span>
                                @endfor
                            </div>
                        </div>
                    </div>
                    <figcaption id="cat-mockup-caption" class="cat-caption">
                        <i class="fa-solid fa-circle-info me-1" aria-hidden="true"></i>Contoh tampilan layar simulasi
                    </figcaption>
                </figure>

                <div class="row g-3">
                    @foreach ([
                        ['icon' => 'fa-database', 'judul' => 'Bank Soal Terkurasi',
                         'teks' => ($simulasi['bank_soal'] > 0 ? number_format($simulasi['bank_soal'], 0, ',', '.') . ' soal pilihan ganda' : 'Soal pilihan ganda') . ' dari BPSDM.'],
                        ['icon' => 'fa-shuffle', 'judul' => 'Soal Acak', 'teks' => 'Berbeda untuk setiap peserta.'],
                        ['icon' => 'fa-stopwatch', 'judul' => 'Waktu Terukur', 'teks' => 'Timer, navigasi nomor, simpan otomatis.'],
                        ['icon' => 'fa-chart-line', 'judul' => 'Skor Langsung', 'teks' => 'Hasil dan riwayat tersedia seketika.'],
                    ] as $index => $fitur)
                        <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="{{ $index * 80 }}">
                            <div class="feature-mini">
                                <i class="fa-solid {{ $fitur['icon'] }}" aria-hidden="true"></i>
                                <h3>{{ $fitur['judul'] }}</h3>
                                <p>{{ $fitur['teks'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =====================================================================
     Kalender & daftar pelatihan
     ===================================================================== --}}
<section class="section section-sky" id="jadwal" aria-labelledby="jadwal-title">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="eyebrow">Jadwal</span>
            <h2 id="jadwal-title" class="section-title">Kalender dan Daftar Pelatihan</h2>
            <p class="section-lead">Pilih tanggal bertanda titik emas untuk melihat pelatihan pada hari itu.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4" data-aos="fade-right">
                <div class="elegant-calencar">
                    <div class="wrap-header">
                        <div class="pre-button" role="button" tabindex="0" aria-label="Bulan sebelumnya"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></div>
                        <div id="header" class="flex-grow-1 text-center">
                            <div class="head-day"></div>
                            <div class="head-month"></div>
                        </div>
                        <div class="next-button" role="button" tabindex="0" aria-label="Bulan berikutnya"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></div>
                    </div>
                    <div class="calendar-wrap">
                        <table id="calendar" class="text-center">
                            <thead>
                                <tr>
                                    <th>Min</th><th>Sen</th><th>Sel</th><th>Rab</th><th>Kam</th><th>Jum</th><th>Sab</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for ($i = 0; $i < 6; $i++)
                                    <tr>
                                        @for ($j = 0; $j < 7; $j++)
                                            <td class="calendar-day" data-date=""></td>
                                        @endfor
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <div class="calendar-legend">
                                <span class="legend-dot" style="background: var(--ja-gold);"></span>Ada pelatihan
                            </div>
                            <button type="button" id="reset" class="btn btn-sm btn-outline-primary calendar-today-btn">Hari ini</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 id="pelatihan-list-title" class="h5 fw-bold mb-0">Pelatihan Terdekat</h3>
                    <a href="{{ route('courses.index') }}" class="small fw-semibold text-decoration-none">
                        Semua pelatihan <i class="fa-solid fa-arrow-right ms-1" aria-hidden="true"></i>
                    </a>
                </div>
                <div id="pelatihan-list" class="row g-3" aria-live="polite">
                    <div class="col-12"><div class="pelatihan-empty">Memuat jadwal pelatihan…</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =====================================================================
     Struktur organisasi
     ===================================================================== --}}
<section class="pt-5 mt-lg-4" id="pimpinan" aria-labelledby="pimpinan-title">
    <div class="container">
        <div class="org-band" data-aos="zoom-in-up">
            <div class="row align-items-center g-4">
                <div class="col-md-auto">
                    <span class="icon-tile" style="width: 4rem; height: 4rem; font-size: 1.6rem;"><i class="fa-solid fa-sitemap" aria-hidden="true"></i></span>
                </div>
                <div class="col-md">
                    <h2 id="pimpinan-title" class="h4 fw-bold mb-1">Struktur Pimpinan &amp; Organisasi BPSDM Sultra</h2>
                    <p class="text-muted mb-0">Bagan susunan organisasi dan profil lengkap jajaran pimpinan tersedia di portal resmi BPSDM Provinsi Sulawesi Tenggara.</p>
                </div>
                <div class="col-md-auto">
                    <a href="https://bpsdmsultra.my.id/struktur-organisasi" target="_blank" rel="noopener" class="btn btn-primary">
                        Lihat Struktur <i class="fa-solid fa-arrow-up-right-from-square ms-1" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =====================================================================
     Artikel (dikelola admin di menu Artikel)
     ===================================================================== --}}
<section class="section" id="artikel" aria-labelledby="artikel-title">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5" data-aos="fade-up">
            <div>
                <span class="eyebrow">Kabar Terbaru</span>
                <h2 id="artikel-title" class="section-title mb-0">Artikel &amp; Berita</h2>
            </div>
            @if ($artikel->isNotEmpty())
                <a href="{{ route('artikel.index') }}" class="btn btn-outline-primary">
                    Lihat Semua Artikel <i class="fa-solid fa-arrow-right ms-1" aria-hidden="true"></i>
                </a>
            @endif
        </div>

        <div class="row g-4">
            @forelse ($artikel as $index => $item)
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    @include('artikel._card', ['article' => $item])
                </div>
            @empty
                {{-- Belum ada artikel dari admin: tampilkan tautan Majalah Insight ASN. --}}
                <div class="col-md-6 col-lg-4" data-aos="fade-up">
                    @include('artikel._card', ['data' => [
                        'href' => 'https://bpsdmsultra.my.id/e-journal',
                        'external' => true,
                        'image' => asset('image/banner_insight_asn.png'),
                        'title' => 'Edisi Perdana: Majalah Insight ASN',
                        'excerpt' => 'Inspirasi, panduan teknologi informasi, dan ragam inovasi layanan digital pemerintahan di Sulawesi Tenggara.',
                        'date' => null,
                    ]])
                </div>
                <div class="col-md-6 col-lg-8" data-aos="fade-up" data-aos-delay="100">
                    <div class="pelatihan-empty h-100 d-flex flex-column align-items-center justify-content-center">
                        <i class="fa-regular fa-newspaper fs-2 mb-2" aria-hidden="true"></i>
                        Artikel dan berita kegiatan BPSDM akan segera hadir di sini.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- =====================================================================
     Ajakan
     ===================================================================== --}}
<section class="pb-5 mb-lg-4" aria-labelledby="cta-title">
    <div class="container">
        <div class="cta-band" data-aos="fade-up">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h2 id="cta-title" class="section-title mb-2">Siap meningkatkan kompetensi Anda?</h2>
                    <p class="mb-0">Daftar dengan NIP Anda, pilih pelatihan, dan mulai belajar hari ini.</p>
                </div>
                <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-accent btn-lg">Daftar Sekarang</a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Masuk</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-accent btn-lg">Buka Dasbor</a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
// Data pelatihan dari controller untuk kalender.
window.pelatihanData = @json($pelatihan ?? []);

(function () {
    const namaBulan = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];

    // Judul & deskripsi pelatihan berasal dari database, jadi wajib di-escape (mencegah XSS).
    function escapeHtml(value) {
        return String(value ?? "").replace(/[&<>"']/g, ch => ({
            "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
        })[ch]);
    }

    function formatTanggal(iso) {
        if (!iso) return "";
        const [y, m, d] = iso.split("-").map(Number);
        return `${d} ${namaBulan[m - 1]} ${y}`;
    }

    function todayIso() {
        const t = new Date();
        return `${t.getFullYear()}-${String(t.getMonth() + 1).padStart(2, "0")}-${String(t.getDate()).padStart(2, "0")}`;
    }

    // Pelatihan bisa berlangsung beberapa hari: tampilkan di setiap tanggal antara mulai dan selesai.
    window.pelatihanOnDate = function (date) {
        return (window.pelatihanData || []).filter(item =>
            item.date === date || (item.end_date && item.date <= date && date <= item.end_date)
        );
    };

    function cardHTML(item) {
        const jam = item.start_time
            ? `${escapeHtml(item.start_time)}${item.end_time ? " - " + escapeHtml(item.end_time) : ""}`
            : "";
        const periode = item.end_date && item.end_date !== item.date
            ? `${formatTanggal(item.date)} &ndash; ${formatTanggal(item.end_date)}`
            : formatTanggal(item.date);

        return `
            <div class="col-md-6 col-xl-4">
                <article class="cardCalendar h-100 d-flex flex-column">
                    <div class="cardCalendar-header">
                        <span class="badge mb-2">${escapeHtml(item.level)}</span>
                        <div>${escapeHtml(item.title)}</div>
                    </div>
                    <div class="cardCalendar-body d-flex flex-column flex-grow-1">
                        <p class="text-muted small mb-3">${escapeHtml(item.description)}</p>
                        <div class="meta small mb-2"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i> ${periode}</div>
                        ${jam ? `<div class="meta small mb-2"><i class="fa-solid fa-clock" aria-hidden="true"></i> ${jam}</div>` : ""}
                        <div class="meta small mb-3"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i> ${escapeHtml(item.duration)}</div>
                        <a href="${escapeHtml(item.url)}" class="btn btn-outline-primary btn-sm w-100 mt-auto">Lihat Detail</a>
                    </div>
                </article>
            </div>`;
    }

    function tampilkan(judul, items, pesanKosong) {
        const container = document.getElementById("pelatihan-list");
        const title = document.getElementById("pelatihan-list-title");
        if (!container) return;
        if (title) title.textContent = judul;

        container.innerHTML = items.length
            ? items.map(cardHTML).join("")
            : `<div class="col-12"><div class="pelatihan-empty"><i class="fa-regular fa-calendar fs-2 mb-2 d-block" aria-hidden="true"></i>${pesanKosong}</div></div>`;

        if (items.length && typeof window.animatePelatihanCards === "function") {
            window.animatePelatihanCards();
        }
    }

    // Dipanggil oleh calendar_function.js saat tanggal diklik.
    window.renderPelatihan = function (date) {
        tampilkan(
            `Pelatihan ${formatTanggal(date)}`,
            window.pelatihanOnDate(date),
            "Tidak ada pelatihan pada tanggal ini. Pilih tanggal yang bertanda titik emas."
        );
    };

    // Tampilan awal: pelatihan terdekat.
    window.renderPelatihanMendatang = function () {
        const today = todayIso();
        const mendatang = (window.pelatihanData || [])
            .filter(item => (item.end_date || item.date) >= today)
            .slice(0, 3);
        tampilkan(
            "Pelatihan Terdekat",
            mendatang,
            "Belum ada jadwal pelatihan terdekat. Pantau terus halaman ini untuk jadwal berikutnya."
        );
    };

    document.addEventListener("DOMContentLoaded", window.renderPelatihanMendatang);
})();
</script>
@endpush
