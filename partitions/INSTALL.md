# Partothèque — installation et mises à jour

Installation et mises à jour se font depuis le poste local, par FTP en ligne de commande
([`scripts/deploy-ftp.sh`](scripts/deploy-ftp.sh), §1 et §2). La préparation de l'hébergement chez OVHcloud
(base, sous-domaine, PHP, SSL, emails) est décrite dans [`../OVH.md`](../OVH.md). Identité de l'orchestre, pupitres
et fonctionnement courant : [`CONFIGURATION.md`](CONFIGURATION.md). Sécurité et audits : [`SECURITY.md`](SECURITY.md).

---

## 1. Installer sur un nouvel hébergement

### Prérequis
- PHP 8.3 ou plus récent (extensions habituelles de Drupal, plus **zip**), MySQL 8 ou MariaDB 10.6+.
- Apache avec `.htaccess` (`mod_rewrite`, `mod_headers`), **HTTPS** sur l'adresse du site.
- Un domaine ou sous-domaine dont la **racine web pointe sur `web/`** (pas sur le dossier du projet) : `vendor/`,
  `config/` et `private/` restent ainsi hors d'atteinte.
- Pas besoin de SSH ni de Composer sur le serveur : tout se prépare en local (DDEV, §3) et s'envoie par FTP.
- En local : **lftp** (macOS : `brew install lftp`) pour le script d'envoi.

### Étapes
1. **En local** (§3) : `ddev start`, `ddev composer install`, puis une base neuve :
   `ddev drush site:install --existing-config --account-name=admin -y` et `ddev drush config:import -y`.
2. **Identité** : écrire `web/sites/default/settings.local.php` ([`CONFIGURATION.md`](CONFIGURATION.md) §1) ;
   vérifier le site en local ; choisir la liste des pupitres **avant** d'envoyer des partitions
   ([`CONFIGURATION.md`](CONFIGURATION.md) §3).
