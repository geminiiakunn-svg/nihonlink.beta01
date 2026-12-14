/**
 * guest-gate.js – Modal ajakan masuk untuk fitur yang butuh akun.
 */
import { iconSvg } from './icons.js';

let modalEl = null;

function buildModal() {
    if (modalEl) return;

    modalEl = document.createElement('div');
    modalEl.id = 'guest-gate-modal';
    modalEl.className = 'guest-gate';
    modalEl.setAttribute('role', 'dialog');
    modalEl.setAttribute('aria-modal', 'true');
    modalEl.setAttribute('aria-labelledby', 'guest-gate-title');
    modalEl.setAttribute('aria-hidden', 'true');

    modalEl.innerHTML = `
        <div class="guest-gate__backdrop" id="guest-gate-backdrop"></div>
        <div class="guest-gate__box">
            <button class="guest-gate__close" id="guest-gate-close" aria-label="Tutup">
                ${iconSvg('x', { size: 16 })}
            </button>

            <div class="guest-gate__icon" id="guest-gate-icon" aria-hidden="true">
                ${iconSvg('bookmark', { size: 22 })}
            </div>

            <h2 class="guest-gate__title" id="guest-gate-title">
                Masuk untuk melanjutkan
            </h2>

            <p class="guest-gate__desc" id="guest-gate-desc">
                Kamu perlu masuk akun terlebih dahulu untuk menyimpan lokasi ini.
            </p>

            <div class="guest-gate__actions">
                <a href="${window.nihonlinkUrls?.login || '/login'}" class="guest-gate__btn guest-gate__btn--primary">
                    ${iconSvg('log-in', { size: 16 })}
                    <span>Masuk</span>
                </a>
                <a href="${window.nihonlinkUrls?.register || '/register'}" class="guest-gate__btn guest-gate__btn--outline">
                    ${iconSvg('user-plus', { size: 16 })}
                    <span>Daftar akun</span>
                </a>
            </div>

            <p class="guest-gate__hint">
                Simpan lokasi favorit dan tulis ulasan untuk pengunjung lain.
            </p>
        </div>
    `;

    document.body.appendChild(modalEl);

    modalEl.querySelector('#guest-gate-backdrop')?.addEventListener('click', closeGuestGate);
    modalEl.querySelector('#guest-gate-close')?.addEventListener('click', closeGuestGate);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modalEl?.getAttribute('aria-hidden') === 'false') {
            closeGuestGate();
        }
    });
}

export function showGuestGate(feature = 'like') {
    buildModal();

    const iconWrap = modalEl.querySelector('#guest-gate-icon');
    const desc = modalEl.querySelector('#guest-gate-desc');

    if (feature === 'review') {
        iconWrap.innerHTML = iconSvg('pen-line', { size: 22 });
        desc.textContent = 'Kamu perlu masuk akun terlebih dahulu untuk menulis ulasan lokasi ini.';
    } else {
        iconWrap.innerHTML = iconSvg('heart', { size: 22 });
        desc.textContent = 'Kamu perlu masuk akun terlebih dahulu untuk menyimpan lokasi ini.';
    }

    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    modalEl.setAttribute('aria-hidden', 'false');
    modalEl.classList.add('guest-gate--open');

    const box = modalEl.querySelector('.guest-gate__box');
    if (!reduced) {
        box.style.transform = 'translateY(10px)';
        box.style.opacity = '0';
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                box.style.transition = 'transform 180ms ease, opacity 180ms ease';
                box.style.transform = 'translateY(0)';
                box.style.opacity = '1';
            });
        });
    }

    setTimeout(() => {
        modalEl.querySelector('.guest-gate__btn--primary')?.focus();
    }, 60);

    document.body.style.overflow = 'hidden';
}

export function closeGuestGate() {
    if (!modalEl) return;

    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const box = modalEl.querySelector('.guest-gate__box');

    if (!reduced && box) {
        box.style.transform = 'translateY(8px)';
        box.style.opacity = '0';
    }

    setTimeout(() => {
        modalEl.setAttribute('aria-hidden', 'true');
        modalEl.classList.remove('guest-gate--open');
        if (box) {
            box.style.transform = '';
            box.style.opacity = '';
        }
        document.body.style.overflow = '';
    }, reduced ? 0 : 180);
}
