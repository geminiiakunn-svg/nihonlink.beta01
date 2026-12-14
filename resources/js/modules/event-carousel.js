/**
 * event-carousel.js – Carousel kartu event dengan auto-slide 4 detik,
 * pause saat hover/tab nonaktif, swipe sentuh, dan navigasi panah keyboard.
 */

export function initEventCarousel() {
    const root = document.querySelector('[data-event-carousel]');
    if (!root) return;

    const viewport = root.querySelector('[data-event-viewport]');
    const track = root.querySelector('[data-event-track]');
    const cards = track ? [...track.querySelectorAll('[data-event-card]')] : [];
    const prevBtn = root.querySelector('[data-event-prev]');
    const nextBtn = root.querySelector('[data-event-next]');
    const dots = [...root.querySelectorAll('[data-event-dot]')];

    if (!viewport || !track || !cards.length) return;

    const motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    let activeIndex = 0;
    let timerId = null;
    let isPaused = false;

    function updateLayout() {
        cards.forEach((card, idx) => {
            const active = idx === activeIndex;
            card.classList.toggle('is-active', active);
            card.setAttribute('aria-current', active ? 'true' : 'false');
        });

        dots.forEach((dot, idx) => {
            const active = idx === activeIndex;
            dot.classList.toggle('is-active', active);
            dot.setAttribute('aria-selected', String(active));
        });

        const activeCard = cards[activeIndex];
        const maxShift = Math.max(0, track.scrollWidth - viewport.clientWidth);

        let shift = 0;
        if (window.innerWidth < 640) {
            // Di HP, pusatkan kartu aktif
            shift = activeCard.offsetLeft - (viewport.clientWidth - activeCard.offsetWidth) / 2;
        } else {
            // Di tablet/desktop, sejajarkan kartu aktif ke sisi kiri area carousel
            shift = activeCard.offsetLeft - 8;
        }

        const clamped = Math.max(0, Math.min(shift, maxShift));
        track.style.transform = `translateX(-${clamped}px)`;
    }

    function goTo(index) {
        activeIndex = (index + cards.length) % cards.length;
        updateLayout();
    }

    function stopAuto() {
        if (timerId !== null) {
            clearInterval(timerId);
            timerId = null;
        }
    }

    function startAuto() {
        stopAuto();
        if (motionQuery.matches || document.hidden || isPaused || cards.length <= 1) return;
        timerId = setInterval(() => {
            goTo(activeIndex + 1);
        }, 4000);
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
    });

    cards.forEach((card, idx) => {
        card.addEventListener('click', () => {
            if (idx !== activeIndex) {
                goTo(idx);
                resetAuto();
            }
        });
    });

    // Pause saat hover atau fokus berada di dalam carousel
    root.addEventListener('mouseenter', () => {
        isPaused = true;
        stopAuto();
    });

    root.addEventListener('mouseleave', () => {
        isPaused = false;
        startAuto();
    });

    root.addEventListener('focusin', () => {
        isPaused = true;
        stopAuto();
    });

    root.addEventListener('focusout', (e) => {
        if (!root.contains(e.relatedTarget)) {
            isPaused = false;
            startAuto();
        }
    });

    // Navigasi tombol panah keyboard
    root.addEventListener('keydown', (e) => {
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

    // Swipe di HP / layar sentuh
    let touchStartX = 0;
    let touchStartY = 0;
    let trackingSwipe = false;

    viewport.addEventListener('touchstart', (e) => {
        if (e.touches.length !== 1) return;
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

        if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) {
            if (dx < 0) goTo(activeIndex + 1);
            else goTo(activeIndex - 1);
        }
        startAuto();
    }, { passive: true });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stopAuto();
        } else {
            startAuto();
        }
    });

    window.addEventListener('resize', updateLayout, { passive: true });
    motionQuery.addEventListener('change', () => {
        if (motionQuery.matches) stopAuto();
        else startAuto();
    });

    updateLayout();
    startAuto();
}
