/**
 * like.js – Sistem simpan lokasi (like) untuk card lokasi dan popup marker
 */

import { showToast } from './toast.js';
import { iconSvg } from './icons.js';

function getLikedSet() {
    if (Array.isArray(window.jmapLikedIds)) {
        return new Set(window.jmapLikedIds.map(String));
    }

    try {
        const raw = localStorage.getItem('jmap_likes');
        return new Set(raw ? JSON.parse(raw) : []);
    } catch {
        return new Set();
    }
}

function saveLikedSet(set) {
    try {
        localStorage.setItem('jmap_likes', JSON.stringify([...set]));
    } catch { /* ignore */ }
}

const likedSet = getLikedSet();
const likeCounts = {};

export function initLikeButton(btn, locationId, initialCount) {
    const id = String(locationId);

    if (likeCounts[id] === undefined) {
        likeCounts[id] = initialCount;
    }

    renderLikeBtn(btn, id, likedSet.has(id), likeCounts[id]);

    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleLike(btn, id);
    });
}

async function toggleLike(btn, id) {
    const wasLiked = likedSet.has(id);
    const prevCount = likeCounts[id] || 0;

    if (window.jmapLikeUrlTemplate) {
        if (btn.dataset.likePending === 'true') return;
        btn.dataset.likePending = 'true';
        btn.disabled = true;

        try {
            const response = await fetch(window.jmapLikeUrlTemplate.replace('__PLACE_ID__', encodeURIComponent(id)), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const data = await response.json();
            const isLiked = Boolean(data.is_liked);
            const newCount = Number(data.likes_count) || 0;
            if (isLiked) likedSet.add(id);
            else likedSet.delete(id);
            likeCounts[id] = newCount;
            window.jmapLikedIds = [...likedSet];
            saveLikedSet(likedSet);

            renderLikeBtn(btn, id, isLiked, newCount, prevCount);
            if (isLiked) {
                btn.classList.add('pop');
                btn.addEventListener('animationend', () => btn.classList.remove('pop'), { once: true });
                showToast('Lokasi disimpan.', 'like', 2500);
            } else {
                showToast('Lokasi dihapus dari simpanan.', 'info', 2000);
            }
            document.querySelectorAll(`[data-like-id="${id}"]`).forEach((otherButton) => {
                if (otherButton !== btn) renderLikeBtn(otherButton, id, isLiked, newCount, prevCount);
            });
        } catch (error) {
            console.error('Gagal menyimpan lokasi:', error);
            showToast('Gagal menyimpan lokasi. Coba lagi.', 'error', 3000);
        } finally {
            btn.dataset.likePending = 'false';
            btn.disabled = false;
        }
        return;
    }

    const newCount = wasLiked ? Math.max(0, prevCount - 1) : prevCount + 1;

    if (wasLiked) {
        likedSet.delete(id);
    } else {
        likedSet.add(id);
    }
    likeCounts[id] = newCount;
    saveLikedSet(likedSet);

    renderLikeBtn(btn, id, !wasLiked, newCount, prevCount);

    if (!wasLiked) {
        btn.classList.add('pop');
        btn.addEventListener('animationend', () => btn.classList.remove('pop'), { once: true });
        showToast('Lokasi disimpan.', 'like', 2500);
    } else {
        showToast('Lokasi dihapus dari simpanan.', 'info', 2000);
    }

    document.querySelectorAll(`[data-like-id="${id}"]`).forEach((b) => {
        if (b !== btn) renderLikeBtn(b, id, !wasLiked, newCount, prevCount);
    });
}

function renderLikeBtn(btn, id, liked, count, prevCount) {
    btn.dataset.likeId = id;
    btn.classList.toggle('liked', liked);
    btn.setAttribute('aria-pressed', String(liked));

    let icon = btn.querySelector('.like-btn__icon, .popup-like-icon');
    let wrapper = btn.querySelector('.like-count-wrapper');

    if (!icon) {
        icon = document.createElement('span');
        icon.className = btn.classList.contains('popup-like-btn')
            ? 'popup-like-icon'
            : 'like-btn__icon';
        btn.prepend(icon);
    }

    icon.innerHTML = iconSvg('heart', {
        size: 15,
        className: liked ? 'nl-icon nl-icon--heart-filled' : 'nl-icon',
    });

    if (!wrapper) {
        wrapper = document.createElement('span');
        wrapper.className = 'like-count-wrapper';
        const span = document.createElement('span');
        span.className = 'like-count';
        span.textContent = count;
        wrapper.appendChild(span);
        btn.appendChild(wrapper);
    } else if (prevCount !== undefined && prevCount !== count) {
        animateLikeCount(wrapper, count);
    } else {
        const span = wrapper.querySelector('.like-count');
        if (span) span.textContent = count;
    }
}

function animateLikeCount(wrapper, newCount) {
    const old = wrapper.querySelector('.like-count');
    if (old) {
        old.classList.add('slide-up');
        old.addEventListener('transitionend', () => old.remove(), { once: true });
    }

    const fresh = document.createElement('span');
    fresh.className = 'like-count slide-in';
    fresh.textContent = newCount;
    wrapper.appendChild(fresh);
}
