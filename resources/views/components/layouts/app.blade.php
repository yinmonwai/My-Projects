<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Dennis Finance' }}</title>

    {{-- fontawesome --}}
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css" rel="stylesheet"/>

    <link href="{{ asset('assets/css/swiper-bundle.min.css') }}" rel="stylesheet">

    @livewireStyles

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <livewire:navigation-bar />
    <div class="absolute right-0 top-0">
        <livewire:side-bar />
    </div>

    {{ $slot }}
    <livewire:footer />

    @livewireScripts
    {{-- flowbite js --}}
    <script src="{{ asset('assets/js/flowbite.min.js') }}"></script>
    <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
</body>

</html>
