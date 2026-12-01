/*
 * Chargé de façon bloquante dans <head>, avant le premier affichage.
 * - marque <html> avec .js, mais seulement si le navigateur sait lancer les modules
 *   du site : sur un navigateur trop ancien, tout reste affiché, simplement sans animation ;
 * - marque la première page de la visite (.is-first) : le logo ne s'écrit qu'à ce moment-là ;
 * - transition entre pages : prépare l'arrivée, par une View Transition (Chromium, Safari)
 *   ou, ailleurs, par l'effacement de wipe.js (la page reste masquée le temps que la trame la découvre) ;
 * - filet de sécurité : si les scripts ne démarrent pas, on réaffiche tout au bout de 3 s.
 *
 * Écrit sans syntaxe récente : un navigateur ancien doit pouvoir le lire sans erreur.
 */
(function () {
    var root = document.documentElement;
    var modules = 'noModule' in document.createElement('script');

    if (!modules) return;
    root.classList.add('js');

    // Filtre de lumière bleue mémorisé : appliqué avant l'affichage, sans flash.
    try {
        if (localStorage.getItem('nightlight') === '1') root.classList.add('night');
    } catch (e) { /* stockage indisponible */ }

    var arriving = false;
    try {
        if (!sessionStorage.getItem('visited')) {
            root.classList.add('is-first');
            sessionStorage.setItem('visited', '1');
        }
        arriving = sessionStorage.getItem('wipe') === '1';
        sessionStorage.removeItem('wipe');
    } catch (e) {
        root.classList.add('is-first'); // stockage indisponible : chaque page est une première
    }

    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (arriving && !reduce) {
        root.classList.add('is-arriving');
        setTimeout(function () { root.classList.add('is-revealing'); }, 1500);
    }

    /*
     * Arrivée par une View Transition (la feuille de style la dessine, voir app.css) :
     * l'en-tête de la page est déjà formé, sans ses apparitions ; et si l'on revient d'un dossier
     * de projet, son titre retrouve sa place dans la liste (wipe.js l'a nommé au départ).
     */
    var NAME = 'project-title';
    function inView(el) {
        var r = el.getBoundingClientRect();
        return r.bottom > 0 && r.top < window.innerHeight;
    }

    // Les animations d'arrivée (la main, la nuée) attendent que la page soit découverte :
    // à la fin de la View Transition s'il y en a une. Pendant la transition, la page est redessinée
    // à travers le masque de points à chaque image, et la main comme la nuée y gelaient.
    var revealed;
    window.pageRevealed = new Promise(function (resolve) { revealed = resolve; });
    if (!('onpagereveal' in window)) revealed();
    setTimeout(function () { revealed(); }, 3000); // filet de sécurité : jamais d'attente sans fin

    window.addEventListener('pagereveal', function (event) {
        var titles = document.querySelectorAll('[data-project-title], .case__title');
        var i;
        // noms posés lors d'un départ précédent (page revenue du cache) : on repart de zéro
        for (i = 0; i < titles.length; i++) titles[i].style.viewTransitionName = '';

        var transition = event.viewTransition;
        if (!transition) { revealed(); return; }
        transition.finished.then(revealed, revealed);
        root.classList.add('vt');

        var from = null;
        try {
            from = sessionStorage.getItem('vt-from');
            sessionStorage.removeItem('vt-from');
        } catch (e) { /* stockage indisponible */ }
        if (!from) return;

        var targets = document.querySelectorAll('[data-project-title]');
        for (i = 0; i < targets.length; i++) {
            if (targets[i].getAttribute('data-project-title') !== from || !inView(targets[i])) continue;
            var heading = document.querySelector('.case__title');
            if (heading) heading.style.viewTransitionName = 'none';
            targets[i].style.viewTransitionName = NAME;
            var done = function () {
                for (var j = 0; j < titles.length; j++) titles[j].style.viewTransitionName = '';
            };
            transition.finished.then(done, done);
            break;
        }
    });

    // app.js ajoute .is-ready dès que les apparitions sont branchées.
    // S'il ne l'a pas fait à temps (fichier bloqué, erreur), on rend la page visible telle quelle.
    setTimeout(function () {
        if (!root.classList.contains('is-ready')) {
            root.classList.remove('js', 'is-arriving');
            root.classList.add('is-revealing');
        }
    }, 3000);
})();
