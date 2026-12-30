# OVHcloud — configuration de l'hébergement (mutualisé, sans SSH)

Ce qui se règle dans l'espace client OVHcloud (Web Cloud) pour les deux sites Drupal du dépôt : le site public
(`new/`, en test sur `new.exemple.fr` puis basculé sur `www.exemple.fr`) et la partothèque (`partitions/`, sur
`partitions.exemple.fr`). Remplacer `exemple.fr` par le domaine de l'orchestre. L'installation et les mises à
jour du code (envoi FTP en ligne de commande) sont dans [`partitions/INSTALL.md`](partitions/INSTALL.md) §1 et §2.
Les noms d'onglets et de boutons peuvent varier selon les évolutions de l'interface OVH.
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
| Serveur FTP, utilisateur, chemin absolu (`/homez.XXX/utilisateur/`) | Informations générales, FTP-SSH | script d'envoi, `.htpasswd`, `file_private_path` |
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

### 1.5 Accès FTP
- Onglet **FTP-SSH** : noter le serveur (`ftp.clusterXXX.hosting.ovh.net`) et l'identifiant, pour
  `prod/partitions/deploy-ftp.conf` (créé par `partitions/scripts/deploy-ftp.sh init` ; `FTP_DIR=partitions`, le
  dossier dont `web/` est la racine du multisite). Mot de passe oublié : « … » > **Modifier le mot de passe** sur la ligne de l'identifiant.
- Le script chiffre la connexion (FTPS) ; si elle est refusée, mettre `FTP_TLS=no` dans ce fichier.
- Connaître le **chemin absolu** de l'hébergement (du type `/homez.XXX/utilisateur/`), pour `file_private_path` et
  `.htpasswd` : visible dans le rapport d'état Drupal après installation, ou via un fichier PHP temporaire
  `<?php echo __DIR__;` (à supprimer aussitôt).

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

### 1.8 Mise en ligne de la partothèque : la part d'OVH
Les étapes complètes (préparation en local, envoi par `scripts/deploy-ftp.sh`, vérifications) sont dans
[`partitions/INSTALL.md`](partitions/INSTALL.md) §1. Côté OVH :
1. Avant l'envoi : base créée (§1.2), multisite `partitions.exemple.fr` → `partitions/web` avec SSL (§1.3, §1.7),
   PHP (§1.4), accès FTP noté (§1.5).
2. Le fichier de réglages de production (`settings.local.php`) reprend la base du §1.2 : `host` = serveur
   `xxxx.mysql.db`, `port`, nom de base, utilisateur, mot de passe.
3. **Import de la base** : onglet **Bases de données** > « … » sur la base **de la partothèque** (jamais celle
   d'un autre site) > **Accéder à phpMyAdmin** > Importer le fichier `.sql.gz` ; ou « … » > **Importer un
   fichier**. Ne **jamais** installer Drupal directement en ligne : `install.php` a eu des failles exploitées en
   2026 (SA-CORE-2026-017 et 019) ; il est bloqué dans `web/.htaccess`.
4. Si `http://` ne renvoie pas vers `https://`, ou si le navigateur annonce « trop de redirections » : vérifier
   que le SSL du multisite est actif (§1.7) avant de chercher dans `web/.htaccess`.
5. Pour le site public (`new/`), même principe, avec la base et le multisite de `new`.

---

## 2. Mises à jour du code

Rien à faire dans l'espace client : la procédure (maintenance, `scripts/deploy-ftp.sh update TAG`,
`/update.php`, import de la configuration) est dans [`partitions/INSTALL.md`](partitions/INSTALL.md) §2.
Pendant la phase de test, on peut réimporter la base locale à volonté (§1.8, étape 3). **Après la mise en
service**, ne plus jamais écraser la base de prod (le contenu vit en ligne) : seule la configuration descend.

---

## 3. Mises à jour, sauvegardes, sécurité (régulier)

### Rythme
- La partothèque prévient l'adresse des alertes (réglée dans `settings.local.php`) quand une mise à jour de
  **sécurité** sort (module `update`, un contrôle par jour). Le contrôle part quand quelqu'un visite le site :
  pendant les vacances, il peut attendre. S'abonner aussi à la liste « security-news » de drupal.org.
- Mises à jour de sécurité : le jour même ou le lendemain (en novembre 2026, une faille a été exploitée dès le
  lendemain). Mises à jour courantes : une fois par mois.

### Procédure
1. **Sauvegarde** : onglet Bases de données > Sauvegarder (pour chaque base) + télécharger `private/sheets/`
   et `web/sites/default/files/` par FTP (FileZilla ou lftp). OVH garde aussi des sauvegardes automatiques
   (onglet Bases de données > Restaurer une sauvegarde ; sauvegardes de fichiers via FTP `/.snapshot`).
2. Local : récupérer une copie de la base de prod (export OVH) et l'importer dans DDEV pour tester sur des
   données réelles.
3. Local : `ddev composer update "drupal/core-*" --with-all-dependencies` (et modules contrib),
   `ddev drush updb`, `ddev drush cex`, tests, commit, étiquette git (version à déployer).
4. Déployer (`partitions/INSTALL.md` §2 : maintenance → script d'envoi → update.php → import config → caches).
5. Changement de version PHP chez OVH : d'abord changer la version dans DDEV et tester, puis §1.4.
6. Montée de version majeure (Drupal 11 → 12) : prévoir une session dédiée, d'abord sur `new` en test.

### Sauvegardes hors OVH
- Mensuel (ou après chaque concert) : exporter les bases + copier `partitions/private/sheets/` sur un autre
  support (`private/shares/` et `private/tmp/` contiennent des zips jetables).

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

1. **Sauvegarde de l'ancien site** : base (onglet Bases de données > Sauvegarder) + son dossier (par FTP).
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
  « build » contenant `vendor/` (générée par une CI). Pas prioritaire : le script FTP suffit.
