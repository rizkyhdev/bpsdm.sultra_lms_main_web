<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Halaman artikel publik.
 */
class ArticleController extends Controller
{
    public function index()
    {
        return view('artikel.index', [
            'articles' => Article::published()->latest('published_at')->latest('id')->paginate(9),
        ]);
    }

    public function show(Article $article)
    {
        abort_unless($article->isPublished(), 404);

        return view('artikel.show', [
            'article' => $article->load('author:id,name'),
            'lainnya' => Article::published()->whereKeyNot($article->id)->latest('published_at')->take(3)->get(),
        ]);
    }

    /**
     * Gambar sampul dilayani dari disk "public" lewat rute ini, sehingga tetap tampil
     * walaupun server belum menjalankan `php artisan storage:link`.
     */
    public function image(Article $article): StreamedResponse
    {
        abort_unless($article->gambar && Storage::disk('public')->exists($article->gambar), 404);

        // Gambar artikel yang belum terbit hanya boleh dilihat admin (untuk pratinjau di dasbor).
        abort_unless($article->isPublished() || auth()->user()?->role === 'admin', 404);

        return Storage::disk('public')->response($article->gambar, null, [
            'Cache-Control' => 'public, max-age=604800',
        ]);
    }
}
