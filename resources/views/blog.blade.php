@extends('layouts.app')

@section('content')

<h1 class="mb-4">Blog Edukasi</h1>

@foreach($artikel as $item)

<div class="card mb-3 shadow">

    <div class="card-body">

        <h4>{{ $item }}</h4>

        <p>
            Artikel edukasi terbaru untuk meningkatkan wawasan dan kemampuan belajar.
        </p>

    </div>

</div>

@endforeach

<x-breadcrumb
    :items="[
        ['label' => 'StudyZone', 'url' => '/']
    ]"
/>
@endsection