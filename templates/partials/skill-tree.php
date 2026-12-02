<?php
/**
 * Résultats de la console, dessinés en arbre de compétences : un arbre par domaine,
 * chaque compétence reliée à celles qui la débloquent (Linux → Bash → Ansible).
 * L'anneau autour d'une compétence dit son niveau, sa couleur son statut :
 * acquise allumée, en cours en violet, objectif en pointillés, encore verrouillé.
 * Survolée, touchée ou atteinte au clavier, une compétence allume le chemin qui y mène
 * et ouvre sa fiche (extras.js, initSkillTree).
 *
 * Rendu côté serveur dans tous les cas : la console récupère ce même HTML en JSON
 * quand on modifie la requête. Une compétence dont le prérequis est filtré remonte d'un cran.
 *
 * @var App\View\View $this
 * @var list<array<string, mixed>> $rows
 * @var array<string, string> $projects  slug => titre
 * @var string $order  clé de tri de la requête (niveau, statut, domaine, nom)
 */
use App\Service\SkillQuery;

$order ??= 'niveau';

$domains = [
    'systèmes' => $this->t('Systèmes'),
    'réseaux'  => $this->t('Réseaux'),
    'bdd'      => $this->t('Bases de données'),
    'dev'      => $this->t('Développement'),
    'outils'   => $this->t('Outils et cloud'),
];
$levels = [
    4 => $this->t('Confirmé'),
    3 => $this->t('Autonome'),
    2 => $this->t('En pratique'),
    1 => $this->t('Notions'),
    0 => $this->t('À apprendre'),
];
$statuses = [
    'acquis'   => $this->t('Acquis'),
    'en cours' => $this->t('En cours'),
    'objectif' => $this->t('Objectif'),
];

// preuves qui renvoient vers une page du site plutôt que vers un projet
$pages = [$this->t('Veille technologique') => $this->url('watch')];

// compétence => celles qui la débloquent, dans son domaine
$requires = [
    'winserver'     => ['windows'],
    'powershell'    => ['windows'],
    'gnubash'       => ['linux'],
    'proxmox'       => ['linux'],
    'docker'        => ['linux'],
    'security'      => ['linux', 'windows'],
    'ansible'       => ['gnubash'],
    'grafana'       => ['proxmox'],
    'backup'        => ['proxmox'],
    'network'       => ['hardware'],
    'nginx'         => ['network'],
    'opnsense'      => ['network'],
    'cisco'         => ['network'],
    'wireguard'     => ['opnsense'],
    'mysql'         => ['model'],
    'sqlite'        => ['model'],
    'doctrine'      => ['mysql'],
    'postgresql'    => ['mysql'],
    'dba'           => ['mysql'],
    'symfony'       => ['php'],
    'api'           => ['php', 'csharp'],
    'tests'         => ['php', 'csharp'],
    'githubactions' => ['git'],
];
// clé d'une compétence : son logo ; Windows Server partage celui de Windows
$keyOf = static fn (array $row): string => $row['logo'] === 'windows' && str_contains($row['name'], 'Server') ? 'winserver' : $row['logo'];

/**
 * Place un arbre : colonne = profondeur (nombre de prérequis enchaînés), rang = position
 * dans la colonne, rapprochée de ses parents. Coordonnées en cases : x de 0 à $cols, y de 0 à $rows.
 *
 * @return array{nodes: array<string, array<string, mixed>>, parents: array<string, list<string>>, x: array<string, float>, y: array<string, float>, cols: int, rows: int}
 */
$layout = static function (array $skills) use ($requires, $keyOf): array {
    $nodes = [];
    foreach ($skills as $row) {
        $nodes[$keyOf($row)] = $row;
    }
    $parents = [];
    foreach ($nodes as $k => $_) {
        $parents[$k] = array_values(array_filter($requires[$k] ?? [], static fn (string $p): bool => isset($nodes[$p])));
    }
    $depth = [];
    $deep = static function (string $k) use (&$deep, &$depth, $parents): int {
        return $depth[$k] ??= $parents[$k] === [] ? 0 : 1 + max(array_map($deep, $parents[$k]));
    };
    $tiers = [];
    foreach ($nodes as $k => $_) {
        $tiers[$deep($k)][] = $k;
    }
    ksort($tiers);
    $rows = max(array_map('count', $tiers));
    $x = $y = [];
    foreach ($tiers as $t => $keys) {
        if ($t > 0) {
            $mean = static fn (string $k): float => array_sum(array_map(static fn (string $p): float => $y[$p], $parents[$k])) / count($parents[$k]);
            usort($keys, static fn (string $a, string $b): int => $mean($a) <=> $mean($b));
        }
        foreach ($keys as $i => $k) {
            $x[$k] = $t + .5;
            $y[$k] = ($rows - count($keys)) / 2 + $i + .5;
        }
    }

    return ['nodes' => $nodes, 'parents' => $parents, 'x' => $x, 'y' => $y, 'cols' => count($tiers), 'rows' => $rows];
};

