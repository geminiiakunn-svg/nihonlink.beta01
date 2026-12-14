<footer class="footer" role="contentinfo">
    <div class="footer__inner">
        <div class="footer__brand">
            <a href="{{ url('/') }}" class="footer__logo" aria-label="Beranda NihonLink">
                <img
                    src="{{ asset('images/nihonlink-logo.png.png') }}"
                    alt=""
                    width="28"
                    height="28"
                    class="navbar__logo-img"
                >
                <span>NihonLink</span>
            </a>
            <p class="footer__brand-desc">
                Peta komunitas subkultur Jepang di Indonesia: toko merchandise, studio cosplay, kuliner, komunitas, dan jadwal event.
            </p>
        </div>

        <nav class="footer__nav" aria-label="Tautan footer">
            <h3 class="footer__nav-title">Navigasi</h3>
            <ul role="list">
                <li><a href="{{ url('/') }}#peta" class="footer__nav-link">Lihat peta</a></li>
                <li><a href="{{ url('/') }}#event" class="footer__nav-link">Jadwal event</a></li>
                <li><a href="{{ route('places.index') }}" class="footer__nav-link">Daftar lokasi</a></li>
                @auth
                    <li><a href="{{ url('/dashboard') }}" class="footer__nav-link">Dashboard</a></li>
                    @if(auth()->user()->role === 'admin')
                    <li><a href="{{ route('admin.places.pending') }}" class="footer__nav-link">Tinjau pengajuan</a></li>
                    <li><a href="{{ route('admin.places.index') }}" class="footer__nav-link">Kelola tempat</a></li>
                    @else
                    <li><a href="{{ route('places.create') }}" class="footer__nav-link">Ajukan lokasi</a></li>
                    @endif
                @else
                    <li><a href="{{ url('/login') }}" class="footer__nav-link">Masuk</a></li>
                    <li><a href="{{ url('/register') }}" class="footer__nav-link">Daftar</a></li>
                @endauth
            </ul>
        </nav>

        <nav class="footer__nav" aria-label="Kategori lokasi">
            <h3 class="footer__nav-title">Kategori</h3>
            <ul role="list">
                <li><a href="{{ url('/') }}#peta" class="footer__nav-link" data-category-name="cosplay">Cosplay</a></li>
                <li><a href="{{ url('/') }}#peta" class="footer__nav-link" data-category-name="anime">Anime</a></li>
                <li><a href="{{ url('/') }}#peta" class="footer__nav-link" data-category-name="event">Event</a></li>
                <li><a href="{{ url('/') }}#peta" class="footer__nav-link" data-category-name="komunitas">Komunitas</a></li>
                <li><a href="{{ url('/') }}#peta" class="footer__nav-link" data-category-name="merchandise">Merchandise</a></li>
                <li><a href="{{ url('/') }}#peta" class="footer__nav-link" data-category-name="kuliner">Kuliner</a></li>
                <li><a href="{{ url('/') }}#peta" class="footer__nav-link" data-category-name="toko">Toko</a></li>
            </ul>
        </nav>
    </div>

    <div class="footer__bottom">
        <p>&copy; {{ date('Y') }} <strong>NihonLink</strong>. Peta subkultur Jepang di Indonesia.</p>
    </div>
</footer>
