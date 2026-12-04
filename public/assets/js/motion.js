/*
 * Le mouvement des sections, un seul geste par section, tiré de son contenu :
 *
 * - titres : les mots montent de derrière une ligne, comme une ligne qu'on imprime,
 *   puis le surligneur passe (data-words) ;
 * - « Qui je suis » : la lecture s'allume mot à mot, au rythme du défilement, et les mots
 *   surlignés se colorent quand on les atteint (data-read) ;
 * - terminal : il se redresse une fois à son arrivée (CSS), puis la commande se tape au clavier ;
 * - pied de page : la trame du fond sombre s'allume autour de la souris ;
 * - héros : au défilement, le nom et l'offre ne partent pas à la même vitesse (profondeur).
 *
 * Doit démarrer avant initReveal (app.js) : il prépare les éléments que celui-ci révèle.
 * Animations réduites : rien ne bouge, tout est lisible tout de suite.
 */

const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
const fine = matchMedia('(hover: hover) and (pointer: fine)').matches;
const clamp01 = (x) => Math.min(1, Math.max(0, x));

/* Découpe le texte d'un élément en mots (<span class="w"><span>mot</span></span>), balises comprises.
   Les espaces insécables restent collés à leur mot. */
function splitWords(el) {
    const walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
    const nodes = [];
    while (walker.nextNode()) nodes.push(walker.currentNode);
    const words = [];
    for (const node of nodes) {
        const frag = document.createDocumentFragment();
        for (const part of node.textContent.split(/([ \t\n\r]+)/)) {
            if (!part) continue;
            if (/^[ \t\n\r]+$/.test(part)) { frag.append(' '); continue; }
            const w = document.createElement('span');
            const inner = document.createElement('span');
            w.className = 'w';
            inner.textContent = part;
            inner.style.setProperty('--i', words.length);
            w.append(inner);
            frag.append(w);
            words.push(inner);
        }
        node.replaceWith(frag);
    }
    // Un mot surligné collé à son voisin (« d'<em>échanger</em>. ») ne doit pas se couper :
    // on regroupe le mot d'avant, le passage surligné et le mot d'après sur une même ligne.
    el.querySelectorAll('em').forEach((em) => {
        const before = em.previousSibling, after = em.nextSibling;
        const glued = (n) => n?.nodeType === 1 && n.classList.contains('w');
        if ((!glued(before) && !glued(after)) || em.querySelectorAll('.w').length > 2) return;
        const join = document.createElement('span');
        join.className = 'wj';
        em.replaceWith(join);
        if (glued(before)) join.append(before);
        join.append(em);
        if (glued(after)) join.append(after);
    });
    return words;
}

/* Titres : mots qui montent de derrière une ligne. La révélation reste celle de reveal.js. */
function initWords() {
    document.querySelectorAll('[data-words]').forEach((el) => {
        splitWords(el);
        el.classList.add('is-split');
        if (!el.hasAttribute('data-reveal')) el.setAttribute('data-reveal', '');
    });
}

/* « Qui je suis » : les mots s'allument au fil du défilement, tous avant l'arrivée du premier indicateur. */
function initReading(tick) {
    const el = document.querySelector('[data-read]');
    if (!el) return;
    const words = splitWords(el);
    el.classList.add('is-reading');
    const marks = [...el.querySelectorAll('em')].map((em) => ({ em, first: words.indexOf(em.querySelector('.w > span')) }));
    const section = el.closest('section');
    let lit = -1, size = '', end = 0;
    tick((vh) => {
        const r = el.getBoundingClientRect();
        if (r.bottom < 0 || r.top > vh) return;
        if (size !== (size = `${innerWidth}x${vh}`)) {
            // place du paragraphe quand l'indicateur (lien #intro) s'arrête, moins une marge pour finir avant
            end = r.top - section.getBoundingClientRect().top + 40
                + (parseFloat(getComputedStyle(document.documentElement).scrollPaddingTop) || 0)
                + (parseFloat(getComputedStyle(section).scrollMarginTop) || 0);
        }
        // de « le haut du paragraphe à 85 % de l'écran » jusqu'à cette place
        const p = clamp01((vh * 0.85 - r.top) / Math.max(1, vh * 0.85 - end));
        const n = Math.round(p * words.length);
        if (n === lit) return;
        lit = n;
        words.forEach((w, i) => w.classList.toggle('is-lit', i < n));
        marks.forEach(({ em, first }) => em.classList.toggle('is-lit', first >= 0 && first < n));
    });
}

