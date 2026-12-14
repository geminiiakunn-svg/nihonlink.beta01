<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar – NihonLink</title>
    <link rel="icon" type="image/png" href="{{ asset('images/nihonlink-logo.png.png') }}">

    {{-- Pasang kelas dark sebelum render untuk mencegah kilatan tema --}}
    @include('partials.theme-script')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Shippori+Mincho:wght@500;600;700&family=Zen+Kaku+Gothic+New:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-krem text-tinta min-h-screen">
<canvas id="sakura-global-canvas" class="sakura-canvas" aria-hidden="true"></canvas>

<div class="relative z-10 min-h-screen flex flex-col lg:flex-row">
    @include('partials.theme-toggle', ['class' => 'theme-toggle--guest'])

    {{-- Kiri: Penjelasan & karakter --}}
    <div class="hidden lg:flex lg:w-1/2 flex-col justify-center px-14 py-12 border-r border-garis">
        <div class="max-w-lg">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-8">
                <img src="{{ asset('images/nihonlink-logo.png.png') }}" alt="NihonLink" class="h-9 w-9 object-contain rounded">
                <span class="font-heading text-2xl font-bold text-tinta">NihonLink</span>
            </a>

            <h1 class="font-heading text-4xl font-bold text-tinta leading-tight mb-4">
                Gabung ke Komunitas NihonLink
            </h1>

            <p class="text-base text-abu leading-relaxed mb-6" style="max-width: 56ch;">
                Buat akun untuk menyimpan lokasi favorit, memberi ulasan, dan ikut melengkapi peta tempat hobi Jepang di kotamu.
            </p>

            <img
                src="{{ asset('images/karakter.png') }}"
                alt="Ilustrasi NihonLink"
                class="w-full max-w-xs mx-auto object-contain"
                width="768"
                height="1024"
            >
        </div>
    </div>

    {{-- Kanan: Form Daftar --}}
    <div class="flex flex-1 items-center justify-center px-4 py-10 sm:px-8">
        <div class="w-full max-w-md">
            <div class="flex items-center justify-between mb-6 lg:hidden">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                    <img src="{{ asset('images/nihonlink-logo.png.png') }}" alt="NihonLink" class="h-8 w-8 object-contain rounded">
                    <span class="font-heading text-xl font-bold text-tinta">NihonLink</span>
                </a>
                <a href="{{ route('home') }}" class="text-sm font-bold text-accent-strong hover:underline">Jelajahi Peta</a>
            </div>

            <div class="bg-white border border-garis rounded-2xl p-6 sm:p-8">
                <h2 class="font-heading text-2xl font-bold text-tinta mb-1">Buat Akun</h2>
                <p class="text-sm text-abu mb-6">Isi data berikut untuk mendaftar di NihonLink.</p>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-bold text-tinta mb-1.5">Nama Lengkap</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            class="w-full rounded-lg bg-white border border-garis text-tinta placeholder-abu px-3.5 py-2.5 text-sm focus:outline-none focus:border-merah focus:ring-2 focus:ring-merah/20 @error('name') border-merah @enderror"
                            placeholder="Nama lengkap"
                        >
                        @error('name')
                            <p class="mt-1 text-xs text-accent-strong">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-bold text-tinta mb-1.5">Alamat Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="username"
                            class="w-full rounded-lg bg-white border border-garis text-tinta placeholder-abu px-3.5 py-2.5 text-sm focus:outline-none focus:border-merah focus:ring-2 focus:ring-merah/20 @error('email') border-merah @enderror"
                            placeholder="email@contoh.com"
                        >
                        @error('email')
                            <p class="mt-1 text-xs text-accent-strong">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-bold text-tinta mb-1.5">Kata Sandi</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="new-password"
                            class="w-full rounded-lg bg-white border border-garis text-tinta placeholder-abu px-3.5 py-2.5 text-sm focus:outline-none focus:border-merah focus:ring-2 focus:ring-merah/20 @error('password') border-merah @enderror"
                            placeholder="Minimal 8 karakter"
                        >
                        @error('password')
                            <p class="mt-1 text-xs text-accent-strong">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-bold text-tinta mb-1.5">Konfirmasi Kata Sandi</label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            class="w-full rounded-lg bg-white border border-garis text-tinta placeholder-abu px-3.5 py-2.5 text-sm focus:outline-none focus:border-merah focus:ring-2 focus:ring-merah/20 @error('password_confirmation') border-merah @enderror"
                            placeholder="Ulangi kata sandi"
                        >
                        @error('password_confirmation')
                            <p class="mt-1 text-xs text-accent-strong">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-merah hover:bg-merah-dark text-white font-bold py-2.5 rounded-full transition text-sm mt-2"
                    >
                        Daftar
                    </button>

                    <p class="text-center text-sm text-abu pt-1">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-accent-strong font-bold hover:underline">
                            Masuk
                        </a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
