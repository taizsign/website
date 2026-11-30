# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

**Public prioritaire (confirmé) :** les recruteurs et responsables IT d'entreprises autour de Bordeaux qui cherchent un alternant en administration systèmes et réseaux pour la rentrée 2027. Ils veulent savoir vite si le candidat sait faire tourner une infrastructure réelle et s'il mérite un entretien.

*Hypothèse non confirmée :* ce public mêle des RH et des profils techniques (responsable infra, administrateur). La première lecture doit tenir pour un non technicien, la vérification en profondeur pour un technicien.

**Publics secondaires :** le jury du BTS SIO (pages Parcours et E5, documents AP1) et les visiteurs anglophones (tout le site existe sous `/en`).

## Product Purpose

Décrocher une alternance en administration systèmes et réseaux à Bordeaux pour la rentrée 2027.

Le site présente Raphaël Jacquis, étudiant en BTS SIO SLAM à Besançon et mobile à Bordeaux : ses projets, ses compétences, son parcours, son labo et sa veille. Il a réussi quand un recruteur le contacte ou l'invite en entretien. Les contacts publiés sont l'email, GitHub et Discord, définis dans `config/app.php`.

## Positioning

Quatre points, tous confirmés, qu'un autre candidat ne peut pas reprendre tels quels :

1. **Le site est la preuve.** Il est écrit à la main en PHP objet sans framework. Les contenus sont dans SQLite, avec une base par langue. Une console SQL interroge les compétences, et le serveur dessine lui-même les schémas d'architecture. Ce que le site affirme, le visiteur peut le vérifier sur place.
2. **Une vraie infra en ligne.** Le VPS de production fait tourner nginx, PHP-FPM et Let's Encrypt. La page Labo surveille des services en direct, et il y a un homelab avec NAS, OPNsense et Proxmox.
3. **Du développement vers l'administration.** Deux applications ont été livrées de bout en bout, de la base MySQL à la mise en production. Il sait construire ce qu'il fera tourner.
4. **Sécurité et OPSEC.** Côté site : CSP stricte, en-têtes de sécurité et sorties échappées. Côté personnel : une hygiène numérique travaillée, avec un PC durci sous Kicksecure, VeraCrypt et Mullvad.

## Operating Context

- **Pages :**
  - Accueil, Projets et fiche projet, Compétences (avec la console SQL), Parcours et E5, Labo, Veille.
  - Documents PDF servis par `/documents/{slug}`, plus le plan du site et les pages d'erreur.
  - Le français est à la racine, l'anglais sous `/en`.
- **Contenus :**
  - Ils s'écrivent en PHP lisible : `database/content/*.php` pour le français, `database/content/en/` pour l'anglais.
  - Ils sont reconstruits automatiquement en SQLite dès qu'un fichier change.
  - Les textes d'interface passent par le Translator (`lang/en.php`).
- **Production :**
  - raphael-jacquis.fr, sur Ubuntu 24.04 avec nginx et PHP-FPM 8.4.
  - Une tâche cron rafraîchit les flux de la Veille (IT-Connect, GitHub Blog, ZDNet).
- **Développement local :** `php -S 127.0.0.1:8765 -t public public/index.php`.
- **Écrans :** le site est consulté sur ordinateur et sur téléphone. Des captures mobiles existent dans `docs/readme/`.

## Capabilities and Constraints

**Règles non négociables (confirmées) :**

- **Bilingue.** Tout texte ajouté existe en français et en anglais. `php bin/console i18n:check` doit rester à zéro texte manquant.
- **Règles d'écriture.** Voir Brand Commitments.

**État actuel, que l'utilisateur n'a pas fixé comme règle :**

