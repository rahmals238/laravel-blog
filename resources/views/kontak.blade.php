@extends('layouts.app')

@section('content')

<h1 class="mb-4">Kontak Kami</h1>

<form>

    <div class="mb-3">

        <label>Nama</label>

        <input type="text" class="form-control">

    </div>

    <div class="mb-3">

        <label>Email</label>

        <input type="email" class="form-control">

    </div>

    <div class="mb-3">

        <label>Pesan</label>

        <textarea class="form-control" rows="5"></textarea>

    </div>

    <button class="btn btn-primary">
        Kirim
    </button>

</form>

<x-breadcrumb
    :items="[
        ['label' => 'StudyZone', 'url' => '/']
    ]"
/>

@endsection