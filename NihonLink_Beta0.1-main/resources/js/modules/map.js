/**
 * map.js – Inisialisasi peta Leaflet dan semua interaksi lokasi NihonLink.
 */

import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import { initLikeButton } from './like.js';
import { showGuestGate } from './guest-gate.js';
import { showToast } from './toast.js';
import { iconSvg } from './icons.js';

export const DUMMY_LOCATIONS = [
    {
        id: 1,
        nama: 'Harajuku Cosplay Space',
        kategori: 'cosplay',
        lat: -6.2088,
        lng: 106.8456,
        kota: 'Jakarta',
        deskripsi: 'Studio cosplay dan penyewaan kostum anime dengan ruang foto dan koleksi kostum beragam.',
        jumlah_like: 128,
        image: null,
        image_url: null,
        rating: 0,
        review_count: 0,
    },
];

// Warna, ikon Lucide, label, dan placeholder SVG khusus per kategori
const CATEGORY_CONFIG = {
    cosplay: {
        color: '#5B4B8A',
        icon: 'camera',
        label: 'Cosplay',
        placeholder: '/images/placeholders/cosplay.svg',
    },
    event: {
        color: '#C8362B',
        icon: 'calendar',
        label: 'Event',
        placeholder: '/images/placeholders/event.svg',
    },
    komunitas: {
        color: '#2B6E63',
        icon: 'users',
        label: 'Komunitas',
        placeholder: '/images/placeholders/komunitas.svg',
    },
    merchandise: {
        color: '#25406B',
        icon: 'shopping-bag',
        label: 'Merchandise',
        placeholder: '/images/placeholders/merchandise.svg',
    },
    anime: {
        color: '#7A496B',
        icon: 'clapperboard',
        label: 'Anime',
        placeholder: '/images/placeholders/anime.svg',
    },
    kuliner: {
        color: '#B45309',
        icon: 'utensils',
        label: 'Kuliner',
        placeholder: '/images/placeholders/kuliner.svg',
    },
    toko: {
        color: '#3F6212',
        icon: 'store',
        label: 'Toko',
        placeholder: '/images/placeholders/toko.svg',
    },
    default: {
        color: '#25406B',
        icon: 'map-pin',
        label: 'Lokasi',
        placeholder: '/images/placeholders/default.svg',
    },
};

function normalizeCategory(kategori) {
    return String(kategori || '').trim().toLowerCase().replace(/\s+/g, '_');
}

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

export function getCategoryConfig(kategori) {
    const key = normalizeCategory(kategori);
    if (CATEGORY_CONFIG[key]) {
        return CATEGORY_CONFIG[key];
    }
    const raw = String(kategori || '').trim();
    const label = raw ? raw.charAt(0).toUpperCase() + raw.slice(1) : CATEGORY_CONFIG.default.label;
    return { ...CATEGORY_CONFIG.default, label };
}

function resolvePlaceImage(loc, cfg) {
    if (loc.image_url) return loc.image_url;
    if (loc.image) {
        return String(loc.image).startsWith('http') || String(loc.image).startsWith('/')
            ? loc.image
            : `/storage/${String(loc.image).replace(/^\/+/, '')}`;
    }
    return cfg.placeholder;
}

function isAuthenticated() {
    return window.nihonlinkAuth?.authenticated === true;
}

let activeFilter = 'semua';
let searchQuery = '';
let mapInstance = null;
let markerMap = {};
let activeMarkerId = null;
let googleMapsHandlerRegistered = false;
let userInteractedWithMap = false;

function createMarkerIcon(kategori, active = false) {
    const cfg = getCategoryConfig(kategori);
    const size = active ? 40 : 34;

    return L.divIcon({
        className: 'jmap-marker',
        html: `
            <div class="jmap-marker-pin" style="
                width: ${size}px;
                height: ${size}px;
                background: ${cfg.color};
                border: 2.5px solid #FFFFFF;
                border-radius: 50% 50% 50% 0;
                transform: rotate(-45deg);
                box-shadow: 0 2px 6px rgba(27,31,42,.24);
                position: relative;
            ">
                <div style="
                    position: absolute;
                    inset: 0;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    transform: rotate(45deg);
                    color: #FFFFFF;
                ">${iconSvg(cfg.icon, { size: active ? 16 : 14, className: 'jmap-marker-svg' })}</div>
            </div>
        `,
        iconSize: [size, size],
        iconAnchor: [size / 2, size],
        popupAnchor: [0, -(size + 4)],
    });
}