- **Aucune dépendance.** Pas de framework, pas de bibliothèque JavaScript, aucune requête vers un site tiers, polices hébergées sur le site (Mona Sans, Newsreader pour le paragraphe de présentation, JetBrains Mono, et le seul point-virgule d'Inter Tight).
- **CSP stricte.** Elle est définie dans `Response::withSecurityHeaders()`. Toute nouvelle source externe, ou tout script ou style en ligne, demande de la modifier.
- **Mouvement réduit.** Les animations respectent `prefers-reduced-motion`.
- **Transitions entre pages.** View Transitions entre documents (Chromium, Safari), avec préchargement des pages survolées (règles de spéculation, autorisées par `'inline-speculation-rules'` dans la CSP) ; ailleurs, l'effacement case par case de `wipe.js`.
- **Mesures de novembre 2026 :**
  - de 136 à 227 Ko par page, polices comprises ;
  - moins de 7 ms pour générer une page.

**Décisions ouvertes, à ne pas trancher sans l'utilisateur :**

- **Hébergeur sur les schémas.** Les schémas de topologie affichent « VPS OVH » alors que le serveur serait chez Hostinger. À confirmer.
- **Statut du BTS.** Parcours indique « depuis 2024, en cours » alors que l'épreuve E5 a eu lieu en 2026. À confirmer.
- **Sections masquées du Labo.** Le homelab et les sondes ping sont désactivés dans `config/app.php` (`lab`).

## Brand Commitments

- **Nom et titre.** Raphaël Jacquis, « Futur administrateur systèmes, réseaux & BDD ».
- **Voix.** Première personne, directe et concrète, en français d'abord. Exemple tiré de l'accueil : « J'ai appris à construire des applications et m'oriente maintenant vers ce qui les fait tourner. »
- **Ponctuation (confirmé).** Jamais de « — », « – », « -- » ni « · » dans les textes. Quelques « : » restent acceptables.
- **Mise en page (confirmé).** Pas de mise en page qui ressemble à une production d'IA.
- **Formulation (confirmé).** Ne jamais écrire « disponible pour un stage ». Il cherche une alternance.

## Evidence on Hand

- **Projets.** MediaTekDocuments, Mediatek86 et ce Portfolio, dans `database/content/projects.php`. Chacun a des extraits de code et un schéma de topologie.
- **Services en ligne surveillés.** La liste est dans `config/app.php` (`uptime`) :
  - mediatek.raphael-jacquis.fr ;
  - docs.mediatek.raphael-jacquis.fr ;
  - setup.raphael-jacquis.fr.
- **Contenus.** Compétences, parcours, BTS, labo et veille, dans `database/content/`.
- **Documents AP1.** Dans `storage/documents/` : cahier des charges, contrat de développement, fiche missions, plan de tests, PV de recette, synthèse.
- **Éléments graphiques existants.** Ils sont dans `public/assets/img/` (logos, drapeaux, E5, image de partage) et dans `docs/readme/` (captures du README) :
  - le papillon posé sur le « l » du nom ;
  - le point-virgule après « Jacquis » ;
  - la main de La Création d'Adam (domaine public) dans l'accueil ;
  - le soulignement et la flèche dessinés à la main.
- **Absences à ne jamais combler par de l'invention :**
  - pas de CV en ligne ;
  - pas de profil LinkedIn ;
  - pas de témoignage ni de recommandation ;
  - aucune expérience en entreprise en administration systèmes présentée sur le site.

## Product Principles

1. **Montrer plutôt qu'affirmer.** Chaque compétence revendiquée renvoie à quelque chose que le visiteur peut vérifier : code, requête, service en ligne, schéma.
2. **Le recruteur d'abord.** Une page dit vite l'essentiel (alternance en administration systèmes et réseaux, Bordeaux, rentrée 2027) avant d'entrer dans le détail technique.
3. **La profondeur reste accessible.** Un technicien qui creuse doit pouvoir aller jusqu'au code et à l'infrastructure.
4. **Rien d'inventé, rien d'inachevé en vitrine.** Une section qui n'est pas prête reste masquée plutôt que montrée avec un bandeau « en travaux ».
5. **Deux langues de même qualité.** La version anglaise n'est jamais une traduction au rabais.
