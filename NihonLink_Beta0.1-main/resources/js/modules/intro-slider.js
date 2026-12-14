export function initIntroSlider() {
    const slider = document.querySelector('[data-intro-slider]');
    const track = slider?.querySelector('[data-intro-track]');
    const slides = track ? [...track.querySelectorAll('[data-intro-slide]')] : [];
    const dots = slider ? [...slider.querySelectorAll('[data-intro-dot]')] : [];
    const previousButton = slider?.querySelector('[data-intro-previous]');
    const nextButton = slider?.querySelector('[data-intro-next-button]');

    if (!slider || !track || !slides.length) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let activeIndex = 0;
    let scrollFrame = null;

    const updateNavigation = () => {
        const trackLeft = track.getBoundingClientRect().left;
        let nearestIndex = 0;
        let nearestDistance = Infinity;

        slides.forEach((slide, index) => {
            const distance = Math.abs(slide.getBoundingClientRect().left - trackLeft);
            if (distance < nearestDistance) {
                nearestDistance = distance;
                nearestIndex = index;
            }
        });

        activeIndex = nearestIndex;
        dots.forEach((dot, index) => {
            const isActive = index === activeIndex;
            dot.classList.toggle('active', isActive);
            dot.setAttribute('aria-selected', String(isActive));
            dot.setAttribute('aria-current', isActive ? 'true' : 'false');
        });

        if (previousButton) previousButton.disabled = activeIndex === 0;
        if (nextButton) nextButton.disabled = activeIndex === slides.length - 1;
    };

    const goToSlide = (index) => {
        const targetIndex = Math.max(0, Math.min(index, slides.length - 1));
        track.scrollTo({
            left: slides[targetIndex].offsetLeft,
            behavior: reducedMotion ? 'auto' : 'smooth',
        });
    };

    previousButton?.addEventListener('click', () => goToSlide(activeIndex - 1));
    nextButton?.addEventListener('click', () => goToSlide(activeIndex + 1));

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            goToSlide(Number(dot.dataset.introDot));
        });
    });

    slider.querySelectorAll('[data-intro-next]').forEach((button) => {
        button.addEventListener('click', () => goToSlide(activeIndex + 1));
    });

    track.addEventListener('scroll', () => {
        if (scrollFrame !== null) return;

        scrollFrame = requestAnimationFrame(() => {
            updateNavigation();
            scrollFrame = null;
        });
    }, { passive: true });

    track.addEventListener('wheel', (event) => {
        if (Math.abs(event.deltaY) <= Math.abs(event.deltaX)) return;

        const atStart = track.scrollLeft <= 0;
        const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 1;
        if ((event.deltaY < 0 && atStart) || (event.deltaY > 0 && atEnd)) return;

        event.preventDefault();
        track.scrollBy({ left: event.deltaY, behavior: 'auto' });
    }, { passive: false });

    slider.addEventListener('keydown', (event) => {
        if (event.altKey || event.ctrlKey || event.metaKey) return;
        if (event.target instanceof HTMLElement && event.target.isContentEditable) return;
        if (event.target instanceof HTMLInputElement || event.target instanceof HTMLTextAreaElement) return;

        if (event.key === 'ArrowRight') {
            event.preventDefault();
            goToSlide(activeIndex + 1);
        } else if (event.key === 'ArrowLeft') {
            event.preventDefault();
            goToSlide(activeIndex - 1);
        }
    });

    updateNavigation();
}