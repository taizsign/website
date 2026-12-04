---
name: raphael-jacquis.fr
description: Le carnet à points d'un futur administrateur systèmes et réseaux, une page blanche annotée au surligneur violet.
colors:
  bg: "#ffffff"
  paper: "#f7f6fa"
  ink: "#0d0d10"
  ink-2: "#34343c"
  muted: "#5d5d68"
  faint: "#6b6b77"
  line: "#e6e5ec"
  line-strong: "#cfcdd8"
  violet: "#6a2ee0"
  violet-light: "#d9cdfb"
  violet-tint: "#f3effe"
  violet-ink: "#4a1fa8"
  violet-night: "#b79bff"
  dark: "#0d0d10"
  dark-2: "#17171c"
  dark-line: "#2a2a33"
  dark-muted: "#9a9aa8"
  signal-up: "#1fb36b"
  signal-down: "#e5484d"
  amber-night: "#ffb15c"
typography:
  display:
    fontFamily: "Mona Sans, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "clamp(64px, 10.5vw, 200px)"
    fontWeight: 680
    lineHeight: 0.86
    letterSpacing: "-0.042em"
  headline-page:
    fontFamily: "Mona Sans, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "clamp(44px, 11vw, 168px)"
    fontWeight: 600
    lineHeight: 0.88
    letterSpacing: "-0.042em"
  headline:
    fontFamily: "Mona Sans, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "clamp(36px, 5.2vw, 76px)"
    fontWeight: 600
    lineHeight: 0.95
    letterSpacing: "-0.035em"
  title:
    fontFamily: "Mona Sans, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "clamp(20px, 1.8vw, 26px)"
    fontWeight: 600
    lineHeight: 1.15
    letterSpacing: "-0.025em"
  statement:
    fontFamily: "Newsreader, Georgia, serif"
    fontSize: "clamp(22px, 2.35vw, 34px)"
    fontWeight: 400
    lineHeight: 1.28
    letterSpacing: "-0.012em"
  lead:
    fontFamily: "Mona Sans, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "clamp(18px, 1.45vw, 21px)"
    fontWeight: 400
    lineHeight: 1.55
  body:
    fontFamily: "Mona Sans, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "17px"
    fontWeight: 400
    lineHeight: 1.6
  rule:
    fontFamily: "Mona Sans, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "15.5px"
    fontWeight: 500
    lineHeight: 1.35
    letterSpacing: "-0.01em"
  label:
    fontFamily: "JetBrains Mono, ui-monospace, Cascadia Mono, Consolas, monospace"
    fontSize: "12.5px"
    fontWeight: 400
    letterSpacing: "0.14em"
  code:
    fontFamily: "JetBrains Mono, ui-monospace, Cascadia Mono, Consolas, monospace"
    fontSize: "13.5px"
    fontWeight: 400
    lineHeight: 1.7
rounded:
  none: "0px"
  sm: "3px"
  md: "6px"
  pill: "999px"
spacing:
  gutter: "clamp(20px, 6vw, 96px)"
  section: "clamp(72px, 9vw, 136px)"
  section-tight: "clamp(32px, 4vw, 56px)"
  section-head: "clamp(36px, 5vw, 64px)"
components:
  button-primary:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.bg}"
    rounded: "{rounded.pill}"
    padding: "0 24px"
    height: "48px"
  button-primary-hover:
    backgroundColor: "{colors.violet}"
    textColor: "{colors.bg}"
  button-ghost:
    backgroundColor: "rgba(255, 255, 255, 0.75)"
    textColor: "{colors.ink}"
    rounded: "{rounded.pill}"
    padding: "0 24px"
    height: "48px"
  button-bar:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.bg}"
    rounded: "{rounded.pill}"
    padding: "0 20px"
    height: "40px"
  input-search:
    backgroundColor: "{colors.bg}"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
    padding: "0 14px 0 16px"
    height: "52px"
  input-tester:
    backgroundColor: "transparent"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
    padding: "4px 0 10px"
  specimen-note-sheet:
    backgroundColor: "{colors.bg}"
    textColor: "{colors.ink-2}"
    rounded: "{rounded.none}"
    padding: "16px 18px"
  console:
    backgroundColor: "{colors.bg}"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
  gate:
    backgroundColor: "{colors.bg}"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
    padding: "clamp(28px, 4vw, 44px)"
    width: "min(560px, 100%)"
  popover-glass:
    backgroundColor: "rgba(255, 255, 255, 0.48)"
    textColor: "{colors.ink}"
    rounded: "16px"
    padding: "6px 10px 12px"
    width: "min(500px, 86vw)"
  code-inline:
    backgroundColor: "{colors.violet-tint}"
    textColor: "{colors.violet-ink}"
    rounded: "{rounded.sm}"
  section-dark:
    backgroundColor: "{colors.dark}"
    textColor: "{colors.bg}"
