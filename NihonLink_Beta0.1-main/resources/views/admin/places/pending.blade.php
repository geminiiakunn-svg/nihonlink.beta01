<x-app-layout>
    <x-slot name="header">
        <h2>Pengajuan Lokasi Menunggu Persetujuan</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="dashboard-alert dashboard-alert--success" role="status">{{ session('status') }}</div>
            @endif

            @forelse ($places as $place)
                <article class="dashboard-card">
                    <div style="display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                        <div>
                            <h3 class="dashboard-card__title">{{ $place->name }}</h3>
                            <p class="text-sm text-abu">{{ ucfirst($place->category) }} &middot; Diajukan {{ $place->created_at->format('d M Y') }}</p>
                            <p class="text-sm text-abu">Pengaju: {{ $place->submitter?->name ?? 'Akun dihapus' }}</p>
                        </div>
                        <p class="text-sm text-tinta" style="font-variant-numeric: tabular-nums;">Koordinat: {{ $place->latitude }}, {{ $place->longitude }}</p>
                    </div>

                    @if ($place->description)
                        <p class="mt-4 text-tinta" style="max-width:70ch;">{{ $place->description }}</p>
                    @endif
                    @if ($place->image)
                        <img src="{{ asset('storage/' . $place->image) }}" alt="Foto {{ $place->name }}" style="max-width:20rem; max-height:14rem; object-fit:cover; border-radius:6px; border:1px solid #DDD8CC; margin-top:1rem;">
                    @endif

                    <div style="display:flex; gap:.75rem; margin-top:1.25rem;">
                        <form method="POST" action="{{ route('admin.places.approve', $place) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn--primary btn--pill">Setujui</button>
                        </form>
                        <form method="POST" action="{{ route('admin.places.reject', $place) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn--outline btn--pill">Tolak</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="dashboard-card">
                    <h3 class="dashboard-card__title">Tidak ada pengajuan tertunda</h3>
                    <p class="mt-2 text-abu">Pengajuan lokasi baru dari anggota akan muncul di halaman ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