function gmapsUrl(lat, lng, origin = null) {
    const params = new URLSearchParams({ api: '1' });
    if (origin) {
        params.set('origin', `${origin.latitude},${origin.longitude}`);
    }
    params.set('destination', `${lat},${lng}`);

    return `https://www.google.com/maps/dir/?${params.toString()}`;
}

function openGoogleMapsDirections(link) {
    const mapsWindow = window.open('about:blank', '_blank');
    if (!mapsWindow) {
        showToast('Izinkan pop-up untuk membuka Google Maps.', 'info');
        return;
    }

    mapsWindow.opener = null;
    mapsWindow.document.title = 'Membuka Google Maps';
    mapsWindow.document.body.textContent = 'Mencari lokasi asal...';

    const locationTimeoutMs = 10000;
    let locationRequestFinished = false;
    let locationTimeout;
    const fallbackToDirections = (message) => {
        if (locationRequestFinished) return;

        locationRequestFinished = true;
        clearTimeout(locationTimeout);
        if (!mapsWindow.closed) {
            mapsWindow.location.replace(link.href);
            if (message) {
                showToast(message, 'info', 3500);
            }
        }
    };
    const geolocation = window.navigator.geolocation;

    if (!geolocation) {
        fallbackToDirections('Lokasi perangkat tidak tersedia. Rute dibuka tanpa titik asal.');
        return;
    }

    locationTimeout = setTimeout(
        () => fallbackToDirections('Pencarian lokasi habis waktu. Rute dibuka tanpa titik asal.'),
        locationTimeoutMs,
    );
    geolocation.getCurrentPosition(
        ({ coords }) => {
            if (locationRequestFinished) return;

            locationRequestFinished = true;
            clearTimeout(locationTimeout);
            if (!mapsWindow.closed) {
                mapsWindow.location.replace(gmapsUrl(
                    link.dataset.destinationLat,
                    link.dataset.destinationLng,
                    coords,
                ));
            }
        },
        (error) => {
            const message = error.code === 1
                ? 'Izin lokasi ditolak. Rute dibuka tanpa titik asal.'
                : 'Lokasi tidak dapat diakses. Rute dibuka tanpa titik asal.';
            fallbackToDirections(message);
        },
        { timeout: locationTimeoutMs, maximumAge: 0 },
    );
}

function registerGoogleMapsHandler() {
    if (googleMapsHandlerRegistered) return;

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) return;

        const link = event.target.closest('.card-gmaps-btn, .popup-gmaps-btn');
        if (!link) return;

        event.preventDefault();
        event.stopPropagation();
        openGoogleMapsDirections(link);
    });

    googleMapsHandlerRegistered = true;
}

