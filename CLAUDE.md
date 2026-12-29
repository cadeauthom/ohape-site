# Site OHAPE — nouveau site Drupal (remplacement du WordPress)

Contexte pour reprendre le projet (Claude Code / VS Code). Partothèque construite (`partitions/`, en test local) ;
site public pas encore commencé (`new/`). Déploiement de la partothèque : `partitions/README.md`.
Site actuel à remplacer : https://www.ohape.fr (WordPress, jugé trop chargé).
OHAPE = orchestre d'harmonie amateur (~65 musiciens). Thomas = admin/développeur.
Choix technique : **Drupal** (Django envisagé puis abandonné).
Procédures OVHcloud (mise en place, tests, mises à jour, bascule) : voir `OVH.md`.

Deux usages, **deux points d'entrée séparés** :
1. le **site public** de l'orchestre : développé et testé sur `new.ohape.fr`, puis basculé sur `www.ohape.fr` ;
2. la **partothèque** : mise à disposition des partitions aux musiciens sur `partitions.ohape.fr`.

---

## 1. Décisions prises

### Hébergement
- Offre actuelle : **hébergement Web Cloud mutualisé OVH** (LAMP : Apache, MySQL/MariaDB, PHP).
  Modules proposés : Joomla, Drupal, PrestaShop, WordPress.
- **Choix : Drupal sur ce mutualisé** (pas de VPS, pas de frais supplémentaires, serveur maintenu par OVH,
  reprenable par un autre bénévole). Django a été envisagé puis écarté (nécessitait un VPS).
- Drupal 11 (PHP 8.3+, disponible chez OVH). Vérifier dans l'espace client :
  nombre de **bases de données** et de **multisites** inclus dans l'offre, accès **SSH** (selon l'offre).
- Ne pas résilier / casser ce qui dépend déjà du mutualisé (emails du domaine, DNS).

### Deux installations Drupal séparées
- `www.ohape.fr` → Drupal « public ». Seuls les éditeurs/admin y ont un compte.
- `partitions.ohape.fr` → Drupal « partothèque » (multisite OVH : sous-domaine → dossier dédié).
  Comptes musiciens uniquement ici.
- Pourquoi séparer : une faille ou une erreur de config sur le site public n'expose pas les PDF ;
  le site public n'a pas de comptes musiciens ; chacun évolue à son rythme.
- Coût : deux Drupal à mettre à jour. Si l'offre n'a qu'une base de données : une seule base
  avec préfixes de tables différents (supporté par Drupal).
- **Aucun lien vers la partothèque depuis le site public.** L'adresse circule uniquement
  entre adhérents (mail, messagerie).
  - Ce n'est PAS une protection : la protection reste l'authentification obligatoire.
  - `robots.txt` : `Disallow: /` ; balise/entête `noindex` ; pas de sitemap ; pas de lien sortant.

### Rôles et comptes (partothèque)
- **Comptes individuels** (obligatoire : couper un accès individuellement).
- Inscription libre désactivée (« administrateurs uniquement ») ; comptes créés par l'admin.
- Rôles Drupal :
  - `Anonyme` : rien (site entièrement fermé, redirection vers la page de connexion).
  - `Musicien` : lecture de toutes les partitions (pas de restriction par pupitre, tout le monde voit tout).
  - `Archiviste` : création/modif des œuvres, partitions, termes Concert.
  - `Administrateur` (Thomas) : tout, gestion des comptes.
- Couper un accès = bloquer le compte (statut « bloqué », effet immédiat).
- Page Musiciens : cases à cocher + action sur plusieurs comptes (envoyer le lien de connexion, bloquer, débloquer, supprimer),
  toujours après une page de confirmation (`ComptesActionForm`). Pas d'email au déblocage (`notify.status_activated` désactivé).
  Départ d'un musicien → blocage puis suppression (ex. fin de saison).
- Création en lot (`/gestion/musiciens/importer`) : coller « prénom nom email », identifiant automatique
  (prénom, sinon prénom + 1 lettre du nom, puis 2 lettres, puis le nom entier). Liens de connexion renvoyables aux comptes jamais connectés.