3. **Dossier de production** : `scripts/deploy-ftp.sh init` crée `prod/partitions/` à la racine du dépôt
   (ignoré par git : il contient des mots de passe) avec tout ce qui est propre au site en ligne :
   ```
   prod/partitions/
   ├── settings.local.php   # copie de scaffold/settings.local.example.php
   ├── deploy-ftp.conf      # copie de scripts/deploy-ftp.example.conf
   ├── logo.png             # copiés du site local s'il en a
   └── favicon.png
   ```
   Remplir les `TO_FILL` de `settings.local.php` : base de données, `hash_salt` (`openssl rand -base64 55`),
   `trusted_host_patterns` (l'adresse du site), identité ([`CONFIGURATION.md`](CONFIGURATION.md) §1), adresse
   d'envoi des emails, adresse des alertes de sécurité. Le logo et le favicon nommés dans `'logo'` et `'favicon'`
   (`sites/default/files/NOM`) doivent être dans ce dossier sous ce `NOM`. Garder ce dossier (et une copie
   ailleurs) : il sert à réinstaller et à chaque commande `settings`.
4. **Préparer l'envoi** :
   ```
   ddev drush cache:rebuild
   ddev mysql -e "TRUNCATE sessions"
   ddev export-db --file=../partotheque.sql.gz
   git tag -a v1.0.0 -m "Première mise en ligne"   # seule une version étiquetée s'envoie
   ```
   Remplir `prod/partitions/deploy-ftp.conf` : serveur FTP, identifiant, dossier du projet sur l'hébergement
   (celui dont `web/` est la racine du sous-domaine) ; ou les donner à chaque commande (`--host`, `--user`, `--dir`,
   `--no-tls`), qui passent avant le fichier. Le mot de passe est demandé à chaque envoi.
5. **Envoyer** :
   ```
   scripts/deploy-ftp.sh install v1.0.0 --dry-run   # liste, sans rien envoyer
   scripts/deploy-ftp.sh install v1.0.0
   ```
   Le script n'envoie jamais la copie de travail : il extrait l'étiquette (`git archive`) dans `.deploy/v1.0.0/`
   (ignoré par git), y installe les dépendances sans les outils de développement (`composer install --no-dev`,
   dans DDEV), puis envoie `config/`, `vendor/`, `web/`, `composer.json` et `composer.lock`, le fichier de réglages
   sous le nom `web/sites/default/settings.local.php`, le logo et le favicon (depuis `prod/partitions/`, vers
   `web/sites/default/files/`), crée `private/tmp/` (les sous-dossiers `sheets/` et `shares/` se créent
   seuls), puis met `settings.php` et `settings.local.php` en `444` et `web/sites/default` en `555` (sinon le
   rapport d'état signale « Protection désactivée »). En dernier, il dépose à côté de `web/` un fichier `VERSION`
   (étiquette, commit, date), affiché dans le rapport d'état (« Version de la partothèque »). Il refuse un
   fichier de réglages qui contient encore `TO_FILL`, et un `install` si une version est déjà en ligne
   (`--force` pour réinstaller). Le premier envoi est long (environ 25 000 fichiers) ; relancé, il n'envoie que
   les fichiers différents (taille ou date).
   Sans lftp, FileZilla fait la même chose à la main depuis `.deploy/v1.0.0/` : mêmes dossiers, mêmes droits,
   `private/tmp/` à créer, `VERSION` à déposer (vérifier que le fichier caché `web/.htaccess` est arrivé).
6. **Base** : importer `partotheque.sql.gz` dans la base de production (phpMyAdmin ou équivalent), puis
   supprimer ce fichier (il contient les comptes).
7. **Droits** : vérifier qu'ils sont posés (rapport d'état, étape 8) ; certains hébergeurs refusent `chmod` par FTP.
8. **Vérifier**, en admin puis en navigation privée :
   - la page d'accueil affiche la connexion, avec le logo, le nom et la couleur ; `http://` renvoie vers `https://` ;
   - `/core/install.php` répond « Forbidden » (l'installeur est bloqué par `.htaccess`) ;
   - `/admin/reports/status` : pas d'erreur (dossier privé, fichiers temporaires, hôtes de confiance) ;
   - Gestion > Pupitres : la liste des pupitres choisie (sinon vider les caches) ;
   - envoi d'un PDF, validation, téléchargement d'un zip ; en navigation privée, l'adresse du PDF est refusée ;
   - création d'un compte avec sa propre adresse : l'email arrive ([`CONFIGURATION.md`](CONFIGURATION.md) §4) et
     son lien commence par la bonne adresse ;
   - un lien de partage s'ouvre en navigation privée, puis le supprimer.
9. **Comptes** : donner au compte `admin` un mot de passe long et unique, puis Musiciens > « Ajouter plusieurs
   musiciens » (coller « prénom nom email »). Commencer par 2 ou 3 personnes.
10. **Sauvegardes** : base + `private/sheets/`, régulièrement et hors de l'hébergeur.

Avec un accès SSH et Composer sur le serveur, on peut aussi installer directement (`composer install --no-dev`,
`drush site:install --existing-config`), en retirant d'abord le bloc « installeur » de `web/.htaccess`.

---

## 2. Mettre à jour le site en ligne

### Avant chaque déploiement
```
ddev exec php web/modules/custom/partotheque/tests/sections.php   # listes des pupitres
ddev exec php web/modules/custom/partotheque/tests/guesser.php    # lecture des noms de fichiers
ddev drush config:status                                          # « No differences »
```
Les deux scripts doivent répondre `OK`. Audits de sécurité à lancer aussi : [`SECURITY.md`](SECURITY.md) §2.1.
Puis commiter et étiqueter la version : `git tag -a v1.1.0 -m "…"` (numéros croissants), et pousser le commit et
l'étiquette sur le dépôt partagé (`git push origin main v1.1.0`) : sans cela, personne d'autre ne peut reprendre ou
continuer les mises à jour (voir « Depuis une autre machine »).

### Envoi
1. **Sauvegarder la base de production** : espace client OVH > Bases de données > Sauvegarder (ou export
   phpMyAdmin) ; télécharger aussi l'export des données (voir « Exporter les données »). C'est elle qui permet de revenir en arrière une fois `/update.php` passé (voir plus bas).
2. Site en ligne : mode maintenance (Configuration > Développement > Maintenance).
3. En local :
   ```
   scripts/deploy-ftp.sh version                   # version en ligne
   scripts/deploy-ftp.sh update v1.1.0 --dry-run   # ce qui sera envoyé et supprimé
   scripts/deploy-ftp.sh update v1.1.0
   ```
   Le script affiche la version en ligne (fichier `VERSION` : étiquette **et** commit) et refuse une étiquette déjà
   en ligne, plus ancienne ou qui ne contient pas la version en ligne (`--force` pour passer outre). Une version,
   c'est l'étiquette avec son commit : si l'étiquette a été déplacée sur un autre commit, le script le signale et
   refuse de la renvoyer sous le même nom (créer une nouvelle étiquette). Il construit l'étiquette
   comme à l'installation et envoie les fichiers (détail dans le tableau ci-dessous). Si `settings.php` a changé :
   `--with-settings` (le script rouvre les droits le temps de l'envoi, puis remet `555` et `444`).
4. `/update.php`, import de la configuration (Configuration > Développement > Synchronisation), vider les
   caches, fin de la maintenance. L'import et le vidage des caches appliquent la liste des pupitres : vérifier
   ensuite Gestion > Pupitres.

### Ce que la mise à jour change, et ce qu'elle ne touche pas

| Sur l'hébergement | Mise à jour |
|---|---|
| `config/`, `vendor/`, `web/` (sauf `web/sites/default/`), `composer.json`, `composer.lock` | remplacés par ceux de l'étiquette ; un fichier absent de l'étiquette est supprimé |
| `VERSION` (à côté de `web/`) | remplacé à la toute fin d'un envoi complet |
| `UPDATING` (à côté de `web/`) | posé au début, retiré à la fin (site fermé pendant l'envoi) |
| `web/sites/default/settings.php` | inchangé, sauf avec `--with-settings` |
| `web/sites/default/settings.local.php` (base, identité, secrets) | jamais touché |
| `web/sites/default/files/` (logo, favicon, fichiers générés) | jamais touché |
| `private/sheets/` (PDF), `private/shares/` (zips des liens), `private/tmp/` | jamais touché |
| **Base de données** | jamais touchée par le script |

La base ne change qu'à l'étape 4, dans le navigateur :
- **`/update.php`** lance les mises à jour en attente de Drupal et des modules (fonctions `hook_update_N` et
  `post_update`) : ajout ou modification de tables et de colonnes, parfois conversion de données. Il affiche la liste
  avant de la lancer ; « Aucune mise à jour en attente » est le cas courant. Le module `partotheque` n'en a aucune
  pour l'instant : ses deux tables (`partotheque_downloads`, `partotheque_shares`) ont été créées à l'installation.
- **L'import de configuration** remplace dans la table `config` tout ce qui diffère du dépôt (types de contenu,
  champs, vues, rôles et permissions, réglages des comptes, textes des emails, blocs, thème…), crée ce qui manque et
  **supprime ce qui n'est pas dans le dépôt** (une vue créée en ligne, par exemple). La page Synchronisation montre
  la liste avant l'import. Un champ ajouté crée sa table ; un champ retiré supprime la sienne, **avec ses données**.
- **Le vidage des caches** vide les tables `cache_*` (elles se reconstruisent seules). Les sessions restent : personne
  n'est déconnecté.
- Après l'import et le vidage des caches, le module aligne les **termes Pupitre** sur le fichier des pupitres
  (création, renommage ; un pupitre retiré n'est supprimé que s'il ne sert à rien).
- **Rien d'autre** : comptes et mots de passe, œuvres, partitions, concerts, liens de partage, compteurs de
  téléchargement, noms d'instruments personnalisés (Gestion > Pupitres), mode maintenance et état du site restent
  tels quels.

### Modifier la configuration
- **`settings.local.php` de production** : nom de l'orchestre et du site, couleur, logo, favicon, adresse de
  contact, adresse d'envoi des emails, alertes de sécurité, place des liens de partage, base de données. La mise à
  jour n'y touche jamais ; pour le changer, modifier `prod/partitions/settings.local.php` (ou remplacer le logo,
  le favicon dans ce dossier) puis :
  ```
  scripts/deploy-ftp.sh settings --dry-run
  scripts/deploy-ftp.sh settings
  ```
  Le script rouvre les droits le temps de l'envoi (puis remet `444` et `555`), envoie aussi le logo et le favicon
  nommés dans le fichier, refuse un fichier qui contient encore `TO_FILL` ou dont le logo ou le favicon manque.
  Le fichier est envoyé **en entier** : il doit garder le mot de passe de la base.
  Ni code ni base : vider ensuite les caches (Configuration > Développement > Performances).
- **Configuration Drupal** (tout ce qui se règle dans Configuration, Structure, Personnes > Rôles et
  permissions…) : rien à y faire en usage normal, l'identité est dans `settings.local.php`. Ce qu'on pourrait
  vouloir y changer un jour : le texte des emails envoyés aux musiciens, les permissions des rôles. On peut la
  changer en ligne, mais la prochaine mise à jour l'écrase. Pour un changement durable :
  le faire en local, `ddev drush config:export`, commiter, étiqueter, déployer. Le travail courant (concerts,
  œuvres, partitions, comptes, liens de partage, Gestion > Pupitres) est du contenu et n'est jamais écrasé.
- À l'import, une ligne « Modifié » dans la page Synchronisation qui ne vient pas d'un changement local signale un
  réglage fait en ligne : le reporter en local avant d'importer si on veut le garder.

### Depuis une autre machine
Tout l'état de la mise à jour est sur l'hébergement (`VERSION`, et `UPDATING` si un envoi s'est arrêté) : une autre
machine peut reprendre, finir ou revenir en arrière, avec :
- le dépôt cloné **avec les étiquettes** (`git fetch --tags`) : le script refuse une version en ligne dont il ne
  connaît pas le commit ;
- DDEV démarré (`ddev start`) : les dépendances s'installent dans le conteneur ; lftp ;
- le serveur, l'identifiant et le dossier : `prod/partitions/deploy-ftp.conf` (copié depuis l'autre machine, ou
  recréé par `scripts/deploy-ftp.sh init`), ou les options `--host`, `--user`, `--dir` ; et le mot de passe FTP.

Ni la base locale, ni `settings.local.php`, ni `private/` ne sont nécessaires pour une mise à jour : le script
n'envoie que ce qui vient de l'étiquette. (Une installation ou la commande `settings` demande en plus tout le dossier
`prod/partitions/` : réglages, logo, favicon.)

### Envoi interrompu, retour arrière
- **Pendant l'envoi**, le fichier `UPDATING` ferme le site à tout le monde, administrateurs compris (page
  « mise à jour en cours », code 503, posée par `settings.php`) : personne n'utilise un code à moitié ancien, à
  moitié nouveau, et `/update.php` ne peut pas tourner. Si l'envoi s'arrête (coupure, erreur), le site reste fermé,
  `VERSION` indique toujours l'ancienne version et la base n'a pas changé. Le script le signale (aussi avec
  `scripts/deploy-ftp.sh version`) et accepte, sans `--force`, l'une ou l'autre :
  - **finir** : `scripts/deploy-ftp.sh update v1.1.0` (même étiquette ; seuls les fichiers manquants ou
    différents partent) ;
  - **revenir** : `scripts/deploy-ftp.sh update v1.0.0` (l'étiquette en ligne avant) ;

  toute autre étiquette est refusée tant que l'une des deux n'a pas abouti. Sans lftp, en dernier recours :
  supprimer `UPDATING` par FTP rouvre le site, dans l'état où il est.
- **Après `/update.php`** (problème constaté sur le site mis à jour) : la base est passée à la nouvelle version.
  Pour revenir : mode maintenance, restaurer la sauvegarde de l'étape 1 (espace client OVH > Bases de données >
  Restaurer une sauvegarde, ou import phpMyAdmin), puis `scripts/deploy-ftp.sh update v1.0.0 --force` (ancienne étiquette), vider
  les caches. Ce qui a été fait sur le site entre la sauvegarde et la restauration (comptes, partitions validées…)
  est perdu ; les PDF envoyés entre-temps restent dans `private/sheets/` et réapparaissent dans
  « Ajouter des PDF déposés par FTP ».

Sans lftp, FileZilla à la main : synchroniser les mêmes dossiers en excluant `private/` et `web/sites/default/`
(Affichage > Filtres de noms de fichiers) ; FileZilla ne supprime pas en ligne ce qui a disparu en local.

Après la première mise en ligne, **la base et `private/` de production sont la référence** : ne plus jamais les
écraser avec la version locale. Seuls le code et la configuration descendent vers la production.

### Exporter les données
Dernier recours si le site de production est cassé et que la sauvegarde de la base ne suffit pas (pas de SSH :
tout se fait dans le navigateur). onglet « Sauvegarde » (`/manage/backup`,
administrateur) :
- **Quand** : avant chaque mise à jour (avec la sauvegarde de la base, étape 1 de l'envoi) et régulièrement
  (après chaque saison, chaque gros import). Garder le fichier hors du site, en lieu sûr : il contient des données
  personnelles (noms, emails).
- **Contenu** du fichier `partotheque-AAAA-MM-JJ.json` : concerts, œuvres, partitions (nom du fichier, chemin dans
  `private/sheets/`, œuvre, pupitres, état, compteur de téléchargements), comptes (identifiant, email, nom, rôle,
  pupitre, actif ou bloqué), noms d'instruments personnalisés. **Ni les PDF, ni les mots de passe** (ni les
  dates de connexion, ni les liens de partage).
- **Restaurer** sur une installation neuve (§1) : copier les PDF par FTP dans `private/sheets/` (mêmes sous-dossiers
  et noms), puis sur la page de sauvegarde choisir le fichier, vérifier le résumé (à créer, déjà présents, PDF
  absents), « Importer ». Seul ce qui manque est créé : concerts reconnus par nom et date, œuvres par titre,
  comptes ignorés si l'identifiant ou l'email existe déjà, partitions ignorées si leur PDF est déjà utilisé.
  Un PDF absent est listé : le déposer puis réimporter le même fichier (rien n'est créé deux fois).
- **Choisir les parties** : à l'export comme à l'import, cases Concerts, Œuvres (et leurs concerts), Partitions,
  Comptes, Noms d'instruments personnalisés (toutes cochées par défaut). Une partie importée sans celle dont elle
  dépend est reliée à ce qui est déjà sur le site : œuvres → concerts de même nom et même date (le résumé dit
  combien de liens sont retrouvés ou perdus) ; partitions → œuvre de même titre, sinon importées **non publiées**,
  à classer dans « Import ». Un import ne modifie jamais l'existant : une partition importée sans œuvre le reste
  même si l'œuvre est importée ensuite.
- Après l'import, les comptes n'ont pas de mot de passe connu : page Musiciens, tout cocher, « Envoyer le lien de
  connexion ».

---

## 3. Développement local (DDEV)

```
cd partitions
ddev start
ddev composer install
# Base neuve depuis la configuration du dépôt (crée aussi les pupitres) :
ddev drush site:install --existing-config --account-name=admin -y
ddev drush config:import -y      # l'installeur modifie un affichage du compte, on remet celui du dépôt
# … ou bien reprendre une base existante : ddev import-db --file=partitions.sql.gz && ddev drush cr
ddev drush uli                   # lien de connexion admin
```

Site local : http://partotheque.ddev.site:30000 (le port dépend de la configuration DDEV de la machine ;
`ddev describe` donne les adresses).

### Emails en local
En local, **aucun email ne part** : DDEV les intercepte tous dans **Mailpit**, consultable dans le navigateur
avec `ddev mailpit` (ou http://partotheque.ddev.site:8025). Toutes les adresses marchent, même inventées
(`marie@example.org`) : c'est là qu'on lit les liens de connexion envoyés aux comptes créés, les emails de
mot de passe, etc. L'adresse d'envoi est celle de `$config['system.site']['mail']`
([`CONFIGURATION.md`](CONFIGURATION.md) §1).
