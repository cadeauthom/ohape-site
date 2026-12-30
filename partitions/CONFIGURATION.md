# Partothèque — configuration et fonctionnement

Réglages propres à chaque orchestre (identité, liste des pupitres), emplacement des données et fonctionnement
courant du site en ligne. Installation et mises à jour : [`INSTALL.md`](INSTALL.md).

---

## 1. Identité de l'orchestre

Le code partagé ne contient ni nom d'orchestre, ni logo, ni couleur, ni adresse : sans réglage, le site
est neutre (bleu `#2a6f97`, sans logo). Chaque orchestre les règle à l'installation dans **`settings.local.php`**
(modèle : [`scaffold/settings.local.example.php`](scaffold/settings.local.example.php), fin du fichier) :

```php
$settings['partotheque'] = [
  'orchestra' => 'Harmonie de Exemple-sur-Loire',  // bandeau, note sur les données, mot de passe
  'contact' => 'contact@exemple.org',              // page de connexion, emails
  'color' => '#2a6f97',                            // les autres teintes en sont déduites
  'logo' => 'sites/default/files/logo.png',        // depuis web/
  'favicon' => 'sites/default/files/favicon.png',  // icône de l'onglet (ico, png, svg, gif), facultatif
  'host' => 'OVHcloud',                            // note sur les données
  'sections' => 'wind-band',                       // §3 : wind-band, symphony-orchestra, brass-band
  'share_space_gb' => 1,                           // place des zips des liens de partage, en Go (1 par défaut)
  'admin_link_only' => TRUE,                       // administrateurs : connexion par lien envoyé par email seulement
];
$config['system.site']['name'] = 'Partothèque Harmonie de Exemple';   // titre des pages et des emails
$config['system.site']['mail'] = 'site@exemple.org';                  // adresse d'envoi des emails
$config['update.settings']['notification']['emails'] = ['admin@exemple.org'];  // alertes de sécurité
```

- Le **logo** et le **favicon** ne sont pas dans git. En ligne, ils sont dans `web/sites/default/files/` (dossier
  jamais touché par les mises à jour) : le script de déploiement les y envoie depuis `prod/partitions/`, sous le
  nom écrit dans `'logo'` et `'favicon'` (INSTALL.md §1). En local, les mettre dans `web/sites/default/files/`.
  Logo : PNG, JPG, SVG ou WebP, affiché sur 52 px de haut. Favicon : carré, 32 à 64 px ; sans lui, l'icône du thème
  est gardée.
- Les emails envoyés aux musiciens utilisent `[site:name]` et `[partotheque:contact]` : rien à modifier
  dans la configuration.
- Le mot de passe des musiciens ne peut pas contenir le nom de l'orchestre.
- **`admin_link_only`** (conseillé) : les comptes Administrateur (et le compte n° 1) ne se connectent plus avec
  leur mot de passe ; la page de connexion le refuse, sans même le vérifier, et propose « demander un lien de
  connexion » (page `/password`, lien envoyé à l'adresse du compte, valable 24 h, une seule fois). Un mot de passe
  volé ou deviné ne sert donc à rien. Si les emails ne partent plus : passer le réglage à `FALSE`
  (`scripts/deploy-ftp.sh settings`), se connecter, régler l'envoi, puis le remettre à `TRUE`.
- En local, la même chose dans `web/sites/default/settings.local.php` (ignoré par git).

---

## 2. Où vivent les données

Une réinstallation du site (ou une base neuve) ne garde **que ce qui est dans git**. Le reste est perdu
s'il n'est pas sauvegardé.

| Quoi | Où | Dans git ? |
|---|---|---|
| Code (module `partotheque`, thème `partotheque_theme`) | `web/modules/custom/`, `web/themes/custom/` | oui |
| Configuration (types de contenu, champs, vues, rôles…) | `config/sync/` | oui |
| **Listes de pupitres fournies** (§3) | [`web/modules/custom/partotheque/sections/`](web/modules/custom/partotheque/sections/) | **oui** |
| Concerts, œuvres, partitions (fiches), comptes, noms d'instruments ajoutés sur le site | base de données | non |
| PDF des partitions | `private/sheets/` | non (jamais) |
| Zips temporaires et zips des liens de partage | `private/tmp/`, `private/shares/` | non (jetables, effacés par le cron) |
| Identifiants de la base de prod, `hash_salt` | `web/sites/default/settings.local.php` (sur le serveur) | non (jamais) |
| Identité de l'orchestre : nom, contact, couleur, logo, favicon, pupitres (§1) | `settings.local.php` ; logo et favicon dans `web/sites/default/files/` | non (jamais) |

---

## 3. Pupitres et instruments

### Choisir la liste à l'installation
Le réglage `'sections'` (§1) choisit la liste des pupitres de l'orchestre :

| Réglage | Fichier | Pupitres |
|---|---|---|
| `wind-band` (par défaut, harmonie) | [`sections/wind-band.yml`](web/modules/custom/partotheque/sections/wind-band.yml) | Flûtes, Hautbois, Basson, Clarinettes, Saxophones, Trompettes, Cors, Trombones, Basses/Euphoniums, Percussions, Piano, Conducteur, Autre |
| `symphony-orchestra` | [`sections/symphony-orchestra.yml`](web/modules/custom/partotheque/sections/symphony-orchestra.yml) | Violons, Altos, Violoncelles, Contrebasses, Flûtes, Hautbois, Clarinettes, Bassons, Cuivres, Percussions, Conducteur, Autre |
| `brass-band` | [`sections/brass-band.yml`](web/modules/custom/partotheque/sections/brass-band.yml) | Cornets, Bugle, Saxhorns, Euphoniums, Trombones, Tubas, Percussions, Conducteur, Autre |
| chemin d'un fichier, par ex. `sections.yml` | fichier propre, dans le dossier du projet (hors de `web/`), même format | au choix |

Le site s'aligne sur la liste choisie **à chaque vidage des caches** (`/update.php`, « Configuration >
Performance > Vider les caches », `ddev drush cr`) **et après chaque import de configuration**. Une base
neuve retrouve donc tous les pupitres. Choisir la liste **avant d'ajouter des partitions** : en changer
ensuite garde les anciens pupitres qui ont des partitions ou des musiciens (avec un avertissement), le
temps de les reclasser.

