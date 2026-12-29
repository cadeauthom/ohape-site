# Site OHAPE (Drupal)

Nouveau site de l'OHAPE (orchestre d'harmonie amateur), en remplacement du WordPress de www.ohape.fr.

- `new/` : site public, en test sur new.ohape.fr puis basculé sur www.ohape.fr
- `partitions/` : partothèque réservée aux musiciens (partitions.ohape.fr) — déploiement et liste des pupitres : `partitions/README.md`

Voir `CLAUDE.md` (décisions et conception), `OVH.md` (procédures OVHcloud, propres à l'OHAPE), `partitions/README.md`
(installation de la partothèque, neutre) et `partitions/SECURITY.md` (sécurité et audits).

## Réutiliser la partothèque pour un autre orchestre

Le code ne contient pas l'identité de l'OHAPE : nom, logo, couleur et adresses de contact
se règlent dans `settings.local.php`, jamais versionné (voir `partitions/README.md`,
« Identité de l'orchestre »). La liste des pupitres se choisit à l'installation : harmonie,
orchestre symphonique, brass band, ou un fichier propre (« Pupitres et instruments »).

Le site est en français uniquement ; les textes écrits dans le code sont listés dans
`partitions/TRADUCTION.md`, pour préparer une traduction.

## Licence, auteur et maintenance

- **Licence** : GNU GPL version 2 ou ultérieure (`LICENSE`), comme Drupal.
- **Auteur** : Thomas (ohape91@gmail.com). Copyright (C) 2026 Thomas.
- **Maintenance** : Thomas, pour l'OHAPE (cette ligne change avec la personne qui entretient le site).
- **Nom et logo** : la licence couvre le code, pas le nom « OHAPE » ni son logo, qui restent
  à l'association et ne doivent pas être réutilisés.