function createPopupContent(loc) {
    const cfg = getCategoryConfig(loc.kategori);
    const imgUrl = resolvePlaceImage(loc, cfg);
    const mapsUrl = gmapsUrl(loc.lat, loc.lng);
    const safeName = escapeHtml(loc.nama);
    const safeDesc = escapeHtml(loc.deskripsi);

    return `
        <div class="custom-popup">
            <img
                class="custom-popup__img"
                src="${escapeHtml(imgUrl)}"
                alt="${safeName}"
                onerror="this.onerror=null;this.src='${escapeHtml(cfg.placeholder)}'"
                loading="lazy"
            >
            <div class="custom-popup__body">
                <p class="custom-popup__category">
                    ${iconSvg(cfg.icon, { size: 14, className: 'nl-icon nl-icon--inline' })}
                    <span>${escapeHtml(cfg.label)}</span>
                </p>
                <h3 class="custom-popup__name">${safeName}</h3>
                <p class="custom-popup__desc">${safeDesc}</p>
                <div class="custom-popup__actions">
                    <button
                        class="popup-like-btn"
                        data-like-id="${loc.id}"
                        data-guest="${!isAuthenticated()}"
                        aria-label="Simpan lokasi ${safeName}"
                        title="Simpan lokasi"
                    >
                        <span class="popup-like-icon">
                            ${iconSvg('heart', { size: 15 })}
                        </span>
                        <span class="like-count-wrapper">
                            <span class="like-count">${loc.jumlah_like}</span>
                        </span>
                    </button>

                    <a
                        href="${escapeHtml(mapsUrl)}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="popup-gmaps-btn"
                        data-destination-lat="${loc.lat}"
                        data-destination-lng="${loc.lng}"
                        aria-label="Buka ${safeName} di Google Maps"
                        title="Buka di Google Maps"
                    >
                        ${iconSvg('external-link', { size: 14 })}
                        <span>Google Maps</span>
                    </a>
                </div>
            </div>
        </div>
    `;
}

function fitAllMarkers(markers) {
    if (!mapInstance || !markers.length) return;
    const bounds = L.featureGroup(markers).getBounds();
    if (!bounds.isValid()) return;

    mapInstance.invalidateSize({ pan: false });
    mapInstance.fitBounds(bounds, {
        padding: [40, 40],
        maxZoom: 12,
        animate: false,
    });
}

export function initMap(locations) {
    const mapEl = document.getElementById('map');
    if (!mapEl) return null;

    registerGoogleMapsHandler();

    const locs = (locations && locations.length) ? locations : DUMMY_LOCATIONS;
    markerMap = {};
    userInteractedWithMap = false;

    mapInstance = L.map('map', {
        center: [-2.5489, 118.0149],
        zoom: 5,
        scrollWheelZoom: true,
        zoomControl: false,
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© <a href="https://www.openstreetmap.org">OpenStreetMap</a>',
    }).addTo(mapInstance);

    L.control.zoom({ position: 'bottomright' }).addTo(mapInstance);

    // Tandai interaksi pengguna agar fitBounds otomatis tidak menimpa navigasi manual
    const markInteracted = () => { userInteractedWithMap = true; };
    mapInstance.on('dragstart', markInteracted);
    mapInstance.on('zoomstart', (e) => {
        if (e.sourceTarget && e.hard === undefined) {
            // Abaikan fitBounds awal tanpa animasi
        }
    });
    mapEl.addEventListener('pointerdown', markInteracted, { once: true, passive: true });
    mapEl.addEventListener('wheel', markInteracted, { once: true, passive: true });

    locs.forEach((loc) => {
        const marker = L.marker([loc.lat, loc.lng], {
            icon: createMarkerIcon(loc.kategori),
            riseOnHover: true,
        });

        marker.bindPopup(createPopupContent(loc), {
            maxWidth: 260,
            className: 'jmap-popup',
        });

        marker.on('popupopen', () => {
            const btn = document.querySelector(`.popup-like-btn[data-like-id="${loc.id}"]`);
            if (btn) {
                if (isAuthenticated()) {
                    initLikeButton(btn, loc.id, loc.jumlah_like);
                } else {
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        showGuestGate('like');
                    }, { once: true });
                }
            }

            if (activeMarkerId && activeMarkerId !== loc.id && markerMap[activeMarkerId]) {
                markerMap[activeMarkerId].marker.setIcon(
                    createMarkerIcon(markerMap[activeMarkerId].loc.kategori, false),
                );
            }
            marker.setIcon(createMarkerIcon(loc.kategori, true));
            activeMarkerId = loc.id;
        });

        marker.on('popupclose', () => {
            marker.setIcon(createMarkerIcon(loc.kategori, false));
            if (activeMarkerId === loc.id) activeMarkerId = null;
        });

        marker.addTo(mapInstance);
        markerMap[loc.id] = { marker, loc };
    });

    const allMarkers = Object.values(markerMap).map((item) => item.marker);
    if (allMarkers.length) {
        // FitBounds pertama kali ke semua marker (segera + setelah layout stabil)
        fitAllMarkers(allMarkers);

        requestAnimationFrame(() => {
            fitAllMarkers(allMarkers);
        });

        window.addEventListener('load', () => {
            if (!userInteractedWithMap) fitAllMarkers(allMarkers);
        }, { once: true });

        if ('ResizeObserver' in window) {
            const ro = new ResizeObserver(() => {
                if (!mapInstance) return;
                mapInstance.invalidateSize({ pan: false });
                if (!userInteractedWithMap) fitAllMarkers(allMarkers);
            });
            ro.observe(mapEl);
        }
    }

    renderCards(locs);
    initFilterChips(locs);
    initSearch(locs);

    return mapInstance;
}

