<?php
/**
 * Les projets de l'accueil en maquettes éclatées : une dalle isométrique par couche, de ce que voit
 * l'utilisateur (en haut) jusqu'au serveur (en bas). Tout vient de la stack du projet en base.
 * La liste détaillée, avec les schémas, reste sur la page Projets.
 *
 * @var App\View\View $this
 * @var list<App\Domain\Project> $projects
 */

// couche => rôle, de haut en bas ; les outils de travail ne font pas partie de l'édifice
$roles = ['Client' => 'ui', 'Frontend' => 'ui', 'API' => 'app', 'Backend' => 'app', 'Données' => 'data', 'Data' => 'data', 'Infra' => 'infra'];

// icône d'explorateur de fichiers, devant « Lire le dossier »
$folder = '<svg class="folder" viewBox="0 0 36 30" aria-hidden="true"><path class="folder__back" d="M2 5a3 3 0 0 1 3-3h8.2a3 3 0 0 1 2.2 1L18 6h13a3 3 0 0 1 3 3v16a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3z"/><rect class="folder__page" x="6" y="8" width="24" height="16" rx="1"/><path class="folder__front" d="M2 13a2 2 0 0 1 2-2h28a2 2 0 0 1 2 2v12a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3z"/><path class="folder__tab" d="M11 28v-4.5A2.5 2.5 0 0 1 13.5 21h9a2.5 2.5 0 0 1 2.5 2.5V28z"/></svg>';

