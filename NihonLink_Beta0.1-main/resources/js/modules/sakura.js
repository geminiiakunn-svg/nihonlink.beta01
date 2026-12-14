/**
 * sakura.js – Kelopak sakura jatuh pelan di seluruh halaman.
 * Satu canvas ringan, bentuk kelopak asli (SVG path via Path2D, ujung berlekuk).
 * Max 25 kelopak di desktop, 15 di HP. Jeda saat tab nonaktif.
 * Mati total saat prefers-reduced-motion aktif.
 */

const PETAL_PATH = 'M 0 0 ' +
    'C -2.2 -1.4 -3.8 -4.2 -3.2 -7.2 ' +
    'C -2.8 -9.6 -1.2 -11.2 0 -10.1 ' +
    'C 1.2 -11.2 2.8 -9.6 3.2 -7.2 ' +
    'C 3.8 -4.2 2.2 -1.4 0 0 Z';

export function initSakura() {
    const canvas = document.getElementById('sakura-global-canvas');
    if (!canvas) return;

    const motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (motionQuery.matches) {
        canvas.remove();
        return;
    }

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    const petalShape = typeof Path2D === 'function' ? new Path2D(PETAL_PATH) : null;
    if (!petalShape) {
        canvas.remove();
        return;
    }

    const COLORS = [
        'rgba(244, 182, 194, 0.9)',
        'rgba(244, 182, 194, 0.75)',
        'rgba(248, 202, 211, 0.85)',
        'rgba(226, 72, 60, 0.58)',
    ];

    let width = 0;
    let height = 0;
    let petals = [];
    let frameId = null;
    let tick = 0;

    function targetPetalCount() {
        return window.innerWidth < 768 ? 15 : 25;
    }

    function createPetal(randomY = false) {
        const scale = Math.random() * 0.7 + 0.55;
        return {
            x: Math.random() * width,
            y: randomY ? Math.random() * height : -24 - Math.random() * 70,
            scale,
            speedY: Math.random() * 0.55 + 0.35,
            driftX: (Math.random() - 0.25) * 0.5,
            swayAmp: Math.random() * 0.35 + 0.15,
            swayFreq: Math.random() * 0.018 + 0.01,
            swayPhase: Math.random() * Math.PI * 2,
            angle: Math.random() * Math.PI * 2,
            spin: (Math.random() - 0.5) * 0.022,
            color: COLORS[Math.floor(Math.random() * COLORS.length)],
        };
    }

    function syncSizeAndPetals() {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;

        const desired = targetPetalCount();
        if (!petals.length) {
            petals = Array.from({ length: desired }, () => createPetal(true));
        } else if (petals.length > desired) {
            petals = petals.slice(0, desired);
        } else {
            while (petals.length < desired) {
                petals.push(createPetal(true));
            }
        }
    }

    function drawPetal(p) {
        ctx.save();
        ctx.translate(p.x, p.y);
        ctx.rotate(p.angle);
        ctx.scale(p.scale, p.scale);
        ctx.fillStyle = p.color;
        ctx.fill(petalShape);
        ctx.strokeStyle = 'rgba(142, 31, 26, 0.24)';
        ctx.lineWidth = 0.35;
        ctx.stroke(petalShape);
        ctx.restore();
    }

    function step() {
        ctx.clearRect(0, 0, width, height);
        tick += 1;

        for (let i = 0; i < petals.length; i += 1) {
            const p = petals[i];
            p.x += p.driftX + Math.sin(tick * p.swayFreq + p.swayPhase) * p.swayAmp;
            p.y += p.speedY;
            p.angle += p.spin;

            drawPetal(p);

            if (p.y > height + 28 || p.x < -36 || p.x > width + 36) {
                petals[i] = createPetal(false);
            }
        }

        frameId = requestAnimationFrame(step);
    }

    function start() {
        if (frameId !== null || document.hidden || motionQuery.matches) return;
        frameId = requestAnimationFrame(step);
    }

    function stop() {
        if (frameId !== null) {
            cancelAnimationFrame(frameId);
            frameId = null;
        }
    }

    syncSizeAndPetals();
    start();

    window.addEventListener('resize', syncSizeAndPetals, { passive: true });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stop();
        } else {
            start();
        }
    });

    const handleMotionChange = (event) => {
        if (event.matches) {
            stop();
            ctx.clearRect(0, 0, width, height);
            canvas.remove();
        } else {
            start();
        }
    };

    if (motionQuery.addEventListener) {
        motionQuery.addEventListener('change', handleMotionChange);
    } else if (motionQuery.addListener) {
        motionQuery.addListener(handleMotionChange);
    }
}
