<x-app-layout>

{{-- BAGIAN 1: HERO (Kiri: Judul & CTA, Kanan: Carousel Sorotan dari Database) --}}
{{-- BAGIAN 1: HERO SLIDER PRESENTASI (3 slide, Slide 1 aktif) --}}
<section class="hero-slider" aria-label="Pengenalan NihonLink" aria-roledescription="carousel" data-hero-slider>
    <div class="hero-slider__viewport" data-hero-viewport>
        <div class="hero-slider__track" data-hero-track aria-live="off">

            {{-- Slide 1: Pembuka --}}
            <article class="hero-slide is-active" data-hero-slide aria-hidden="false">
                <div class="hero-slide__inner hero-slide__inner--intro">
                    <div class="hero-slide__visual">
                        <div class="hero-slide__panel" aria-hidden="true"></div>
                        <img
                            class="hero-slide__character"
                            src="{{ asset('images/karakter.png') }}"
                            alt="Karakter maskot NihonLink"
                            width="768"
                            height="1024"
                            loading="eager"
                            fetchpriority="high"
                            decoding="async"
                        >
                    </div>

                    <div class="hero-slide__copy">
                        <p class="hero-slide__eyebrow">NihonLink</p>
                        <h1 class="hero-slide__title">
                            <span class="hero-slide__title-line">Peta Komunitas &amp; Lokasi</span>
                            <span class="hero-slide__title-line">Subkultur Jepang</span>
                        </h1>
                        <p class="hero-slide__lead">
                            Cari toko merchandise, studio cosplay, kuliner, dan jadwal event anime terdekat di kotamu.
                        </p>
                        <div class="hero-slide__actions">
                            <a class="btn btn--primary btn--pill btn--lg" href="#peta">
                                <x-icon name="map" />
                                <span>Jelajahi Peta</span>
                            </a>
                            <a class="btn btn--outline btn--pill btn--lg" href="#event">
                                <x-icon name="calendar" />
                                <span>Lihat Event</span>
                            </a>
                        </div>
                    </div>
                </div>
            </article>

            {{-- Slide 2: Rekomendasi Tempat --}}
            @php
                $recommendedPlaces = $places
                    ->sortByDesc(fn ($p) => (($p->likes_count ?? 0) * 1000) + (($p->reviews_avg_rating ?? 0) * 20) + ($p->reviews_count ?? 0))
                    ->take(5)
                    ->values();
                $placePlaceholders = [
                    'cosplay' => asset('images/placeholders/cosplay.svg'),
                    'event' => asset('images/placeholders/event.svg'),
                    'komunitas' => asset('images/placeholders/komunitas.svg'),
                    'merchandise' => asset('images/placeholders/merchandise.svg'),
                    'anime' => asset('images/placeholders/anime.svg'),
                    'kuliner' => asset('images/placeholders/kuliner.svg'),
                    'toko' => asset('images/placeholders/toko.svg'),
                ];
                $defaultPlacePlaceholder = asset('images/placeholders/default.svg');
            @endphp
            <article class="hero-slide hero-slide--reco" data-hero-slide aria-hidden="true">
                <div class="hero-slide__inner hero-slide__inner--reco">
                    <div class="hero-reco__intro">
                        <p class="hero-reco__eyebrow">Pilihan komunitas</p>
                        <h2 class="hero-reco__title">Rekomendasi<br>Tempat</h2>
                        <p class="hero-reco__lead">Tempat favorit komunitas Jepang di sekitarmu, dari toko hingga spot kumpul.</p>
                    </div>

                    <div class="hero-reco__cards-wrap">
                        @if ($recommendedPlaces->isEmpty())
                            <div class="hero-reco__empty">
                                <div class="hero-reco__empty-icon" aria-hidden="true">
                                    <x-icon name="map-pin" />
                                </div>
                                <p class="hero-reco__empty-title">Belum ada tempat</p>
                                <p class="hero-reco__empty-text">Rekomendasi akan muncul setelah ada tempat yang disetujui.</p>
                                <a class="btn btn--primary btn--pill btn--sm" href="#peta">
                                    <x-icon name="map" />
                                    <span>Ke peta</span>
                                </a>
                            </div>
                        @else
                            <div class="hero-reco__viewport" data-reco-viewport>
                                <div class="hero-reco__track" data-reco-track>
                                    @foreach ($recommendedPlaces as $index => $place)
                                        @php
                                            $catKey = strtolower(trim((string) $place->category));
                                            $catSlug = strtolower(str_replace(' ', '_', (string) $place->category));
                                            $fallbackImg = $placePlaceholders[$catKey] ?? $placePlaceholders[$catSlug] ?? $defaultPlacePlaceholder;
                                            $cardImg = $place->image ? $place->image_url : $fallbackImg;
                                            $placeName = $place->name;
                                            $city = 'Indonesia';
                                            $rating = (float) ($place->reviews_avg_rating ?? 0);
                                            $reviewCount = (int) ($place->reviews_count ?? 0);
                                        @endphp
                                        <article
                                            class="hero-reco-card {{ $index === 0 ? 'is-active' : '' }}"
                                            data-reco-card
                                            data-reco-index="{{ $index }}"
                                            aria-label="{{ $placeName }}"
                                        >
                                            <div class="hero-reco-card__media">
                                                <img
                                                    class="hero-reco-card__img"
                                                    src="{{ $cardImg }}"
                                                    alt="{{ $placeName }}"
                                                    loading="lazy"
                                                    onerror="this.onerror=null;this.src='{{ $fallbackImg }}'"
                                                >
                                                <div class="hero-reco-card__overlay" aria-hidden="true"></div>
                                                <span class="hero-reco-card__badge">{{ ucfirst($place->category) }}</span>
                                                <div class="hero-reco-card__body">
                                                    <h3 class="hero-reco-card__name">{{ $placeName }}</h3>
                                                    <p class="hero-reco-card__meta">
                                                        <span class="hero-reco-card__city">
                                                            <x-icon name="map-pin" />
                                                            <span>{{ $city }}</span>
                                                        </span>
                                                        @if ($reviewCount > 0)
                                                            <span class="hero-reco-card__rating">
                                                                <x-icon name="star" class="nl-icon nl-icon--star" />
                                                                <span>{{ number_format($rating, 1) }} ({{ $reviewCount }})</span>
                                                            </span>
                                                        @endif
                                                    </p>
                                                    <a
                                                        href="#peta"
                                                        class="hero-reco-card__cta"
                                                        data-fly-to="{{ $place->id }}"
                                                        aria-label="Lihat {{ $placeName }} di peta"
                                                    >
                                                        <span>Lihat di peta</span>
                                                        <x-icon name="arrow-right" />
                                                    </a>
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </article>

            {{-- Slide 3: Event Unggulan --}}
            @php
                $eventPlaces = $places
                    ->filter(fn ($p) => strtolower(trim((string) $p->category)) === 'event')
                    ->sortByDesc(fn ($p) => $p->created_at ? $p->created_at->timestamp : 0)
                    ->values();

                $featuredEvent = $eventPlaces->first();
                $featuredEventStatus = null;
                $featuredEventStatusLabel = null;
                $featuredEventDate = null;
                $featuredEventLocation = 'Indonesia';
                $featuredEventDesc = '';
                $featuredEventImage = null;

                if ($featuredEvent) {
                    $isRecent = $featuredEvent->created_at
                        ? $featuredEvent->created_at->greaterThanOrEqualTo(now()->subDays(30))
                        : false;
                    $featuredEventStatus = $isRecent ? 'ongoing' : 'upcoming';
                    $featuredEventStatusLabel = $isRecent ? 'Sedang berlangsung' : 'Akan datang';
                    $featuredEventDate = $featuredEvent->created_at
                        ? $featuredEvent->created_at->locale('id')->translatedFormat('d F Y')
                        : 'Jadwal menyusul';
                    $featuredEventDesc = trim((string) ($featuredEvent->description ?? ''));
                    $featuredEventImage = $featuredEvent->image
                        ? $featuredEvent->image_url
                        : asset('images/placeholders/event.svg');
                }
            @endphp
            <article class="hero-slide hero-slide--event" data-hero-slide aria-hidden="true">
                <div class="hero-slide__inner hero-slide__inner--event">
                    @if (! $featuredEvent)
                        <div class="hero-event__empty">
                            <div class="hero-reco__empty-icon" aria-hidden="true">
                                <x-icon name="calendar" />
                            </div>
                            <p class="hero-reco__empty-title">Belum ada event</p>
                            <p class="hero-reco__empty-text">Event komunitas Jepang akan tampil di sini saat sudah tersedia.</p>
                            <a class="btn btn--primary btn--pill btn--sm" href="#peta">
                                <x-icon name="map" />
                                <span>Ke peta</span>
                            </a>
                        </div>
                    @else
                        <div class="hero-event__panel">
                            <p class="hero-event__eyebrow">Event unggulan</p>
                            <span class="hero-event__status hero-event__status--{{ $featuredEventStatus }}">
                                <span class="hero-event__status-dot" aria-hidden="true"></span>
                                <span>{{ $featuredEventStatusLabel }}</span>
                            </span>
                            <h2 class="hero-event__title">{{ $featuredEvent->name }}</h2>
                            <div class="hero-event__meta">
                                <span class="hero-event__meta-item">
                                    <x-icon name="calendar" />
                                    <span>{{ $featuredEventDate }}</span>
                                </span>
                                <span class="hero-event__meta-item">
                                    <x-icon name="map-pin" />
                                    <span>{{ $featuredEventLocation }}</span>
                                </span>
                            </div>
                            <p class="hero-event__desc">
                                {{ $featuredEventDesc !== '' ? \Illuminate\Support\Str::limit($featuredEventDesc, 110) : 'Lihat detail event ini dan temukan lokasinya langsung di peta komunitas.' }}
                            </p>
                            <a
                                href="#peta"
                                class="btn btn--primary btn--pill hero-event__btn"
                                data-fly-to="{{ $featuredEvent->id }}"
                                aria-label="Lihat detail event {{ $featuredEvent->name }} di peta"
                            >
                                <span>Detail event</span>
                                <x-icon name="arrow-right" />
                            </a>
                        </div>

                        <div class="hero-event__visual" aria-hidden="true">
                            <div class="hero-event__block"></div>
                            <img
                                class="hero-event__character"
                                src="{{ asset('images/karakter.png') }}"
                                alt=""
                                width="768"
                                height="1024"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                    @endif
                </div>
            </article>

        </div>
    </div>

    <div class="hero-slider__controls">
        <div class="hero-slider__buttons">
            <button type="button" class="hero-slider__nav" data-hero-prev aria-label="Slide sebelumnya">
                <x-icon name="arrow-left" />
                <span>Sebelumnya</span>
            </button>
            <button type="button" class="hero-slider__nav" data-hero-next aria-label="Slide berikutnya">
                <span>Berikutnya</span>
                <x-icon name="arrow-right" />
            </button>
        </div>

        <div class="hero-slider__dots" role="tablist" aria-label="Pilih slide">
            <button type="button" class="hero-slider__dot is-active" data-hero-dot="0" role="tab" aria-selected="true" aria-label="Slide 1: Pembuka"></button>
            <button type="button" class="hero-slider__dot" data-hero-dot="1" role="tab" aria-selected="false" aria-label="Slide 2"></button>
            <button type="button" class="hero-slider__dot" data-hero-dot="2" role="tab" aria-selected="false" aria-label="Slide 3"></button>
        </div>
    </div>
