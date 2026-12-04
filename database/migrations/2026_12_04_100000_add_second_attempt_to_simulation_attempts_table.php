<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kesempatan kedua (second attempt) pada Simulasi Uji Kompetensi.
     *
     * Peserta yang menekan "Selesai" dengan nilai dalam rentang tertentu
     * (config/simulasi.php) dan masih punya sisa waktu diberi kesempatan
     * memperbaiki soal yang jawabannya salah.
     */
    public function up(): void
    {
        Schema::table('simulation_attempts', function (Blueprint $table) {
            // Skor sebelum kesempatan kedua; null bila peserta tidak mendapat kesempatan kedua.
            $table->unsignedSmallInteger('skor_awal')->nullable();
            // Urutan ID soal yang dijawab salah dan boleh diperbaiki.
            $table->json('soal_perbaikan')->nullable();
            // Jawaban salah sebelumnya per soal: {"<id soal>": "<huruf>"}.
            $table->json('jawaban_awal_perbaikan')->nullable();
            $table->timestamp('perbaikan_dimulai_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('simulation_attempts', function (Blueprint $table) {
            $table->dropColumn(['skor_awal', 'soal_perbaikan', 'jawaban_awal_perbaikan', 'perbaikan_dimulai_at']);
        });
    }
};
