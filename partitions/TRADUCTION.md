# Partothèque : textes en français écrits dans le code

Liste des phrases affichées par la partothèque qui sont écrites en dur en français (module `ohape_partitions`,
thème `ohape`, configuration `config/sync`), pour préparer une traduction. Chemins relatifs à `partitions/`,
`L` = numéro de ligne au moment de l’extraction (27/12/2026, à revérifier si le code a changé).

Seulement les textes visibles sur le site (et dans les deux emails envoyés aux musiciens). Hors liste : les textes
du cœur de Drupal (déjà traduits par le paquet de langue), ceux qui n’apparaissent qu’en coulisses (descriptions de
modules, de tables, de champs sans formulaire), les commentaires du code, les scripts de test, les noms d’instruments
reconnus dans les noms de fichiers et les noms de pupitres de `pupitres.yml` (déjà modifiables via `nom:`).

Pour traduire un jour : entourer ces textes de `t()` / `{% trans %}` / `Drupal.t()`, garder le français comme
langue source ou passer le code en anglais, et fournir un fichier `.po` par langue.

## 1. Interface (module et thème)

### `web/modules/custom/ohape_partitions/ohape_partitions.links.action.yml`

1. L2 : Ajouter une œuvre
2. L8 : Ajouter un concert
3. L13 : Ajouter un musicien
4. L21 : Envoyer les liens de connexion

### `web/modules/custom/ohape_partitions/ohape_partitions.links.menu.yml`

5. L3 : Partitions
6. L8 : Concerts et œuvres
7. L13 : Envoyer des PDF
8. L18 : À valider
9. L23 : Musiciens
10. L28 : Instruments
11. L33 : Aide

### `web/modules/custom/ohape_partitions/ohape_partitions.routing.yml`

12. L5 : Envoyer des partitions
13. L12 : Partitions à valider
14. L19 : PDF du dossier absents de la partothèque
15. L41 : Modifier des partitions
16. L48 : Supprimer des partitions
17. L62 : Envoyer les liens de connexion
18. L69 : Instruments et pupitres
19. L76 : Aide de l’archiviste
20. L83 : Concerts et œuvres

### `web/modules/custom/ohape_partitions/js/envoi.js`

