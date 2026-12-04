<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Simulasi Uji Kompetensi (CAT)
    |--------------------------------------------------------------------------
    |
    | Setiap sesi simulasi mengambil soal secara acak dari bank soal.
    | Admin menentukan jumlah soal dan batas waktu untuk setiap token; nilai di
    | bawah ini hanya nilai awal pada formulir "Buat Token". Pengaturan token
    | disalin ke setiap percobaan saat dimulai, sehingga token baru tidak
    | memengaruhi simulasi yang sedang berlangsung.
    |
    */

    'jumlah_soal' => (int) env('SIMULASI_JUMLAH_SOAL', 70),

    'durasi_menit' => (int) env('SIMULASI_DURASI_MENIT', 90),

    /*
    |--------------------------------------------------------------------------
    | Kesempatan Kedua (Second Attempt)
    |--------------------------------------------------------------------------
    |
    | Saat peserta menekan "Selesai" dan masih memiliki sisa waktu, peserta
    | yang jumlah jawaban benarnya berada dalam rentang di bawah ini diberi
    | satu kali kesempatan mengerjakan ulang semua soal yang salah atau belum
    | dijawab, dengan sisa waktu yang sama.
    |
    | Rentang ditulis untuk 100 soal (45-64 benar) dan otomatis disesuaikan
    | dengan jumlah soal sesi: minimal 45% dan kurang dari 65% soal benar.
    | Contoh: 70 soal = 32-45 benar, 50 soal = 23-32 benar, 150 soal = 68-97.
    |
    */

    'kesempatan_kedua' => [
        'aktif' => (bool) env('SIMULASI_KESEMPATAN_KEDUA', true),
        'nilai_min' => (int) env('SIMULASI_KESEMPATAN_KEDUA_NILAI_MIN', 45),
        'nilai_max' => (int) env('SIMULASI_KESEMPATAN_KEDUA_NILAI_MAX', 64),
    ],

];
