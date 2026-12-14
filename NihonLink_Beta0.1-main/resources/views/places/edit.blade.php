<x-app-layout>
    <x-slot name="header">
        <h2>Edit Lokasi</h2>
    </x-slot>

    <div class="suggestion-page">
        <div class="suggestion-card">
            <form method="POST" action="{{ route('places.update', $place) }}" enctype="multipart/form-data" class="suggestion-form">
                @csrf
                @method('PUT')

                <div class="suggestion-field">
                    <label for="edit-name">Nama Lokasi</label>
                    <input id="edit-name" type="text" name="name" value="{{ old('name', $place->name) }}" required>
                    @error('name') <p class="suggestion-error">{{ $message }}</p> @enderror
                </div>

                <div class="suggestion-field">
                    <label for="edit-category">Kategori</label>
                    <input id="edit-category" type="text" name="category" value="{{ old('category', $place->category) }}" required>
                    @error('category') <p class="suggestion-error">{{ $message }}</p> @enderror
                </div>

                <div class="suggestion-field">
                    <label for="edit-description">Deskripsi <span>(opsional)</span></label>
                    <textarea id="edit-description" name="description" rows="4">{{ old('description', $place->description) }}</textarea>
                    @error('description') <p class="suggestion-error">{{ $message }}</p> @enderror
                </div>

                <div class="suggestion-coordinates">
                    <div class="suggestion-field">
                        <label for="latitude">Latitude</label>
                        <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $place->latitude) }}" required>
                        @error('latitude') <p class="suggestion-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="suggestion-field">
                        <label for="longitude">Longitude</label>
                        <input type="text" name="longitude" id="longitude" value="{{ old('longitude', $place->longitude) }}" required>
                        @error('longitude') <p class="suggestion-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="suggestion-field">
                    <div class="suggestion-map-heading">
                        <label for="map">Titik Lokasi</label>
                        <span>Klik peta untuk mengubah koordinat</span>
                    </div>
                    <div id="map" class="suggestion-map"></div>
                </div>

                <div class="suggestion-field">
                    <label for="edit-image">Foto Lokasi <span>(kosongkan jika tidak diubah)</span></label>
                    @if($place->image)
                        <img src="{{ asset('storage/' . $place->image) }}" class="admin-place-current-image" alt="Foto saat ini">
                    @endif
                    <input id="edit-image" type="file" name="image" accept="image/*">
                    @error('image') <p class="suggestion-error">{{ $message }}</p> @enderror
                </div>

                <div class="suggestion-actions">
                    <a href="{{ route('places.index') }}" class="suggestion-cancel">Batal</a>
                    <button type="submit" class="suggestion-submit">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const initLat = {{ $place->latitude }};
        const initLng = {{ $place->longitude }};

        const map = L.map('map').setView([initLat, initLng], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        const marker = L.marker([initLat, initLng]).addTo(map);

        map.on('click', function (e) {
            const lat = e.latlng.lat.toFixed(6);
            const lng = e.latlng.lng.toFixed(6);

            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            marker.setLatLng(e.latlng);
        });

        function syncMapFromInputs() {
            const lat = parseFloat(document.getElementById('latitude').value);
            const lng = parseFloat(document.getElementById('longitude').value);
            if (isNaN(lat) || isNaN(lng)) return;
            if (lat < -90 || lat > 90 || lng < -180 || lng > 180) return;
            const ll = L.latLng(lat, lng);
            marker.setLatLng(ll);
            map.setView(ll, map.getZoom());
        }

        document.getElementById('latitude').addEventListener('input', syncMapFromInputs);
        document.getElementById('longitude').addEventListener('input', syncMapFromInputs);
    </script>
</x-app-layout>
