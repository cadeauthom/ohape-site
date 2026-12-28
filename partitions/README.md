# Partothèque — déploiement

Site Drupal réservé aux musiciens (`partitions.ohape.fr`). Ce fichier résume **ce qu'il faut savoir avant
de mettre en ligne**. Les manipulations détaillées dans l'espace client OVH et FileZilla sont dans
[`../OVH.md`](../OVH.md) (§1.9 pour la première mise en ligne, §2 pour les suivantes).

---

## 1. Où vivent les données

Une réinstallation du site (ou une base neuve) ne garde **que ce qui est dans git**. Le reste est perdu
s'il n'est pas sauvegardé.

| Quoi | Où | Dans git ? |
|---|---|---|
| Code (module `partotheque`, thème `ohape`) | `web/modules/custom/`, `web/themes/custom/` | oui |
| Configuration (types de contenu, champs, vues, rôles…) | `config/sync/` | oui |
| **Liste des pupitres et instruments ajoutés** | [`web/modules/custom/partotheque/pupitres.yml`](web/modules/custom/partotheque/pupitres.yml) | **oui** |
| Concerts, œuvres, partitions (fiches), comptes des musiciens | base de données | non |
| PDF des partitions | `private/` | non (jamais) |
| Identifiants de la base de prod, `hash_salt` | `web/sites/default/settings.local.php` (sur le serveur) | non (jamais) |
| Identité de l'orchestre : nom, contact, couleur, logo (§1 bis) | `settings.local.php` ; logo dans `web/sites/default/files/` | non (jamais) |

Après la première mise en ligne, **la base et `private/` de prod sont la référence** : ne plus jamais les
écraser avec la version locale. Seuls le code, la configuration et `pupitres.yml` descendent vers la prod.

## 1 bis. Identité de l'orchestre

Le code partagé ne contient ni nom d'orchestre, ni logo, ni couleur, ni adresse : sans réglage, le site
est neutre (gris, sans logo). Chaque orchestre les règle dans **`settings.local.php`** (modèle :
[`scaffold/settings.local.exemple.php`](scaffold/settings.local.exemple.php), fin du fichier) :

```php
$settings['partotheque'] = [
  'orchestre' => 'OHAPE',                          // bandeau, note sur les données
  'contact' => 'ohape91@gmail.com',                // page de connexion, aide, emails
  'couleur' => '#ff9632',                          // les autres teintes en sont déduites
  'logo' => 'sites/default/files/logo.png',        // depuis web/
  'hebergeur' => 'OVHcloud',                       // note sur les données
  // 'pupitres' => 'pupitres.yml',                 // liste propre (§2), depuis partitions/
];
$config['system.site']['name'] = 'Partothèque OHAPE';           // titre des pages et des emails
$config['system.site']['mail'] = 'contact@ohape.fr';            // adresse d'envoi des emails
$config['update.settings']['notification']['emails'] = ['ohape91@gmail.com'];  // alertes de sécurité
```

- Le **logo** se dépose **une fois** par FileZilla dans `web/sites/default/files/` (dossier jamais écrasé
  par la synchronisation). PNG, JPG, SVG ou WebP ; affiché sur 52 px de haut.
- Les emails envoyés aux musiciens utilisent `[site:name]` et `[partotheque:contact]` : rien à modifier
  dans la configuration.
- En local, la même chose dans `web/sites/default/settings.local.php` (ignoré par git).

---

## 2. Pupitres et instruments : `pupitres.yml`

### Pourquoi un fichier
Les pupitres sont des termes de taxonomie, donc stockés en base : à la réinstallation du site local, ils
avaient tous disparu, avec les instruments ajoutés sur la page Instruments. Ils sont désormais décrits
dans un fichier versionné, qui est la **seule source** :

- le site s'aligne sur le fichier **à chaque vidage des caches** (`/update.php`,
  « Configuration > Performance > Vider les caches », `ddev drush cr`) **et après chaque import de
  configuration** (installation depuis le dépôt, « Importer tout », `ddev drush cim`) ;
- la page **Gestion > Instruments** montre la liste ; on peut y **ajouter des noms d'instruments** à un pupitre
  (colonne « Ajoutés sur le site »), gardés en base et jamais effacés par l'alignement. Pour les rendre
  permanents (réinstallation, autre orchestre), les recopier dans `ajouts:` du fichier : le site ignore alors
  le doublon ;
- une base neuve retrouve automatiquement tous les pupitres.

