# OVHcloud — procédures (hébergement mutualisé, sans SSH)

Guide pas à pas dans l'espace client OVHcloud (Web Cloud) pour les deux sites Drupal du dépôt : le site public
(`new/`, en test sur `new.exemple.fr` puis basculé sur `www.exemple.fr`) et la partothèque (`partitions/`, sur
`partitions.exemple.fr`). Remplacer `exemple.fr` par le domaine de l'orchestre. Complète `CLAUDE.md` et
`partitions/README.md`. Les noms d'onglets et de boutons peuvent varier selon les évolutions de l'interface OVH.
**Aucun mot de passe dans ce fichier ni dans git** : les garder dans un gestionnaire de mots de passe.

---

## 0. Relevé à faire avant de commencer

Dans l'espace client, noter (hors de git) :

| Élément | Où regarder | Pourquoi |
|---|---|---|
| Offre, espace utilisé | Hébergements > Informations générales | l'offre Perso suffit ; SSH seulement à partir de l'offre Pro |
| **Renouvellement** de l'hébergement | Mon compte > Mes offres & services | en « suppression à l'expiration », le site **et les emails liés** disparaissent à l'échéance |
| Domaine : renouvellement, zone DNS | Noms de domaine | ne pas laisser expirer |
| Emails (MX Plan) | Emails | souvent **liés à l'hébergement** : le supprimer supprime les emails |
| Serveur FTP, utilisateur, chemin absolu (`/homez.XXX/utilisateur/`) | Informations générales, FTP-SSH | FileZilla, `.htpasswd`, `file_private_path` |
| SSH disponible ? | FTP-SSH | sans SSH : ni drush ni composer sur le serveur (tout se prépare en local) |
| PHP, environnement d'exécution | Informations générales > Configuration | même version en local (DDEV) |
| Multisites et dossiers racines | Multisite | un dossier par site |
| Bases existantes (nombre / maximum) | Bases de données | ne jamais importer dans la base d'un autre site |
| DNS : MX, SPF, DKIM, DMARC | Noms de domaine > Zone DNS | **ne pas toucher** : les emails en dépendent |

