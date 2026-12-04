/*
 * Quand on ouvre une rubrique du menu (Projets, Compétences, Parcours, Veille, Labo),
 * une nuée de papillons (le même dessin que celui du titre, en plusieurs couleurs)
 * décolle du bas de la page, à gauche, et s'échappe par le haut ou par la droite,
 * à vitesse constante. Le tout dure 3 secondes, puis tout est retiré de la page.
 *
 * Pas sur la page d'accueil, pas sur le détail d'un projet, pas en revenant en arrière,
 * et une seule fois par visite pour Veille et Labo, pour ne pas lasser.
 *
 * Tout le mouvement est confié au compositeur du navigateur : chaque vol est calculé une fois,
 * en images clés le long de sa courbe (Web Animations, transform et opacity), et les deux ailes
 * sont des éléments à part qui battent seuls (CSS, transform). Aucune boucle JavaScript, aucun
 * dessin à chaque image : une page occupée ne peut plus figer la nuée. Elle part une fois la
 * transition entre les pages terminée (boot.js).
 */

const DURATION = 3000;
const STEPS = 32;              // images clés par vol, réparties à distance égale sur la courbe
const RATIO = 36 / 44;         // hauteur / largeur du dessin (viewBox -22 -20 44 36)

// [aile du haut, aile du bas]
const COLORS = [
    ['#6a2ee0', '#d9cdfb'], // violet, comme celui du titre
    ['#ff7a1a', '#ffd2a8'], // orange
    ['#12b5a5', '#b8f0e8'], // turquoise
    ['#e83e8c', '#ffc4dd'], // rose
    ['#f5b700', '#fff0b3'], // jaune
    ['#2f6fed', '#c7d8ff'], // bleu
    ['#3fae2a', '#cdeec4'], // vert
];

const WING = `
    <path d="M-1 -2 C -6 -18, -21 -19, -20 -9 C -19 -2, -9 1, -1 0 Z" class="wing__top"/>
    <path d="M-1 0 C -8 1, -17 5, -14 12 C -11 16, -4 9, -1 2 Z" class="wing__bottom"/>
    <circle cx="-13" cy="-9" r="2.2" class="wing__spot"/>`;

// l'aile gauche occupe la moitié gauche du dessin, la droite en est le miroir ; le corps passe par-dessus
const MARKUP = `
    <span class="flyer__wing flyer__wing--l"><svg viewBox="-22 -20 22 36">${WING}</svg></span>
    <span class="flyer__wing flyer__wing--r"><svg viewBox="0 -20 22 36"><g transform="scale(-1 1)">${WING}</g></svg></span>
    <svg class="flyer__body" viewBox="-22 -20 44 36">
        <g class="butterfly__body">
            <ellipse cx="0" cy="1" rx="1.6" ry="8"/>
            <path d="M-0.5 -6 C -2 -11, -4 -14, -6 -15 M0.5 -6 C 2 -11, 4 -14, 6 -15"/>
        </g>
    </svg>`;

const rand = (min, max) => min + Math.random() * (max - min);

function isSectionOpening() {
    const nav = performance.getEntriesByType?.('navigation')[0];
    if (nav?.type === 'back_forward') return false;

    // la page doit être une rubrique du menu principal
    const here = location.pathname.replace(/\/+$/, '');
    const isSection = [...document.querySelectorAll('.nav a')]
        .some((a) => new URL(a.href, location.href).pathname.replace(/\/+$/, '') === here);
    if (!isSection) return false;

    // Projets, Compétences et Parcours : la nuée s'envole à chaque ouverture
    if (/\/(projets|competences|parcours|projects|skills|journey)$/.test(here)) return true;

    try {
        const seen = JSON.parse(sessionStorage.getItem('flock') || '[]');
        if (seen.includes(here)) return false;
        sessionStorage.setItem('flock', JSON.stringify([...seen, here]));
    } catch { /* stockage indisponible : on les montre quand même */ }
    return true;
}

/** Point d'une courbe de Bézier cubique, et sa tangente. */
function bezier(p, t) {
    const u = 1 - t;
    const point = [0, 1].map((i) =>
        u * u * u * p[0][i] + 3 * u * u * t * p[1][i] + 3 * u * t * t * p[2][i] + t * t * t * p[3][i]);
    const tangent = [0, 1].map((i) =>
        3 * u * u * (p[1][i] - p[0][i]) + 6 * u * t * (p[2][i] - p[1][i]) + 3 * t * t * (p[3][i] - p[2][i]));
    return [point, tangent];
}

/**
 * Le paramètre t d'une Bézier n'avance pas à vitesse constante le long de la courbe.
 * On mesure la longueur cumulée sur 120 points, puis on convertit « fraction de distance »
 * en t : les images clés sont à distance égale, le papillon avance donc d'un pas régulier.
 */
function arcTable(curve, steps = 120) {
    const lengths = [0];
    let [prev] = bezier(curve, 0);
    for (let i = 1; i <= steps; i++) {
        const [pt] = bezier(curve, i / steps);
        lengths.push(lengths[i - 1] + Math.hypot(pt[0] - prev[0], pt[1] - prev[1]));
        prev = pt;
    }
    return lengths;
}

