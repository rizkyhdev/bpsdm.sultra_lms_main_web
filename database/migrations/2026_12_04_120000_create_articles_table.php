<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Artikel/berita yang dikelola admin dan tampil di landing page.
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            // Penulis (admin). Artikel tetap ada bila akun penulis dihapus.
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('ringkasan', 300)->nullable();
            $table->text('isi');
            // Path gambar sampul pada disk "public".
            $table->string('gambar')->nullable();
            // Bila diisi, tombol "Baca Selengkapnya" membuka tautan ini (mis. e-journal).
            $table->string('tautan_eksternal', 500)->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['is_published', 'published_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
