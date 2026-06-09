<!-- An unexamined life is not worth living. - Socrates -->
@props([
    'type' => 'success'
])

<div class="alert alert-{{ $type }}">
    {{ $slot }}
</div>

<x-alert type="success">
    Data berhasil disimpan!
</x-alert>

<x-alert type="danger">
    Terjadi kesalahan!
</x-alert>