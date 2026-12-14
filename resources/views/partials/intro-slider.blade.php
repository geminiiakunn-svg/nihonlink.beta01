<section
    class="intro-slider"
    id="nihonlink-intro"
    aria-label="Pengenalan NihonLink"
    aria-roledescription="carousel"
    tabindex="0"
    data-intro-slider
>
    <a class="intro-slider__skip" href="#peta">
        Lewati ke Peta <span aria-hidden="true">↓</span>
    </a>

    <div class="intro-slider__track" data-intro-track>
        <article
            class="intro-slide intro-slide--hero"
            id="intro-slide-about"
            role="tabpanel"
            aria-roledescription="slide"
            aria-label="Slide 1 dari 4: Tentang NihonLink"
            aria-labelledby="intro-dot-about"
            data-intro-slide
        >
            <div class="intro-slide__inner intro-hero">
                <div class="intro-hero__visual" role="group" aria-label="Karakter anime untuk ilustrasi NihonLink">
                    <div class="intro-hero__characters">
                        <img
                            class="intro-character intro-character--team"
                            src="{{ asset('images/intro/anime-team.png') }}"
                            alt="Ilustrasi Toji, Naruto, dan Killua"
                            width="768"
                            height="1024"
                            fetchpriority="high"
                        >
                    </div>
                </div>
                <div class="intro-hero__copy">
                    <p class="intro-eyebrow">Peta Subkultur Jepang di Indonesia</p>
                    <h1 class="intro-title">NihonLink</h1>
                    <p class="intro-lead">
                        Temukan ruang untuk budaya Jepang di sekitarmu—mulai dari cosplay,
                        anime dan manga, event, komunitas, hingga merchandise.
                    </p>
                    <div class="intro-actions">
                        <a class="intro-button intro-button--primary" href="#peta">
                            Jelajahi Peta <span aria-hidden="true">↘</span>
                        </a>
                        <button class="intro-button intro-button--quiet" type="button" data-intro-next>
                            Lihat Fitur <span aria-hidden="true">→</span>
                        </button>
                    </div>
                </div>
                <p class="intro-slide__index" aria-hidden="true">01 / 04</p>
            </div>
        </article>

        <article
            class="intro-slide intro-slide--features"
            id="intro-slide-features"
            role="tabpanel"
            aria-roledescription="slide"
            aria-label="Slide 2 dari 4: Fitur utama"
            aria-labelledby="intro-dot-features"
            data-intro-slide
        >
            <div class="intro-slide__inner intro-features">
                <div class="intro-features__heading">
                    <p class="intro-eyebrow intro-eyebrow--light">Dirancang untuk eksplorasi</p>
                    <h2 class="intro-title intro-title--light">Fitur Utama</h2>
                    <p>Semua yang kamu perlukan untuk menemukan dan menjelajahi subkultur Jepang.</p>
                </div>
                <div class="intro-feature-grid">
                    <article class="intro-feature-card">
                        <span class="intro-feature-card__icon" aria-hidden="true"><i class="fas fa-map-location-dot"></i></span>
                        <h3>Peta Interaktif</h3>
                        <p>Jelajahi lokasi melalui peta dengan marker berdasarkan kategori.</p>
                    </article>
                    <article class="intro-feature-card">
                        <span class="intro-feature-card__icon" aria-hidden="true"><i class="fas fa-filter"></i></span>
                        <h3>Pencarian &amp; Filter</h3>
                        <p>Temukan cosplay, event, komunitas, merchandise, dan anime.</p>
                    </article>
                    <article class="intro-feature-card">
                        <span class="intro-feature-card__icon" aria-hidden="true"><i class="fas fa-list"></i></span>
                        <h3>Rekomendasi Tempat</h3>
                        <p>Jelajahi daftar lokasi melalui sidebar atau panel di ponsel.</p>
                    </article>
                    <article class="intro-feature-card">
                        <span class="intro-feature-card__icon" aria-hidden="true"><i class="fas fa-diamond-turn-right"></i></span>
                        <h3>Navigasi Praktis</h3>
                        <p>Buka petunjuk arah lokasi pilihanmu melalui Google Maps.</p>
                    </article>
                    <article class="intro-feature-card">
                        <span class="intro-feature-card__icon" aria-hidden="true"><i class="fas fa-heart"></i></span>
                        <h3>Like &amp; Ulasan</h3>
                        <p>Simpan tempat favorit dan bagikan pengalaman dengan pengguna lain.</p>
                    </article>
                </div>
                <p class="intro-slide__index" aria-hidden="true">02 / 04</p>
            </div>
        </article>

        <article
            class="intro-slide intro-slide--technology"
            id="intro-slide-technology"
            role="tabpanel"
            aria-roledescription="slide"
            aria-label="Slide 3 dari 4: Teknologi dan informasi"
            aria-labelledby="intro-dot-technology"
            data-intro-slide
        >
            <div class="intro-slide__inner intro-technology">
                <div class="intro-technology__copy">
                    <p class="intro-eyebrow">Dibangun untuk komunitas</p>
                    <h2 class="intro-title">Teknologi &amp; Informasi</h2>
                    <p class="intro-lead">
                        NihonLink menghubungkan informasi lokasi dengan peta yang mudah dijelajahi.
                    </p>
                    <div class="intro-tech-stack" aria-label="Teknologi yang digunakan">
                        <span>Laravel</span>
                        <span>Blade &amp; Vite</span>
                        <span>Leaflet.js</span>
                        <span>OpenStreetMap</span>
                        <span>AOS</span>
                    </div>
                    <aside class="intro-disclaimer">
                        <i class="fas fa-circle-info" aria-hidden="true"></i>
                        <p>NihonLink hanyalah wadah informasi. Navigasi dan rute dibuka melalui Google Maps.</p>
                    </aside>
                </div>
                <div class="intro-technology__visual" aria-hidden="true">
                    <img
                        src="{{ asset('images/intro/route-map-placeholder.svg') }}"
                        alt=""
                        width="600"
                        height="500"
                        loading="lazy"
                    >
                </div>
                <p class="intro-slide__index" aria-hidden="true">03 / 04</p>
            </div>
        </article>

        <article
            class="intro-slide intro-slide--team"
            id="intro-slide-team"
            role="tabpanel"
            aria-roledescription="slide"
            aria-label="Slide 4 dari 4: Tim pengembang"
            aria-labelledby="intro-dot-team"
            data-intro-slide
        >
            <div class="intro-slide__inner intro-team">
                <p class="intro-eyebrow">Dibuat bersama, untuk komunitas</p>
                <h2 class="intro-title">Tim Pengembang</h2>
                <p class="intro-lead">Kenalan dengan tim di balik NihonLink 2026.</p>

                <div class="intro-team-grid">
                    <article class="intro-team-card">
                        <span class="intro-team-card__number">01</span>
                        <h3>Najwa Alief Nurshifa</h3>
                        <p>Frontend Developer</p>
                    </article>
                    <article class="intro-team-card">
                        <span class="intro-team-card__number">02</span>
                        <h3>Apri Yoda Pratama</h3>
                        <p>Backend Developer</p>
                    </article>
                    <article class="intro-team-card">
                        <span class="intro-team-card__number">03</span>
                        <h3>Eka Nurbella</h3>
                        <p>UI/UX Designer</p>
                    </article>
                    <article class="intro-team-card">
                        <span class="intro-team-card__number">04</span>
                        <h3>Wylson Marco Adelwin</h3>
                        <p>Data &amp; Research</p>
                    </article>
                </div>

                <a class="intro-button intro-button--primary intro-team__cta" href="#peta">
                    Masuk ke Peta Interaktif <span aria-hidden="true">↘</span>
                </a>
                <p class="intro-slide__index" aria-hidden="true">04 / 04</p>
            </div>
        </article>
    </div>

    <div class="intro-slider__controls" role="group" aria-label="Navigasi intro slider">
        <button class="intro-slider__arrow" type="button" data-intro-previous aria-label="Slide sebelumnya">
            <span aria-hidden="true">←</span>
        </button>
        <div class="intro-slider__pagination" role="tablist" aria-label="Pilih slide">
            <button id="intro-dot-about" type="button" role="tab" aria-label="Slide 1: Tentang NihonLink" aria-controls="intro-slide-about" aria-selected="true" aria-current="true" class="active" data-intro-dot="0"></button>
            <button id="intro-dot-features" type="button" role="tab" aria-label="Slide 2: Fitur utama" aria-controls="intro-slide-features" aria-selected="false" aria-current="false" data-intro-dot="1"></button>
            <button id="intro-dot-technology" type="button" role="tab" aria-label="Slide 3: Teknologi dan informasi" aria-controls="intro-slide-technology" aria-selected="false" aria-current="false" data-intro-dot="2"></button>
            <button id="intro-dot-team" type="button" role="tab" aria-label="Slide 4: Tim pengembang" aria-controls="intro-slide-team" aria-selected="false" aria-current="false" data-intro-dot="3"></button>
        </div>
        <button class="intro-slider__arrow" type="button" data-intro-next-button aria-label="Slide berikutnya">
            <span aria-hidden="true">→</span>
        </button>
    </div>
</section>