---

# Design System: raphael-jacquis.fr

## Overview

**Creative North Star: "Le carnet à points"**

Le site est une page blanche posée sur une trame de points, qu'on annote au surligneur violet. Tout ce qui compte est écrit en grand, en noir, avec des titres serrés. Ce qu'il faut retenir est marqué, comme on passe un stabilo sur une phrase. Ce qui relève du technique (étiquettes, dates, chiffres, code, menu) passe dans une police à chasse fixe, comme une note dans la marge. Le résultat se lit comme une revue bien composée, avec la précision d'une fiche technique.

L'ambiance est **précise, éditoriale et sobre** au premier regard : beaucoup de blanc, un seul accent, des filets fins, aucun décor gratuit. Elle devient **joueuse dans les détails** pour qui explore. Sur l'accueil, des points de la trame quittent leur case pour former la main de La Création d'Adam, dont l'index vient toucher le papillon posé sur le « l » du nom. Le point-virgule après le nom bat comme un cœur, une nuée de papillons s'envole à l'ouverture des rubriques, un filtre de nuit s'allume depuis le logo, un lapin traverse le pied de page. Ces surprises ne gênent jamais la lecture et s'arrêtent quand le visiteur réduit les animations.

Le site refuse les mises en page qui sentent la production d'IA. Sa structure vient de règles éditoriales (intitulés en sommaire, filets d'encre, colonnes de texte) et de données réelles (schémas dessinés par le serveur, console SQL, sondes en direct), pas de grilles de cartes identiques.

**Key Characteristics:**
- Une page blanche, une trame de points de 12 px, un seul accent violet.
- Trois voix : Mona Sans pour parler, Newsreader pour se raconter (le paragraphe « Qui je suis »), JetBrains Mono pour annoter.
- Des titres très grands, serrés, en graisse 600.
- Des angles droits partout, sauf sur les boutons en pilule.
- À plat au repos ; seul ce qui flotte porte une ombre nette décalée.
- Des réactions au survol : un trait se trace, une flèche s'envole, une teinte apparaît.
- Un seul grand moment par page, fait de la trame elle-même, et de petites surprises animées, toujours désactivables.
- D'une page à l'autre, la page se défait en points de la trame et la suivante s'y reforme.

## Colors

Une palette d'encre et de papier, réchauffée d'un seul violet saturé qui annote la page.

### Primary
- **Violet surligneur** (violet) : la seule couleur d'accent. Il marque ce qui compte : point-virgule après les titres, numéros de projet, soulignement du menu actif, trait des liens au survol, LED des services, paquets qui circulent sur les schémas, curseur de la console, anneaux de niveau et liens de l'arbre des compétences. Il ne remplit une surface qu'en réponse à une action : bouton principal survolé, étiquette « Lire le dossier », copie réussie, sélection de texte.
- **Trait de surligneur** (violet-light) : la bande pâle passée sous les mots clés, l'aile basse du papillon, les cadres pointillés des groupes sur les schémas, le début du dégradé de la barre de lecture.
- **Lavande de marge** (violet-tint) : le lavis pâle des survols, le fond du code en ligne et des nœuds de données, le halo de focus des champs, et l'ombre décalée de tout ce qui flotte.
- **Encre violette** (violet-ink) : le texte des mots surlignés, du code en ligne et des mots clés SQL de la console.
- **Violet de nuit** (violet-night) : le violet lisible sur fond sombre (mots clés dans les blocs de code).

### Neutral
- **Page blanche** (bg) : le fond de toutes les pages et des surfaces au repos.
- **Papier perle** (paper) : les blocs de requête SQL dépliés et la gouttière des numéros de ligne de la console.
- **Encre de nuit** (ink) : le texte principal, les boutons principaux, les filets qui ouvrent une liste, le contour des nœuds de schéma.
- **Graphite** (ink-2) : les paragraphes d'accompagnement, les chapeaux, le texte des blocs.
- **Crayon** (muted) : les informations secondaires, la méta des intitulés, les liens du menu au repos.
- **Crayon clair** (faint) : les numéros de ligne, les compteurs, les textes d'aide et les indications de source.
- **Filet** (line) : les séparations entre éléments d'une liste, les bordures calmes.
- **Filet appuyé** (line-strong) : les contours de champs, les points de conduite des intitulés, le soulignement des liens au repos, les liaisons des schémas, les liens vers les objectifs dans l'arbre des compétences et le trait sous le champ de recherche des compétences.
- **Nuit d'encre** (dark), **Ardoise** (dark-2), **Filet de nuit** (dark-line), **Gris lune** (dark-muted) : les sections sombres (pied de page, barres de code), avec leurs surfaces, filets et textes secondaires.

