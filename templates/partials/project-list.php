<?php
/**
 * La page Projets en fenêtre d'explorateur de fichiers : l'arborescence à gauche, les dossiers en vue
 * détaillée, et le volet d'aperçu dessous (phrase, faits, schéma d'architecture).
 * Un clic sélectionne un dossier, un double-clic ou Entrée l'ouvre (explorer.js). Sans JavaScript,
 * chaque ligne est un simple lien vers le dossier.
 *
 * @var App\View\View $this
 * @var list<App\Domain\Project> $projects
 * @var string $search  le champ de filtre par technologie, rendu par la page
 */
$folder = $this->partial('partials/folder');
// les dépôts GitHub sans dossier sur le site : des raccourcis qui ouvrent GitHub
$repos = [
    ['setup-computer', $this->t('Script PowerShell qui prépare un poste Windows en une commande. Détaillé dans le <span class="u">Labo</span>.'), 'PowerShell'],
    ['mesvoyages', $this->t('Application Symfony&nbsp;: catalogue de visites, formulaire de contact, authentification et jeux de données de test.'), 'PHP'],
];
$github = rtrim((string) $this->get('site')['github'], '/');
?>
<button class="explorer-reopen" type="button" data-explorer-reopen hidden><?= $folder ?><?= $this->t("Rouvrir l'explorateur") ?></button>
<div class="explorer" data-explorer>
    <div class="explorer__bar">
        <span class="explorer__name"><?= $folder ?><?= $this->t('Projets') ?></span>
        <span class="explorer__ctl">
            <button type="button" data-act="min" aria-label="<?= $this->t('Réduire la fenêtre') ?>" title="<?= $this->t('Réduire') ?>" aria-pressed="false"></button>
            <button type="button" data-act="full" aria-label="<?= $this->t('Agrandir la fenêtre') ?>" title="<?= $this->t('Agrandir') ?>" aria-pressed="false"></button>
            <button type="button" data-act="close" aria-label="<?= $this->t('Fermer la fenêtre') ?>" title="<?= $this->t('Fermer') ?>"></button>
        </span>
    </div>
    <div class="explorer__tools">
        <p class="explorer__path"><a href="<?= $this->url('home') ?>">raphael-jacquis.fr</a><span>›</span><?= $this->t('projets') ?></p>
        <?= $search ?>
    </div>
    <div class="explorer__body">
        <nav class="explorer__tree" aria-label="<?= $this->t('Arborescence') ?>">
            <a href="<?= $this->url('home') ?>">~</a>
            <span class="is-open"><?= $folder ?><?= $this->t('projets') ?></span>
            <?php foreach ($projects as $project): ?>
                <a class="explorer__leaf" href="<?= $this->url('project', ['slug' => $project->slug]) ?>" data-select="<?= $project->slug ?>"><?= $folder ?><?= $this->e($project->title) ?></a>
            <?php endforeach; ?>
            <a href="<?= $github ?>" target="_blank" rel="noopener"><?= $folder ?>GitHub</a>
        </nav>

        <div class="explorer__main">
            <div class="explorer__head" aria-hidden="true">
                <span><?= $this->t('Nom') ?></span><span><?= $this->t('Année') ?></span><span><?= $this->t('Type') ?></span><span><?= $this->t('Technologies') ?></span>
            </div>
            <ul class="explorer__list">
                <?php foreach ($projects as $i => $project): ?>
                    <li class="project<?= $i === 0 ? ' is-selected' : '' ?>" data-techs="<?= $this->e(mb_strtolower(implode('|', $this->techList($project)))) ?>">
                        <a class="explorer__row" href="<?= $this->url('project', ['slug' => $project->slug]) ?>" data-select="<?= $project->slug ?>">
                            <span class="explorer__file"><?= $folder ?><?= $this->e($project->title) ?></span>
                            <span><?= $project->year ?></span>
                            <span><?= $this->e($project->context) ?></span>
                            <span class="explorer__techs"><?php foreach ($project->headlineStack(4) as $tech): ?><img src="<?= $this->techLogo($tech) ?>" alt="<?= $this->e($tech) ?>" title="<?= $this->e($tech) ?>" width="18" height="18" loading="lazy"><?php endforeach; ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
                <?php foreach ($repos as [$name, $desc, $tech]): ?>
                    <li>
                        <a class="explorer__row explorer__row--link" href="<?= $github ?>/<?= $name ?>" target="_blank" rel="noopener">
                            <span class="explorer__file"><svg class="explorer__shortcut" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-3.2 19.5c.5.1.7-.2.7-.5v-1.7c-2.8.6-3.4-1.3-3.4-1.3-.5-1.2-1.1-1.5-1.1-1.5-.9-.6.1-.6.1-.6 1 .1 1.5 1 1.5 1 .9 1.5 2.4 1.1 2.9.8.1-.7.4-1.1.6-1.3-2.2-.3-4.6-1.1-4.6-5 0-1.1.4-2 1-2.7-.1-.3-.4-1.3.1-2.7 0 0 .8-.3 2.8 1a9.6 9.6 0 0 1 5 0c1.9-1.3 2.8-1 2.8-1 .5 1.4.2 2.4.1 2.7.6.7 1 1.6 1 2.7 0 3.9-2.4 4.7-4.6 5 .4.3.7.9.7 1.9V21c0 .3.2.6.7.5A10 10 0 0 0 12 2z"/></svg><?= $name ?></span>
                            <span></span>
                            <span><?= $this->t('Dépôt GitHub') ?></span>
                            <span class="explorer__techs"><img src="<?= $this->techLogo($tech) ?>" alt="<?= $tech ?>" title="<?= $tech ?>" width="18" height="18" loading="lazy"></span>
                            <span class="explorer__desc"><?= $desc ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <?php foreach ($projects as $i => $project):
                $url = $this->url('project', ['slug' => $project->slug]);
                $layers = array_filter($project->stack, static fn (string $layer): bool => !in_array($layer, ['Outils', 'Tools'], true), ARRAY_FILTER_USE_KEY);
            ?>
                <section class="explorer__preview" data-preview="<?= $project->slug ?>" aria-label="<?= $this->t('Aperçu') ?>"<?= $i === 0 ? '' : ' hidden' ?>>
                    <div class="explorer__info">
                        <?php // data-project-title : d'une page à l'autre, ce titre devient celui du dossier (wipe.js) ?>
                        <h3 class="explorer__title"><a href="<?= $url ?>" data-project-title="<?= $url ?>"><?= $this->breakable($project->title) ?></a></h3>
                        <p class="explorer__tagline"><?= $this->e($project->tagline) ?></p>
                        <dl class="explorer__facts">
                            <div><dt><?= $this->t('Rôle') ?></dt><dd><?= $this->e($project->role) ?></dd></div>
                            <?php foreach ($layers as $layer => $techs): ?>
                                <div><dt><?= $this->e($layer) ?></dt><dd><?= $this->e(implode(', ', $techs)) ?></dd></div>
                            <?php endforeach; ?>
                        </dl>
                        <a class="tower__more" href="<?= $url ?>"><?= $folder ?><span class="link"><?= $this->t('Ouvrir le dossier') ?></span></a>
                    </div>
                    <figure class="explorer__schema"><?= $this->topology($project->architecture, 'topo-' . $project->slug) ?></figure>
                </section>
            <?php endforeach; ?>
        </div>
    </div>
    <p class="explorer__status"><?= $this->t('{n} éléments', ['n' => count($projects) + count($repos)]) ?></p>
</div>
