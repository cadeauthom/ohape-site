# Aide de l'archiviste

Mode d'emploi de la partothèque pour les archivistes et les administrateurs.

## Ajouter des partitions

1. Nommez les PDF avec le **titre**, un tiret, puis l’**instrument**.
2. Dans l'onglet « Import », glissez les fichiers dans la zone d’envoi en haut de la page (ou choisissez-les).
   Ils s’affichent ensuite dans le tableau, par pages de 50 lignes (liens de pages en haut du tableau ; les PDF d’une
   même œuvre restent sur la même page). La pastille de l’onglet indique combien de partitions attendent.
3. Vérifiez le titre et le pupitre proposés, puis validez.
4. Dans l'onglet « Programmes », créez ou modifiez le concert et cochez les œuvres de son programme. Les
   musiciens les voient à ce moment-là. Les œuvres sans concert sont affichées en haut de cette page.

Dans les tableaux (Partitions, Programmes, Musiciens, Partages, Pupitres), un clic sur un en-tête marqué ↕ trie
la liste, un second clic l’inverse. Les lignes à égalité gardent l’ordre précédent : triez par titre puis par pupitre,
et chaque pupitre reste rangé par titre.

## Bien nommer les fichiers

Exemples avec la liste de pupitres par défaut (harmonie) :

| Nom du fichier | Titre lu | Pupitre |
|---|---|---|
| Marche slave - Clarinette 1.pdf | Marche slave | Clarinettes |
| Marche slave - Trompette 2 en Sib.pdf | Marche slave | Trompettes |
| Marche slave - Flûte + Hautbois.pdf | Marche slave | Flûtes et Hautbois |
| Marche slave - Violon 1.pdf | Marche slave | – à choisir – |
| Marche slave - Conducteur.pdf | Marche slave | Conducteur |

Le titre est tout ce qui précède l’instrument. Le nom du fichier est montré tel quel aux musiciens : gardez-y les
précisions utiles (Sib, Ut, BC, TC, clé de Fa, « au choix »…).

Les abréviations courantes et les noms anglais sont reconnus (« cl. », « sax alto », « horn »…). Si l’instrument
n’est pas reconnu, le pupitre reste à choisir avant de valider. L’administrateur peut ajouter des instruments et des
pupitres. Une partition sans pupitre revient toujours dans « Import ». Si vous corrigez un titre, il est
retenu pour les prochains envois du même morceau.

Noms d’instruments reconnus, liste complète : page Pupitres du site. L’administrateur y ajoute des noms
(« + Ajouter », clic sur un nom pour le modifier, croix pour le retirer) ; un nom ajouté passe avant les noms par
défaut (marqué ↪ ; le nom par défaut remplacé est barré et marqué ↩, l’infobulle dit où il va), et un clic sur un
nom par défaut le neutralise : il est barré et marqué ⊘, le pupitre sera à choisir. Remplacer, neutraliser ou rétablir un nom par défaut depuis « Personnalisés » demande de confirmer.

## Valider plusieurs lignes d’un coup

Cochez les lignes, ou le titre du groupe pour toutes les prendre. Une barre apparaît : le titre ou le pupitre
choisi s’applique à toutes les lignes cochées. Utilisez ensuite le bouton de validation des lignes cochées. Ce que
vous ne validez pas reste dans « Import ».

## Plusieurs écritures d’une même œuvre

Quand un nouveau titre ressemble beaucoup à une œuvre existante ou à un autre nouveau titre (« Avengers Suite » et
« Avengers », « 10 - Carmen » et « Carmen », une faute de frappe…), son groupe affiche « Même œuvre que … ? ».
« Rattacher à … » range ses partitions sous l’autre titre ; « Garder … » fait l’inverse quand c’est l’autre titre qui
est mal écrit : l’œuvre existante est renommée (ou l’autre groupe passe sous ce titre). Les partitions restent à
valider. Si ce n’est pas la même œuvre, ignorez la proposition.

## Beaucoup de fichiers à la fois

L’administrateur peut déposer les PDF par FTP (FileZilla…) dans le dossier `private/sheets/`. Dans
« Import », cliquez ensuite sur « Ajouter des PDF déposés par FTP ». Les sous-dossiers sont lus et restent en place ;
si le nom d’un fichier ne contient pas le titre (« Marche slave/Clarinette 1.pdf »), le titre est pris dans le nom du
dossier, et le pupitre aussi si besoin (« Marche slave/Clarinettes/1.pdf »). Le dossier est rappelé sous le nom du fichier
dans « Import ».

