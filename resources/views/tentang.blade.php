@extends('layouts.app')

@section('content')

<h1 class="mb-4">Tentang Kami</h1>

<p>
    StudyZone dibuat oleh sekelompok mahasiswa yang ingin membantu pelajar belajar lebih mudah melalui teknologi digital. Berawal dari ide sederhana untuk menyediakan platform belajar online yang praktis dan modern, tim StudyZone bekerja sama mengembangkan website pendidikan yang dapat diakses kapan saja dan di mana saja.
</p>

<div class="row mt-4">

@foreach($tim as $anggota)

<div class="col-md-4 mb-4">

    <div class="card shadow text-center">

        <img src="{{ $anggota['foto'] }}" class="card-img-top">

        <div class="card-body">

            <h5>{{ $anggota['nama'] }}</h5>

            <p>{{ $anggota['jabatan'] }}</p>

        </div>

    </div>

</div>

@endforeach

</div>

@endsection