export function flyToLocation(id) {
    const item = markerMap[id];
    if (!item || !mapInstance) return;

    userInteractedWithMap = true;
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reduced) {
        mapInstance.setView([item.loc.lat, item.loc.lng], 13, { animate: false });
        item.marker.openPopup();
    } else {
        mapInstance.once('moveend', () => item.marker.openPopup());
        mapInstance.flyTo([item.loc.lat, item.loc.lng], 13, {
            animate: true,
            duration: 0.9,
            easeLinearity: 0.25,
        });
    }

    document.querySelectorAll('.location-card').forEach((c) => c.classList.remove('active-card'));
    document.querySelector(`.location-card[data-id="${id}"]`)?.classList.add('active-card');

    const sidebar = document.getElementById('map-sidebar');
    if (sidebar?.classList.contains('sheet-collapsed')) {
        sidebar.classList.remove('sheet-collapsed');
    }
}

export function fitBoundsToCategory(category) {
    if (!mapInstance) return;

    const key = normalizeCategory(category);
    const matches = Object.values(markerMap)
        .filter(({ loc }) => normalizeCategory(loc.kategori) === key)
        .map(({ marker }) => marker);

    if (!matches.length) return;
    mapInstance.fitBounds(L.featureGroup(matches).getBounds(), {
        padding: [48, 48],
        maxZoom: 12,
    });
}