$summary = function (array $skills): string {
    $count = array_count_values(array_column($skills, 'status'));
    $parts = [];
    if (isset($count['acquis'])) {
        $parts[] = $this->plural($count['acquis'], 'acquise');
    }
    if (isset($count['en cours'])) {
        $parts[] = $this->t('{n}&nbsp;en cours', ['n' => $count['en cours']]);
    }
    if (isset($count['objectif'])) {
        $parts[] = $this->plural($count['objectif'], 'objectif');
    }

    return implode(', ', $parts);
};

// anneau de niveau : un quart de tour par niveau, sur un cercle de longueur 4 (rien au niveau 0)
$ring = static fn (int $level): string => sprintf(
    '<svg class="ring" viewBox="0 0 40 40" aria-hidden="true"><circle class="ring__track" cx="20" cy="20" r="18" pathLength="4"/>%s</svg>',
    $level > 0 ? sprintf('<circle class="ring__arc" cx="20" cy="20" r="18" pathLength="4" stroke-dasharray="%d 4"/>', $level) : '',
);

// une seule planche par domaine, dans l'ordre de la console ou, triée par domaine, dans celui de la requête
$plates = $order === 'domaine' ? [] : array_fill_keys(SkillQuery::DOMAINS, []);
foreach ($rows as $row) {
    $plates[$row['domain']][] = $row;
}
$plates = array_filter($plates);

$uid = 0;
?>
<?php if ($plates === []): ?>
    <p class="skills-empty"><?= $this->t('Aucune ligne. La requête est valide, elle ne renvoie simplement rien&nbsp;: réactivez une valeur.') ?></p>
