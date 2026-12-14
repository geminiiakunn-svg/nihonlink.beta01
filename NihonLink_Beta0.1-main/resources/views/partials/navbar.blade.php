<header id="navbar" class="navbar" role="banner">
    <nav class="navbar__inner" aria-label="Navigasi utama">

        <a href="{{ url('/') }}" class="navbar__logo" aria-label="Beranda NihonLink">
            <img
                src="{{ asset('images/nihonlink-logo.png.png') }}"
                alt="NihonLink"
                class="navbar__logo-img"
                width="32"
                height="32"
            >
            <span class="navbar__logo-text">NihonLink</span>
        </a>

        <ul class="navbar__links" role="list">
            <li><a href="{{ url('/') }}#peta" class="navbar__link">Peta</a></li>
            <li><a href="{{ url('/') }}#event" class="navbar__link">Event</a></li>
            <li><a href="{{ url('/') }}#tentang" class="navbar__link">Tentang</a></li>
        </ul>

        <div class="navbar__actions">
            @include('partials.theme-toggle', ['class' => ''])

            @guest
                <a href="{{ url('/login') }}" class="btn btn--outline btn--pill btn--sm">Masuk</a>
                <a href="{{ url('/register') }}" class="btn btn--primary btn--pill btn--sm">Daftar</a>
            @else
                <div class="navbar__user" id="navbar-user-menu">
                    <button
                        class="navbar__avatar"
                        id="navbar-avatar-btn"
                        aria-label="Menu akun {{ auth()->user()->name }}"
                        aria-expanded="false"
                        aria-haspopup="true"
                        type="button"
                    >
                        <span class="navbar__avatar-initials" aria-hidden="true">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <x-icon name="chevron-down" />
                    </button>

                    <div class="navbar__dropdown" id="navbar-dropdown" role="menu" aria-hidden="true">
                        <div class="navbar__dropdown-header">
                            <p class="navbar__dropdown-name">{{ auth()->user()->name }}</p>
                            <p class="navbar__dropdown-email">{{ auth()->user()->email }}</p>
                        </div>
                        <div class="navbar__dropdown-divider"></div>

                        <a href="{{ url('/') }}#peta" class="navbar__dropdown-item" role="menuitem">
                            <x-icon name="map" />
                            <span>Lihat peta</span>
                        </a>
                        <a href="{{ url('/dashboard') }}" class="navbar__dropdown-item" role="menuitem">
                            <x-icon name="layout-dashboard" />
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="navbar__dropdown-item" role="menuitem">
                            <x-icon name="user" />
                            <span>Profil</span>
                        </a>

                        @if(auth()->user()->role === 'admin')
                        <div class="navbar__dropdown-divider"></div>
                        <a href="{{ route('admin.places.pending') }}" class="navbar__dropdown-item" role="menuitem">
                            <x-icon name="clipboard-check" />
                            <span>Tinjau pengajuan</span>
                        </a>
                        <a href="{{ route('admin.places.index') }}" class="navbar__dropdown-item" role="menuitem">
                            <x-icon name="list" />
                            <span>Kelola tempat</span>
                        </a>
                        @else
                        <div class="navbar__dropdown-divider"></div>
                        <a href="{{ route('places.create') }}" class="navbar__dropdown-item" role="menuitem">
                            <x-icon name="plus" />
                            <span>Ajukan lokasi</span>
                        </a>
                        @endif

                        <div class="navbar__dropdown-divider"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="navbar__dropdown-item navbar__dropdown-item--danger" role="menuitem">
                                <x-icon name="log-out" />
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endguest
        </div>

        <button
            id="navbar-toggle"
            class="navbar__hamburger"
            aria-label="Buka menu navigasi"
            aria-expanded="false"
            aria-controls="navbar-mobile-menu"
            type="button"
        >
            <x-icon name="menu" />
        </button>
    </nav>

    <div id="navbar-mobile-menu" class="navbar__mobile" aria-hidden="true" role="dialog" aria-label="Menu navigasi mobile">
        <ul role="list">
            <li>
                <a href="{{ url('/') }}#peta" class="navbar__mobile-link">
                    <x-icon name="map" />
                    <span>Peta</span>
                </a>
            </li>
            <li>
                <a href="{{ url('/') }}#event" class="navbar__mobile-link">
                    <x-icon name="calendar" />
                    <span>Event</span>
                </a>
            </li>
            <li>
                <a href="{{ url('/') }}#tentang" class="navbar__mobile-link">
                    <x-icon name="info" />
                    <span>Tentang</span>
                </a>
            </li>
            <li>
                @include('partials.theme-toggle', [
                    'class' => 'navbar__mobile-link theme-toggle--mobile',
                    'withLabel' => true,
                ])
            </li>

            @guest
                <li>
                    <a href="{{ url('/login') }}" class="navbar__mobile-link">
                        <x-icon name="log-in" />
                        <span>Masuk</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/register') }}" class="navbar__mobile-link navbar__mobile-link--primary">
                        <x-icon name="user-plus" />
                        <span>Daftar</span>
                    </a>
                </li>
            @else
                <li>
                    <a href="{{ url('/dashboard') }}" class="navbar__mobile-link">
                        <x-icon name="layout-dashboard" />
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('profile.edit') }}" class="navbar__mobile-link">
                        <x-icon name="user" />
                        <span>Profil</span>
                    </a>
                </li>
                @if(auth()->user()->role === 'admin')
                <li>
                    <a href="{{ route('admin.places.pending') }}" class="navbar__mobile-link">
                        <x-icon name="clipboard-check" />
                        <span>Tinjau pengajuan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.places.index') }}" class="navbar__mobile-link">
                        <x-icon name="list" />
                        <span>Kelola tempat</span>
                    </a>
                </li>
                @else
                <li>
                    <a href="{{ route('places.create') }}" class="navbar__mobile-link">
                        <x-icon name="plus" />
                        <span>Ajukan lokasi</span>
                    </a>
                </li>
                @endif
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="navbar__mobile-link navbar__mobile-link--danger">
                            <x-icon name="log-out" />
                            <span>Keluar</span>
                        </button>
                    </form>
                </li>
            @endauth
        </ul>
    </div>
</header>