</section>

{{-- SECTION PETA INTERAKTIF --}}
<section id="peta" class="section-map-full" aria-label="Peta interaktif NihonLink">
    <div class="map-full-layout">
        <div class="map-full-container" role="application" aria-label="Peta interaktif NihonLink">
            <div id="map"></div>
        </div>

        <aside
            id="map-sidebar"
            class="map-sidebar"
            aria-label="Panel daftar lokasi"
        >
            <div class="map-sidebar__handle" id="sidebar-handle" aria-hidden="true">
                <div class="map-sidebar__handle-bar"></div>
            </div>

            <div class="map-sidebar__header">
                <h2 class="map-sidebar__title">
                    <x-icon name="map-pin" />
                    <span>Rekomendasi Tempat</span>
                </h2>

                <div class="search-wrapper">
                    <span class="search-icon" aria-hidden="true">
                        <x-icon name="search" />
                    </span>
                    <input
                        id="location-search"
                        type="search"
                        class="search-input"
                        placeholder="Cari nama tempat atau kota..."
                        aria-label="Cari lokasi"
                        autocomplete="off"
                    >
                </div>

                @php
                    $baseChips = [
                        'cosplay' => ['label' => 'Cosplay', 'icon' => 'camera'],
                        'event' => ['label' => 'Event', 'icon' => 'calendar'],
                        'komunitas' => ['label' => 'Komunitas', 'icon' => 'users'],
                        'merchandise' => ['label' => 'Merchandise', 'icon' => 'shopping-bag'],
                        'anime' => ['label' => 'Anime', 'icon' => 'clapperboard'],
                        'kuliner' => ['label' => 'Kuliner', 'icon' => 'utensils'],
                        'toko' => ['label' => 'Toko', 'icon' => 'store'],
                    ];
                @endphp

                <div class="filter-chips" role="group" aria-label="Filter kategori">
                    <button class="chip active" data-filter="semua" data-label="Semua" aria-pressed="true" type="button">
                        <x-icon name="compass" />
                        <span>Semua</span>
                    </button>
                    @foreach($baseChips as $slug => $chip)
                        <button class="chip" data-filter="{{ $slug }}" data-label="{{ $chip['label'] }}" aria-pressed="false" type="button">
                            <x-icon :name="$chip['icon']" />
                            <span>{{ $chip['label'] }}</span>
                        </button>
                    @endforeach

                    @foreach($categories as $cat)
                        @php
                            $catSlug = strtolower(str_replace(' ', '_', $cat));
                        @endphp
                        @if(!array_key_exists($catSlug, $baseChips))
                            <button class="chip" data-filter="{{ $catSlug }}" data-label="{{ ucfirst($cat) }}" aria-pressed="false" type="button">
                                <x-icon name="map-pin" />
                                <span>{{ ucfirst($cat) }}</span>
                            </button>
                        @endif
                    @endforeach
                </div>
            </div>

            <div
                id="location-list"
                class="map-sidebar__list"
                role="list"
                aria-label="Daftar lokasi"
                aria-live="polite"
            >
                @for($i = 0; $i < 4; $i++)
                <div class="skeleton-card" aria-hidden="true">
                    <div class="skeleton skeleton--thumb"></div>
                    <div class="skeleton-card__lines">
                        <div class="skeleton skeleton--tag"></div>
                        <div class="skeleton skeleton--title"></div>
                        <div class="skeleton skeleton--text"></div>
                        <div class="skeleton skeleton--text skeleton--text-short"></div>
                    </div>
                </div>
                @endfor
            </div>
        </aside>
    </div>
