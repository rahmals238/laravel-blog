@props([
    'items' => []
])

<nav>

    <ol class="breadcrumb">

        @foreach($items as $item)

            <li class="breadcrumb-item">

                <a href="{{ $item['url'] }}">
                    {{ $item['label'] }}
                </a>

            </li>

        @endforeach

    </ol>

</nav>

<x-breadcrumb
    :items="[
        ['label' => 'Home', 'url' => '/'],
        ['label' => 'Blog', 'url' => '/blog']
    ]"
/>