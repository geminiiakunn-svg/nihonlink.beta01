<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>NihonLink - Peta Subkultur Jepang</title>
        <link rel="icon" type="image/png" href="{{ asset('images/nihonlink-logo.png.png') }}">

        {{-- Pasang kelas dark sebelum render untuk mencegah kilatan tema --}}
        @include('partials.theme-script')

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Shippori+Mincho:wght@500;600;700&family=Zen+Kaku+Gothic+New:wght@400;500;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-krem text-tinta">
        <canvas id="sakura-global-canvas" class="sakura-canvas" aria-hidden="true"></canvas>

        <div class="relative z-10 min-h-screen flex flex-col sm:justify-center items-center px-4 py-8">
            @include('partials.theme-toggle', ['class' => 'theme-toggle--guest'])

            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <img src="{{ asset('images/nihonlink-logo.png.png') }}" alt="NihonLink" class="w-10 h-10 object-contain rounded">
                    <span class="font-heading text-2xl font-bold text-tinta">NihonLink</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white border border-garis rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
