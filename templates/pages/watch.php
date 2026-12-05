<?php
/**
 * @var App\View\View $this
 * @var array<string, list<App\Domain\WatchItem>> $watch
 * @var list<array{name: string, url: string, items: list<array{title: string, url: string, date: ?int}>}> $feeds
 */
$formatter = new IntlDateFormatter($this->locale() === 'fr' ? 'fr_FR' : 'en_GB', IntlDateFormatter::MEDIUM, IntlDateFormatter::NONE, 'Europe/Paris', pattern: 'd MMM');
$intro = $watch['intro'] ?? [];
?>
<?= $this->partial('partials/gate', ['key' => 'watch', 'text' => $this->t("Cette veille a été réalisée pour les épreuves du BTS SIO de 2026 et n'a pas été mise à jour depuis.")]) ?>
<section class="page-head">
    <div class="wrap">
        <p class="crumb" data-reveal><a href="<?= $this->url('home') ?>">~</a> / <?= $this->t('veille') ?></p>
        <?= $this->rule($this->t('Veille technologique')) ?>
        <h1 class="h1 h1--long" data-reveal><?= $this->t("L'IA générative dans le développement logiciel") ?>&#8288;<span class="title-semi" aria-hidden="true">;</span></h1>
        <p class="lead lead--wide" data-reveal><?= $this->t("De l'assistant de code à l'agent autonome.") ?></p>
    </div>
</section>

<section class="section section--tight">
    <div class="wrap split">
        <div class="split__side">
            <?= $this->rule($this->t('Problématique')) ?>
        </div>
        <div class="split__main">
            <?php if (isset($intro[0])): ?>
                <p class="question" data-reveal><?= $this->inline($intro[0]->body) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <?php if (isset($intro[1])): ?>
        <div class="wrap split sub">
            <div class="split__side">
                <?= $this->rule($this->t('Sous-problématique')) ?>
            </div>
            <div class="split__main notes" data-reveal>
                <h2 class="notes__lead"><?= $this->e($intro[1]->title) ?></h2>
                <?= $this->text($intro[1]->body) ?>
                <?php if ($intro[1]->url !== null): ?>
                    <p><a class="link" href="<?= $this->e($intro[1]->url) ?>" target="_blank" rel="noopener"><?= $this->e($intro[1]->meta) ?></a></p>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php // chaque partie : un intitulé en marge, puis de simples paragraphes ouverts par leur sujet en gras ?>
<section class="section">
    <div class="wrap split">
        <div class="split__side">
            <?= $this->rule($this->t('Axes de recherche')) ?>
        </div>
        <ul class="split__main notes">
            <?php foreach ($watch['axis'] ?? [] as $axis): ?>
                <li class="note" data-reveal>
                    <h2 class="note__title"><?= $this->e($axis->title) ?></h2>
                    <p><?= $this->inline($axis->body) ?></p>
                    <p class="note__aside"><?= $this->e($axis->meta) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<?php
// la frise : les événements à leur vraie date, de la première année à la fin de la dernière
$events = $watch['event'] ?? [];
$from = $events === [] ? 0 : (int) floor(min(array_map(static fn ($e): float => $e->eventAt(), $events)));
$to = $events === [] ? 1 : (int) floor(max(array_map(static fn ($e): float => $e->eventAt(), $events))) + 1;
$when = function ($event): string {
    $parts = $event->eventParts();
    $month = mb_strtolower($parts['month']);

    return ($this->locale() === 'en' ? ucfirst($month) : $month) . ' ' . $parts['year'];
};
// largeur d'étiquette estimée en % d'une frise de 1100 px : environ 8,3 px par caractère du nom, 7 px pour la date
$spots = App\View\Timeline::place(array_map(static fn ($e): array => [
    'at'    => $e->eventAt(),
    'width' => (max(mb_strlen($e->title) * 8.3, mb_strlen($when($e)) * 7) + 12) / 11,
], $events), $from, $to);
$rows = $spots === [] ? 1 : max(array_column($spots, 'row')) + 1;
?>
<section class="section">
    <div class="wrap">
        <?= $this->rule($this->t('Chronologie')) ?>
        <div class="frise" data-frise data-reveal>
            <div class="frise__scroll">
                <div class="frise__plot" style="--rows: <?= $rows ?>">
                    <ol class="frise__events">
                        <?php foreach ($events as $i => $event): $spot = $spots[$i]; ?>
                            <li class="frise__item<?= $spot['end'] ? ' is-end' : '' ?>" style="--x: <?= $spot['x'] ?>%; --row: <?= $spot['row'] ?>">
                                <button class="frise__event" type="button" aria-controls="frise-<?= $i ?>" aria-pressed="false">
                                    <span class="frise__title"><?= $this->e($event->title) ?></span>
                                    <span class="frise__when"><?= $this->e($when($event)) ?></span>
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                    <div class="frise__axis" aria-hidden="true">
                        <?php for ($year = $from; $year <= $to; $year++): ?>
                            <span class="frise__year" style="--x: <?= round(($year - $from) / max(1, $to - $from) * 100, 2) ?>%"><?= $year ?></span>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
            <?php // sans JavaScript, tous les récits restent lisibles l'un sous l'autre ?>
            <div class="frise__details">
                <?php foreach ($events as $i => $event): ?>
                    <p class="frise__detail" id="frise-<?= $i ?>"><strong><?= $this->e($event->title) ?></strong><span class="frise__detail-when">, <?= $this->e($when($event)) ?></span>. <?= $this->inline($event->body) ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap split">
        <div class="split__side">
            <?= $this->rule($this->t('Synthèse')) ?>
        </div>
        <ul class="split__main notes">
            <?php foreach ($watch['insight'] ?? [] as $insight): ?>
                <li class="note" data-reveal>
                    <h2 class="note__title"><?= $this->e($insight->title) ?></h2>
                    <p><?= $this->inline($insight->body) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="section__head">
            <?= $this->rule($this->t('Le fil, en direct')) ?>
            <p class="feeds__note" data-reveal><?= $this->t('Les derniers articles de mes flux, récupérés par le serveur et mis en cache une heure. Votre navigateur ne contacte aucun de ces sites.') ?></p>
        </div>
        <div class="feeds">
            <?php foreach ($feeds as $feed): ?>
                <section class="feed" lang="<?= $this->e($feed['lang']) ?>" data-reveal>
                    <h3 class="feed__name"><?= $this->e($feed['name']) ?></h3>
                    <?php if ($feed['items'] === []): ?>
                        <p class="feed__empty"><?= $this->t('Flux indisponible pour le moment.') ?></p>
                    <?php else: ?>
                        <ul>
                            <?php foreach ($feed['items'] as $item): ?>
                                <li>
                                    <a href="<?= $this->e($item['url']) ?>" target="_blank" rel="noopener noreferrer"><?= $this->e($item['title']) ?></a>
                                    <?php if ($item['date'] !== null): ?><time><?= $this->e($formatter->format($item['date'])) ?></time><?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </section>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap split">
        <div class="split__side">
            <?= $this->rule($this->t('Sources')) ?>
        </div>
        <ul class="split__main notes">
            <?php foreach ($watch['source'] ?? [] as $source): ?>
                <li class="note" data-reveal>
                    <a class="note__title link" href="<?= $this->e((string) $source->url) ?>" target="_blank" rel="noopener"><?= $this->e($source->title) ?></a><p><?= $this->e($source->body) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
