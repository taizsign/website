<?php

/*
 * Textes de l'interface en anglais.
 *
 * La clé est le texte français tel qu'il est écrit dans le gabarit (HTML compris :
 * <br>, <em>, &nbsp;…), la valeur sa traduction. Un texte absent d'ici reste en français.
 * Après avoir modifié un gabarit : php bin/console i18n:check
 *
 * Le contenu (projets, compétences, parcours, veille) se traduit dans database/content/en/.
 */

return [

    // Commun : en-tête, pied de page, métadonnées
    'Aller au contenu'                         => 'Skip to content',
    'Accueil'                                  => 'Home',
    'Les dossiers'                             => 'Case studies',
    'mobile à'                                 => 'moving to',
    'Contenu daté'                             => 'Dated content',
    'Cette page date des <em>épreuves 2026</em>.' => 'This page dates from the <em>2026 exams</em>.',
    "Ce support a été présenté aux épreuves du BTS SIO de 2026 et n'a pas été mis à jour depuis." => "These slides were presented at the 2026 BTS SIO exams and have not been updated since.",
    "Cette veille a été réalisée pour les épreuves du BTS SIO de 2026 et n'a pas été mise à jour depuis." => "This tech watch was written for the 2026 BTS SIO exams and has not been updated since.",
    'Accéder au contenu'                       => 'View the content',
    "Retour à l'accueil"                       => 'Back to home',
    'Projets'                                  => 'Projects',
    'Compétences'                              => 'Skills',
    'Parcours'                                 => 'Journey',
    'Veille'                                   => 'Tech watch',
    'Labo'                                     => 'Lab',
    'Me contacter'                             => 'Contact me',
    'Menu'                                     => 'Menu',
    'Navigation principale'                    => 'Main navigation',
    'Navigation mobile'                        => 'Mobile navigation',
    'Langue du site'                           => 'Site language',
    'Activer le filtre de lumière bleue'       => 'Turn on the blue light filter',
    'Désactiver le filtre de lumière bleue'    => 'Turn off the blue light filter',
    'Filtre lumière bleue'                     => 'Blue light filter',
    'Filtre activé, cliquer pour couper'      => 'Filter on, click to turn off',

    'Contact'                                  => 'Contact',
    "Au plaisir d'<em>échanger</em>."        => 'Happy to <em>talk</em>.',
    'Mon code est sur GitHub, sous le nom'     => 'My code lives on GitHub, under the name',
    'On peut aussi me joindre sur Discord,'    => 'You can also reach me on Discord,',
    'Heure locale'                             => 'Local time',
    'Plan du site'                             => 'Site map',
    'Code source'                              => 'Source code',
    'Haut de page'                             => 'Back to top',
    'Adresse copiée ✓'                         => 'Address copied ✓',
    "Copier l'adresse"                         => 'Copy address',
    'Pseudo copié ✓'                           => 'Username copied ✓',
    'Copier le pseudo Discord'                 => 'Copy Discord username',

    // config/app.php
    'Raphaël Jacquis | Portfolio BTS SIO, systèmes et réseaux' => 'Raphaël Jacquis | BTS SIO portfolio, systems and networks',
    "Portfolio de Raphaël Jacquis, étudiant en BTS SIO SLAM. Je recherche une alternance en administration systèmes et réseaux à Bordeaux pour la rentrée 2027."
        => 'Portfolio of Raphaël Jacquis, BTS SIO student. Looking for a work-study position in systems and network administration in Bordeaux from September 2027.',
    "Le support présenté à l'épreuve E5 du BTS SIO en 2026, à feuilleter en plein écran."
        => 'The slides I presented at the E5 exam of the BTS SIO in 2026, to browse full screen.',
    "Mes projets de BTS SIO, une application C# avec son API REST et un site Symfony, présentés avec leur architecture et leur code source."
        => "My BTS SIO projects, a C# application with its REST API and a Symfony website, shown with their architecture and source code.",
    'Script de déploiement / GitHub Pages'     => 'Setup script / GitHub Pages',

    // Accueil
    'Étudiant BTS SIO SLAM'                    => 'IT student, BTS SIO SLAM',
    'Je recherche une <em>alternance en administration systèmes et réseaux</em> à Bordeaux pour la rentrée 2027.'
        => "I'm looking for a <em>work-study position in systems and network administration</em> in Bordeaux, starting in September 2027.",
    'Voir mes projets'                         => 'See my projects',
    'Descendre'                                => 'Scroll down',
    'Qui je suis ?'                            => 'Who am I?',
    "En 2019 j'ai monté mon premier PC. Depuis, l'informatique est devenue une passion. Elle m'a amené au <em>développement</em> et me pousse aujourd'hui vers l'<em>administration systèmes et réseaux</em>. Chez moi tourne un homelab avec NAS, OPNsense, Proxmox. À côté, un PC pensé pour l'<em>OPSEC</em>, dont j'ai retiré les puces à risque. Il démarre sous Kicksecure, chiffre ses données avec VeraCrypt, sort sur Internet par Mullvad."
        => "In 2019 I built my first PC. Since then, computing has become a passion. It led me to <em>development</em> and today pushes me towards <em>systems and network administration</em>. At home I run a homelab with a NAS, OPNsense, Proxmox. Next to it sits a PC built for <em>OPSEC</em>, stripped of its risky chips. It boots Kicksecure, encrypts its data with VeraCrypt, reaches the Internet through Mullvad.",
    "<em>Deux applications livrées</em> de bout en bout, de la base MySQL à la mise en production sur mon VPS. Prochaine étape, <em>une alternance</em> pour passer de l'autre côté du serveur."
        => '<em>Two applications delivered</em> end to end, from the MySQL database to production on my own VPS. Next step, <em>a work-study position</em> to move to the other side of the server.',
    'Le cap'                                   => "Where I'm headed",
    "Intégrer <em>une équipe qui gère un vrai parc</em>, entre Windows Server, Linux et réseau Cisco, et y apprendre le métier d'administrateur au quotidien."
        => "Join <em>a team that runs a real fleet</em> of Windows Server, Linux and Cisco networking, and learn the sysadmin job day to day.",
    'À côté'                                   => 'On the side',
    'Je répare mon matériel moi-même, <em>soudure</em> comprise. En parallèle, je prépare le <em>TOEIC</em> ainsi que la certification <em>Cisco CCNA</em>.'
        => "I repair my own hardware, <em>soldering</em> included. Alongside that, I'm preparing for the <em>TOEIC</em> as well as the <em>Cisco CCNA</em> certification.",
    'compétences acquises'                     => 'skills acquired',
    "WHERE statut = 'acquis'"                  => "WHERE status = 'acquired'",
    "en cours d'apprentissage"                 => 'currently learning',
    "WHERE statut = 'en cours'"                => "WHERE status = 'learning'",
    'objectifs pour la suite'                  => 'goals for what comes next',
    "WHERE statut = 'objectif'"                => "WHERE status = 'goal'",
    'outils et technologies dans mes {n} projets' => 'tools and technologies across my {n} projects',
    'Voir la liste'                            => 'Show the list',
    'Rechercher'                               => 'Search',
    'Rechercher dans la liste'                 => 'Search the list',
    'Filtrer par langage ou technologie'       => 'Filter by language or technology',
    'Filtrer les projets par technologie'      => 'Filter projects by technology',
    'Effacer le filtre'                        => 'Clear the filter',
    'Aucune technologie ne correspond.'        => 'No technology matches.',
    '{n} projet utilise {tech}'                => '{n} project uses {tech}',
    '{n} projets utilisent {tech}'             => '{n} projects use {tech}',
    'Ces chiffres sortent de la base SQLite qui fait tourner ce site.' => 'These numbers come straight from the SQLite database that runs this site.',
    'Chaque port est une compétence, tirée de la base SQLite qui fait tourner ce site.' => 'Each port is one skill, pulled from the SQLite database that runs this site.',
    'Allumer le switch&nbsp;<span class="plug__q">?</span>' => 'Turn on the switch<span class="plug__q">?</span>',
    'Éteindre le switch&nbsp;<span class="plug__q">?</span>' => 'Turn off the switch<span class="plug__q">?</span>',
    'Interroger mes compétences'               => 'Query my skills',
    'Mes compétences, une par port'            => 'My skills, one per port',
    'À voir dans mes compétences'              => 'More in my skills',
    "De la <em>base de&nbsp;données</em><br>jusqu'au <em>serveur</em>." => 'From the <em>database</em><br>all the way to the <em>server</em>.',
    'En ce moment'                             => 'Right now',
    'Ce que je ne sais <em>pas encore</em> faire.' => "What I <em>can't do yet</em>.",
    'En train de lister... Fait'               => 'Listing... Done',
    'paquets à installer.'                     => 'packages to install.',
    "Une liste honnête vaut mieux qu'une barre de progression gonflée. Voici les compétences recherchées en administration systèmes, réseaux et bases de données que je n'ai pas encore, et que je travaille."
        => "An honest list beats an inflated progress bar. These are the in-demand systems, network and database administration skills I don't have yet, and that I'm working on.",
    'Voir le parcours et la suite'             => 'See my journey and what comes next',

    // Projets
    'projets'                                  => 'projects',
    "<em>Deux applications complètes</em> construites pendant le BTS, et <em>ce site</em>. Pour chacun, le contexte, l'architecture, des extraits du code source et ce que je referais autrement aujourd'hui."
        => '<em>Two complete applications</em> built during my BTS, and <em>this site</em>. For each one, the context, the architecture, excerpts from the source code and what I would do differently today.',
    'Aussi sur GitHub'                         => 'Also on GitHub',
    'Script PowerShell qui prépare un poste Windows en une commande. Détaillé dans le <span class="u">Labo</span>.'
        => 'PowerShell script that sets up a Windows machine with a single command. Covered in the <span class="u">Lab</span>.',
    'Application Symfony&nbsp;: catalogue de visites, formulaire de contact, authentification et jeux de données de test.'
        => 'Symfony application: a catalogue of trips, a contact form, authentication and test fixtures.',
    'Technologies principales'                 => 'Main technologies',
    'Lire le dossier'                          => 'Read the case study',
    'Année'                                    => 'Year',
    'Arborescence' => 'Folder tree',
    'Nom' => 'Name',
    'Type' => 'Type',
    'Technologies' => 'Technologies',
    'Dépôt GitHub' => 'GitHub repository',
    'Aperçu' => 'Preview',
    'Ouvrir le dossier' => 'Open the case study',
    '{n} éléments' => '{n} items',
    'Rôle'                                     => 'Role',
    'Cadre'                                    => 'Context',
    "Ce que j'ai fait"                         => 'What I did',
    'Liens'                                    => 'Links',
    'Architecture'                             => 'Architecture',
    'Survolez un élément pour voir ses liaisons.' => 'Hover over a component to see its connections.',
    'Le contexte'                              => 'Context',
    "Ce que j'ai construit"                    => 'What I built',
    'Extraits de code'                         => 'Code excerpts',
    'Du code copié tel quel depuis les dépôts&nbsp;:' => 'Code copied as is from the repositories:',
    'Avec du recul'                            => 'In hindsight',
    'Ce que je<br>referais autrement.'         => 'What I would<br>do differently.',
    "Relu aujourd'hui avec un œil plus systèmes et bases de données. Rien de tout ça n'empêchait le projet de fonctionner&nbsp;; tout ça compterait en production."
        => 'Reread today with a more systems and database minded eye. None of this kept the project from working, but all of it would matter in production.',
    'Stack'                                    => 'Stack',
    'Démonstration'                            => 'Demo',
    "La vidéo ne se charge qu'au clic&nbsp;: pas de cookie YouTube tant que vous ne l'avez pas demandée."
        => 'The video only loads when you click it, so there is no YouTube cookie until you ask for one.',
    'Lire la démonstration de {title}'         => 'Play the {title} demo',
    'Lire la démonstration'                    => 'Play the demo',
    'Documents'                                => 'Documents',
    'Référentiel BTS SIO'                      => 'BTS SIO framework',
    'Les compétences du référentiel mobilisées par ce projet.' => 'The framework competencies this project puts to work.',
    'Projet suivant'                           => 'Next project',
    "Schéma d'architecture : "                 => 'Architecture diagram: ',
    ' vers '                                   => ' to ',

    // Compétences
    'compétences'                              => 'skills',
    'Mes compétences, stockées dans une base SQLite et interrogeables directement depuis la page.'
        => 'My skills, stored in an SQLite database and queryable right from the page.',
    "Mes compétences sont enregistrées dans une <em>base de données</em>, chacune avec un niveau, un statut et, pour la plupart, une preuve. En cliquant sur les valeurs de la <em>requête SQL</em>, vous filtrez la liste, et c'est exactement cette requête que le serveur exécute."
        => "My skills are stored in a <em>database</em>, each with a level, a status and, for most of them, evidence. Clicking the values in the <em>SQL query</em> filters the list, and that exact query is what the server runs.",
    'Exécuter'                                 => 'Run',
    'Requête SQL modifiable'                   => 'Editable SQL query',
    'Ordre de tri'                             => 'Sort order',
    "/* 'objectif' : compétences très demandées en administration que je travaille en ce moment */"
        => "/* 'goal': in-demand administration skills I'm working on right now */",
    'en'                                       => 'in',
    'requête exécutée'                         => 'executed query',
    'Systèmes'                                 => 'Systems',
    'Réseaux'                                  => 'Networks',
    'Bases de données'                         => 'Databases',
    'Développement'                            => 'Development',
    'Outils et cloud'                          => 'Tools and cloud',
    'À apprendre'                              => 'To learn',
    'Notions'                                  => 'Basics',
    'En pratique'                              => 'Hands-on',
    'Autonome'                                 => 'Independent',
    'Confirmé'                                 => 'Advanced',
    '{n}&nbsp;en cours'                        => '{n}&nbsp;learning',
    'Aucune ligne. La requête est valide, elle ne renvoie simplement rien&nbsp;: réactivez une valeur.'
        => 'No rows. The query is valid, it just returns nothing. Turn a value back on.',
    'Rien ne correspond.'                      => 'Nothing matches.',
    'Un mini centre de données à la maison, pour apprendre et tester.' => 'A small data centre at home, to learn and experiment.',
    'Un serveur qui stocke et partage les fichiers sur le réseau.' => 'A server that stores and shares files on the network.',
    'Un pare-feu libre : il filtre tout ce qui entre et sort du réseau.' => 'An open-source firewall: it filters everything entering and leaving the network.',
    'Un logiciel qui fait tourner plusieurs serveurs virtuels sur une seule machine.' => 'Software that runs several virtual servers on a single machine.',
    "La sécurité opérationnelle : limiter ce qu'un attaquant peut apprendre ou exploiter." => 'Operational security: limiting what an attacker can learn or exploit.',
    'Un système Linux durci, pensé pour la sécurité.' => 'A hardened Linux system, built for security.',
    'Un outil libre qui chiffre les disques et les fichiers.' => 'An open-source tool that encrypts disks and files.',
    'Un VPN qui ne demande ni nom ni adresse email.' => 'A VPN that asks for neither name nor email address.',
    'Aucune compétence trouvée'                => 'No skill found',
    '1 compétence trouvée'                     => '1 skill found',
    '{n} compétences trouvées'                 => '{n} skills found',
    'Acquis'                                   => 'Acquired',
    'En cours'                                 => 'Learning',
    'Objectif'                                 => 'Goal',
    'Chercher une compétence'                  => 'Find a skill',
    'Linux, SQL ou Docker'                     => 'Linux, SQL or Docker',
    "L'anneau dit le niveau"                   => 'The ring shows the level',
    'La couleur dit le statut'                 => 'Colour shows the status',
    'Preuve'                                   => 'Evidence',
    'Voir la maquette en 3D'                   => 'View the 3D model',
    'Maquette en 3D, les flèches du clavier la font tourner' => '3D model, use the arrow keys to rotate it',
    'Cliquez sur une couche, glissez pour tourner, molette pour zoomer' => 'Click a layer, drag to rotate, scroll to zoom',
    'Couches du projet'                        => 'Project layers',
    'Touchez une couche, glissez pour tourner' => 'Tap a layer, drag to rotate',
    'Preuves'                                  => 'Evidence',
    'Survolez ou touchez une compétence pour voir ce qui y mène et lire ses preuves.' => 'Hover over or tap a skill to see what leads to it and read its evidence.',
    'Débloquée par'                            => 'Unlocked by',
    'Affichage des compétences'                => 'Skills display',
    'Arbre'                                    => 'Tree',
    'Cases'                                    => 'Grid',
    'Rechercher une compétence, par exemple Linux, SQL ou Docker' => 'Search a skill, for example Linux, SQL or Docker',
    'Rechercher une compétence'                => 'Search a skill',
    'Matrice des compétences : domaines en lignes, niveaux en colonnes' => 'Skills matrix: domains in rows, levels in columns',
    'Domaine'                                  => 'Domain',
    '{n} sur {max}'                            => '{n} out of {max}',

    // Parcours
    'parcours'                                 => 'journey',
    "Du bac STI2D au BTS SIO, et la suite : l'administration systèmes, réseaux et bases de données."
        => 'From the STI2D baccalaureate to the BTS SIO, and what comes next: systems, network and database administration.',
    'Systèmes, réseaux & bases de données'     => 'Systems, networks & databases',
    'En projet'                                => 'Planned',
    "Le profil de l'étape"                     => 'The stage profile',
    'terminé'                                  => 'done',
    'en cours'                                 => 'in progress',
    'acquis'                                   => 'acquired',
    'en projet'                                => 'planned',
    'LE CAP'                                   => 'THE GOAL',
    'Profil du parcours : '                    => 'Journey profile: ',
    ', puis '                                  => ', then ',
    'BTS SIO, épreuve E5'                     => 'BTS SIO, E5 exam',
    'Support de présentation'                  => 'Presentation slides',
    "Les diapositives présentées à l'épreuve, consultables en plein écran." => 'The slides I presented at the exam, viewable full screen.',

    // Épreuve E5
    'Épreuve E5'                               => 'E5 exam',
    "Le support présenté à l'épreuve. Flèches du clavier pour naviguer, <kbd>F</kbd> pour le plein écran."
        => 'The slides presented at the exam. Use the arrow keys to move between slides and <kbd>F</kbd> for full screen.',
    'Les diapositives arrivent bientôt.'       => 'The slides are coming soon.',
    'Diapositive {n}'                          => 'Slide {n}',
    'Diapositive précédente'                   => 'Previous slide',
    'Diapositive suivante'                     => 'Next slide',
    'Plein écran'                              => 'Full screen',
    'Aller à la diapositive {n}'               => 'Go to slide {n}',

    // Veille
    'veille'                                   => 'tech watch',
    "Veille technologique : l'IA générative dans le développement logiciel, de l'assistant à l'agent autonome."
        => 'Tech watch: generative AI in software development, from coding assistant to autonomous agent.',
    'Veille technologique'                     => 'Tech watch',
    "L'IA générative dans le développement logiciel" => 'Generative AI in software development',
    "De l'assistant de code à l'agent autonome." => 'From coding assistant to autonomous agent.',
    'Problématique'                            => 'Research question',
    'Sous-problématique'                       => 'Follow-up question',
    'Axes de recherche'                        => 'Research areas',
    'Chronologie'                              => 'Timeline',
    'Faites défiler horizontalement.'          => 'Scroll sideways.',
    'EN COURS'                                 => 'NOW',
    'à suivre…'                                => 'to be continued…',
    'Synthèse'                                 => 'Takeaways',
    'Le fil, en direct'                        => 'Live feed',
    'Les derniers articles de mes flux, récupérés par le serveur et mis en cache une heure. Votre navigateur ne contacte aucun de ces sites.'
        => 'The latest articles from the feeds I follow, fetched by the server and cached for an hour. Your browser never contacts any of these sites.',
    'Flux indisponible pour le moment.'        => 'Feed unavailable right now.',
    'Sources'                                  => 'Sources',

    // Labo
    'labo'                                     => 'lab',
    'Mon infrastructure en production et mes outils. Le homelab et le ping en direct vers mes serveurs arrivent bientôt.'
        => 'My production infrastructure and my tools. The homelab and a live ping to my servers are coming soon.',
    'Page en travaux'                          => 'Page under construction',
    'En travaux.'                              => 'Under construction.',
    'Prochainement ici&nbsp;:'                 => 'Coming soon:',
    'mon homelab'                              => 'my homelab',
    'et'                                       => 'and',
    'un ping en direct vers mes propres serveurs' => 'a live ping to my own servers',
    'EN TRAVAUX'                               => 'WORK AHEAD',
    'Le côté systèmes et réseau&nbsp;: ce qui tourne déjà en production sous mon nom de domaine, et les outils que je me fabrique.'
        => 'The systems and network side: what already runs in production under my own domain, and the tools I build for myself.',
    'En production'                            => 'In production',
    'Un VPS,<br>un domaine, trois&nbsp;services.' => 'One VPS,<br>one domain, three&nbsp;services.',
    "Un VPS OVH sous Ubuntu sert plusieurs sous-domaines de raphael-jacquis.fr grâce aux hôtes virtuels nginx. Le code arrive par GitHub&nbsp;: déploiement SSH pour le VPS, GitHub Pages pour le script d'installation."
        => 'An OVH VPS running Ubuntu serves several raphael-jacquis.fr subdomains through nginx virtual hosts. The code comes from GitHub: SSH deployment for the VPS, GitHub Pages for the setup script.',
    'zone DNS'                                 => 'DNS zone',
    'dépôts / Actions / Pages'                 => 'repos / Actions / Pages',
    'hôtes virtuels'                           => 'virtual hosts',
    '2 bases'                                  => '2 databases',
    'A / sous-domaines'                        => 'A / subdomains',
    'déploiement SSH'                          => 'SSH deployment',
    'publie'                                   => 'publishes',
    'VPS OVH / Ubuntu'                         => 'OVH VPS / Ubuntu',
    'API REST'                                 => 'REST API',
    'État des services'                        => 'Service status',
    "Sonde HTTP lancée par ce serveur. Chaque barre de l'historique est un relevé." => 'HTTP probe run by this server. Each bar in the history is one check.',
    'service'                                  => 'service',
    'état'                                     => 'status',
    'réponse'                                  => 'response',
    'historique'                               => 'history',
    'dispo.'                                   => 'uptime',
    'pas encore relevé'                        => 'not checked yet',
    'en ligne'                                 => 'up',
    'injoignable'                              => 'unreachable',
    'délai dépassé'                            => 'timed out',
    'pas de relevé'                            => 'no data',
    'Homelab'                                  => 'Homelab',
    'La baie,<br>en construction.'             => 'The rack,<br>under construction.',
    "Le homelab, c'est l'endroit où je peux tout casser. Chaque brique sert à pratiquer une compétence d'administration avant d'en avoir besoin pour de vrai. Survolez un élément."
        => "The homelab is where I'm allowed to break everything. Each building block lets me practise an admin skill before I need it for real. Hover over an item.",
    'en place'                                 => 'running',
    'prévu'                                    => 'planned',
    'Survolez ou sélectionnez un élément de la baie.' => 'Hover over or select an item in the rack.',
    ' : '                                      => ': ',
    'Outil maison'                             => 'Homemade tool',
    "Préparer un poste Windows neuf en une seule commande, au lieu d'une heure de clics." => 'Set up a fresh Windows machine with a single command instead of an hour of clicking.',
    'Voir le script sur GitHub ↗'              => 'See the script on GitHub ↗',
    'PowerShell (administrateur)'              => 'PowerShell (administrator)',
    "<strong>Se relance en administrateur</strong> si besoin, et vérifie qu'on est au moins sous Windows 10."
        => '<strong>Relaunches itself as administrator</strong> if needed, and checks that the machine runs at least Windows 10.',
    "<strong>Choisit son gestionnaire de paquets</strong>&nbsp;: winget s'il est présent, sinon installe Chocolatey."
        => "<strong>Picks a package manager</strong>: winget if it's there, otherwise it installs Chocolatey.",
    '<strong>Installe les logiciels et les runtimes</strong>&nbsp;: navigateur, lecteur PDF, suite bureautique, VLC, Visual C++, .NET Desktop Runtime.'
        => '<strong>Installs software and runtimes</strong>: browser, PDF reader, office suite, VLC, Visual C++, .NET Desktop Runtime.',
    "<strong>Applique quelques réglages</strong>&nbsp;: plan d'alimentation haute performance, Game Bar désactivée, télémétrie réduite."
        => '<strong>Applies a few settings</strong>: high performance power plan, Game Bar turned off, reduced telemetry.',
    '<strong>Propose le pilote graphique</strong> NVIDIA ou AMD, au choix.'
        => '<strong>Offers the graphics driver</strong> for NVIDIA or AMD, your choice.',

    // Erreurs
    'Page introuvable'                         => 'Page not found',
    'Erreur'                                   => 'Error',
    'erreur {code}'                            => 'error {code}',
    'destination introuvable'                  => 'destination unreachable',
    'Paquet perdu.'                            => 'Packet lost.',
    "L'adresse <code>{path}</code> ne mène nulle part. Le lien est peut-être ancien, ou la page a déménagé."
        => 'The address <code>{path}</code> leads nowhere. The link may be outdated, or the page has moved.',
    'Le serveur a trébuché.'                   => 'The server tripped.',
    "Une erreur s'est produite de mon côté. Elle est journalisée&nbsp;; réessayez dans un instant."
        => 'Something went wrong on my side. It has been logged, so please try again in a moment.',
    "Retour à l'accueil"                       => 'Back to home',
    'Voir les projets'                         => 'See the projects',

    // Pluriels (View::plural) : forme au singulier et au pluriel
    'acquise'      => 'acquired',     'acquises'      => 'acquired',
    'compétence'   => 'skill',
    'ligne'        => 'row',          'lignes'        => 'rows',
    'objectif'     => 'goal',         'objectifs'     => 'goals',
    'relevé'       => 'check',        'relevés'       => 'checks',
    'source'       => 'source',       'sources'       => 'sources',

    // Accueil : la fiche système
    'Réduire'                                  => 'Minimise',
    'Plein écran'                              => 'Full screen',
    'Fermer'                                   => 'Close',
    'Fermer la fenêtre'                        => 'Close the window',
    'Réduire la fenêtre'                       => 'Minimise the window',
    'Fenêtre en plein écran'                   => 'Full-screen window',
    'Poser une question'                       => 'Ask a question',
    'Assistant de Raphaël'                     => "Raphaël's assistant",
    "Bonjour, je suis l'assistant de Raphaël. Pour l'instant, je ne connais que quelques réponses : mon vrai modèle tournera bientôt en local, sur ses serveurs."
        => "Hi, I'm Raphaël's assistant. For now I only know a few answers: my real model will soon run locally, on his own servers.",
    'Ses projets ?'                            => 'His projects?',
    'Il prépare quoi ?'                        => "What is he working towards?",
    'Le TOEIC et la certification Cisco CCNA.' => 'The TOEIC and the Cisco CCNA certification.',
    'Il cherche quoi ?'                        => 'What is he looking for?',
    'Une alternance en administration systèmes et réseaux, à Bordeaux, pour la rentrée 2027.'
        => 'A work-study position in systems and network administration, in Bordeaux, starting September 2027.',
    'Le contacter ?'                           => 'How to reach him?',
    'Par mail, à {email}.'                     => 'By email, at {email}.',
    'Écrivez votre question…'                  => 'Type your question…',
    'Envoyer'                                  => 'Send',
    "Rouvrir l'assistant"                      => 'Reopen the assistant',
    'Je ne sais pas encore répondre à ça : mon vrai modèle, hébergé en local sur les serveurs de Raphaël, arrive bientôt.'
        => "I can't answer that yet: my real model, hosted locally on Raphaël's servers, is coming soon.",
    "Des applications web, dont une en Symfony, une application C# avec son API REST et des scripts d'automatisation en PowerShell. Il gère aussi des parcs informatiques avec Active Directory et GLPI, et fait tourner un homelab sous Proxmox. Le détail est dans la rubrique Projets."
        => 'Web apps, one of them in Symfony, a C# app with its REST API and PowerShell automation scripts. He also manages IT fleets with Active Directory and GLPI, and runs a Proxmox homelab. The details are in the Projects section.',
    'Bientôt propulsé par une IA hébergée sur les serveurs de Raphaël.' => "Soon powered by an AI hosted on Raphaël's own servers.",
];
