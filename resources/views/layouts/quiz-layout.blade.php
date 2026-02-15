<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Tech Plateform') }}</title>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Filament Styles -->
    @filamentStyles
    <!-- Styles -->
    @livewireStyles
</head>

<body>
    <main class="transition-all duration-700">
        {{ $slot }}
    </main>

    @filamentScripts
    @livewireScripts
</body>

</html>
