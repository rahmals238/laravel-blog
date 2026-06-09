@extends('layouts.app')

@section('content')

<h1 class="mb-4">Demo Component</h1>

<x-alert type="success">
    Berhasil login!
</x-alert>

<x-badge color="primary">
    Laravel
</x-badge>

<br><br>

<x-button>
    Simpan
</x-button>

<x-button variant="secondary">
    Edit
</x-button>

<x-button variant="outline">
    Detail
</x-button>

<br><br>

<x-card>

    <x-slot name="title">
        Belajar Laravel
    </x-slot>

    Ini isi body card.

    <x-slot name="footer">
        Footer Card
    </x-slot>

</x-card>

<x-breadcrumb
    :items="[
        ['label' => 'Home', 'url' => '/'],
        ['label' => 'Demo', 'url' => '/demo']
    ]"
/>

@endsection