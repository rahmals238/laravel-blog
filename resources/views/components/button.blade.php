@props([
    'variant' => 'primary'
])

@php

$class = match($variant){
    'secondary' => 'btn btn-secondary',
    'outline' => 'btn btn-outline-primary',
    default => 'btn btn-primary'
};

@endphp

<button class="{{ $class }}">
    {{ $slot }}
</button>

<x-button>
    Simpan
</x-button>

<x-button variant="secondary">
    Edit
</x-button>

<x-button variant="outline">
    Detail
</x-button>
