@extends('layouts.landing')

@section('title', 'Artikel & Berita - Jalur ASN BPSDM Sultra')
@section('description', 'Artikel dan berita kegiatan pengembangan kompetensi ASN dari BPSDM Provinsi Sulawesi Tenggara.')

@section('content')
<section class="article-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-3">
                <li class="breadcrumb-item"><a href="{{ route('welcome') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Artikel</li>
            </ol>
        </nav>
        <span class="eyebrow">Kabar Terbaru</span>
        <h1 class="section-title mb-2">Artikel &amp; Berita</h1>
        <p class="section-lead mb-0">Kegiatan, informasi pelatihan, dan kabar pengembangan kompetensi ASN di Sulawesi Tenggara.</p>
    </div>
</section>

<section class="section pt-5">
    <div class="container">
        <div class="row g-4">
            @forelse ($articles as $index => $article)
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($index % 3) * 100 }}">
                    @include('artikel._card', ['article' => $article])
                </div>
            @empty
                <div class="col-12">
                    <div class="pelatihan-empty">
                        <i class="fa-regular fa-newspaper fs-2 mb-2 d-block" aria-hidden="true"></i>
                        Belum ada artikel yang diterbitkan.
                    </div>
                </div>
            @endforelse
        </div>

        @if ($articles->hasPages())
            <div class="d-flex justify-content-center mt-5">{{ $articles->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</section>
@endsection
