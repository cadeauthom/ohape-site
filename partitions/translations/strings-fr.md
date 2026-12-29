# Partothèque : textes français écrits dans le code

Ce fichier est simplement **la liste des textes français écrits dans le code de la partothèque**, c'est-à-dire
dans ce qui a été ajouté à Drupal pour ce site : module `partotheque`, thème `partotheque_theme` et configuration
`config/sync`. Drupal lui-même n'est pas concerné : ses textes sont traduits par ses paquets de langue.

À quoi sert la liste : **préparer une traduction** du site. Elle dit quels textes il faudra rendre traduisibles et
où les trouver, sans avoir à relire tout le code.

Chemins relatifs à `partitions/`, `L` = numéro de ligne au moment de l’extraction (29/12/2026, à
revérifier si le code a changé).

Seulement les textes visibles sur le site (et dans les deux emails envoyés aux musiciens). Hors liste : les textes
du cœur de Drupal (déjà traduits par le paquet de langue), ceux qui n’apparaissent qu’en coulisses (descriptions de
modules, de tables, de champs sans formulaire), les commentaires du code, les scripts de test, les noms d’instruments
reconnus dans les noms de fichiers et les noms de pupitres des fichiers de pupitres (déjà modifiables via `name:`).
L'aide de l'archiviste se traduit à part, dans [`../help/`](../help/README.md).

Pour traduire un jour : entourer ces textes de `t()` / `{% trans %}` / `Drupal.t()`, le code (identifiants, configuration, adresses) est
déjà en anglais, seuls ces textes sont en français ; fournir un fichier `.po` par langue.

## 1. Interface (module et thème)

### `web/modules/custom/partotheque/partotheque.links.action.yml`

1. L2 : Ajouter une œuvre
2. L8 : Ajouter un concert
3. L13 : Ajouter un musicien
4. L17 : Ajouter plusieurs musiciens
5. L21 : Envoyer les liens de connexion

### `web/modules/custom/partotheque/partotheque.links.menu.yml`

6. L3 : Partitions
7. L9 : Programmes
8. L16 : Import
9. L22 : Musiciens
10. L28 : Partages
11. L34 : Pupitres

### `web/modules/custom/partotheque/partotheque.permissions.yml`

12. L2 : Créer des liens de partage

### `web/modules/custom/partotheque/partotheque.routing.yml`

13. L11 : Import
14. L19 : PDF du dossier absents de la partothèque
15. L41 : Modifier des partitions
16. L48 : Supprimer des partitions
17. L55 : Ajouter plusieurs musiciens
18. L62 : Envoyer les liens de connexion
19. L69 : Pupitres
20. L77 : Programmes
21. L95 : Créer un lien de partage
22. L102 : Partages
23. L110 : Partitions partagées
24. L130 : Plusieurs comptes

### `web/modules/custom/partotheque/js/accounts.js`

25. L14 : Tout cocher
26. L22 : Cochez des comptes dans la liste.

### `web/modules/custom/partotheque/js/upload.js`

27. L31 : connexion interrompue
28. L33 : session expirée, reconnectez-vous
29. L34 : fichier trop lourd
30. L37 : erreur du serveur (${response.status})
31. L59 : ${done} sur ${total} fichiers traités…
32. L66 : ce n’est pas un PDF
33. L67 : fichier trop lourd
34. L72 : déjà dans la partothèque, non ajouté
35. L72 : erreur
36. L82 : ${ok} ${ok > 1 ? 'fichiers envoyés' : 'fichier envoyé'}${failed ? `, ${failed} non ${failed > 1 ? 'ajoutés' : 'ajouté'} :` : '.'}

### `web/modules/custom/partotheque/js/sections.js`

37. L47 : Confirmer
38. L51 : Annuler
39. L72 : Neutralisé : cliquer pour le rétablir
40. L73 : Cliquer pour neutraliser
41. L73 : Remplacé : va dans {pupitre}
42. L95 : Cliquer pour modifier
43. L109 : Retirer {nom} (lecteur d’écran)
44. L113 : Retirer « {nom} » : il ira de nouveau dans {pupitre} ?
45. L139 : « {nom} » est trop court pour être reconnu.
46. L153 : « {nom} » est déjà personnalisé dans {pupitre} : retirez-le de là-bas d’abord.
47. L158 :  « {nom} » ira de nouveau dans {pupitre}.
48. L161 : « {nom} » est déjà neutralisé.
49. L165 : Neutraliser « {nom} » ? L’instrument sera repéré, le pupitre à choisir.
50. L183 : « {nom} » est neutralisé : le reconnaître désormais dans {pupitre} ?
51. L183 : « {nom} » est reconnu par défaut dans {pupitre} : le reconnaître désormais dans {pupitre} ?
52. L189 : Remplacer « {nom} » par « {nom} » ?
53. L252 : + Ajouter
54. L253 : Ajouter un nom personnalisé : {pupitre} (lecteur d’écran)
55. L276 : « {nom} » est rétabli.
56. L279 : « {nom} » est personnalisé dans un autre pupitre : retirez-le de là-bas d’abord.

### `web/modules/custom/partotheque/js/pieces.js`

57. L16 : Cochez des œuvres dans le tableau.

### `web/modules/custom/partotheque/js/shares.js`

58. L12 : Copié
59. L13 : Copier
60. L39 : Cochez des liens dans le tableau.

### `web/modules/custom/partotheque/js/program.js`

