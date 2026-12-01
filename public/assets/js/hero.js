/*
 * La main de « La Création d'Adam », faite des points de la trame.
 *
 * À l'arrivée, des points quittent la grille du fond et volent se ranger pour
 * former la main, de l'avant-bras jusqu'à l'index. Quand le dernier point est
 * posé, l'index touche le « l » du nom : une étincelle jaillit, une onde violette
 * traverse la trame et le surligneur de l'offre se trace (classe .is-lit).
 * Ensuite la main respire, s'écarte du curseur comme un aimant, et quand on fait
 * défiler la page, ses points retombent dans la grille.
 *
 * Chaque point garde sa place dans la carte 122 × 61 (hand-data.js) : sa position
 * à l'écran suit la main (rotation, échelle, position) à chaque image.
 * Animations réduites : la main est dessinée une fois, immobile, déjà posée.
 */
import { HAND, HAND_W, HAND_H, TIP, KNUCKLE } from './hand-data.js';

const CELL = 6;            // pas de la trame de la main (px)
const GRID = 12;           // pas de la trame du fond, comme field.js
const LEVELS = 10;
const BASE_ANGLE = Math.atan2(TIP.y - KNUCKLE.y, TIP.x - KNUCKLE.x);

const LEAD = 250;          // le texte entre d'abord (ms)
const SPREAD = 700;        // étalement des départs, de l'avant-bras vers l'index
const FLY = 1100;          // durée du vol d'un point
const WAVE = 1500;         // durée de l'onde au contact
const MAGNET = 110;        // rayon d'action du curseur (px)
const PUSH = 26;           // écart maximal sous le curseur (px)

const clamp01 = (x) => Math.min(1, Math.max(0, x));
const smooth = (e0, e1, x) => { const k = clamp01((x - e0) / (e1 - e0)); return k * k * (3 - 2 * k); };

// bruit pseudo-aléatoire stable (0..1) pour une case de la carte
function hash(x, y) {
    let h = (x * 374761393 + y * 668265263) | 0;
    h = Math.imul(h ^ (h >>> 13), 1274126177);
    return ((h ^ (h >>> 16)) >>> 0) / 4294967295;
}

function mix(a, b, t) {
    const pa = parseInt(a.slice(1), 16), pb = parseInt(b.slice(1), 16);
    const ch = (s) => [(s >> 16) & 255, (s >> 8) & 255, s & 255];
    const [r1, g1, b1] = ch(pa), [r2, g2, b2] = ch(pb);
    return `rgb(${Math.round(r1 + (r2 - r1) * t)},${Math.round(g1 + (g2 - g1) * t)},${Math.round(b1 + (b2 - b1) * t)})`;
}

// La courbe CSS du site (jeton --ease-out), rejouée en JavaScript.
function cubicBezier(value) {
    const n = (value.match(/-?\d*\.?\d+/g) || []).map(Number);
    const [x1, y1, x2, y2] = n.length === 4 ? n : [0.22, 1, 0.36, 1];
    const cx = 3 * x1, bx = 3 * (x2 - x1) - cx, ax = 1 - cx - bx;
    const cy = 3 * y1, by = 3 * (y2 - y1) - cy, ay = 1 - cy - by;
    const X = (t) => ((ax * t + bx) * t + cx) * t;
    const Y = (t) => ((ay * t + by) * t + cy) * t;
    const dX = (t) => (3 * ax * t + 2 * bx) * t + cx;
    return (x) => {
        if (x <= 0) return 0;
        if (x >= 1) return 1;
        let t = x;
        for (let i = 0; i < 6; i++) {
            const d = dX(t);
            if (Math.abs(d) < 1e-6) break;
            t = Math.min(1, Math.max(0, t - (X(t) - x) / d));
        }
        return Y(t);
    };
}

// intensité de la carte en (u, v), interpolation bilinéaire, 0..1
function sample(u, v) {
    if (u < 0 || v < 0 || u >= HAND_W - 1 || v >= HAND_H - 1) return 0;
    const i = u | 0, j = v | 0, fu = u - i, fv = v - j, o = j * HAND_W + i;
    const top = HAND[o] * (1 - fu) + HAND[o + 1] * fu;
    const bot = HAND[o + HAND_W] * (1 - fu) + HAND[o + HAND_W + 1] * fu;
    return (top * (1 - fv) + bot * fv) / 255;
}

