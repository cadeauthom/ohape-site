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
3. **Réglages de production** : copier [`scaffold/settings.local.example.php`](scaffold/settings.local.example.php)
   hors du dépôt et remplir les `TO_FILL` : base de données, `hash_salt` (`openssl rand -base64 55`),
   `trusted_host_patterns` (l'adresse du site), identité ([`CONFIGURATION.md`](CONFIGURATION.md) §1), adresse
   d'envoi des emails, adresse des alertes de sécurité.
4. **Préparer l'envoi** :
   ```
   ddev drush cache:rebuild
   ddev mysql -e "TRUNCATE sessions"
   ddev export-db --file=../partotheque.sql.gz
   git tag -a v1.0.0 -m "Première mise en ligne"   # seule une version étiquetée s'envoie
   ```
   Puis copier `scripts/deploy-ftp.example.conf` en `scripts/deploy-ftp.local.conf` (ignoré par git) : serveur
   FTP, identifiant, dossier du projet sur l'hébergement (celui dont `web/` est la racine du sous-domaine). Le mot
   de passe est demandé à chaque envoi.
5. **Envoyer** :
   ```
   scripts/deploy-ftp.sh install v1.0.0 --settings ../prod/settings.local.php --dry-run   # liste, sans rien envoyer
   scripts/deploy-ftp.sh install v1.0.0 --settings ../prod/settings.local.php
   ```
   Le script n'envoie jamais la copie de travail : il extrait l'étiquette (`git archive`) dans `.deploy/v1.0.0/`
   (ignoré par git), y installe les dépendances sans les outils de développement (`composer install --no-dev`,
   dans DDEV), puis envoie `config/`, `vendor/`, `web/`, `composer.json` et `composer.lock`, le fichier de réglages
   sous le nom `web/sites/default/settings.local.php`, le logo et le favicon (premier niveau du dossier local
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
Puis commiter et étiqueter la version : `git tag -a v1.1.0 -m "…"` (numéros croissants).

### Envoi
1. **Sauvegarder la base de production** : espace client OVH > Bases de données > Sauvegarder (ou export
   phpMyAdmin). C'est elle qui permet de revenir en arrière une fois `/update.php` passé (voir plus bas).
2. Site en ligne : mode maintenance (Configuration > Développement > Maintenance).
3. En local :
   ```
   scripts/deploy-ftp.sh version                   # version en ligne
   scripts/deploy-ftp.sh update v1.1.0 --dry-run   # ce qui sera envoyé et supprimé
   scripts/deploy-ftp.sh update v1.1.0
   ```
   Le script affiche la version en ligne (fichier `VERSION`) et refuse une étiquette déjà en ligne, plus
   ancienne ou qui ne contient pas la version en ligne (`--force` pour passer outre). Il construit l'étiquette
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
- `/update.php` applique les mises à jour de Drupal et des modules (tables, données) ;
- l'import de configuration remplace la **configuration** (types, champs, vues, rôles et permissions, textes des
  emails…) par celle du dépôt : un réglage de configuration modifié dans l'interface en ligne est écrasé. Les faire
  en local, puis déployer ;
- le **contenu** reste : comptes et mots de passe, œuvres, partitions, concerts, liens de partage, compteurs de
  téléchargement, noms d'instruments personnalisés (Gestion > Pupitres).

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