61. L12 : Chercher une œuvre
62. L13 : Chercher une œuvre

### `web/modules/custom/partotheque/js/import.js`

63. L41 : ${n} cochée${n > 1 ? 's' : ''}
64. L41 : Aucune cochée
65. L59 : Ne pas changer
66. L71 : Nouveau titre
67. L72 : Nouveau titre

### `web/modules/custom/partotheque/js/zip.js`

68. L17 : Tout cocher
69. L27 : Télécharger la sélection (${chosen})
70. L27 : Tout télécharger (${boxes.length})
71. L30 : Créer un lien de partage (${chosen})
72. L30 : Créer un lien de partage (${boxes.length})
73. L37 : ${max} partitions au maximum : choisissez un concert ou un pupitre.

### `web/modules/custom/partotheque/src/Drafts.php`

74. L112 : nom illisible, à renommer sans accents
75. L113 : envoi en cours, réessayez dans un instant
76. L114 : ce n’est pas un PDF
77. L115 : déjà dans la partothèque

### `web/modules/custom/partotheque/src/AccountsBatch.php`

78. L16 : Création des comptes
79. L24 : Envoi des emails
80. L59 : comptes créés.
81. L59 : 1 compte créé.
82. L62 : emails envoyés.
83. L62 : 1 email envoyé.
84. L62 : Le lien est valable 7 jours.
85. L65 : Compte déjà existant, non recréé :
86. L68 : Email non envoyé :
87. L71 : L’opération s’est arrêtée en route. Vérifiez la liste avant de recommencer.

### `web/modules/custom/partotheque/src/Concerts.php`

88. L47 : (permanent)
89. L47 : – désactivé
90. L101 : Pas encore visible par les musiciens :
91. L102 : . Pour cela,
92. L102 : ">ajoutez-le au programme d’un concert activé ou rendez-le visible</a>.

### `web/modules/custom/partotheque/src/ConcertsBatch.php`

93. L19 : Suppression du concert
94. L65 : La suppression s’est arrêtée en route. Recommencez pour la terminer.
95. L70 : Concert «
96. L70 : » supprimé
97. L71 : , avec
98. L71 : $n œuvres
99. L71 : 1 œuvre
100. L71 : et
101. L71 : $p partitions
102. L71 : $p partition

### `web/modules/custom/partotheque/src/PasswordRules.php`

