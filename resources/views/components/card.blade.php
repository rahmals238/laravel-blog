<div class="custom-card p-4">

    {{-- Title --}}
    <h4>
        {{ $title }}
    </h4>

    {{-- Body --}}
    <p>
        {{ $slot }}
    </p>

    {{-- Footer --}}
    <div class="mt-3">

        {{ $footer }}

    </div>

</div>