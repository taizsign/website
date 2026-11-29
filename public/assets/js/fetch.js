/*
 * La console de « Qui je suis » : une petite fenêtre de terminal qu'on peut
 * déplacer par sa barre, fermer, réduire, passer en plein écran (Échap pour sortir),
 * et dans laquelle on peut écrire. Chaque commande reçoit la même réponse :
 * un LLM hébergé sur mes serveurs arrive bientôt. « clear » vide l'écran.
 */
export function initFetchConsole() {
    const term = document.querySelector('[data-fetch]');
    if (!term) return;
    const bar = term.querySelector('[data-fetch-bar]');
    const form = term.querySelector('[data-fetch-form]');
    const input = term.querySelector('[data-fetch-input]');
    const log = term.querySelector('[data-fetch-log]');
    const field = input.parentElement;
    const prompt = term.querySelector('.fetch__prompt').innerHTML;
    const reply = term.dataset.reply;
    const reopen = document.querySelector('[data-fetch-reopen]');
    reopen?.addEventListener('click', () => {
        term.classList.remove('is-closed');
        reopen.hidden = true;
        input.focus({ preventScroll: true });
    });
    let x = 0, y = 0;

    const place = () => { term.style.transform = x || y ? `translate3d(${x}px, ${y}px, 0)` : ''; term.classList.toggle('is-moved', !!(x || y)); };

    // écrire : la ligne tapée, puis la réponse
    input.addEventListener('input', () => field.classList.toggle('has-text', input.value !== ''));
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const command = input.value.trim();
        input.value = '';
        field.classList.remove('has-text');
        if (command === 'clear') { log.textContent = ''; return; }
        const line = document.createElement('p');
        line.innerHTML = prompt;
        line.append(command);
        const answer = document.createElement('p');
        answer.className = 'fetch__reply';
        answer.textContent = reply;
        log.append(line, answer);
        log.scrollTop = log.scrollHeight;
        term.querySelector('.fetch__body').scrollTop = 1e9;
    });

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