### Signaux
- **Vert sonde** (signal-up) et **Rouge sonde** (signal-down) : uniquement l'état réel d'un service surveillé (LED, sondes, historique).
- **Ambre terminal** (amber-night) : uniquement l'interrupteur du filtre de nuit, clin d'œil à l'ancienne version du site.
- La coloration syntaxique des blocs de code sombres a ses propres teintes ; elles ne sortent jamais de ces blocs.

### Named Rules
**La règle du surligneur unique.** Le violet est le seul accent. Il souligne, surligne et signale ; il ne devient un aplat qu'en réponse à un geste du visiteur.

**La règle des signaux.** Le vert, le rouge et l'ambre ne décorent jamais. Ils disent l'état d'un service ou d'un interrupteur, rien d'autre.

## Typography

**Display Font:** Mona Sans (avec system-ui, -apple-system, Segoe UI, sans-serif)
**Body Font:** Mona Sans
**Statement Font:** Newsreader (avec Georgia, serif), seulement pour le paragraphe « Qui je suis »
**Label/Mono Font:** JetBrains Mono (avec ui-monospace, Cascadia Mono, Consolas, monospace)

**Character:** Une grotesque variable, élargie et très serrée dans les titres (chasse 106 à 118 %), calme dans le texte, accompagnée d'une mono qui annote les marges comme un terminal. Une serif de lecture porte la seule voix personnelle du site, le paragraphe de présentation. Toutes les polices sont hébergées par le site : Mona Sans variable (graisses 200 à 900, chasse 75 à 125 %), Newsreader réduite à la graisse 400 et aux tailles optiques 20 à 36, JetBrains Mono 400 à 500. Le point-virgule violet des titres garde le dessin d'Inter Tight : un fichier qui ne contient que ce caractère.

