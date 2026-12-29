# Sites Drupal d'un orchestre

Deux sites Drupal 11 séparés, pensés pour un orchestre amateur sur un hébergement mutualisé (sans SSH) :

- `partitions/` : **partothèque**, réservée aux musiciens (par ex. `partitions.exemple.fr`). Présentation :
  [`partitions/README.md`](partitions/README.md) ; installation : [`partitions/INSTALL.md`](partitions/INSTALL.md) ;
  réglages et liste des pupitres : [`partitions/CONFIGURATION.md`](partitions/CONFIGURATION.md) ; sécurité et audits :
  [`partitions/SECURITY.md`](partitions/SECURITY.md).
- `new/` : site public de l'orchestre (en test sur `new.exemple.fr`, puis basculé sur `www.exemple.fr`) — pas encore
  construit.

Voir aussi [`CLAUDE.md`](CLAUDE.md) (décisions et conception) et [`OVH.md`](OVH.md) (procédures sur un mutualisé
OVHcloud : mise en place, déploiement, mises à jour, bascule).

## Réutiliser pour un autre orchestre

Le code ne contient l'identité d'aucun orchestre : nom, logo, couleur, favicon et adresses de contact se
règlent dans `settings.local.php`, jamais versionné (`partitions/CONFIGURATION.md`, « Identité de l'orchestre »). La liste
des pupitres se choisit à l'installation : harmonie, orchestre symphonique, brass band, ou un fichier propre
(« Pupitres et instruments »).

Le site est en français uniquement (le code, la configuration et les URL sont en anglais) ; les textes écrits dans le code sont listés dans
[`partitions/translations/strings-fr.md`](partitions/translations/strings-fr.md), pour préparer une traduction ; l'aide
des archivistes est en Markdown dans [`partitions/help/`](partitions/help/README.md).

Les informations propres à un orchestre (adresses réelles, comptes, relevé de l'hébergement) se gardent hors de git,
par exemple dans un fichier `CLAUDE.local.md` (ignoré par `.gitignore`).

## Licence et auteur

- **Licence** : GNU GPL version 2 ou ultérieure (`LICENSE`), comme Drupal.
- **Auteur** : Thomas (ohape91@gmail.com). Copyright (C) 2026 Thomas.
- **Nom et logo** : la licence couvre le code, pas le nom ni le logo de l'orchestre qui l'utilise.
