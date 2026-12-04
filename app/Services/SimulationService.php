<?php

namespace App\Services;

use App\Models\SimulationAnswer;
use App\Models\SimulationAttempt;
use App\Models\SimulationQuestion;
use App\Models\SimulationToken;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Logika Simulasi Uji Kompetensi (CAT): token sesi, percobaan, jawaban, dan penilaian.
 *
 * Waktu pengerjaan dicatat di server (ends_at), sehingga tidak bisa dimanipulasi dari
 * browser dan tetap berjalan meskipun peserta menutup halaman.
 */
class SimulationService
{
    /**
     * Buat token sesi baru dan nonaktifkan token sebelumnya (hanya satu token aktif).
     */
    public function generateToken(string $sesi, int $jumlahSoal, int $durasiMenit): SimulationToken
    {
        return DB::transaction(function () use ($sesi, $jumlahSoal, $durasiMenit) {
            SimulationToken::active()->update(['is_active' => false]);

            return SimulationToken::create([
                'kode' => $this->uniqueTokenCode(),
                'sesi' => $sesi,
                'jumlah_soal' => $jumlahSoal,
                'durasi_menit' => $durasiMenit,
                'is_active' => true,
            ]);
        });
    }

    /**
     * Percobaan peserta yang masih berjalan; percobaan yang waktunya habis diselesaikan dulu.
     */
    public function ongoingAttemptFor(User $user): ?SimulationAttempt
    {
        $attempt = $user->simulationAttempts()->whereNull('completed_at')->latest('id')->first();

        if ($attempt?->isExpired()) {
            $this->finish($attempt);

            return null;
        }

        return $attempt;
    }

    /**
     * Mulai percobaan baru dengan soal acak dari bank soal, sesuai jumlah soal dan batas waktu token.
     */
    public function start(User $user, SimulationToken $token): SimulationAttempt
    {
        $questionIds = SimulationQuestion::inRandomOrder()
            ->limit($token->jumlah_soal)
            ->pluck('id')
            ->all();

        $durasi = $token->durasi_menit;
        $now = now();

        return $user->simulationAttempts()->create([
            'simulation_token_id' => $token->id,
            'question_ids' => $questionIds,
            'jumlah_soal' => count($questionIds),
            'durasi_menit' => $durasi,
            'started_at' => $now,
            'ends_at' => $now->copy()->addMinutes($durasi),
        ]);
    }

    /**
     * Simpan (atau ganti) jawaban peserta untuk satu soal.
     */
    public function saveAnswer(SimulationAttempt $attempt, SimulationQuestion $question, string $jawaban): void
    {
        // Upsert atomik: aman dari klik ganda / permintaan yang tiba bersamaan.
        SimulationAnswer::upsert([[
            'simulation_attempt_id' => $attempt->id,
            'simulation_question_id' => $question->id,
            'jawaban' => $jawaban,
            'is_correct' => $jawaban === $question->kunci_jawaban,
        ]], ['simulation_attempt_id', 'simulation_question_id'], ['jawaban', 'is_correct', 'updated_at']);
    }

    /**
     * Selesaikan percobaan dan hitung skor (1 soal benar = 1 poin). Aman dipanggil berulang kali.
     */
    public function finish(SimulationAttempt $attempt): SimulationAttempt
    {
        return DB::transaction(function () use ($attempt) {
            $attempt = SimulationAttempt::whereKey($attempt->id)->lockForUpdate()->firstOrFail();

            if ($attempt->isFinished()) {
                return $attempt;
            }

            $attempt->update([
                'skor' => $attempt->answers()->where('is_correct', true)->count(),
                // Percobaan yang diselesaikan setelah waktu habis tercatat selesai tepat saat waktu habis.
                'completed_at' => now()->min($attempt->ends_at),
            ]);

            return $attempt;
        });
    }

