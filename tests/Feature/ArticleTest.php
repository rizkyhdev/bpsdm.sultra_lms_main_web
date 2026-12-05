<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArticleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'is_validated' => true]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'judul' => 'Pembukaan Pelatihan Kepemimpinan',
            'ringkasan' => 'Kepala BPSDM membuka pelatihan kepemimpinan angkatan I.',
            'isi' => "Paragraf pertama.\n\nParagraf kedua.",
            'gambar' => UploadedFile::fake()->image('sampul.jpg', 1280, 720),
            'is_published' => '1',
        ], $overrides);
    }

    public function test_admin_can_upload_an_article_that_appears_on_the_landing_page(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.artikel.index'))->assertOk()->assertSee('Belum ada artikel');
        $this->get(route('admin.artikel.create'))->assertOk();

        $this->post(route('admin.artikel.store'), $this->payload())
            ->assertRedirect(route('admin.artikel.index'))
            ->assertSessionHas('success');

        $article = Article::sole();
        $this->assertSame('pembukaan-pelatihan-kepemimpinan', $article->slug);
        $this->assertSame($admin->id, $article->user_id);
        $this->assertTrue($article->isPublished());
        Storage::disk('public')->assertExists($article->gambar);

        auth()->logout();
        $this->get('/')->assertOk()->assertSee('Pembukaan Pelatihan Kepemimpinan');
        $this->get(route('artikel.index'))->assertOk()->assertSee('Pembukaan Pelatihan Kepemimpinan');
        $this->get(route('artikel.show', $article))->assertOk()->assertSee('Paragraf kedua.');
        $this->get(route('artikel.gambar', $article))->assertOk();
    }

    public function test_slug_is_unique_and_kept_when_the_title_changes(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.artikel.store'), $this->payload());
        $this->post(route('admin.artikel.store'), $this->payload());

        $this->assertSame(
            ['pembukaan-pelatihan-kepemimpinan', 'pembukaan-pelatihan-kepemimpinan-2'],
            Article::orderBy('id')->pluck('slug')->all(),
        );

        $article = Article::orderBy('id')->first();
        $this->put(route('admin.artikel.update', $article), $this->payload(['judul' => 'Judul Baru', 'gambar' => null]))
            ->assertRedirect(route('admin.artikel.index'));

        $article->refresh();
        $this->assertSame('Judul Baru', $article->judul);
        $this->assertSame('pembukaan-pelatihan-kepemimpinan', $article->slug);
    }

    public function test_replacing_and_deleting_removes_old_images(): void
    {
        $this->actingAs($this->admin());
        $this->post(route('admin.artikel.store'), $this->payload());
        $article = Article::sole();
        $lama = $article->gambar;

        $this->put(route('admin.artikel.update', $article), $this->payload(['gambar' => UploadedFile::fake()->image('baru.png', 800, 450)]));
        $baru = $article->fresh()->gambar;
        Storage::disk('public')->assertMissing($lama);
        Storage::disk('public')->assertExists($baru);

        $this->delete(route('admin.artikel.destroy', $article))->assertRedirect(route('admin.artikel.index'));
        $this->assertSame(0, Article::count());
        Storage::disk('public')->assertMissing($baru);
    }

    public function test_article_requires_title_content_and_a_valid_cover_image(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.artikel.store'), $this->payload(['judul' => '', 'isi' => '', 'gambar' => null]))
            ->assertSessionHasErrors(['judul', 'isi', 'gambar']);

        $this->post(route('admin.artikel.store'), $this->payload(['gambar' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf')]))
            ->assertSessionHasErrors('gambar');

        $this->post(route('admin.artikel.store'), $this->payload(['gambar' => UploadedFile::fake()->image('besar.jpg', 1600, 900)->size(3000)]))
            ->assertSessionHasErrors('gambar');

        $this->post(route('admin.artikel.store'), $this->payload(['tautan_eksternal' => 'bukan-url']))
            ->assertSessionHasErrors('tautan_eksternal');

        $this->assertSame(0, Article::count());
    }

    public function test_drafts_and_scheduled_articles_are_hidden_from_the_public(): void
    {
        $draf = Article::factory()->draft()->create(['judul' => 'Artikel Draf Rahasia']);
        $terjadwal = Article::factory()->create(['judul' => 'Artikel Terjadwal', 'published_at' => now()->addDay()]);

        $this->get('/')->assertOk()->assertDontSee('Artikel Draf Rahasia')->assertDontSee('Artikel Terjadwal');
        $this->get(route('artikel.show', $draf))->assertNotFound();
        $this->get(route('artikel.show', $terjadwal))->assertNotFound();

        $this->assertSame('Draf', $draf->statusLabel());
        $this->assertSame('Terjadwal', $terjadwal->statusLabel());
    }

    public function test_external_link_is_used_for_read_more(): void
    {
        $article = Article::factory()->create(['tautan_eksternal' => 'https://bpsdmsultra.my.id/e-journal']);

        $this->assertSame('https://bpsdmsultra.my.id/e-journal', $article->readUrl());
        $this->get('/')->assertSee('https://bpsdmsultra.my.id/e-journal', false);
    }

    public function test_non_admins_cannot_manage_articles(): void
    {
        $student = User::factory()->create(['role' => 'student', 'is_validated' => true]);

        $this->actingAs($student)->get(route('admin.artikel.index'))->assertForbidden();
        $this->post(route('admin.artikel.store'), $this->payload())->assertForbidden();
        $this->assertSame(0, Article::count());
    }
}
