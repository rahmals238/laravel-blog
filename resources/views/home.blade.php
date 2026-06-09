@extends('layouts.app')

@section('content')

{{-- Alert Components --}}

<x-alert type="success">
    Selamat datang di StudyZone 🎓
</x-alert>

<x-alert type="danger">
    Pendaftaran kelas premium sedang ditutup sementara.
</x-alert>

<x-alert type="warning">
    Jangan lupa menyelesaikan tugas sebelum deadline.
</x-alert>

<x-alert type="info">
    Update terbaru: fitur kelas online sudah tersedia.
</x-alert>


<div class="hero">

    <h1>
        Selamat Datang di StudyZone
    </h1>

    <p>
        Platform pendidikan modern untuk masa depan yang lebih cerah
    </p>

    {{-- Badge Component --}}
    <div class="mt-3">

        <x-badge color="primary">
            Education
        </x-badge>

        <x-badge color="success">
            Online Course
        </x-badge>

        <x-badge color="warning">
            Sertifikat
        </x-badge>

    </div>

</div>

<div class="row mt-3 g-4">

    <div class="col-md-4">

        <x-card>

            <x-slot name="title">
                Kursus Online
            </x-slot>

            Belajar kapan saja dan dimana saja dengan sistem
            online modern.

            <x-slot name="footer">

                <x-button href="/blog">
                    Mulai Belajar
                </x-button>

            </x-slot>

        </x-card>

    </div>

    <div class="col-md-4">

        <x-card>

            <x-slot name="title">
                Mentor Profesional
            </x-slot>

            Dibimbing mentor berpengalaman dan profesional
            di bidang teknologi.

           <x-slot name="footer">
                <x-button
                    variant="secondary"
                    href="/tentang">

                    Lihat Mentor

                </x-button>
            </x-slot>

        </x-card>

    </div>

    <div class="col-md-4">

        <x-card>

            <x-slot name="title">
                Sertifikat Resmi
            </x-slot>

            Dapatkan sertifikat resmi setelah menyelesaikan
            pembelajaran.

            <x-slot name="footer">

                <x-button
                    variant="outline"
                    href="/portofolio">

                    Detail

                </x-button>

            </x-slot>

        </x-card>

    </div>

</div>

@endsection