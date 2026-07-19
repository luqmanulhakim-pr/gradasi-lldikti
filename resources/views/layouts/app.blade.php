<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@stack('title'){{ config('app.name', 'Gradasi') }} - LLDIKTI Wilayah IV</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Gradasi.png') }}">
    
    <meta name="description" content="@yield('meta_description', 'Gotong Royong Akademisi Bersinergi dan Berinovasi - Portal Utama KKN Tematik, Publikasi, dan Ekonomi & Sampah LLDIKTI Wilayah IV')">
    <meta name="theme-color" content="#1B3A6B">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Swiper.js -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</head>
<body class="bg-gradasi-light text-gray-800 antialiased selection:bg-gradasi-secondary selection:text-white flex flex-col min-h-screen">
    
    @include('components.navbar')

    <main class="flex-grow">
        @yield('content')
    </main>

    @include('components.footer')

</body>
</html>