Bon à savoir :
- **Environnement d'exécution** : image système du serveur (`stable64`, `stable`, `legacy`) ; choisir la plus récente.
- **Statistiques et logs** : affichés en direct, non conservés (sauf Logs Data Platform, payant : ne pas l'activer).
  L'hébergeur garde ses propres données techniques légales : une phrase dans la note sur les données suffit.
- **MX** : ils disent où arrivent les emails du domaine. **Aucune des opérations ci-dessous ne touche au DNS** :
  changer le dossier d'un multisite ne casse pas les emails.
- **CDN** : le laisser désactivé.

---

## 1. Mise en place (une seule fois)

### 1.1 Identifier les bases et modules existants
1. Web Cloud > Hébergements > (hébergement) > onglet **Bases de données** : noter le nom de chaque base.
2. Comparer avec la configuration des sites déjà en ligne (par ex. `www/wp-config.php`, ligne `DB_NAME`, pour un
   WordPress) : **ne pas toucher** à la base d'un site en service.
3. Un Drupal installé en « module 1 clic » n'est pas géré par Composer (mises à jour difficiles) : **ne pas
   l'utiliser**. Le supprimer (Modules en 1 clic > Supprimer), puis sa base.
4. Avant toute suppression : onglet Bases de données > « … » > **Sauvegarder** puis télécharger la sauvegarde.

### 1.2 Créer les deux bases
Onglet **Bases de données** > **Créer une base de données** :
- Type MySQL, version **8.4**, une pour `new` et une pour `partitions`.
- Noter (gestionnaire de mots de passe) : nom de base, utilisateur, mot de passe, **serveur** (du type
  `xxxx.mysql.db`), port.

### 1.3 Pointer les multisites sur les dossiers `web/`
Onglet **Multisite** > ligne du domaine > « … » > **Modifier le domaine** (ou **Ajouter un domaine**) :
- `new.exemple.fr` : dossier racine **`new/web`** ;
- `partitions.exemple.fr` : dossier racine **`partitions/web`**.
- **SSL activé**, CDN désactivé. Ne pas cocher la modification du domaine `www` associé.
- Une tâche de quelques minutes apparaît (onglet **Tâches en cours**).
- Ne pas toucher `exemple.fr` / `www.exemple.fr` (ils restent sur l'ancien site jusqu'à la bascule, §4).

### 1.4 Configuration PHP
Onglet **Informations générales** > Configuration > **Modifier la configuration** :
- Environnement d'exécution le plus récent ; PHP **8.3 ou plus** (Drupal 11) ; mode **production** (OPcache actif).
- Utiliser la même version PHP en local (DDEV).

### 1.5 Dossiers sur l'hébergement (FileZilla)
- Créer `partitions/private/` (PDF privés, hors de `web/`) et `partitions/private/tmp/` (fichiers temporaires,
  dont les zips de partitions : `file_temp_path`).
- Connaître le **chemin absolu** de l'hébergement (du type `/homez.XXX/utilisateur/`) : visible dans le rapport
  d'état Drupal après installation, ou via un fichier PHP temporaire `<?php echo __DIR__;` (à supprimer aussitôt).

### 1.6 Protéger `new.exemple.fr` pendant les tests
- Créer `new/.htpasswd` (identifiant/mot de passe de test, généré avec `htpasswd` en local).
- Créer `new/.htaccess` (dans `new/`, **pas** dans `new/web/` dont le `.htaccess` est réécrit par Drupal) :
  ```
  AuthType Basic
  AuthName "Site en test"
  AuthUserFile /homez.XXX/utilisateur/new/.htpasswd
  Require valid-user
  ```
  Vérifier que la protection s'applique bien à `new.exemple.fr` ; sinon, ajouter ces lignes au `.htaccess` de
  `new/web/` via le mécanisme `append` du scaffold Composer.
- Dans Drupal : `robots.txt` → `Disallow: /`. Idem en permanence pour `partitions.exemple.fr`.

### 1.7 SSL
- Onglet **Multisite** : vérifier que chaque domaine a SSL actif. Si un domaine vient d'être activé,
  onglet Informations générales > certificat SSL > **Régénérer**.
- Un domaine technique `*.ovh.net` sans certificat (par ex. « 2/3 ») est normal.

### 1.8 Premier déploiement de chaque site (new, partitions)
1. En local (DDEV) : construire le site, `composer install --no-dev`, `drush cex`.
2. Préparer le fichier de réglages de prod `web/sites/default/settings.local.php` (connexion à la base OVH,
   `hash_salt`, `trusted_host_patterns`). Envoyé **une fois**, à la main, jamais versionné.
3. FileZilla : envoyer tout le projet (`composer.json`, `vendor/`, `web/`, `config/`) dans `new/` (ou `partitions/`).
4. Base de données : exporter la base locale (`ddev export-db`) puis l'importer sur OVH
   (onglet Bases de données > « … » > **Importer un fichier**, ou phpMyAdmin via « Accéder à phpMyAdmin »).
   Ne **jamais** installer Drupal directement en ligne : `install.php` a eu des failles exploitées en 2026
   (SA-CORE-2026-017 et 019). Il est bloqué dans `web/.htaccess` (`scaffold/htaccess-prepend.txt`, à reprendre pour `new/`).
5. Vérifier : `/admin/reports/status` (rapport d'état), page d'accueil, connexion.

### 1.9 Mise en ligne de la partothèque, pas à pas
Prérequis : base créée (§1.2) et multisite sur `partitions/web` avec SSL (§1.3). Version générale, sans OVH :
`partitions/README.md` §2.

1. **Nettoyer en local** : supprimer les comptes et partitions d'essai. Les vraies partitions déjà validées peuvent rester :
   la base et le dossier `private/` partent alors ensemble. Vérifier l'email du compte `admin` et lui donner un mot de
   passe solide (`ddev drush user:password admin 'MOT_DE_PASSE'`).
2. **Préparer** (dans `partitions/`) :
   ```
   ddev exec php web/modules/custom/partotheque/tests/pupitres.php   # doit finir par « OK »
   ddev exec php web/modules/custom/partotheque/tests/guesser.php    # doit finir par « OK »
   ddev composer install --no-dev
   ddev drush config:status        # doit répondre « No differences »
   ddev drush cache:rebuild
   ddev mysql -e "TRUNCATE sessions"
   ddev export-db --file=../partitions-prod.sql.gz
   ```
   `cache:rebuild` vide les caches (il ne reste que des données techniques, régénérées en prod) ;
   `TRUNCATE sessions` évite d'envoyer en prod les sessions ouvertes en local (comptes d'essai, admin).
   Ce fichier contient les comptes : ne pas le partager, le supprimer après l'import (`*.sql.gz` est ignoré par git).
3. **Réglages de production** : copier `scaffold/settings.local.exemple.php` hors du dépôt, remplir les `A_REMPLIR`,
   y compris l'identité de l'orchestre en fin de fichier (nom, contact, couleur, logo, favicon : `partitions/README.md` §3).
4. **FileZilla** : envoyer dans `partitions/` les dossiers `config/`, `private/`, `vendor/`, `web/` et les fichiers
   `composer.json`, `composer.lock`. **Ne pas envoyer** `.ddev/` ni `web/sites/default/settings.ddev.php`.
   Attention : `web/.htaccess` est un fichier caché, vérifier qu'il est bien arrivé.
5. Envoyer le fichier de réglages complété sous le nom `web/sites/default/settings.local.php`, le logo et le favicon dans
   `web/sites/default/files/` (ils ne sont pas dans git : copies locales au même endroit). Puis, dans FileZilla
   (clic droit > Droits d'accès au fichier) : **444** pour `settings.php` et `settings.local.php`, **555** pour le
   dossier `web/sites/default` (sinon le rapport d'état signale « Protection désactivée »).
6. **Base** : phpMyAdmin (Bases de données > « … ») > choisir la base **de la partothèque** (jamais celle d'un autre
   site) > Importer `partitions-prod.sql.gz`.
7. **Vérifier** :
   - `https://partitions.exemple.fr` affiche la page de connexion, avec le logo, le nom et la couleur de l'orchestre ;
   - `http://partitions.exemple.fr/concerts` renvoie vers la même adresse en `https://` (règle en tête de `web/.htaccess`).
     Si le navigateur annonce « trop de redirections », retirer ce bloc et chercher la cause ;
   - `https://partitions.exemple.fr/core/install.php` répond « Forbidden » ;
   - en `admin` : `/admin/reports/status` sans erreur (dossier privé, fichiers temporaires, hôtes de confiance) ;
   - en navigation privée : le lien d'un PDF est refusé ;
   - Gestion > Instruments : les pupitres et ajouts correspondent au fichier choisi (sinon : vider les caches) ;
   - envoi d'un PDF lourd, puis téléchargement d'un zip ;
   - un lien de partage (Partitions > « Créer un lien de partage ») ouvert en navigation privée : le zip se
     télécharge ; puis le supprimer dans Liens de partage ;
   - création d'un compte avec sa propre adresse : l'email arrive (regarder les indésirables), vient de l'adresse
     d'envoi réglée et son lien commence par `https://partitions.exemple.fr`.
8. **Seulement ensuite** : Musiciens > Ajouter plusieurs musiciens. Commencer par 2 ou 3 personnes, puis le reste.
9. Première **sauvegarde** : base + `private/partitions/` (§3).

Après cette mise en ligne, ne plus réimporter la base locale : les données vivent en ligne.

---

## 2. Déploiement des mises à jour du code (à chaque itération)

1. Local : développer, `drush cex`, commit git, `composer install --no-dev`.
   Partitions : `tests/pupitres.php` et `tests/guesser.php` doivent répondre « OK » (voir `partitions/README.md` §7).
2. Site en ligne : passer en **maintenance** (`/admin/config/development/maintenance`).
3. FileZilla : synchroniser `new/` (ou `partitions/`), en **excluant** :
   - `web/sites/default/settings.local.php`
   - `web/sites/default/files/`
   - `private/`
   - `.git/`, `.ddev/`, fichiers locaux.
   (FileZilla : Affichage > Filtres de noms de fichiers, à créer une fois.)
   `settings.php` et `web/sites/default` sont en lecture seule : s'ils changent, repasser le dossier en 755 et
   le fichier en 644 le temps de l'envoi, puis remettre 555 et 444.
4. Aller sur `/update.php` (mises à jour de base : nouvelles tables, par ex. celle des liens de partage).
5. **Importer la configuration** : `/admin/config/development/configuration` > Importer tout.
   Partitions : l'import applique aussi la liste des pupitres ; vérifier ensuite Gestion > Instruments.
6. Vider les caches : `/admin/config/development/performance`.
7. Sortir du mode maintenance, vérifier le rapport d'état.

Notes :
- FileZilla n'efface pas sur le serveur les fichiers supprimés en local. Quand des modules ont été retirés
  ou après une grosse mise à jour : envoyer `vendor/` dans `vendor_new/`, puis renommer
  (`vendor` → `vendor_old`, `vendor_new` → `vendor`) et supprimer `vendor_old`. Idem pour `web/core/`.
- Pendant la phase de test, on peut réimporter la base locale à volonté. **Après la mise en service**,
  ne plus jamais écraser la base de prod (le contenu vit en ligne) : seule la configuration descend.

---

## 3. Mises à jour, sauvegardes, sécurité (régulier)

### Rythme
- La partothèque prévient l'adresse des alertes (réglée dans `settings.local.php`) quand une mise à jour de
  **sécurité** sort (module `update`, un contrôle par jour). Le contrôle part quand quelqu'un visite le site :
  pendant les vacances, il peut attendre. S'abonner aussi à la liste « security-news » de drupal.org.
- Mises à jour de sécurité : le jour même ou le lendemain (en novembre 2026, une faille a été exploitée dès le
  lendemain). Mises à jour courantes : une fois par mois.

### Procédure
1. **Sauvegarde** : onglet Bases de données > Sauvegarder (pour chaque base) + télécharger `private/partitions/`
   et `web/sites/default/files/` via FileZilla. OVH garde aussi des sauvegardes automatiques
   (onglet Bases de données > Restaurer une sauvegarde ; sauvegardes de fichiers via FTP `/.snapshot`).
2. Local : récupérer une copie de la base de prod (export OVH) et l'importer dans DDEV pour tester sur des
   données réelles.
3. Local : `ddev composer update "drupal/core-*" --with-all-dependencies` (et modules contrib),
   `ddev drush updb`, `ddev drush cex`, tests, commit.
4. Déployer comme au §2 (maintenance → FileZilla → update.php → import config → caches).
5. Changement de version PHP chez OVH : d'abord changer la version dans DDEV et tester, puis §1.4.
6. Montée de version majeure (Drupal 11 → 12) : prévoir une session dédiée, d'abord sur `new` en test.

### Sauvegardes hors OVH
- Mensuel (ou après chaque concert) : exporter les bases + copier `partitions/private/partitions/` sur un autre
  support (`private/partage/` et `private/tmp/` contiennent des zips jetables).

### Sécurité
- Compte OVH (souvent partagé : administrateur + technique + facturation) : activer la **double authentification**.
  Il donne accès à tout : fichiers, PDF, bases, emails.
- Audits avant chaque déploiement et revue annuelle : [`partitions/SECURITY.md`](partitions/SECURITY.md).
- Contrôles en ligne : `https://partitions.exemple.fr/admin/reports/status` sans erreur, https://securityheaders.com
  et https://www.ssllabs.com/ssltest/ (note A attendue).

### Emails envoyés par le site
- Fonction `mail()` de PHP (réglage par défaut de Drupal) : rien à configurer. L'adresse d'envoi doit être une
  adresse du domaine, autorisée par le SPF de la zone (`include:mx.ovh.com`). Faire suivre cette adresse vers la
  boîte de contact pour recevoir les réponses des musiciens.
- Quota horaire d'envoi du mutualisé, et blocage possible en cas de soupçon de spam : état, historique et
  déblocage dans l'espace client > Hébergement > onglet « Plus » > **Scripts emails**. Envoyer les liens de
  connexion par groupes (page Musiciens, cases à cocher).

---

## 4. Déploiement final (bascule de www vers le nouveau site public)

Prérequis : contenus prêts, redirections 301 ancien site → Drupal saisies (module Redirect),
mentions légales et politique de confidentialité en ligne.

1. **Sauvegarde de l'ancien site** : base (onglet Bases de données > Sauvegarder) + son dossier (FileZilla).
   Ne rien supprimer.
2. Dans `settings.local.php` de `new` : ajouter `^www\.exemple\.fr$` et `^exemple\.fr$` à `trusted_host_patterns`
   (envoyer le fichier).
3. **Retirer la protection de test** : supprimer `new/.htaccess` et `new/.htpasswd` ;
   remettre un `robots.txt` normal sur `new` ; vérifier l'absence de `noindex`.
4. Onglet **Multisite** :
   - `www.exemple.fr` > Modifier > dossier racine → **`new/web`** (SSL actif).
   - `exemple.fr` > idem → **`new/web`**.
   - Attendre la fin des tâches (onglet Tâches en cours).
5. SSL : vérifier `https://www.exemple.fr` et `https://exemple.fr` ; régénérer le certificat si besoin.
6. Vérifications : pages principales, formulaire de contact (envoi email), anciennes URL → 301,
   aperçu Facebook (Open Graph), rapport d'état Drupal.
7. `new.exemple.fr` : rediriger vers `www.exemple.fr` (règle de redirection Drupal ou `.htaccess`),
   ou faire pointer le multisite vers un petit dossier qui redirige.
8. Choisir l'adresse canonique (`www.exemple.fr` conseillé) et rediriger `exemple.fr` → `www.exemple.fr`.

### Retour arrière
- Onglet Multisite : remettre l'ancien dossier racine pour `www.exemple.fr` et `exemple.fr`.
  L'ancien site revient en quelques minutes, intact.

### Après la bascule
- Garder l'ancien site (dossier et base) **3 à 6 mois**, puis les supprimer.
- Supprimer les bases et dossiers devenus inutiles.
- Optionnel : renommer `new/` (ex. `site/`) en mettant à jour le dossier racine des multisites.

---

## 5. Option plus tard : déploiement par Git
- OVH permet de lier un multisite à un dépôt Git et de déployer à chaque push.
- Contrainte : sans SSH, `composer install` ne tourne pas sur le serveur → il faudrait une branche
  « build » contenant `vendor/` (générée par une CI). Pas prioritaire : FileZilla suffit pour démarrer.
