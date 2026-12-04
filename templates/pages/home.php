<?php
/**
 * @var App\View\View $this
 * @var array<string, mixed> $site
 * @var list<App\Domain\Project> $projects
 * @var array<string, int> $figures
 * @var array<string, list<string>> $details
 * @var list<array<string, mixed>> $skills
 * @var list<array<string, mixed>> $goals
 * @var ?App\Domain\Milestone $next
 */

// Chaque lettre du nom dans son propre span, pour l'apparition en cascade.
$letters = function (string $word, int $offset = 0): string {
    $html = '';
    foreach (mb_str_split($word) as $i => $char) {
        $html .= sprintf('<span class="ch" style="--i: %d">%s</span>', $offset + $i, $this->e($char));
    }

    return $html;
};
?>
<section class="hero" data-hero>
    <canvas class="hero__canvas" data-hero-canvas aria-hidden="true"></canvas>
    <svg class="hero__spark" aria-hidden="true"><g data-spark opacity="0"><path d="M0,-11 C1.2,-2 2,-1.2 11,0 C2,1.2 1.2,2 0,11 C-1.2,2 -2,1.2 -11,0 C-2,-1.2 -1.2,-2 0,-11 Z"/></g></svg>

    <div class="hero__meta">
        <ul class="hero__facts">
            <li>
                <!-- toque de diplômé -->
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 9.5 12 4.5l10 5-10 5z"/><path d="M6.5 11.8v4.1c0 1.5 2.5 2.8 5.5 2.8s5.5-1.3 5.5-2.8v-4.1M22 9.5v5"/></svg>
                <span class="hero__heading"><?= $this->t('Étudiant BTS SIO SLAM') ?><svg class="hero__underline" viewBox="0 0 300 10" preserveAspectRatio="none" aria-hidden="true"><path d="M2 6.5C60 3.5 110 8 170 5.2S270 3.8 298 6"/></svg></span>
            </li>
            <li>
                <!-- la citadelle de Besançon -->
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 21h20M3.5 21V8h1.5v1.5h1.5V8H8v13M16 21V8h1.5v1.5H19V8h1.5v13M8 12.5h8M8 12.5V11h1.6v1.5M11.2 12.5V11h1.6v1.5M14.4 12.5V11H16M10.5 21v-3a1.5 1.5 0 0 1 3 0v3M18.25 8V3.5l2.5 1.1-2.5 1.1"/></svg>
                <span class="hero__heading"><?= $this->e(strtok($site['location'], ',')) ?>, <?= $this->t('mobile à') ?> <?= $this->e($site['mobility']) ?><svg class="hero__underline" viewBox="0 0 300 10" preserveAspectRatio="none" aria-hidden="true"><path d="M2 6.5C60 3.5 110 8 170 5.2S270 3.8 298 6"/></svg></span>
            </li>
        </ul>
    </div>

    <!-- en bas : le nom à gauche ; à droite, sous la main, l'offre et deux actions.
         Sur mobile, tout passe sur une colonne. -->
    <div class="hero__bottom">
        <h1 class="hero__title" aria-label="Raphaël Jacquis">
            <span aria-hidden="true"><?= $letters('Raphaë') ?><span class="ch perch perch--tall" style="--i: 6">l<?= $this->partial('partials/butterfly') ?></span></span>
            <span aria-hidden="true"><?= $letters('Jacquis', 7) ?><span class="hero__semi">;</span></span>
        </h1>
        <div class="hero__aside">
            <p class="hero__offer"><?= $this->t('Je recherche une <em>alternance en administration systèmes et réseaux</em> à Bordeaux pour la rentrée 2027.') ?></p>
            <div class="actions hero__actions">
                <a class="btn" href="<?= $this->url('projects') ?>"><?= $this->t('Voir mes projets') ?>
                    <span class="arrow" aria-hidden="true"><?= $this->partial('partials/arrow') ?><?= $this->partial('partials/arrow') ?></span>
                </a>
                <a class="btn btn--ghost hero__github" href="<?= $this->e($site['github']) ?>" target="_blank" rel="noopener">GitHub</a>
                <!-- sur mobile, « Me contacter » n'est plus dans la barre : il prend la place de GitHub -->
                <a class="btn btn--ghost hero__contact" href="#contact"><?= $this->t('Me contacter') ?></a>
            </div>
        </div>
    </div>

    <a class="scroll-cue" href="#intro" aria-label="<?= $this->t('Descendre') ?>"><span></span></a>
    <!-- une flèche dessinée à la main, du J de Jacquis vers l'indicateur de défilement, si l'on reste en haut -->
    <svg class="nudge" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-nudge>
        <path class="nudge__shaft" pathLength="1"/>
        <path class="nudge__head" pathLength="1"/>
    </svg>
