# Sites Drupal d'un orchestre — site public et partothèque

Contexte pour reprendre le projet (Claude Code / VS Code). Partothèque construite (`partitions/`, en test local) ;
site public pas encore commencé (`new/`). Déploiement de la partothèque : `partitions/INSTALL.md`.
Le site public remplace un ancien site (WordPress, jugé trop chargé). L'orchestre : harmonie amateur, quelques dizaines de musiciens.
Les fichiers commités sont **neutres** (`exemple.fr`, « l'orchestre ») : les informations propres à l'orchestre
(adresses réelles, comptes, relevé OVH, avancement) sont dans `CLAUDE.local.md`, ignoré par git. Ne jamais les commiter.
Choix technique : **Drupal** (Django envisagé puis abandonné).
Procédures OVHcloud (mise en place, tests, mises à jour, bascule) : voir `OVH.md`.

Deux usages, **deux points d'entrée séparés** :
1. le **site public** de l'orchestre : développé et testé sur `new.exemple.fr`, puis basculé sur `www.exemple.fr` ;
2. la **partothèque** : mise à disposition des partitions aux musiciens sur `partitions.exemple.fr`.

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
- `www.exemple.fr` → Drupal « public ». Seuls les éditeurs/admin y ont un compte.
- `partitions.exemple.fr` → Drupal « partothèque » (multisite OVH : sous-domaine → dossier dédié).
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
  - `Administrateur` : tout, gestion des comptes.
  - Un seul de ces trois rôles par compte (boutons radio, `FormHooks::singleRole`) ; plus le rôle complémentaire `sharer`
    (permission « Créer des liens de partage », `share sheets`), ajouté à un musicien par la case « Peut créer des liens de partage » du compte.
- Couper un accès = bloquer le compte (statut « bloqué », effet immédiat).
- Page Musiciens : cases à cocher + une ligne de boutons (envoyer le lien de connexion, bloquer, débloquer, supprimer),
  toujours après une page de confirmation (`AccountsActionForm`). Pas d'email au déblocage (`notify.status_activated` désactivé).
  Départ d'un musicien → blocage puis suppression (ex. fin de saison).
  Filtres dans le navigateur (`accounts.js`, gardés pour l'onglet) : rôle, pupitre, connexion (déjà / jamais), recherche sur prénom, nom,
  identifiant et email à la fois (tous les mots, sans accents) ; « Tout cocher » ne coche que les lignes affichées. Pas de pagination (liste entière).
- Création en lot (`/manage/musicians/import`) : coller « prénom nom email » ou envoyer un fichier (.xlsx, .ods : première feuille ; CSV, texte ;
  tout autre fichier refusé à la lecture), identifiant automatique
  (prénom, sinon prénom + 1 lettre du nom, puis 2 lettres, puis le nom entier). Liens de connexion renvoyables aux comptes jamais connectés.
- **Pupitre par défaut** (`field_section`, facultatif) : rempli par le musicien dans son compte (page ouverte par le premier lien),
  il présélectionne le filtre Pupitre de la liste des partitions.
- **Mot de passe** (`PasswordRules.php`, imposé par le serveur) : 8 caractères minimum avec minuscule, majuscule et chiffre, ni prénom, nom, identifiant ou nom de l'orchestre (en entier et chaque mot de 3 lettres ou plus),
  ni mot trop courant. Drupal bloque déjà les essais (5 erreurs par compte en 6 h).
- **Administrateurs : connexion par lien seulement** (réglage `admin_link_only`, conseillé) : le formulaire refuse leur mot de passe
  sans le vérifier (`LoginHooks::linkOnly`, même message qu'il soit juste ou faux) et renvoie vers `/password` ; secours si les emails ne partent plus : réglage à `FALSE` via `deploy-ftp.sh settings`.
- Données par compte : prénom, nom, pupitre, identifiant, email (reset mot de passe), mot de passe haché.
- Pages du compte hors de `/user` (`RouteSubscriber`) : `/login`, `/password`, `/logout`, `/reset/…`, `/account`.
- Page « Mon compte » (`FormHooks::userForm`) : identifiant (une seule fois, titre de page « Mon compte »), cadre « Email et mot de passe »
  (mot de passe actuel, email, nouveau mot de passe), rôle (liste déroulante), puis prénom, nom, pupitre, thème (liste déroulante, gardé dans le navigateur).
- Onglets de gestion, des noms courts : Partitions · Programmes · Import · Musiciens · Partages · Pupitres · Sauvegarde (`/sheets`, `/programs`, `/manage/import`, `/manage/musicians`, `/manage/shares`, `/manage/sections`, `/manage/backup`).
- Drupal garde aussi la date de **dernière visite** (`access`) : mentionnée dans la note RGPD.
- **Date du dernier lien de connexion envoyé** (création, renvoi, `/password` ; `AccountHooks::mailAlter`, `user.data` `partotheque`/`link_sent`,
  effacée avec le compte) : page Musiciens, « Jamais (lien envoyé le …) » pour un compte jamais connecté ; mentionnée dans la note RGPD.
- **Date de dernière connexion CONSERVÉE** (choix explicite, Drupal la stocke par défaut) :
  vérifier que les comptes sont utilisés, purger les inactifs. À mentionner dans la note RGPD.
- Emails envoyés par Drupal depuis l'adresse d'envoi (`system.site.mail`) ; contact affiché aux musiciens : réglage `contact` (`settings.local.php`).

### RGPD — ne pas tracer l'usage
- **Aucun suivi des téléchargements par personne** : seulement un nombre total par partition (table `partotheque_downloads`,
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

## 2. Partothèque (Drupal `partitions.exemple.fr`)

### Modèle
- Vocabulaire de taxonomie **Pupitre** (liste fermée, pondérée pour l'ordre) :
  Flûtes, Hautbois, Basson, Clarinettes (toutes), Saxophones (tous), Trompettes, Cors, Trombones,
  Basses/Euphoniums (tuba, basse, contrebasse, euphonium, saxhorn, baryton), Percussions, Piano, **Conducteur**, **Autre**.
  (Conducteur séparé de Autre : c'est la partie la plus cherchée.)
- Vocabulaire **Concert** : nom + date (vide = **permanent**, ex. « Cérémonies ») + **activé** (`field_active`) ; programme coché dans le formulaire du concert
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
- **Page Programmes** (`/programs`, pour tous) : nom, date et programme de chaque concert, à venir puis passés ; les musiciens ne voient
  que les concerts activés ; l'archiviste a en plus l'état, « Modifier », les **œuvres sans concert** et le tableau de toutes les œuvres, triable par titre (il n'y a plus de page Œuvres séparée) ; ce tableau modifie plusieurs œuvres à la fois (ajouter à / retirer d'un concert, rendre visible, cacher) et les musiciens ont une section « Autres œuvres disponibles ».
- Filtres exposés : **Concert** (via la relation Partition → Œuvre → Concerts ; défaut : prochain concert,
  option « tous ») et **Pupitre** (défaut : tous, inclut Autre et Conducteur).
- Un seul tableau (une colonne déjà choisie dans un filtre n'est pas répétée) : titre, pupitre, **nom du fichier tel quel** (aucun libellé interprété) ; tri par titre puis pupitre.
- **Tableaux triables** en cliquant l'en-tête (`sort.js`, dans le navigateur, à égalité l'ordre précédent est gardé ; `Sortable` pour les vues) :
  Partitions (titre, pupitre, téléchargements), Musiciens (prénom, nom, pupitre, rôle, accès, dernière connexion), Partages (pour qui, taille,
  dates, téléchargements), Pupitres (pupitre, partitions), œuvres de Programmes. Un pupitre se trie dans l'ordre de la partition (poids).
- Œuvre choisie, ou au programme du concert choisi, sans partition pour ce choix : ligne grisée « Rien pour ce pupitre » / « Aucune partition ».
- **Vue musicien** (archiviste et admin) : **par défaut**, sur les pages de consultation (`ViewMode::BROWSING` : liste, Programmes, zip), ils voient
  le site comme un musicien ; « Passer en édition » (bandeau) montre tout, choix gardé dans la session jusqu'à la déconnexion
  (contexte de cache `partotheque_view_mode`). Les pages de gestion sont toujours en édition.
- Téléchargement en zip de la sélection ou de toute la liste (200 partitions / 300 Mo max) ; compte +1 pour chaque partition du zip.
  Zip à plat (pas de dossier par œuvre) : nom du fichier tel quel, précédé de « Titre - » s'il ne contient pas le titre ; doublons « (2) ».
  Zip fabriqué dans `private/tmp/`, effacé à la fin de la requête ; le cron efface ceux de plus d'une heure.
- **Liens de partage** (`/manage/shares`, permission « Créer des liens de partage » : Administrateur, Archiviste, rôle `sharer`) : depuis la liste,
  « Créer un lien de partage » fabrique le zip une fois (`private/shares/`, 1 Go en tout par défaut, réglage `share_space_gb` en Go), lien `/share/{token}` ouvert **sans compte**, durée
  (8 jours par défaut, 15 au plus, jusqu'à minuit du dernier jour ; « Prolonger » repart d'aujourd'hui) et nombre de téléchargements (2 par défaut ; « Autoriser » en redonne à partir de ceux déjà faits) limités ; actions par lot dans une barre collée en haut ; compte +1 par partition à chaque téléchargement ; liens expirés ou épuisés
  effacés par le cron avec leur zip, ainsi que ceux qui contiennent une partition supprimée ; suppression manuelle possible. Liste : taille, noms des PDF (sans lien), bouton « Copier » du lien.
  Table `partotheque_shares` (ni personne ni date de téléchargement). Note RGPD sur la page du lien.

### Saisie archiviste
- Créer l'œuvre (et le terme Concert si nouveau), cocher les concerts.
- **Envoi des PDF** (en haut de « Import » ; `/manage/upload` y redirige ; module `partotheque`, sans module contrib, sans limite de nombre, un fichier par requête ; tableau par pages de 50 (navigation « ‹ 1 2 … 8 › » centrée avant et après le tableau, « 51–100 / 101 » à gauche) lignes navigables, sans couper une œuvre sauf si elle dépasse 50) : chaque fichier devient une
  Partition **non publiée**, invisible pour les musiciens. Titre, partie et pupitre sont lus dans le nom du fichier.
- **Import** (`/manage/import`, onglet avec une pastille : nombre de partitions à valider) : tableau prérempli (titre, pupitre ; pas de concert à cette étape), modifiable et validable par ligne ou
  par lot. Un nouveau titre très proche d'une œuvre ou d'un autre nouveau titre (`SectionGuesser::similar` : sans numéros ni articles,
  l'un contenant l'autre, ou une ou deux lettres d'écart) affiche « Même œuvre que … ? », « Rattacher à … » et l'inverse « Garder … » (renomme l'œuvre existante, ou range l'autre groupe sous ce titre). Valider publie et crée l'œuvre si besoin ; elle devient visible une fois au programme d'un concert activé.
  Le lien nom de fichier → œuvre est gardé dans l'œuvre (`field_file_names`) et réutilisé aux envois suivants.
- **PDF du dossier absents de la base** (`/manage/folder`, lien dans « Import » ; le dossier n'est lu qu'à ce moment) : à ajouter ou supprimer ; permet de déposer
  un gros lot par FTP dans `private/sheets/`, sous-dossiers compris (laissés en place ; la page n'affiche que le nom du fichier, « Import » montre le
  dossier en gris). Nom de fichier sans titre (ou réduit à un numéro) : titre pris dans le dossier le plus proche qui en contient un, pupitre dans un
  dossier si le nom n'en a pas (`Drafts::fromFolders`, dossiers génériques « PDF », « Parties séparées »… ignorés).
  Doublon refusé = même nom et même taille, puis même empreinte SHA-256 (`Drafts::exists`).
- **Modifier la sélection** (`/manage/sheets/edit`) : change l'œuvre et/ou les pupitres des partitions cochées ;
  mêmes règles que « Import » (œuvre existante ou nouveau titre, `Titles::attach`).
- **Suppressions** : supprimer une partition (lien par ligne ou sélection, dans la liste) supprime son PDF ;
  une œuvre qui perd sa dernière partition est supprimée ; supprimer une œuvre supprime ses partitions (la confirmation
  annonce le nombre de PDF) ; supprimer un compte ne supprime jamais de partitions ; supprimer un concert propose de supprimer
  son programme et les PDF (sauf les œuvres jouées à un autre concert).
- **Module custom léger** (`partotheque`) : au `presave` d'un média Partition, si Pupitres est vide,
  le déduire du nom de fichier via une table d'alias
  (« clar », « cl. », « clarinette » → Clarinettes ; « tuba », « euph », « saxhorn » → Basses/Euphoniums ;
  « cond », « conducteur », « score » → Conducteur…). Harpe, violoncelle, guitare… → **Autre**.
  **Favicon** facultatif (réglage `favicon`). **Pupitres : fichier choisi à l'installation** (réglage `sections` de `settings.local.php`) parmi
  `partotheque/sections/wind-band.yml` (défaut), `symphony-orchestra.yml`, `brass-band.yml`, ou un fichier propre.
  Le code ne connaît que des **instruments** (`SectionGuesser::INSTRUMENTS`, clés anglaises : flute, cornet, viola…) ; chaque
  pupitre du fichier a une clé fixe (`field_key`), un `name` affiché, ses `instruments` et des `extra`. Seul `other` est
  obligatoire (dernier). Un instrument rangé nulle part est repéré (titre bien coupé) mais laisse le pupitre à choisir.
  Le site aligne les termes Pupitre dessus à chaque vidage des caches et après chaque import de config (`SectionsFile`,
  carte instrument → pupitre gardée dans l'état `partotheque.section_map`) ; un fichier en erreur ne change rien ; un pupitre
  retiré n'est supprimé que s'il est inutilisé. Sur `/manage/sections`, l'admin peut ajouter d'autres noms
  d'instruments à un pupitre (« Personnalisés », en cases, `field_site_aliases`, en base, jamais touché par l'alignement) ;
  ils passent avant les noms par défaut (avertissement, nom par défaut barré « → pupitre ») ; « -nom » (clic sur un nom par défaut)
  le neutralise (instrument repéré, pupitre à choisir ; nom par défaut seulement barré, pas de case). Remplacer, neutraliser ou
  rétablir un défaut depuis « Personnalisés » demande une confirmation dans la ligne. Orgue, célesta (`organ`) et synthé (`synth`) dans Autre ; « clavier », « keyboard » (singulier) en Piano, « claviers », « keyboards » (pluriel, claviers de percussion) en Percussions. Un nom déjà par défaut dans le même pupitre est refusé ; cases sans libellé (infobulles), pas de couleur : ↪ sur le remplaçant, ↩ sur le défaut remplacé (barré, infobulle « → pupitre »), ⊘ sur le neutralisé (barré). Vérifier les fichiers avec
  `tests/sections.php` (et la lecture des noms avec `tests/guesser.php`) avant chaque déploiement.
  Titre sans arrangeur ni compositeur repérables (`SectionGuesser::withoutAuthors` : morceau commençant par « Arr », « Orch »,
  « Transcr », « Adapt » retiré avec la suite et le nom de personne juste avant ; nom en initiales « A.VIVALDI » retiré).
  Une abréviation d'une ou deux lettres collée à l'instrument sans « + », « & », « / » ou « et » est une indication de la
  partie, pas un 2e instrument (« 0343-Bass Flut-cb-1-Arpege » → Flûtes, titre « Arpege »).
  Non reconnu → **vide** : la partition reste (ou revient) dans « Import » tant qu'elle n'a pas de pupitre. Le pupitre est
  obligatoire pour valider et dans « Modifier ».
- **Sauvegarde des données** (`/manage/backup`, admin, onglet « Sauvegarde » ; `Backup`, `BackupBatch`, `BackupForm`) :
  export JSON (format 1 : noms personnalisés des pupitres, concerts, œuvres, partitions avec chemin dans `private/sheets/`
  et compteur, comptes sans mot de passe ni dates de connexion ; pas de PDF ni de liens de partage) et import sur un site neuf
  après dépôt des PDF par FTP : vérification puis résumé, Batch API ; n'ajoute que ce qui manque (concert par nom + date,
  œuvre par `SectionGuesser::key` du titre, compte ignoré si identifiant ou email pris, partition ignorée si son fichier
  est déjà utilisé, PDF absents listés) ; réimporter le même fichier ne crée rien. Parties au choix (cases) à l'export
  et à l'import ; sans leur partie parente, œuvres reliées aux concerts du site (`concert_refs` : nom + date), partitions
  à l'œuvre de même titre (`piece_title`), sinon non publiées (à classer dans « Import »). Procédure : `partitions/INSTALL.md` §2.

### Modules (partothèque)
- Core : Media, Views, Taxonomy, File (privé), Field.
- Contrib : aucun pour l'instant ; éventuellement « require login » si le verrouillage anonyme par permissions
  ne suffit pas.
- `update` (core) : alerte de sécurité par email à l'adresse réglée dans `settings.local.php` ; envoie à drupal.org la version et les modules, rien sur les personnes.
- Désinstallés : dblog, statistics, history (suivi de lecture des contenus), search si inutile.
- Pas d'onglet Aide : l'aide de l'archiviste est dans `partitions/help/fr/archiviste.md` (un dossier par langue) ; la liste des
  textes français du code dans `partitions/translations/strings-fr.md`. Doc : `partitions/README.md`, `INSTALL.md`, `CONFIGURATION.md`, `SECURITY.md`.
- Menu de gestion (`MenuHooks`) : onglet de la page ouverte en surbrillance (pastille de la couleur de l'orchestre) (sous-pages comprises), titre de page masqué
  visuellement quand il répète l'onglet, pastille sur « Import ». Les onglets ne bougent jamais : chacun a la largeur de son texte en gras
  (`.tab::after`), l'en-tête a toujours la largeur de la page la plus large (84rem) et le contenu part du même bord gauche.
- Administration : barre **Navigation** (couleurs sombres en thème sombre, variables `--drupal-admin-color-*` du thème, y compris la barre « Déplier la barre latérale » des écrans étroits) et thème **Default Admin** (remplacent Toolbar et Claro, obsolètes en 11.5) ;
  `enable_html5_validation = FALSE` (futur défaut de Drupal 12) ; `settings.php`/`settings.local.php` en 444, `web/sites/default` en 555.

---

## 3. Site public (Drupal `www.exemple.fr`)

Objectif : beaucoup plus sobre que l'ancien site (flux d'articles paginé sur ~14 pages,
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
- **Newsletter** : gérée **en dehors du site** (outil de newsletter externe, ex. Mailchimp) ; le site ne fait que l'inscription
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
- Contrib : Pathauto (URL propres), **Redirect** (301 depuis les anciennes URL),
  Metatag (Open Graph pour les partages Facebook + schema.org `Event`), Honeypot (anti-spam sans reCAPTCHA).
- Optionnel : export `.ics` des concerts.

### Front
- Thème léger, polices auto-hébergées, images optimisées (WebP, styles d'image responsive, lazy loading).
- Accessibilité : textes alternatifs, contrastes, navigation clavier sur le plan interactif.

---

## 4. Domaines, phase de test et migration

### Domaines
- `new.exemple.fr` : nouveau site public **en test** (multisite OVH → `new/web`),
  sans toucher à l'ancien site de `www.exemple.fr`.
- `partitions.exemple.fr` : partothèque (multisite OVH → `partitions/web`).
- `www.exemple.fr` / `exemple.fr` : ancien site, jusqu'à la bascule.

### Pendant la phase de test (`new.exemple.fr`)
- Protéger l'accès : authentification HTTP basique (`.htaccess`) + `noindex` / `robots.txt Disallow: /`,
  pour que Google n'indexe pas un doublon du site.
- Activer le SSL (Let's Encrypt) sur le multisite dans l'espace client OVH.
- `settings.php` : `trusted_host_patterns` incluant `new.exemple.fr` (et plus tard `www.exemple.fr`, `exemple.fr`).
- Préparer la table des **redirections 301** (anciennes URL → nouvelles) avec le module Redirect.

### Bascule (migration) — simple et réversible
1. Sauvegarde complète de l'ancien site (fichiers + base). **Ne rien supprimer.**
2. Dans l'espace client OVH > Multisite : changer le **dossier racine** de `www.exemple.fr` et `exemple.fr`
   pour pointer sur le dossier du nouveau Drupal. Pas de changement DNS → les **emails (MX) ne sont pas touchés**.
3. Ajouter `www.exemple.fr` / `exemple.fr` à `trusted_host_patterns`, vérifier le SSL.
4. **Retirer** l'auth basique, le `noindex` et le `Disallow` (piège classique : site invisible sur Google).
5. Vérifier liens absolus contenant `new.exemple.fr` dans les contenus, tester les redirections 301.
6. `new.exemple.fr` : redirection 301 vers `www.exemple.fr` (ou suppression du multisite).
- **Retour arrière** : remettre l'ancien dossier racine dans le multisite (quelques minutes).
- Garder l'ancien site (dossier + base) quelques mois avant de le supprimer.

## 5. Organisation du dépôt et déploiement

### Arborescence du dépôt
```
(racine du dépôt)/
├── CLAUDE.md
├── prod/         # fichiers de production de l'orchestre, JAMAIS dans git (mots de passe) :
│   └── partitions/   # settings.local.php, logo.png, favicon.png, deploy-ftp.conf (scripts/deploy-ftp.sh init)
├── new/          # projet Composer Drupal du site public  → multisite new.exemple.fr (puis www)
│   ├── composer.json
│   ├── config/sync/      # config exportée, versionnée
│   ├── web/              # RACINE WEB : c'est ce dossier que le multisite OVH doit cibler
│   │   └── modules/custom/, themes/custom/
│   └── vendor/           # généré par composer, non versionné
└── partitions/   # projet Composer Drupal de la partothèque → multisite partitions.exemple.fr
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
- Langues : code, commentaires, config (noms machine, champs, rôles), URL, noms de fichiers et de dossiers en **anglais** ;
  seuls les textes affichés et la documentation sont en français.
- Messages de commit : une ligne, en français, sans `Co-Authored-By`.

### Déploiement (FTP en ligne de commande)
- **Déploiement par étiquette git** : `partitions/scripts/deploy-ftp.sh` (lftp) : `init` (crée `prod/partitions/`), `install TAG` puis `update TAG`, `settings` (seulement `settings.local.php` + logo et favicon : identité, couleur, adresses)
  (miroir avec suppression ; `--with-settings` si `settings.php` a changé), `version` (version en ligne), `--dry-run` ;
  **Fichiers de production** dans `prod/partitions/` à la racine du dépôt (ignoré par git, `--prod DIR` pour un autre) : `settings.local.php`
  (mot de passe de la base, `hash_salt`, identité), le logo et le favicon qu'il nomme (envoyés vers `web/sites/default/files/`), `deploy-ftp.conf` ;
  hôte, utilisateur et dossier dans `deploy-ftp.conf` ou en options (`--host`, `--user`, `--dir`, `--no-tls`, prioritaires), mot de passe demandé.
  Une version = étiquette + commit (dans `VERSION` et `UPDATING`) : une étiquette déplacée est signalée et refusée sous le même nom.
  Procédure : `partitions/INSTALL.md` §1 et §2. FileZilla reste possible à la main.
- Jamais la copie de travail : le script extrait l'étiquette dans `.deploy/TAG/` (ignoré par git) et y lance `composer install --no-dev`
  dans DDEV (vendor et contrib doivent être envoyés, le mutualisé ne lance pas composer). Il dépose en dernier un fichier `VERSION`
  à côté de `web/` (étiquette, commit, date ; « Version de la partothèque » du rapport d'état, `VersionHooks`) ; `install` refuse
  s'il y a déjà une version, `update` refuse la même étiquette ou une plus ancienne (`--force` pour passer outre).
  Pendant l'envoi, un fichier `UPDATING` à côté de `web/` ferme le site (503, testé dans `settings.php`) ; envoi interrompu → site
  fermé, base intacte, le script propose de finir (même étiquette) ou de revenir (étiquette précédente). Après `/update.php`,
  revenir = restaurer la sauvegarde de la base + ancienne étiquette avec `--force`. Tableau de ce qui change / ne change jamais :
  `partitions/INSTALL.md` §2.
- **Ne jamais écraser** sur le serveur : `settings.local.php` de prod, `web/sites/default/files/`, `private/`
  (le script ne touche jamais `private/` ni `web/sites/default/` en mise à jour).
- Après envoi : mises à jour de base + import de config (`drush deploy` si SSH, sinon `/update.php`
  puis import de config par l'interface « Configuration > Développement > Synchronisation »).
- Sauvegardes : base(s) + dossier `private/` (sauvegardes OVH + copie régulière ailleurs).

## 6. Prochaines étapes
Voir `CLAUDE.local.md` (avancement propre à l'orchestre).