</section>

{{-- BAGIAN 3: SECTION EVENT (Gaya Slide 2 Referensi) --}}
<section id="event" class="section-events" aria-label="Event Subkultur Jepang">
    @php
        $eventItems = [
            [
                'name' => 'Tegal Matsuri 2026',
                'status' => 'ongoing',
                'status_label' => 'Sedang berlangsung',
                'date' => '7â€“8 Desember 2026',
                'city' => 'Tegal, Indonesia',
                'poster' => asset('images/events/tegal-matsuri.svg'),
            ],
            [
                'name' => 'Coswalk Semarang Fest',
                'status' => 'ongoing',
                'status_label' => 'Sedang berlangsung',
                'date' => '7 Desember 2026',
                'city' => 'Semarang, Indonesia',
                'poster' => asset('images/events/coswalk-semarang.svg'),
            ],
            [
                'name' => 'Jakarta Anikura Night',
                'status' => 'ongoing',
                'status_label' => 'Sedang berlangsung',
                'date' => '7â€“9 Desember 2026',
                'city' => 'Jakarta, Indonesia',
                'poster' => asset('images/events/jakarta-anikura.svg'),
            ],
            [
                'name' => 'Bandung Sakura Matsuri',
                'status' => 'coming',
                'status_label' => 'Akan datang',
                'date' => '20â€“21 Februari 2027',
                'city' => 'Bandung, Indonesia',
                'poster' => asset('images/events/bandung-sakura.svg'),
            ],
            [
                'name' => 'Coswalk Competition Surabaya',
                'status' => 'coming',
                'status_label' => 'Akan datang',
                'date' => '6 Maret 2027',
                'city' => 'Surabaya, Indonesia',
                'poster' => asset('images/events/coswalk-surabaya.svg'),
            ],
            [
                'name' => 'Yogyakarta Anime Gathering',
                'status' => 'coming',
                'status_label' => 'Akan datang',
                'date' => '14 Maret 2027',
                'city' => 'Yogyakarta, Indonesia',
                'poster' => asset('images/events/jogja-gathering.svg'),
            ],
        ];
    @endphp

    <div class="event-showcase">
        {{-- Panel kiri miring bergradien merah + karakter berlapis --}}
        <div class="event-panel-left">
            <div class="event-panel-left__bg" aria-hidden="true"></div>
            <div class="event-panel-left__header">
                <h2 class="event-panel-left__title">Event Subkultur Jepang</h2>
                <p class="event-panel-left__subtitle">
                    Jadwal festival, lomba cosplay, dan kumpul komunitas yang sedang berlangsung maupun yang akan datang.
                </p>
            </div>
            <div class="event-panel-left__character-wrap" aria-hidden="true">
                <img
                    class="event-panel-left__character"
                    src="{{ asset('images/karakter.png') }}"
                    alt=""
                    width="768"
                    height="1024"
                    loading="lazy"
                >
            </div>
        </div>

        {{-- Sisi kanan latar krem: carousel kartu tinggi bersudut bulat --}}
        <div class="event-carousel-area">
            <div
                class="event-carousel"
                data-event-carousel
                tabindex="0"
                role="region"
                aria-roledescription="carousel"
                aria-label="Carousel event subkultur Jepang"
            >
                <div class="event-carousel__viewport" data-event-viewport>
                    <div class="event-carousel__track" data-event-track>
                        @foreach($eventItems as $index => $event)
                            <article
                                class="event-card {{ $index === 0 ? 'is-active' : '' }}"
                                data-event-card
                                aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                            >
                                <div class="event-card__poster-wrap">
                                    <img
                                        class="event-card__poster"
                                        src="{{ $event['poster'] }}"
                                        alt="Poster {{ $event['name'] }}"
                                        loading="lazy"
                                    >
                                </div>
                                <div class="event-card__body">
                                    <span class="event-card__status event-card__status--{{ $event['status'] }}">
                                        @if($event['status'] === 'ongoing')
                                            <span class="event-card__status-dot" aria-hidden="true"></span>
                                        @endif
                                        <span>{{ $event['status_label'] }}</span>
                                    </span>
                                    <h3 class="event-card__title">{{ $event['name'] }}</h3>
                                    <div class="event-card__meta">
                                        <span class="event-card__meta-item">
                                            <x-icon name="calendar" />
                                            <span>{{ $event['date'] }}</span>
                                        </span>
                                        <span class="event-card__meta-item">
                                            <x-icon name="map-pin" />
                                            <span>{{ $event['city'] }}</span>
                                        </span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                <div class="event-carousel__controls">
                    <div class="event-carousel__buttons">
                        <button type="button" class="event-carousel__btn" data-event-prev>
                            Sebelumnya
                        </button>
                        <button type="button" class="event-carousel__btn" data-event-next>
                            Berikutnya
                        </button>
                    </div>

                    <div class="event-carousel__dots" role="tablist" aria-label="Pilih slide event">
                        @foreach($eventItems as $index => $event)
                            <button
                                type="button"
                                class="event-carousel__dot {{ $index === 0 ? 'is-active' : '' }}"
                                data-event-dot="{{ $index }}"
                                role="tab"
                                aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                aria-label="Event {{ $index + 1 }}: {{ $event['name'] }}"
                            ></button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- SECTION TENTANG --}}
