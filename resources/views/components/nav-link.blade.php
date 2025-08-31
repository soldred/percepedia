@props(['active' => false])

<a
    {{ $attributes }}
    class="{{ $active ? 'bg-black text-white':'bg-white text-black'}} border-2 border-black px-4 py-2 transition-colors duration-200 hover:bg-black hover:text-white"
>
    {{ $slot }}
</a>
