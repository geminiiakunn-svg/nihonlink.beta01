<x-app-layout>
    <x-slot name="header">
        <h2>{{ $isAdmin ? 'Dashboard Admin' : 'Dashboard Saya' }}</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="dashboard-alert dashboard-alert--success" role="status">{{ session('status') }}</div>
            @endif

            <section class="dashboard-welcome">
                <div class="dashboard-welcome__text">
                    <h3 class="dashboard-welcome__title">Halo, {{ auth()->user()->name }}</h3>
                    @if ($isAdmin)
                        <p class="dashboard-welcome__desc">Periksa pengajuan lokasi dari anggota sebelum ditampilkan di peta publik.</p>
                    @else
                        <p class="dashboard-welcome__desc">Ajukan lokasi baru dan pantau status pengajuanmu di sini.</p>
                    @endif
                </div>
                @unless ($isAdmin)
                    <a href="{{ route('places.create') }}" class="btn btn--primary btn--pill">
                        <x-icon name="plus" />
                        <span>Ajukan lokasi</span>
                    </a>
                @endunless
            </section>

            @if ($isAdmin)
                <section class="dashboard-card">
                    <div class="dashboard-card__header">
                        <h3 class="dashboard-card__title">Pengajuan menunggu persetujuan</h3>
                        <span class="dashboard-status-badge">{{ $pendingCount }} pengajuan</span>
                    </div>
                    <p class="dashboard-empty__desc" style="margin: 0 0 16px;">Periksa detail dan titik koordinat lokasi sebelum menyetujui.</p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.places.pending') }}" class="btn btn--primary btn--pill">Tinjau pengajuan</a>
                        <a href="{{ route('admin.places.index') }}" class="btn btn--outline btn--pill">Kelola tempat</a>
                    </div>
                </section>
            @else
                <section class="dashboard-card">
                    <div class="dashboard-card__header">
                        <h3 class="dashboard-card__title">Pengajuan Lokasi Saya</h3>
                        <span class="text-sm text-abu">{{ $places->count() }} pengajuan</span>
                    </div>
                    @php($statusLabel = ['pending' => 'Menunggu persetujuan', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'])
                    @forelse ($places as $place)
                        <article class="dashboard-submission-row">
                            <div>
                                <h4 class="font-bold text-tinta">{{ $place->name }}</h4>
                                <p class="text-sm text-abu">{{ ucfirst($place->category) }} &middot; Diajukan {{ $place->created_at->format('d M Y') }}</p>
                            </div>
                            <span class="dashboard-status-badge">{{ $statusLabel[$place->status] ?? ucfirst($place->status) }}</span>
                        </article>
                    @empty
                        <div class="dashboard-empty">
                            <p class="dashboard-empty__title">Belum ada pengajuan lokasi</p>
                            <p class="dashboard-empty__desc">Lokasi yang kamu ajukan akan tampil di sini beserta status pemeriksaannya.</p>
                        </div>
                    @endforelse
                </section>
            @endif

            <div class="dashboard-links">
                <a href="{{ route('home') }}#peta" class="dashboard-link-card">
                    <span class="dashboard-link-card__icon"><x-icon name="map" /></span>
                    <span>Lihat peta</span>
                </a>
                <a href="{{ $isAdmin ? route('admin.places.index') : route('places.index') }}" class="dashboard-link-card">
                    <span class="dashboard-link-card__icon"><x-icon name="map-pin" /></span>
                    <span>{{ $isAdmin ? 'Kelola tempat' : 'Daftar lokasi' }}</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="dashboard-link-card">
                    <span class="dashboard-link-card__icon"><x-icon name="settings" /></span>
                    <span>Pengaturan profil</span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