### Format d'un fichier
Pour chaque pupitre, dans l'ordre d'affichage du site :

```yaml
low_brass:
  name: Basses/Euphoniums
  instruments: [tuba, euphonium, baritone, alto_horn, double_bass, bass_guitar]
  extra: [hélicon]
```

- **La clé** (`low_brass:`) : identifiant interne, en minuscules sans accent. Ne plus la changer une fois
  le site en service (elle relie la base et le fichier).
- **`name`** : le nom affiché aux musiciens, libre (changer de langue ou d'orthographe = changer `name:`).
- **`instruments`** : les instruments reconnus dans les noms de fichiers qui vont dans ce pupitre (clés
  ci-dessous). Un instrument absent de la liste est quand même repéré (le titre est bien coupé), mais le
  pupitre reste à choisir à la main dans « Import ».
- **`extra`** : d'autres noms à reconnaître dans les noms de fichiers, propres à l'orchestre.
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
| `percussion` | percussions, batterie, timbales, xylophone, caisse claire, claviers, keyboards (au pluriel)… |
| `piano` | piano, pno, clavier, keyboard (au singulier) |
| `synth` | synthé, synthétiseur |
| `organ` | célesta, orgue |
| `harp` | harpe |
| `violin` | violon |
| `viola` | alto (seul), viola |
| `cello` | violoncelle, cello |
| `guitar` | guitare |
| `voice` | chœur, chorale, voix… |
| `extra_parts` | parties additionnelles, parties supplémentaires |

La liste complète est sur la page **Gestion > Pupitres** du site et dans
[`SectionGuesser.php`](web/modules/custom/partotheque/src/SectionGuesser.php) (`INSTRUMENTS`).

### Ajouter des noms d'instruments
- **Sur le site**, page **Gestion > Pupitres**, champ « Personnalisés » du pupitre : effet immédiat, gardé en
  base (jamais effacé par l'alignement), propre à ce site. Un nom personnalisé passe avant les noms par défaut
  (code et fichier) : écrit dans un autre pupitre, il y déplace l'instrument (avertissement, sans blocage) ;
  « -nom » (un clic sur le nom par défaut) le neutralise : l'instrument est repéré, le pupitre reste à choisir.
- **Dans le fichier**, `extra: [...]` du bon pupitre : versionné, partagé, retrouvé après une
  réinstallation. Un nom ajouté sur le site puis recopié dans le fichier n'est pas compté deux fois.

Dans les deux cas : inutile d'écrire les pluriels en « s », les majuscules ou les accents ; un nom d'une seule
lettre ou écrit dans deux pupitres est refusé (dans le fichier, un nom déjà reconnu ailleurs aussi). Les partitions de « Import »
encore sans pupitre sont relues aussitôt ; les partitions déjà classées ne changent pas.

### Modifier ou créer un fichier
1. Partir de la liste fournie la plus proche, copiée dans le dossier du projet (par ex. `sections.yml`),
   et la désigner dans le réglage `'sections'`. Ajouter un pupitre = un nouveau bloc avant `other` ;
   changer l'ordre = déplacer le bloc ; retirer un pupitre = supprimer son bloc (il est supprimé du site
   s'il n'a ni partition ni musicien, sinon gardé en fin de liste avec un avertissement).
2. Vérifier (dans `partitions/`) :
   ```
   ddev exec php web/modules/custom/partotheque/tests/sections.php sections.yml
   ```
   Sans argument, le script vérifie les trois listes fournies. Chaque ligne `KO` dit quoi corriger ; il
   signale aussi les instruments rangés nulle part.
3. Appliquer : `ddev drush cr` en local, puis regarder Gestion > Pupitres ; en prod, vider les caches.

Si le fichier contient une erreur, le site **ne change rien** aux pupitres et affiche un avertissement
(au vidage des caches ou à l'import) : une faute de frappe ne peut pas effacer la liste.

---

## 4. Fonctionnement courant

### Emails
Drupal envoie les emails (liens de connexion, mot de passe oublié, alertes de sécurité) avec la fonction `mail()`
de PHP : rien à installer sur un hébergement mutualisé. L'adresse d'envoi (`system.site.mail`, §1) doit être une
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
Les PDF dans `private/sheets/`. Un zip téléchargé par un musicien est effacé dès la fin du téléchargement ;
ceux des liens de partage (300 Mo au plus chacun, 1 Go en tout par défaut, réglage `share_space_gb` en Go) jusqu'à l'expiration du lien : la page Partages
affiche la place qu'ils occupent. Supprimer une partition supprime aussi les liens qui la contiennent.
