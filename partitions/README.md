# Partothèque — installation et déploiement

Site Drupal réservé aux musiciens d'un orchestre (par exemple `partitions.exemple.org`). Ce fichier résume
**ce qu'il faut savoir avant de mettre en ligne**. Un exemple de procédure pas à pas sur un hébergement
mutualisé OVHcloud (espace client, FileZilla) est dans [`../OVH.md`](../OVH.md) (§1.9 pour la première mise
en ligne, §2 pour les suivantes).

---

## 1. Où vivent les données

Une réinstallation du site (ou une base neuve) ne garde **que ce qui est dans git**. Le reste est perdu
s'il n'est pas sauvegardé.

| Quoi | Où | Dans git ? |
|---|---|---|
| Code (module `partotheque`, thème `partotheque_theme`) | `web/modules/custom/`, `web/themes/custom/` | oui |
| Configuration (types de contenu, champs, vues, rôles…) | `config/sync/` | oui |
| **Listes de pupitres fournies** (§2) | [`web/modules/custom/partotheque/pupitres/`](web/modules/custom/partotheque/pupitres/) | **oui** |
| Concerts, œuvres, partitions (fiches), comptes, noms d'instruments ajoutés sur le site | base de données | non |
| PDF des partitions | `private/` | non (jamais) |
| Identifiants de la base de prod, `hash_salt` | `web/sites/default/settings.local.php` (sur le serveur) | non (jamais) |
| Identité de l'orchestre : nom, contact, couleur, logo, favicon, pupitres (§1 bis) | `settings.local.php` ; logo et favicon dans `web/sites/default/files/` | non (jamais) |

Après la première mise en ligne, **la base et `private/` de prod sont la référence** : ne plus jamais les
écraser avec la version locale. Seuls le code et la configuration descendent vers la prod.

## 1 bis. Identité de l'orchestre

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
  'pupitres' => 'harmonie',                        // §2 : harmonie, orchestre-symphonique, brass-band
];
$config['system.site']['name'] = 'Partothèque Harmonie de Exemple';   // titre des pages et des emails
$config['system.site']['mail'] = 'site@exemple.org';                  // adresse d'envoi des emails
$config['update.settings']['notification']['emails'] = ['admin@exemple.org'];  // alertes de sécurité
```

- Le **logo** se dépose **une fois** par FileZilla dans `web/sites/default/files/` (dossier jamais écrasé
  par la synchronisation). PNG, JPG, SVG ou WebP ; affiché sur 52 px de haut. Le **favicon** aussi
  (carré, 32 à 64 px) ; sans lui, l'icône du thème est gardée.
- Les emails envoyés aux musiciens utilisent `[site:name]` et `[partotheque:contact]` : rien à modifier
  dans la configuration.
- Le mot de passe des musiciens ne peut pas contenir le nom de l'orchestre.
- En local, la même chose dans `web/sites/default/settings.local.php` (ignoré par git).

---

## 2. Pupitres et instruments

### Choisir la liste à l'installation
Le réglage `'pupitres'` (§1 bis) choisit la liste des pupitres de l'orchestre :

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
  pupitre reste à choisir à la main dans « À valider ».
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
reconnu dans un autre pupitre, écrit deux fois ou d'une seule lettre est refusé. Les partitions « À valider »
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

## 3. Mettre en ligne

### Avant chaque déploiement
```
cd partitions
ddev exec php web/modules/custom/partotheque/tests/pupitres.php   # listes des pupitres
ddev exec php web/modules/custom/partotheque/tests/guesser.php    # lecture des noms de fichiers
ddev drush config:status                                               # « No differences »
ddev composer install --no-dev
```
Les deux scripts doivent répondre `OK`.
Audits de sécurité à lancer aussi (avant `composer install --no-dev`, qui retire les outils) : voir `../SECURITY.md` §2.1.

### Première mise en ligne
Suivre [`OVH.md` §1.9](../OVH.md). En résumé : base locale nettoyée et exportée, sessions vidées,
`settings.local.php` de prod préparé depuis [`scaffold/settings.local.exemple.php`](scaffold/settings.local.exemple.php)
(identité de l'orchestre comprise, §1 bis) et logo déposé dans `web/sites/default/files/`,
envoi FileZilla de `config/`, `private/`, `vendor/`, `web/`, `composer.json`, `composer.lock`, import de la base,
vérifications. Les pupitres partent avec la base et sont réalignés sur la liste choisie au premier vidage des caches.

### Mises en ligne suivantes
Suivre [`OVH.md` §2](../OVH.md) : maintenance → FileZilla (**sans** `private/`, `settings.local.php`,
`web/sites/default/files/`, `.ddev/`) → `/update.php` → import de la configuration → vider les caches →
fin de maintenance. L'import et le vidage des caches appliquent la liste des pupitres : vérifier ensuite
Gestion > Instruments.

### Après le déploiement
- Gestion > Instruments : la liste correspond au fichier choisi, sans avertissement.
- Un PDF envoyé avec un nom contenant un instrument ajouté arrive dans le bon pupitre.

---

## 4. Développement local (DDEV)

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
mot de passe, etc. L'adresse d'envoi est celle de `$config['system.site']['mail']` (§1 bis).
