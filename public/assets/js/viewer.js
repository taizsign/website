/*
 * Les maquettes de l'accueil en 3D : un clic ouvre la fenêtre, on tourne le modèle en glissant
 * (ou aux flèches), la molette zoome. Un clic sur une couche la met en avant et montre ses technologies. Le modèle est en CSS 3D :
 * le script ne change que son angle. Au repos, il se balance doucement jusqu'au premier geste.
 */
const START = { rx: -24, ry: 45, zoom: 1 };

export function initViewer() {
    const dialog = document.querySelector('[data-viewer-dialog]');
    if (!dialog?.showModal) return;
    document.body.append(dialog); // hors de <main>, dont les animations sont mises en pause

    const stage = dialog.querySelector('[data-viewer-stage]');
    const panel = dialog.querySelector('[data-viewer-panel]');
    const callout = dialog.querySelector('.viewer__callout');
    const reduce = matchMedia('(prefers-reduced-motion: reduce)');
    let model = null, raf = 0, last = 0, opened = 0, idle = true, drag = null, picked = null;
    let { rx, ry, zoom } = START;
    let vx = 0, vy = 0; // élan, en degrés par milliseconde

    const clamp = (v, min, max) => Math.min(max, Math.max(min, v));
    const paint = () => {
        model.style.setProperty('--rx', `${rx.toFixed(2)}deg`);
        model.style.setProperty('--ry', `${ry.toFixed(2)}deg`);
        model.style.setProperty('--zoom', zoom.toFixed(3));
    };
    const turn = (dx, dy) => { ry += dx; rx = clamp(rx - dy, -90, 90); };

    function frame(now) {
        const dt = Math.min(50, now - last);
        last = now;
        if (!drag) {
            if (idle && !reduce.matches) ry = START.ry + Math.sin((now - opened) * .0007) * 28;
            else { turn(vx * dt, vy * dt); const k = .994 ** dt; vx *= k; vy *= k; }
        }
        paint();
        point();
        raf = requestAnimationFrame(frame);
    }

    // la couche choisie : les autres passent en fil de fer, ses technologies s'affichent
    function pick(layer) {
        picked = layer === picked ? null : layer;
        model.classList.toggle('has-pick', picked !== null);
        model.querySelectorAll('.box').forEach((box) => box.classList.toggle('is-lit', box.dataset.layer === picked));
        panel.querySelectorAll('[data-detail]').forEach((el) => { el.hidden = el.dataset.detail !== picked; });
        panel.querySelectorAll('[data-pick]').forEach((el) => el.setAttribute('aria-pressed', String(el.dataset.pick === picked)));
        callout.classList.toggle('is-on', picked !== null);
    }

    // le trait part du coin de la couche le plus à droite et rejoint son nom
    function point() {
        if (picked === null) return;
        const title = panel.querySelector('[data-detail]:not([hidden]) h3').getBoundingClientRect();
        if (!callout.clientWidth) return; // pas de trait sur téléphone
        const corner = [...model.querySelectorAll('.box.is-lit i')].map((i) => i.getBoundingClientRect()).reduce((a, b) => (b.left > a.left ? b : a));
        const y = title.top + title.height / 2;
        const end = title.left - 16;
        const elbow = Math.max(end - 48, Math.min(end, (corner.left + end) / 2)); // zoomée, la couche peut arriver tout près du nom
        callout.firstElementChild.setAttribute('d', `M${corner.left} ${corner.top}L${elbow} ${y}H${end}`);
        callout.lastElementChild.setAttribute('transform', `translate(${corner.left - 4.5} ${corner.top - 4.5})`);
    }

    // l'aide s'efface au premier geste ; elle revient à la prochaine ouverture
    const learned = () => panel.querySelector('.viewer__hint')?.classList.add('is-done');

    function open(tower) {
        const content = tower.querySelector('template').content.cloneNode(true);
        model = content.querySelector('.model');
        stage.replaceChildren(model);
        panel.replaceChildren(...content.children);
        ({ rx, ry, zoom } = START);
        vx = vy = 0; idle = true; drag = null;
        pick(null);
        paint();
        dialog.showModal();
        stage.focus({ preventScroll: true });
        document.documentElement.classList.add('is-viewing');
        setTimeout(() => model?.classList.add('is-open'), 150);
        last = opened = performance.now();
        raf = requestAnimationFrame(frame);
    }

    document.querySelectorAll('[data-viewer]').forEach((link) => link.addEventListener('click', (event) => {
        if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        open(link.closest('.tower'));
    }));

    dialog.addEventListener('close', () => {
        cancelAnimationFrame(raf);
        document.documentElement.classList.remove('is-viewing');
        stage.replaceChildren();
        panel.replaceChildren();
        model = null;
    });
    dialog.querySelector('[data-viewer-close]').addEventListener('click', () => dialog.close());
    addEventListener('pagehide', () => { if (dialog.open) dialog.close(); }); // retour arrière : la page revient sans la fenêtre

    stage.addEventListener('pointerdown', (event) => {
        if (event.button !== 0 || drag) return;
        learned();
        drag = { id: event.pointerId, x: event.clientX, y: event.clientY, t: event.timeStamp, moved: 0, layer: event.target.closest('.box')?.dataset.layer ?? null };
        vx = vy = 0;
        stage.setPointerCapture(event.pointerId);
    });
    stage.addEventListener('pointermove', (event) => {
        if (drag?.id !== event.pointerId) return;
        const dx = (event.clientX - drag.x) * .42, dy = (event.clientY - drag.y) * .42;
        const dt = Math.max(1, event.timeStamp - drag.t);
        drag.moved += Math.abs(dx) + Math.abs(dy);
        if (drag.moved > 2) { idle = false; stage.classList.add('is-dragging'); }
        turn(dx, dy);
        vx = clamp(dx / dt, -.8, .8); vy = clamp(dy / dt, -.8, .8);
        Object.assign(drag, { x: event.clientX, y: event.clientY, t: event.timeStamp });
    });
    const release = (event) => {
        if (drag?.id !== event.pointerId) return;
        const { moved, layer, t } = drag;
        drag = null;
        stage.classList.remove('is-dragging');
        if (event.timeStamp - t > 80 || reduce.matches) vx = vy = 0; // arrêté avant de lâcher : pas d'élan
        if (event.type !== 'pointerup' || moved > 2) return;
        // clic dans le vide : referme la couche, puis la fenêtre
        if (layer === null && picked === null) dialog.close();
        else pick(layer);
    };
    stage.addEventListener('pointerup', release);
    stage.addEventListener('pointercancel', release);
    stage.addEventListener('wheel', (event) => {
        event.preventDefault();
        zoom = clamp(zoom * Math.exp(-event.deltaY * .0012), .5, 1.9);
    }, { passive: false });
    stage.addEventListener('keydown', (event) => {
        const step = { ArrowLeft: [-12, 0], ArrowRight: [12, 0], ArrowUp: [0, -8], ArrowDown: [0, 8] }[event.key];
        if (!step) return;
        event.preventDefault();
        learned();
        idle = false; vx = vy = 0;
        turn(...step);
    });

    panel.addEventListener('click', (event) => {
        const button = event.target.closest('[data-pick]');
        if (!button) return;
        learned();
        pick(button.dataset.pick);
    });
    dialog.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || picked === null) return;
        event.preventDefault(); // Échap referme d'abord la couche
        pick(null);
    });
}
