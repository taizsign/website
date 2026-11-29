/*
 * L'assistant de « Qui je suis », dans une fenêtre façon macOS : on peut la
 * déplacer par sa barre, fermer, réduire, passer en plein écran (Échap pour sortir),
 * et lui parler. Les questions toutes prêtes ont une réponse préparée ; les autres reçoivent
 * l'annonce du vrai modèle, bientôt hébergé sur mes serveurs. « clear » vide la conversation.
 */
/* Le courant d'eau sous le papillon : une bande de points de la trame ; sous une surface qui ondule
   et avance, les points brillent au passage des vagues et s'estompent en profondeur. */
function initWater(canvas) {
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const css = getComputedStyle(document.documentElement);
    const hex = (v, d) => (css.getPropertyValue(v).trim() || d).slice(1);
    const rgb = (h) => [16, 8, 0].map((s) => (parseInt(h, 16) >> s) & 255).join(',');
    const deep = rgb(hex('--violet', '#6a2ee0')), light = rgb(hex('--violet-light', '#d9cdfb'));
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const STEP = 6;
    let w = 0, h = 0, raf = 0, visible = false;

    const resize = () => {
        const dpr = Math.min(devicePixelRatio || 1, 2);
        w = canvas.clientWidth; h = canvas.clientHeight;
        canvas.width = w * dpr; canvas.height = h * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    };
    const draw = (t) => {
        ctx.clearRect(0, 0, w, h);
        for (let x = STEP / 2; x < w; x += STEP) {
            const edge = Math.min(1, x / 60, (w - x) / 60);
            const surface = h * 0.42 + Math.sin(x * 0.034 - t * 1.5) * 4 + Math.sin(x * 0.012 + t * 0.8) * 3;
            for (let y = STEP / 2; y < h; y += STEP) {
                if (y < surface) continue;
                const depth = (y - surface) / (h - surface + 1);
                const glint = 0.5 + 0.5 * Math.sin(x * 0.05 - t * 2.2 + y * 0.35);
                const r = 0.5 + 1.2 * (1 - depth) * (0.55 + 0.45 * glint);
                const a = edge * (1 - depth * 0.7) * (0.35 + 0.5 * glint);
                ctx.fillStyle = `rgba(${glint > 0.75 && depth < 0.3 ? deep : light},${a.toFixed(3)})`;
                ctx.beginPath();
                ctx.arc(x, y, r, 0, Math.PI * 2);
                ctx.fill();
            }
        }
    };
    const loop = (now) => { raf = 0; draw(now / 1000); if (visible && !reduce) raf = requestAnimationFrame(loop); };
    new ResizeObserver(() => { resize(); draw(performance.now() / 1000); }).observe(canvas);
    new IntersectionObserver(([e]) => { visible = e.isIntersecting; if (visible && !reduce && !raf) raf = requestAnimationFrame(loop); }).observe(canvas);
}

export function initFetchConsole() {
    const term = document.querySelector('[data-fetch]');
    if (!term) return;
    initWater(term.querySelector('[data-water]'));
    const bar = term.querySelector('[data-fetch-bar]');
    const form = term.querySelector('[data-fetch-form]');
    const input = term.querySelector('[data-fetch-input]');
    const log = term.querySelector('[data-fetch-log]');
    const reply = term.dataset.reply;
    const reopen = document.querySelector('[data-fetch-reopen]');
    reopen?.addEventListener('click', () => {
        term.classList.remove('is-closed');
        reopen.hidden = true;
        input.focus({ preventScroll: true });
    });
    let x = 0, y = 0;

    const place = () => { term.style.transform = x || y ? `translate3d(${x}px, ${y}px, 0)` : ''; term.classList.toggle('is-moved', !!(x || y)); };

    // une bulle dans la conversation
    const bubble = (who, text) => {
        const msg = document.createElement('div');
        msg.className = `chat__msg chat__msg--${who}`;
        if (who === 'bot') msg.append(log.querySelector('.chat__avatar').cloneNode(true));
        const p = document.createElement('p');
        if (text === null) { msg.classList.add('chat__typing'); p.innerHTML = '<i></i><i></i><i></i>'; } else p.textContent = text;
        msg.append(p);
        log.append(msg);
        log.scrollTop = log.scrollHeight;
        return msg;
    };
    // la question, « en train d'écrire », puis la réponse (préparée, ou l'annonce du modèle local)
    const ask = (question, answer) => {
        bubble('me', question);
        const typing = bubble('bot', null);
        setTimeout(() => { typing.remove(); bubble('bot', answer); }, 700 + Math.random() * 500);
    };
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const question = input.value.trim();
        input.value = '';
        if (question === 'clear') { [...log.children].slice(1).forEach((m) => m.remove()); return; }
        if (question) ask(question, reply);
    });
    term.querySelectorAll('[data-ask]').forEach((chip) => chip.addEventListener('click', () => ask(chip.dataset.ask, chip.dataset.answer)));

    // un clic dans la fenêtre donne la main au clavier (sauf si l'on sélectionne du texte)
    term.addEventListener('click', (event) => {
        if (event.target.closest('button') || String(getSelection())) return;
        input.focus({ preventScroll: true });
    });

    // les trois boutons de la barre
    const full = (on) => {
        term.classList.toggle('is-full', on);
        if (on) { term.classList.remove('is-min'); input.focus({ preventScroll: true }); }
    };
    bar.addEventListener('click', (event) => {
        const act = event.target.closest('[data-fetch-act]')?.dataset.fetchAct;
        if (act === 'min') { full(false); term.classList.toggle('is-min'); }
        if (act === 'full') full(!term.classList.contains('is-full'));
        if (act === 'close') {
            // fermer : la fenêtre disparaît, un bouton la rouvre à sa place d'origine
            full(false);
            x = 0; y = 0; place();
            term.classList.remove('is-min');
            term.classList.add('is-closed');
            reopen.hidden = false;
            reopen.focus({ preventScroll: true });
        }
    });
    bar.addEventListener('dblclick', (event) => { if (!event.target.closest('button')) full(!term.classList.contains('is-full')); });
    addEventListener('keydown', (event) => { if (event.key === 'Escape' && term.classList.contains('is-full')) full(false); });

    // déplacer la fenêtre par sa barre, à la souris, sans la laisser sortir de l'écran
    bar.addEventListener('pointerdown', (event) => {
        if (event.pointerType !== 'mouse' || event.button !== 0 || event.target.closest('button') || term.classList.contains('is-full')) return;
        event.preventDefault();
        const startX = event.clientX - x, startY = event.clientY - y;
        const base = term.getBoundingClientRect();
        const left0 = base.left - x, top0 = base.top - y;
        term.classList.add('is-dragging');
        bar.setPointerCapture(event.pointerId);
        const move = (e) => {
            x = Math.min(innerWidth - base.width - left0, Math.max(-left0, e.clientX - startX));
            y = Math.min(innerHeight - 60 - top0, Math.max(-top0 + 8, e.clientY - startY));
            place();
        };
        const up = () => {
            term.classList.remove('is-dragging');
            bar.removeEventListener('pointermove', move);
            bar.removeEventListener('pointerup', up);
            bar.removeEventListener('pointercancel', up);
        };
        bar.addEventListener('pointermove', move);
        bar.addEventListener('pointerup', up);
        bar.addEventListener('pointercancel', up);
    });
}
