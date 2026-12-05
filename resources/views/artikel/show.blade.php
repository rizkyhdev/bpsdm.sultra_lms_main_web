@extends('layouts.landing')

@section('title', $article->judul.' - Jalur ASN BPSDM Sultra')
@section('description', $article->excerpt(155))
@section('og_type', 'article')
@if ($article->imageUrl())
    @section('og_image', $article->imageUrl())
@endif

@section('content')
<section class="article-hero">
    <div class="container" style="max-width: 860px;">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-3">
                <li class="breadcrumb-item"><a href="{{ route('welcome') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('artikel.index') }}">Artikel</a></li>
                <li class="breadcrumb-item active text-truncate" aria-current="page" style="max-width: 18rem;">{{ $article->judul }}</li>
            </ol>
        </nav>
        <h1 class="section-title">{{ $article->judul }}</h1>
        <div class="d-flex flex-wrap gap-3 small text-muted">
            <span><i class="fa-regular fa-calendar me-1" aria-hidden="true"></i>{{ $article->published_at->locale('id')->translatedFormat('l, d F Y') }}</span>
            @if ($article->author)
                <span><i class="fa-regular fa-user me-1" aria-hidden="true"></i>{{ $article->author->name }}</span>
            @endif
        </div>
    </div>
</section>

<article class="section pt-4">
    <div class="container" style="max-width: 860px;">
        @if ($article->imageUrl())
            <figure class="article-cover mb-5" data-aos="fade-up">
                <img src="{{ $article->imageUrl() }}" alt="{{ $article->judul }}">
            </figure>
        @endif

        @if ($article->ringkasan)
            <p class="lead fw-semibold mb-4">{{ $article->ringkasan }}</p>
        @endif

        <div class="article-body">
            {{-- Isi berupa teks biasa: paragraf dipisah baris kosong (di-escape, aman dari HTML/skrip). --}}
            @foreach (preg_split('/\R{2,}/', trim($article->isi)) as $paragraf)
                <p>{!! nl2br(e($paragraf)) !!}</p>
            @endforeach
        </div>

        @if ($article->tautan_eksternal)
            <a href="{{ $article->tautan_eksternal }}" target="_blank" rel="noopener" class="btn btn-primary mt-2">
                Buka Tautan <i class="fa-solid fa-arrow-up-right-from-square ms-1" aria-hidden="true"></i>
            </a>
        @endif

        <hr class="my-5">
        <a href="{{ route('artikel.index') }}" class="fw-semibold text-decoration-none">
            <i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Kembali ke daftar artikel
        </a>
    </div>
</article>

@if ($lainnya->isNotEmpty())
    <section class="section section-sky">
        <div class="container">
            <h2 class="section-title h3 mb-4">Artikel Lainnya</h2>
            <div class="row g-4">
                @foreach ($lainnya as $item)
                    <div class="col-md-6 col-lg-4">
                        @include('artikel._card', ['article' => $item])
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