### Ce que contient le fichier
Pour chaque pupitre, dans l'ordre d'affichage du site :

```yaml
percussion:
  nom: Percussions
  # Reconnus d'office : percussions, perc, batterie, … (fixés dans le code)
  ajouts: [tambour, tambourin]
```

- **La clé** (`percussion:`) : identifiant interne, en minuscules sans accent. Elle ne change jamais
  (elle relie le code, la base et le fichier).
- **`nom`** : le nom affiché aux musiciens, libre (changer de langue ou d'orthographe = changer `nom:`).
- **Le commentaire « Reconnus d'office »** : les noms d'instruments déjà reconnus par le code
  (`PupitreGuesser`). Ne pas le modifier : le script de vérification le compare au code.
- **`ajouts`** : les noms d'instruments à reconnaître **en plus** dans les noms de fichiers.

Un autre orchestre peut garder son propre fichier hors du module : réglage `'pupitres'` de
`settings.local.php` (§1 bis), vérifié par `tests/pupitres.php chemin/du/fichier.yml`.

### Modifier la liste
1. Éditer `pupitres.yml` :
   - **ajouter un instrument** : compléter `ajouts: [...]` dans le bloc du bon pupitre ;
   - **ajouter un pupitre** : un nouveau bloc, avant `score` ;
     ```yaml
     accordions:
       nom: Accordéons
       ajouts: [accordéon, accordion, bandonéon]
     ```
   - **renommer un pupitre** : changer seulement `nom:` (partitions et musiciens suivent) ;
   - **changer l'ordre** : déplacer le bloc ;
   - **retirer un pupitre ajouté** : supprimer son bloc. Il est supprimé du site s'il n'a ni partition ni
     musicien ; sinon il est gardé (en fin de liste) avec un avertissement, le temps de reclasser.
2. Règles (contrôlées par le script) :
   - les 13 clés reconnues d'office (`flutes` … `other`) restent : le code les utilise ;
   - `score` (Conducteur) puis `other` (Autre) restent les deux derniers ;
   - clé en minuscules (`a-z`, chiffres, `_`), nom non vide et unique ;
   - pas de nom d'instrument déjà reconnu ailleurs, ni écrit deux fois, ni d'une seule lettre ;
   - inutile d'écrire les pluriels en « s », les majuscules ou les accents.
3. Vérifier (dans `partitions/`) :
   ```
   ddev exec php web/modules/custom/partotheque/tests/pupitres.php
   ```
   Doit finir par `… : OK`. Sinon, chaque ligne `KO` dit quoi corriger.
4. Appliquer en local : `ddev drush cr`, puis regarder Gestion > Instruments.
5. Commit, puis déploiement (§3) : la prod s'aligne au passage par `/update.php`, l'import de la
   configuration ou le vidage des caches.

Si le fichier contient une erreur, le site **ne change rien** aux pupitres et affiche un avertissement
(au vidage des caches ou à l'import) : une faute de frappe ne peut pas effacer la liste.

Base existante sans clés (avant le champ `field_cle`) : l'import de la configuration crée le champ, puis
l'alignement retrouve chaque pupitre par son nom et lui attribue sa clé ; rien n'est recréé.

**Renommer** un pupitre ajouté revient à en créer un nouveau : l'ancien est gardé tant qu'il a des
partitions. Reclasser ses partitions (page À valider / Modifier), puis vider les caches.

Après un ajout d'instrument, les partitions « À valider » encore sans pupitre sont relues
automatiquement ; les partitions déjà classées ne changent pas.

---

## 3. Mettre en ligne

### Avant chaque déploiement
```
cd partitions
ddev exec php web/modules/custom/partotheque/tests/pupitres.php   # liste des pupitres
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
vérifications. Les pupitres partent avec la base et sont réalignés sur `pupitres.yml` au premier vidage des caches.

### Mises en ligne suivantes
Suivre [`OVH.md` §2](../OVH.md) : maintenance → FileZilla (**sans** `private/`, `settings.local.php`,
`web/sites/default/files/`, `.ddev/`) → `/update.php` → import de la configuration → vider les caches →
fin de maintenance. L'import et le vidage des caches appliquent `pupitres.yml` : vérifier ensuite
Gestion > Instruments.

### Après le déploiement
- Gestion > Instruments : la liste correspond à `pupitres.yml`, sans avertissement.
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

Site local : http://ohape-partitions.ddev.site:30000
