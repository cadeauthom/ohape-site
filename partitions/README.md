# Partothèque

Site Drupal 11 réservé aux musiciens d'un orchestre (par exemple `partitions.exemple.org`) : chacun se connecte
avec son compte et télécharge les partitions des concerts en cours. Le code ne contient l'identité d'aucun
orchestre : nom, logo, couleur, contact et liste des pupitres se règlent à l'installation
([`CONFIGURATION.md`](CONFIGURATION.md)).

---

## Ce que fait le site

- **Musiciens** : liste des partitions filtrée par concert, œuvre et pupitre (pupitre du compte présélectionné),
  PDF un par un ou en zip ; une ligne « Rien pour ce pupitre » signale une œuvre sans partition pour eux.
  Ils ne voient que les œuvres au programme d'un concert activé, ou rendues visibles sans concert.
- **Archivistes** : page « Import » (envoi des PDF, titre et pupitre lus dans le nom du fichier, validation ;
  titres proches repérés pour rattacher les PDF d'une même œuvre), concerts et programmes, modification et
  suppression par lot, **liens de partage** (zip téléchargeable sans compte, 8 jours par défaut, 15 au plus, prolongeables, nombre
  de téléchargements limité). Ils voient la liste et les concerts **comme un musicien** par défaut ; « Passer en
  édition » montre tout, avec les liens de modification. Mode d'emploi : [`help/fr/archiviste.md`](help/fr/archiviste.md).
- **Administrateur** : comptes (création en lot, liens de connexion, blocage, suppression, plusieurs à la fois),
  noms d'instruments propres à l'orchestre.
- **Vie privée** : pas de journal, pas de statistiques par personne (seulement un nombre de téléchargements par
  partition), aucune ressource externe, un seul cookie (la session). Site fermé aux anonymes, non indexé.

Rôles : **Musicien**, **Archiviste**, **Administrateur**, un seul par compte ; plus **Partage**, qu'on ajoute à un
musicien par la case « Peut créer des liens de partage » de son compte (l'archiviste et l'administrateur ont déjà
ce droit) ; noms machine : `musician`, `archivist`, `administrator`, `sharer`. Drupal impose aussi « anonyme » et « authentifié », qui n'ont aucun droit en propre.

---

## Documentation

- [`INSTALL.md`](INSTALL.md) : prérequis, installation, mise à jour du site en ligne (`scripts/deploy-ftp.sh`),
  développement local (DDEV).
- [`CONFIGURATION.md`](CONFIGURATION.md) : identité de l'orchestre, où vivent les données, pupitres et instruments,
  fonctionnement courant (emails, cron, place occupée).
- [`SECURITY.md`](SECURITY.md) : sécurité et audits.
- [`help/`](help/README.md) : mode d'emploi des archivistes et administrateurs.
- [`translations/`](translations/README.md) : textes français écrits dans le code, pour préparer une traduction.
- [`../OVH.md`](../OVH.md) : préparation de l'hébergement chez OVHcloud (base, sous-domaine, PHP, SSL, emails).

---

## Licence et auteur

Code sous licence **GNU GPL version 2 ou ultérieure**, comme Drupal (texte : [`LICENSE`](LICENSE)).
Auteur : Thomas (`ohape91@gmail.com`). La licence couvre le code, pas le nom ni le logo de l'orchestre qui
l'utilise.
