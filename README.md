<div align="center">

<a href="https://raphael-jacquis.fr"><img src="docs/readme/demo.gif" alt="L'accueil du site : la main de La Création d'Adam en trame de points violets, le halo du curseur, puis la transition vers la page Projets" width="100%"></a>

# raphael-jacquis.fr

Mon portfolio de BTS SIO, écrit en PHP objet **sans framework** et sans aucune bibliothèque.<br>
Les contenus vivent dans SQLite, et tout le site existe en français et en anglais.

[![raphael-jacquis.fr](https://img.shields.io/website?url=https%3A%2F%2Fraphael-jacquis.fr&style=flat-square&label=raphael-jacquis.fr&up_message=en%20ligne&down_message=hors%20ligne)](https://raphael-jacquis.fr)
![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-une%20base%20par%20langue-003B57?style=flat-square&logo=sqlite&logoColor=white)
![JavaScript sans bibliothèque](https://img.shields.io/badge/JavaScript-sans%20biblioth%C3%A8que-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![Aucune dépendance](https://img.shields.io/badge/d%C3%A9pendances-0-6d28d9?style=flat-square)

**[Voir le site](https://raphael-jacquis.fr)** &nbsp;/&nbsp; [English version](https://raphael-jacquis.fr/en) &nbsp;/&nbsp; [Mes projets](https://raphael-jacquis.fr/projets)

</div>

<br>

## L'idée

Je voulais un portfolio qui **prouve ce qu'il raconte**. Les chiffres de l'accueil sortent de la base (et se changent en switch, un port par compétence), la page Compétences affiche la vraie requête SQL qu'elle exécute, et tout le code est ici.

Pas de Symfony, pas de Laravel, pas de React. Le routeur, les contrôleurs, les vues et l'accès aux données sont écrits à la main, et le site tourne sur n'importe quel serveur PHP, même sans Composer.

<div align="center">

| 0 | 0 | 6 à 17 ms | 259 à 341 Ko | 2 |
|:---:|:---:|:---:|:---:|:---:|
| dépendance Composer ou npm | requête vers un site tiers | pour générer une page | par page, polices comprises | langues, 271 textes traduits |

<sub>Mesuré en local en décembre 2026, fichiers compressés, cache du navigateur vide, page entière défilée.</sub>

</div>

## Aperçu

<table>
  <tr>
    <td width="50%" valign="top">
      <img src="docs/readme/projets.webp" alt="La page Projets : chaque projet avec son schéma d'architecture"><br>
      <sub><b>Projets</b>, chacun avec son schéma d'architecture</sub>
    </td>
    <td width="50%" valign="top">
      <img src="docs/readme/resultats.webp" alt="La page Compétences : la console SQL et la grille des compétences par niveau"><br>
      <sub><b>Compétences</b>, la console SQL et la grille par niveau</sub>
    </td>
  </tr>
  <tr>
    <td valign="top">
      <img src="docs/readme/maquette.webp" alt="La maquette 3D d'un projet : la couche Backend mise en avant, les autres en fil de fer"><br>
      <sub><b>Accueil</b>, chaque projet en maquette 3D à faire tourner, couche par couche</sub>
    </td>
    <td valign="top">
      <img src="docs/readme/arbre.webp" alt="L'arbre des compétences : chaque compétence reliée à celles qui la débloquent"><br>
      <sub><b>Compétences</b>, la même requête en arbre de compétences</sub>
    </td>
  </tr>
  <tr>
    <td valign="top">
      <img src="docs/readme/parcours.webp" alt="La page Parcours : le profil d'une étape de course, du bac jusqu'au cap"><br>
      <sub><b>Parcours</b>, dessiné comme le profil d'une étape de course</sub>
    </td>
    <td valign="top">
      <img src="docs/readme/labo.webp" alt="La page Labo : le schéma de l'infrastructure qui sert le site"><br>
      <sub><b>Labo</b>, l'infrastructure qui sert le site et mes projets</sub>
    </td>
  </tr>
  <tr>
    <td valign="top">
      <img src="docs/readme/veille.webp" alt="La page Veille : l'IA générative dans le développement logiciel"><br>
      <sub><b>Veille</b>, l'IA générative dans le développement logiciel</sub>
    </td>
    <td valign="top">
      <img src="docs/readme/avertissement.webp" alt="L'avertissement affiché avant une page qui date des épreuves 2026"><br>
      <sub><b>Contenu daté</b>, signalé avant d'ouvrir la page</sub>
    </td>
  </tr>
</table>

Et sur téléphone, la mise en page est vérifiée de 320 à 1500 pixels de large :

<table>
  <tr>
    <td align="center" width="33%"><img src="docs/readme/mobile-accueil.webp" alt="L'accueil sur téléphone" width="250"></td>
    <td align="center" width="33%"><img src="docs/readme/mobile-projet.webp" alt="Le détail d'un projet sur téléphone" width="250"></td>
    <td align="center" width="33%"><img src="docs/readme/mobile-competences.webp" alt="La console SQL sur téléphone" width="250"></td>
  </tr>
</table>

## Les rubriques

Chaque page existe en deux langues, avec ses propres adresses : `/projets` devient `/en/projects`, et le drapeau garde la page en cours.

| Rubrique | Adresse | Ce qu'il y a dessous |
|---|---|---|
| Accueil | `/` | La main de *La Création d'Adam* redessinée en trame de points sur un canvas, les projets en maquettes 3D (CSS, sans bibliothèque), un switch avec un port par compétence |
| Projets | `/projets` | Un filtre par langage, des schémas d'architecture en SVG rendus côté serveur, des extraits de code colorés sans JavaScript |
| Compétences | `/competences` | La console SQL : on coche des valeurs, et la requête affichée est celle qui s'exécute ; le résultat se lit en grille ou en arbre |
| Parcours | `/parcours` | Le profil SVG du parcours et le support de l'épreuve E5, à feuilleter en plein écran |
| Veille | `/veille` | Des flux RSS lus par le serveur, filtrés par mots-clés et gardés en cache |
| Labo | `/labo` | Le schéma de mon VPS et de ses sous-domaines, la baie du homelab en préparation |

## Comment une page est servie

```mermaid
sequenceDiagram
    autonumber
    participant N as Navigateur
    participant K as Kernel et Router
    participant C as ProjectController
    participant R as ProjectRepository
    participant DB as portfolio.en.sqlite
    participant V as View

    N->>K: GET /en/projects
    K->>K: route « projects », langue « en »
    K->>C: index()
    C->>R: all()
    R->>DB: SELECT … (requête préparée)
    DB-->>R: lignes
    R-->>C: objets Project
    C->>V: render('pages/projects/index')
    V-->>K: HTML
    K-->>N: 200, CSP et en-têtes de sécurité, Server-Timing
```

Tout passe par `public/index.php`. Le `Kernel` déclare les routes une fois, en français, avec leur chemin anglais. Le `Router` reconnaît l'adresse dans les deux langues, et c'est l'adresse qui choisit la base à ouvrir. Le `Container` ne crée un service qu'au moment où une page en a besoin : la page Projets ne construit jamais le lecteur de flux RSS.

Une erreur, quelle qu'elle soit, finit en page propre. Le détail ne s'affiche qu'en local.

## Les contenus, du PHP lisible à SQLite

```mermaid
flowchart LR
    subgraph git [Dans le dépôt]
        FR["database/content/*.php<br/>texte français, il fait foi"]
        EN["database/content/en/*.php<br/>traduction, du texte seulement"]
        SQL["database/schema.sql<br/>17 tables, 2 vues"]
    end
    FR --> S[Seeder]
    EN -->|ContentTranslation| S
    SQL --> B[SchemaBuilder]
    S --> B
    B --> DFR[(portfolio.fr.sqlite)]
    B --> DEN[(portfolio.en.sqlite)]

    classDef data fill:#f3effe,stroke:#6d28d9,color:#111111
    class DFR,DEN data
```

J'écris les textes dans des fichiers PHP faciles à relire. La traduction anglaise ne contient que du texte : les niveaux, les dates, les liens et le code restent dans le fichier français.

Le `SchemaBuilder` garde une empreinte du schéma, des contenus et du `Seeder`. Dès que l'un d'eux change, il reconstruit la base dans un fichier temporaire puis l'échange, sans perdre les relevés de disponibilité. Au moment de la visite, le site ne fait que lire.

La base sert aussi de garde-fou. Une faute de saisie dans un contenu casse la reconstruction au lieu d'arriver en ligne :

```sql
CREATE TABLE project_link (
    project_id INTEGER NOT NULL REFERENCES project (id) ON DELETE CASCADE,
    position   INTEGER NOT NULL,
    label      TEXT    NOT NULL,
    url        TEXT    NOT NULL CHECK (url LIKE 'https://%'),
    PRIMARY KEY (project_id, position)
);
```

## La console SQL

<img src="docs/readme/console.webp" alt="La console SQL de la page Compétences, avec ses valeurs cliquables">

Le visiteur ne tape pas de SQL. Il active ou désactive des valeurs dans une requête affichée à l'écran, et le serveur exécute **exactement cette requête** sur la vue `competence` (ou `skills` en anglais). Chaque valeur passe d'abord par une liste blanche :

```php
public function __construct(array $domains, array $statuses, string $order, string $locale = 'fr')
{
    // array_intersect garde l'ordre de la liste blanche et écarte toute valeur inconnue.
    $this->domains = array_values(array_intersect(self::DOMAINS, $domains));
    $this->statuses = array_values(array_intersect(self::STATUSES, $statuses));
    $this->order = in_array($order, self::ORDERS, true) ? $order : 'niveau';
    $this->dialect = self::DIALECTS[$locale] ?? self::DIALECTS['fr'];
}
```

Les valeurs retenues partent ensuite en paramètres liés. Sans JavaScript, le bouton « Exécuter » envoie le formulaire et la page se recharge avec le résultat.

## Les schémas, dessinés par le serveur

<img src="docs/readme/architecture.webp" alt="Le schéma d'architecture de MediaTekDocuments : l'application Windows, nginx, l'API REST et MySQL">

Chaque projet décrit son architecture en données : des nœuds, des liens, des zones, dans un repère de 960 × 420. `TopologyRenderer` en fait un SVG complet côté serveur. Le JavaScript ajoute seulement les paquets qui circulent sur les liens et la mise en évidence au survol. Le profil de la page Parcours suit le même principe avec `JourneyProfile`.

## Sécurité

Les en-têtes sont posés par le code, pas seulement par la configuration du serveur : le site reste protégé quel que soit l'hébergement.

| Mesure | Où |
|---|---|
| Politique de sécurité du contenu stricte : aucun script inline, aucun script externe | `src/Http/Response.php` |
| `X-Frame-Options`, `nosniff`, `Referrer-Policy`, `Permissions-Policy`, `Cross-Origin-Opener-Policy` | `src/Http/Response.php` |
| Uniquement des requêtes préparées | `src/Database/Database.php` |
| Liste blanche et paramètres liés pour la console SQL | `src/Service/SkillQuery.php` |
| Tout est échappé avant la mise en forme (`**gras**`, `==surligné==`, `` `code` ``) | `src/View/Text.php` |
| Les PDF sont rangés hors du dossier public et servis seulement s'ils sont déclarés en base | `src/Controller/DocumentController.php` |
| Les flux RSS sont lus par le serveur : le navigateur du visiteur ne contacte aucun site tiers | `src/Service/FeedReader.php` |
| La vidéo YouTube (`youtube-nocookie.com`) ne se charge qu'au clic | `templates/pages/projects/show.php` |
| Seul `public/` est exposé, et `index.php` est le seul script PHP exécutable | configuration nginx |

## Le côté navigateur

Dix-sept modules JavaScript, sans aucune bibliothèque. Chacun s'occupe d'un comportement et ne fait rien si son élément n'est pas dans la page.

| Module | Ce qu'il fait |
|---|---|
| `hero.js`, `hand-data.js` | La main de *La Création d'Adam*, lue dans une carte d'intensité de 122 × 61, s'approche du papillon sans jamais le toucher |
| `field.js` | La trame de points du fond, avec un halo violet autour du curseur |
| `wipe.js` | La transition entre les pages : la page se défait en points de la trame et la suivante s'y reforme, le titre d'un projet vole jusqu'à son dossier (View Transitions) ; ailleurs, la trame couvre l'écran case par case depuis le point de clic |
| `motion.js` | Le mouvement des sections : titres qui montent mot à mot, lecture qui s'allume au défilement, terminal qui se tape, profondeur du héros |
| `fetch.js` | La fenêtre de l'assistant sur l'accueil, façon macOS : déplacer, réduire, plein écran, poser une question |
| `flight.js` | Une nuée de papillons à l'ouverture d'une rubrique, une fois par visite (à chaque fois pour Projets, Compétences et Parcours) |
| `nightlight.js` | Un filtre de lumière bleue, allumé depuis l'icône du logo, qui se propage en cercle |
| `viewer.js` | Les maquettes 3D de l'accueil : tourner, zoomer, choisir une couche et voir ses technologies |
| `topology.js` | Les schémas d'architecture qui se dessinent à leur apparition, puis les paquets qui y circulent |
| `console.js` | La console SQL, qui fonctionne aussi sans JavaScript |
| `boot.js`, `nav.js`, `reveal.js`, `lang.js`, `extras.js` | Le démarrage, la navigation, les apparitions, la langue, les petites interactions |

Les animations s'arrêtent pour qui a activé la réduction des animations. Sur un navigateur trop ancien, ou si les scripts ne démarrent pas, tout le contenu reste affiché.

## Arborescence

```
.
├── bin/console          commandes d'administration
├── config/app.php       réglages du site : adresse, flux RSS, services surveillés
├── database/
│   ├── schema.sql       le schéma SQLite
│   └── content/         les contenus en PHP, et leur traduction dans en/
├── lang/en.php          les textes de l'interface en anglais
├── public/              le seul dossier exposé : index.php, assets, robots.txt
├── src/
│   ├── Controller/      une classe par rubrique
│   ├── Database/        PDO, construction du schéma, remplissage, traduction des contenus
│   ├── Domain/          les objets métier : Project, Milestone, Topology…
│   ├── Http/            Request, Response, Router
│   ├── I18n/            Translator
│   ├── Repository/      les lectures en base
│   ├── Service/         console SQL, flux RSS, sonde HTTP
│   └── View/            moteur de gabarits, coloration syntaxique, rendu SVG
├── tests/run.php        vérifications, sans dépendance
├── storage/             bases SQLite générées, cache, PDF
└── templates/           gabarits en PHP natif
```

## Lancer le site en local

Il faut PHP 8.2 ou plus, avec les extensions `pdo_sqlite`, `curl`, `intl` et `simplexml`. Composer n'est pas nécessaire : un petit chargeur de classes prend le relais s'il n'y a pas de dossier `vendor/`.

```bash
git clone https://github.com/taizsign/website.git
cd website
php -S 127.0.0.1:8000 -t public public/index.php
```

Le site répond sur http://127.0.0.1:8000. Les deux bases SQLite se construisent seules à la première visite, et le serveur intégré de PHP affiche le détail des erreurs.

| Commande | Rôle |
|---|---|
| `php bin/console db:build` | Reconstruit les deux bases |
| `php bin/console db:query "SELECT …" en` | Lance une requête en lecture seule, ici sur la base anglaise |
| `php bin/console i18n:check` | Liste les textes de l'interface qui n'ont pas de traduction anglaise |
| `php bin/console feeds:refresh` | Relit les flux RSS de la page Veille |
| `php bin/console cache:clear` | Vide le cache des flux |
| `php tests/run.php` | Lance les vérifications (filtres, flux, traductions, arbre) |
| `php bin/console routes` | Liste les routes dans chaque langue |

## En production

Le site tourne sur un VPS Ubuntu 24.04, derrière nginx et PHP-FPM 8.4, en HTTPS avec Let's Encrypt, HTTP/2 et HSTS. La racine du site est `public/`, et seul `index.php` peut s'exécuter :

```nginx
root /var/www/portfolio/public;

location / {
    try_files $uri /index.php$is_args$args;
}

location = /index.php {
    include fastcgi_params;
    fastcgi_param SCRIPT_FILENAME $document_root/index.php;
    fastcgi_pass unix:/run/php/php8.4-fpm.sock;
}

location ~ \.php$ { return 404; }
```

Une tâche cron relit les flux RSS toutes les 30 minutes, pour que la page Veille n'attende jamais un site tiers :

```cron
*/30 * * * * php /var/www/portfolio/bin/console feeds:refresh > /dev/null 2>&1
```

Sur un hébergement Apache, le fichier `public/.htaccess` fait le même travail.

## Crédits

- *La Création d'Adam*, Michel-Ange, vers 1512, domaine public. La main de l'accueil est une carte d'intensité tirée d'une reproduction de la fresque.
- Les polices Mona Sans, Newsreader, JetBrains Mono et Inter Tight (pour le seul point-virgule), sous licence SIL Open Font License, sont hébergées sur le site.
- Les logos des technologies appartiennent à leurs propriétaires.

## Licence

Tous droits réservés. Le code est public pour montrer comment le site est construit. Les textes, le design et les contenus ne sont pas à reprendre tels quels.

<br>

<div align="center">

Je recherche une alternance en administration systèmes et réseaux à Bordeaux pour la rentrée 2027.<br>
**[raphael-jacquis.fr](https://raphael-jacquis.fr)** &nbsp;/&nbsp; [GitHub](https://github.com/taizsign)

</div>
