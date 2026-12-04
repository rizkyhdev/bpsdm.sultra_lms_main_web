<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class SimulationAttempt extends Model
{
    /**
     * Jawaban yang tiba sesaat setelah waktu habis tetap diterima (latensi jaringan).
     */
    public const GRACE_SECONDS = 15;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'simulation_token_id',
        'question_ids',
        'jumlah_soal',
        'durasi_menit',
        'started_at',
        'ends_at',
        'completed_at',
        'skor',
        'skor_awal',
        'soal_perbaikan',
        'jawaban_awal_perbaikan',
        'perbaikan_dimulai_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'question_ids' => 'array',
            'jumlah_soal' => 'integer',
            'durasi_menit' => 'integer',
            'started_at' => 'datetime',
            'ends_at' => 'datetime',
            'completed_at' => 'datetime',
            'skor' => 'integer',
            'skor_awal' => 'integer',
            'soal_perbaikan' => 'array',
            'jawaban_awal_perbaikan' => 'array',
            'perbaikan_dimulai_at' => 'datetime',
        ];
    }

    /**
     * Get the participant.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the token (session) used to start this attempt.
     */
    public function token(): BelongsTo
    {
        return $this->belongsTo(SimulationToken::class, 'simulation_token_id');
    }

    /**
     * Get the answers of this attempt.
     */
    public function answers(): HasMany
    {
        return $this->hasMany(SimulationAnswer::class);
    }

    /**
     * Scope a query to attempts whose time ran out without being finished.
     */
    public function scopeExpired(Builder $query): void
    {
        $query->whereNull('completed_at')->where('ends_at', '<=', now());
    }

    public function isFinished(): bool
    {
        return $this->completed_at !== null;
    }

    public function isExpired(): bool
    {
        return ! $this->isFinished() && now()->gte($this->ends_at);
    }

    public function acceptsAnswers(): bool
    {
        return ! $this->isFinished() && now()->lte($this->ends_at->copy()->addSeconds(self::GRACE_SECONDS));
    }

    public function remainingSeconds(): int
    {
        return max(0, (int) floor(now()->diffInSeconds($this->ends_at, false)));
    }

    /**
     * Nilai skala 0-100 dari sejumlah jawaban benar.
     */
    public static function nilaiDari(int $benar, int $jumlahSoal): int
    {
        return $jumlahSoal > 0 ? (int) round($benar / $jumlahSoal * 100) : 0;
    }

    /**
     * Nilai akhir skala 0-100; null bila simulasi belum selesai.
     */
    public function nilai(): ?int
    {
        return $this->skor === null ? null : self::nilaiDari($this->skor, $this->jumlah_soal);
    }

    /**
     * Peserta pernah mendapat kesempatan kedua pada percobaan ini.
     */
    public function hadSecondAttempt(): bool
    {
        return $this->perbaikan_dimulai_at !== null;
    }

    /**
     * Peserta sedang mengerjakan kesempatan kedua (memperbaiki soal yang salah).
     */
    public function inSecondAttempt(): bool
    {
        return $this->hadSecondAttempt() && ! $this->isFinished();
    }

    /**
     * ID soal yang sedang dikerjakan: semua soal, atau hanya soal yang salah saat kesempatan kedua.
     *
     * @return list<int>
     */
    public function activeQuestionIds(): array
    {
        return array_values($this->inSecondAttempt() ? ($this->soal_perbaikan ?? []) : $this->question_ids);
    }

    /**
     * Jawaban salah yang dipilih peserta sebelum kesempatan kedua.
     */
    public function previousAnswerFor(int $questionId): ?string
    {
        return $this->inSecondAttempt() ? ($this->jawaban_awal_perbaikan[$questionId] ?? null) : null;
    }

    /**
     * Jumlah soal yang sudah dijawab; saat kesempatan kedua, jumlah soal salah yang sudah diganti jawabannya.
     *
     * @param  Collection<int, string>|null  $answers  jawaban per ID soal
     */
    public function answeredCount(?Collection $answers = null): int
    {
        $answers ??= $this->answers()->pluck('jawaban', 'simulation_question_id');

        if (! $this->inSecondAttempt()) {
            return $answers->count();
        }

        return collect($this->activeQuestionIds())
            ->filter(fn (int $id) => $answers->has($id) && $answers->get($id) !== $this->previousAnswerFor($id))
            ->count();
    }

    /**
     * Status yang ditampilkan: Selesai, Kesempatan Kedua, Sedang Mengerjakan, atau Waktu Habis.
     */
    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            $this->isFinished() => 'Selesai',
            $this->isExpired() => 'Waktu Habis',
            $this->inSecondAttempt() => 'Kesempatan Kedua',
            default => 'Sedang Mengerjakan',
        });
    }
}
