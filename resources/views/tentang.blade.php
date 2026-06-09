@extends('layouts.app')

@section('content')

{{-- Tentang --}}
<div class="mb-5">

    <h1 class="tentang-title">
        Tentang Kami
    </h1>

    <p class="tentang-text mt-3">

        StudyZone dibuat oleh sekelompok mahasiswa yang ingin membantu pelajar belajar lebih mudah melalui teknologi digital. Berawal dari ide sederhana untuk menyediakan platform belajar online yang praktis dan modern, tim StudyZone bekerja sama mengembangkan website pendidikan yang dapat diakses kapan saja dan di mana saja.

    </p>

</div>

{{-- Profil Tim --}}
<h2 class="mb-4">
    Tim StudyZone
</h2>

<div class="row g-4 mb-5">

    @foreach($tim as $anggota)

        <div class="col-md-4">

            <div class="card shadow border-0 text-center h-100">

                <img src="{{ $anggota['foto'] }}"
                     class="card-img-top"
                     style="height:300px; object-fit:cover;">

                <div class="card-body">

                    <h5>
                        {{ $anggota['nama'] }}
                    </h5>

                    <p>
                        {{ $anggota['jabatan'] }}
                    </p>

                </div>

            </div>

        </div>

    @endforeach

</div>

{{-- Mentor --}}
<h2 class="mb-4">
    Mentor Kursus
</h2>

<div class="row g-4">

    @foreach($mentor as $item)

        <div class="col-md-4">

            <div class="custom-card p-4 h-100">

                <h4>
                    {{ $item['nama'] }}
                </h4>

                <p>
                    {{ $item['bidang'] }}
                </p>

                <x-button variant="primary">
                    Lihat Profil
                </x-button>

            </div>

        </div>

    @endforeach

</div>

<x-breadcrumb
    :items="[
        ['label' => 'StudyZone', 'url' => '/']
    ]"
/>

@endsection