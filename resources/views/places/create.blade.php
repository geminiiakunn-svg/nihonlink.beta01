<x-app-layout>
    <x-slot name="header">
        <div class="suggestion-page-heading">
            <h2 class="place-suggestion-title">Ajukan Lokasi Baru</h2>
            <p>Kirim informasi tempat subkultur Jepang untuk ditambahkan ke peta.</p>
        </div>
    </x-slot>

    <div class="suggestion-page">
        <div class="suggestion-card">
            <a href="{{ route('home') }}#peta" class="suggestion-back-link">
                <x-icon name="chevron-left" />
                <span>Kembali ke peta</span>
            </a>

            <div class="suggestion-notice">
                <p>Setiap pengajuan akan diperiksa admin terlebih dahulu sebelum tampil di peta publik.</p>
            </div>

            <form method="POST" action="{{ route('places.store') }}" enctype="multipart/form-data" class="suggestion-form">
                @csrf

                <div class="suggestion-field">
                    <label for="place-name">Nama Lokasi</label>
                    <input id="place-name" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Kedai Ramen Sakura" required>
                    @error('name') <p class="suggestion-error">{{ $message }}</p> @enderror
                </div>

                <div class="suggestion-field">
                    <label for="place-category">Kategori</label>
                    <input id="place-category" type="text" name="category" value="{{ old('category') }}" placeholder="Contoh: Kuliner, Toko, Cosplay, Komunitas, Merchandise, Anime, Event" required>
                    @error('category') <p class="suggestion-error">{{ $message }}</p> @enderror
                </div>

                <div class="suggestion-field">
                    <label for="place-description">Deskripsi <span>(opsional)</span></label>
                    <textarea id="place-description" name="description" rows="4" placeholder="Tulis keterangan singkat mengenai lokasi ini">{{ old('description') }}</textarea>
                    @error('description') <p class="suggestion-error">{{ $message }}</p> @enderror
                </div>

                <div class="suggestion-coordinates">
                    <div class="suggestion-field">
                        <label for="latitude">Latitude</label>
                        <input type="text" name="latitude" id="latitude" value="{{ old('latitude') }}" placeholder="Klik titik pada peta" required>
                        @error('latitude') <p class="suggestion-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="suggestion-field">
                        <label for="longitude">Longitude</label>
                        <input type="text" name="longitude" id="longitude" value="{{ old('longitude') }}" placeholder="Klik titik pada peta" required>
                        @error('longitude') <p class="suggestion-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="suggestion-field">
                    <div class="suggestion-map-heading">
                        <label for="map">Titik Lokasi</label>
                        <span>Klik peta untuk menentukan koordinat</span>
                    </div>
                    <div id="map" class="suggestion-map"></div>
                </div>

                <div class="suggestion-field">
                    <label for="place-image">Foto Lokasi <span>(opsional)</span></label>
                    <input id="place-image" type="file" name="image" accept="image/*">
                    @error('image') <p class="suggestion-error">{{ $message }}</p> @enderror
                </div>

                <div class="suggestion-actions">
                    <a href="{{ route('home') }}#peta" class="suggestion-cancel">Batal</a>
                    <button type="submit" class="suggestion-submit">Kirim pengajuan</button>
                </div>
            </form>
        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const map = L.map('map', { zoomControl: false }).setView([-2.5, 118.0], 5);
        const zoomControl = L.control.zoom({ position: 'topright' }).addTo(map);
        zoomControl._zoomInButton.textContent = 'Perbesar';
        zoomControl._zoomInButton.setAttribute('aria-label', 'Perbesar peta');
        zoomControl._zoomOutButton.textContent = 'Perkecil';
        zoomControl._zoomOutButton.setAttribute('aria-label', 'Perkecil peta');

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        let marker = null;
        map.on('click', (event) => {
            const lat = event.latlng.lat.toFixed(6);
            const lng = event.latlng.lng.toFixed(6);
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
            if (marker) marker.setLatLng(event.latlng);
            else marker = L.marker(event.latlng).addTo(map);
        });

        function syncMapFromInputs() {
            const lat = Number.parseFloat(document.getElementById('latitude').value);
            const lng = Number.parseFloat(document.getElementById('longitude').value);
            if (!Number.isFinite(lat) || !Number.isFinite(lng) || lat < -90 || lat > 90 || lng < -180 || lng > 180) return;
            const point = L.latLng(lat, lng);
            if (marker) marker.setLatLng(point);
            else marker = L.marker(point).addTo(map);
            map.setView(point, map.getZoom());
        }

        document.getElementById('latitude').addEventListener('input', syncMapFromInputs);
        document.getElementById('longitude').addEventListener('input', syncMapFromInputs);
        syncMapFromInputs();
    </script>
</x-app-layout>
