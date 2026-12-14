@php($isEditing = $place->exists)
<x-app-layout>
    <x-slot name="header">
        <div class="admin-place-heading">
            <h2>{{ $isEditing ? 'Edit Lokasi' : 'Tambah Lokasi' }}</h2>
            <p>{{ $isEditing ? 'Perbarui informasi lokasi di peta.' : 'Lokasi yang disimpan admin langsung tampil di peta publik.' }}</p>
        </div>
    </x-slot>

    <section id="admin-place-form-page" class="admin-place-page admin-place-page--form">
        <div class="admin-place-form-card">
            <a class="admin-place-back" href="{{ route('admin.places.index') }}">
                <x-icon name="chevron-left" />
                <span>Kembali ke kelola tempat</span>
            </a>

            <form method="POST" action="{{ $isEditing ? route('admin.places.update', $place) : route('admin.places.store') }}" enctype="multipart/form-data" class="admin-place-form">
                @csrf
                @if ($isEditing) @method('PUT') @endif

                <div class="admin-place-form-field">
                    <label for="name">Nama Lokasi</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $place->name) }}" required>
                    @error('name') <p class="admin-place-error">{{ $message }}</p> @enderror
                </div>

                <div class="admin-place-form-field">
                    <label for="category">Kategori</label>
                    <input id="category" type="text" name="category" value="{{ old('category', $place->category) }}" placeholder="Contoh: Kuliner, Toko, Cosplay, Anime" required>
                    @error('category') <p class="admin-place-error">{{ $message }}</p> @enderror
                </div>

                <div class="admin-place-form-field">
                    <label for="description">Deskripsi <span>(opsional)</span></label>
                    <textarea id="description" name="description" rows="5">{{ old('description', $place->description) }}</textarea>
                    @error('description') <p class="admin-place-error">{{ $message }}</p> @enderror
                </div>

                <div class="admin-place-form-coordinates">
                    <div class="admin-place-form-field">
                        <label for="latitude">Latitude</label>
                        <input id="latitude" type="number" name="latitude" step="any" min="-90" max="90" value="{{ old('latitude', $place->latitude) }}" required>
                        @error('latitude') <p class="admin-place-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="admin-place-form-field">
                        <label for="longitude">Longitude</label>
                        <input id="longitude" type="number" name="longitude" step="any" min="-180" max="180" value="{{ old('longitude', $place->longitude) }}" required>
                        @error('longitude') <p class="admin-place-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="admin-place-form-field">
                    <label for="image">Foto <span>(opsional, maksimal 5 MB)</span></label>
                    @if ($isEditing && $place->image)
                        <img class="admin-place-current-image" src="{{ $place->image_url }}" alt="Foto {{ $place->name }} saat ini">
                    @endif
                    <input id="image" type="file" name="image" accept="image/*">
                    @error('image') <p class="admin-place-error">{{ $message }}</p> @enderror
                </div>

                <div class="admin-place-form-actions">
                    <a href="{{ route('admin.places.index') }}">Batal</a>
                    <button type="submit">{{ $isEditing ? 'Simpan perubahan' : 'Tambah ke peta' }}</button>
                </div>
            </form>
        </div>
    </section>
</x-app-layout>
