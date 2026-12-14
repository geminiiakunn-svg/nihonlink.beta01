/**
 * theme.js – Pengalih tema terang/gelap.
 * - Default mengikuti prefers-color-scheme bila belum ada pilihan tersimpan.
 * - Pilihan disimpan di localStorage (ditutup try/catch).
 * - Kelas .dark dipasang lebih awal oleh script di <head> untuk cegah kilatan.
 * - Transisi 200ms hanya saat tema benar-benar diganti.
 */

const STORAGE_KEY = 'nihonlink-theme';
const TRANSITION_MS = 220;

function readStoredTheme() {
    try {
        return localStorage.getItem(STORAGE_KEY);
    } catch (error) {
        return null;
    }
}

function storeTheme(theme) {
    try {
        localStorage.setItem(STORAGE_KEY, theme);
    } catch (error) {
        // Abaikan: localStorage bisa diblokir (mode privat/kebijakan browser).
    }
}

export function initTheme() {
    const root = document.documentElement;
    const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
    let userChoice = readStoredTheme();
    let transitionTimer = null;

    function applyTheme(isDark, animate = false) {
        if (animate && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            root.classList.add('theme-transition');
            window.clearTimeout(transitionTimer);
            transitionTimer = window.setTimeout(() => {
                root.classList.remove('theme-transition');
            }, TRANSITION_MS);
        }

        root.classList.toggle('dark', isDark);
        root.style.colorScheme = isDark ? 'dark' : 'light';

        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
            const label = isDark ? 'Aktifkan tema terang' : 'Aktifkan tema gelap';
            button.setAttribute('aria-label', label);
            button.setAttribute('title', label);
            button.setAttribute('aria-pressed', isDark ? 'true' : 'false');

            const text = button.querySelector('.theme-toggle__label');
            if (text) {
                text.textContent = isDark ? 'Tema terang' : 'Tema gelap';
            }
        });
    }

    // Sinkronkan dengan hasil script anti-kilatan di <head>.
    applyTheme(userChoice ? userChoice === 'dark' : mediaQuery.matches);

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const nextIsDark = !root.classList.contains('dark');
            userChoice = nextIsDark ? 'dark' : 'light';
            storeTheme(userChoice);
            applyTheme(nextIsDark, true);
        });
    });

    const handleSystemChange = (event) => {
        if (userChoice) return;
        applyTheme(event.matches, true);
    };

    if (mediaQuery.addEventListener) {
        mediaQuery.addEventListener('change', handleSystemChange);
    } else if (mediaQuery.addListener) {
        mediaQuery.addListener(handleSystemChange);
    }
}