### Hierarchy
- **Display** (680, chasse 114 %, clamp(64px, 10.5vw, 200px), interligne 0.86) : le nom sur l'accueil, lettre par lettre, suivi du point-virgule violet.
- **Headline page** (600, clamp(44px, 11vw, 168px), interligne 0.88) : le titre de chaque page intérieure ; la variante longue descend à clamp(44px, 7.4vw, 112px) sur 14 caractères de large. Le titre d'un dossier de projet, son titre dans les listes et dans « Projet suivant » partagent l'interligne 0.88 et l'approche -0.042em : l'un se transforme en l'autre d'une page à l'autre.
- **Headline** (600, clamp(36px, 5.2vw, 76px), interligne 0.95) : titres de section et titres de projet (jusqu'à 84 px), soulignés de violet pour les projets.
- **Title** (600, clamp(20px, 1.8vw, 26px), interligne 1.15) : titres de bloc, d'axe, d'étape.
- **Statement** (Newsreader 400, clamp(22px, 2.35vw, 34px), interligne 1.28) : le grand paragraphe de présentation de l'accueil.
- **Lead** (400, clamp(18px, 1.45vw, 21px), interligne 1.55) : les chapeaux, en graphite, sur 46 caractères (62 en version large).
- **Body** (400, 17px, interligne 1.6) : le texte courant, sur 62 à 64 caractères au plus.
- **Rule** (500, 15.5px) : l'intitulé de section façon sommaire.
- **Label** (JetBrains Mono 400, 11.5 ou 12.5px, espacement 0.1 à 0.16em, en capitales) : menu, faits de l'accueil, clés des blocs, dates, compteurs, noms de flux.
- **Code** (JetBrains Mono 400, 13.5px, interligne 1.7) : extraits de code ; le code en ligne descend à 0.86em.

Les petites tailles n'ont que quatre crans, en variables CSS : 11.5px (`--fs-2xs`, étiquettes et dates), 12.5px (`--fs-xs`, métadonnées, menu, barres de fenêtre), 13.5px (`--fs-sm`, code et notes) et 15.5px (`--fs-md`, textes secondaires et listes). Seuls les textes des schémas SVG, mesurés dans leur dessin, et les champs de saisie gardent leur taille propre ; sur écran tactile, les champs passent à 16px pour que la page ne zoome pas quand on les touche.

Les gros chiffres (compteurs de l'accueil, numéros de la page Veille) reprennent le gras serré des titres, entre 48 et 104 px.

### Named Rules
**La règle des trois voix.** Mona Sans parle, JetBrains Mono annote, Newsreader ne sert qu'au paragraphe où Raphaël se raconte. Aucune quatrième police (le point-virgule d'Inter Tight n'en est pas une : un seul caractère).

**La règle des titres serrés.** Plus un titre est grand, plus il est serré : espacement de -0.05 à -0.065em et interligne sous 1. Le texte courant, lui, n'est jamais resserré.

## Layout

Le contenu tient dans une colonne de 1360 px au plus, centrée, avec des marges latérales fluides (gutter). Une barre fixe de 72 px (64 px sous 900 px) reste transparente au-dessus du héros, devient blanche et dépolie après défilement, et se cache quand on descend. Les sections respirent beaucoup (section), avec une variante resserrée (section-tight) et un espace fixe sous leurs en-têtes (section-head).

La grille change selon le contenu :
- un partage 4/8, avec un résumé à gauche et le texte à droite ;
- deux colonnes pour « Qui je suis » : le paragraphe à gauche, la fenêtre de l'assistant à droite ;
- trois colonnes pour les axes de la veille et les flux ;
- quatre colonnes pour les chiffres de l'accueil, qui passent à deux sous 1100 px ; leur variante en switch : quatre blocs de 12 ports, deux par rangée sur téléphone ;
- 5/7 pour une fiche projet, avec le texte à gauche et le schéma à droite ;
- 7/5 dans le pied de page.

Le texte reste aligné à gauche ; seul le titre de la section Projets de l'accueil est centré. Les récits (étapes du parcours, textes des dossiers) gardent une largeur de lecture d'une soixantaine de caractères ; sur le parcours, la date passe en marge, à gauche du récit.

Le héros de l'accueil occupe tout l'écran et tient en quatre coins : les faits en mono en haut à gauche, la main en haut à droite, le nom en bas à gauche, et en bas à droite, sous la main, l'offre et ses deux boutons, calés sur le bas du nom et alignés à droite sur « Me contacter ». Entre 900 et 1100 px, l'offre passe sous le nom, toujours à droite, en escalier. Sur mobile, tout tient sur une colonne et la main descend du coin en haut à droite vers le nom.

Trois points de rupture : 1100 px (grilles allégées), 900 px (tout passe sur une colonne, le menu devient un burger plein écran aux liens géants), 640 px (derniers ajustements). Sur écran tactile, les étiquettes qui apparaissaient au survol restent visibles et les bulles d'aide disparaissent. Une barre de lecture de 5 px (3 px sur mobile) court le long du bord gauche.

### Named Rules
**La règle du filet d'encre.** Une liste ou un groupe s'ouvre par un filet noir de 1 px ; ses éléments se séparent par des filets pâles.

## Elevation & Depth

Le système est à plat. La profondeur passe par les filets, les fonds pâles et la trame de points, pas par des ombres. Une seule exception : tout ce qui flotte au-dessus de la page (fenêtre d'avertissement, listes déroulantes) porte une ombre nette, décalée vers le bas à droite, en lavande de marge, sans aucun flou. Les sections sombres reprennent la trame en points blancs très légers sur fond d'encre. Deux exceptions assumées. Les listes des chiffres de l'accueil sont en verre dépoli (blanc à 48 %, flou fixe de 36 px, coins de 16 px, ombre douce violette, logo devant chaque nom). Et la fenêtre de l'assistant, sur l'accueil, imite une fenêtre macOS (coins arrondis de 12 px, fond translucide flouté, ombre douce) ; c'est un objet reconnaissable posé sur la page, pas un panneau du site.

### Shadow Vocabulary
- **Ombre de fiche** (`box-shadow: 8px 8px 0 #f3effe`) : listes déroulantes, panneaux posés au-dessus du contenu.
- **Ombre de fiche réduite** (`box-shadow: 6px 6px 0 #f3effe`) : la note d'une compétence ouverte en bas de l'écran d'un téléphone.
- **Ombre de fenêtre** (`box-shadow: 12px 12px 0 #f3effe`) : la fenêtre d'avertissement des pages datées.
- **Halo de focus** (`box-shadow: 0 0 0 4px #f3effe`) : champ actif, point de progression, jalon en cours (5 à 7 px selon la taille).
- **Lueur violette** (`box-shadow: 0 8px 22px -8px` violet à 70 %) : sous le bouton principal, seulement au survol ou au focus.

### Named Rules
**La règle de l'ombre décalée.** À plat au repos. Ce qui flotte porte une ombre nette décalée en lavande, jamais une ombre grise floue.

## Shapes

Les angles sont droits : fiches, champs, console, fenêtres, bulles, cadres de schéma, jalons de frise. Les boutons sont des pilules (pill). De petits arrondis restent tolérés là où la typographie l'impose : code en ligne (sm), touches de clavier (4 px), drapeaux de langue (2 px), bulles d'aide (md). Les cercles sont réservés aux points et aux boutons ronds : LED, point de progression, bouton burger, bouton de liste des chiffres de l'accueil, vis du switch, feux de la fenêtre de l'assistant. Le surligneur a un arrondi irrégulier (0.1em, 0.3em, 0.15em, 0.25em) pour imiter un vrai trait de feutre.

### Named Rules
**La règle de la pilule.** Seuls les boutons sont des pilules. Tout le reste a des angles droits.

## Components

Des composants nets et réactifs : angles droits et filets d'encre au repos ; au survol, quelque chose répond.

### Buttons
- **Shape :** pilule (pill), 48 px de haut, 40 px dans la barre de navigation.
- **Primary :** fond encre de nuit, texte blanc, Mona Sans 500 en 15 px. Au survol ou au focus, il passe au violet surligneur, monte de 2 px et prend la lueur violette. La flèche à droite s'envole en diagonale pendant qu'une autre arrive.
- **Ghost :** fond blanc à 75 % avec un léger flou, texte encre, contour filet ; le contour passe à l'encre au survol.
- **Pressed :** léger écrasement (échelle 0.97) pendant 0.1 s.
- **Copier (pied de page) :** pilule de 40 px en mono 12.5 px sur fond sombre ; elle devient violette une fois la copie faite.

### Chips
- **Style :** pas de badges. Les technologies s'écrivent comme une ligne de fiche technique : JetBrains Mono 12.5 px en graphite, un logo de 15 px, et un « / » en filet appuyé entre chaque élément.

### Cards / Containers
- **Explorateur (page Projets) :** une fenêtre d'explorateur de fichiers (blanche, filet appuyé, coins de 10 px, ombre douce) : barre de titre avec l'icône de dossier, chemin et champ de filtre, arborescence à gauche, vue détaillée (Nom, Année, Type, logos des technologies), volet d'aperçu dessous (titre, phrase, rôle et couches, schéma d'architecture), barre d'état. Un clic sélectionne (lavis lavande), un second clic ou un double-clic ouvre le dossier ; les dépôts GitHub sont des raccourcis. À la souris, la fenêtre se déplace par sa barre de titre ; ses boutons la réduisent à sa barre, l'agrandissent à tout l'écran (double-clic sur la barre ou Échap pour revenir) ou la ferment (un bouton « Rouvrir l'explorateur » la remplace). Sous 900 px : pas d'arborescence, colonnes Nom et Année.
- **Blocs de texte :** pas de cadre. Un filet d'encre au-dessus, une clé en mono capitale, puis le texte.
- **Encadré de question (veille) :** filet violet de 3 px à gauche sur un fond lavande.
- **Corner Style :** angles droits. **Shadow Strategy :** aucune ombre, sauf l'ombre de fiche pour ce qui flotte.

### Inputs / Fields
- **Style :** angles droits, 52 px de haut, contour filet appuyé, fond blanc, loupe en crayon à gauche.
- **Focus :** contour violet et halo lavande de 4 px.
- **Liste de suggestions :** cadre filet appuyé, ombre de fiche, option active en lavis lavande avec le nom en encre violette.
- **Sur fond sombre :** fond ardoise, contour filet de nuit qui passe au trait de surligneur au focus.
- **Champ testeur (compétences) :** pas de cadre ni de loupe. Le texte tapé s'écrit en Mona Sans 500, de 22 à 30 px, sur un seul trait de filet appuyé de 1 px. Au focus, le trait passe au violet sur 2 px. Le libellé en crayon 13.5 px est au-dessus ; le décompte en mono 12.5 px, encre violette, est en dessous et annoncé aux lecteurs d'écran. La croix d'effacement est dessinée par le site, en crayon, violette au survol.
- **Recherche tolérante :** les champs qui cherchent un nom (testeur des compétences, listes des chiffres de l'accueil) ignorent les accents et la casse. Sous 4 lettres, seul un morceau exact compte ; à partir de 4 lettres, une faute est tolérée, deux à partir de 6.

### Navigation
- **Barre :** logo à gauche, puis les deux drapeaux de langue séparés par un filet. La langue active est en couleur et soulignée de violet ; l'autre est grisée et se hisse au survol.
- **Liens :** JetBrains Mono 12.5 px en capitales, espacement 0.14em, couleur crayon. Le lien survolé passe à l'encre, et un trait violet de 1.5 px se trace de gauche à droite. La rubrique ouverte porte ce trait en permanence ; d'une page à l'autre, il glisse jusqu'à la nouvelle rubrique.
- **Mobile :** sous 900 px, un burger rond ouvre un menu plein écran blanc. Les liens y font 34 à 56 px en graisse 600, numérotés en mono, séparés par des filets ; ils montent l'un après l'autre à l'ouverture (40 ms d'écart) ; le lien actif est violet.
- **Logo :** « raphaël » s'écrit de gauche à droite à la première page de la visite seulement ; ensuite la barre reste en place d'une page à l'autre.

### Intitulé en sommaire
La signature de chaque section : le titre à gauche, puis une ligne de points de conduite de 7 px qui se trace à l'apparition et s'efface en dégradé vers la droite. Rien au bout.

### Trame de points
Un canvas fixe derrière tout le site : une grille de points de 1.2 px tous les 12 px, à 11 % d'encre. Autour du curseur, un halo de 170 px fait grossir les points et les fait passer au violet. Entre deux pages, c'est dans cette trame que la page se défait et que la suivante se reforme (voir Transitions entre pages).

### Surligneur
Les mots clés (`em`, `mark`) prennent une bande de trait de surligneur haute de 0.42em, posée à 88 % de la ligne, et le texte passe en encre violette. La bande se dessine de gauche à droite quand le paragraphe apparaît. Dans les blocs de texte, un simple trait violet de 1.5 px remplace le surligneur, plus discret.

### Mots expliqués
Dans « Qui je suis », les mots techniques portent un pointillé violet de 2 px ; au survol, au focus ou au toucher, une petite zone blanche (filet appuyé, coins de 8 px) les explique en une phrase. Sur téléphone, elle s'ouvre en bas de l'écran.

### Croquis et point-virgule
- **Point-virgule :** un point-virgule violet suit le nom et les titres de page. Il tombe et rebondit à l'arrivée.
- **Papillon :** posé sur le « l » de Raphaël, aile haute violette, aile basse en trait de surligneur, contour encre de 1.1 px.

### La main qui s'éveille
La signature de l'accueil, dessinée dans un canvas, sans bibliothèque :
- **L'assemblage :** à l'arrivée, des points de la trame du fond volent se ranger pour former la main, de l'avant-bras jusqu'à l'index, en 1,1 s par point sur la courbe `ease-out` du site. En vol, ils grossissent et passent du gris au violet.
- **Le contact :** quand l'index touche le « l », une étincelle jaillit, une onde de points violets alignés sur la trame traverse l'écran en 1,5 s, et le surligneur de l'offre se trace.
- **Au repos :** la main respire, s'approche et recule de quelques pixels sans jamais toucher. Sous la souris, ses points s'écartent comme devant un aimant, puis reviennent.
- **Le papillon :** au premier contact, il s'envole, fait un tour et revient se poser sur le « l » ; à chaque nouvel effleurement, il sursaute à peine.
- **Au défilement :** l'avant-bras se défait d'abord, l'index en dernier ; les points retombent vers la grille et s'éteignent.
- **Sa place :** la plus grande taille possible sans couvrir la barre, les lignes du haut, le nom, ni l'offre et ses boutons (24 px d'air) ; l'angle s'adapte à chaque écran.
- **Animations réduites :** la main est déjà posée, immobile, et l'offre déjà surlignée.

