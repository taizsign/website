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
$data = ['rows' => $rows, 'projects' => $projects, 'order' => $order ?? 'niveau'];
?>
<div class="skill-view" data-skill-view="arbre"><?= $this->partial('partials/skill-tree', $data) ?></div>
<div class="skill-view" data-skill-view="cases"><?= $this->partial('partials/skill-matrix', $data) ?></div>
