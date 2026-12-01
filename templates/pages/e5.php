<?php
/**
 * @var App\View\View $this
 * @var list<string> $slides
 */
?>
<?= $this->partial('partials/gate', ['key' => 'e5', 'text' => $this->t("Ce support a été présenté aux épreuves du BTS SIO de 2026 et n'a pas été mis à jour depuis.")]) ?>
<section class="page-head">
    <div class="wrap">
        <p class="crumb" data-reveal><a href="<?= $this->url('home') ?>">~</a> / <a href="<?= $this->url('journey') ?>"><?= $this->t('parcours') ?></a> / e5</p>
        <h1 class="h1" data-reveal><?= $this->t('Épreuve E5') ?></h1>
        <p class="lead lead--wide" data-reveal><?= $this->t("Le support présenté à l'épreuve. Flèches du clavier pour naviguer, <kbd>F</kbd> pour le plein écran.") ?></p>
    </div>
</section>

<section class="section section--tight">
    <div class="wrap">
        <?php if ($slides === []): ?>
            <p class="lead"><?= $this->t('Les diapositives arrivent bientôt.') ?></p>
        <?php else: ?>
            <?php
            // shortcut: les copies en 480 et 960 px (img/e5/480, img/e5/960) sont faites à la main ; à refaire si les diapositives changent
            $copy = fn (string $slide, int $width): string => $this->asset(str_replace('img/e5/', "img/e5/{$width}/", $slide));
            ?>
            <div class="deck" data-deck>
                <div class="deck__stage" data-deck-stage>
                    <?php foreach ($slides as $i => $slide): ?>
                        <?php $attr = $i === 0 ? '' : 'data-'; // les suivantes, empilées sous la première, se chargent à l'approche (extras.js) ?>
                        <img class="deck__slide<?= $i === 0 ? ' is-active' : '' ?>" <?= $attr ?>src="<?= $this->asset($slide) ?>" <?= $attr ?>srcset="<?= $copy($slide, 480) ?> 480w, <?= $copy($slide, 960) ?> 960w, <?= $this->asset($slide) ?> 1920w" sizes="(min-width: 1500px) 1360px, 90vw" width="1920" height="1080" alt="<?= $this->t('Diapositive {n}', ['n' => $i + 1]) ?>" data-slide>
                    <?php endforeach; ?>
                </div>
                <div class="deck__controls">
                    <button class="deck__btn" type="button" data-deck-prev aria-label="<?= $this->t('Diapositive précédente') ?>">←</button>
                    <span class="deck__count"><span data-deck-current>1</span> / <?= count($slides) ?></span>
                    <button class="deck__btn" type="button" data-deck-next aria-label="<?= $this->t('Diapositive suivante') ?>">→</button>
                    <button class="deck__btn deck__btn--wide" type="button" data-deck-full><?= $this->t('Plein écran') ?></button>
                </div>
                <ol class="deck__thumbs">
                    <?php foreach ($slides as $i => $slide): ?>
                        <li><button type="button" class="<?= $i === 0 ? 'is-active' : '' ?>" data-deck-go="<?= $i ?>" aria-label="<?= $this->t('Aller à la diapositive {n}', ['n' => $i + 1]) ?>"><img src="<?= $copy($slide, 480) ?>" alt="" width="480" height="270" loading="lazy"></button></li>
                    <?php endforeach; ?>
                </ol>
            </div>
        <?php endif; ?>
    </div>
</section>
