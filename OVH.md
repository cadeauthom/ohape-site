# OVHcloud — procédures pour le site OHAPE (Drupal)

Guide pas à pas dans l'espace client OVHcloud (Web Cloud). Complète `CLAUDE.md`.
Les noms d'onglets/boutons peuvent varier légèrement selon les évolutions de l'interface OVH.
**Aucun mot de passe dans ce fichier ni dans git** : les garder dans un gestionnaire de mots de passe.

---

## 0. État constaté (relevé du 21/12/2026, espace client vérifié)

| Élément | Valeur |
|---|---|
| Offre | Hébergement **Perso**, 100 Go (19,6 Go utilisés, ~55 000 fichiers), créé le 27/01/2013 |
| ⚠️ Renouvellement hébergement | **Manuel**, état « Suppression à l'expiration », résiliation prévue le **1/09/2027** (voir ci-dessous) |
| Domaine `ohape.fr` | renouvellement **automatique** annuel, expire le 27/01/2027 ; zone DNS : automatique |
| Emails | MX Plan **lié à l'hébergement** (emails inclus) : si l'hébergement est supprimé, les emails aussi |
| Serveur | `cluster114`, datacentre Gravelines ; FTP `ftp.cluster114.hosting.ovh.net`, utilisateur `ohape` |
| SSH | **Non disponible** (offre Perso) → pas de drush/composer sur le serveur |
| PHP | 8.5 (global), environnement d'exécution **stable64** (seul proposé) |
| Multisites | `ohape.fr`, `www.ohape.fr`, `ohape.cluster014.ovh.net` → `www/` (WordPress) ; `new.ohape.fr` → `new/` ; `partitions.ohape.fr` → `partitions/` ; Git, logs séparés et firewall désactivés partout |
| SSL | actif sur new, partitions, ohape.fr, www. Le « 2/3 » de www vient du domaine technique `ohape.cluster014.ovh.net` (pas de certificat possible, normal) |
| DNS IPv6 | pas d'entrée AAAA pour `ohape.fr` et `www` (signalé par OVH) — optionnel, à ajouter avant la bascule |
| CDN | désactivé (le laisser ainsi) |
| Bases | **1/5** : `ohapebdd` (MySQL 8.0, serveur `ohapebdd.mysql.db`, 265 Mo) = WordPress actuel. Drupal « 1 clic » et base Joomla supprimés |
| DNS | zone gérée chez OVH ; MX OVH (`mx1`, `mx2`, `mxb.ovh.net`) ; SPF OVH ; DMARC `p=none` ; DKIM OVH + DKIM `k2`/`k3` vers `mcsv.net` (**Mailchimp**, probablement l'outil de newsletter) — **ne pas toucher** |
| Logs | affichés en direct seulement, **non conservés** (sauf Logs Data Platform, payant : ne pas activer) |
| Accès | 1 compte OVH partagé (`sv19491-ovh` = admin, technique, facturation) ; titulaire du domaine nominatif |

### ⚠️ Renouvellement de l'hébergement
- L'hébergement est en renouvellement **manuel** avec suppression à l'expiration (1/09/2027).
  Sans action, le site **et les emails `@ohape.fr`** seraient supprimés à cette date.
- À décider avec le CA / trésorier : passer en renouvellement automatique
  (Mon compte > Mes offres & services > ligne « Hébergement web » > définir une fréquence de paiement),
  ou noter une échéance de paiement manuel bien avant le 1/09/2027.

### Faut-il changer d'offre ?
- Pas d'offre spéciale association chez OVH. **Perso suffit** (espace, bases, multisites, PHP 8.5).
- Seul manque : SSH (offre Pro et au-dessus), qui permettrait drush/composer sur le serveur.
  Confortable mais pas indispensable : tout se fait en local + FileZilla + interface Drupal.
  À reconsidérer si les déploiements deviennent pénibles.

### « Environnement d'exécution »
- C'est l'image système du serveur (OVH propose `stable64`, `stable`, `legacy`). Choisir **stable64**
  (la plus récente). Se règle avec la version PHP (§1.4).

### Statistiques et logs
- Onglet **Statistiques et logs** : les logs sont affichés en direct et **non conservés** côté espace client
  (sauf envoi vers Logs Data Platform, payant : ne pas l'activer). Une page « Website Statistiques » existe aussi.
- L'hébergeur garde ses propres données techniques légales → une phrase dans la note RGPD suffit.

### MX (pour info)
- Les enregistrements MX de la zone DNS disent où arrivent les emails `@ohape.fr`.
  **Aucune de nos opérations ne touche au DNS** : changer le dossier d'un multisite ne casse pas les emails.

---

## 1. Mise en place (une seule fois)

### 1.1 Identifier les bases existantes — ✅ FAIT (21/12/2026)
Reste uniquement `ohapebdd` (WordPress). Procédure gardée pour mémoire :
1. Web Cloud > Hébergements > (hébergement) > onglet **Bases de données** : noter le nom de chaque base.
2. Comparer avec :
   - `www/wp-config.php` (FileZilla) → ligne `DB_NAME` = base du WordPress. **Ne pas toucher.**
   - la config du test Joomla (`configuration.php`, variable `$db`) ;
   - onglet **Modules en 1 clic** → dossier/domaine du Drupal installé, et sa base.
3. Le Drupal « 1 clic » n'est pas géré par Composer (mises à jour difficiles) : **on ne l'utilise pas**.
   Une fois identifié : le supprimer (Modules en 1 clic > Supprimer), puis supprimer sa base.
4. Supprimer la base du test Joomla si elle ne sert plus (et ses fichiers via FileZilla).
   Avant toute suppression : onglet Bases de données > « … » > **Sauvegarder** puis télécharger la sauvegarde.

### 1.2 Créer les deux bases
Onglet **Bases de données** > **Créer une base de données** :
- Type MySQL, version **8.4**, une pour `new` et une pour `partitions`.
- Noter (gestionnaire de mots de passe) : nom de base, utilisateur, mot de passe, **serveur** (affiché
  dans la liste, du type `xxxx.mysql.db`), port.
- Résultat attendu : 3/5 bases (WordPress + new + partitions). À faire au lancement du projet.

### 1.3 Pointer les multisites sur les dossiers `web/`
Onglet **Multisite** > ligne du domaine > « … » > **Modifier le domaine** :
- `new.ohape.fr` : dossier racine `new` → **`new/web`**
- `partitions.ohape.fr` : dossier racine `partitions` → **`partitions/web`**
- Garder **SSL activé**, CDN désactivé. Ne pas cocher la modification du domaine `www` associé.
- Une tâche de quelques minutes apparaît (onglet **Tâches en cours**).
- Ne pas toucher `ohape.fr` / `www.ohape.fr` (restent sur `www/` jusqu'à la bascule).

### 1.4 Configuration PHP — ✅ déjà conforme (PHP 8.5, stable64)
Onglet **Informations générales** > Configuration > **Modifier la configuration** :
- Environnement d'exécution : **stable64** ; PHP : **8.5** ; mode : **production** (OPcache actif).
- Drupal 11.3+ et Drupal 12 tournent en PHP 8.5. Utiliser la même version PHP en local (DDEV).

### 1.5 Dossiers sur l'hébergement (FileZilla)
- Créer `partitions/private/` (PDF privés, hors de `web/`) et `partitions/private/tmp/` (fichiers temporaires,
  dont les zips de partitions : `file_temp_path`).
- Connaître le **chemin absolu** de l'hébergement (du type `/homez.XXX/ohape/`) : visible dans le rapport
  d'état Drupal après installation, ou via un fichier PHP temporaire `<?php echo __DIR__;` (à supprimer aussitôt).
  Sert pour `file_private_path` et le `.htpasswd`.

### 1.6 Protéger `new.ohape.fr` pendant les tests
- Créer `new/.htpasswd` (identifiant/mot de passe de test, généré avec `htpasswd` en local).
- Créer `new/.htaccess` (dans `new/`, **pas** dans `new/web/` dont le `.htaccess` est réécrit par Drupal) :
  ```
  AuthType Basic
  AuthName "Site en test"
  AuthUserFile /homez.XXX/ohape/new/.htpasswd
  Require valid-user
  ```
  Vérifier que la protection s'applique bien à `new.ohape.fr` ; sinon, ajouter ces lignes au `.htaccess` de
  `new/web/` via le mécanisme `append` du scaffold Composer.
- Dans Drupal : `robots.txt` → `Disallow: /`. Idem en permanence pour `partitions.ohape.fr`.

### 1.7 SSL
- Onglet **Multisite** : vérifier que chaque domaine a SSL actif. Si un domaine vient d'être activé,
  onglet Informations générales > certificat SSL > **Régénérer**.
- Le « 2/3 » de www = domaine technique `ohape.cluster014.ovh.net`, sans certificat : normal, rien à faire.

### 1.8 Premier déploiement de chaque site (new, partitions)
1. En local (DDEV) : construire le site, `composer install --no-dev`, `drush cex`.
2. Préparer le fichier de réglages de prod `web/sites/default/settings.local.php` (connexion à la base OVH,
   `hash_salt`, `trusted_host_patterns`, `file_private_path` pour partitions). Envoyé **une fois**, à la main,
   jamais versionné.
3. FileZilla : envoyer tout le projet (`composer.json`, `vendor/`, `web/`, `config/`) dans `new/` (ou `partitions/`).
4. Base de données : exporter la base locale (`ddev export-db`) puis l'importer sur OVH
   (onglet Bases de données > « … » > **Importer un fichier**, ou phpMyAdmin via « Accéder à phpMyAdmin »).
   Ne **jamais** installer Drupal directement en ligne : `install.php` a eu des failles exploitées en 2026 (SA-CORE-2026-017 et 019).
   Il est bloqué dans `web/.htaccess` (`scaffold/htaccess-prepend.txt`, à reprendre pour `new/`).
5. Vérifier : `/admin/reports/status` (rapport d'état), page d'accueil, connexion.
6. Partitions : vérifier qu'un PDF n'est **pas** téléchargeable en navigation privée.

### 1.9 Mise en ligne de la partothèque, pas à pas
Prérequis : base créée (§1.2) et multisite sur `partitions/web` avec SSL (§1.3).

1. **Nettoyer en local** : supprimer les comptes et partitions d'essai. Les vraies partitions déjà validées peuvent rester :
   la base et le dossier `private/` partent alors ensemble. Vérifier l'email du compte `admin` (`ohape91@gmail.com`)
   et lui donner un mot de passe solide (`ddev drush user:password admin 'MOT_DE_PASSE'`).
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
   y compris l'identité de l'OHAPE en fin de fichier (nom, contact, couleur `#ff9632`, logo, favicon : `partitions/README.md` §3).
4. **FileZilla** : envoyer dans `partitions/` les dossiers `config/`, `private/`, `vendor/`, `web/` et les fichiers
   `composer.json`, `composer.lock`. **Ne pas envoyer** `.ddev/` ni `web/sites/default/settings.ddev.php`.
   Attention : `web/.htaccess` est un fichier caché, vérifier qu'il est bien arrivé.
5. Envoyer le fichier de réglages complété sous le nom `web/sites/default/settings.local.php`, le logo dans
   `web/sites/default/files/logo.png` et le favicon dans `web/sites/default/files/favicon.png` (ils ne sont pas
   dans git : copies locales au même endroit). Puis, dans FileZilla (clic droit > Droits d'accès au fichier) :
   **444** pour `settings.php` et `settings.local.php`, **555** pour le dossier `web/sites/default`
   (sinon le rapport d'état signale « Protection désactivée »).
6. **Base** : phpMyAdmin (Bases de données > « … ») > choisir la base **partitions** (jamais `ohapebdd`) > Importer
   `partitions-prod.sql.gz`.
7. **Vérifier** :
   - `https://partitions.ohape.fr` affiche la page de connexion, avec le logo, « OHAPE » et l'orange ;
   - `http://partitions.ohape.fr/concerts` renvoie vers la même adresse en `https://` (règle en tête de `web/.htaccess`). Si le
     navigateur annonce « trop de redirections », retirer ce bloc et chercher la cause ;
   - `https://partitions.ohape.fr/core/install.php` répond « Forbidden » ;
   - en `admin` : `/admin/reports/status` sans erreur (dossier privé, fichiers temporaires, hôtes de confiance) ;
   - en navigation privée : le lien d'un PDF est refusé ;
   - Gestion > Instruments : les pupitres et ajouts correspondent au fichier choisi (harmonie) (sinon : vider les caches) ;
   - envoi d'un PDF lourd, puis téléchargement d'un zip ;
   - un lien de partage (Partitions > « Créer un lien de partage ») ouvert en navigation privée : le zip se
     télécharge ; puis le supprimer dans Liens de partage ;
   - création d'un compte avec sa propre adresse : l'email arrive (regarder les indésirables), vient de
     `contact@ohape.fr` et son lien commence par `https://partitions.ohape.fr`.
8. **Seulement ensuite** : Musiciens > Ajouter plusieurs musiciens. Commencer par 2 ou 3 personnes, puis le reste.
9. Première **sauvegarde** : base + `private/` (§3).

Après cette mise en ligne, ne plus réimporter la base locale : les données vivent en ligne.

---

## 2. Déploiement des tests (à chaque itération)

1. Local : développer, `drush cex`, commit git, `composer install --no-dev`.
   Partitions : `tests/pupitres.php` et `tests/guesser.php` doivent répondre « OK » (voir `partitions/README.md` §7).
2. Site en ligne : passer en **maintenance** (`/admin/config/development/maintenance`).
3. FileZilla : synchroniser `new/` (ou `partitions/`), en **excluant** :
   - `web/sites/default/settings.local.php`
   - `web/sites/default/files/`
   - `private/`
   (`settings.php` et `web/sites/default` sont en lecture seule : s'ils changent, repasser le dossier en 755 et
   le fichier en 644 le temps de l'envoi, puis remettre 555 et 444.)
   - `.git/`, `.ddev/`, fichiers locaux.
   (FileZilla : Affichage > Filtres de noms de fichiers, à créer une fois.)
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

## 3. Mises à jour (régulières)

### Rythme
- La partothèque prévient `ohape91@gmail.com` quand une mise à jour de **sécurité** sort (module `update`, un contrôle par jour).
  Le contrôle part quand quelqu'un visite le site : pendant les vacances, il peut attendre. S'abonner aussi à la liste
  « security-news » de drupal.org, qui ne dépend pas du site.
- Mises à jour de sécurité : le jour même ou le lendemain (en novembre 2026, une faille a été exploitée dès le lendemain). Mises à jour courantes : une fois par mois.

### Procédure
1. **Sauvegarde** : onglet Bases de données > Sauvegarder (pour chaque base) + télécharger `private/`
   (partitions) et `web/sites/default/files/` via FileZilla. OVH garde aussi des sauvegardes automatiques
   (onglet Bases de données > Restaurer une sauvegarde ; sauvegardes de fichiers via FTP `/.snapshot`).
2. Local : récupérer une copie de la base de prod (export OVH) et l'importer dans DDEV pour tester sur des
   données réelles.
3. Local : `ddev composer update "drupal/core-*" --with-all-dependencies` (et modules contrib),
   `ddev drush updb`, `ddev drush cex`, tests, commit.
4. Déployer comme au §2 (maintenance → FileZilla → update.php → import config → caches).
5. Changement de version PHP chez OVH : d'abord changer la version dans DDEV et tester, puis §1.4.
6. Montée de version majeure (Drupal 11 → 12) : prévoir une session dédiée, d'abord sur `new` en test.

### Sauvegardes hors OVH
- Mensuel (ou après chaque concert) : exporter les deux bases + copier `partitions/private/partitions/`
  vers le Mac / Raspberry Pi 4 (`private/partage/` et `private/tmp/` contiennent des zips jetables).

### Sécurité
- Compte OVH `sv19491-ovh` (partagé, administrateur + technique + facturation) : activer la **double
  authentification**. Il donne accès à tout : fichiers, PDF, bases, emails.
- Audits avant chaque déploiement et revue annuelle : [`partitions/SECURITY.md`](partitions/SECURITY.md).
- Contrôles en ligne : `https://partitions.ohape.fr/admin/reports/status` sans erreur, https://securityheaders.com
  et https://www.ssllabs.com/ssltest/ sur `partitions.ohape.fr` (note A attendue).

### Emails envoyés par le site
- Fonction `mail()` de PHP (réglage par défaut de Drupal) : rien à configurer. Adresse d'envoi `contact@ohape.fr`,
  autorisée par le SPF de la zone (`include:mx.ovh.com`). Faire suivre `contact@ohape.fr` vers `ohape91@gmail.com`
  pour recevoir les réponses des musiciens.
- Quota horaire d'envoi du mutualisé, et blocage possible en cas de soupçon de spam : état, historique et
  déblocage dans l'espace client > Hébergement > onglet « Plus » > **Scripts emails**. Envoyer les liens de
  connexion par groupes (page Musiciens, cases à cocher).

---

## 4. Déploiement final (bascule de www vers le nouveau site)

Prérequis : contenus prêts, redirections 301 WordPress → Drupal saisies (module Redirect),
mentions légales et politique de confidentialité en ligne.

1. **Sauvegarde du WordPress** : base (onglet Bases de données > Sauvegarder) + dossier `www/` (FileZilla).
   Ne rien supprimer.
2. Dans `settings.local.php` de `new` : ajouter `^www\.ohape\.fr$` et `^ohape\.fr$` à `trusted_host_patterns`
   (envoyer le fichier).
3. **Retirer la protection de test** : supprimer `new/.htaccess` et `new/.htpasswd` ;
   remettre un `robots.txt` normal sur `new` ; vérifier l'absence de `noindex`.
4. Onglet **Multisite** :
   - `www.ohape.fr` > Modifier > dossier racine `www` → **`new/web`** (SSL actif).
   - `ohape.fr` > idem → **`new/web`**.
   - Attendre la fin des tâches (onglet Tâches en cours).
5. SSL : vérifier `https://www.ohape.fr` et `https://ohape.fr` ; régénérer le certificat si besoin.
6. Vérifications : pages principales, formulaire de contact (envoi email), anciennes URL WordPress → 301,
   aperçu Facebook (Open Graph), rapport d'état Drupal.
7. `new.ohape.fr` : rediriger vers `www.ohape.fr` (règle de redirection Drupal ou `.htaccess`),
   ou faire pointer le multisite vers un petit dossier qui redirige.
8. Choisir l'adresse canonique (`www.ohape.fr` conseillé) et rediriger `ohape.fr` → `www.ohape.fr`.

### Retour arrière
- Onglet Multisite : remettre le dossier racine `www` pour `www.ohape.fr` et `ohape.fr`.
  Le WordPress revient en quelques minutes, intact.

### Après la bascule
- Garder `www/` et la base WordPress **3 à 6 mois**, puis les supprimer (libère l'essentiel des 19,6 Go).
- Supprimer les bases et dossiers devenus inutiles.
- Optionnel : renommer `new/` (ex. `site/`) en mettant à jour le dossier racine des multisites.

---

## 5. Option plus tard : déploiement par Git
- OVH permet de lier un multisite à un dépôt Git (GitHub privé) et de déployer à chaque push.
- Contrainte : sans SSH, `composer install` ne tourne pas sur le serveur → il faudrait une branche
  « build » contenant `vendor/` (générée par une CI). Pas prioritaire : FileZilla suffit pour démarrer.
