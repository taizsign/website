<?php

declare(strict_types=1);

/* Vérifications sans dépendance : php tests/run.php (code de sortie 1 en cas d'échec). */

require dirname(__DIR__) . '/src/bootstrap.php';

use App\Container;
use App\Database\ContentTranslation;
use App\Http\Request;
use App\Kernel;
use App\Service\FeedReader;
use App\Service\SkillQuery;

$failed = 0;
$check = static function (string $what, bool $ok) use (&$failed): void {
    $failed += $ok ? 0 : 1;
    echo $ok ? 'ok     ' : 'ÉCHEC  ', $what, "\n";
};
$throws = static function (callable $work): bool {
    try {
        $work();
        return false;
    } catch (RuntimeException) {
        return true;
    }
};
set_error_handler(static fn (int $no, string $message) => throw new ErrorException($message));

$root = dirname(__DIR__);
$container = new Container($root, require $root . '/config/app.php', Kernel::routes());
$view = $container->view();
$rows = static fn (array $get, string $locale = 'fr'): array
    => SkillQuery::fromRequest(new Request('GET', '/', $get), $locale)->run($container->db($locale))['rows'];

// frise : de deux étiquettes qui se chevaucheraient, la plus ancienne monte d'une rangée, la dernière se tourne vers la gauche
$spots = App\View\Timeline::place([['at' => 2021.5, 'width' => 20], ['at' => 2022.0, 'width' => 20], ['at' => 2026.9, 'width' => 20]], 2021, 2027);
$check('frise : chevauchement évité, le plus ancien monte', $spots[0]['row'] === 1 && $spots[1]['row'] === 0);
$check('frise : étiquette du bord tournée vers la gauche', $spots[2]['end'] && $spots[2]['row'] === 0);

$all = $rows([]);
$check('filtre vide : aucune ligne', $rows(['domaine' => ['']]) === []);
$check('valeur inconnue écartée', $rows(['domaine' => "x') OR 1=1"]) === []);
$check('même filtre en français et en anglais', count($rows(['statut' => 'objectif'])) === count($rows(['status' => 'goal'], 'en')));

$html = $view->partial('partials/skill-results', ['rows' => [...$all, ['name' => 'Autre Linux'] + $all[0]], 'projects' => []]);
$check('arbre : logo en double, rien ne disparaît', substr_count($html, '<li class="name') === count($all) + 1);
$check('cases : toutes les lignes', substr_count($html, '<li class="sk ') === count($all) + 1);

$dir = sys_get_temp_dir() . '/portfolio-test-' . getmypid();
mkdir($dir);
file_put_contents($feed = $dir . '/flux.xml', '<html><body>erreur</body></html>');
file_put_contents($cache = $dir . '/feed-' . md5($feed) . '.json', '[{"title":"a","url":"https://a","date":null}]');
$check('flux sans article : ancien cache gardé', (new FeedReader($dir))->refresh($feed) === null && str_contains(file_get_contents($cache), 'https://a'));
unlink($cache);
$check('flux cassé sans cache : échec retenu', (new FeedReader($dir))->latest($feed) === [] && is_file($cache));

file_put_contents($dir . '/skills.php', "<?php return ['skills' => ['Disparue' => ['Gone', '']]];");
file_put_contents($dir . '/journey.php', '<?php return [[], []];');
$translation = new ContentTranslation($dir);
$check('traduction orpheline refusée', $throws(fn () => $translation->apply('skills', [['Linux', '', 0, '', '', [], '']])));
$check('traduction décalée refusée', $throws(fn () => $translation->apply('journey', [[]])));

array_map('unlink', glob($dir . '/*'));
rmdir($dir);
exit($failed > 0 ? 1 : 0);