<section id="tentang" class="section-about">
    <div class="section-about__inner">
        <div class="section-about__content">
            <h2 class="section-title">Tentang NihonLink</h2>
            <p class="about-lead">
                NihonLink mengumpulkan lokasi hobi dan subkultur Jepang di Indonesiaâ€”mulai dari toko merchandise, kedai kuliner, studio cosplay, sampai acara komunitasâ€”supaya kamu mudah melihat sebaran dan arahnya.
            </p>

            <ul class="about-features" role="list">
                <li class="about-feature">
                    <span class="about-feature__icon" aria-hidden="true">
                        <x-icon name="map" />
                    </span>
                    <div>
                        <strong>Peta dan Penunjuk Arah</strong>
                        <p>Lihat titik lokasi di berbagai kota dan buka rute langsung melalui Google Maps.</p>
                    </div>
                </li>
                <li class="about-feature">
                    <span class="about-feature__icon" aria-hidden="true">
                        <x-icon name="heart" />
                    </span>
                    <div>
                        <strong>Simpan Lokasi dan Ulasan</strong>
                        <p>Simpan tempat yang ingin dikunjungi dan bagikan catatan pengalamanmu untuk pengunjung lain.</p>
                    </div>
                </li>
                <li class="about-feature">
                    <span class="about-feature__icon" aria-hidden="true">
                        <x-icon name="search" />
                    </span>
                    <div>
                        <strong>Saring Kategori</strong>
                        <p>Cari berdasarkan nama tempat atau saring kategori seperti Cosplay, Event, Kuliner, dan Toko.</p>
                    </div>
                </li>
            </ul>

            @guest
            <div class="about-cta">
                <p class="about-cta__text">Masuk untuk menyimpan lokasi, menulis ulasan, atau mengajukan tempat baru.</p>
                <div class="about-cta__buttons">
                    <a href="{{ url('/register') }}" class="btn btn--primary btn--pill btn--lg">
                        <x-icon name="user-plus" />
                        <span>Daftar</span>
                    </a>
                    <a href="{{ url('/login') }}" class="btn btn--outline btn--pill btn--lg">
                        <span>Masuk</span>
                    </a>
                </div>
            </div>
            @endguest

            @auth
            <div class="about-cta">
                <div class="about-cta__buttons">
                    <a href="{{ url('/dashboard') }}" class="btn btn--primary btn--pill btn--lg">
                        <x-icon name="layout-dashboard" />
                        <span>Buka dashboard</span>
                    </a>
                    @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.places.pending') }}" class="btn btn--outline btn--pill btn--lg">
                        <x-icon name="clipboard-check" />
                        <span>Tinjau pengajuan</span>
                    </a>
                    <a href="{{ route('admin.places.index') }}" class="btn btn--outline btn--pill btn--lg">
                        <x-icon name="list" />
                        <span>Kelola tempat</span>
                    </a>
                    @else
                    <a href="{{ route('places.create') }}" class="btn btn--outline btn--pill btn--lg">
                        <x-icon name="plus" />
                        <span>Ajukan lokasi</span>
                    </a>
                    @endif
                </div>
            </div>
            @endauth
        </div>

        <aside class="section-about__aside" aria-label="Panduan kontribusi lokasi">
            <h3 class="about-guide__title">Cara menambahkan lokasi baru</h3>
            <ul class="about-guide__list" role="list">
                <li>
                    <x-icon name="user" />
                    <span>Masuk dengan akunmu, lalu buka halaman Ajukan Lokasi dari menu akun atau dashboard.</span>
                </li>
                <li>
                    <x-icon name="map-pin" />
                    <span>Isi nama tempat, kategori, deskripsi singkat, dan tandai titik koordinatnya pada peta.</span>
                </li>
                <li>
                    <x-icon name="check" />
                    <span>Admin akan memeriksa pengajuan sebelum lokasi ditampilkan di peta publik.</span>
                </li>
            </ul>
        </aside>
    </div>