    /**
     * Dipanggil saat peserta menekan "Selesai".
     *
     * Bila jumlah jawaban benar peserta berada dalam rentang kesempatan kedua (lihat
     * rentangKesempatanKedua()) dan masih ada sisa waktu, percobaan TIDAK diselesaikan: peserta
     * diberi satu kali kesempatan mengerjakan ulang semua soal yang salah atau belum dijawab,
     * dengan sisa waktu yang sama. Selain itu, percobaan langsung diselesaikan dan dinilai.
     *
     * @param  bool  $otomatis  true bila dikirim otomatis karena waktu habis di browser
     */
    public function finishOrStartSecondAttempt(SimulationAttempt $attempt, bool $otomatis = false): SimulationAttempt
    {
        return DB::transaction(function () use ($attempt, $otomatis) {
            $attempt = SimulationAttempt::whereKey($attempt->id)->lockForUpdate()->firstOrFail();

            if ($attempt->isFinished()) {
                return $attempt;
            }

            if (! $otomatis && $this->startSecondAttemptIfEligible($attempt)) {
                return $attempt;
            }

            return $this->finish($attempt);
        });
    }

    /**
     * Mulai kesempatan kedua bila syaratnya terpenuhi. Mengembalikan true bila dimulai.
     */
    private function startSecondAttemptIfEligible(SimulationAttempt $attempt): bool
    {
        $config = config('simulasi.kesempatan_kedua');

        // Hanya sekali per percobaan, dan hanya bila waktu masih tersisa.
        if (! ($config['aktif'] ?? false) || $attempt->hadSecondAttempt() || $attempt->remainingSeconds() <= 0) {
            return false;
        }

        $benar = $attempt->answers()->where('is_correct', true)->count();
        [$minBenar, $maxBenar] = $this->rentangKesempatanKedua($attempt->jumlah_soal);

        if ($benar < $minBenar || $benar > $maxBenar) {
            return false;
        }

        // Semua soal yang dijawab salah ATAU belum dijawab, sesuai urutan soal peserta.
        $jawaban = $attempt->answers()->get(['simulation_question_id', 'jawaban', 'is_correct'])->keyBy('simulation_question_id');
        $soalPerbaikan = collect($attempt->question_ids)
            ->map(fn ($id) => (int) $id)
            ->reject(fn ($id) => $jawaban->get($id)?->is_correct === true)
            ->values();
        // Jawaban salah sebelumnya (soal yang belum dijawab tidak punya jawaban awal).
        $jawabanAwal = $soalPerbaikan
            ->filter(fn ($id) => $jawaban->has($id))
            ->mapWithKeys(fn ($id) => [$id => $jawaban->get($id)->jawaban]);

        if ($soalPerbaikan->isEmpty()) {
            return false;
        }

        $attempt->update([
            'skor_awal' => $benar,
            'soal_perbaikan' => $soalPerbaikan->all(),
            // Disimpan sebagai objek JSON {"<id soal>": "<huruf>"} (kosong bila semua soal belum dijawab).
            'jawaban_awal_perbaikan' => (object) $jawabanAwal->all(),
            'perbaikan_dimulai_at' => now(),
        ]);

        return true;
    }

    /**
     * Rentang jumlah jawaban benar yang mendapat kesempatan kedua, disesuaikan dengan jumlah soal.
     *
     * Rentang di config (bawaan 45-64) berlaku untuk 100 soal, yaitu benar minimal 45% dan
     * kurang dari 65% soal. Untuk jumlah soal lain rentangnya diskalakan, contoh:
     * 100 soal = 45-64 benar, 70 soal = 32-45 benar, 50 soal = 23-32 benar, 150 soal = 68-97 benar.
     *
     * @return array{0: int, 1: int} [minimal benar, maksimal benar]
     */
    public function rentangKesempatanKedua(int $jumlahSoal): array
    {
        $min = (int) config('simulasi.kesempatan_kedua.nilai_min');
        $max = (int) config('simulasi.kesempatan_kedua.nilai_max');

        // Pembulatan ke atas dengan bilangan bulat agar tidak terpengaruh galat pecahan.
        $ceilPersen = fn (int $persen) => intdiv($persen * $jumlahSoal + 99, 100);

        return [$ceilPersen($min), $ceilPersen($max + 1) - 1];
    }

    /**
     * Selesaikan semua percobaan yang waktunya sudah habis tetapi belum diselesaikan peserta.
     */
    public function finishExpired(): void
    {
        SimulationAttempt::expired()->lazyById()->each(fn (SimulationAttempt $attempt) => $this->finish($attempt));
    }

    private function uniqueTokenCode(): string
    {
        do {
            $kode = strtoupper(bin2hex(random_bytes(3)));
        } while (SimulationToken::where('kode', $kode)->exists());

        return $kode;
    }
}
