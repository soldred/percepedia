<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>

    @vite('resources/css/app.css') {{-- тут підключаємо Tailwind --}}
    @vite('resources/js/app.js')   {{-- підключаємо JS, якщо потрібно --}}

</head>
<body class="m-3">
<nav class="flex flex-row gap-2">
    <x-nav-link :active="request()->is('/')" href="/">Home</x-nav-link>
    <x-nav-link :active="request()->is('about')" href="/about">About</x-nav-link>
    <x-nav-link :active="request()->is('contact')" href="/contact">Contact</x-nav-link>
</nav>

{{ $slot }}

</body>
</html>
