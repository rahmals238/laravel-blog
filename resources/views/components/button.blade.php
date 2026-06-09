@props([
    'variant' => 'primary',
    'href' => null
])

@php

$class = match($variant){
    'secondary' => 'btn btn-secondary',
    'outline' => 'btn btn-outline-primary',
    default => 'btn btn-primary'
};

@endphp

@if($href)

    <a href="{{ $href }}"
       class="{{ $class }}">

        {{ $slot }}

    </a>

@else

    <button class="{{ $class }}">

        {{ $slot }}

    </button>

@endif