/* Terminal : la commande se tape au clavier, à un rythme irrégulier, avant que la liste ne sorte.
   (Le terminal se redresse une seule fois à son arrivée : c'est du CSS, voir [data-settle].) */
function initTyping() {
    const term = document.querySelector('[data-settle]');
    const line = term?.querySelector('.apt__line');
    const node = line && [...line.childNodes].reverse().find((n) => n.nodeType === 3 && n.textContent.includes('$'));
    if (!node) return;
    const full = node.textContent;
    const keep = full.slice(0, full.indexOf('$') + 2);
    const command = full.slice(keep.length);
    node.textContent = keep;
    const label = document.createElement('span');
    const typed = document.createElement('span');
    label.className = 'sr-only';
    label.textContent = command;
    typed.setAttribute('aria-hidden', 'true');
    line.append(label, typed);
    // une frappe humaine : entre 18 et 48 ms par touche, un peu plus après une espace
    let at = 180;
    const times = [...command].map((ch) => (at += (ch === ' ' ? 70 : 18) + Math.random() * 30));
    const io = new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting) return;
        io.disconnect();
        const start = performance.now();
        const step = (now) => {
            const n = times.filter((t) => t <= now - start).length;
            typed.textContent = command.slice(0, n);
            if (n < command.length) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    }, { threshold: 0.3 });
    io.observe(term);
}

/* Pied de page : la trame du fond sombre s'allume autour de la souris, comme celle de la page claire. */
function initSpotlight() {
    const foot = document.querySelector('.foot');
    if (!fine || !foot) return;
    foot.addEventListener('pointermove', (event) => {
        const r = foot.getBoundingClientRect();
        foot.style.setProperty('--mx', `${(event.clientX - r.left).toFixed(0)}px`);
        foot.style.setProperty('--my', `${(event.clientY - r.top).toFixed(0)}px`);
        foot.classList.add('is-spot');
    }, { passive: true });
    foot.addEventListener('pointerleave', () => foot.classList.remove('is-spot'));
}

/* Héros : le nom part un peu moins vite que la page, l'offre un peu plus : trois plans. */
function initDepth(tick) {
    const hero = document.querySelector('[data-hero]');
    const name = hero?.querySelector('.hero__title');
    const aside = hero?.querySelector('.hero__aside');
    if (!name || !aside) return;
    tick((vh) => {
        const p = clamp01(-hero.getBoundingClientRect().top / vh);
        if (p >= 1) return;
        name.style.transform = p ? `translate3d(0, ${(p * 90).toFixed(1)}px, 0)` : '';
        aside.style.transform = p ? `translate3d(0, ${(p * -50).toFixed(1)}px, 0)` : '';
        aside.style.opacity = p ? (1 - p * 1.4).toFixed(3) : '';
    });
}

export function initMotion() {
    initWords();
    if (reduce) return;
    const ticks = [];
    const tick = (fn) => ticks.push(fn);
    initReading(tick);
    initTyping();
    initSpotlight();
    initDepth(tick);
    startTicks(ticks);
}

// une seule boucle pour tout ce qui suit le défilement, seulement quand on défile
function startTicks(ticks) {
    if (!ticks.length) return;
    let queued = false;
    const run = () => { queued = false; const vh = innerHeight; ticks.forEach((fn) => fn(vh)); };
    const queue = () => { if (!queued) { queued = true; requestAnimationFrame(run); } };
    addEventListener('scroll', queue, { passive: true });
    addEventListener('resize', queue);
    run();
}