</section>

<!-- (01) Qui je suis -->
<section class="section" id="intro">
    <div class="wrap">
        <?= $this->rule($this->t('Qui je suis ?')) ?>

        <div class="about">
            <div class="about__text">
            <p class="statement" data-reveal data-read>
                <?php
                // mots techniques : une phrase au survol, au focus ou au toucher
                $gloss = [
                    'homelab'    => $this->t('Un mini centre de données à la maison, pour apprendre et tester.'),
                    'NAS'        => $this->t('Un serveur qui stocke et partage les fichiers sur le réseau.'),
                    'OPNsense'   => $this->t('Un pare-feu libre : il filtre tout ce qui entre et sort du réseau.'),
                    'Proxmox'    => $this->t('Un logiciel qui fait tourner plusieurs serveurs virtuels sur une seule machine.'),
                    'OPSEC'      => $this->t("La sécurité opérationnelle : limiter ce qu'un attaquant peut apprendre ou exploiter."),
                    'Kicksecure' => $this->t('Un système Linux durci, pensé pour la sécurité.'),
                    'VeraCrypt'  => $this->t('Un outil libre qui chiffre les disques et les fichiers.'),
                    'Mullvad'    => $this->t('Un VPN qui ne demande ni nom ni adresse email.'),
                ];
                $text = $this->t("En 2019 j'ai monté mon premier PC. Depuis, l'informatique est devenue une passion. Elle m'a amené au <em>développement</em> et me pousse aujourd'hui vers l'<em>administration systèmes et réseaux</em>. Chez moi tourne un homelab avec NAS, OPNsense, Proxmox. À côté, un PC pensé pour l'<em>OPSEC</em>, dont j'ai retiré les puces à risque. Il démarre sous Kicksecure, chiffre ses données avec VeraCrypt, sort sur Internet par Mullvad.");
                foreach ($gloss as $word => $tip) {
                    // .gloss__nb : l'article et la ponctuation restent collés au mot
                    $text = preg_replace('/([^\s<>]*)(<em>)?\b' . $word . '\b(<\/em>)?([,.]?)/u', '<span class="gloss__nb">$1$2<span class="gloss" tabindex="0" aria-description="' . $this->e($tip) . '">' . $word . '</span>$3$4</span>', $text, 1);
                }
                ?><?= $text ?>
            </p>
            </div>

            <!-- la fenêtre de l'assistant, façon macOS : on la déplace par sa barre,
                 on la ferme, la réduit, la met en plein écran, et on peut lui poser une question (fetch.js) -->
            <?php
            // l'assistant : des réponses préparées en attendant le vrai modèle, hébergé en local
            $chips = [
                [$this->t('Ses projets ?'), $this->t('Des applications web, dont une en Symfony, une application C# avec son API REST et des scripts d\'automatisation en PowerShell. Il gère aussi des parcs informatiques avec Active Directory et GLPI, et fait tourner un homelab sous Proxmox. Le détail est dans la rubrique Projets.')],
                [$this->t('Il prépare quoi ?'), $this->t('Le TOEIC et la certification Cisco CCNA.')],
                [$this->t('Il cherche quoi ?'), $this->t('Une alternance en administration systèmes et réseaux, à Bordeaux, pour la rentrée 2027.')],
                [$this->t('Le contacter ?'), $this->t('Par mail, à {email}.', ['email' => $site['email']])],
            ];
            ?>
            <div class="fetch" data-reveal data-fetch data-reply="<?= $this->e($this->t('Je ne sais pas encore répondre à ça : mon vrai modèle, hébergé en local sur les serveurs de Raphaël, arrive bientôt.')) ?>">
                <div class="fetch__bar" data-fetch-bar>
                    <span class="fetch__lights">
                        <button class="fetch__btn fetch__btn--close" type="button" data-fetch-act="close" aria-label="<?= $this->t('Fermer la fenêtre') ?>" title="<?= $this->t('Fermer') ?>"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" aria-hidden="true"><path d="M3.5 3.5l5 5M8.5 3.5l-5 5"/></svg></button>
                        <button class="fetch__btn fetch__btn--min" type="button" data-fetch-act="min" aria-label="<?= $this->t('Réduire la fenêtre') ?>" title="<?= $this->t('Réduire') ?>"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" aria-hidden="true"><path d="M3 6h6"/></svg></button>
                        <button class="fetch__btn fetch__btn--full" type="button" data-fetch-act="full" aria-label="<?= $this->t('Fenêtre en plein écran') ?>" title="<?= $this->t('Plein écran') ?>"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" aria-hidden="true"><path d="M3.2 6.8V3.2h3.6zM8.8 5.2v3.6H5.2z" fill="currentColor" stroke="none"/></svg></button>
                    </span>
                    <em><?= $this->t('Assistant de Raphaël') ?></em>
                </div>
                <div class="fetch__body chat">
                    <div class="fetch__head">
                        <div class="fetch__logo" aria-hidden="true"><span></span><span></span></div>
                        <p class="fetch__name">Raphaël Jacquis</p>
                        <p class="fetch__model"><?= $this->t('Étudiant BTS SIO SLAM') ?></p>
                    </div>
                    <div class="chat__log" aria-live="polite" data-fetch-log>
                        <div class="chat__msg chat__msg--bot">
                            <span class="chat__avatar" aria-hidden="true"><?= $this->partial('partials/butterfly') ?></span>
                            <p><?= $this->t("Bonjour, je suis l'assistant de Raphaël. Pour l'instant, je ne connais que quelques réponses : mon vrai modèle tournera bientôt en local, sur ses serveurs.") ?></p>
                        </div>
                    </div>
                    <div class="chat__chips">
                        <?php foreach ($chips as [$question, $answer]): ?>
                            <button class="chat__chip" type="button" data-ask="<?= $this->e($question) ?>" data-answer="<?= $this->e($answer) ?>"><?= $this->e($question) ?></button>
                        <?php endforeach; ?>
                    </div>
                    <form class="fetch__ask" data-fetch-form>
                        <label class="sr-only" for="fetch-input"><?= $this->t('Poser une question') ?></label>
                        <input class="fetch__input" id="fetch-input" type="text" autocomplete="off" spellcheck="false" maxlength="200" placeholder="<?= $this->t('Écrivez votre question…') ?>" data-fetch-input>
                        <button class="chat__send" type="submit" aria-label="<?= $this->t('Envoyer') ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M5.5 11.5 12 5l6.5 6.5"/></svg></button>
                    </form>
                    <p class="chat__note"><?= $this->t('Bientôt propulsé par une IA hébergée sur les serveurs de Raphaël.') ?></p>
                </div>
            </div>
            <button class="fetch-reopen" type="button" data-fetch-reopen hidden><?= $this->t("Rouvrir l'assistant") ?></button>
        </div>

        <?php
        $rows = [
            ['acquired', $this->t('compétences acquises'), $this->t("WHERE statut = 'acquis'")],
            ['learning', $this->t("en cours d'apprentissage"), $this->t("WHERE statut = 'en cours'")],
            ['goals', $this->t('objectifs pour la suite'), $this->t("WHERE statut = 'objectif'")],
            ['technologies', $this->t('outils et technologies dans mes {n} projets', ['n' => count($projects)]), 'SELECT COUNT(*) FROM technology'],
        ];
        ?>
        <?php $logos = array_column($skills, 'logo', 'name'); ?>
        <div class="stats" data-stats data-view="figures">
            <div class="figures__note" data-reveal>
                <p class="figures__lead"><span class="stats__say" data-for="figures"><?= $this->t('Ces chiffres sortent de la base SQLite qui fait tourner ce site.') ?></span><span class="stats__say" data-for="switch"><?= $this->t('Chaque port est une compétence, tirée de la base SQLite qui fait tourner ce site.') ?></span> <a class="link" href="<?= $this->url('skills') ?>"><?= $this->t('Interroger mes compétences') ?></a></p>
                <button class="btn plug" type="button" data-plug>
                    <svg class="plug__art" viewBox="0 0 76 24" aria-hidden="true">
                        <g class="plug__jack"><rect class="plug__cable" x="-30" y="10" width="52" height="4"/><rect class="plug__head" x="20" y="6" width="18" height="12" rx="1.5"/><rect class="plug__latch" x="25" y="3.5" width="8" height="3"/><path class="plug__pins" d="M33 9v6M35 9v6"/></g>
                        <rect class="plug__port" x="44" y="3" width="26" height="18" rx="1.5"/><rect class="plug__hole" x="47" y="7" width="20" height="11"/>
                        <rect class="plug__led" x="66" y="0" width="6" height="2.4"/>
                    </svg>
                    <span class="plug__say" data-for="figures"><?= $this->t('Allumer le switch&nbsp;<span class="plug__q">?</span>') ?></span><span class="plug__say" data-for="switch"><?= $this->t('Éteindre le switch&nbsp;<span class="plug__q">?</span>') ?></span>
                </button>
            </div>
            <div class="stats__views">
                <span class="stats__ghost" aria-hidden="true"></span><span class="stats__ghost" aria-hidden="true"></span><span class="stats__ghost" aria-hidden="true"></span><span class="stats__ghost" aria-hidden="true"></span>
                <dl class="figures stats__view" data-reveal>
                    <?php foreach ($rows as [$key, $label, $query]): ?>
                        <div class="figure">
                            <dt>
                                <span data-count="<?= $figures[$key] ?>"><?= $figures[$key] ?></span>
                                <button class="figure__help" type="button" aria-label="<?= $this->t('Voir la liste') ?>" aria-expanded="false" aria-controls="figure-<?= $key ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M9 7h10M9 12h10M9 17h10"/><path d="M4.5 7h.01M4.5 12h.01M4.5 17h.01" stroke-width="2.6"/></svg></button>
                            </dt>
                            <dd><?= $label ?><code><?= \App\View\Highlighter::highlight($query, 'sql') ?></code></dd>
                            <div class="figure__pop" id="figure-<?= $key ?>">
                                <input class="figure__search" type="search" placeholder="<?= $this->t('Rechercher') ?>" aria-label="<?= $this->t('Rechercher dans la liste') ?>" autocomplete="off" spellcheck="false">
                                <ul class="figure__list">
                                    <?php foreach ($details[$key] as $name): ?>
                                        <?php $logo = isset($logos[$name]) ? $this->asset('img/logos/' . $logos[$name] . '.svg') : $this->techLogo($name); ?>
                                        <li><img src="<?= $logo ?>" alt="" width="18" height="18" loading="lazy"><span><?= $this->e($name) ?></span></li>
                                    <?php endforeach; ?>
                                </ul>
                                <p class="figure__none" role="status" data-text="<?= $this->t('Rien ne correspond.') ?>"></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </dl>
                <?php
                // Un switch 48 ports : une compétence par port, dans l'ordre acquis, en cours, objectif.
                $state = ['acquis' => 'up', 'en cours' => 'sync', 'objectif' => 'free'];
                $ports = array_chunk(array_pad($skills, max(48, count($skills)), null), 12);
                ?>
                <figure class="switch-wrap stats__view" data-reveal>
                    <div class="switch">
                        <span class="switch__mark" aria-hidden="true">;</span>
                        <div class="switch__ports" role="group" aria-label="<?= $this->t('Mes compétences, une par port') ?>">
                            <?php foreach ($ports as $g => $group): ?>
                                <ul class="switch__group">
                                    <?php foreach ($group as $k => $skill): ?>
                                        <?php $n = $g * 12 + $k; ?>
                                        <?php if ($skill === null): ?>
                                            <li class="port" aria-hidden="true"><span class="port__led"></span><span class="port__jack"></span></li>
                                        <?php else: ?>
                                            <li class="port port--<?= $state[$skill['status']] ?>" tabindex="0" style="--i: <?= $n ?>">
                                                <span class="port__led"></span><span class="port__jack"></span>
                                                <span class="port__tip">
                                                    <span class="port__id">Gi0/<?= $n + 1 ?><a href="<?= $this->url('skills') ?>"><?= $this->t('À voir dans mes compétences') ?></a></span>
                                                    <strong><?= $this->e($skill['name']) ?></strong>
                                                    <?= $this->e((string) $skill['detail']) ?>
                                                </span>
                                            </li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <span class="switch__shadow" aria-hidden="true"></span>
                </figure>
            </div>
        </div>
    </div>
    <a class="scroll-cue" href="#projets" aria-label="<?= $this->t('Descendre') ?>"><span></span></a>
