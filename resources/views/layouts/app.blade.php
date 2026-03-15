<!DOCTYPE html>
@php $locale = app()->getLocale(); @endphp
<html lang="{{ $locale }}" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {!! \Artesaos\SEOTools\Facades\SEOTools::generate() !!}

    {{-- x-cloak fix --}}
    <style>[x-cloak] { display: none !important; }</style>

    {{-- Swiper CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">

    {{-- ✅ Leaflet CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="bg-[#F5F5F0] text-[#1A1A2E] {{ $locale === 'ar' ? 'font-arabic' : 'font-sans' }}">

    @include('layouts.partials.header')

    <main class="[&>section:last-child]:pb-0 [&>div:last-child]:pb-0">
        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="bg-[#1B6B6B] text-white text-center py-3 px-4 font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-500 text-white text-center py-3 px-4 font-medium">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    @include('layouts.partials.footer')
    <!-- @include('layouts.partials.whatsapp') -->

    {{-- Swiper JS --}}
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js" defer></script>

    {{-- ✅ Leaflet JS --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @stack('scripts')

</body>
</html>
