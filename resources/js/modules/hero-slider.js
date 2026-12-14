/**
 * hero-slider.js – Slider presentasi 3 slide untuk hero NihonLink.
 * - Geser horizontal ~600ms
 * - Auto 7 detik, pause saat hover/fokus/tab nonaktif
 * - Swipe HP + tombol panah keyboard
 * - Hormati prefers-reduced-motion
 */
import { flyToLocation } from './map.js';

export function initHeroSlider() {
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
    let activeIndex = 0;
    let timerId = null;
    let isHovered = false;
    let hasFocusWithin = false;

    function update() {
        track.style.transform = `translate3d(-${activeIndex * 100}%, 0, 0)`;

        slides.forEach((slide, idx) => {
            const active = idx === activeIndex;
            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', String(!active));
            slide.setAttribute('aria-label', `Slide ${idx + 1} dari ${slides.length}`);
        });

        dots.forEach((dot, idx) => {
            const active = idx === activeIndex;
            dot.classList.toggle('is-active', active);
            dot.setAttribute('aria-selected', String(active));
            dot.setAttribute('tabindex', active ? '0' : '-1');
        });
    }

    function goTo(index) {
        activeIndex = (index + slides.length) % slides.length;
        update();
        if (activeIndex === 1) updateRecoLayout();
    }

    function stopAuto() {
        if (timerId !== null) {
            clearInterval(timerId);
            timerId = null;
        }
    }

    function canAutoPlay() {
        return !motionQuery.matches && !document.hidden && !isHovered && !hasFocusWithin && slides.length > 1;
    }

    function startAuto() {
        stopAuto();
        if (!canAutoPlay()) return;
        timerId = setInterval(() => {
            goTo(activeIndex + 1);
        }, 7000);
    }

    function resetAuto() {
        stopAuto();
        startAuto();
    }

    prevBtn?.addEventListener('click', () => {
        goTo(activeIndex - 1);
        resetAuto();
    });

    nextBtn?.addEventListener('click', () => {
        goTo(activeIndex + 1);
        resetAuto();
    });

    dots.forEach((dot, idx) => {
        dot.addEventListener('click', () => {
            goTo(idx);
            resetAuto();
        });

        dot.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') {
                e.preventDefault();
                const next = (idx + 1) % dots.length;
                goTo(next);
                dots[next].focus();
                resetAuto();
            } else if (e.key === 'ArrowLeft') {
                e.preventDefault();
                const prev = (idx - 1 + dots.length) % dots.length;
                goTo(prev);
                dots[prev].focus();
                resetAuto();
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
        hasFocusWithin = true;
        stopAuto();
    });

    root.addEventListener('focusout', (e) => {
        if (!root.contains(e.relatedTarget)) {
            hasFocusWithin = false;
            startAuto();
        }
    });

    root.addEventListener('keydown', (e) => {
        if (e.target.closest('[data-hero-dot]')) return;
        if (e.key === 'ArrowRight') {
            e.preventDefault();
            goTo(activeIndex + 1);
            resetAuto();
        } else if (e.key === 'ArrowLeft') {
            e.preventDefault();
            goTo(activeIndex - 1);
            resetAuto();
        }
    });

    // --- Slide 2: kartu rekomendasi tempat ---
    const recoViewport = root.querySelector('[data-reco-viewport]');
    const recoTrack = root.querySelector('[data-reco-track]');
    const recoCards = recoTrack ? [...recoTrack.querySelectorAll('[data-reco-card]')] : [];
    let activeReco = 0;

    function updateRecoLayout() {
        if (!recoViewport || !recoTrack || !recoCards.length) return;

        recoCards.forEach((card, idx) => {
            const active = idx === activeReco;
            card.classList.toggle('is-active', active);
            card.setAttribute('aria-current', active ? 'true' : 'false');
            card.tabIndex = active ? 0 : -1;
        });

        const activeCard = recoCards[activeReco];
        if (!activeCard) return;

        const maxShift = Math.max(0, recoTrack.scrollWidth - recoViewport.clientWidth);
        let targetShift = 0;

        if (window.innerWidth <= 720) {
            // HP: 1 kartu per layar, kartu berikutnya mengintip di kanan
            targetShift = activeCard.offsetLeft - 8;
        } else {
            // Desktop/tablet: pusatkan kartu aktif, sisakan kartu samping mengintip
            targetShift = activeCard.offsetLeft - (recoViewport.clientWidth - activeCard.offsetWidth) / 2;
        }

        const clamped = Math.max(0, Math.min(targetShift, maxShift));
        recoTrack.style.transform = `translate3d(-${clamped}px, 0, 0)`;
    }

    function goToReco(index) {
        if (!recoCards.length) return;
        activeReco = Math.max(0, Math.min(index, recoCards.length - 1));
        updateRecoLayout();
    }

    recoCards.forEach((card, idx) => {
        card.addEventListener('click', (e) => {
            if (e.target.closest('[data-fly-to]')) return;
            if (idx !== activeReco) {
                goToReco(idx);
                resetAuto();
            }
        });

        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                if (e.target.closest('[data-fly-to]')) return;
                e.preventDefault();
                goToReco(idx);
                resetAuto();
            }
        });
    });

    // Tombol "Lihat di peta" (fly-to)
    root.querySelectorAll('[data-fly-to]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const placeId = Number(btn.dataset.flyTo);
            if (!Number.isFinite(placeId)) return;

            const mapSection = document.getElementById('peta');
            if (mapSection) {
                const navH = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--navbar-height'), 10) || 68;
                const top = mapSection.getBoundingClientRect().top + window.scrollY - navH;
                window.scrollTo({
                    top,
                    behavior: motionQuery.matches ? 'auto' : 'smooth',
                });
            }

            window.setTimeout(() => {
                flyToLocation(placeId);
            }, motionQuery.matches ? 0 : 320);
        });
    });

    // Swipe pada strip kartu rekomendasi (tanpa membajak swipe slide utama)
    if (recoViewport && recoCards.length > 1) {
        let rStartX = 0;
        let rStartY = 0;
        let rTracking = false;

        recoViewport.addEventListener('touchstart', (e) => {
            if (e.touches.length !== 1) return;
            rStartX = e.touches[0].clientX;
            rStartY = e.touches[0].clientY;
            rTracking = true;
            stopAuto();
        }, { passive: true });

        recoViewport.addEventListener('touchend', (e) => {
            if (!rTracking || !e.changedTouches.length) return;
            rTracking = false;
            const dx = e.changedTouches[0].clientX - rStartX;
            const dy = e.changedTouches[0].clientY - rStartY;
            if (Math.abs(dx) > 36 && Math.abs(dx) > Math.abs(dy)) {
                e.stopPropagation();
                if (dx < 0) goToReco(Math.min(recoCards.length - 1, activeReco + 1));
                else goToReco(Math.max(0, activeReco - 1));
            }
            startAuto();
        }, { passive: true });
    }

    // Swipe
    let touchStartX = 0;
    let touchStartY = 0;
    let tracking = false;

    viewport.addEventListener('touchstart', (e) => {
        if (e.touches.length !== 1) return;
        if (e.target.closest('[data-reco-viewport]')) return;
        touchStartX = e.touches[0].clientX;
        touchStartY = e.touches[0].clientY;
        tracking = true;
        stopAuto();
    }, { passive: true });

    viewport.addEventListener('touchend', (e) => {
        if (!tracking || !e.changedTouches.length) return;
        tracking = false;
        const dx = e.changedTouches[0].clientX - touchStartX;
        const dy = e.changedTouches[0].clientY - touchStartY;
        if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) {
            if (dx < 0) goTo(activeIndex + 1);
            else goTo(activeIndex - 1);
        }
        startAuto();
    }, { passive: true });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) stopAuto();
        else startAuto();
    });

    const handleMotionChange = () => {
        if (motionQuery.matches) stopAuto();
        else startAuto();
    };

    if (motionQuery.addEventListener) {
        motionQuery.addEventListener('change', handleMotionChange);
    } else if (motionQuery.addListener) {
        motionQuery.addListener(handleMotionChange);
    }

    window.addEventListener('resize', () => {
        updateRecoLayout();
    }, { passive: true });

    update();
    updateRecoLayout();
    startAuto();
}