<?php else: ?>
    <div class="specimen" data-specimen>
        <div class="specimen__head">
            <div class="tester">
                <label class="tester__label" for="specimen-search"><?= $this->t('Chercher une compétence') ?></label>
                <input class="tester__input" id="specimen-search" type="search" data-skill-search autocomplete="off" spellcheck="false"
                       placeholder="<?= $this->t('Linux, SQL ou Docker') ?>">
                <span class="tester__count" data-skill-count aria-live="polite"
                      data-none="<?= $this->t('Aucune compétence trouvée') ?>" data-one="<?= $this->t('1 compétence trouvée') ?>" data-many="<?= $this->t('{n} compétences trouvées') ?>"></span>
            </div>
            <div class="key">
                <p class="key__row">
                    <span class="key__title"><?= $this->t("L'anneau dit le niveau") ?></span>
                    <span class="key__steps">
                        <?php foreach ($levels as $level => $label): ?>
                            <span class="key__step name--<?= $level === 0 ? 'objectif' : 'acquis' ?>"><span class="node node--key"><?= $ring($level) ?></span><span class="key__label"><?= $label ?></span></span>
                        <?php endforeach; ?>
                    </span>
                </p>
                <p class="key__row">
                    <span class="key__title"><?= $this->t('La couleur dit le statut') ?></span>
                    <span class="key__steps">
                        <?php foreach ($statuses as $status => $label): ?>
                            <span class="key__step name--<?= str_replace(' ', '-', $status) ?>"><span class="node node--key"><?= $ring($status === 'objectif' ? 0 : 3) ?></span><span class="key__label"><?= $label ?></span></span>
                        <?php endforeach; ?>
                    </span>
                </p>
                <p class="key__hint"><?= $this->t('Survolez ou touchez une compétence pour voir ce qui y mène et lire ses preuves.') ?></p>
            </div>
        </div>

        <?php foreach ($plates as $domain => $skills): $tree = $layout($skills); ?>
            <section class="plate" data-reveal>
                <h2 class="rule plate__head"><span class="rule__title"><?= $domains[$domain] ?></span><span class="rule__dots" aria-hidden="true"></span><span class="rule__meta"><?= $summary($skills) ?></span></h2>

                <div class="tree-scroll">
                    <div class="tree" style="--cols: <?= $tree['cols'] ?>; --rows: <?= $tree['rows'] ?>">
                        <svg class="tree__links" viewBox="0 0 <?= $tree['cols'] ?> <?= $tree['rows'] ?>" preserveAspectRatio="none" aria-hidden="true">
                            <?php foreach ($tree['parents'] as $k => $ps): foreach ($ps as $p):
                                [$x1, $y1, $x2, $y2] = [$tree['x'][$p], $tree['y'][$p], $tree['x'][$k], $tree['y'][$k]];
                                $mid = ($x1 + $x2) / 2;
                            ?>
                                <path class="link link--<?= str_replace(' ', '-', $tree['nodes'][$k]['status']) ?>" data-from="<?= $p ?>" data-to="<?= $k ?>" pathLength="1" style="--t: <?= $x1 - .5 ?>"
                                      d="M<?= $x1 ?> <?= $y1 ?>C<?= $mid ?> <?= $y1 ?> <?= $mid ?> <?= $y2 ?> <?= $x2 ?> <?= $y2 ?>"/>
                            <?php endforeach; endforeach; ?>
                        </svg>
                        <ul class="tree__nodes">
                            <?php foreach ($tree['nodes'] as $k => $row):
                                $id = 'note-' . ++$uid;
                                $level = (int) $row['level'];
                                $proofs = $row['proof'] === null ? [] : explode(' | ', $row['proof']);
                                $linked = array_intersect_key($projects, array_flip($row['projects']));
                                $unlockedBy = array_map(static fn (string $p): string => $tree['nodes'][$p]['name'], $tree['parents'][$k]);
                            ?>
                                <li class="name name--<?= str_replace(' ', '-', $row['status']) ?>" data-key="<?= $k ?>" data-req="<?= implode(' ', $tree['parents'][$k]) ?>"
                                    style="--x: <?= $tree['x'][$k] / $tree['cols'] * 100 ?>%; --y: <?= $tree['y'][$k] / $tree['rows'] * 100 ?>%; --t: <?= $tree['x'][$k] - .5 ?>">
                                    <button class="name__btn" type="button" aria-expanded="false" aria-describedby="<?= $id ?>">
                                        <span class="node"><?= $ring($level) ?><img src="<?= $this->asset('img/logos/' . $row['logo'] . '.svg') ?>" alt="" width="26" height="26" loading="lazy"></span>
                                        <span class="name__text"><?= $this->e($row['name']) ?></span>
                                        <span class="name__level"><?= $levels[$level] ?></span>
                                    </button>
                                    <div class="name__note">
                                        <p class="note__head"><img src="<?= $this->asset('img/logos/' . $row['logo'] . '.svg') ?>" alt="" width="20" height="20" loading="lazy"><strong><?= $this->e($row['name']) ?></strong></p>
                                        <div class="note__body" id="<?= $id ?>">
                                            <p class="note__rating"><?= $levels[$level] ?>, <?= $this->e($row['status_label']) ?></p>
                                            <p class="note__detail"><?= $this->e($row['detail']) ?></p>
                                            <?php if ($unlockedBy !== []): ?>
                                                <p class="note__proof"><span class="note__label"><?= $this->t('Débloquée par') ?></span> <?= $this->e(implode(', ', $unlockedBy)) ?></p>
                                            <?php endif; ?>
                                            <?php if ($proofs !== []): ?>
                                                <p class="note__proof"><span class="note__label"><?= $this->t(count($proofs) > 1 ? 'Preuves' : 'Preuve') ?></span>
                                                    <?php foreach ($proofs as $p => $proof): $slug = array_search($proof, $linked, true); ?><?= $p > 0 ? ', ' : '' ?><?php if ($slug !== false): ?><a href="<?= $this->url('project', ['slug' => (string) $slug]) ?>"><?= $this->e($proof) ?></a><?php elseif (isset($pages[$proof])): ?><a href="<?= $pages[$proof] ?>"><?= $this->e($proof) ?></a><?php else: ?><?= $this->e($proof) ?><?php endif; ?><?php endforeach; ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