</section>

<!-- (02) Projets -->
<section class="section section--projects" id="projets">
    <div class="wrap">
        <div class="section__head projects-head">
            <?= $this->rule($this->t('Projets')) ?>
            <h2 class="h2" data-reveal data-words><?= $this->t("De la <em>base de&nbsp;données</em><br>jusqu'au <em>serveur</em>.") ?></h2>
        </div>

        <?= $this->partial('partials/project-towers', ['projects' => $projects]) ?>
    </div>
    <a class="scroll-cue" href="#cap" aria-label="<?= $this->t('Descendre') ?>"><span></span></a>
</section>

<!-- (03) Le cap -->
<section class="section section--cap" id="cap">
    <div class="wrap">
        <?= $this->rule($this->t('En ce moment')) ?>
        <div class="cap">
            <div class="cap__text">
                <h2 class="h2 cap__title" data-reveal data-words><?= $this->t('Ce que je ne sais <em>pas encore</em> faire.') ?></h2>
                <p class="lead" data-reveal><?= $this->t("Une liste honnête vaut mieux qu'une barre de progression gonflée. Voici les compétences recherchées en administration systèmes, réseaux et bases de données que je n'ai pas encore, et que je travaille.") ?></p>
                <?php if ($next !== null): ?>
                    <a class="link" href="<?= $this->url('journey') ?>" data-reveal><?= $this->t('Voir le parcours et la suite') ?>&nbsp;<span class="arrow"><?= $this->partial('partials/arrow') ?><?= $this->partial('partials/arrow') ?></span></a>
                <?php endif; ?>
            </div>

            <div class="term apt" data-reveal data-settle>
                <div class="apt__bar"><span class="apt__icon" aria-hidden="true">&gt;_</span><em>bash</em><span class="apt__ctl" aria-hidden="true"><i></i><i></i><i></i></span></div>
                <div class="apt__body">
                    <p class="apt__line"><span class="apt__prompt">$</span> apt list --upgradable</p>
                    <p class="apt__line"><?= $this->t('En train de lister... Fait') ?></p>
                    <ol class="apt__list">
                        <?php foreach ($goals as $goal): ?>
                            <?php $pkg = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower((string) iconv('UTF-8', 'ASCII//TRANSLIT', $goal['name']))), '-'); ?>
                            <li class="apt__row">
                                <span class="apt__pkg"><?= $this->e($pkg) ?><span class="apt__suite">/<?= $this->e($goal['domain_label']) ?></span></span>
                                <span class="apt__name"><?= $this->e($goal['name']) ?></span>
                                <span class="apt__note"># <?= $this->e($goal['detail']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                    <p class="apt__line apt__dim"><?= count($goals) ?> <?= $this->t('paquets à installer.') ?></p>
                    <p class="apt__line"><span class="apt__prompt">$</span> <span class="apt__caret" aria-hidden="true"></span></p>
                </div>
            </div>
        </div>
    </div>
    <a class="scroll-cue" href="#contact" aria-label="<?= $this->t('Descendre') ?>"><span></span></a>
</section>
