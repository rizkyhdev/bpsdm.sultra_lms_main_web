<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    protected $model = Article::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judul = rtrim(fake()->sentence(6), '.');

        return [
            'judul' => $judul,
            'slug' => Str::slug($judul).'-'.Str::lower(Str::random(5)),
            'ringkasan' => fake()->sentence(16),
            'isi' => implode("\n\n", fake()->paragraphs(4)),
            'gambar' => null,
            'tautan_eksternal' => null,
            'is_published' => true,
            'published_at' => now()->subDay(),
        ];
    }

    public function draft(): static
    {
        return $this->state(['is_published' => false, 'published_at' => null]);
    }
}
