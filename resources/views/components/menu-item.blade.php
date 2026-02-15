@props(['active' => false])

@php
    $classes = $active 
                ? "text-white bg-blue-600 rounded-lg cursor-pointer block py-2 px-4 hover:bg-blue-700 transition-all duration-300 flex items-center fill-white"
                : "text-gray-700 bg-gray-50 rounded-lg cursor-pointer block py-2 px-4 hover:bg-gray-100 transition-all duration-300 fill-[#2563EB]"
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
