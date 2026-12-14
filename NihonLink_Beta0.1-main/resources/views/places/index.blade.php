<x-app-layout>
    <x-slot name="header">
        <div class="place-list-heading">
            <h2 class="place-list-title">Daftar Lokasi</h2>
            <p>Daftar tempat subkultur Jepang yang sudah disetujui untuk tampil di peta.</p>
        </div>
    </x-slot>

    <section class="place-list-page">
        @if (session('status'))
            <div class="place-list-alert" role="status">{{ session('status') }}</div>
        @endif

        <div class="place-list-toolbar">
            <div>
                <h3>{{ $places->count() }} lokasi tersedia</h3>
                <p>Semua lokasi di bawah ini telah diperiksa admin.</p>
            </div>
            <div class="place-list-actions">
                <a href="{{ route('home') }}#peta" class="place-list-button place-list-button--secondary">Lihat peta</a>
                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.places.index') }}" class="place-list-button place-list-button--secondary">Kelola tempat</a>
                        <a href="{{ route('admin.places.create') }}" class="place-list-button place-list-button--primary">Tambah lokasi</a>
                    @else
                        <a href="{{ route('places.create') }}" class="place-list-button place-list-button--primary">Ajukan lokasi</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="place-list-button place-list-button--primary">Masuk untuk mengajukan</a>
                @endauth
            </div>
        </div>

        <div class="place-list-card">
            @if ($places->isEmpty())
                <div class="place-list-empty">
                    <h3>Belum ada lokasi untuk ditampilkan</h3>
                    <p>Lokasi yang disetujui admin akan muncul di daftar ini.</p>
                </div>
            @else
                @php
                    $placeholderCategories = ['cosplay', 'event', 'komunitas', 'merchandise', 'anime', 'kuliner', 'toko'];
                @endphp
                <div class="place-list-table-wrap">
                    <table class="place-list-table">
                        <thead>
                            <tr>
                                <th scope="col">Lokasi</th>
                                <th scope="col">Kategori</th>
                                <th scope="col">Koordinat</th>
                                <th scope="col">Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($places as $place)
                                @php
                                    $catSlug = strtolower(str_replace(' ', '_', $place->category));
                                    $placeholderPath = in_array($catSlug, $placeholderCategories, true)
                                        ? asset("images/placeholders/{$catSlug}.svg")
                                        : asset('images/placeholders/default.svg');
                                @endphp
                                <tr>
                                    <td>
                                        <div class="place-list-name-cell">
                                            <img
                                                class="place-list-photo"
                                                src="{{ $place->image ? $place->image_url : $placeholderPath }}"
                                                alt="Foto {{ $place->name }}"
                                                loading="lazy"
                                                onerror="this.onerror=null;this.src='{{ $placeholderPath }}'"
                                            >
                                            <div>
                                                <h4>{{ $place->name }}</h4>
                                                <span>Disetujui</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="place-list-category">{{ ucfirst($place->category) }}</span></td>
                                    <td>
                                        <a class="place-list-coordinates" href="https://www.google.com/maps?q={{ $place->latitude }},{{ $place->longitude }}" target="_blank" rel="noopener noreferrer">
                                            {{ number_format((float) $place->latitude, 5) }}, {{ number_format((float) $place->longitude, 5) }}
                                            <span>Buka di Google Maps</span>
                                        </a>
                                    </td>
                                    <td><p class="place-list-description">{{ $place->description ?: 'Belum ada deskripsi.' }}</p></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