</section>

@push('scripts')
@php
    $mappedPlaces = $places->map(function ($p) {
        return [
            'id' => $p->id,
            'nama' => $p->name,
            'kategori' => strtolower($p->category),
            'lat' => (float) $p->latitude,
            'lng' => (float) $p->longitude,
            'kota' => 'Indonesia',
            'deskripsi' => $p->description ?? '',
            'jumlah_like' => (int) ($p->likes_count ?? 0),
            'image' => $p->image ?? null,
            'image_url' => $p->image ? $p->image_url : null,
            'rating' => (float) ($p->reviews_avg_rating ?? 0),
            'review_count' => (int) ($p->reviews_count ?? 0),
            'review_url' => route('places.reviews.create', $p),
        ];
    })->values()->all();
@endphp
<div
    id="jmap-page-data"
    hidden
    data-places="{{ json_encode($mappedPlaces) }}"
    @auth
        data-liked-ids="{{ json_encode(auth()->user()->placeLikes()->pluck('place_id')->map(fn ($id) => (string) $id)) }}"
        data-like-url="{{ route('places.like.toggle', ['place' => '__PLACE_ID__']) }}"
    @else
        data-liked-ids="[]"
        data-like-url=""
    @endauth
></div>
<script>
    const pageData = document.getElementById('jmap-page-data');
    window.jmapPlaces = JSON.parse(pageData.dataset.places);
    window.jmapLikedIds = JSON.parse(pageData.dataset.likedIds);
    window.jmapLikeUrlTemplate = pageData.dataset.likeUrl || null;
</script>
@endpush

</x-app-layout>