## Rejouer une œuvre à un autre concert

N’envoyez pas les PDF une deuxième fois. Dans l'onglet « Programmes », cochez l’œuvre dans le programme du
nouveau concert : toutes ses partitions suivent.

## Activer ou désactiver un concert

Les musiciens voient seulement le programme des concerts activés. Après un concert, décochez « Activé » : il
disparaît de leur liste, mais rien n’est supprimé. Vous le voyez toujours (en édition). Une œuvre jouée aussi à un
autre concert activé reste visible.

Un concert sans date est permanent : il n’est jamais rangé dans les concerts passés (les cérémonies, par exemple).

## Œuvre visible sans concert

Une œuvre au programme d’aucun concert activé est cachée aux musiciens. Pour la leur montrer quand même
(répertoire, lecture à vue…), cochez-la dans le tableau « Toutes les œuvres » en bas de l'onglet « Concerts et
œuvres » et choisissez « Rendre visible sans concert ». Les musiciens la trouvent dans « Autres œuvres
disponibles ». « Cacher » la retire, sauf si elle est au programme d’un concert activé.

Ce même tableau ajoute ou retire d’un concert plusieurs œuvres d’un coup : cochez-les (Maj + clic pour une plage),
choisissez le concert, puis « Ajouter au concert » ou « Retirer du concert » ; « Rendre visible sans concert » et
« Cacher » ne demandent pas de concert.

## Vue musicien et édition

Dans les onglets « Partitions » et « Programmes », vous voyez d’abord le site comme un musicien : seulement
les concerts activés et les œuvres visibles, sans les liens de modification. « Passer en édition », dans le
bandeau, montre tout : œuvres cachées, concerts désactivés, liens « Modifier », tableau de toutes les œuvres. Ce
choix ne vaut que pour vous et jusqu’à la déconnexion. Les pages de gestion (« Import », « Liens de
partage »…) montrent toujours tout.

## Liens de partage

Pour donner des partitions à quelqu’un qui n’a pas de compte (chef invité, remplaçant…) : dans l'onglet
« Partitions », cochez-les ou filtrez la liste, puis « Créer un lien de partage ». Choisissez la durée (8 jours par
défaut, jusqu’à minuit du dernier jour) et le nombre de téléchargements (2 par défaut), puis envoyez le lien. Toute personne qui a le lien peut télécharger le zip, sans se connecter.

La liste des liens est dans l'onglet « Partages », avec le contenu de chacun (taille et liste des PDF) :
« Copier » met le lien dans le presse-papiers. Cochez des liens, puis dans la barre du haut : « Prolonger » leur
redonne le nombre de jours choisi (15 au plus) à partir d’aujourd’hui, « Autoriser » le nombre de téléchargements
choisi en plus de ceux déjà faits (un lien épuisé repart), « Supprimer » les efface. Les liens expirés ou épuisés sont effacés
automatiquement, comme ceux qui contiennent une partition supprimée ensuite, et vous pouvez en supprimer un à tout
moment. L’administrateur peut donner ce droit à un musicien (case « Peut créer des liens de partage » de son
compte, dans l'onglet « Musiciens »).

## Corriger ou supprimer

- **Une partition :** liens « Modifier » et « Supprimer » dans l'onglet « Partitions ». Pour en traiter plusieurs,
  cochez-les puis « Modifier la sélection » (titre, pupitres) ou « Supprimer la sélection ». Le PDF est effacé
  aussi, définitivement. Une œuvre qui perd sa dernière partition est supprimée, donc retirée des programmes.
- **Une œuvre :** dans le tableau en bas de l'onglet « Programmes », « Modifier ». La supprimer efface
  aussi toutes ses partitions et leurs PDF, définitivement.
- **Un concert :** dans l'onglet « Programmes ». Au moment de le supprimer, vous choisissez de garder son
  programme ou de supprimer aussi les œuvres et leurs PDF. Une œuvre jouée à un autre concert est toujours gardée.

Un problème ? Écrivez à l'administrateur du site.
