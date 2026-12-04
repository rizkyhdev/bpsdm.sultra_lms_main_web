<?php

namespace Tests\Feature;

use App\Models\SimulationAttempt;
use App\Models\SimulationQuestion;
use App\Models\SimulationToken;
use App\Models\User;
use App\Services\SimulationService;
use Database\Seeders\SimulationQuestionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SimulationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'is_validated' => true]);
    }

    private function student(): User
    {
        return User::factory()->create([
            'role' => 'student',
            'is_validated' => true,
            'nip' => fake()->unique()->numerify('19##############'),
            'unit_kerja' => 'BPSDM Provinsi Sulawesi Tenggara',
        ]);
    }

    private function startAttempt(User $student, int $bankSize = 3, int $jumlahSoal = 70, int $durasiMenit = 90): SimulationAttempt
    {
        SimulationQuestion::factory()->count($bankSize)->create();
        $token = app(SimulationService::class)->generateToken('Sesi Uji', $jumlahSoal, $durasiMenit);

        $this->actingAs($student)
            ->post(route('student.simulasi.start'), ['token' => strtolower($token->kode)])
            ->assertRedirect();

        return $student->simulationAttempts()->latest('id')->firstOrFail();
    }

    private function answer(SimulationAttempt $attempt, SimulationQuestion $question, string $jawaban)
    {
        return $this->postJson(route('student.simulasi.answer', $attempt), [
            'question_id' => $question->id,
            'jawaban' => $jawaban,
        ]);
    }

    private function wrongOption(SimulationQuestion $question): string
    {
        return collect(SimulationQuestion::OPTIONS)->first(fn ($option) => $option !== $question->kunci_jawaban);
    }

    public function test_admin_can_manage_the_question_bank(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.simulasi.soal.index'))
            ->assertOk()
            ->assertSee('Belum ada soal di bank soal.');

        $data = [
            'pertanyaan' => 'Apa kepanjangan PBJP?',
            'pilihan_a' => 'Pengelolaan Belanja Jasa Pemerintah',
            'pilihan_b' => 'Pengadaan Barang/Jasa Pemerintah',
            'pilihan_c' => 'Peraturan Barang/Jasa Pemerintah',
            'pilihan_d' => 'Pelaksanaan Belanja Jasa Pemerintah',
            'kunci_jawaban' => 'b',
        ];

        $this->post(route('admin.simulasi.soal.store'), $data)->assertRedirect(route('admin.simulasi.soal.index'));
        $question = SimulationQuestion::sole();
        $this->assertSame('B', $question->kunci_jawaban);

        $this->get(route('admin.simulasi.soal.index', ['search' => 'KEPANJANGAN']))->assertSee('Apa kepanjangan PBJP?');
        $this->get(route('admin.simulasi.soal.index', ['search' => 'tidak-ada']))->assertDontSee('Apa kepanjangan PBJP?');
        $this->get(route('admin.simulasi.soal.edit', $question))->assertOk()->assertSee('Apa kepanjangan PBJP?');

        $this->put(route('admin.simulasi.soal.update', $question), ['kunci_jawaban' => 'C'] + $data)
            ->assertRedirect(route('admin.simulasi.soal.index'));
        $this->assertSame('C', $question->fresh()->kunci_jawaban);

        $this->delete(route('admin.simulasi.soal.destroy', $question))->assertSessionHas('success');
        $this->assertModelMissing($question);
    }

    public function test_question_requires_all_fields_and_a_valid_key(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.simulasi.soal.store'), ['kunci_jawaban' => 'E'])
            ->assertSessionHasErrors(['pertanyaan', 'pilihan_a', 'pilihan_b', 'pilihan_c', 'pilihan_d', 'kunci_jawaban']);

        $this->assertSame(0, SimulationQuestion::count());
    }

    public function test_question_used_in_a_simulation_cannot_be_deleted(): void
    {
        $attempt = $this->startAttempt($this->student(), 2);
        $question = SimulationQuestion::findOrFail($attempt->question_ids[0]);

        // Belum dijawab, tetapi menjadi bagian dari simulasi yang sedang berjalan.
        $this->actingAs($this->admin())
            ->delete(route('admin.simulasi.soal.destroy', $question))
            ->assertSessionHas('error');

        $this->assertModelExists($question);
    }

    public function test_generating_a_token_deactivates_the_previous_one(): void
    {
        SimulationQuestion::factory()->count(3)->create();
        $settings = ['jumlah_soal' => 3, 'durasi_menit' => 90];

        $this->actingAs($this->admin());
        $this->post(route('admin.simulasi.token.store'), ['sesi' => 'Sesi 1'] + $settings)->assertRedirect(route('admin.simulasi.index'));
        $this->post(route('admin.simulasi.token.store'), ['sesi' => 'Sesi 2'] + $settings);

        $active = SimulationToken::active()->sole();
        $this->assertSame('Sesi 2', $active->sesi);
        $this->assertMatchesRegularExpression('/^[0-9A-F]{6}$/', $active->kode);
        $this->assertSame(2, SimulationToken::count());

        $this->get(route('admin.simulasi.index'))->assertOk()->assertSee($active->kode);
    }

    public function test_admin_sets_question_count_and_time_limit_per_token(): void
    {
        SimulationQuestion::factory()->count(5)->create();
        $admin = $this->admin();
        $student = $this->student();

        $this->actingAs($admin)
            ->post(route('admin.simulasi.token.store'), ['sesi' => 'Sesi Singkat', 'jumlah_soal' => 2, 'durasi_menit' => 15])
            ->assertRedirect(route('admin.simulasi.index'));

        $token = SimulationToken::active()->sole();
        $this->assertSame(2, $token->jumlah_soal);
        $this->assertSame(15, $token->durasi_menit);
        $this->get(route('admin.simulasi.index'))->assertSee('mendapat 2 soal acak dari bank soal');

        $this->actingAs($student)
            ->get(route('student.simulasi.index'))
            ->assertSee('2 Soal Acak')
            ->assertSee('15 Menit');

        $this->post(route('student.simulasi.start'), ['token' => $token->kode]);
        $attempt = $student->simulationAttempts()->sole();
        $this->assertSame(2, $attempt->jumlah_soal);
        $this->assertCount(2, $attempt->question_ids);
        $this->assertSame(15, $attempt->durasi_menit);
        $this->assertTrue($attempt->ends_at->equalTo($attempt->started_at->copy()->addMinutes(15)));

        // Token baru dengan ketentuan lain tidak mengubah simulasi yang sedang berjalan.
        $this->actingAs($admin)
            ->post(route('admin.simulasi.token.store'), ['sesi' => 'Sesi Panjang', 'jumlah_soal' => 5, 'durasi_menit' => 120]);

        $attempt->refresh();
        $this->assertSame(2, $attempt->jumlah_soal);
        $this->assertSame(15, $attempt->durasi_menit);
    }

    public function test_token_settings_must_fit_the_question_bank_and_time_limit(): void
    {
        SimulationQuestion::factory()->count(3)->create();
        $this->actingAs($this->admin());
        $store = fn (array $data) => $this->post(route('admin.simulasi.token.store'), ['sesi' => 'Sesi'] + $data);

        $store([])->assertSessionHasErrors(['jumlah_soal', 'durasi_menit']);
        $store(['jumlah_soal' => 4, 'durasi_menit' => 90])->assertSessionHasErrors('jumlah_soal');
        $store(['jumlah_soal' => 0, 'durasi_menit' => 0])->assertSessionHasErrors(['jumlah_soal', 'durasi_menit']);
        $store(['jumlah_soal' => 'abc', 'durasi_menit' => SimulationToken::MAX_DURASI_MENIT + 1])
            ->assertSessionHasErrors(['jumlah_soal', 'durasi_menit']);

        $this->assertSame(0, SimulationToken::count());
    }

    public function test_live_score_lists_participants_of_the_active_session(): void
    {
        $student = $this->student();
        $attempt = $this->startAttempt($student, 2);
        $question = SimulationQuestion::findOrFail($attempt->question_ids[0]);
        $this->answer($attempt, $question, $question->kunci_jawaban)->assertOk();

        $this->actingAs($this->admin())
            ->getJson(route('admin.simulasi.live'))
            ->assertOk()
            ->assertJsonPath('sesi', 'Sesi Uji')
            ->assertJsonPath('peserta.0.nama', $student->name)
            ->assertJsonPath('peserta.0.nip', $student->nip)
            ->assertJsonPath('peserta.0.terjawab', 1)
            ->assertJsonPath('peserta.0.benar', 1)
            ->assertJsonPath('peserta.0.status', 'Sedang Mengerjakan');

        $this->get(route('admin.simulasi.index', ['status' => 'berlangsung']))->assertOk()->assertSee($student->name);
        $this->get(route('admin.simulasi.index', ['status' => 'selesai']))->assertOk()->assertDontSee($student->name);
    }

    public function test_students_cannot_open_admin_pages(): void
    {
        $this->actingAs($this->student());

        $this->get(route('admin.simulasi.index'))->assertForbidden();
        $this->get(route('admin.simulasi.soal.index'))->assertForbidden();
        $this->post(route('admin.simulasi.token.store'), ['sesi' => 'X'])->assertForbidden();
    }

    public function test_admins_cannot_open_student_simulation_pages(): void
    {
        $this->actingAs($this->admin())->get(route('student.simulasi.index'))->assertForbidden();
    }

    public function test_invalid_or_inactive_token_is_rejected(): void
    {
        SimulationQuestion::factory()->create();
        $service = app(SimulationService::class);
        $old = $service->generateToken('Sesi Lama', 1, 90);
        $service->generateToken('Sesi Baru', 1, 90);

        $this->actingAs($this->student());
        $this->post(route('student.simulasi.start'), ['token' => 'XXXXXX'])->assertSessionHasErrors('token');
        $this->post(route('student.simulasi.start'), ['token' => $old->kode])->assertSessionHasErrors('token');

        $this->assertSame(0, SimulationAttempt::count());
    }

    public function test_student_takes_a_simulation_and_is_scored(): void
    {
        $student = $this->student();

        $this->actingAs($student)->get(route('student.simulasi.index'))->assertOk()->assertSee($student->nip);

        $attempt = $this->startAttempt($student, 5, 3);
        $this->assertSame(3, $attempt->jumlah_soal);
        $this->assertCount(3, array_unique($attempt->question_ids));

        $this->get(route('student.simulasi.exam', $attempt))->assertOk()->assertSee('Soal 1 dari 3');
        $this->get(route('student.simulasi.exam', [$attempt, 3]))->assertOk()->assertSee('Soal 3 dari 3');
        $this->get(route('student.simulasi.exam', [$attempt, 9]))->assertRedirect(route('student.simulasi.exam', $attempt));

        [$first, $second] = SimulationQuestion::findMany(array_slice($attempt->question_ids, 0, 2))->all();
        $this->answer($attempt, $first, $first->kunci_jawaban)->assertOk()->assertJson(['terjawab' => 1]);
        $this->answer($attempt, $second, $second->kunci_jawaban)->assertJson(['terjawab' => 2]);
        // Mengganti jawaban menimpa jawaban sebelumnya.
        $this->answer($attempt, $second, $this->wrongOption($second))->assertJson(['terjawab' => 2]);

        $this->post(route('student.simulasi.finish', $attempt))->assertRedirect(route('student.simulasi.result', $attempt));

        $attempt->refresh();
        $this->assertSame(1, $attempt->skor);
        $this->assertNotNull($attempt->completed_at);

        $this->get(route('student.simulasi.result', $attempt))->assertOk()->assertSee('Hasil Simulasi');
        $this->get(route('student.simulasi.index'))->assertSee('Sesi Uji');

        // Setelah selesai, jawaban tidak dapat diubah lagi.
        $this->answer($attempt, $first, $this->wrongOption($first))->assertStatus(409);
        $this->get(route('student.simulasi.exam', $attempt))->assertRedirect(route('student.simulasi.result', $attempt));
        $this->assertSame(1, $attempt->fresh()->skor);
    }

    public function test_answer_must_belong_to_the_attempt_and_be_a_valid_option(): void
    {
        $attempt = $this->startAttempt($this->student(), 1);
        $question = SimulationQuestion::findOrFail($attempt->question_ids[0]);
        $other = SimulationQuestion::factory()->create();

        $this->answer($attempt, $other, 'A')->assertUnprocessable()->assertJsonValidationErrors('question_id');
        $this->answer($attempt, $question, 'E')->assertUnprocessable()->assertJsonValidationErrors('jawaban');
    }

    public function test_student_cannot_access_another_students_attempt(): void
    {
        $attempt = $this->startAttempt($this->student(), 1);
        $question = SimulationQuestion::findOrFail($attempt->question_ids[0]);

        $this->actingAs($this->student());
        $this->get(route('student.simulasi.exam', $attempt))->assertForbidden();
        $this->answer($attempt, $question, 'A')->assertForbidden();
        $this->post(route('student.simulasi.finish', $attempt))->assertForbidden();
        $this->get(route('student.simulasi.result', $attempt))->assertForbidden();
    }

    public function test_starting_again_resumes_the_ongoing_attempt(): void
    {
        $student = $this->student();
        $attempt = $this->startAttempt($student, 2);

        $this->post(route('student.simulasi.start'), ['token' => SimulationToken::active()->sole()->kode])
            ->assertRedirect(route('student.simulasi.exam', $attempt));

        $this->assertSame(1, SimulationAttempt::count());
    }

    public function test_attempt_is_finished_automatically_when_time_runs_out(): void
    {
        $attempt = $this->startAttempt($this->student(), 2);
        $question = SimulationQuestion::findOrFail($attempt->question_ids[0]);
        $this->answer($attempt, $question, $question->kunci_jawaban)->assertOk();

        $this->travel($attempt->durasi_menit + 1)->minutes();

        $this->answer($attempt, $question, $this->wrongOption($question))->assertStatus(409);
        $this->get(route('student.simulasi.exam', $attempt))->assertRedirect(route('student.simulasi.result', $attempt));

        $attempt->refresh();
        $this->assertSame(1, $attempt->skor);
        $this->assertTrue($attempt->completed_at->equalTo($attempt->ends_at));
    }

    /**
     * Jawab $benar soal pertama dengan benar dan $salah soal berikutnya dengan salah; sisanya kosong.
     *
     * @return array{0: \Illuminate\Support\Collection<int, SimulationQuestion>, 1: list<int>}
     */
    private function answerPattern(SimulationAttempt $attempt, int $benar, int $salah): array
    {
        $questions = SimulationQuestion::findMany($attempt->question_ids)->keyBy('id');
        $ids = $attempt->question_ids;

        foreach (array_slice($ids, 0, $benar) as $id) {
            $this->answer($attempt, $questions[$id], $questions[$id]->kunci_jawaban)->assertOk();
        }
        foreach (array_slice($ids, $benar, $salah) as $id) {
            $this->answer($attempt, $questions[$id], $this->wrongOption($questions[$id]))->assertOk();
        }

        return [$questions, $ids];
    }

    public function test_score_in_range_gets_one_second_attempt_on_wrong_and_unanswered_questions(): void
    {
        $attempt = $this->startAttempt($this->student(), 20, 20);
        // 10 benar dari 20 soal (rentang 20 soal: 9-12 benar); 5 salah; 5 tidak dijawab.
        [$questions, $ids] = $this->answerPattern($attempt, 10, 5);
        $salah = array_slice($ids, 10, 5);
        $kosong = array_slice($ids, 15, 5);

        $this->post(route('student.simulasi.finish', $attempt))
            ->assertRedirect(route('student.simulasi.exam', $attempt))
            ->assertSessionHas('success');

        $attempt->refresh();
        $this->assertNull($attempt->completed_at);
        $this->assertSame(10, $attempt->skor_awal);
        // Soal yang salah dan yang belum dijawab, sesuai urutan soal.
        $this->assertSame([...$salah, ...$kosong], $attempt->soal_perbaikan);
        $this->assertSame('Kesempatan Kedua', $attempt->status_label);

        // Hanya soal yang salah atau belum dijawab yang ditampilkan.
        $this->get(route('student.simulasi.exam', $attempt))
            ->assertOk()
            ->assertSee('Kesempatan Kedua')
            ->assertSee('Soal 1 dari 10')
            ->assertSee('Jawaban sebelumnya (salah)');
        $this->get(route('student.simulasi.exam', [$attempt, 11]))->assertRedirect(route('student.simulasi.exam', $attempt));

        // Soal yang sudah benar tidak dapat diubah.
        $benar = $questions[$ids[0]];
        $this->answer($attempt, $benar, $this->wrongOption($benar))->assertUnprocessable()->assertJsonValidationErrors('question_id');

        // Jawaban salah yang sama tidak boleh dipilih lagi.
        $pertama = $questions[$salah[0]];
        $this->answer($attempt, $pertama, $this->wrongOption($pertama))->assertUnprocessable()->assertJsonValidationErrors('jawaban');

        // Perbaiki dua soal: satu menjadi benar, satu tetap salah dengan pilihan lain.
        $this->answer($attempt, $pertama, $pertama->kunci_jawaban)->assertOk()->assertJson(['terjawab' => 1]);
        $kedua = $questions[$salah[1]];
        $pilihanLain = collect(SimulationQuestion::OPTIONS)
            ->first(fn ($opsi) => $opsi !== $kedua->kunci_jawaban && $opsi !== $this->wrongOption($kedua));
        $this->answer($attempt, $kedua, $pilihanLain)->assertOk()->assertJson(['terjawab' => 2]);

        // Soal yang tadinya belum dijawab sekarang dapat dijawab.
        $soalKosong = $questions[$kosong[0]];
        $this->answer($attempt, $soalKosong, $soalKosong->kunci_jawaban)->assertOk()->assertJson(['terjawab' => 3]);

        // Menekan "Selesai" lagi langsung menilai: tidak ada kesempatan ketiga.
        $this->post(route('student.simulasi.finish', $attempt))->assertRedirect(route('student.simulasi.result', $attempt));

        $attempt->refresh();
        $this->assertNotNull($attempt->completed_at);
        $this->assertSame(12, $attempt->skor);
        $this->assertSame(10, $attempt->skor_awal);
        $this->assertSame(60, $attempt->nilai());

        $this->get(route('student.simulasi.result', $attempt))->assertOk()->assertSee('Kesempatan kedua digunakan');
    }

    public function test_second_attempt_range_is_scaled_to_the_question_count(): void
    {
        $simulation = app(SimulationService::class);

        // Rentang 45-64 berlaku untuk 100 soal; jumlah soal lain disesuaikan (>= 45% dan < 65% benar).
        $this->assertSame([45, 64], $simulation->rentangKesempatanKedua(100));
        $this->assertSame([32, 45], $simulation->rentangKesempatanKedua(70));
        $this->assertSame([23, 32], $simulation->rentangKesempatanKedua(50));
        $this->assertSame([68, 97], $simulation->rentangKesempatanKedua(150));
        $this->assertSame([9, 12], $simulation->rentangKesempatanKedua(20));

        // 20 soal: 9 benar (batas bawah) mendapat kesempatan kedua.
        $attempt = $this->startAttempt($this->student(), 20, 20);
        $this->answerPattern($attempt, 9, 3);
        $this->post(route('student.simulasi.finish', $attempt))->assertRedirect(route('student.simulasi.exam', $attempt));
        $this->assertTrue($attempt->fresh()->inSecondAttempt());

        // 12 benar (batas atas) mendapat kesempatan kedua.
        $attempt = $this->startAttempt($this->student(), 0, 20);
        $this->answerPattern($attempt, 12, 8);
        $this->post(route('student.simulasi.finish', $attempt))->assertRedirect(route('student.simulasi.exam', $attempt));

        // 13 benar (di atas batas) langsung selesai.
        $attempt = $this->startAttempt($this->student(), 0, 20);
        $this->answerPattern($attempt, 13, 7);
        $this->post(route('student.simulasi.finish', $attempt))->assertRedirect(route('student.simulasi.result', $attempt));
        $this->assertNull($attempt->fresh()->skor_awal);

        // 8/20 = 40 (di bawah batas) langsung selesai.
        $attempt = $this->startAttempt($this->student(), 0, 20);
        $this->answerPattern($attempt, 8, 12);
        $this->post(route('student.simulasi.finish', $attempt))->assertRedirect(route('student.simulasi.result', $attempt));
        $this->assertSame(8, $attempt->fresh()->skor);
    }

    public function test_no_second_attempt_when_time_is_up(): void
    {
        // Dikirim otomatis oleh browser karena waktu habis.
        $attempt = $this->startAttempt($this->student(), 20, 20);
        $this->answerPattern($attempt, 10, 5);
        $this->post(route('student.simulasi.finish', $attempt), ['otomatis' => 1])
            ->assertRedirect(route('student.simulasi.result', $attempt));
        $this->assertNull($attempt->fresh()->skor_awal);

        // Waktu sudah habis di server.
        $attempt = $this->startAttempt($this->student(), 0, 20);
        $this->answerPattern($attempt, 10, 5);
        $this->travel($attempt->durasi_menit + 1)->minutes();
        $this->post(route('student.simulasi.finish', $attempt))->assertRedirect(route('student.simulasi.result', $attempt));
        $this->assertNull($attempt->fresh()->skor_awal);
    }

    public function test_time_running_out_during_second_attempt_keeps_the_corrections(): void
    {
        $attempt = $this->startAttempt($this->student(), 20, 20);
        [$questions, $ids] = $this->answerPattern($attempt, 10, 5);
        $this->post(route('student.simulasi.finish', $attempt))->assertRedirect(route('student.simulasi.exam', $attempt));

        $soal = $questions[$ids[10]];
        $this->answer($attempt->fresh(), $soal, $soal->kunci_jawaban)->assertOk();

        $this->travel($attempt->durasi_menit + 1)->minutes();
        $this->get(route('student.simulasi.exam', $attempt))->assertRedirect(route('student.simulasi.result', $attempt));

        $attempt->refresh();
        $this->assertSame(11, $attempt->skor);
        $this->assertSame(10, $attempt->skor_awal);
    }

    public function test_second_attempt_can_be_turned_off(): void
    {
        config(['simulasi.kesempatan_kedua.aktif' => false]);

        $attempt = $this->startAttempt($this->student(), 20, 20);
        $this->answerPattern($attempt, 10, 5);
        $this->post(route('student.simulasi.finish', $attempt))->assertRedirect(route('student.simulasi.result', $attempt));
        $this->assertSame(10, $attempt->fresh()->skor);
    }

    public function test_landing_page_presents_the_simulation(): void
    {
        SimulationQuestion::factory()->count(4)->create();

        $this->get('/')
            ->assertOk()
            ->assertSee('Simulasi Uji Kompetensi Berbasis CAT')
            ->assertSee('4 soal pilihan ganda')
            ->assertSee(route('login'));
    }

    public function test_seeder_imports_the_question_bank_once(): void
    {
        $this->seed(SimulationQuestionSeeder::class);
        $this->assertSame(137, SimulationQuestion::count());

        $this->seed(SimulationQuestionSeeder::class);
        $this->assertSame(137, SimulationQuestion::count());
        $this->assertSame(0, SimulationQuestion::whereNotIn('kunci_jawaban', SimulationQuestion::OPTIONS)->count());
    }
}
