<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PelatihanController extends Controller
{
    public function index()
    {
        $courses = \App\Models\Course::whereNotNull('start_date_time')
            ->orderBy('start_date_time', 'asc')
            ->get();

        $pelatihan = $courses->map(function ($course) {
            $start = \Carbon\Carbon::parse($course->start_date_time);
            $end = $course->end_date_time ? \Carbon\Carbon::parse($course->end_date_time) : null;
            
            return [
                'title' => $course->judul,
                'description' => \Illuminate\Support\Str::limit($course->deskripsi, 100),
                'date' => $start->toDateString(),
                'start_time' => $start->format('H:i'),
                'end_time' => $end ? $end->format('H:i') : null,
                'end_date' => $end ? $end->toDateString() : null,
                'duration' => $course->jp_value . ' JP',
                'level' => 'Umum',
                'url' => route('courses.public_show', $course->slug)
            ];
        })->toArray();

        $simulasi = [
            'bank_soal' => \App\Models\SimulationQuestion::count(),
        ];

        // Statistik nyata untuk kartu di bawah hero.
        $stats = [
            'pelatihan' => count($pelatihan),
        ];

        // Tiga artikel terbaru yang diterbitkan admin (menu Artikel).
        $artikel = \App\Models\Article::published()
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        // "Pencarian populer" di bawah kotak cari hero (gaya jabarprov.go.id):
        // judul pelatihan dengan peserta terbanyak, dipendekkan agar muat satu baris.
        $populer = \App\Models\Course::withCount('userEnrollments')
            ->orderByDesc('user_enrollments_count')
            ->orderByDesc('id')
            ->take(4)
            ->pluck('judul')
            ->map(fn ($judul) => \Illuminate\Support\Str::limit($judul, 32))
            ->all();

        return view('welcome', compact('pelatihan', 'simulasi', 'stats', 'artikel', 'populer'));
    }
}