// le contour de la main (une case sur deux), relatif à l'index, pour une échelle de 1
function outline(angle) {
    const cos = Math.cos(angle), sin = Math.sin(angle), pts = [];
    for (let v = 0; v < HAND_H; v += 2) {
        for (let u = 0; u < HAND_W * 0.9; u += 2) {
            if (HAND[v * HAND_W + u] < 12) continue;
            const lx = u - TIP.x, ly = v - TIP.y;
            pts.push([lx * cos - ly * sin, lx * sin + ly * cos]);
        }
    }
    return pts;
}

export function initHero(section) {
    const canvas = section?.querySelector('[data-hero-canvas]');
    const perch = section?.querySelector('.butterfly');
    if (!canvas || !perch) return;

    const ctx = canvas.getContext('2d');
    const spark = section.querySelector('[data-spark]');
    const meta = section.querySelector('.hero__meta');
    const css = getComputedStyle(document.documentElement);
    const light = css.getPropertyValue('--violet-light').trim() || '#d9cdfb';
    const deep = css.getPropertyValue('--violet').trim() || '#6a2ee0';
    const ease = cubicBezier(css.getPropertyValue('--ease-out'));
    // 0 : le gris de la trame du fond ; 1..LEVELS : du violet pâle au violet
    const styles = ['rgba(13,13,16,0.2)', ...Array.from({ length: LEVELS }, (_, i) => mix(light, deep, Math.pow(i / (LEVELS - 1), 0.8)))];

    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const fine = matchMedia('(hover: hover) and (pointer: fine)').matches;
    // en revenant en arrière, la main est déjà là : pas de nouvel assemblage
    const nav = performance.getEntriesByType?.('navigation')[0];
    const settled = reduce || nav?.type === 'back_forward';

    const hand = { k: 1, cos: 1, sin: 0, fx: 0, fy: 0 };
    let W = 0, H = 0, dpr = 1, tx = 0, ty = 0, dir = [-1, 0], angle = 0, ceil = -1e9;
    // place du canvas dans le document, mesurée par layout() : à chaque image, seul le défilement la déplace
    let originX = 0, originY = 0;
    let particles = [], t0 = 0, litAt = 0, lit = false, last = 0;
    let touching = false, flown = false;
    let raf = 0, visible = true, started = false;
    const pointer = { x: -1e4, y: -1e4 };

    function toScreen(u, v) {
        const lx = (u - TIP.x) * hand.k, ly = (v - TIP.y) * hand.k;
        return [hand.fx + lx * hand.cos - ly * hand.sin, hand.fy + lx * hand.sin + ly * hand.cos];
    }

    function pose(reach, t) {
        const gap = 14 + 16 * (1 - reach * reach);
        const fl = reduce ? 0 : Math.sin(t * 0.9) * 2.5;
        hand.fx = tx - dir[0] * gap - dir[1] * fl;
        hand.fy = ty - dir[1] * gap + dir[0] * fl;
        const a = angle + (reduce ? 0 : Math.sin(t * 0.5) * 0.015);
        hand.cos = Math.cos(a); hand.sin = Math.sin(a);
    }

    // Place la main d'après le « l » réel : direction, échelle, et jamais sur les lignes du haut.
    function layout() {
        dpr = Math.min(devicePixelRatio || 1, 2);
        W = canvas.clientWidth; H = canvas.clientHeight;
        canvas.width = W * dpr; canvas.height = H * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        // page déjà défilée (actualisation, retour) : l'effet de profondeur de motion.js décale le nom
        // et l'offre ; on les mesure à leur vraie place, sinon la main se croit à l'étroit et rapetisse
        const shifted = [...section.querySelectorAll('.hero__title, .hero__aside')].map((el) => [el, el.style.transform]);
        shifted.forEach(([el]) => { el.style.transform = ''; });

        // le « l » peut être encore en train de monter (entrée du nom) : on vise sa place finale
        const cr = canvas.getBoundingClientRect(), pr = perch.getBoundingClientRect();
        originX = cr.left + scrollX; originY = cr.top + scrollY;
        const letter = perch.closest('.ch');
        const moving = letter ? getComputedStyle(letter).transform : 'none';
        const shift = moving && moving !== 'none' ? new DOMMatrixReadOnly(moving).m42 : 0;
        tx = pr.left - cr.left + pr.width * 0.45;
        ty = pr.top - shift - cr.top + pr.height * 0.55;

        const narrow = innerWidth < 900;
        const ideal = (narrow ? Math.min(innerWidth * 0.9, 440) : Math.min(innerWidth * 0.48, 780)) / HAND_W;

        // Ce que la main ne doit pas couvrir : la barre, les lignes du haut (à gauche seulement),
        // la colonne de texte (sauf au bout de l'index) et le bas du héros.
        const rect = (el) => el.getBoundingClientRect();
        const bar = document.querySelector('.bar__inner');
        const facts = meta?.querySelector('.hero__facts');
        const title = section.querySelector('.hero__title');
        const lines = title ? [...title.children] : [];
        const lastLetter = section.querySelector('.hero__title > span:nth-child(2) .ch:last-of-type');
        const offer = section.querySelector('.hero__offer');
        const buttons = [...section.querySelectorAll('.hero__actions .btn')].filter((b) => b.offsetParent);
        // la barre est fixe à l'écran : on prend sa place quand la page est tout en haut, pas là où elle est
        // à cet instant (page défilée, barre cachée), sinon la main se croit à l'étroit et rapetisse
        const barLine = bar ? bar.offsetHeight - (cr.top + scrollY) + 24 : 0;
        const metaLine = meta ? rect(meta).bottom - cr.top + 6 : 0;
        const factsEnd = facts ? rect(facts).right - cr.left + 10 : -1e9;
        const em = title ? parseFloat(getComputedStyle(title).fontSize) : 0;
        // les boîtes du texte, ligne par ligne : la première finit au « l », la seconde au point-virgule
        const box = (r, right, m = 10) => [r.left - cr.left - m, r.top - cr.top - m, (right ?? r.right) - cr.left + m, r.bottom - cr.top + m];
        const names = [
            lines[0] && box(rect(lines[0]), pr.right),
            lines[1] && lastLetter && box(rect(lines[1]), rect(lastLetter).right + em * 0.35),
        ].filter(Boolean);
        // l'offre et les boutons gardent de l'air : la main ne s'en approche pas à moins de 24 px
        const asides = [offer && box(rect(offer), null, 24), ...buttons.map((b) => box(rect(b), null, 24))].filter(Boolean);
        const inside = (bs, x, high, low) => {
            for (const b of bs) if (x > b[0] && x < b[2] && low > b[1] && high < b[3]) return true;
            return false;
        };

        // Les points de la main mal placés : « hard » ne doit jamais arriver (barre, lignes du haut,
        // offre, boutons, bas du héros) ; « soft », ce sont des cases qui frôlent le nom.
        const misses = (pts, s, d) => {
            let hard = 0, soft = 0;
            for (const [X, Y] of pts) {
                const x = tx + s * X, y = ty + s * Y;
                // la main recule jusqu'à 30 px le long de sa direction : on garde cette marge
                const high = y - 30 * Math.max(0, d[1]), low = y + 30 * Math.max(0, -d[1]);
                if (high < barLine || low > H - 24 || (high < metaLine && x < factsEnd) || inside(asides, x, high, low)) hard++;
                else if (Math.hypot(x - tx, y - ty) >= 44 && inside(names, x, high, low)) soft++;   // l'index, lui, touche le « l »
            }
            return { hard, soft };
        };
        // un point sur cent peut frôler le nom (le haut du « l »), aucun ne touche le reste.
        // Même règle que misses(), mais on s'arrête au premier point qui la viole : compter tous les points
        // de chaque taille essayée (jusqu'à 23 tailles × 5 angles) gelait le démarrage de la main
        const fits = (pts, s, d) => {
            const limit = pts.length * 0.01, up = 30 * Math.max(0, d[1]), down = 30 * Math.max(0, -d[1]);
            let soft = 0;
            for (const [X, Y] of pts) {
                const x = tx + s * X, y = ty + s * Y, high = y - up, low = y + down;
                if (high < barLine || low > H - 24 || (high < metaLine && x < factsEnd) || inside(asides, x, high, low)) return false;
                if ((x - tx) ** 2 + (y - ty) ** 2 >= 44 * 44 && inside(names, x, high, low) && ++soft > limit) return false;
            }
            return true;
        };

        // Plusieurs angles possibles, de la main qui descend vers le « l » à celle qui remonte
        // vers lui : on garde le plus horizontal, sauf si un autre permet une main nettement plus grande.
        // Sur mobile, la main descend du coin en haut à droite, dans l'espace libre au-dessus du nom.
        // Même fenêtre et même mise en page, même pose : en revenant sur l'accueil (le logo),
        // la main reprend celle trouvée plus tôt dans la visite au lieu de refaire toute la recherche.
        const key = JSON.stringify([narrow, ideal, H, tx, ty, barLine, metaLine, factsEnd, names, asides],
            (k, v) => (typeof v === 'number' ? Math.round(v * 10) / 10 : v));
        let best = null;
        try { const memo = JSON.parse(sessionStorage.getItem('hero-pose')); if (memo?.key === key) best = memo.best; } catch { /* stockage indisponible */ }
        if (!best) {
            for (const slope of narrow ? [0.85] : [0.16, 0.32, 0, 0.5, -0.2]) {
                const n = Math.hypot(1, slope), d = [-1 / n, slope / n];
                const a = Math.atan2(d[1], d[0]) - BASE_ANGLE;
                const pts = outline(a);
                let s = ideal;
                while (s > ideal * 0.5 && !fits(pts, s, d)) s *= 0.97;
                // si aucun angle ne tient, on garde celui qui déborde le moins
                const miss = fits(pts, s, d) ? 0 : (({ hard, soft }) => hard * 10 + soft)(misses(pts, s, d));
                if (!best || miss < best.miss || (miss === best.miss && s > best.s * 1.15)) best = { s, d, a, miss };
            }
            try { sessionStorage.setItem('hero-pose', JSON.stringify({ key, best })); } catch { /* tant pis */ }
        }
        dir = best.d;
        angle = best.a;
        hand.k = best.s;
        // sur petit écran, s'il manque encore de la place, le haut s'efface juste sous les lignes
        ceil = narrow ? metaLine : -1e9;
        shifted.forEach(([el, t]) => { el.style.transform = t; });
    }

    // Les points de la main, avec leur départ (un point de la trame) et leur chute au défilement.
    function build(arrived) {
        layout();
        pose(1, 0);
        const cr = canvas.getBoundingClientRect();
        const snap = (x, off) => (GRID / 2) + GRID * Math.round((x + off - GRID / 2) / GRID) - off;
        const step = CELL / hand.k;
        particles = [];
        for (let v = step / 2; v < HAND_H; v += step) {
            for (let u = step / 2; u < HAND_W; u += step) {
                const raw = sample(u, v);
                if (raw <= 0.04) continue;
                const fade = 1 - smooth(HAND_W * 0.62, HAND_W * 0.99, u);
                if (fade < 0.02) continue;
                const [x, y] = toScreen(u, v);
                const turn = Math.random() * Math.PI * 2, dist = 140 + Math.random() * 300;
                const along = 1 - u / HAND_W;   // 0 au bout de l'avant-bras, 1 à l'index
                particles.push({
                    u, v, fade,
                    f: Math.min(1, 0.1 + raw * 1.15) * (0.35 + 0.65 * fade),
                    // le violet foncé est réservé au bout de l'index ; la paume et l'avant-bras restent lavande
                    tone: 0.42 + 0.58 * (1 - smooth(HAND_W * 0.08, HAND_W * 0.36, u)),
                    nz: hash(Math.round(u * 1.6), Math.round(v * 1.6)),
                    sx: snap(x + Math.cos(turn) * dist, cr.left),
                    sy: snap(y + Math.sin(turn) * dist, cr.top),
                    delay: arrived ? -1e9 : LEAD + SPREAD * (0.8 * along + 0.2 * Math.random()),
                    // au défilement : l'avant-bras se défait d'abord, l'index en dernier
                    d: 0.4 * along + 0.08 * Math.random(),
                    fdx: (Math.random() - 0.5) * 70, fdy: 50 + Math.random() * 230,
                    ox: 0, oy: 0,
                });
            }
        }
    }

    function ignite() {
        if (lit) return;
        lit = true;
        litAt = performance.now();
        section.classList.add('is-lit');
    }

    // Garde-fou pour les machines modestes : on mesure le coût réel d'une image.
    // Trop lent pour 60 images/s : on passe à 30. Vraiment trop lent : la main se fige.
    let cost = 0, frames = 0, tick = 0, halfRate = false, frozen = false;

    function frame(now) {
        raf = 0;
        if (halfRate && (tick++ & 1)) { loop(); return; }
        const startedAt = performance.now();
        const dt = Math.min(0.05, (now - (last || now)) / 1000);
        last = now;

        const ms = now - t0;
        // à 60 % de leur vol, les derniers points ont fait 98 % du chemin (fin très amortie) :
        // attendre la toute fin laissait la main immobile une demi-seconde avant le contact
        if (!lit && ms >= LEAD + SPREAD + FLY * 0.6) ignite();
        const th = lit ? (now - litAt) / 1000 : 0;
        const reach = reduce ? 1 : (Math.cos(th * 0.7) + 1) / 2;
        pose(reach, now / 1000);

        // le papillon réagit au geste : il s'envole au premier contact, puis sursaute à peine
        if (lit && !reduce) {
            if (reach > 0.97 && !touching) {
                touching = true;
                perch.classList.remove('is-flying', 'is-startled');
                void perch.getBoundingClientRect();
                perch.classList.add(flown ? 'is-startled' : 'is-flying');
                flown = true;
            } else if (reach < 0.8) touching = false;
        }

        // sans getBoundingClientRect : le lire à chaque image forçait un recalcul de la mise en page (240 fois par seconde)
        const cr = { left: originX - scrollX, top: originY - scrollY };
        const scroll = reduce ? 0 : clamp01(-cr.top / (H * 0.75));
        const mx = pointer.x - cr.left, my = pointer.y - cr.top;
        const pull = 1 - Math.exp(-dt * 10);
        const time = now / 1000;

        ctx.clearRect(0, 0, W, H);
        const paths = styles.map(() => new Path2D());

        for (const p of particles) {
            let [x, y] = toScreen(p.u, p.v);

            // l'avant-bras se dissout en poussière qui scintille
            if (p.fade < 1) {
                const twinkle = reduce ? 0.5 : 0.5 + 0.5 * Math.sin(time * 1.7 + p.nz * 6.283);
                if (p.nz * 0.75 + twinkle * 0.25 > Math.pow(p.fade, 0.7)) continue;
            }

            let size = CELL * (0.25 + 0.6 * p.f);
            let style = 1 + Math.min(LEVELS - 1, Math.floor(p.f * p.tone * LEVELS));

            // l'aimant : sous le curseur, les points s'écartent puis reviennent
            if (fine && lit && !reduce) {
                const ddx = x - mx, ddy = y - my, d = Math.hypot(ddx, ddy);
                let gx = 0, gy = 0;
                if (d < MAGNET && d > 0.01) {
                    const force = (1 - d / MAGNET) ** 2 * PUSH;
                    gx = (ddx / d) * force; gy = (ddy / d) * force;
                }
                p.ox += (gx - p.ox) * pull;
                p.oy += (gy - p.oy) * pull;
                x += p.ox; y += p.oy;
            }

            // le vol depuis la trame : le point grossit et passe au violet en chemin
            const a = clamp01((ms - p.delay) / FLY);
            if (a <= 0) continue;
            if (a < 1) {
                const e = ease(a);
                x = p.sx + (x - p.sx) * e;
                y = p.sy + (y - p.sy) * e;
                size = 1.2 + (size - 1.2) * e;
                if (a < 0.3) style = 0;
            }

            // au défilement, la main se défait et ses points retombent dans la grille
            if (scroll > 0) {
                const q = clamp01((scroll - p.d) / 0.6);
                if (q >= 1) continue;
                const s = q * q * (3 - 2 * q);
                x += p.fdx * s; y += p.fdy * s;
                size += (1.2 - size) * s;
                if (s > 0.6) style = 0;
            }

            if (y < ceil + 48) {
                size *= smooth(ceil, ceil + 48, y);
                if (size < 0.6) continue;
            }
            paths[style].rect(x - size / 2, y - size / 2, size, size);
        }

        // l'onde du contact : un anneau qui traverse la trame du fond, aligné sur ses points
        const wt = lit && !settled ? (now - litAt) / WAVE : 1;
        if (wt < 1) {
            const far = Math.hypot(Math.max(tx, W - tx), Math.max(ty, H - ty));
            const r = ease(wt) * far, band = 46, fadeOut = 1 - wt;
            const ox = ((GRID / 2 - cr.left) % GRID + GRID) % GRID;
            const oy = ((GRID / 2 - cr.top) % GRID + GRID) % GRID;
            const x0 = Math.max(ox, ox + GRID * Math.floor((tx - r - band - ox) / GRID));
            const y0 = Math.max(oy, oy + GRID * Math.floor((ty - r - band - oy) / GRID));
            const x1 = Math.min(W, tx + r + band), y1 = Math.min(H, ty + r + band);
            for (let y = y0; y < y1; y += GRID) {
                const edge = smooth(0, 90, H - y);
                if (edge === 0) continue;
                for (let x = x0; x < x1; x += GRID) {
                    const q = 1 - Math.abs(Math.hypot(x - tx, y - ty) - r) / band;
                    if (q <= 0) continue;
                    const level = q * q * fadeOut * edge;
                    if (level < 0.05) continue;
                    const s = 1.2 + 2.8 * level;
                    paths[1 + Math.min(LEVELS - 1, Math.floor(level * LEVELS))].rect(x - s / 2, y - s / 2, s, s);
                }
            }
        }

        paths.forEach((p, l) => { ctx.fillStyle = styles[l]; ctx.fill(p); });

        // l'étincelle, au plus près du geste
        if (spark) {
            const sp = lit && scroll < 0.2 ? Math.max(0, (reach - 0.75) / 0.25) * (1 - scroll * 5) : 0;
            const gap = 14 + 16 * (1 - reach * reach);
            const sx = hand.fx + dir[0] * gap * 0.5, sy = hand.fy + dir[1] * gap * 0.5;
            spark.setAttribute('opacity', (sp * 0.9).toFixed(2));
            spark.setAttribute('transform', `translate(${sx.toFixed(1)} ${sy.toFixed(1)}) rotate(${(time * 40) % 360}) scale(${(0.5 + 0.6 * sp).toFixed(2)})`);
        }

        const spent = performance.now() - startedAt;
        cost = frames === 0 ? spent : cost * 0.9 + spent * 0.1;
        if (++frames === 45) {
            if (cost > 20) {
                // trop lent : la main se pose d'un coup et reste immobile (une dernière image)
                frozen = true;
                particles.forEach((p) => { p.delay = -1e9; });
                if (!lit) { ignite(); litAt -= WAVE; }
                raf = requestAnimationFrame(frame);
                return;
            }
            if (cost > 9) halfRate = true;
        }
        loop();
    }

    function loop() {
        // rien avant le départ (polices et transition entre pages) : la boucle tournait à vide pendant la transition
        if (started && !reduce && visible && !frozen && !document.hidden && !raf) raf = requestAnimationFrame(frame);
    }

    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        if (visible) { last = 0; loop(); }
    }).observe(section);

    document.addEventListener('visibilitychange', () => { last = 0; loop(); });

    if (fine && !reduce) {
        addEventListener('pointermove', (event) => { pointer.x = event.clientX; pointer.y = event.clientY; }, { passive: true });
        document.documentElement.addEventListener('pointerleave', () => { pointer.x = pointer.y = -1e4; });
    }

    perch.addEventListener('animationend', (event) => {
        if (event.animationName === 'flit' || event.animationName === 'startle') perch.classList.remove('is-flying', 'is-startled');
    });

    let resizeTimer;
    addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            build(true);
            if (reduce) frame(performance.now());
        }, 100);
    });

    // Attendre les polices (la position du « l » en dépend) et la fin de la transition entre les pages
    // (boot.js) : arrivée par le logo, la main se forme sur une page déjà découverte, comme après F5.
    // Une image de plus : la fin de la transition recalcule les styles de toute la page, la main ne la paie pas.
    Promise.all([document.fonts?.ready, window.pageRevealed]).then(() => new Promise((next) => {
        requestAnimationFrame(() => setTimeout(next));
    })).then(() => {
        build(settled);
        t0 = performance.now();
        started = true;
        if (settled) { lit = true; litAt = t0 - WAVE; section.classList.add('is-lit'); }
        section.classList.add('is-waking');
        if (reduce) frame(t0);
        else loop();
    });
}
