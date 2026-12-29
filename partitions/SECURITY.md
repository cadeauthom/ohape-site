# Sécurité — partothèque

Comment la partothèque protège les PDF, comment **lancer les audits** (macOS, Linux ou Windows) et ce que
la dernière revue a trouvé.

Signaler une faille : à l'administrateur du site qui l'héberge, ou à l'auteur du code (Thomas,
`ohape91@gmail.com`). Ne pas la décrire dans une issue publique.

---

## 1. Ce qui protège les PDF

| Protection | Où |
|---|---|
| Site fermé : un anonyme ne voit que la page de connexion (page 403 = connexion) | `config/sync/system.site.yml`, aucune permission pour Anonyme |
| PDF hors de la racine web, servis par Drupal après contrôle d'accès | `private/`, `settings.php` (`file_private_path`) |
| **Une seule règle d'accès** : un musicien ne lit que les partitions **publiées** d'une œuvre au programme d'un **concert activé** | `SheetHooks::mediaAccess()` (`media_access`) |
| La même règle pour le PDF seul, la liste et le zip | accès fichier Drupal, `ViewHooks::postExecute()`, `ZipController` |
| Pages de gestion réservées : toutes les permissions demandées sont requises (`+`) | `partotheque.routing.yml` |
| Jetons CSRF : formulaires Drupal, envoi (`X-CSRF-Token`), zip (champ `token`) | `UploadController`, `ZipController` |
| Envoi : extension `.pdf` **et** contenu PDF, noms nettoyés par Drupal | `UploadController::uploadFile()`, `Drafts::pdf()` |
| HTTPS forcé, HSTS, `Referrer-Policy`, `noindex`, installeur bloqué | `scaffold/htaccess-*.txt` → `web/.htaccess` |
| Zips temporaires dans `private/tmp`, pas dans le `/tmp` du mutualisé | `settings.php` (`file_temp_path`) |
| Pas de journal en base (`dblog` absent), pas de suivi par personne | `config/sync/core.extension.yml` |
| Administrateurs : connexion par lien envoyé par email seulement (réglage `admin_link_only`) ; leur mot de passe est refusé sans être vérifié, même message qu'il soit juste ou faux | `LoginHooks::linkOnly()` |
| **Liens de partage** (seule exception au site fermé) : jeton aléatoire de 256 bits, durée (15 jours max) et nombre de téléchargements limités, compteur mis à jour en une requête (pas de dépassement), page puis bouton POST (les aperçus des messageries ne consomment rien), zip hors de tout accès Drupal (`private://shares`, refusé même à l'admin), effacé par le cron à l'expiration ; création réservée à la permission « Créer des liens de partage » (Administrateur, Archiviste, rôle `sharer`) | `Shares`, `ShareController`, `CronHooks` |

Rôles : **Musicien** (lecture), **Archiviste** (partitions, œuvres, concerts, liens de partage ; pas les comptes),
**Administrateur** (tout). Seul « administer users » permet de créer des comptes ou de changer un rôle.

---

## 2. Lancer les audits

Tout se lance **dans le dossier du projet** (`partitions/`), dans DDEV : mêmes commandes sur macOS, Linux et Windows (WSL2 / Git Bash).
Les outils sont des dépendances de développement (`composer.json`, `require-dev`) : ils ne partent pas en
production, déployée avec `composer install --no-dev`. **Après un `--no-dev`, relancer `ddev composer install`**
pour les retrouver.

### 2.1 À chaque déploiement ou mise à jour (5 minutes)

| Commande | Résultat attendu |
|---|---|
| `ddev exec composer audit` | `No security vulnerability advisories found` |
| `bash scripts/test-access.sh` | `All tests OK.` |
| `ddev exec php web/modules/custom/partotheque/tests/sections.php` | `… : OK` |
| `ddev exec php web/modules/custom/partotheque/tests/guesser.php` | `… OK` |
| `ddev exec vendor/bin/phpstan analyse` | 4 remarques connues (§4), pas de nouvelle |

**`scripts/test-access.sh`** fait de vrais essais HTTP sur le site local : il sauvegarde la base, crée deux
concerts (activé, désactivé), publie deux partitions, crée un musicien, un archiviste et un administrateur de test, vérifie
l'accès anonyme, musicien et archiviste (PDF, liste, zip avec et sans jeton, pages de gestion, entêtes) et, avec
`admin_link_only`, le refus du mot de passe de l'administrateur,
puis **restaure la base dans tous les cas**. Il faut au moins 2 partitions dans la base locale.

Un `composer audit` qui signale une faille : `ddev composer update <paquet> -W`, relancer les audits,
déployer (voir [`INSTALL.md`](INSTALL.md) §2).

### 2.2 Revue approfondie (avant la mise en ligne, puis une fois par an ou après un gros changement)

**Analyse statique (PHPStan + règles Drupal)** — erreurs de code, appels dépréciés :
```
ddev exec vendor/bin/phpstan analyse                 # niveau 1 (phpstan.neon)
ddev exec vendor/bin/phpstan analyse --level=2       # plus strict : surtout des précisions de types
```

**Motifs dangereux et secrets (Semgrep)**, par Docker, sans rien installer :
```
docker run --rm -v "$PWD/web/modules/custom:/src" -w /src semgrep/semgrep \
  semgrep scan --config p/php --config p/secrets --metrics=off
```
Derrière un proxy d'entreprise qui remplace les certificats, monter son certificat racine dans le conteneur
(`-v …/racine.crt:/racine.crt:ro -e REQUESTS_CA_BUNDLE=/racine.crt`).
Sous Windows (PowerShell), remplacer `$PWD` par `${PWD}`.

**Configuration Drupal (module Security Review)** — à n'activer qu'**en local, temporairement** :
```
ddev snapshot --name=avant-security-review
ddev drush en -y security_review
ddev drush secrev
ddev snapshot restore avant-security-review          # désactive le module
ddev drush config:status                             # « No differences » : ne jamais exporter ce module
```

**Style et bonnes pratiques Drupal (Coder)** — non bloquant, utile avant une revue externe :
```
ddev exec vendor/bin/phpcs              # phpcs.xml.dist : Drupal + DrupalPractice
ddev exec vendor/bin/phpcbf             # corrige automatiquement la mise en forme
```

**Scan dynamique (OWASP ZAP)** — application gratuite pour Mac et Windows (zaproxy.org) :
1. `bash scripts/test-access.sh` ne suffit pas à tout trouver : ZAP essaie des injections et des
   contournements sur toutes les pages.
2. Sur une **copie** de la base (`ddev snapshot` avant, `restore` après) : créer un compte Musicien de test.
3. ZAP > Automated Scan sur `http://partotheque.ddev.site:30000`, avec une session connectée
   (Manual Explore puis Active Scan) ; refaire avec un compte Archiviste.
4. Ne jamais lancer de scan actif sur la production (il crée et supprime des données).

**Revue du code par Claude Code** : `/security-review` sur une série de changements avant de les commiter,
`/code-review` pour une relecture générale.

### 2.3 En production (adresse publique, sans risque)

- `/admin/reports/status` du site en ligne, en admin : aucune erreur.
- Entêtes et HTTPS : https://securityheaders.com, https://developer.mozilla.org/observatory,
  https://www.ssllabs.com/ssltest/ (note A attendue).
- En navigation privée : la page d'accueil affiche la connexion ; l'adresse d'un PDF est refusée.
- Alertes de sécurité Drupal : le module `update` écrit à l'adresse réglée dans `settings.local.php`
  (`update.settings`) ; appliquer les mises à jour de sécurité dès leur sortie.

---

## 3. Hors du code (le plus important)

- **Compte de l'hébergeur** : activer la **double authentification**. Ce compte donne accès à tout :
  fichiers, PDF, bases, emails.
- Mots de passe FTP et base de données propres à chaque usage, dans un gestionnaire de mots de passe ;
  `settings.local.php` jamais versionné.
- Compte Drupal `admin` (n° 1) : mot de passe long et unique. Security Review conseille de le bloquer et
  d'administrer avec un compte nominatif ayant le rôle Administrateur : à décider.
- Départ d'un musicien : bloquer le compte (effet immédiat), le supprimer en fin de saison.
- Sauvegardes hors de l'hébergeur : base + `private/sheets/`, et vérifier une restauration de temps en temps
  (`private/shares/` et `private/tmp/` se recréent : inutile de les sauvegarder).

---

## 4. Dernière revue — 27/12/2026

Revue du module (alors nommé autrement, ≈ 4 400 lignes), de la configuration, de `.htaccess` et des réglages,
plus les essais de `scripts/test-access.sh`. **Aucune faille grave.**

Corrigé (commit « Sécurité : HSTS et Referrer-Policy… ») :

| Gravité | Problème | Correctif |
|---|---|---|
| Moyenne | Pas de HSTS | `Strict-Transport-Security` (hors développement local) + `Referrer-Policy: same-origin` |
| Faible à moyenne | Zips créés dans le `/tmp` du mutualisé | `file_temp_path` → `private/tmp` |
| Faible | Virgule dans `_permission` = « l'une des permissions » | `+` : toutes requises |
| Faible | Zip sans jeton CSRF | champ `jeton` vérifié par `ZipController` |

Résultats des outils :
- `composer audit` : aucune vulnérabilité.
- Semgrep (`p/php`, `p/secrets`, 65 règles) : 0 problème.
- Security Review : OK sauf « compte administrateur n° 1 actif » (§3) ; la vérification des entêtes échoue
  en local parce que le site refuse les anonymes (à contrôler en production, §2.3).
- PHPStan niveau 1 : 4 remarques de qualité, sans impact sécurité —
  `FileSystemInterface::basename()` déprécié (`Drafts.php`), `$groupId` « peut-être indéfini »
  (`ImportForm.php`, faux positif), 2 appels `\Drupal::` au lieu de l'injection de dépendances (`ViewHooks.php`).
- Coder : ≈ 220 remarques de style (mise en forme, textes sans `t()`), non bloquantes.

Non couvert : pas de scan ZAP, pas de revue externe (voir §5).

Ajouté depuis cette revue, **à relire à la prochaine** : liens de partage (accès sans compte, `ShareController`,
`Shares`), actions sur plusieurs comptes (`AccountsActionForm`), envoi de PDF sans limite de nombre, vue musicien
(`ViewMode`, contexte de cache `partotheque_view_mode`), ménage des zips par le cron (`CronHooks`).

---

## 5. Revue externe (recommandée avant d'ouvrir le site aux musiciens)

1. **Qui** : un bénévole connaissant Drupal (réseau de l'association, communauté Drupal France) ou un petit
   audit payant (environ une journée). L'équipe sécurité de Drupal ne relit pas le code spécifique d'un site.
2. **Quand** : maintenant que les correctifs du §4 sont faits, sur la copie locale, **avant** d'inviter les musiciens.
3. **À lui fournir** : le dépôt, ce fichier, `README.md`, `INSTALL.md`, `CONFIGURATION.md`, un accès DDEV ou un export de base **anonymisé**
   (noms et emails remplacés), quelques PDF de test (pas de partitions sous droits).
4. **À lui demander** :
   - lire un PDF sans y avoir droit : anonyme, partition non validée, concert désactivé, URL directe, zip ;
   - passer de Musicien à Archiviste ou Administrateur ;
   - envoyer un fichier piégé (faux PDF, nom de fichier malveillant, très gros fichier) ;
   - création de comptes en lot, actions sur plusieurs comptes, liens de connexion, réinitialisation du mot de passe ;
   - **liens de partage** : deviner ou réutiliser un jeton, dépasser le nombre de téléchargements, lire un zip directement ;
   - relecture du module `partotheque` (contrôleurs, formulaires, hooks d'accès).
5. **À recevoir** : une liste de problèmes classés par gravité, avec un moyen de les reproduire ; puis une
   vérification des correctifs. Consigner le résultat au §4.