- **Pupitre par défaut** (`field_pupitre`, facultatif) : rempli par le musicien dans son compte (page ouverte par le premier lien),
  il présélectionne le filtre Pupitre de la liste des partitions.
- **Mot de passe** (`MotDePasse.php`, imposé par le serveur) : 8 caractères minimum avec minuscule, majuscule et chiffre, ni prénom, nom, identifiant ou « ohape »,
  ni mot trop courant. Drupal bloque déjà les essais (5 erreurs par compte en 6 h).
- Données par compte : prénom, nom, pupitre, identifiant, email (reset mot de passe), mot de passe haché.
- Drupal garde aussi la date de **dernière visite** (`access`) : mentionnée dans la note RGPD.
- **Date de dernière connexion CONSERVÉE** (choix explicite, Drupal la stocke par défaut) :
  vérifier que les comptes sont utilisés, purger les inactifs. À mentionner dans la note RGPD.
- Emails envoyés par Drupal depuis `contact@ohape.fr` ; contact affiché aux musiciens : `ohape91@gmail.com`.

### RGPD — ne pas tracer l'usage
- **Aucun suivi des téléchargements par personne** : seulement un nombre total par partition (table `partotheque_telechargements`,
  ni compte ni date ; visible des archivistes et de l'admin). Pas de module Statistics, pas d'analytics, pas de tracker.
- **Désinstaller `dblog`** (journal en base qui enregistre notamment les ouvertures de session)
  ou le limiter fortement ; pas de syslog applicatif.
- Désactiver l'affichage des statistiques web OVH pour le sous-domaine partitions si possible.
  L'hébergeur conserve ses propres journaux techniques (obligation légale) : hors de notre contrôle,
  à mentionner dans la note d'information.
- **Aucune ressource externe** (pas de Google Fonts, pas de CDN) : tout servi localement.
- Seul cookie : session (strictement nécessaire → pas de bandeau).
- Côté association : ligne au registre des traitements (« accès des membres aux partitions »,
  base légale = adhésion, durée = durée d'adhésion) + note d'information sur la page de connexion
  (données, finalité, date de dernière connexion, durée, contact).
- Droit à l'image : **déjà signé hors du site** par chaque musicien. Rien à afficher, juste une phrase
  dans la politique de confidentialité du site public (photos publiées avec accord, contact pour retrait).

---

## 2. Partothèque (Drupal `partitions.ohape.fr`)

### Modèle
- Vocabulaire de taxonomie **Pupitre** (liste fermée, pondérée pour l'ordre) :
  Flûtes, Hautbois, Basson, Clarinettes (toutes), Saxophones (tous), Trompettes, Cors, Trombones,
  Basses/Euphoniums (tuba, basse, contrebasse, euphonium, saxhorn, baryton), Percussions, Piano, **Conducteur**, **Autre**.
  (Conducteur séparé de Autre : c'est la partie la plus cherchée.)
- Vocabulaire **Concert** : nom + date (vide = **permanent**, ex. « Cérémonies ») + **activé** (`field_actif`) ; programme coché dans le formulaire du concert
  (enregistré dans `field_concerts` de l'œuvre). **Les musiciens ne voient que les œuvres d'un concert activé ou marquées visibles** (`field_visible`, « Visible sans concert »),
  PDF compris ; l'archiviste et l'admin voient tout.
- Type de contenu **Œuvre** : titre,
  **Concerts** (référence multiple vers termes Concert).
  Une œuvre rejouée à un autre concert : on ajoute le concert à l'œuvre, toutes ses parties suivent.
- Type de média **Partition** (Media core, source Document/fichier) :
  fichier PDF en **schéma privé**, nom = nom du fichier,
  **Œuvre** (référence), **Pupitres** (référence multiple : « Flûte + Hautbois » → Flûtes + Hautbois).

### Fichiers privés (point critique)
- `settings.php` : `$settings['file_private_path']` vers un dossier **hors de la racine web**
  (`partitions/private/`, à côté de `web/`, voir §5).
- Champ fichier de Partition en `private://`. Drupal sert le fichier après contrôle d'accès ;
  aucune URL directe exploitable.
- Vérifier après mise en place : un PDF n'est pas téléchargeable en navigation privée.

### Vue musicien (Views)
- Une page (page d'accueil de la partothèque) listant les médias Partition.
- **Page Concerts et œuvres** (`/concerts`, pour tous) : nom, date et programme de chaque concert, à venir puis passés ; les musiciens ne voient
  que les concerts activés ; l'archiviste a en plus l'état, « Modifier », les **œuvres sans concert** et le tableau de toutes les œuvres, triable par titre (il n'y a plus de page Œuvres séparée) ; ce tableau modifie plusieurs œuvres à la fois (ajouter à / retirer d'un concert, rendre visible, cacher) et les musiciens ont une section « Autres œuvres disponibles ».
- Filtres exposés : **Concert** (via la relation Partition → Œuvre → Concerts ; défaut : prochain concert,
  option « tous ») et **Pupitre** (défaut : tous, inclut Autre et Conducteur).
- Un seul tableau (une colonne déjà choisie dans un filtre n'est pas répétée) : titre, pupitre, **nom du fichier tel quel** (aucun libellé interprété) ; tri par titre puis pupitre.
- Œuvre choisie, ou au programme du concert choisi, sans partition pour ce choix : ligne grisée « Rien pour ce pupitre » / « Aucune partition ».
- **Vue musicien** (lien du bandeau, archiviste et admin) : le site tel que le voit un musicien, choix gardé dans la session (contexte de cache `partotheque_vue`).
- Téléchargement en zip de la sélection ou de toute la liste (200 partitions / 300 Mo max) ; compte +1 pour chaque partition du zip.
  Zip fabriqué dans `private/tmp/`, effacé à la fin de la requête ; le cron efface ceux de plus d'une heure.
- **Liens de partage** (`/gestion/partage`, permission « Créer des liens de partage » : Administrateur, Archiviste) : depuis la liste,
  « Créer un lien de partage » fabrique le zip une fois (`private/partage/`), lien `/partage/{jeton}` ouvert **sans compte**, durée
  (1-90 jours) et nombre de téléchargements limités ; compte +1 par partition à chaque téléchargement ; liens expirés ou épuisés
  effacés par le cron avec leur zip, suppression manuelle possible. Table `partotheque_partages` (ni personne ni date de téléchargement).

### Saisie archiviste
- Créer l'œuvre (et le terme Concert si nouveau), cocher les concerts.
- **Envoi des PDF** (`/gestion/envoyer`, module `partotheque`, sans module contrib, sans limite de nombre, un fichier par requête ; « À valider » les affiche par pages de 50) : chaque fichier devient une
  Partition **non publiée**, invisible pour les musiciens. Titre, partie et pupitre sont lus dans le nom du fichier.
- **À valider** (`/gestion/valider`) : tableau prérempli (titre, pupitre ; pas de concert à cette étape), modifiable et validable par ligne ou
  par lot. Valider publie et crée l'œuvre si besoin ; elle devient visible une fois au programme d'un concert activé.
  Le lien nom de fichier → œuvre est gardé dans l'œuvre (`field_noms_fichiers`) et réutilisé aux envois suivants.
- **PDF du dossier absents de la base** (`/gestion/dossier`, lien dans « À valider » ; le dossier n'est lu qu'à ce moment) : à ajouter ou supprimer ; permet de déposer
  un gros lot par FileZilla dans `private/partitions/`.
- **Modifier la sélection** (`/gestion/partitions/modifier`) : change l'œuvre et/ou les pupitres des partitions cochées ;
  mêmes règles que « À valider » (œuvre existante ou nouveau titre, `Titres::rattacher`).
- **Suppressions** : supprimer une partition (lien par ligne ou sélection, dans la liste) supprime son PDF ;
  une œuvre qui perd sa dernière partition est supprimée ; supprimer une œuvre supprime ses partitions (la confirmation
  annonce le nombre de PDF) ; supprimer un compte ne supprime jamais de partitions ; supprimer un concert propose de supprimer
  son programme et les PDF (sauf les œuvres jouées à un autre concert).
- **Module custom léger** (`partotheque`) : au `presave` d'un média Partition, si Pupitres est vide,
  le déduire du nom de fichier via une table d'alias
  (« clar », « cl. », « clarinette » → Clarinettes ; « tuba », « euph », « saxhorn » → Basses/Euphoniums ;
  « cond », « conducteur », « score » → Conducteur…). Harpe, violoncelle, guitare… → **Autre**.
  **Favicon** facultatif (réglage `favicon`). **Pupitres : fichier choisi à l'installation** (réglage `pupitres` de `settings.local.php`) parmi
  `partotheque/pupitres/harmonie.yml` (défaut, OHAPE), `orchestre-symphonique.yml`, `brass-band.yml`, ou un fichier propre.
  Le code ne connaît que des **instruments** (`PupitreGuesser::INSTRUMENTS`, clés anglaises : flute, cornet, viola…) ; chaque
  pupitre du fichier a une clé fixe (`field_cle`), un `nom` affiché, ses `instruments` et des `ajouts`. Seul `other` est
  obligatoire (dernier). Un instrument rangé nulle part est repéré (titre bien coupé) mais laisse le pupitre à choisir.
  Le site aligne les termes Pupitre dessus à chaque vidage des caches et après chaque import de config (`PupitresFichier`,
  carte instrument → pupitre gardée dans l'état `partotheque.carte`) ; un fichier en erreur ne change rien ; un pupitre
  retiré n'est supprimé que s'il est inutilisé. Sur `/gestion/instruments`, l'admin peut ajouter d'autres noms
  d'instruments à un pupitre (`field_alias_site`, en base, jamais touché par l'alignement). Vérifier les fichiers avec
  `tests/pupitres.php` (et la lecture des noms avec `tests/guesser.php`) avant chaque déploiement.
  Une abréviation d'une ou deux lettres collée à l'instrument sans « + », « & », « / » ou « et » est une indication de la
  partie, pas un 2e instrument (« 0343-Bass Flut-cb-1-Arpege » → Flûtes, titre « Arpege »).
  Non reconnu → **vide** : la partition reste (ou revient) dans « À valider » tant qu'elle n'a pas de pupitre. Le pupitre est
  obligatoire pour valider et dans « Modifier ».

### Modules (partothèque)
- Core : Media, Views, Taxonomy, File (privé), Field.
- Contrib : aucun pour l'instant ; éventuellement « require login » si le verrouillage anonyme par permissions
  ne suffit pas.
- `update` (core) : alerte de sécurité par email à `ohape91@gmail.com` ; envoie à drupal.org la version et les modules, rien sur les personnes.
- Désinstallés : dblog, statistics, history (suivi de lecture des contenus), search si inutile.
- Administration : barre **Navigation** et thème **Default Admin** (remplacent Toolbar et Claro, obsolètes en 11.5) ;
  `enable_html5_validation = FALSE` (futur défaut de Drupal 12) ; `settings.php`/`settings.local.php` en 444, `web/sites/default` en 555.

---

## 3. Site public (Drupal `www.ohape.fr`)

Objectif : beaucoup plus sobre que le WordPress actuel (flux d'articles paginé sur ~14 pages,
vignettes répétées, navigation dupliquée).

### Arborescence
- **Accueil** : grande photo de l'orchestre (hero), **prochain concert** mis en avant
  (affiche, date, lieu, bouton infos/billetterie), 2-3 dates suivantes, appel « Nous rejoindre ».
  Pas de flux d'actualités paginé.
- **Concerts & événements** : à venir en haut ; passés archivés par saison.
  Fiche : date, heure, lieu (lien carte), programme (texte), tarif / billetterie, affiche, photos après coup.
- **L'orchestre** : à propos ; le chef ; les musiciens avec **plan interactif de l'orchestre**
  (photo ou plan de scène avec zones SVG cliquables par pupitre → description + statut de recrutement ;
  liste en repli sur mobile / accessibilité).
- **Nous rejoindre** : répétitions (où/quand), niveau attendu, **pupitres recherchés**, contact.
- **Nous soutenir** : dons (HelloAsso ou équivalent), sponsors, partenaires.
- **Contact** : formulaire + email + Facebook.
- **Newsletter** : gérée **en dehors du site** (probablement Mailchimp : DKIM `mcsv.net` dans la zone DNS) ; le site ne fait que l'inscription
  (lien vers la page d'inscription de l'outil, ou formulaire qui poste directement vers l'outil).
  Ne rien stocker côté Drupal, ne pas intégrer le script JS de l'outil (traceurs).
- **Pied de page** : réseaux (Facebook, Dailymotion), **mentions légales** (obligatoires, absentes du site
  actuel : éditeur = l'association, hébergeur = OVH), politique de confidentialité.
- **Pas de lien vers la partothèque.**

### Modèle
- Type de contenu **Concert/Événement** : titre, date+heure, lieu, type (concert / autre événement),
  programme (texte), tarif, lien billetterie, affiche, galerie.
- Pages de base : À propos, Chef, Nous rejoindre, Nous soutenir, Mentions légales, Confidentialité.
- Vocabulaire **Pupitre** (propre au site public) : description publique, booléen `recrute`,
  coordonnées de zone pour le plan interactif.
- Plan interactif : bloc custom (Twig + SVG) alimenté par le vocabulaire Pupitre.

### Modules (site public)
- Core : Contact (formulaire de contact, envoi mail ; **ne pas** stocker les messages), Views, Media, Olivero
  ou thème custom léger (starterkit).
- Contrib : Pathauto (URL propres), **Redirect** (301 depuis les anciennes URL WordPress),
  Metatag (Open Graph pour les partages Facebook + schema.org `Event`), Honeypot (anti-spam sans reCAPTCHA).
- Optionnel : export `.ics` des concerts.

### Front
- Thème léger, polices auto-hébergées, images optimisées (WebP, styles d'image responsive, lazy loading).
- Accessibilité : textes alternatifs, contrastes, navigation clavier sur le plan interactif.

---

## 4. Domaines, phase de test et migration

### Domaines
- `new.ohape.fr` : nouveau site public **en test** (multisite OVH → `new/web`),
  sans toucher au WordPress de `www.ohape.fr`.
- `partitions.ohape.fr` : partothèque (multisite OVH → `partitions/web`).
- `www.ohape.fr` / `ohape.fr` : WordPress actuel, jusqu'à la bascule.

### Pendant la phase de test (`new.ohape.fr`)
- Protéger l'accès : authentification HTTP basique (`.htaccess`) + `noindex` / `robots.txt Disallow: /`,
  pour que Google n'indexe pas un doublon du site.
- Activer le SSL (Let's Encrypt) sur le multisite dans l'espace client OVH.
- `settings.php` : `trusted_host_patterns` incluant `new.ohape.fr` (et plus tard `www.ohape.fr`, `ohape.fr`).
- Préparer la table des **redirections 301** (anciennes URL WordPress → nouvelles) avec le module Redirect.

### Bascule (migration) — simple et réversible
1. Sauvegarde complète du WordPress (fichiers + base). **Ne rien supprimer.**
2. Dans l'espace client OVH > Multisite : changer le **dossier racine** de `www.ohape.fr` et `ohape.fr`
   pour pointer sur le dossier du nouveau Drupal. Pas de changement DNS → les **emails (MX) ne sont pas touchés**.
3. Ajouter `www.ohape.fr` / `ohape.fr` à `trusted_host_patterns`, vérifier le SSL.
4. **Retirer** l'auth basique, le `noindex` et le `Disallow` (piège classique : site invisible sur Google).
5. Vérifier liens absolus contenant `new.ohape.fr` dans les contenus, tester les redirections 301.
6. `new.ohape.fr` : redirection 301 vers `www.ohape.fr` (ou suppression du multisite).
- **Retour arrière** : remettre l'ancien dossier racine dans le multisite (quelques minutes).
- Garder le WordPress (dossier + base) quelques mois avant de le supprimer.

## 5. Organisation du dépôt et déploiement

### Arborescence locale (`~/git/perso/ohape`)
```
ohape/
├── CLAUDE.md
├── new/          # projet Composer Drupal du site public  → multisite new.ohape.fr (puis www)
│   ├── composer.json
│   ├── config/sync/      # config exportée, versionnée
│   ├── web/              # RACINE WEB : c'est ce dossier que le multisite OVH doit cibler
│   │   └── modules/custom/, themes/custom/
│   └── vendor/           # généré par composer, non versionné
└── partitions/   # projet Composer Drupal de la partothèque → multisite partitions.ohape.fr
    ├── composer.json
    ├── config/sync/
    ├── private/          # fichiers privés (PDF) — HORS de web/, jamais dans git
    ├── web/              # racine web du multisite
    │   └── modules/custom/partotheque/
    └── vendor/
```
- Dans l'espace client OVH, le dossier racine de chaque multisite pointe sur `…/web` (pas sur la racine du projet),
  pour que `vendor/`, `config/` et `private/` ne soient pas accessibles depuis le web.
- `$settings['file_private_path']` (partitions) → chemin absolu du dossier `private/` sur l'hébergement.

### Git
- Versionné : `composer.json`, `composer.lock`, `config/sync`, modules et thèmes custom, `web/sites/default/settings.php`
  **sans secrets** (identifiants BDD, hash salt dans `settings.local.php` ignoré par git).
- Ignoré : `vendor/`, `web/core/`, `web/modules/contrib/`, `web/themes/contrib/`, `web/sites/*/files/`,
  `private/`, `settings.local.php`.

### Développement local
- **DDEV** (Docker) : un projet DDEV par dossier (`new/`, `partitions/`).
- `partitions/.ddev/homeadditions/.drush/drush.yml` : drush accepte le certificat auto-signé de la base DDEV
  (client MariaDB 11.8 du conteneur web) ; sans lui `drush sql:*` et `site:install` échouent.
- Projet DDEV `partotheque` (http://partotheque.ddev.site:30000). Emails locaux : jamais envoyés, interceptés par
  **Mailpit** (`ddev mailpit`, http://partotheque.ddev.site:8025), toutes adresses acceptées.
- Messages de commit : une ligne, en français, sans `Co-Authored-By`.

### Déploiement (synchronisation FileZilla)
- Thomas synchronise `new/` et `partitions/` vers l'hébergement avec **FileZilla**.
- Avant envoi : `composer install --no-dev` en local (vendor et contrib doivent être envoyés, le mutualisé
  ne lance pas forcément composer).
- **Ne jamais écraser** sur le serveur : `settings.local.php` de prod, `web/sites/default/files/`, `private/`
  (exclure ces chemins de la synchro / ne pas les envoyer depuis le local).
- Après envoi : mises à jour de base + import de config (`drush deploy` si SSH, sinon `/update.php`
  puis import de config par l'interface « Configuration > Développement > Synchronisation »).
- Sauvegardes : base(s) + dossier `private/` (sauvegardes OVH + copie régulière ailleurs, ex. Raspberry Pi 4).

## 6. Prochaines étapes
1. ✅ Offre vérifiée (Perso, PHP 8.5, pas de SSH, 3/5 bases), multisites créés (SSL).
2. ✅ Partothèque construite (modèle, envoi, À valider, comptes, zip, thème, pupitres choisis à l'installation).
3. Partothèque : corriger les points de la revue de sécurité, tests en local sur une copie de la base,
   puis première mise en ligne (`partitions/README.md`, `OVH.md` §1.9).
4. Site public : contenus, plan interactif, contact, mentions légales.
5. Import des anciens concerts WordPress + redirections 301, puis bascule de `www` (voir §4).