// dalle : demi-largeur, demi-hauteur, épaisseur, écart entre deux dalles ; centre de la dalle du bas
[$w, $h, $t, $gap, $cx, $base] = [104, 44, 30, 92, 112, 392];
?>
<ol class="towers">
    <?php foreach ($projects as $project):
        $layers = array_intersect_key($project->stack, $roles);
        uksort($layers, static fn (string $a, string $b): int => array_search($a, array_keys($roles), true) <=> array_search($b, array_keys($roles), true));
        $last = count($layers) - 1;
        $top = $base - $last * ($gap + 12) - $h - 6; // la place de l'écart au survol
        $url = $this->url('project', ['slug' => $project->slug]);
    ?>
        <li class="tower" data-reveal>
            <?php // la maquette s'ouvre en 3D (viewer.js) ; sans JavaScript, elle mène au dossier ?>
            <a class="tower__open" href="<?= $url ?>" data-viewer aria-label="<?= $this->t('Voir la maquette en 3D') ?>, <?= $this->e($project->title) ?>">
                <svg class="tower__art" viewBox="0 <?= $top ?> 400 <?= 480 - $top ?>" aria-hidden="true">
                    <?php $g = $base + $t + 14; ?>
                    <path class="tower__ground" d="M<?= $cx ?> <?= $g - $h ?>l<?= $w ?> <?= $h ?>l-<?= $w ?> <?= $h ?>l-<?= $w ?> -<?= $h ?>z"/>
                    <?php // peint de bas en haut : chaque dalle passe devant celle qu'elle surplombe ?>
                    <?php foreach (array_reverse(array_keys($layers)) as $b => $layer): $y = $base - $b * $gap; $techs = array_slice($layers[$layer], 0, 3); ?>
                        <g class="slab slab--<?= $roles[$layer] ?>" style="--b: <?= $b ?>">
                            <path class="slab__left" d="M<?= $cx - $w ?> <?= $y ?>l<?= $w ?> <?= $h ?>v<?= $t ?>l-<?= $w ?> -<?= $h ?>z"/>
                            <path class="slab__right" d="M<?= $cx + $w ?> <?= $y ?>l-<?= $w ?> <?= $h ?>v<?= $t ?>l<?= $w ?> -<?= $h ?>z"/>
                            <path class="slab__top" d="M<?= $cx ?> <?= $y - $h ?>l<?= $w ?> <?= $h ?>l-<?= $w ?> <?= $h ?>l-<?= $w ?> -<?= $h ?>z"/>
                            <image href="<?= $this->techLogo($techs[0]) ?>" x="-21" y="-21" width="42" height="42" transform="translate(<?= $cx ?> <?= $y + 8 ?>) matrix(.92 .39 -.92 .39 0 0)"/>
                            <text class="slab__name" transform="matrix(1 <?= round($h / $w, 3) ?> 0 1 <?= $cx - $w + 13 ?> <?= round($y + 13 * $h / $w + $t * .66, 1) ?>)"><?= $this->e($layer) ?></text>
                            <path class="slab__lead" d="M<?= $cx + $w + 4 ?> <?= $y + 10 ?>h18"/>
                            <text class="slab__techs" x="<?= $cx + $w + 30 ?>" y="<?= $y + 14 - (count($techs) - 1) * 8 ?>"><?php foreach ($techs as $k => $tech): ?><tspan x="<?= $cx + $w + 30 ?>" dy="<?= $k ? 16 : 0 ?>"><?= $this->e($tech) ?></tspan><?php endforeach; ?></text>
                        </g>
                        <?php if ($b < $last): // le lien vers la dalle du dessus, et le paquet qui descend ?>
                            <g class="tower__wire" style="--b: <?= $b ?>"><path d="M<?= $cx ?> <?= $y - 8 ?>v-<?= $gap ?>"/><rect x="<?= $cx - 4 ?>" y="<?= $y - 40 ?>" width="8" height="8"/></g>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </svg>
            </a>
            <a class="tower__link" href="<?= $url ?>">
                <div class="tower__text">
                    <?php // data-project-title : d'une page à l'autre, ce titre devient celui du dossier (wipe.js) ?>
                    <h3 class="tower__title" data-project-title="<?= $url ?>"><?= $this->breakable($project->title) ?></h3>
                    <span class="tower__more"><?= $folder ?><span class="link"><?= $this->t('Lire le dossier') ?></span></span>
                </div>
            </a>
            <template>
                <div class="viewer__head">
                    <h2 class="viewer__title" id="viewer-title"><?= $this->breakable($project->title) ?>&#8288;<span class="title-semi" aria-hidden="true">;</span></h2>
                    <p class="viewer__tagline"><?= $this->e($project->tagline) ?></p>
                    <p class="viewer__hint"><span class="viewer__hint-mouse"><?= $this->t('Cliquez sur une couche, glissez pour tourner, molette pour zoomer') ?></span><span class="viewer__hint-touch"><?= $this->t('Touchez une couche, glissez pour tourner') ?></span></p>
                </div>
                <div class="viewer__keys" role="group" aria-label="<?= $this->t('Couches du projet') ?>">
                    <?php foreach (array_keys($layers) as $k => $layer): ?><button type="button" data-pick="<?= $last - $k ?>" aria-pressed="false"><?= $this->e($layer) ?></button><?php endforeach; ?>
                </div>
                <div class="viewer__details" aria-live="polite">
                    <?php foreach (array_keys($layers) as $k => $layer): ?>
                        <div class="viewer__detail" data-detail="<?= $last - $k ?>" hidden>
                            <h3><span><?= $this->e($layer) ?></span></h3>
                            <ul>
                                <?php foreach ($layers[$layer] as $n => $tech): ?>
                                    <li style="--i: <?= $n ?>"><span><img src="<?= $this->techLogo($tech) ?>" alt="" width="24" height="24"><?= $this->e($tech) ?></span></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>
                <a class="viewer__more" href="<?= $url ?>"><?= $folder ?><span class="link"><?= $this->t('Lire le dossier') ?></span></a>
                <div class="model" style="--n: <?= $last ?>">
                    <span class="model__wire"></span><span class="model__packet"></span>
                    <?php foreach (array_reverse(array_keys($layers)) as $b => $layer): $techs = array_slice($layers[$layer], 0, 3); ?>
                        <div class="box box--<?= $roles[$layer] ?>" data-layer="<?= $b ?>" style="--b: <?= $b ?>">
                            <div class="box__top"><img src="<?= $this->techLogo($techs[0]) ?>" alt="" draggable="false"><i></i><i></i><i></i><i></i></div>
                            <div class="box__bottom"></div>
                            <div class="box__side"><?= $this->e($layer) ?></div>
                            <div class="box__side"><small><?= $this->e(implode(' / ', $techs)) ?></small></div>
                            <div class="box__side"><?= $this->e($layer) ?></div>
                            <div class="box__side"><small><?= $this->e(implode(' / ', $techs)) ?></small></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </template>
        </li>
    <?php endforeach; ?>
</ol>
<dialog class="viewer" data-viewer-dialog aria-labelledby="viewer-title">
    <div class="viewer__stage" tabindex="0" data-viewer-stage aria-label="<?= $this->t('Maquette en 3D, les flèches du clavier la font tourner') ?>"></div>
    <svg class="viewer__callout" aria-hidden="true"><path/><rect width="9" height="9"/></svg>
    <div data-viewer-panel></div>
    <button class="viewer__close" type="button" data-viewer-close aria-label="<?= $this->t('Fermer') ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
</dialog>
