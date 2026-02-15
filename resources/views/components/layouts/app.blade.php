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

<body class="font-sans antialiased bg-gray-100" x-data="{
    sidebar: window.innerWidth >= 1024,
    mainsMLStatus : false,

    init() {
        window.addEventListener('resize', () => {
            this.sidebar = window.innerWidth >= 1024;
            if(this.sidebar){
                this.mainsMLStatus = true
            }else{
                this.mainsMLStatus = false
            }
        });
    },
    mainsML() {
        if(window.innerWidth >= 1024) {
            if(this.sidebar) {
                this.mainsMLStatus = true
                console.log(this.mainsMLStatus)
            }else{
                console.log(this.mainsMLStatus)
                this.mainsMLStatus = false
            }
        }
    }
}"
    x-init="init(); window.addEventListener('resize', mainsML); mainsML()">

    <x-sidebar />

    <main class="transition-all duration-700" :class="{ 'ml-64': mainsMLStatus }">
        @include("partials.header")
        <x-navtabs />
        {{ $slot }} 
    </main>

    @filamentScripts
    @livewireScripts
</body>

</html>
