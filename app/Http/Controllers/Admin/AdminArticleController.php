<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Kelola artikel/berita yang tampil di landing page.
 */
class AdminArticleController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));
        $status = (string) $request->query('status');

        $articles = Article::query()
            ->with('author:id,name')
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w->whereLike('judul', "%{$search}%")->orWhereLike('ringkasan', "%{$search}%")))
            ->when($status === 'terbit', fn ($q) => $q->published())
            ->when($status === 'draf', fn ($q) => $q->where('is_published', false))
            ->latest('published_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Article::count(),
            'terbit' => Article::published()->count(),
            'draf' => Article::where('is_published', false)->count(),
        ];

        return view('admin.artikel.index', compact('articles', 'stats', 'search', 'status'));
    }

    public function create()
    {
        return view('admin.artikel.create', [
            'article' => new Article(['is_published' => true, 'published_at' => now()]),
        ]);
    }

    public function store(ArticleRequest $request)
    {
        $data = $this->articleData($request);
        $data['user_id'] = $request->user()->id;
        $data['slug'] = Article::uniqueSlug($data['judul']);
        $data['gambar'] = $request->file('gambar')->store(Article::IMAGE_DIRECTORY, 'public');

        Article::create($data);

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil disimpan.');
    }

    public function edit(Article $article)
    {
        return view('admin.artikel.edit', compact('article'));
    }

    public function update(ArticleRequest $request, Article $article)
    {
        $data = $this->articleData($request);

        if ($request->hasFile('gambar')) {
            $this->deleteImage($article);
            $data['gambar'] = $request->file('gambar')->store(Article::IMAGE_DIRECTORY, 'public');
        }

        // Slug sengaja tidak diubah saat judul diedit, agar tautan yang sudah dibagikan tetap berfungsi.
        $article->update($data);

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        $this->deleteImage($article);
        $article->delete();

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * Data artikel dari formulir (tanpa file gambar).
     *
     * @return array<string, mixed>
     */
    private function articleData(ArticleRequest $request): array
    {
        $data = $request->safe()->only(['judul', 'ringkasan', 'isi', 'tautan_eksternal', 'is_published']);

        // Artikel yang diterbitkan tanpa tanggal terbit dianggap terbit sekarang.
        $data['published_at'] = $request->validated('published_at')
            ?? ($data['is_published'] ? now() : null);

        return $data;
    }

    private function deleteImage(Article $article): void
    {
        if ($article->gambar && Storage::disk('public')->exists($article->gambar)) {
            Storage::disk('public')->delete($article->gambar);
        }
    }
}
