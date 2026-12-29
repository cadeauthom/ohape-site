# Partothèque — installation et déploiement

Site Drupal 11 réservé aux musiciens d'un orchestre (par exemple `partitions.exemple.org`) : chacun se connecte
avec son compte et télécharge les partitions des concerts en cours. Le code ne contient l'identité d'aucun
orchestre : nom, logo, couleur, contact et liste des pupitres se règlent à l'installation (§3, §5).

Installation et mises à jour se font depuis le poste local, par FTP en ligne de commande
([`scripts/deploy-ftp.sh`](scripts/deploy-ftp.sh), §2 et §7). La préparation de l'hébergement chez OVHcloud
(base, sous-domaine, PHP, SSL, emails) est décrite dans [`../OVH.md`](../OVH.md).
La sécurité et les audits sont décrits dans [`SECURITY.md`](SECURITY.md).

---

## 1. Ce que fait le site

- **Musiciens** : liste des partitions filtrée par concert, œuvre et pupitre (pupitre du compte présélectionné),
  PDF un par un ou en zip ; une ligne « Rien pour ce pupitre » signale une œuvre sans partition pour eux.
  Ils ne voient que les œuvres au programme d'un concert activé, ou rendues visibles sans concert.
- **Archivistes** : page « Nouveaux PDF » (envoi des PDF, titre et pupitre lus dans le nom du fichier, validation ;
  titres proches repérés pour rattacher les PDF d'une même œuvre), concerts et programmes, modification et
  suppression par lot, **liens de partage** (zip téléchargeable sans compte, 15 jours au plus, prolongeables, nombre
  de téléchargements limité). Ils voient la liste et les concerts **comme un musicien** par défaut ; « Passer en
  édition » montre tout, avec les liens de modification. Aide intégrée.
- **Administrateur** : comptes (création en lot, liens de connexion, blocage, suppression, plusieurs à la fois),
  noms d'instruments propres à l'orchestre.
- **Vie privée** : pas de journal, pas de statistiques par personne (seulement un nombre de téléchargements par
  partition), aucune ressource externe, un seul cookie (la session). Site fermé aux anonymes, non indexé.

Rôles : **Musicien**, **Archiviste**, **Administrateur**, un seul par compte ; plus **Partage**, qu'on ajoute à un
musicien par la case « Peut créer des liens de partage » de son compte (l'archiviste et l'administrateur ont déjà
ce droit). Drupal impose aussi « anonyme » et « authentifié », qui n'ont aucun droit en propre.

---

## 2. Installer sur un nouvel hébergement

### Prérequis
- PHP 8.3 ou plus récent (extensions habituelles de Drupal, plus **zip**), MySQL 8 ou MariaDB 10.6+.
- Apache avec `.htaccess` (`mod_rewrite`, `mod_headers`), **HTTPS** sur l'adresse du site.
- Un domaine ou sous-domaine dont la **racine web pointe sur `web/`** (pas sur le dossier du projet) : `vendor/`,
  `config/` et `private/` restent ainsi hors d'atteinte.
- Pas besoin de SSH ni de Composer sur le serveur : tout se prépare en local (DDEV, §8) et s'envoie par FTP.
- En local : **lftp** (macOS : `brew install lftp`) pour le script d'envoi.

### Étapes
1. **En local** (§8) : `ddev start`, `ddev composer install`, puis une base neuve :
   `ddev drush site:install --existing-config --account-name=admin -y` et `ddev drush config:import -y`.
2. **Identité** : écrire `web/sites/default/settings.local.php` (§3) ; vérifier le site en local ; choisir la liste
   des pupitres **avant** d'envoyer des partitions (§5).
3. **Réglages de production** : copier [`scaffold/settings.local.exemple.php`](scaffold/settings.local.exemple.php)
   hors du dépôt et remplir les `A_REMPLIR` : base de données, `hash_salt` (`openssl rand -base64 55`),
   `trusted_host_patterns` (l'adresse du site), identité (§3), adresse d'envoi des emails, adresse des alertes
   de sécurité.
4. **Préparer l'envoi** :
   ```
   ddev composer install --no-dev      # vendor/ sans les outils de développement
   ddev drush cache:rebuild
   ddev mysql -e "TRUNCATE sessions"
   ddev export-db --file=../partotheque.sql.gz
   ```
   Puis copier [`scripts/deploy-ftp.exemple.conf`](scripts/deploy-ftp.exemple.conf) en
   `scripts/deploy-ftp.local.conf` (ignoré par git) : serveur FTP, identifiant, dossier du projet sur
   l'hébergement (celui dont `web/` est la racine du sous-domaine). Le mot de passe est demandé à chaque envoi.
5. **Envoyer** :
   ```
   scripts/deploy-ftp.sh installation --reglages ../prod/settings.local.php --dry-run   # liste, sans rien envoyer
   scripts/deploy-ftp.sh installation --reglages ../prod/settings.local.php
   ```
   Le script envoie `config/`, `vendor/`, `web/`, `composer.json` et `composer.lock`, le fichier de réglages
   sous le nom `web/sites/default/settings.local.php`, le logo et le favicon (premier niveau de
   `web/sites/default/files/`), crée `private/tmp/` (les sous-dossiers `partitions/` et `partage/` se créent
   seuls), puis met `settings.php` et `settings.local.php` en `444` et `web/sites/default` en `555` (sinon le
   rapport d'état signale « Protection désactivée »). Il refuse un `vendor/` avec les outils de développement
   et un fichier de réglages qui contient encore `A_REMPLIR`. Le premier envoi est long (environ
   25 000 fichiers) ; relancé, il n'envoie que les fichiers différents (taille ou date).
   Sans lftp, FileZilla fait la même chose à la main : mêmes dossiers, mêmes droits, `private/tmp/` à créer
   (vérifier que le fichier caché `web/.htaccess` est arrivé).
6. **Base** : importer `partotheque.sql.gz` dans la base de production (phpMyAdmin ou équivalent), puis
   supprimer ce fichier (il contient les comptes).
7. **Droits** : vérifier qu'ils sont posés (rapport d'état, étape 8) ; certains hébergeurs refusent `chmod` par FTP.
8. **Vérifier**, en admin puis en navigation privée :
   - la page d'accueil affiche la connexion, avec le logo, le nom et la couleur ; `http://` renvoie vers `https://` ;
   - `/core/install.php` répond « Forbidden » (l'installeur est bloqué par `.htaccess`) ;
   - `/admin/reports/status` : pas d'erreur (dossier privé, fichiers temporaires, hôtes de confiance) ;
   - Gestion > Instruments : la liste des pupitres choisie (sinon vider les caches) ;
   - envoi d'un PDF, validation, téléchargement d'un zip ; en navigation privée, l'adresse du PDF est refusée ;
   - création d'un compte avec sa propre adresse : l'email arrive (§6) et son lien commence par la bonne adresse ;
   - un lien de partage s'ouvre en navigation privée, puis le supprimer.
9. **Comptes** : donner au compte `admin` un mot de passe long et unique, puis Musiciens > « Ajouter plusieurs
   musiciens » (coller « prénom nom email »). Commencer par 2 ou 3 personnes.
10. **Sauvegardes** : base + `private/partitions/`, régulièrement et hors de l'hébergeur.

Avec un accès SSH et Composer sur le serveur, on peut aussi installer directement (`composer install --no-dev`,
`drush site:install --existing-config`), en retirant d'abord le bloc « installeur » de `web/.htaccess`.

---

## 3. Identité de l'orchestre

Le code partagé ne contient ni nom d'orchestre, ni logo, ni couleur, ni adresse : sans réglage, le site
est neutre (gris, sans logo). Chaque orchestre les règle à l'installation dans **`settings.local.php`**
(modèle : [`scaffold/settings.local.exemple.php`](scaffold/settings.local.exemple.php), fin du fichier) :

```php
$settings['partotheque'] = [
  'orchestre' => 'Harmonie de Exemple-sur-Loire',  // bandeau, note sur les données, mot de passe
  'contact' => 'contact@exemple.org',              // page de connexion, aide, emails
  'couleur' => '#2a6f97',                          // les autres teintes en sont déduites
  'logo' => 'sites/default/files/logo.png',        // depuis web/
  'favicon' => 'sites/default/files/favicon.png',  // icône de l'onglet (ico, png, svg, gif), facultatif
  'hebergeur' => 'OVHcloud',                       // note sur les données
  'pupitres' => 'harmonie',                        // §5 : harmonie, orchestre-symphonique, brass-band
];
$config['system.site']['name'] = 'Partothèque Harmonie de Exemple';   // titre des pages et des emails
$config['system.site']['mail'] = 'site@exemple.org';                  // adresse d'envoi des emails
$config['update.settings']['notification']['emails'] = ['admin@exemple.org'];  // alertes de sécurité
```

- Le **logo** se dépose **une fois** par FTP dans `web/sites/default/files/` (dossier jamais écrasé
  par la synchronisation). PNG, JPG, SVG ou WebP ; affiché sur 52 px de haut. Le **favicon** aussi
  (carré, 32 à 64 px) ; sans lui, l'icône du thème est gardée.
- Les emails envoyés aux musiciens utilisent `[site:name]` et `[partotheque:contact]` : rien à modifier
  dans la configuration.
- Le mot de passe des musiciens ne peut pas contenir le nom de l'orchestre.
- En local, la même chose dans `web/sites/default/settings.local.php` (ignoré par git).

---

## 4. Où vivent les données

Une réinstallation du site (ou une base neuve) ne garde **que ce qui est dans git**. Le reste est perdu
s'il n'est pas sauvegardé.

| Quoi | Où | Dans git ? |
|---|---|---|
| Code (module `partotheque`, thème `partotheque_theme`) | `web/modules/custom/`, `web/themes/custom/` | oui |
| Configuration (types de contenu, champs, vues, rôles…) | `config/sync/` | oui |
| **Listes de pupitres fournies** (§5) | [`web/modules/custom/partotheque/pupitres/`](web/modules/custom/partotheque/pupitres/) | **oui** |
| Concerts, œuvres, partitions (fiches), comptes, noms d'instruments ajoutés sur le site | base de données | non |
| PDF des partitions | `private/partitions/` | non (jamais) |
| Zips temporaires et zips des liens de partage | `private/tmp/`, `private/partage/` | non (jetables, effacés par le cron) |
| Identifiants de la base de prod, `hash_salt` | `web/sites/default/settings.local.php` (sur le serveur) | non (jamais) |
| Identité de l'orchestre : nom, contact, couleur, logo, favicon, pupitres (§3) | `settings.local.php` ; logo et favicon dans `web/sites/default/files/` | non (jamais) |

---

## 5. Pupitres et instruments

### Choisir la liste à l'installation
Le réglage `'pupitres'` (§3) choisit la liste des pupitres de l'orchestre :

| Réglage | Fichier | Pupitres |
|---|---|---|
| `harmonie` (par défaut) | [`pupitres/harmonie.yml`](web/modules/custom/partotheque/pupitres/harmonie.yml) | Flûtes, Hautbois, Basson, Clarinettes, Saxophones, Trompettes, Cors, Trombones, Basses/Euphoniums, Percussions, Piano, Conducteur, Autre |
| `orchestre-symphonique` | [`pupitres/orchestre-symphonique.yml`](web/modules/custom/partotheque/pupitres/orchestre-symphonique.yml) | Violons, Altos, Violoncelles, Contrebasses, Flûtes, Hautbois, Clarinettes, Bassons, Cuivres, Percussions, Conducteur, Autre |
| `brass-band` | [`pupitres/brass-band.yml`](web/modules/custom/partotheque/pupitres/brass-band.yml) | Cornets, Bugle, Saxhorns, Euphoniums, Trombones, Tubas, Percussions, Conducteur, Autre |
| chemin d'un fichier, par ex. `pupitres.yml` | fichier propre, dans le dossier du projet (hors de `web/`), même format | au choix |

Le site s'aligne sur la liste choisie **à chaque vidage des caches** (`/update.php`, « Configuration >
Performance > Vider les caches », `ddev drush cr`) **et après chaque import de configuration**. Une base
neuve retrouve donc tous les pupitres. Choisir la liste **avant d'ajouter des partitions** : en changer
ensuite garde les anciens pupitres qui ont des partitions ou des musiciens (avec un avertissement), le
temps de les reclasser.

### Format d'un fichier
Pour chaque pupitre, dans l'ordre d'affichage du site :

```yaml
low_brass:
  nom: Basses/Euphoniums
  instruments: [tuba, euphonium, baritone, alto_horn, double_bass, bass_guitar]
  ajouts: [hélicon]
```

- **La clé** (`low_brass:`) : identifiant interne, en minuscules sans accent. Ne plus la changer une fois
  le site en service (elle relie la base et le fichier).
- **`nom`** : le nom affiché aux musiciens, libre (changer de langue ou d'orthographe = changer `nom:`).
- **`instruments`** : les instruments reconnus dans les noms de fichiers qui vont dans ce pupitre (clés
  ci-dessous). Un instrument absent de la liste est quand même repéré (le titre est bien coupé), mais le
  pupitre reste à choisir à la main dans « Nouveaux PDF ».
- **`ajouts`** : d'autres noms à reconnaître dans les noms de fichiers, propres à l'orchestre.
- Le pupitre **`other`** (fourre-tout) est obligatoire et vient en dernier.

Instruments reconnus (clé : noms reconnus dans les fichiers, sans tenir compte des majuscules, des
accents ni des pluriels) :

| Clé | Noms reconnus |
|---|---|
| `score` | conducteur, cond, direction, score, full score |
| `flute` | flûte, flûte alto, flûte basse, piccolo… |
| `oboe` | hautbois, htb, cor anglais… |
| `clarinet` | clarinette (alto, basse, contrebasse), cl, clar, cor de basset… |
| `bassoon` | basson, contrebasson… |
| `saxophone` | saxophone, sax (soprano, alto, ténor, baryton, basse)… |
| `cornet` | cornet, cornet soprano |
| `flugelhorn` | bugle, flugelhorn |
| `trumpet` | trompette, tpt, trp |
| `horn` | cor, horn, french horn |
| `alto_horn` | saxhorn alto, alto horn, tenor horn |
| `baritone` | baryton, bariton, baritone, saxhorn baryton |
| `euphonium` | euphonium, euph, saxhorn, saxhorn basse |
| `trombone` | trombone (alto, ténor, basse), tb, tbn |
| `tuba` | tuba, basse, bass, sousaphone |
| `double_bass` | contrebasse (à cordes), cb, string bass, double bass |
| `bass_guitar` | basse électrique, guitare basse, bass guitar |
| `percussion` | percussions, batterie, timbales, xylophone, caisse claire… |
| `piano` | piano, pno |
| `keyboard` | célesta, orgue |
| `harp` | harpe |
| `violin` | violon |
| `viola` | alto (seul), viola |
| `cello` | violoncelle, cello |
| `guitar` | guitare |
| `voice` | chœur, chorale, voix… |
| `extra_parts` | parties additionnelles, parties supplémentaires |

La liste complète est sur la page **Gestion > Instruments** du site et dans
[`PupitreGuesser.php`](web/modules/custom/partotheque/src/PupitreGuesser.php) (`INSTRUMENTS`).

### Ajouter des noms d'instruments
- **Sur le site**, page **Gestion > Instruments**, colonne « Ajoutés sur le site » : effet immédiat, gardé en
  base (jamais effacé par l'alignement), propre à ce site.
- **Dans le fichier**, `ajouts: [...]` du bon pupitre : versionné, partagé, retrouvé après une
  réinstallation. Un nom ajouté sur le site puis recopié dans le fichier n'est pas compté deux fois.

Dans les deux cas : inutile d'écrire les pluriels en « s », les majuscules ou les accents ; un nom déjà
reconnu dans un autre pupitre, écrit deux fois ou d'une seule lettre est refusé. Les partitions de « Nouveaux PDF »
encore sans pupitre sont relues aussitôt ; les partitions déjà classées ne changent pas.

### Modifier ou créer un fichier
1. Partir de la liste fournie la plus proche, copiée dans le dossier du projet (par ex. `pupitres.yml`),
   et la désigner dans le réglage `'pupitres'`. Ajouter un pupitre = un nouveau bloc avant `other` ;
   changer l'ordre = déplacer le bloc ; retirer un pupitre = supprimer son bloc (il est supprimé du site
   s'il n'a ni partition ni musicien, sinon gardé en fin de liste avec un avertissement).
2. Vérifier (dans `partitions/`) :
   ```
   ddev exec php web/modules/custom/partotheque/tests/pupitres.php pupitres.yml
   ```
   Sans argument, le script vérifie les trois listes fournies. Chaque ligne `KO` dit quoi corriger ; il
   signale aussi les instruments rangés nulle part.
3. Appliquer : `ddev drush cr` en local, puis regarder Gestion > Instruments ; en prod, vider les caches.

Si le fichier contient une erreur, le site **ne change rien** aux pupitres et affiche un avertissement
(au vidage des caches ou à l'import) : une faute de frappe ne peut pas effacer la liste.

---

## 6. Fonctionnement courant

### Emails
Drupal envoie les emails (liens de connexion, mot de passe oublié, alertes de sécurité) avec la fonction `mail()`
de PHP : rien à installer sur un hébergement mutualisé. L'adresse d'envoi (`system.site.mail`, §3) doit être une
adresse du domaine dont le **SPF** autorise les serveurs de l'hébergeur, sinon les emails finissent en
indésirables. Les mutualisés limitent le nombre d'emails par heure : envoyer les liens de connexion par groupes
(page Musiciens, cases à cocher). Les réponses des musiciens arrivent à l'adresse d'envoi : la faire suivre vers
l'adresse de contact. Pas d'email au déblocage d'un compte (pour renvoyer un lien : action « Envoyer le lien de
connexion »).

### Cron (tâches régulières)
Le module `automated_cron` lance les tâches **toutes les 3 heures, lors d'une visite** : effacer les zips
temporaires de plus d'une heure, les liens de partage expirés ou épuisés et leur zip, vérifier les mises à
jour de sécurité. Rien à configurer ; pour un site peu visité, on peut aussi appeler l'adresse de cron donnée
dans Configuration > Système > Cron depuis un planificateur externe.

### Place occupée
Les PDF dans `private/partitions/`. Un zip téléchargé par un musicien est effacé dès la fin du téléchargement ;
ceux des liens de partage (300 Mo au plus chacun, 3 Go en tout) jusqu'à l'expiration du lien : la page Liens de
partage affiche la place qu'ils occupent. Supprimer une partition supprime aussi les liens qui la contiennent.

---

## 7. Mettre à jour le site en ligne

### Avant chaque déploiement
```
ddev exec php web/modules/custom/partotheque/tests/pupitres.php   # listes des pupitres
ddev exec php web/modules/custom/partotheque/tests/guesser.php    # lecture des noms de fichiers
ddev drush config:status                                               # « No differences »
```
Les deux scripts doivent répondre `OK`. Audits de sécurité à lancer aussi : [`SECURITY.md`](SECURITY.md) §2.1
(avant `ddev composer install --no-dev`, qui retire les outils). Puis `ddev composer install --no-dev`.

### Envoi
1. Site en ligne : mode maintenance (Configuration > Développement > Maintenance).
2. En local :
   ```
   scripts/deploy-ftp.sh mise-a-jour --dry-run   # ce qui sera envoyé et supprimé
   scripts/deploy-ftp.sh mise-a-jour
   ```
   Le script envoie `config/`, `vendor/`, `web/`, `composer.json`, `composer.lock`, et supprime en ligne les
   fichiers supprimés en local (modules retirés, anciennes versions). Il ne touche jamais à `private/` ni à
   `web/sites/default/` (réglages, logo, fichiers envoyés). Si `settings.php` a changé : ajouter
   `--avec-settings` (le script rouvre les droits le temps de l'envoi, puis remet `555` et `444`).
3. `/update.php` (crée les nouvelles tables, par ex. celle des liens de partage), import de la configuration
   (Configuration > Développement > Synchronisation), vider les caches, fin de la maintenance.
   L'import et le vidage des caches appliquent la liste des pupitres : vérifier ensuite Gestion > Instruments.

Sans lftp, FileZilla à la main : synchroniser les mêmes dossiers en excluant `private/` et `web/sites/default/`
(Affichage > Filtres de noms de fichiers) ; FileZilla ne supprime pas en ligne ce qui a disparu en local.

Après la première mise en ligne, **la base et `private/` de production sont la référence** : ne plus jamais les
écraser avec la version locale. Seuls le code et la configuration descendent vers la production.

---

## 8. Développement local (DDEV)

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
mot de passe, etc. L'adresse d'envoi est celle de `$config['system.site']['mail']` (§3).

---

## Licence et auteur

Code sous licence **GNU GPL version 2 ou ultérieure**, comme Drupal (texte : `LICENSE` à la racine du dépôt).
Auteur : Thomas (`ohape91@gmail.com`). La licence couvre le code, pas le nom ni le logo de l'orchestre qui
l'utilise.
