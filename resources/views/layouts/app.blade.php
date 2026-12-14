<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Peta lokasi subkultur Jepang di Indonesia: toko merchandise, studio cosplay, kuliner, komunitas, dan jadwal event.">

    <title>NihonLink - Peta Subkultur Jepang</title>
    <link rel="icon" type="image/png" href="{{ asset('images/nihonlink-logo.png.png') }}">

    {{-- Pasang kelas dark sebelum render untuk mencegah kilatan tema --}}
    @include('partials.theme-script')

    {{-- Google Fonts: Shippori Mincho + Zen Kaku Gothic New --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Shippori+Mincho:wght@500;600;700&family=Zen+Kaku+Gothic+New:wght@400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if (request()->is('admin/places*'))
        <link rel="stylesheet" href="{{ asset('css/admin-places.css') }}?v={{ md5_file(public_path('css/admin-places.css')) }}">
    @endif

    @stack('styles')
</head>
<body class="antialiased">

    {{-- Kanvas kelopak sakura global di belakang konten --}}
    <canvas id="sakura-global-canvas" class="sakura-canvas" aria-hidden="true"></canvas>

    @include('partials.navbar')

    @include('partials.disclaimer')

    <main id="main-content" tabindex="-1">
        @isset($header)
        <div class="page-header">
            <div class="page-header__inner">
                {{ $header }}
            </div>
        </div>
        @endisset

        @isset($header)
        <div class="page-body">
            {{ $slot }}
        </div>
        @else
        {{ $slot }}
        @endisset
    </main>

    @include('partials.footer')

    {{-- Satu tombol apung: "Ke atas" di halaman biasa, "Ke peta" di halaman peta/beranda --}}
    @php
        $hasHeroMap = request()->routeIs('home');
    @endphp
    <button
        id="back-to-top"
        class="back-to-top {{ $hasHeroMap ? 'back-to-top--map' : '' }}"
        aria-label="{{ $hasHeroMap ? 'Kembali ke peta' : 'Kembali ke atas halaman' }}"
        title="{{ $hasHeroMap ? 'Ke peta' : 'Ke atas' }}"
        type="button"
    >
        <x-icon name="{{ $hasHeroMap ? 'map' : 'chevron-up' }}" />
        <span>{{ $hasHeroMap ? 'Ke peta' : 'Ke atas' }}</span>
    </button>

    <script>
        window.nihonlinkAuth = {
            authenticated: {{ auth()->check() ? 'true' : 'false' }},
        };
        window.nihonlinkUrls = {
            login: '{{ url("/login") }}',
            register: '{{ url("/register") }}',
        };
    </script>

    @stack('scripts')

</body>
</html>
