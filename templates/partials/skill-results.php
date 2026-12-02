<?php
/**
 * Résultats de la console : les mêmes lignes en deux vues, l'arbre de compétences et la matrice
 * de cases. Le sélecteur de la page (skills.php) choisit laquelle s'affiche (data-view sur .result) ;
 * les cases par défaut et sans JavaScript.
 *
 * @var App\View\View $this
 * @var list<array<string, mixed>> $rows
 * @var array<string, string> $projects
 * @var string $order
 */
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
// preuves qui renvoient vers une page du site plutôt que vers un projet
$pages = [$this->t('Veille technologique') => $this->url('watch')];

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

// preuves d'une compétence, avec un lien quand elles en ont un
$proofLinks = function (array $row) use ($projects, $pages): array {
    $linked = array_intersect_key($projects, array_flip($row['projects']));

    return array_map(function (string $proof) use ($linked, $pages): string {
        $slug = array_search($proof, $linked, true);
        $url = $slug !== false ? $this->url('project', ['slug' => (string) $slug]) : ($pages[$proof] ?? null);

        return $url === null ? $this->e($proof) : '<a href="' . $this->e($url) . '">' . $this->e($proof) . '</a>';
    }, $row['proof'] === null ? [] : explode(' | ', $row['proof']));
};

$data = compact('rows', 'order', 'domains', 'levels', 'summary', 'proofLinks');
?>
<?php if ($rows === []): ?>
    <p class="skills-empty"><?= $this->t('Aucune ligne. La requête est valide, elle ne renvoie simplement rien&nbsp;: réactivez une valeur.') ?></p>
<?php else: ?>
    <div class="skill-view" data-skill-view="arbre"><?= $this->partial('partials/skill-tree', $data) ?></div>
    <div class="skill-view" data-skill-view="cases"><?= $this->partial('partials/skill-matrix', ['levels' => array_reverse($levels, true)] + $data) ?></div>
<?php endif; ?>
