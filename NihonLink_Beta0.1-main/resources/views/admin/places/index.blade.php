<x-app-layout>
    <x-slot name="header">
        <div class="admin-place-heading">
            <h2>Kelola Tempat</h2>
            <p>Tambah dan perbarui lokasi yang tampil di peta publik.</p>
        </div>
    </x-slot>

    <section id="admin-place-management" class="admin-place-page">
        @if (session('status'))
            <div class="admin-place-alert" role="status">{{ session('status') }}</div>
        @endif

        <div class="admin-place-toolbar">
            <div>
                <h3>Tempat terverifikasi</h3>
                <p>{{ $places->total() }} lokasi · Pengajuan baru diperiksa di menu Tinjau Pengajuan.</p>
            </div>
            <a class="admin-place-primary" href="{{ route('admin.places.create') }}">Tambah lokasi</a>
        </div>

        <div class="admin-place-panel">
            <div class="admin-place-tools">
                <nav class="admin-place-filters" aria-label="Filter kategori tempat">
                    <a class="{{ request()->filled('category') ? '' : 'active' }}" href="{{ route('admin.places.index', request()->only('search')) }}">Semua</a>
                    @foreach ($categories as $category)
                        <a class="{{ request('category') === $category ? 'active' : '' }}" href="{{ route('admin.places.index', array_filter(['category' => $category, 'search' => request('search')])) }}">{{ ucfirst($category) }}</a>
                    @endforeach
                </nav>

                <form class="admin-place-search" method="GET" action="{{ route('admin.places.index') }}">
                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <label class="sr-only" for="place-search">Cari nama, kategori, atau deskripsi</label>
                    <input id="place-search" type="search" name="search" value="{{ request('search') }}" placeholder="Cari lokasi...">
                    <button type="submit">Cari</button>
                </form>
            </div>

            @if ($places->isEmpty())
                <div class="admin-place-empty">
                    <h3>{{ request()->hasAny(['search', 'category']) ? 'Lokasi tidak ditemukan' : 'Belum ada lokasi terverifikasi' }}</h3>
                    <p>{{ request()->hasAny(['search', 'category']) ? 'Coba kata kunci atau kategori lain.' : 'Tambahkan lokasi baru atau setujui pengajuan anggota.' }}</p>
                </div>
            @else
                <div class="admin-place-table-wrap">
                    <table class="admin-place-table">
                        <thead>
                            <tr>
                                <th scope="col">Lokasi</th>
                                <th scope="col">Kategori</th>
                                <th scope="col">Koordinat</th>
                                <th scope="col">Status</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($places as $place)
                                <tr>
                                    <td>
                                        <div class="admin-place-name">
                                            @if ($place->image)
                                                <img src="{{ $place->image_url }}" alt="Foto {{ $place->name }}" loading="lazy">
                                            @else
                                                <div class="admin-place-no-photo">Tanpa foto</div>
                                            @endif
                                            <div>
                                                <strong>{{ $place->name }}</strong>
                                                <p>{{ \Illuminate\Support\Str::limit($place->description ?: 'Belum ada deskripsi.', 100) }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="admin-place-category">{{ ucfirst($place->category) }}</span></td>
                                    <td class="admin-place-coordinate">{{ number_format((float) $place->latitude, 5) }}, {{ number_format((float) $place->longitude, 5) }}</td>
                                    <td><span class="admin-place-status admin-place-status--{{ $place->status }}">{{ $place->status === 'approved' ? 'Tampil' : 'Ditolak' }}</span></td>
                                    <td>
                                        <div class="admin-place-row-actions">
                                            <a href="{{ route('admin.places.edit', $place) }}">Edit</a>
                                            <form method="POST" action="{{ route('admin.places.destroy', $place) }}" onsubmit="return confirm('Hapus lokasi ini dari daftar?')">
                                                @csrf @method('DELETE')
                                                <button type="submit">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="admin-place-pagination">{{ $places->links() }}</div>
            @endif
        </div>
    </section>
</x-app-layout>