21. L33 : session expirée, reconnectez-vous
22. L37 : erreur du serveur (${response.status})
23. L47 : ${list.length} fichiers choisis : ${max} au maximum par envoi. Rien n’a été envoyé.
24. L64 : ${done} sur ${total} fichiers traités…
25. L71 : ce n’est pas un PDF
26. L77 : déjà dans la partothèque, non ajouté
27. L87 : ${ok} ${ok > 1 ? 'fichiers envoyés' : 'fichier envoyé'}${failed ?
28. L87 : ajoutés
29. L87 : ajouté

### `web/modules/custom/ohape_partitions/js/programme.js`

30. L12 : Chercher une œuvre
31. L13 : Chercher une œuvre

### `web/modules/custom/ohape_partitions/js/valider.js`

32. L25 : ${n} cochée${n > 1 ? 's' : ''}
33. L25 : Aucune cochée
34. L43 : Ne pas changer

### `web/modules/custom/ohape_partitions/js/zip.js`

35. L16 : Tout cocher
36. L26 : Télécharger la sélection (${chosen})
37. L26 : Tout télécharger (${boxes.length})
38. L32 : ${max} partitions au maximum : choisissez un concert ou un pupitre.

### `web/modules/custom/ohape_partitions/src/Brouillons.php`

39. L97 : nom illisible, à renommer sans accents
40. L98 : envoi en cours, réessayez dans un instant
41. L99 : ce n’est pas un PDF
42. L100 : déjà dans la partothèque

### `web/modules/custom/ohape_partitions/src/ComptesBatch.php`

43. L16 : Création des comptes
44. L24 : Envoi des emails
45. L57 : comptes créés.
46. L57 : 1 compte créé.
47. L60 : emails envoyés.
48. L60 : 1 email envoyé.
49. L60 : Le lien est valable 7 jours.
50. L63 : Compte déjà existant, non recréé :
51. L66 : Email non envoyé :
52. L69 : L’opération s’est arrêtée en route. Vérifiez la liste avant de recommencer.

### `web/modules/custom/ohape_partitions/src/Concerts.php`

53. L86 : Pas encore visible par les musiciens :
54. L87 : ">ajoutez-le au programme d’un concert activé</a>.

### `web/modules/custom/ohape_partitions/src/ConcertsBatch.php`

55. L19 : Suppression du concert
56. L65 : La suppression s’est arrêtée en route. Recommencez pour la terminer.
57. L70 : Concert «
58. L70 : » supprimé
59. L71 : $n œuvres
60. L71 : 1 œuvre

### `web/modules/custom/ohape_partitions/src/MotDePasse.php`

61. L17 : Au moins
62. L17 : caractères, avec une minuscule, une majuscule et un chiffre, sans votre prénom, votre nom, votre identifiant ni « ohape ». Évitez un mot de passe déjà utilisé ailleurs.
63. L29 : Le mot de passe doit contenir au moins
64. L29 : caractères.
65. L32 : Le mot de passe doit contenir au moins une minuscule, une majuscule et un chiffre.
66. L35 : Le mot de passe répète trop les mêmes caractères.
67. L42 : Le mot de passe ne doit contenir ni votre prénom, ni votre nom, ni votre identifiant.
68. L47 : Ce mot de passe est trop facile à deviner («

### `web/modules/custom/ohape_partitions/src/PupitresFichier.php`

69. L46 : le fichier est vide ou mal écrit.
70. L52 : « $cle » : il manque « nom: » et « ajouts: » en dessous (avec deux espaces devant).
71. L56 : « $cle » : « ajouts » doit être une liste entre crochets, par ex. [tambour, tambourin].
72. L87 : La clé « $cle » doit être en minuscules sans accent (lettres, chiffres, _), commencer par une lettre.
73. L91 : Le pupitre « $cle » n’a pas de nom (ligne « nom: »).
74. L94 : Le nom « $nom » est donné à deux pupitres ({$noms[$simple]} et $cle).
75. L100 : Le pupitre « $base » est reconnu d’office : il doit rester dans la liste, avec cette clé exacte.
76. L104 : doivent être les deux derniers pupitres.
77. L111 : $cle : « $mot » est trop court pour être reconnu.
78. L115 : $cle : « $mot » est écrit deux fois ({$mots[$simple]} et $cle).
79. L121 : $cle : « $mot » est déjà reconnu dans
80. L138 : Pupitres inchangés : importer la configuration (champ « Clé » manquant), puis vider les caches.
81. L145 : Liste des pupitres illisible, pupitres inchangés :
82. L149 : La liste des pupitres contient des erreurs, pupitres inchangés :
83. L192 : Le pupitre « $nom » n’est plus dans la liste des pupitres mais il est gardé : $partitions partition(s), $musiciens musicien(s). Les reclasser, puis vider les caches.

### `web/modules/custom/ohape_partitions/src/Form/DossierForm.php`

84. L36 : <p>Tous les PDF du dossier sont dans la partothèque.</p>
85. L38 : <p>Ces PDF sont dans le dossier du serveur, par exemple déposés avec FileZilla, mais pas dans la partothèque : personne ne les voit. Ajoutez-les pour les retrouver dans « À valider ».</p>
86. L39 : premiers sur
87. L39 : sont affichés.</p>
88. L47 : Ne peut pas être ajouté :
89. L47 : Peut être ajouté
90. L53 : Fichier
91. L53 : État
92. L59 : Ajouter à « À valider »
93. L61 : Supprimer les fichiers cochés
94. L62 : return confirm('Supprimer définitivement les fichiers cochés ?')
95. L70 : Cochez au moins un fichier.
96. L96 : supprimé
97. L96 : ajouté
98. L99 : $refuses fichiers n’ont pas été ajoutés
99. L99 : 1 fichier n’a pas été ajouté
100. L99 : : voir la colonne État.

### `web/modules/custom/ohape_partitions/src/Form/ImportComptesForm.php`

101. L44 : Ou coller la liste ici
102. L48 : Si un fichier est choisi, c’est lui qui est lu.
103. L52 : Vérifier la liste
104. L57 : <p>Corrigez si besoin, puis créez les comptes. Les lignes décochées sont ignorées.</p>
105. L60 : Créer
106. L60 : Prénom
107. L60 : Identifiant
108. L66 : Créer
109. L71 : Prénom
110. L71 : Identifiant
111. L74 : $label de $who
112. L85 : Envoyer à chacun l’email avec le lien pour choisir son mot de passe
113. L86 : Le lien est valable 7 jours. Décoché, vous pourrez l’envoyer plus tard depuis la page Musiciens.
114. L91 : Créer les comptes
115. L94 : Revenir à la liste
116. L150 : Ce fichier est vide, trop lourd (1 Mo au maximum) ou n’a pas été reçu.
117. L155 : C’est un classeur, pas un CSV. Dans le tableur, faites « Enregistrer sous » et choisissez CSV, ou copiez-collez les trois colonnes ci-dessous.
118. L161 : Choisissez un fichier ou collez une liste.
119. L166 : Aucune personne trouvée dans cette liste.
120. L169 : personnes au maximum à la fois.
121. L189 : A déjà un compte
122. L190 : Email déjà dans la liste
123. L192 : Email à corriger
124. L212 : Aucun compte à créer.
125. L222 : prénom manquant.
126. L228 : cette adresse est déjà utilisée par un autre compte ou une autre ligne.
127. L234 : l’identifiant ne peut contenir que des lettres, des chiffres, des points et des tirets.
128. L237 : l’identifiant «
129. L237 : » est déjà pris.

### `web/modules/custom/ohape_partitions/src/Form/InstrumentsForm.php`

130. L34 : <p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>
131. L35 : <p>Cette liste est fixée par le fichier des pupitres (<code>pupitres.yml</code>) : pour ajouter un pupitre ou un instrument,
132. L36 : demandez à l’administrateur du site. Les changements sont appliqués à la mise en ligne suivante.</p>
133. L40 : Pupitre
134. L40 : Clé
135. L40 : Reconnus d’office
136. L40 : Partitions
137. L41 : Aucun pupitre : videz les caches pour appliquer pupitres.yml.

### `web/modules/custom/ohape_partitions/src/Form/ModifierForm.php`

138. L47 : Titre
139. L63 : Pupitres
140. L65 : Remplace les pupitres actuels. Rien de coché : les pupitres ne changent pas.
141. L69 : Enregistrer
142. L77 : Écrivez le nouveau titre.
143. L80 : Choisissez un titre ou un pupitre.
144. L99 : $n partitions modifiées.
145. L99 : $n partition modifiée.

### `web/modules/custom/ohape_partitions/src/Form/RelanceForm.php`

146. L32 : <p>Tous les comptes actifs se sont déjà connectés.</p>
147. L36 : Comptes jamais connectés
148. L40 : Chacun reçoit un email avec un nouveau lien, valable 7 jours, pour choisir son mot de passe.
149. L44 : Envoyer les emails

### `web/modules/custom/ohape_partitions/src/Form/SelectionTrait.php`

150. L32 : <p>Aucune partition choisie : cochez-en dans la liste (
151. L32 : au maximum).</p>

### `web/modules/custom/ohape_partitions/src/Form/SupprimerForm.php`

152. L33 : Supprimer ces $n partitions ?
153. L33 : Supprimer cette partition ?
154. L37 : Les fichiers PDF seront effacés. Cette action est définitive.
155. L41 : Supprimer
156. L45 : Annuler
157. L78 : $n partitions supprimées.
158. L78 : $n partition supprimée.
159. L79 : Œuvres supprimées :
160. L79 : Œuvre supprimée :

### `web/modules/custom/ohape_partitions/src/Form/ValiderForm.php`

161. L49 : Chercher des PDF déposés dans le dossier
162. L60 : <p>Rien à valider pour le moment.</p><p><a class="button" href="{{ url }}">Envoyer des PDF</a></p>
163. L105 : Enregistrer sans valider
164. L106 : Valider la sélection
165. L108 : Supprimer la sélection
166. L109 : Supprimer définitivement les fichiers cochés ?
167. L118 : premières partitions sur
168. L118 : sont affichées. Les suivantes apparaîtront au fur et à mesure.</p>
169. L126 : Fichier
170. L126 : Titre
171. L126 : Pupitre
172. L174 : <div class="description">Déjà publiée, sans pupitre</div>
173. L177 : Titre
174. L183 : Pupitre
175. L184 : Valider
176. L195 : Cochez au moins une ligne.
177. L206 : Choisissez le pupitre.
178. L246 : Il en reste $left à valider.
179. L248 : 1 partition validée.
180. L248 : @count partitions validées.
181. L249 : 1 fichier supprimé.
182. L249 : @count fichiers supprimés.
183. L250 : Modifications enregistrées.

### `web/modules/custom/ohape_partitions/src/Plugin/Block/CompteBlock.php`

184. L28 : Compte
185. L29 : Se déconnecter

### `web/modules/custom/ohape_partitions/src/Controller/ConcertsController.php`

186. L93 : Choisir les concerts de {{ o.titre }}
187. L103 : Activé
188. L103 : Désactivé, invisible pour les musiciens
189. L103 : Modifier {{ c.nom }}
190. L119 : Modifier {{ o.titre }}

### `web/modules/custom/ohape_partitions/src/Controller/EnvoiController.php`

191. L90 : fichier non reçu, peut-être trop lourd
192. L96 : ce n’est pas un PDF

### `web/modules/custom/ohape_partitions/src/Controller/ZipController.php`

193. L48 : La page a expiré : rechargez-la puis recommencez.
194. L54 : Un zip contient au maximum
195. L54 : partitions. Choisissez un concert ou un pupitre.
196. L65 : Sans titre
197. L68 : Le fichier de «
198. L68 : » est introuvable. Prévenez l’archiviste.
199. L78 : Aucune partition à télécharger.
200. L81 : Cette sélection est trop lourde (300 Mo au maximum). Choisissez un concert ou un pupitre.
201. L99 : Le zip n’a pas pu être créé. Réessayez avec moins de partitions.

### `web/modules/custom/ohape_partitions/src/Hook/ConcertHooks.php`

202. L44 : Modifier le concert
203. L44 : Ajouter un concert
204. L48 : Laissez vide pour un programme permanent, comme les cérémonies.
205. L51 : Programme
206. L55 : Cochez les œuvres jouées. Une œuvre peut être au programme de plusieurs concerts.
207. L55 : Aucune œuvre pour le moment : elles apparaissent ici après validation des partitions.
208. L84 : (aussi au programme de :
209. L91 : Supprimer le concert «
210. L92 : <p>Cette action est définitive. Pour seulement cacher le concert aux musiciens, désactivez-le.</p>
211. L96 : Que faire du programme ?
212. L98 : Garder les œuvres et leurs partitions
213. L99 : Supprimer aussi le programme :
214. L99 : œuvres
215. L99 : 1 œuvre
216. L103 : Les musiciens ne les verront plus, sauf au programme d’un autre concert activé.
217. L106 : <details open><summary>Seront supprimées si vous supprimez le programme</summary><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul></details>
218. L113 : <p>Toujours gardées, car jouées à un autre concert :</p><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul>

### `web/modules/custom/ohape_partitions/src/Hook/FormHooks.php`

219. L27 : Gère tout, y compris les comptes.
220. L28 : Consulte les partitions, les envoie et gère les œuvres et les concerts.
221. L29 : Consulte et télécharge les partitions.
222. L45 : Enregistrer
223. L73 : Titre
224. L76 : Change l’œuvre de cette partition seulement. Pour renommer l’œuvre, passez par la page Concerts et œuvres.
225. L95 : Écrivez le nouveau titre.
226. L128 : Identifiant
227. L129 : Laissez vide pour utiliser le prénom : « marie ». S’il est déjà pris, ce sera « mariem », puis « mariema », puis « mariemartin ».
228. L139 : Envoyer un email avec un lien pour choisir son mot de passe
229. L142 : Créer le compte
230. L157 : Indiquez un prénom ou un identifiant.
231. L208 : Identifiant
232. L223 : Envoyer un email pour changer le mot de passe
233. L255 : Email envoyé à
234. L258 : L’email n’a pas pu être envoyé.
235. L271 : Rôle

### `web/modules/custom/ohape_partitions/src/Hook/LoginHooks.php`

236. L17 : Identifiant
237. L28 : L’orchestre
238. L28 : L’association

### `web/modules/custom/ohape_partitions/src/Hook/MenageHooks.php`

239. L61 : L’œuvre « $titre » n’a plus de partition : elle a été supprimée.
240. L83 : Supprimer la partition «
241. L86 : <p>Le fichier PDF sera effacé. Cette action est définitive.</p>{% if titres %}<p><strong>Cette œuvre n’aura plus de partition et sera supprimée aussi :</strong> {{ titres|join(", ") }}.</p>{% endif %}
242. L115 : Supprimer l’œuvre «
243. L118 : <p>{% if n %}<strong>{{ n > 1 ? n ~ " partitions (PDF) seront supprimées" : "1 partition (PDF) sera supprimée" }} avec elle.</strong> {% endif %}Cette action est définitive.</p>{% if concerts %}<p>Elle est au programme de : {{ concerts|join(", ") }}. Pour la retirer d’un concert sans la supprimer, décochez-la dans son programme.</p>{% endif %}
244. L137 : Bloquer le compte : plus d’accès, compte conservé
245. L140 : Supprimer le compte et ses données personnelles (les partitions ajoutées restent)

### `web/modules/custom/ohape_partitions/src/Hook/ViewHooks.php`

246. L139 : Supprimer
247. L139 : Supprimer {{ nom }} (lecteur d’écran)
248. L183 : <a>Indiquez votre pupitre</a> dans votre compte pour voir directement vos partitions.
249. L183 : Télécharger (zip)
250. L183 : Modifier la sélection
251. L183 : Supprimer la sélection
252. L207 : Tous les concerts
253. L225 : Titre
254. L226 : Tous les titres
255. L233 : Tous les pupitres

### `web/themes/custom/ohape/js/theme.js`

256. L23 : Thème : ${MODES[mode]}

### `web/themes/custom/ohape/templates/page.html.twig`

257. L7 : Partothèque

## 2. Textes longs

### Aide de l’archiviste : `web/modules/custom/ohape_partitions/src/Controller/AideController.php` (L27-L85)

258. Ajouter des partitions
259. Nommez les PDF avec le <strong>titre</strong>, un tiret, puis l’<strong>instrument</strong>.
260. Allez dans <a href="{{ envoi }}">Envoyer des PDF</a> et choisissez les fichiers, {{ max }} au maximum. Un ou deux morceaux à la fois, c’est l’idéal.
261. Dans <a href="{{ valider }}">À valider</a>, vérifiez le titre et le pupitre proposés, puis validez.
262. Dans <a href="{{ concerts }}">Concerts et œuvres</a>, créez ou modifiez le concert et cochez les œuvres de son programme. Les musiciens les voient à ce moment-là. Les œuvres sans concert sont affichées en haut de cette page.
263. Bien nommer les fichiers
264. Nom du fichier
265. Titre lu
266. Pupitre
267. Marche slave - Clarinette 1.pdf
268. Marche slave
269. Clarinettes
270. Marche slave - Bariton BC clé Fa.pdf
271. Basses/Euphoniums
272. Marche slave - Flûte + Hautbois.pdf
273. Flûtes et Hautbois
274. Marche slave - Conducteur.pdf
275. Conducteur
276. Le titre est tout ce qui précède l’instrument. Le nom du fichier est montré tel quel aux musiciens : gardez-y les précisions utiles (Sib, Ut, BC, TC, clé de Fa, « au choix »…).
277. Les abréviations courantes et les noms anglais sont reconnus (« cl. », « sax alto », « horn »…). Si l’instrument n’est pas reconnu, le pupitre reste à choisir avant de valider. L’administrateur peut ajouter des instruments et des pupitres. Une partition sans pupitre revient toujours dans « À valider ». Si vous corrigez un titre, il est retenu pour les prochains envois du même morceau.
278. Tous les noms d’instruments reconnus
279. Noms reconnus
280. Valider plusieurs lignes d’un coup
281. Cochez les lignes, ou le titre du groupe pour toutes les prendre. Une barre apparaît : le titre ou le pupitre choisi s’applique à toutes les lignes cochées. Utilisez ensuite le bouton de validation des lignes cochées. Ce que vous ne validez pas reste dans « À valider ».
282. Beaucoup de fichiers à la fois
283. L’administrateur peut déposer les PDF avec FileZilla dans le dossier <code>private/partitions/</code>. Dans « À valider », cliquez ensuite sur « Chercher des PDF déposés dans le dossier » pour les ajouter.
284. Rejouer une œuvre à un autre concert
285. N’envoyez pas les PDF une deuxième fois. Dans <a href="{{ concerts }}">Concerts et œuvres</a>, cochez l’œuvre dans le programme du nouveau concert : toutes ses partitions suivent.
286. Activer ou désactiver un concert
287. Les musiciens voient seulement le programme des concerts activés. Après un concert, décochez « Activé » : il disparaît de leur liste, mais rien n’est supprimé. Vous le voyez toujours. Une œuvre jouée aussi à un autre concert activé reste visible.
288. Un concert sans date est permanent : il n’est jamais rangé dans les concerts passés (les cérémonies, par exemple).
289. Corriger ou supprimer
290. <strong>Une partition :</strong> liens « Modifier » et « Supprimer » dans <a href="{{ partitions }}">Partitions</a>. Pour en traiter plusieurs, cochez-les puis « Modifier la sélection » (titre, pupitres) ou « Supprimer la sélection ». Le PDF est effacé aussi, définitivement. Une œuvre qui perd sa dernière partition est supprimée, donc retirée des programmes.
291. <strong>Une œuvre :</strong> dans le tableau en bas de <a href="{{ concerts }}">Concerts et œuvres</a>, « Modifier ». La supprimer efface aussi toutes ses partitions et leurs PDF, définitivement.
292. <strong>Un concert :</strong> dans <a href="{{ concerts }}">Concerts et œuvres</a>. Au moment de le supprimer, vous choisissez de garder son programme ou de supprimer aussi les œuvres et leurs PDF. Une œuvre jouée à un autre concert est toujours gardée.
293. Un problème ? Écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>.

### Note RGPD de la page de connexion : `web/modules/custom/ohape_partitions/src/Hook/LoginHooks.php` (L23-L32)

294. Accès réservé aux musiciens{% if orchestre %} de l’orchestre {{ orchestre }}{% endif %}. Pour obtenir un compte ou de l’aide : <a href="mailto:{{ contact }}">{{ contact }}</a>.
295. Vos données personnelles
296. {{ orchestre ? 'L’orchestre ' ~ orchestre : 'L’association' }} enregistre votre prénom, votre nom, votre pupitre si vous l’indiquez, votre identifiant, votre adresse email, votre mot de passe (sous forme hachée, donc illisible) ainsi que les dates de votre dernière connexion et de votre dernière visite. Ces données servent uniquement à donner aux adhérents l’accès aux partitions et à repérer les comptes inutilisés.
297. Le site compte combien de fois chaque partition est téléchargée, sans enregistrer par qui. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige. Le seul cookie utilisé sert à rester connecté.
298. Votre compte est conservé pendant votre adhésion, puis bloqué et supprimé. Pour consulter, corriger ou faire supprimer vos données, écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>. Vous pouvez aussi adresser une réclamation à la CNIL.

## 3. Configuration (`config/sync`)

### `config/sync/block.block.ohape_compte.yml`

299. L17 : Compte

### `config/sync/block.block.ohape_menu.yml`

300. L19 : Gestion

### `config/sync/field.field.media.partition.field_oeuvre.yml`

301. L13 : Œuvre

### `config/sync/field.field.media.partition.field_pupitres.yml`

302. L13 : Pupitres
303. L14 : Laisser vide pour les déduire du nom de fichier.

### `config/sync/field.field.node.oeuvre.field_concerts.yml`

304. L13 : Concerts

### `config/sync/field.field.node.oeuvre.field_noms_fichiers.yml`

305. L12 : Titres reconnus dans les noms de fichiers
306. L13 : Rempli automatiquement à l’envoi : un fichier portant l’un de ces titres est rattaché à cette œuvre.

### `config/sync/field.field.taxonomy_term.concert.field_actif.yml`

307. L12 : Activé
308. L13 : Les musiciens voient le programme de ce concert.

### `config/sync/field.field.taxonomy_term.concert.field_date.yml`

309. L14 : Date

### `config/sync/field.field.user.user.field_prenom.yml`

310. L13 : Prénom

### `config/sync/field.field.user.user.field_pupitre.yml`

311. L14 : Pupitre
312. L15 : La liste des partitions s’ouvre directement sur ce pupitre. Vous pourrez toujours voir les autres.

### `config/sync/media.type.partition.yml`

313. L6 : Partition

### `config/sync/node.type.oeuvre.yml`

314. L5 : Œuvre

### `config/sync/system.site.yml`

315. L5 : Partothèque

### `config/sync/taxonomy.vocabulary.concert.yml`

316. L5 : Concert

### `config/sync/views.view.musiciens.yml`

317. L12 : Musiciens
318. L25 : Musiciens
319. L33 : Prénom
320. L55 : Identifiant
321. L65 : Pupitre
322. L85 : Rôle
323. L96 : Accès
324. L110 : Dernière connexion
325. L129 : Modifier

### `config/sync/views.view.partitions.yml`

326. L17 : Partitions
327. L30 : Partitions
328. L40 : Titre
329. L51 : Pupitre
330. L66 : Fichier
331. L76 : Téléchargements
332. L86 : Modifier
333. L154 : Concert
334. L175 : Pupitre
335. L206 : Œuvre

### `config/sync/user.role.*.yml`

336. label : Musicien
337. label : Archiviste
338. label : Administrateur

### `config/sync/user.mail.yml (password_reset, register_admin_created)`

339. subject : Votre mot de passe – [site:name]
340. body : Bonjour,
341. body : Voici un lien pour choisir un nouveau mot de passe sur [site:name]. Il est valable 7 jours et utilisable une seule fois :
342. body : Votre identifiant : [user:name]
343. body : Si vous n’avez rien demandé, ignorez cet email : votre mot de passe actuel reste valable.
344. body : Une question ? Écrivez à [partotheque:contact].
345. subject : Votre accès – [site:name]
346. body : Un compte a été créé pour vous sur [site:name].
347. body : Choisissez votre mot de passe avec ce lien, valable 7 jours et utilisable une seule fois :
348. body : Ensuite, connectez-vous ici : [site:login-url]
