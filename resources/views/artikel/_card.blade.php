{{--
    Kartu artikel. Terima $article (model Article) atau $data (array) untuk artikel bawaan:
    ['href', 'external', 'image', 'title', 'excerpt', 'date']
--}}
@php
    $data = isset($article) ? [
        'href' => $article->readUrl(),
        'external' => (bool) $article->tautan_eksternal,
        'image' => $article->imageUrl(),
        'title' => $article->judul,
        'excerpt' => $article->excerpt(),
        'date' => $article->published_at?->locale('id')->translatedFormat('d F Y'),
    ] : $data;
@endphp
<article class="card-soft article-card position-relative">
    <div class="article-thumb">
        @if ($data['image'])
            <img src="{{ $data['image'] }}" alt="" loading="lazy">
        @else
            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                <i class="fa-regular fa-image fs-1" aria-hidden="true"></i>
            </div>
        @endif
    </div>
    <div class="card-body">
        @if ($data['date'])
            <span class="article-date"><i class="fa-regular fa-calendar me-1" aria-hidden="true"></i>{{ $data['date'] }}</span>
        @endif
        <h3>{{ $data['title'] }}</h3>
        <p>{{ $data['excerpt'] }}</p>
        <a href="{{ $data['href'] }}" class="read-more stretched-link"
           @if ($data['external']) target="_blank" rel="noopener" @endif>
            Baca Selengkapnya
            <i class="fa-solid {{ $data['external'] ? 'fa-arrow-up-right-from-square' : 'fa-arrow-right' }} ms-1" aria-hidden="true"></i>
        </a>
    </div>
</article>
