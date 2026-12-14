<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk – NihonLink</title>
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

    {{-- Kiri: Penjelasan & karakter transparan di atas krem --}}
    <div class="hidden lg:flex lg:w-1/2 flex-col justify-center px-14 py-12 border-r border-garis">
        <div class="max-w-lg">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-8">
                <img src="{{ asset('images/nihonlink-logo.png.png') }}" alt="NihonLink" class="h-9 w-9 object-contain rounded">
                <span class="font-heading text-2xl font-bold text-tinta">NihonLink</span>
            </a>

            <h1 class="font-heading text-4xl font-bold text-tinta leading-tight mb-4">
                Peta Lokasi Subkultur Jepang
            </h1>

            <p class="text-base text-abu leading-relaxed mb-6" style="max-width: 56ch;">
                Cari toko merchandise, studio cosplay, kedai kuliner, dan jadwal event anime terdekat di kotamu.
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

    {{-- Kanan: Formulir Masuk / Daftar --}}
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
                <div class="flex items-center gap-2.5 mb-1">
                    <span class="text-accent"><x-icon name="user" /></span>
                    <h2 class="font-heading text-2xl font-bold text-tinta">Masuk ke Akun</h2>
                </div>
                <p class="text-sm text-abu mb-6">Simpan lokasi favorit, tulis ulasan, atau ajukan tempat baru.</p>

                @if (session('status'))
                    <div class="mb-4 text-sm text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-lg px-4 py-2.5">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="grid grid-cols-2 rounded-full bg-krem border border-garis p-1 mb-6" id="tabSwitcher">
                    <button type="button" id="btnLogin"
                            class="py-2 rounded-full text-sm font-bold transition bg-merah text-white"
                            onclick="switchTab('login')">
                        Masuk
                    </button>
                    <button type="button" id="btnRegister"
                            class="py-2 rounded-full text-sm font-bold transition text-abu"
                            onclick="switchTab('register')">
                        Daftar
                    </button>
                </div>

                {{-- Form Masuk --}}
                <div id="panelLogin">
                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-bold text-tinta mb-1.5">Alamat Email</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-3 flex items-center text-abu pointer-events-none">
                                    <x-icon name="mail" />
                                </span>
                                <input id="email" name="email" type="email"
                                       value="{{ old('email') }}" required autofocus autocomplete="username"
                                       placeholder="email@contoh.com"
                                       class="w-full rounded-lg border border-garis bg-white pl-10 pr-4 py-2.5 text-sm text-tinta focus:outline-none focus:border-merah focus:ring-2 focus:ring-merah/20 @error('email') border-merah @enderror">
                            </div>
                            @error('email')
                                <p class="mt-1 text-xs text-accent-strong">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-bold text-tinta mb-1.5">Kata Sandi</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-3 flex items-center text-abu pointer-events-none">
                                    <x-icon name="lock" />
                                </span>
                                <input id="password" name="password" type="password"
                                       required autocomplete="current-password"
                                       placeholder="Kata sandi"
                                       class="w-full rounded-lg border border-garis bg-white pl-10 pr-10 py-2.5 text-sm text-tinta focus:outline-none focus:border-merah focus:ring-2 focus:ring-merah/20 @error('password') border-merah @enderror">
                                <button type="button" onclick="togglePwd('password')"
                                        aria-label="Tampilkan atau sembunyikan kata sandi"
                                        class="absolute inset-y-0 right-3 flex items-center text-abu hover:text-accent-strong">
                                    <x-icon name="eye" />
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1 text-xs text-accent-strong">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2 text-sm text-abu cursor-pointer">
                                <input type="checkbox" name="remember" class="rounded border-garis text-accent focus:ring-merah">
                                <span>Ingat saya</span>
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm font-medium text-accent-strong hover:underline">
                                    Lupa kata sandi?
                                </a>
                            @endif
                        </div>

                        <button type="submit"
                                class="w-full flex items-center justify-center bg-merah hover:bg-merah-dark text-white font-bold py-2.5 rounded-full transition">
                            Masuk
                        </button>

                        <p class="text-center text-sm text-abu pt-1">
                            Belum punya akun?
                            <button type="button" onclick="switchTab('register')"
                                    class="text-accent-strong font-bold hover:underline">
                                Daftar
                            </button>
                        </p>
                    </form>
                </div>

                {{-- Form Daftar --}}
                <div id="panelRegister" class="hidden">
                    <form method="POST" action="{{ route('register') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="reg_name" class="block text-sm font-bold text-tinta mb-1.5">Nama Lengkap</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-3 flex items-center text-abu pointer-events-none">
                                    <x-icon name="user" />
                                </span>
                                <input id="reg_name" name="name" type="text"
                                       value="{{ old('name') }}" required autocomplete="name"
                                       placeholder="Nama lengkap"
                                       class="w-full rounded-lg border border-garis bg-white pl-10 pr-4 py-2.5 text-sm text-tinta focus:outline-none focus:border-merah focus:ring-2 focus:ring-merah/20 @error('name') border-merah @enderror">
                            </div>
                            @error('name')
                                <p class="mt-1 text-xs text-accent-strong">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="reg_email" class="block text-sm font-bold text-tinta mb-1.5">Alamat Email</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-3 flex items-center text-abu pointer-events-none">
                                    <x-icon name="mail" />
                                </span>
                                <input id="reg_email" name="email" type="email"
                                       value="{{ old('email') }}" required autocomplete="username"
                                       placeholder="email@contoh.com"
                                       class="w-full rounded-lg border border-garis bg-white pl-10 pr-4 py-2.5 text-sm text-tinta focus:outline-none focus:border-merah focus:ring-2 focus:ring-merah/20 @error('email') border-merah @enderror">
                            </div>
                            @error('email')
                                <p class="mt-1 text-xs text-accent-strong">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="reg_password" class="block text-sm font-bold text-tinta mb-1.5">Kata Sandi</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-3 flex items-center text-abu pointer-events-none">
                                    <x-icon name="lock" />
                                </span>
                                <input id="reg_password" name="password" type="password"
                                       required autocomplete="new-password"
                                       placeholder="Minimal 8 karakter"
                                       class="w-full rounded-lg border border-garis bg-white pl-10 pr-10 py-2.5 text-sm text-tinta focus:outline-none focus:border-merah focus:ring-2 focus:ring-merah/20 @error('password') border-merah @enderror">
                                <button type="button" onclick="togglePwd('reg_password')"
                                        aria-label="Tampilkan atau sembunyikan kata sandi"
                                        class="absolute inset-y-0 right-3 flex items-center text-abu hover:text-accent-strong">
                                    <x-icon name="eye" />
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1 text-xs text-accent-strong">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="reg_password_confirmation" class="block text-sm font-bold text-tinta mb-1.5">Konfirmasi Kata Sandi</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-3 flex items-center text-abu pointer-events-none">
                                    <x-icon name="lock" />
                                </span>
                                <input id="reg_password_confirmation" name="password_confirmation" type="password"
                                       required autocomplete="new-password"
                                       placeholder="Ulangi kata sandi"
                                       class="w-full rounded-lg border border-garis bg-white pl-10 pr-10 py-2.5 text-sm text-tinta focus:outline-none focus:border-merah focus:ring-2 focus:ring-merah/20 @error('password_confirmation') border-merah @enderror">
                                <button type="button" onclick="togglePwd('reg_password_confirmation')"
                                        aria-label="Tampilkan atau sembunyikan kata sandi"
                                        class="absolute inset-y-0 right-3 flex items-center text-abu hover:text-accent-strong">
                                    <x-icon name="eye" />
                                </button>
                            </div>
                            @error('password_confirmation')
                                <p class="mt-1 text-xs text-accent-strong">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="w-full flex items-center justify-center bg-merah hover:bg-merah-dark text-white font-bold py-2.5 rounded-full transition">
                            Daftar
                        </button>

                        <p class="text-center text-sm text-abu pt-1">
                            Sudah punya akun?
                            <button type="button" onclick="switchTab('login')"
                                    class="text-accent-strong font-bold hover:underline">
                                Masuk
                            </button>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function switchTab(tab) {
        const login = document.getElementById('panelLogin');
        const reg = document.getElementById('panelRegister');
        const btnL = document.getElementById('btnLogin');
        const btnR = document.getElementById('btnRegister');

        if (tab === 'login') {
            login.classList.remove('hidden');
            reg.classList.add('hidden');
            btnL.classList.add('bg-merah', 'text-white');
            btnL.classList.remove('text-abu');
            btnR.classList.remove('bg-merah', 'text-white');
            btnR.classList.add('text-abu');
        } else {
            reg.classList.remove('hidden');
            login.classList.add('hidden');
            btnR.classList.add('bg-merah', 'text-white');
            btnR.classList.remove('text-abu');
            btnL.classList.remove('bg-merah', 'text-white');
            btnL.classList.add('text-abu');
        }
    }

    function togglePwd(inputId) {
        const input = document.getElementById(inputId);
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
    }

    const urlParams = new URLSearchParams(window.location.search);
    const shouldShowRegister = urlParams.get('tab') === 'register'
        @if ($errors->hasAny(['name']))
            || true
        @endif
        ;
    if (shouldShowRegister) {
        switchTab('register');
    }
</script>
</body>
</html>