function paramAtDistance(lengths, fraction) {
    const target = fraction * lengths[lengths.length - 1];
    let lo = 0, hi = lengths.length - 1;
    while (lo < hi - 1) {
        const mid = (lo + hi) >> 1;
        if (lengths[mid] < target) lo = mid; else hi = mid;
    }
    const span = lengths[hi] - lengths[lo] || 1;
    return (lo + (target - lengths[lo]) / span) / (lengths.length - 1);
}

/** Un papillon : son élément et les images clés de tout son vol. */
function makeButterfly(index, W, H) {
    const [top, bottom] = COLORS[index % COLORS.length];
    const size = rand(28, 46) * (W < 640 ? 0.8 : 1);
    const height = size * RATIO;

    const el = document.createElement('span');
    el.className = 'flyer';
    el.style.width = `${size.toFixed(1)}px`;
    el.style.height = `${height.toFixed(1)}px`;
    el.style.setProperty('--c1', top);
    el.style.setProperty('--c2', bottom);
    el.style.setProperty('--flap', `${rand(0.2, 0.26).toFixed(3)}s`);
    el.style.setProperty('--phase', `${-rand(0, 0.26).toFixed(3)}s`);
    el.innerHTML = MARKUP;

    // Départ : en bas de la page, côté gauche.
    const start = [W * rand(0.03, 0.2), H * rand(0.6, 0.88)];

    // Sortie : par le haut (le plus souvent) ou par la droite, toujours hors de l'écran.
    const end = Math.random() < 0.6
        ? [W * rand(0.35, 1.0), -size * 2 - rand(0, 60)]
        : [W + size * 2 + rand(0, 60), H * rand(-0.05, 0.4)];

    // Trajectoire presque droite : les points de contrôle restent sur la ligne
    // départ → sortie, à peine décalés sur le côté pour une courbe très douce.
    const dx = end[0] - start[0], dy = end[1] - start[1];
    const len = Math.hypot(dx, dy);
    const nx = -dy / len, ny = dx / len;
    const bend = len * rand(-0.07, 0.07);
    const curve = [
        start,
        [start[0] + dx / 3 + nx * bend, start[1] + dy / 3 + ny * bend],
        [start[0] + (2 * dx) / 3 + nx * bend, start[1] + (2 * dy) / 3 + ny * bend],
        end,
    ];
    const lengths = arcTable(curve);

    const delay = rand(0, 550);
    // chaque papillon finit sa course avant la fin des 3 secondes
    const duration = DURATION - delay - rand(0, 350);
    const sway = { amp: rand(3, 6), phase: rand(0, Math.PI * 2) };
    const scale = rand(0.85, 1.15);

    const frames = [];
    for (let k = 0; k <= STEPS; k++) {
        const t = k / STEPS;
        const [[x, y], [tx, ty]] = bezier(curve, paramAtDistance(lengths, t));

        // léger balancement, lent et régulier (une oscillation sur tout le vol)
        const tl = Math.hypot(tx, ty) || 1;
        const s = sway.amp * Math.sin(Math.PI * 2 * t + sway.phase);
        const px = x + (-ty / tl) * s;
        const py = y + (tx / tl) * s;

        // la tête suit la direction du vol
        const heading = Math.atan2(tx, -ty) * 180 / Math.PI;
        const rotate = Math.max(-70, Math.min(70, heading * 0.8));

        // apparition en douceur sur les 300 premières millisecondes
        const a = Math.min(1, (t * duration) / 300);
        const ease = a * a * (3 - 2 * a);

        frames.push({
            offset: t,
            opacity: +ease.toFixed(3),
            transform: `translate3d(${(px - size / 2).toFixed(1)}px, ${(py - height / 2).toFixed(1)}px, 0) `
                + `rotate(${rotate.toFixed(1)}deg) scale(${(scale * (0.6 + 0.4 * ease)).toFixed(3)})`,
        });
    }

    return { el, frames, delay, duration };
}

function release() {
    const W = innerWidth, H = innerHeight;
    const count = W < 640 ? 6 : 10;

    const layer = document.createElement('div');
    layer.className = 'flock';
    layer.setAttribute('aria-hidden', 'true');

    const flock = Array.from({ length: count }, (_, i) => makeButterfly(i, W, H));
    flock.forEach((b) => layer.appendChild(b.el));
    document.body.appendChild(layer);

    const flights = flock.map((b) => b.el.animate(b.frames, { duration: b.duration, delay: b.delay, easing: 'linear', fill: 'both' }));
    Promise.allSettled(flights.map((f) => f.finished)).then(() => layer.remove());
    // filet de sécurité si une animation ne se termine jamais (onglet caché, navigateur qui l'annule)
    setTimeout(() => layer.remove(), DURATION + 1500);
}

export function initFlight() {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches || !isSectionOpening()) return;
    (window.pageRevealed ?? Promise.resolve()).then(release);
}
