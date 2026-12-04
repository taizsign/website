/*
 * Page Projets : la fenêtre d'explorateur (partials/project-list.php).
 * Un premier clic (ou Entrée) sélectionne un dossier et montre son aperçu ; un second clic sur le dossier
 * sélectionné, ou un double-clic, l'ouvre. Au doigt, c'est la même chose : toucher, puis toucher encore.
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
    // le filtre par technologie cache des dossiers : si c'était le dossier choisi, on passe au premier qui reste
    new MutationObserver(() => {
        if (!box.querySelector('.project.is-selected:not(.is-filtered)')) {
            const first = box.querySelector('.explorer__list .project:not(.is-filtered) [data-select]');
            if (first) select(first.dataset.select);
        }
    }).observe(box.querySelector('.explorer__list'), { subtree: true, attributeFilter: ['class'] });
}
