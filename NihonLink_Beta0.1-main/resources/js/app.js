/**
 * app.js – Entry point utama NihonLink
 */

import { hydrateIcons } from './modules/icons.js';
import { initTheme } from './modules/theme.js';
import { initNavbar } from './modules/navbar.js';
import { initSakura } from './modules/sakura.js';
import { initHeroSlider } from './modules/hero-slider.js';
import { initEventCarousel } from './modules/event-carousel.js';
import { initMap } from './modules/map.js';
import { initUI } from './modules/ui.js';
import { initDisclaimer } from './modules/disclaimer.js';

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    hydrateIcons();
    initSakura();
    initNavbar();
    initUI();
    initEventCarousel();

    const serverPlaces = window.jmapPlaces || null;
    const map = initMap(serverPlaces);

    initHeroSlider();

    if (map) {
        initDisclaimer();
    }
});
