@extends('layouts.app')

@section('content')

<h1 class="mb-4">Portofolio</h1>

<div class="row">

@foreach($projek as $item)

<div class="col-md-4 mb-4">

    <div class="card shadow">

        <div class="card-body">

            <h5>{{ $item }}</h5>

            <p>Project pendidikan berbasis teknologi modern.</p>

        </div>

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