### Le mouvement des sections
Un seul geste par section, tiré de son contenu, jamais le même fondu répété partout (`motion.js`) :
- **Titres :** les mots montent de derrière une ligne (1 s, 45 ms d'écart entre deux mots), puis le surligneur passe.
- **« Qui je suis » :** la lecture s'allume mot à mot au rythme du défilement ; les mots surlignés se colorent quand on les atteint.
- **Chiffres :** ils comptent jusqu'à leur valeur à leur apparition, sans effet de plus.
- **Chiffres ou switch :** l'accueil montre les chiffres, posés sur la trame sans tableau, chacun avec sa requête SQL colorée dans une puce violette ; un bouton rectangulaire à fond d'encre, coins de 8 px, sans ombre, avec une prise dessinée (« Allumer le switch ? », le « ? » en violet de nuit, en encre quand le bouton passe au violet), bascule : la prise tend deux fois vers le port à l'apparition ; au clic, la prise entre dans le port, son voyant s'allume. Chaque chiffre vole jusqu'à son bloc de 12 ports et s'y fond pendant que le switch se pose (View Transitions, 0,7 s), puis les voyants se rallument en cascade. Sans View Transitions ou en mouvement réduit, la bascule est immédiate.
- **Switch de l'accueil :** une compétence par port. Branché et allumé : acquis ; voyant qui clignote : en cours ; port libre cerclé de violet : objectif. Les voyants s'allument port après port à l'apparition, et la fiche du port s'ouvre au survol ou au focus.
- **Projets :** les fiches restent immobiles ; seuls les schémas se dessinent et leurs paquets circulent.
- **Terminal :** il arrive incliné, comme un écran qu'on pose, et se redresse une seule fois. La commande se tape ensuite à un rythme de frappe humain, puis la liste sort.
- **Pied de page :** la trame du fond sombre s'allume en violet autour de la souris, comme celle de la page claire.
- **Héros au défilement :** le nom part moins vite que la page, l'offre plus vite : trois plans de profondeur.
- **Schémas :** à leur apparition, ils se dessinent : les cadres d'abord, les nœuds qui se posent l'un après l'autre (70 ms d'écart), puis les liens qui se tracent avec leur flèche ; les paquets partent ensuite.
- **Survols :** ce qui glisse au survol glisse par un transform (nom et description d'une ligne, titres de fiche), jamais en animant une marge.
- **Animations réduites :** tout est lisible et en place dès l'arrivée.

### Transitions entre pages
D'une page à l'autre (View Transitions entre documents : Chromium et Safari), la page se défait en points de la trame (0,36 s) et la suivante s'y reforme (0,5 s, après 0,12 s) : un masque de points de 12 px, calé sur la trame du fond, dont le rayon décroît puis croît. Pendant ce temps :
- la barre ne bouge pas, et le trait violet du menu glisse jusqu'à la nouvelle rubrique ;
- le titre du projet qu'on ouvre (dans une liste ou dans « Projet suivant ») vole jusqu'au titre de son dossier et s'y transforme (0,55 s) ; au retour, il reprend sa place dans la liste ;
- l'en-tête de la page qui arrive est déjà formé : c'est la transition qui le fait apparaître, sans les apparitions habituelles.
Une page interne survolée est préchargée, pour que la transition parte aussitôt. Ailleurs (Firefox), la trame couvre l'écran case par case depuis le point de clic puis découvre la page suivante. Le filtre de la page Projets glisse lui aussi : les dossiers écartés s'effacent, les autres remontent. Animations réduites : la page change sans transition.

### Schémas d'architecture
Des SVG dessinés par le serveur, en JetBrains Mono :
- **Nœuds :** blancs à contour encre de 1.5 px, avec une LED. Les données ont un fond lavande ; les services externes ont un contour pointillé.
- **Groupes :** cadres pointillés en trait de surligneur.
- **Liaisons :** en filet appuyé, tracées à l'apparition, puis parcourues de paquets violets.
- **Survol :** le reste s'efface à 35 % et le chemin éclairé passe au violet.

### Fenêtre de l'assistant
Sur l'accueil, à côté du paragraphe « Qui je suis », une fenêtre façon macOS : feux rouge, jaune et vert (fermer, réduire, plein écran), barre de titre « Assistant de Raphaël », un papillon en points de la trame et une conversation. Des questions toutes prêtes donnent des réponses écrites à l'avance ; une question libre reçoit l'annonce du futur modèle hébergé en local. La fenêtre se déplace par sa barre et passe en plein écran (Échap ou double-clic pour en sortir).

### Console SQL
Une boîte à angles droits cerclée d'encre, avec une barre de titre en mono et une gouttière de numéros de ligne en papier perle. Les paramètres de la requête sont des jetons cliquables, en lavis lavande soulignés de violet ; un jeton décoché est barré en crayon clair. Une ligne d'état en mono donne le résultat et déplie la requête exécutée.

### Maquettes des projets (accueil)
Un projet par colonne, en dalles isométriques : une couche par dalle, de l'interface (blanche) au serveur (violet), lue dans la stack du projet. Trait d'encre de 1,25 px, nom de la couche écrit sur la face gauche, logo posé sur le dessus, technologies en mono à droite. À l'apparition, les dalles se déploient ; au survol, elles s'écartent de 12 px et un paquet descend de couche en couche. Une colonne sous 1100 px. Dessous, le titre souligné de violet, la phrase du projet et « Lire le dossier » précédé d'une icône d'explorateur de fichiers (dossier jaune à languette bleue, la seule couleur hors palette) qui s'ouvre au survol. La liste avec schémas reste propre à la page Projets.

Un clic sur une maquette l'ouvre en 3D (viewer.js, CSS 3D sans bibliothèque) : fenêtre plein écran, page floutée derrière (flou fixe de 22 px, blanc à 58 %, animations de la page en pause), modèle au centre qu'on tourne en glissant ou aux flèches, molette pour zoomer. Le titre et sa phrase seuls en haut à gauche, l'aide surlignée dessous (au premier geste, le surligneur se retire vers la droite et elle s'efface), le lien vers le dossier en bas. Un clic sur une couche passe les autres en fil de fer ; un trait d'encre terminé par un carré violet la relie à son nom en grand et à ses technologies, qui montent de derrière une ligne. Échap et un clic dans le vide referment la couche, puis la fenêtre ; la croix ferme tout.