103. L24 :  caractères minimum, dont a-z, A-Z et 0-9. Ni prénom, ni nom, ni identifiant
104. L25 : , ni « $orchestra »
105. L36 : Le mot de passe doit contenir au moins
106. L36 : caractères.
107. L39 : Le mot de passe doit contenir au moins une minuscule, une majuscule et un chiffre.
108. L42 : Le mot de passe répète trop les mêmes caractères.
109. L47 : Le mot de passe ne doit contenir ni votre prénom, ni votre nom, ni votre identifiant.
110. L53 : Ce mot de passe est trop facile à deviner («

### `web/modules/custom/partotheque/src/Shares.php`

111. L56 : Le dossier des liens de partage ne peut pas être créé.
112. L61 : Les liens de partage occupent déjà toute la place prévue (
113. L61 : ) : supprimez-en dans « Partages ».
114. L75 : Ce zip dépasserait la place prévue pour les liens de partage (
115. L75 : ) : supprimez des liens dans « Partages » ou partagez moins de partitions.
116. L133 :  Go (unité de place)

### `web/modules/custom/partotheque/src/SectionsFile.php`

117. L64 : fichier introuvable : $path
118. L68 : le fichier est vide ou mal écrit.
119. L74 : « {clé} » : il manque « name: », « instruments: » et « extra: » en dessous (avec deux espaces devant).
120. L78 : « $key » : « $field » doit être une liste entre crochets, par ex. [tambour, tambourin].
121. L133 : La clé « $key » doit être en minuscules sans accent (lettres, chiffres, _), commencer par une lettre.
122. L137 : Le pupitre « $key » n’a pas de nom (ligne « name: »).
123. L140 : Le nom « $name » est donné à deux pupitres ({$names[$simple]} et $key).
124. L145 : $key : l’instrument « $instrument » n’existe pas (clés possibles :
125. L148 : L’instrument « $instrument » est dans deux pupitres ({$places[$instrument]} et $key).
126. L154 : Le pupitre «
127. L154 : » (fourre-tout) est obligatoire et doit être le dernier.
128. L162 : $key : « $word » est trop court pour être reconnu.
129. L166 : $key : « $word » est écrit deux fois ({$words[$simple]} et $key).
130. L170 : $key : « $word » est déjà reconnu dans
131. L199 : Pupitres inchangés : importer la configuration (champ « Clé » manquant), puis vider les caches.
132. L206 : Liste des pupitres illisible, pupitres inchangés :
133. L210 : La liste des pupitres contient des erreurs, pupitres inchangés :
134. L255 : Le pupitre « $name » n’est plus dans la liste des pupitres mais il est gardé : $sheets partition(s), $musicians musicien(s). Les reclasser, puis vider les caches.

### `web/modules/custom/partotheque/src/Titles.php`

135. L39 : Œuvres existantes
136. L39 : + Nouveau titre…

### `web/modules/custom/partotheque/src/Zip.php`

137. L45 : Un zip contient au maximum
138. L45 : partitions. Choisissez un concert ou un pupitre.
139. L55 : Sans titre
140. L56 : Partition
141. L58 : Le fichier de «
142. L58 : » est introuvable. Prévenez l’archiviste.
143. L68 : Aucune partition à télécharger.
144. L71 : Cette sélection est trop lourde (300 Mo au maximum). Choisissez un concert ou un pupitre.
145. L81 : Le zip n’a pas pu être créé. Réessayez avec moins de partitions.

### `web/modules/custom/partotheque/src/Form/AccountsActionForm.php`

146. L24 : Envoyer le lien de connexion
147. L25 : Bloquer
148. L26 : Débloquer
149. L27 : Supprimer
150. L60 : compte principal de l’administrateur
151. L61 : votre propre compte
152. L62 : compte bloqué
153. L63 : pas d’adresse email
154. L64 : déjà bloqué
155. L65 : déjà actif
156. L82 : Envoyer le lien de connexion à $n compte(s) ?
157. L83 : Bloquer $n compte(s) ?
158. L84 : Débloquer $n compte(s) ?
159. L85 : Supprimer $n compte(s) ?
160. L86 : Action inconnue
161. L92 : Chacun reçoit un email avec un lien valable 7 jours pour se connecter et choisir son mot de passe. Son mot de passe actuel reste valable tant qu’il n’en choisit pas un autre.
162. L93 : Ces personnes ne peuvent plus se connecter, dès maintenant. Leur compte est gardé : vous pourrez le débloquer.
163. L94 : Ces personnes peuvent de nouveau se connecter, avec leur mot de passe habituel.
164. L95 : Les comptes et les données personnelles (prénom, nom, email, pupitre) sont effacés définitivement. Pour seulement couper l’accès, bloquez plutôt.
165. L101 : Confirmer
166. L112 : Aucun des comptes cochés n’est concerné :
167. L112 : Aucun compte choisi : cochez-en dans la liste des musiciens.
168. L113 : Revenir à la liste
169. L124 : Non concernés :
170. L149 : compte(s)
171. L149 : bloqué(s).
172. L149 : débloqué(s).

### `web/modules/custom/partotheque/src/Form/FolderForm.php`

173. L36 : <p>Tous les PDF du dossier sont dans la partothèque.</p>
174. L38 : <p>Ces PDF sont dans le dossier du serveur, par exemple déposés avec FileZilla, mais pas dans la partothèque : personne ne les voit. Ajoutez-les pour les retrouver dans « À valider ».</p>
175. L39 : premiers sur
176. L39 : sont affichés.</p>
177. L47 : Ne peut pas être ajouté :
178. L47 : Peut être ajouté
179. L53 : Fichier
180. L53 : Taille
181. L53 : État
182. L59 : Ajouter à « À valider »
183. L61 : Supprimer les fichiers cochés
184. L62 : return confirm('Supprimer définitivement les fichiers cochés ?')
185. L70 : Cochez au moins un fichier.
186. L96 : $done fichiers
187. L96 : 1 fichier
188. L96 : supprimé
189. L96 : ajouté
190. L99 : $refused fichiers n’ont pas été ajoutés
191. L99 : 1 fichier n’a pas été ajouté
192. L99 : : voir la colonne État.

### `web/modules/custom/partotheque/src/Form/ImportAccountsForm.php`

193. L39 : Fichier
194. L40 : Classeur (.xlsx, .ods : première feuille), CSV ou texte.
195. L44 : Ou coller la liste ici
196. L47 : Marie Martin marie.martin@exemple.fr\nJean Dupont jean.dupont@exemple.fr
197. L48 : Si un fichier est choisi, c’est lui qui est lu.
198. L52 : Vérifier la liste
199. L57 : <p>Corrigez si besoin, puis créez les comptes. Les lignes décochées sont ignorées.</p>
200. L60 : Créer
201. L60 : Prénom
202. L60 : Nom
203. L60 : Email
204. L60 : Identifiant
205. L60 : Remarque
206. L63 : ligne
207. L66 : Créer
208. L71 : Prénom
209. L71 : Nom
210. L71 : Email
211. L71 : Identifiant
212. L74 : {libellé} de {qui}
213. L85 : Envoyer à chacun l’email avec le lien pour choisir son mot de passe
214. L86 : Le lien est valable 7 jours. Décoché, vous pourrez l’envoyer plus tard depuis la page Musiciens.
215. L91 : Créer les comptes
216. L94 : Revenir à la liste
217. L111 : Format de la liste
218. L112 : Une personne par ligne, avec trois colonnes : <strong>prénom</strong>, <strong>nom</strong>, <strong>email</strong>.
219. L113 : Prénom;Nom;Email
220. L114 : Marie;Martin;marie.martin@exemple.fr
221. L115 : Jean-Pierre;Le Gall;jp.legall@exemple.fr
222. L116 : Zoé;de la Tour;zoe@exemple.fr
223. L118 : <strong>Fichier :</strong> classeur Excel ou LibreOffice (.xlsx, .ods : la première feuille), CSV ou texte, {{ max }} personnes au maximum.
224. L119 : <strong>Copier-coller :</strong> sélectionnez les trois colonnes dans le tableur et collez-les. Le format « Marie Martin marie.martin@exemple.fr » marche aussi.
225. L120 : <strong>Séparateur :</strong> point-virgule, virgule ou tabulation.
226. L121 : <strong>Ligne de titres :</strong> facultative. Avec les titres « Prénom » et « Nom », les colonnes peuvent être dans n’importe quel ordre et les autres colonnes sont ignorées.
227. L122 : <strong>Email :</strong> obligatoire et différent pour chaque personne.
228. L125 : Comment l’identifiant est choisi
229. L126 : C’est le prénom, en minuscules et sans accents. S’il est déjà pris, on ajoute la première lettre du nom, puis les deux premières, puis le nom entier.
230. L128 : Dans l’ordre de la liste
231. L128 : Identifiant
232. L130 : Jean Dupont | jean
233. L131 : Jean Martin | jeanm
234. L132 : Jean Marchand | jeanma
235. L133 : Jean Mallet | jeanmallet
236. L134 : Jean-Pierre Le Gall | jean-pierre
237. L138 : À l’étape suivante, vous pourrez tout vérifier et corriger. Aucun compte n’est créé avant.
238. L150 : Ce fichier est vide, trop lourd (1 Mo au maximum) ou n’a pas été reçu.
239. L156 : Ce fichier compressé n’est pas un classeur lisible (.xlsx ou .ods). Copiez-collez plutôt les trois colonnes ci-dessous.
240. L162 : Ancien format Excel (.xls) : enregistrez-le en .xlsx, ou copiez-collez les trois colonnes ci-dessous.
241. L168 : Ce fichier n’est ni un classeur (.xlsx, .ods) ni du texte (.csv, .txt).
242. L174 : Choisissez un fichier ou collez une liste.
243. L179 : Aucune personne trouvée dans cette liste.
244. L182 : personnes au maximum à la fois.
245. L202 : A déjà un compte
246. L203 : Email déjà dans la liste
247. L204 : Email manquant
248. L205 : Email à corriger
249. L206 : Nom manquant
250. L225 : Aucun compte à créer.
251. L233 : Ligne
252. L235 : prénom manquant.
253. L238 : adresse email incorrecte.
254. L241 : cette adresse est déjà utilisée par un autre compte ou une autre ligne.
255. L247 : l’identifiant ne peut contenir que des lettres, des chiffres, des points et des tirets.
256. L250 : l’identifiant «
257. L250 : » est déjà pris.

### `web/modules/custom/partotheque/src/Form/SectionsForm.php`

258. L40 : <p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>
259. L41 : <p>Un nom manque ? Ajoutez-le dans « Personnalisés » de son pupitre. Exemple : « tambour » sur la ligne Percussions, et « Carmen - Tambour 1.pdf » ira dans Percussions.
260. L42 : Inutile d’écrire les pluriels en « s », les majuscules ou les accents. Un nom personnalisé passe avant les noms par défaut : écrit sur une autre ligne, il y déplace l’instrument (le nom par défaut apparaît alors barré).
261. L43 : Cliquer sur un nom par défaut le neutralise (« -nom » dans les personnalisés) : l’instrument est repéré mais le pupitre est à choisir dans « Import » ; cliquer à nouveau le rétablit.</p>
262. L44 : <p>Après l’enregistrement, les nouveaux PDF sans pupitre sont relus ; les partitions déjà classées ne changent pas.
263. L45 : Les pupitres et les noms par défaut viennent du fichier des pupitres choisi à l’installation : pour ajouter ou changer un pupitre, voir l’administrateur du site.</p>
264. L50 : Pupitre
265. L50 : Noms d’instruments
266. L50 : Partitions
267. L51 : Aucun pupitre : videz les caches pour appliquer la liste des pupitres.
268. L83 : Par défaut :
269. L75 : Remplacé : va dans {pupitre}
270. L88 : Personnalisés
271. L92 : Noms personnalisés : (lecteur d’écran, suivi du pupitre)
272. L103 : Enregistrer
273. L119 : « $word » est trop court pour être reconnu.
274. L131 : « $word » est déjà personnalisé dans
275. L138 : « $simple » ne peut pas être à la fois neutralisé et personnalisé dans
276. L163 : « $bare » ne donne plus de pupitre : il sera à choisir dans « Import ».
277. L167 : « $bare » allait dans … : il ira désormais dans …
278. L177 : Rien à enregistrer.
279. L184 : Instruments enregistrés.
280. L184 : $n partitions sans pupitre ont été reconnues.
281. L184 : 1 partition sans pupitre a été reconnue.

### `web/modules/custom/partotheque/src/Form/EditSheetsForm.php`

282. L38 : Modifier $n partitions
283. L38 : Modifier 1 partition
284. L41 : Partitions choisies
285. L47 : Titre
286. L48 : Ne pas changer
287. L53 : Nouveau titre
288. L63 : Pupitres
289. L65 : Remplace les pupitres actuels. Rien de coché : les pupitres ne changent pas.
290. L69 : Enregistrer
291. L77 : Écrivez le nouveau titre.
292. L80 : Choisissez un titre ou un pupitre.
293. L99 : $n partitions modifiées.
294. L99 : $n partition modifiée.

### `web/modules/custom/partotheque/src/Form/PiecesForm.php`

295. L38 : <h2 id="oeuvres">Toutes les œuvres (
296. L55 : Concert
297. L55 : – Concert –
298. L57 : Ajouter au concert
299. L58 : Retirer du concert
300. L59 : Rendre visible sans concert
301. L60 : Cacher
302. L70 : (désactivé)
303. L75 : Visible
304. L76 : Visible (concert)
305. L77 : Cachée
306. L89 : Modifier
307. L89 : Modifier (lecteur d’écran, suivi du titre)
308. L99 : Titre
309. L100 : Concerts
310. L101 : Pour les musiciens
311. L102 : Action
312. L112 : Cochez au moins une œuvre.
313. L116 : Choisissez quoi faire des œuvres cochées.
314. L119 : Choisissez le concert.
315. L148 : ajoutée(s) au concert
316. L149 : retirée(s) du concert
317. L150 : rendue(s) visible(s)
318. L151 : cachée(s)
319. L153 : $n œuvre(s) $what.
320. L157 : Toujours visibles car au programme d’un concert activé :
321. L158 : . Retirez-les du concert pour les cacher.

### `web/modules/custom/partotheque/src/Form/ShareForm.php`

322. L42 : <p>Aucune partition choisie : cochez-en dans la liste ou filtrez-la, puis « Créer un lien de partage ».</p>
323. L45 : <p>Un lien contient au maximum
324. L45 :  partitions. Choisissez un concert ou un pupitre.</p>
325. L57 : {{ n }} partition(s), {{ taille }}.
326. L57 : Contenu
327. L57 : Sans titre
328. L57 : Le zip est fabriqué maintenant : une partition modifiée ensuite ne change pas ce lien ; une partition supprimée du site supprime le lien.
329. L63 : Pour qui
330. L64 : Visible seulement dans la liste des liens, par exemple « Chef invité, concert de juin ».
331. L69 : Valable pendant (jours)
332. L70 : Jusqu’à minuit du dernier jour.
333. L78 : Nombre de téléchargements
334. L85 : <p class="description">Toute personne qui a le lien peut télécharger le zip, sans compte. Ne le donnez qu’à la personne concernée.</p>
335. L88 : Créer le lien
336. L91 : Annuler
337. L100 : Entre 1 et … jours.
338. L104 : Entre 1 et … téléchargements.
339. L118 : Lien créé : copiez-le ci-dessous et envoyez-le.

### `web/modules/custom/partotheque/src/Form/SharesForm.php`

340. L39 : <p>Un lien de partage donne un zip de partitions à une personne sans compte (chef invité, musicien remplaçant…). Pour en créer un, cochez des partitions dans <a>Partitions</a> (ou filtrez la liste), puis « Créer un lien de partage ». Un lien vaut jusqu’à minuit de son dernier jour,
341. L39 :  jours au plus ; « Prolonger » repart d’aujourd’hui, « Autoriser » repart du nombre de téléchargements déjà faits. Les liens expirés ou épuisés sont effacés automatiquement, avec leur zip, comme ceux qui contiennent une partition supprimée du site.</p>
342. L43 : <p>Aucun lien de partage.</p>
343. L62 : Lien pour {{ nom }} (lecteur d’écran)
344. L62 : Copier
345. L63 : ce partage (lecteur d’écran, lien sans « Pour qui »)
346. L64 : Épuisé
347. L64 : Expiré
348. L87 : Jours
349. L88 : Prolonger
350. L89 : Téléchargements (champ de la barre)
351. L90 : Autoriser
352. L91 : Supprimer
353. L98 : Pour qui, partitions
354. L99 : Taille
355. L100 : Créé le
356. L101 : Valable jusqu’au
357. L102 : Téléchargements (colonne)
358. L103 : Lien
359. L111 : Place occupée par les zips :
360. L111 :  sur 
361. L116 : Supprimer les liens expirés ou épuisés
362. L137 : {{ n }} partition(s)
363. L138 : –
364. L145 : Cochez au moins un lien.
365. L149 : Entre 1 et … jours.
366. L153 : Entre 1 et … téléchargements.
367. L159 : $n lien(s) supprimé(s), avec leur zip. Ces adresses ne marchent plus.
368. L166 : $n lien(s) valable(s) jusqu’au $end inclus. Un lien épuisé le reste : « Autoriser » lui redonne des téléchargements.
369. L172 : $n lien(s) : encore $more téléchargement(s) chacun. Un lien expiré le reste : « Prolonger » lui redonne des jours.
370. L177 : $n lien(s) expiré(s) ou épuisé(s) supprimé(s).

### `web/modules/custom/partotheque/src/Form/ResendForm.php`

371. L32 : <p>Tous les comptes actifs se sont déjà connectés.</p>
372. L36 : Comptes jamais connectés
373. L40 : Chacun reçoit un email avec un nouveau lien, valable 7 jours, pour choisir son mot de passe.
374. L44 : Envoyer les emails

### `web/modules/custom/partotheque/src/Form/SelectionTrait.php`

375. L32 : <p>Aucune partition choisie : cochez-en dans la liste (
376. L32 : au maximum).</p>

### `web/modules/custom/partotheque/src/Form/DeleteSheetsForm.php`

377. L33 : Supprimer ces $n partitions ?
378. L33 : Supprimer cette partition ?
379. L37 : Les fichiers PDF seront effacés. Cette action est définitive.
380. L41 : Supprimer
381. L45 : Annuler
382. L65 : {% if titles %}<p><strong>{{ titles|length > 1 ? "Ces œuvres n’auront plus de partition et seront supprimées aussi" : "Cette œuvre n’aura plus de partition et sera supprimée aussi" }} :</strong> {{ titles|join(", ") }}.</p>{% endif %}
383. L78 : $n partitions supprimées.
384. L78 : $n partition supprimée.
385. L79 : Œuvres supprimées :
386. L79 : Œuvre supprimée :

### `web/modules/custom/partotheque/src/Form/ImportForm.php`

387. L67 : <p>Rien à valider pour le moment.</p>
388. L94 : Œuvres existantes
389. L94 : + Nouveau titre…
390. L113 : Enregistrer sans valider
391. L114 : Valider la sélection
392. L114 : Valider
393. L116 : Supprimer la sélection
394. L117 : Supprimer définitivement les fichiers cochés ?
395. L123 : Titre (barre de lot)
396. L123 : Pupitre (barre de lot)
397. L226 : {{ total }} partitions à valider
398. L227 : Page précédente (lecteur d’écran)
399. L229 : Page suivante (lecteur d’écran)
400. L85 : Pages (lecteur d’écran)
401. L133 : Tout cocher (lecteur d’écran)
402. L134 : Fichier
403. L123 : Titre
404. L123 : Pupitre
405. L154 : Titre non reconnu
406. L154 : Titre
407. L94 : Nouveau titre
408. L164 : Même œuvre que « {titre} » ?
409. L167 : Rattacher à « {titre} »
410. L178 : Garder « {titre} »
411. L134 : Pupitre
412. L314 : 1 partition rattachée.
413. L314 : @count partitions rattachées.
414. L314 : Elles restent à valider.
415. L331 : L’œuvre « $old » s’appelle maintenant « $title ». Les partitions restent à valider.
416. L343 : 1 partition rangée sous « @t ».
417. L343 : @count partitions rangées sous « @t ».
418. L351 : – Choisir –
419. L351 : + Plusieurs pupitres…
420. L354 : (nouveau)
421. L358 : Cocher (lecteur d’écran, suivi du nom du fichier)
422. L362 : Fichier manquant
423. L366 : <div class="description">Déjà publiée, sans pupitre</div>
424. L379 : Pupitres
425. L393 : Cochez au moins une ligne.
426. L401 : Écrivez le nouveau titre.
427. L405 : Cochez au moins un pupitre.
428. L405 : Choisissez le pupitre.
429. L445 : Il en reste $left à valider.
430. L447 : 1 partition validée.
431. L447 : @count partitions validées.
432. L448 : 1 fichier supprimé.
433. L448 : @count fichiers supprimés.
434. L449 : Modifications enregistrées.

### `web/modules/custom/partotheque/src/Plugin/Block/AccountBlock.php`

435. L50 : Passer en édition
436. L50 : Édition : revenir à la vue musicien
437. L55 : Vous voyez la liste comme un musicien. En édition : œuvres cachées, partitions à valider, liens Modifier.
438. L55 : Vous voyez tout, avec les liens de modification
439. L64 : Compte
440. L65 : Se déconnecter

### `web/modules/custom/partotheque/src/Controller/ProgramsController.php`

441. L88 : Œuvres sans concert
442. L89 : Les musiciens ne les voient pas, sauf celles rendues visibles. Ajoutez-les au programme d’un concert, ou rendez-les visibles dans le tableau en bas de page.
443. L90 : visible
444. L90 : Choisir les concerts de {{ o.titre }}
445. L90 : Choisir un concert
446. L93 : Aucun concert pour le moment.
447. L94 : Concerts passés
448. L98 : Permanent
449. L99 : Activé
450. L99 : Désactivé, invisible pour les musiciens
451. L99 : Modifier {{ c.nom }}
452. L99 : Modifier
453. L102 : Toutes les partitions du concert
454. L104 : Aucune œuvre au programme.
455. L111 : Autres œuvres disponibles

### `web/modules/custom/partotheque/src/Controller/UploadController.php`

456. L59 : Envoyer des PDF
457. L61 : Glissez les fichiers ici ou choisissez-les ({{ size }} au maximum par fichier). Le titre et l’instrument sont lus dans le nom du fichier, par exemple « Marche slave - Clarinette 1.pdf ». Rien n’est visible par les musiciens avant validation.
458. L63 : Avancement
459. L66 : Afficher les partitions envoyées
460. L68 : L’envoi demande JavaScript : activez-le dans votre navigateur.
461. L93 : fichier non reçu, peut-être trop lourd
462. L96 : fichier trop lourd
463. L96 : envoi interrompu
464. L99 : ce n’est pas un PDF

### `web/modules/custom/partotheque/src/Controller/ShareController.php`

465. L40 : L’orchestre {{ orchestre }} vous partage
466. L40 : On vous partage
467. L40 : {{ n }} partition(s) dans un fichier zip ({{ taille }}).
468. L40 : Télécharger le zip
469. L40 : Lien valable jusqu’au {{ fin }} inclus, encore {{ reste }} téléchargement(s).
470. L40 : Vos données : ce lien ne demande aucun compte et ne dépose aucun cookie. Le site ne garde rien de votre visite, seulement le nombre de téléchargements de ce lien et de chaque partition. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige.
471. L46 : d/m/Y (format de la date de fin)
472. L71 : Ce lien n’est plus valable : il a expiré, ou tous ses téléchargements ont été utilisés.
473. L71 : Pour en obtenir un nouveau, écrivez à <a>{{ contact }}</a>.

### `web/modules/custom/partotheque/src/Controller/ZipController.php`

474. L51 : La page a expiré : rechargez-la puis recommencez.

### `web/modules/custom/partotheque/src/Hook/AccountHooks.php`

475. L30 : Sélectionner {{ nom }} (lecteur d’écran)

### `web/modules/custom/partotheque/src/Hook/ConcertHooks.php`

476. L44 : Modifier le concert
477. L44 : Ajouter un concert
478. L48 : Laissez vide pour un programme permanent, comme les cérémonies.
479. L51 : Programme
480. L55 : Cochez les œuvres jouées. Une œuvre peut être au programme de plusieurs concerts.
481. L55 : Aucune œuvre pour le moment : elles apparaissent ici après validation des partitions.
482. L84 : (aussi au programme de :
483. L89 : $n partitions
484. L89 : $n partition
485. L91 : Supprimer le concert «
486. L91 : » ?
487. L92 : <p>Cette action est définitive. Pour seulement cacher le concert aux musiciens, désactivez-le.</p>
488. L96 : Que faire du programme ?
489. L98 : Garder les œuvres et leurs partitions
490. L99 : Supprimer aussi le programme :
491. L99 : œuvres
492. L99 : 1 œuvre
493. L99 : et
494. L99 : $count partitions (PDF)
495. L99 : $count partition (PDF)
496. L103 : Les musiciens ne les verront plus, sauf au programme d’un autre concert activé.
497. L106 : <details open><summary>Seront supprimées si vous supprimez le programme</summary><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul></details>
498. L113 : <p>Toujours gardées, car jouées à un autre concert :</p><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul>

### `web/modules/custom/partotheque/src/Hook/FormHooks.php`

499. L28 : Administrateur
500. L28 : Gère tout, y compris les comptes.
501. L29 : Archiviste
502. L29 : Consulte les partitions, les envoie et gère les œuvres et les concerts.
503. L30 : Musicien
504. L30 : Consulte et télécharge les partitions.
505. L46 : Enregistrer
506. L74 : Titre
507. L77 : Change l’œuvre de cette partition seulement. Pour renommer l’œuvre, passez par la page Programmes.
508. L82 : Nouveau titre
509. L96 : Écrivez le nouveau titre.
510. L129 : Identifiant
511. L130 : Laissez vide pour utiliser le prénom : « marie ». S’il est déjà pris, ce sera « mariem », puis « mariema », puis « mariemartin ».
512. L134 : Adresse email
513. L140 : Envoyer un email avec un lien pour choisir son mot de passe
514. L143 : Créer le compte
515. L158 : Indiquez un prénom ou un identifiant.
516. L208 : Mon compte
517. L228 : Envoyer un email pour changer le mot de passe
518. L249 : Caractères autorisés : a-z A-Z 0-9 à-ÿ . - ' _ @ + et l’espace.
519. L266 : Oublié ? <a>Recevoir un lien par email</a>.
520. L269 : Email et mot de passe
521. L269 : Email (titre du cadre sans mot de passe)
522. L270 : Votre mot de passe actuel est demandé pour changer ces champs.
523. L328 : Email envoyé à
524. L328 : . Le lien est valable 7 jours.
525. L331 : L’email n’a pas pu être envoyé.
526. L347 : Rôle
527. L356 : Peut créer des liens de partage

### `web/modules/custom/partotheque/src/Hook/LoginHooks.php`

528. L17 : Identifiant
529. L28 : L’orchestre
530. L28 : L’association

### `web/modules/custom/partotheque/src/Hook/CleanupHooks.php`

531. L64 : L’œuvre « $title » n’a plus de partition : elle a été supprimée.
532. L86 : Supprimer la partition «
533. L89 : <p>Le fichier PDF sera effacé. Cette action est définitive.</p>{% if titres %}<p><strong>Cette œuvre n’aura plus de partition et sera supprimée aussi :</strong> {{ titres|join(", ") }}.</p>{% endif %}
534. L118 : Supprimer l’œuvre «
535. L121 : <p>{% if n %}<strong>{{ n > 1 ? n ~ " partitions (PDF) seront supprimées" : "1 partition (PDF) sera supprimée" }} avec elle.</strong> {% endif %}Cette action est définitive.</p>{% if concerts %}<p>Elle est au programme de : {{ concerts|join(", ") }}. Pour la retirer d’un concert sans la supprimer, décochez-la dans son programme.</p>{% endif %}
536. L140 : Bloquer le compte : plus d’accès, compte conservé
537. L143 : Supprimer le compte et ses données personnelles (les partitions ajoutées restent)

### `web/modules/custom/partotheque/src/Hook/ViewHooks.php`

538. L137 : Jamais
539. L144 : Supprimer
540. L144 : Supprimer {{ nom }} (lecteur d’écran)
541. L168 : Sélectionner {{ nom }} (lecteur d’écran)
542. L196 : <a>Indiquez votre pupitre</a> dans votre compte pour voir directement vos partitions.
543. L196 : Télécharger (zip)
544. L196 : Modifier la sélection
545. L196 : Créer un lien de partage
546. L196 : Supprimer la sélection
547. L274 : Rien pour ce pupitre
548. L274 : Aucune partition
549. L285 : Tous les concerts
550. L303 : Titre
551. L304 : Tous les titres
552. L311 : Tous les pupitres

### `web/modules/custom/partotheque/src/Hook/VersionHooks.php`

553. L32 : Copie de développement (pas de fichier VERSION)
554. L35 : @tag (commit @commit, envoyée le @date)
555. L43 : Version de la partothèque

### `web/themes/custom/partotheque_theme/js/theme.js`

556. L7 : Auto
557. L7 : Clair
558. L7 : Sombre
559. L42 : Thème : ${MODES[mode]}

### `web/themes/custom/partotheque_theme/templates/page.html.twig`

560. L7 : Partothèque

### `web/sites/default/settings.php`

561. L24 : Mise à jour en cours
562. L25 : La partothèque est en cours de mise à jour. Revenez dans quelques minutes.

## 2. Textes longs

### Aide de l’archiviste

Elle n’est plus dans le code : elle est dans [`../aide/fr/archiviste.md`](../aide/fr/archiviste.md), à traduire à part (voir [`../aide/README.md`](../aide/README.md)).

### Note RGPD de la page de connexion : `web/modules/custom/partotheque/src/Hook/LoginHooks.php` (L23-L32)

524. Accès réservé aux musiciens{% if orchestre %} de l’orchestre {{ orchestre }}{% endif %}. Pour obtenir un compte ou de l’aide : <a href="mailto:{{ contact }}">{{ contact }}</a>.
525. Vos données personnelles
526. {{ orchestre ? 'L’orchestre ' ~ orchestre : 'L’association' }} enregistre votre prénom, votre nom, votre pupitre si vous l’indiquez, votre identifiant, votre adresse email, votre mot de passe (sous forme hachée, donc illisible) ainsi que les dates de votre dernière connexion et de votre dernière visite. Ces données servent uniquement à donner aux adhérents l’accès aux partitions et à repérer les comptes inutilisés.
527. Pour chaque partition, le site enregistre seulement le nombre total de téléchargements. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige. Le seul cookie utilisé sert à rester connecté.
528. Votre compte est conservé pendant votre adhésion, puis bloqué et supprimé. Pour consulter, corriger ou faire supprimer vos données, écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>. Vous pouvez aussi adresser une réclamation à la CNIL.

## 3. Configuration (`config/sync`)

### `config/sync/block.block.partotheque_account.yml`

563. L17 : Compte

### `config/sync/block.block.partotheque_menu.yml`

564. L19 : Gestion

### `config/sync/field.field.media.sheet.field_media_document.yml`

565. L14 : Fichier PDF

### `config/sync/field.field.media.sheet.field_piece.yml`

566. L13 : Œuvre

### `config/sync/field.field.media.sheet.field_sections.yml`

567. L13 : Pupitres
568. L14 : Laisser vide pour les déduire du nom de fichier.

### `config/sync/field.field.node.piece.field_concerts.yml`

569. L13 : Concerts

### `config/sync/field.field.node.piece.field_file_names.yml`

570. L12 : Titres reconnus dans les noms de fichiers
571. L13 : Rempli automatiquement à l’envoi : un fichier portant l’un de ces titres est rattaché à cette œuvre.

### `config/sync/field.field.node.piece.field_visible.yml`

572. L12 : Visible sans concert
573. L13 : Les musiciens voient cette œuvre même si elle n’est au programme d’aucun concert activé.

### `config/sync/field.field.taxonomy_term.concert.field_active.yml`

574. L12 : Activé
575. L13 : Les musiciens voient le programme de ce concert.

### `config/sync/field.field.taxonomy_term.concert.field_date.yml`

576. L14 : Date

### `config/sync/field.field.user.user.field_last_name.yml`

577. L13 : Nom

### `config/sync/field.field.user.user.field_first_name.yml`

578. L13 : Prénom

### `config/sync/field.field.user.user.field_section.yml`

579. L14 : Pupitre
580. L15 : La liste des partitions s’ouvre directement sur ce pupitre. Vous pourrez toujours voir les autres.

### `config/sync/media.type.sheet.yml`

581. L6 : Partition

### `config/sync/node.type.piece.yml`

582. L5 : Œuvre

### `config/sync/system.site.yml`

583. L5 : Partothèque

### `config/sync/taxonomy.vocabulary.concert.yml`

584. L5 : Concert

### `config/sync/views.view.musicians.yml`

585. L12 : Musiciens
586. L25 : Musiciens
587. L33 : Prénom
588. L43 : Nom
589. L55 : Identifiant
590. L65 : Pupitre
591. L77 : Email
592. L85 : Rôle
593. L96 : Accès
594. L110 : Dernière connexion
595. L128 : Action
596. L129 : Modifier
597. L148 : Aucun compte.

### `config/sync/views.view.sheets.yml`

598. L17 : Partitions
599. L30 : Partitions
600. L40 : Titre
601. L51 : Pupitre
602. L66 : Fichier
603. L76 : Téléchargements
604. L85 : Action
605. L86 : Modifier
606. L94 : Afficher
607. L111 : Aucune partition pour ces critères.
608. L154 : Concert
609. L175 : Pupitre
610. L206 : Œuvre

### `config/sync/user.role.*.yml`

577. label : Musicien
578. label : Archiviste
579. label : Administrateur
580. label : Partage

### `config/sync/user.mail.yml (password_reset, register_admin_created)`

581. subject : Votre mot de passe – [site:name]
582. body : Bonjour,
583. body : Voici un lien pour choisir un nouveau mot de passe sur [site:name]. Il est valable 7 jours et utilisable une seule fois :
584. body : Votre identifiant : [user:name]
585. body : Si vous n’avez rien demandé, ignorez cet email : votre mot de passe actuel reste valable.
586. body : Une question ? Écrivez à [partotheque:contact].
587. subject : Votre accès – [site:name]
588. body : Un compte a été créé pour vous sur [site:name].
589. body : Choisissez votre mot de passe avec ce lien, valable 7 jours et utilisable une seule fois :
590. body : Ensuite, connectez-vous ici : [site:login-url]
