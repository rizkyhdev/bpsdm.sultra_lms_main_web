<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    /**
     * Folder penyimpanan gambar sampul pada disk "public".
     */
    public const IMAGE_DIRECTORY = 'artikel';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'judul',
        'slug',
        'ringkasan',
        'isi',
        'gambar',
        'tautan_eksternal',
        'is_published',
        'published_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Penulis artikel.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Artikel yang sudah terbit dan boleh dilihat publik.
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function isPublished(): bool
    {
        return $this->is_published && $this->published_at !== null && $this->published_at->lte(now());
    }

    /**
     * Status yang ditampilkan di admin: Terbit, Terjadwal, atau Draf.
     */
    public function statusLabel(): string
    {
        return match (true) {
            ! $this->is_published => 'Draf',
            $this->published_at?->isFuture() => 'Terjadwal',
            default => 'Terbit',
        };
    }

    /**
     * Ringkasan untuk kartu artikel: ringkasan yang diisi admin, atau potongan isi.
     */
    public function excerpt(int $limit = 140): string
    {
        return Str::limit($this->ringkasan ?: Str::squish($this->isi), $limit);
    }

    /**
     * URL gambar sampul (dilayani lewat rute sendiri, sehingga tidak bergantung pada storage:link).
     */
    public function imageUrl(): ?string
    {
        return $this->gambar
            ? route('artikel.gambar', ['article' => $this, 'v' => $this->updated_at?->timestamp])
            : null;
    }

    /**
     * Tujuan tombol "Baca Selengkapnya": tautan eksternal bila ada, atau halaman detail artikel.
     */
    public function readUrl(): string
    {
        return $this->tautan_eksternal ?: route('artikel.show', $this);
    }

    /**
     * Slug unik dari judul, mis. "rapat-koordinasi", "rapat-koordinasi-2".
     */
    public static function uniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul) ?: 'artikel';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    /**
     * Rute publik memakai slug: /artikel/{slug}.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
