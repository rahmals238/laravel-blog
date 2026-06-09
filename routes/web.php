<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/tentang', function () {

    $tim = [
        [
            'nama' => 'Rahmat Hidayat',
            'jabatan' => 'Frontend Developer',
            'foto' => 'https://cdn.pixabay.com/photo/2024/08/30/14/02/ai-generated-9009342_1280.jpg'
        ],
        [
            'nama' => 'Siti Aulia',
            'jabatan' => 'UI/UX Designer',
            'foto' => 'https://cdn.pixabay.com/photo/2024/08/01/20/34/ai-generated-8938182_1280.jpg'
        ],
        [
            'nama' => 'Budi Santoso',
            'jabatan' => 'Backend Developer',
            'foto' => 'https://cdn.pixabay.com/photo/2024/11/22/13/20/man-9216455_1280.jpg'
        ],
    ];

    return view('tentang', compact('tim'));
});

Route::get('/portofolio', function () {

    $projek = [
        'Website E-Learning',
        'Aplikasi Absensi',
        'Sistem Informasi Sekolah',
        'Website Kursus Online',
        'Aplikasi Quiz Edukasi',
        'Platform Belajar Bahasa'
    ];

    return view('portofolio', compact('projek'));
});

Route::get('/blog', function () {

    $artikel = [
        'Tips Belajar Efektif untuk Mahasiswa',
        'Cara Mengatur Waktu Belajar',
        'Pentingnya Teknologi dalam Pendidikan',
        'Belajar Coding untuk Pemula',
        'Rekomendasi Website Belajar Gratis'
    ];

    return view('blog', compact('artikel'));
});

Route::get('/kontak', function () {
    return view('kontak');
});

Route::get('/demo', function () {
    return view('components-demo');
});