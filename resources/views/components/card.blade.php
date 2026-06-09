<div class="card shadow mb-4">

    <div class="card-header">
        {{ $title }}
    </div>

    <div class="card-body">
        {{ $slot }}
    </div>

    <div class="card-footer">
        {{ $footer }}
    </div>

</div>

<x-card>

    <x-slot name="title">
        Card Title
    </x-slot>

    Isi body card disini.

    <x-slot name="footer">
        Footer Card
    </x-slot>

</x-card>