function renderCards(locs) {
    const listEl = document.getElementById('location-list');
    if (!listEl) return;

    listEl.innerHTML = '';

    const visible = filterLocs(locs);

    if (!visible.length) {
        listEl.innerHTML = `
            <div class="empty-state">
                <span class="empty-state__icon" aria-hidden="true">${iconSvg('search', { size: 28 })}</span>
                <p class="empty-state__title">Lokasi tidak ditemukan</p>
                <p class="empty-state__desc">Coba pilih kategori lain atau ubah kata kunci pencarian.</p>
            </div>
        `;
        return;
    }

    visible.forEach((loc) => {
        const cfg = getCategoryConfig(loc.kategori);
        const imgUrl = resolvePlaceImage(loc, cfg);
        const mapsUrl = gmapsUrl(loc.lat, loc.lng);
        const safeName = escapeHtml(loc.nama);
        const safeDesc = escapeHtml(loc.deskripsi);
        const reviewCount = Number(loc.review_count || 0);
        const ratingValue = Number(loc.rating || 0);

        const card = document.createElement('div');
        card.className = 'location-card visible';
        card.dataset.id = loc.id;
        card.dataset.category = loc.kategori;
        card.setAttribute('role', 'button');
        card.setAttribute('tabindex', '0');
        card.setAttribute('aria-label', `Lihat ${loc.nama} di peta`);

        const ratingHtml = reviewCount > 0
            ? `<div class="location-card__rating" aria-label="Rating ${ratingValue.toFixed(1)} dari 5">${iconSvg('star', { size: 14, className: 'nl-icon nl-icon--star' })} <span>${ratingValue.toFixed(1)} (${reviewCount} ulasan)</span></div>`
            : '';

        card.innerHTML = `
            <img
                class="location-card__thumb"
                src="${escapeHtml(imgUrl)}"
                alt="${safeName}"
                loading="lazy"
                onerror="this.onerror=null;this.src='${escapeHtml(cfg.placeholder)}'"
            >
            <div class="location-card__info">
                <span class="location-card__category">
                    ${iconSvg(cfg.icon, { size: 14, className: 'nl-icon nl-icon--inline' })}
                    <span>${escapeHtml(cfg.label)}</span>
                </span>
                <p class="location-card__name">${safeName}</p>
                <p class="location-card__desc">${safeDesc}</p>
                ${ratingHtml}

                <div class="location-card__footer">
                    <button
                        class="like-btn"
                        data-like-id="${loc.id}"
                        data-guest="${!isAuthenticated()}"
                        aria-label="Simpan lokasi ${safeName}"
                        title="Simpan lokasi"
                    ></button>

                    <a
                        href="${escapeHtml(mapsUrl)}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="card-gmaps-btn"
                        data-destination-lat="${loc.lat}"
                        data-destination-lng="${loc.lng}"
                        aria-label="Buka ${safeName} di Google Maps"
                        title="Buka di Google Maps"
                    >
                        ${iconSvg('external-link', { size: 14 })}
                        <span>Maps</span>
                    </a>
                    ${loc.review_url ? `<a href="${escapeHtml(loc.review_url)}" class="card-review-btn" onclick="event.stopPropagation()">Tulis ulasan</a>` : ''}
                </div>
            </div>
        `;

        card.addEventListener('click', (e) => {
            if (e.target.closest('.like-btn, .card-gmaps-btn, .card-review-btn')) return;
            flyToLocation(loc.id);
        });
        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                flyToLocation(loc.id);
            }
        });

        listEl.appendChild(card);

        const likeBtn = card.querySelector('.like-btn');
        if (likeBtn) {
            if (isAuthenticated()) {
                initLikeButton(likeBtn, loc.id, loc.jumlah_like);
            } else {
                renderGuestLikeBtn(likeBtn, loc.jumlah_like);
                likeBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    showGuestGate('like');
                });
            }
        }
    });
}

function renderGuestLikeBtn(btn, count) {
    btn.innerHTML = `
        <span class="like-btn__icon">${iconSvg('heart', { size: 15 })}</span>
        <span class="like-count-wrapper">
            <span class="like-count">${count}</span>
        </span>
    `;
    btn.classList.add('like-btn--guest');
}

function filterLocs(locs) {
    return locs.filter((loc) => {
        const matchCat = activeFilter === 'semua' || normalizeCategory(loc.kategori) === normalizeCategory(activeFilter);
        const matchSearch = !searchQuery
            || loc.nama.toLowerCase().includes(searchQuery)
            || loc.kota.toLowerCase().includes(searchQuery)
            || loc.deskripsi.toLowerCase().includes(searchQuery);
        return matchCat && matchSearch;
    });
}

function applyFilter(locs) {
    const visible = filterLocs(locs);
    const visIds = new Set(visible.map((l) => l.id));

    Object.entries(markerMap).forEach(([id, { marker }]) => {
        const el = marker.getElement();
        if (!el) return;

        if (visIds.has(Number(id))) {
            el.style.opacity = '1';
            el.style.pointerEvents = 'auto';
            el.style.transition = 'opacity 200ms ease';
        } else {
            el.style.opacity = '0.15';
            el.style.pointerEvents = 'none';
        }
    });

    renderCards(locs);
}

function initFilterChips(locs) {
    document.querySelectorAll('.chip[data-filter]').forEach((chip) => {
        chip.addEventListener('click', () => {
            document.querySelectorAll('.chip[data-filter]').forEach((c) => c.classList.remove('active'));
            chip.classList.add('active');
            activeFilter = chip.dataset.filter;
            applyFilter(locs);
        });
    });
}

function initSearch(locs) {
    const input = document.getElementById('location-search');
    if (!input) return;

    let debounceTimer;

    input.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            searchQuery = input.value.trim().toLowerCase();
            applyFilter(locs);
        }, 250);
    });
}
