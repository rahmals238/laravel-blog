@props([
    'color' => 'primary'
])

<span class="badge bg-{{ $color }}">
    {{ $slot }}
</span>

<x-badge color="success">
    Aktif
</x-badge>

<x-badge color="danger">
    Nonaktif
</x-badge>