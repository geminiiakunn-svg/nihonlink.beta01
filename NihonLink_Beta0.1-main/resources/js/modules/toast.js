/**
 * toast.js – Notifikasi toast ringan dengan tema krem/merah NihonLink.
 */
import { iconSvg } from './icons.js';

let toastContainer = null;

function getContainer() {
    if (toastContainer) return toastContainer;

    toastContainer = document.createElement('div');
    toastContainer.id = 'toast-container';
    toastContainer.setAttribute('aria-live', 'polite');
    toastContainer.setAttribute('aria-atomic', 'false');
    Object.assign(toastContainer.style, {
        position: 'fixed',
        bottom: '24px',
        right: '24px',
        zIndex: '9998',
        display: 'flex',
        flexDirection: 'column',
        gap: '10px',
        pointerEvents: 'none',
    });

    document.body.appendChild(toastContainer);
    return toastContainer;
}

export function showToast(message, type = 'info', duration = 3000) {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const container = getContainer();

    const iconNames = {
        success: 'check',
        error: 'x',
        info: 'info',
        like: 'heart',
    };

    const accents = {
        success: 'var(--toast-success)',
        error: 'var(--toast-error)',
        info: 'var(--toast-info)',
        like: 'var(--toast-like)',
    };

    const toast = document.createElement('div');
    toast.className = `jmap-toast jmap-toast--${type}`;
    toast.setAttribute('role', 'status');
    toast.setAttribute('aria-label', message);

    const iconWrap = document.createElement('span');
    iconWrap.className = 'jmap-toast__icon';
    iconWrap.setAttribute('aria-hidden', 'true');
    iconWrap.style.color = accents[type] || accents.info;
    iconWrap.style.display = 'inline-flex';
    iconWrap.innerHTML = iconSvg(iconNames[type] || iconNames.info, { size: 16 });

    const msgSpan = document.createElement('span');
    msgSpan.className = 'jmap-toast__msg';
    msgSpan.textContent = message;

    toast.appendChild(iconWrap);
    toast.appendChild(msgSpan);

    Object.assign(toast.style, {
        display: 'flex',
        alignItems: 'center',
        gap: '10px',
        padding: '12px 16px',
        borderRadius: '10px',
        background: 'var(--surface)',
        color: 'var(--text)',
        fontSize: '0.88rem',
        fontWeight: '500',
        fontFamily: "'Zen Kaku Gothic New', system-ui, sans-serif",
        boxShadow: 'var(--shadow-md)',
        border: '1px solid var(--border)',
        borderLeft: `3px solid ${accents[type] || accents.info}`,
        pointerEvents: 'auto',
        cursor: 'pointer',
        minWidth: '220px',
        maxWidth: '320px',
        transform: reduced ? 'none' : 'translateY(12px)',
        opacity: reduced ? '1' : '0',
        transition: reduced ? 'none' : 'transform 200ms ease, opacity 200ms ease',
    });

    container.appendChild(toast);

    if (!reduced) {
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                toast.style.transform = 'translateY(0)';
                toast.style.opacity = '1';
            });
        });
    }

    const hide = () => {
        if (!reduced) {
            toast.style.transform = 'translateY(8px)';
            toast.style.opacity = '0';
            toast.addEventListener('transitionend', () => toast.remove(), { once: true });
        } else {
            toast.remove();
        }
    };

    const timer = setTimeout(hide, duration);

    toast.addEventListener('click', () => {
        clearTimeout(timer);
        hide();
    });
}
