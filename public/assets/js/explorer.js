/*
 * Page Projets : la fenêtre d'explorateur (partials/project-list.php).
 * Un premier clic (ou Entrée) sélectionne un dossier et montre son aperçu ; un second clic sur le dossier
 * sélectionné, ou un double-clic, l'ouvre. Au doigt, c'est la même chose : toucher, puis toucher encore.
 * À la souris, la fenêtre se déplace par sa barre de titre ; un double-clic sur la barre la remet en place.
 */
export function initExplorer() {
    const box = document.querySelector('[data-explorer]');
    if (!box) return;

    const select = (slug) => {
        box.querySelectorAll('.explorer__list .project').forEach((li) => li.classList.toggle('is-selected', li.querySelector('[data-select]').dataset.select === slug));
        box.querySelectorAll('[data-preview]').forEach((pane) => { pane.hidden = pane.dataset.preview !== slug; });
        box.querySelectorAll('.explorer__tree [data-select]').forEach((a) => a.toggleAttribute('aria-current', a.dataset.select === slug));
    };

    box.addEventListener('click', (event) => {
        const link = event.target.closest('[data-select]');
        if (!link || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        const row = box.querySelector(`.explorer__list [data-select="${link.dataset.select}"]`);
        if (row.closest('.project').classList.contains('is-selected') && link === row) return; // déjà choisi : on l'ouvre
        event.preventDefault();
        select(link.dataset.select);
    });
    box.addEventListener('dblclick', (event) => {
        const link = event.target.closest('[data-select]');
        if (link) location.assign(link.href);
    });
    select(box.querySelector('[data-select]').dataset.select);
    // déplacer la fenêtre par sa barre (souris seulement), sans perdre la barre hors de l'écran
    const bar = box.querySelector('.explorer__bar');
    let x = 0, y = 0;
    const place = () => { box.style.transform = x || y ? `translate3d(${x}px, ${y}px, 0)` : ''; box.classList.toggle('is-moved', !!(x || y)); };
    bar.addEventListener('pointerdown', (event) => {
        if (event.pointerType !== 'mouse' || event.button !== 0) return;
        event.preventDefault();
        const startX = event.clientX - x, startY = event.clientY - y;
        const r = box.getBoundingClientRect();
        const left0 = r.left - x, top0 = r.top - y;
        box.classList.add('is-dragging');
        bar.setPointerCapture(event.pointerId);
        const move = (e) => {
            x = Math.min(innerWidth - left0 - 160, Math.max(160 - left0 - r.width, e.clientX - startX));
            y = Math.min(innerHeight - top0 - 48, Math.max(-top0, e.clientY - startY));
            place();
        };
        const up = () => {
            box.classList.remove('is-dragging');
            bar.removeEventListener('pointermove', move);
            bar.removeEventListener('pointerup', up);
            bar.removeEventListener('pointercancel', up);
        };
        bar.addEventListener('pointermove', move);
        bar.addEventListener('pointerup', up);
        bar.addEventListener('pointercancel', up);
    });
    bar.addEventListener('dblclick', () => { x = y = 0; place(); });

    // le filtre par technologie cache des dossiers : si c'était le dossier choisi, on passe au premier qui reste
    new MutationObserver(() => {
        if (!box.querySelector('.project.is-selected:not(.is-filtered)')) {
            const first = box.querySelector('.explorer__list .project:not(.is-filtered) [data-select]');
            if (first) select(first.dataset.select);
        }
    }).observe(box.querySelector('.explorer__list'), { subtree: true, attributeFilter: ['class'] });
}
