/**
 * ui.js – Fitur UI umum NihonLink:
 * - Tombol kembali ke atas (disembunyikan di halaman peta)
 * - Update aria-pressed pada chip filter saat diklik
 * - Bottom sheet drag untuk sidebar di mobile
 */

export function initUI() {
    initBackToTop();
    initChipAriaSync();
    syncFooterCategoryNames();
    initBottomSheetDrag();
}

function syncFooterCategoryNames() {
    const chips = [...document.querySelectorAll('.chip[data-filter]')];
    document.querySelectorAll('[data-category-name]').forEach((link) => {
        const category = chips.find((chip) => chip.dataset.filter === link.dataset.categoryName);
        if (category?.dataset.label) link.textContent = category.dataset.label;

        link.addEventListener('click', (e) => {
            if (!category) return;
            e.preventDefault();
            category.click();
            const mapSection = document.getElementById('peta');
            if (mapSection) {
                const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const offset = parseInt(
                    getComputedStyle(document.documentElement).getPropertyValue('--navbar-height') || '68',
                    10,
                );
                window.scrollTo({
                    top: mapSection.getBoundingClientRect().top + window.scrollY - offset,
                    behavior: reduced ? 'auto' : 'smooth',
                });
            }
        });
    });
}

function initBackToTop() {
    const btn = document.getElementById('back-to-top');
    if (!btn) return;

    const mapSection = document.getElementById('peta');
    const isMapButton = btn.classList.contains('back-to-top--map');

    // Tombol apung hanya muncul di halaman non-peta; di beranda ia jadi "Ke peta"
    // dan tetap disembunyikan saat peta sedang terlihat.
    let ticking = false;

    function updateVisibility() {
        const nearBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 80;

        if (isMapButton && mapSection) {
            const rect = mapSection.getBoundingClientRect();
            const mapInView = rect.top < window.innerHeight * 0.6 && rect.bottom > 0;
            if (mapInView) {
                btn.classList.remove('visible');
                return;
            }
        }

        if (nearBottom) {
            btn.classList.remove('visible');
            return;
        }

        if (isMapButton && mapSection) {
            btn.classList.toggle('visible', window.scrollY > 300);
        } else {
            btn.classList.toggle('visible', window.scrollY > 300);
        }
    }

    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(() => {
                updateVisibility();
                ticking = false;
            });
            ticking = true;
        }
    }, { passive: true });

    window.addEventListener('resize', updateVisibility, { passive: true });

    btn.addEventListener('click', () => {
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const offset = parseInt(
            getComputedStyle(document.documentElement).getPropertyValue('--navbar-height') || '68',
            10,
        );

        if (isMapButton && mapSection) {
            const top = mapSection.getBoundingClientRect().top + window.scrollY - offset;
            window.scrollTo({ top, behavior: reduced ? 'auto' : 'smooth' });
        } else {
            window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
        }
    });

    updateVisibility();
}

function initChipAriaSync() {
    document.querySelectorAll('.chip[data-filter]').forEach((chip) => {
        chip.addEventListener('click', () => {
            document.querySelectorAll('.chip[data-filter]').forEach((c) => {
                c.setAttribute('aria-pressed', 'false');
                c.classList.remove('active');
            });
            chip.setAttribute('aria-pressed', 'true');
            chip.classList.add('active');
        });
    });
}

function initBottomSheetDrag() {
    const sidebar = document.getElementById('map-sidebar');
    const handle = document.getElementById('sidebar-handle');
    if (!sidebar || !handle) return;

    let startY = 0;
    let startH = 0;
    let isDragging = false;

    function isMobile() {
        return window.innerWidth <= 768;
    }

    handle.addEventListener('pointerdown', (e) => {
        if (!isMobile()) return;
        isDragging = true;
        startY = e.clientY;
        startH = sidebar.offsetHeight;
        handle.setPointerCapture(e.pointerId);
        sidebar.style.transition = 'none';
    });

    handle.addEventListener('pointermove', (e) => {
        if (!isDragging) return;
        const dy = startY - e.clientY;
        const newH = Math.min(
            window.innerHeight * 0.8,
            Math.max(window.innerHeight * 0.14, startH + dy),
        );
        sidebar.style.height = `${newH}px`;
    });

    handle.addEventListener('pointerup', () => {
        if (!isDragging) return;
        isDragging = false;
        sidebar.style.transition = '';

        const h = sidebar.offsetHeight;
        const vh = window.innerHeight;

        sidebar.classList.remove('sheet-expanded', 'sheet-collapsed');

        if (h < vh * 0.25) {
            sidebar.classList.add('sheet-collapsed');
        } else if (h > vh * 0.55) {
            sidebar.classList.add('sheet-expanded');
        }
    });

    handle.addEventListener('click', () => {
        if (!isMobile()) return;
        if (sidebar.classList.contains('sheet-collapsed')) {
            sidebar.classList.remove('sheet-collapsed');
        } else if (!sidebar.classList.contains('sheet-expanded')) {
            sidebar.classList.add('sheet-expanded');
        } else {
            sidebar.classList.remove('sheet-expanded');
        }
    });
}
