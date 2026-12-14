/**
 * hero-carousel.js – Slider presentasi 3 slide pada Hero NihonLink
 * - Transisi geser horizontal ~600ms
 * - Auto-slide tiap 7 detik, pause saat hover, fokus masuk, atau tab nonaktif
 * - Swipe di HP & panah keyboard
 * - Kartu rekomendasi di Slide 2 bisa dipilih & mengarah ke peta
 * - Hormati prefers-reduced-motion
 */

import { flyToLocation } from './map.js';

export function initHeroCarousel() {
    const root = document.querySelector('[data-hero-slider]');
    if (!root) return;

    const viewport = root.querySelector('[data-hero-viewport]');
    const track = root.querySelector('[data-hero-track]');
    const slides = track ? [...track.querySelectorAll('[data-hero-slide]')] : [];
    const prevBtn = root.querySelector('[data-hero-prev]');
    const nextBtn = root.querySelector('[data-hero-next]');
    const dots = [...root.querySelectorAll('[data-hero-dot]')];

    if (!viewport || !track || !slides.length) return;

    const motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    let activeSlide = 0;
    let timerId = null;
    let isHovered = false;
    let isFocused = false;

    function updateSlideLayout() {
        slides.forEach((slide, idx) => {
            const active = idx === activeSlide;
            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', String(!active));
        });

        dots.forEach((dot, idx) => {
            const active = idx === activeSlide;
            dot.classList.toggle('is-active', active);
            dot.setAttribute('aria-selected', String(active));
        });

        track.style.transform = `translate3d(-${activeSlide * 100}%, 0, 0)`;
    }

    function goToSlide(index) {
        activeSlide = (index + slides.length) % slides.length;
        updateSlideLayout();
        if (activeSlide === 1) {
            updatePlaceCardsLayout();
        }
    }

    function stopAuto() {
        if (timerId !== null) {
            clearInterval(timerId);
            timerId = null;
        }
    }

    function startAuto() {
        stopAuto();
        if (motionQuery.matches || document.hidden || isHovered || isFocused || slides.length <= 1) {
            return;
        }
        timerId = setInterval(() => {
            goToSlide(activeSlide + 1);
        }, 7000);
    }

    function resetAuto() {
        stopAuto();
        startAuto();
    }

    prevBtn?.addEventListener('click', () => {
        goToSlide(activeSlide - 1);
        resetAuto();
    });

    nextBtn?.addEventListener('click', () => {
        goToSlide(activeSlide + 1);
        resetAuto();
    });

    dots.forEach((dot, idx) => {
        dot.addEventListener('click', () => {
            goToSlide(idx);
            resetAuto();
        });
    });

    // Slide 2: kartu rekomendasi tempat (aktif lebih besar, samping kecil & redup)
    const placeViewport = root.querySelector('[data-places-viewport]');
    const placeTrack = root.querySelector('[data-places-track]');
    const placeCards = placeTrack ? [...placeTrack.querySelectorAll('[data-place-card]')] : [];
    let activePlaceIndex = 0;

    function updatePlaceCardsLayout() {
        if (!placeViewport || !placeTrack || !placeCards.length) return;

        placeCards.forEach((card, idx) => {
            const active = idx === activePlaceIndex;
            card.classList.toggle('is-active', active);
            card.setAttribute('aria-current', active ? 'true' : 'false');
        });

        const activeCard = placeCards[activePlaceIndex];
        const maxShift = Math.max(0, placeTrack.scrollWidth - placeViewport.clientWidth);
        let targetShift = 0;

        if (window.innerWidth <= 640) {
            targetShift = Math.max(0, activeCard.offsetLeft - 8);
        } else {
            // Pusatkan kartu aktif di area carousel agar kartu samping kiri/kanan mengintip
            const centered = activeCard.offsetLeft - (placeViewport.clientWidth - activeCard.offsetWidth) / 2;
            targetShift = Math.max(0, centered);
        }

        const clamped = Math.min(targetShift, maxShift);
        placeTrack.style.transform = `translate3d(-${clamped}px, 0, 0)`;
    }

    placeCards.forEach((card, idx) => {
        card.addEventListener('click', (e) => {
            if (e.target.closest('[data-fly-to]')) return;
            if (idx !== activePlaceIndex) {
                activePlaceIndex = idx;
                updatePlaceCardsLayout();
                resetAuto();
            }
        });
    });

    // Swipe khusus di strip kartu Slide 2 tanpa membajak swipe antar-slide utama
    if (placeViewport && placeCards.length > 1) {
        let pStartX = 0;
        let pStartY = 0;
        let pTracking = false;

        placeViewport.addEventListener('touchstart', (e) => {
            if (e.touches.length !== 1) return;
            pStartX = e.touches[0].clientX;
            pStartY = e.touches[0].clientY;
            pTracking = true;
            stopAuto();
        }, { passive: true });

        placeViewport.addEventListener('touchend', (e) => {
            if (!pTracking || !e.changedTouches.length) return;
            pTracking = false;

            const dx = e.changedTouches[0].clientX - pStartX;
            const dy = e.changedTouches[0].clientY - pStartY;

            if (Math.abs(dx) > 36 && Math.abs(dx) > Math.abs(dy)) {
                e.stopPropagation();
                if (dx < 0) {
                    activePlaceIndex = Math.min(placeCards.length - 1, activePlaceIndex + 1);
                } else {
                    activePlaceIndex = Math.max(0, activePlaceIndex - 1);
                }
                updatePlaceCardsLayout();
            }
            startAuto();
        }, { passive: true });
    }

    // Tombol menuju lokasi/event di peta
    root.querySelectorAll('[data-fly-to]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const placeId = Number(btn.dataset.flyTo);
            const mapSection = document.getElementById('peta');
            if (mapSection) {
                const offset = parseInt(
                    getComputedStyle(document.documentElement).getPropertyValue('--navbar-height') || '68',
                    10,
                );
                window.scrollTo({
                    top: mapSection.getBoundingClientRect().top + window.scrollY - offset,
                    behavior: motionQuery.matches ? 'auto' : 'smooth',
                });
            }
            if (Number.isFinite(placeId)) {
                setTimeout(() => flyToLocation(placeId), motionQuery.matches ? 0 : 320);
            }
        });
    });

    root.addEventListener('mouseenter', () => {
        isHovered = true;
        stopAuto();
    });

    root.addEventListener('mouseleave', () => {
        isHovered = false;
        startAuto();
    });

    root.addEventListener('focusin', () => {
        isFocused = true;
        stopAuto();
    });

    root.addEventListener('focusout', (e) => {
        if (!root.contains(e.relatedTarget)) {
            isFocused = false;
            startAuto();
        }
    });

    root.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') {
            e.preventDefault();
            goToSlide(activeSlide + 1);
            resetAuto();
        } else if (e.key === 'ArrowLeft') {
            e.preventDefault();
            goToSlide(activeSlide - 1);
            resetAuto();
        }
    });

    // Swipe slider presentasi utama di HP
    let touchStartX = 0;
    let touchStartY = 0;
    let trackingSwipe = false;

    viewport.addEventListener('touchstart', (e) => {
        if (e.touches.length !== 1) return;
        if (e.target.closest('[data-places-viewport]')) return;
        touchStartX = e.touches[0].clientX;
        touchStartY = e.touches[0].clientY;
        trackingSwipe = true;
        stopAuto();
    }, { passive: true });

    viewport.addEventListener('touchend', (e) => {
        if (!trackingSwipe || !e.changedTouches.length) return;
        trackingSwipe = false;

        const dx = e.changedTouches[0].clientX - touchStartX;
        const dy = e.changedTouches[0].clientY - touchStartY;

        if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) {
            if (dx < 0) goToSlide(activeSlide + 1);
            else goToSlide(activeSlide - 1);
        }
        startAuto();
    }, { passive: true });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) stopAuto();
        else startAuto();
    });

    window.addEventListener('resize', () => {
        updateSlideLayout();
        updatePlaceCardsLayout();
    }, { passive: true });

    motionQuery.addEventListener('change', () => {
        if (motionQuery.matches) stopAuto();
        else startAuto();
    });

    updateSlideLayout();
    updatePlaceCardsLayout();
    startAuto();
}