### Arbre des compétences
Sous la console, chaque domaine est un arbre de compétences, comme dans un jeu : chaque compétence est reliée à celles qui la débloquent (Linux, puis Bash, puis Ansible). Le même HTML sort du serveur avec ou sans JavaScript ; quand la console relance la requête, les arbres sont redessinés et une compétence dont le prérequis est filtré remonte d'une colonne.
- **Deux vues :** sous la console, un sélecteur en pilules (« Arbre », « Cases », l'active en encre) bascule entre la matrice de cases à étoiles (par défaut) et l'arbre ; le choix est gardé dans le navigateur, et sans JavaScript seules les cases s'affichent.
- **Planches :** une par domaine, ouverte par l'intitulé en sommaire (titre en 600, de 17 à 20 px).
- **Grille :** une colonne par cran de prérequis, de gauche à droite ; dans une colonne, les compétences se rangent près de leurs parents. 134 px par rang. Les liens sont des courbes SVG sur la même grille, en 2 px violet (vers une compétence acquise), 3 px trait de surligneur (en cours), pointillés filet appuyé (objectif).
- **Compétence :** un disque de 64 px avec le logo, entouré d'un anneau dont l'arc violet fait un quart de tour par niveau (rien à « À apprendre »). Acquise : disque lavande ; en cours : nom violet ; objectif : anneau en pointillés, logo grisé, nom en crayon. Dessous, le nom en 600 et le niveau en mono capitale.
- **Survol, focus, toucher :** la compétence grossit (1.08) avec un halo plein, le chemin qui y mène s'allume et le reste de l'arbre s'estompe ; sa fiche s'ouvre dessous (fond blanc, filet appuyé, ombre de fiche) : niveau et statut, détail, « Débloquée par », preuves liées aux dossiers. Un clic l'épingle, Échap la referme.
- **Téléphone :** l'arbre défile à l'horizontale ; la fiche s'ouvre en bas de l'écran, à 12 px des bords, avec l'ombre de fiche réduite.
- **Légende :** « L'anneau dit le niveau » (cinq anneaux), « La couleur dit le statut », et une phrase qui dit qu'une compétence se survole ou se touche.
- **Mouvement :** à l'apparition, l'arbre pousse de gauche à droite : chaque colonne éclot (280 ms d'écart), puis ses liens apparaissent. Animations réduites : tout est posé.

## Do's and Don'ts

### Do:
- **Do** réserver le violet surligneur (#6a2ee0) aux marques, aux états actifs et aux réponses à un geste ; utiliser le trait de surligneur (#d9cdfb) pour les bandes et la lavande de marge (#f3effe) pour les lavis.
- **Do** ouvrir chaque section par l'intitulé en sommaire (titre, points de conduite qui s'effacent).
- **Do** écrire étiquettes, dates, compteurs, menu et code en JetBrains Mono de 11.5 à 12.5 px, en capitales espacées de 0.1 à 0.16em pour les étiquettes.
- **Do** donner l'ombre de fiche (8px 8px 0 #f3effe) à tout ce qui flotte, et l'ombre de fenêtre (12px 12px 0) à une fenêtre modale.
- **Do** faire répondre chaque élément interactif au survol : un trait qui se trace, une flèche qui s'envole ou un lavis qui apparaît, entre 0.2 et 0.6 s, avec les courbes du site.
- **Do** prévoir une version immobile de toute nouvelle animation pour les visiteurs qui réduisent les animations, comme le font déjà toutes celles du site.
- **Do** passer au surligneur un à trois mots clés par paragraphe, pas davantage.
- **Do** donner à chaque section un seul geste, tiré de son contenu, plutôt que le même fondu partout.
- **Do** réserver les animations décoratives répétées (logo qui s'écrit, icône qui démarre) à la première page de la visite : ce qui se voit à chaque clic doit rester immobile.

### Don't:
- **Don't** arrondir les fiches, champs, fenêtres ou panneaux du site : seuls les boutons sont des pilules (la fenêtre façon macOS de l'accueil est l'unique exception).
- **Don't** présenter les technologies en badges ou en pastilles : une ligne en mono séparée par des « / ».
- **Don't** ajouter une deuxième couleur d'accent. Le vert et le rouge ne disent que l'état d'un service, l'ambre que le filtre de nuit.
- **Don't** poser d'ombre grise floue sous une fiche ou un panneau.
- **Don't** animer un flou (`filter: blur()` dont le rayon change) : dans Chrome et Brave, chaque taille de flou traversée demande un programme graphique compilé à la première visite, et l'image gèle de 10 à 140 ms à chaque fois. Un flou fixe reste possible.
- **Don't** introduire une quatrième police, ni étendre Newsreader au-delà du paragraphe « Qui je suis ».
- **Don't** construire une mise en page qui sent la production d'IA, comme des grilles de cartes identiques avec une icône chacune : la structure vient des filets, des intitulés en sommaire et des vraies données.
