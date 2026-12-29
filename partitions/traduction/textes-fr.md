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
reconnus dans les noms de fichiers et les noms de pupitres des fichiers de pupitres (déjà modifiables via `nom:`).
L'aide de l'archiviste se traduit à part, dans [`../aide/`](../aide/README.md).

Pour traduire un jour : entourer ces textes de `t()` / `{% trans %}` / `Drupal.t()`, garder le français comme
langue source ou passer le code en anglais, et fournir un fichier `.po` par langue.

## 1. Interface (module et thème)

### `web/modules/custom/partotheque/partotheque.links.action.yml`

1. L2 : Ajouter une œuvre
2. L8 : Ajouter un concert
3. L13 : Ajouter un musicien
4. L17 : Ajouter plusieurs musiciens
5. L21 : Envoyer les liens de connexion

### `web/modules/custom/partotheque/partotheque.links.menu.yml`

6. L3 : Partitions
7. L8 : Concerts et œuvres
8. L14 : Nouveaux PDF
9. L19 : Musiciens
10. L24 : Liens de partage
11. L29 : Instruments

### `web/modules/custom/partotheque/partotheque.permissions.yml`

12. L2 : Créer des liens de partage

### `web/modules/custom/partotheque/partotheque.routing.yml`

13. L11 : Nouveaux PDF
14. L18 : PDF du dossier absents de la partothèque
15. L40 : Modifier des partitions
16. L47 : Supprimer des partitions
17. L54 : Ajouter plusieurs musiciens
18. L61 : Envoyer les liens de connexion
19. L68 : Instruments et pupitres
20. L75 : Concerts et œuvres
21. L92 : Créer un lien de partage
22. L99 : Liens de partage
23. L106 : Partitions partagées
24. L126 : Plusieurs comptes

### `web/modules/custom/partotheque/js/comptes.js`

25. L14 : Tout cocher
26. L22 : Cochez des comptes dans la liste.

### `web/modules/custom/partotheque/js/envoi.js`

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

### `web/modules/custom/partotheque/js/instruments.js`

37. L45 : neutralisé
38. L45 : → {pupitre}
39. L61 : « {nom} » est déjà personnalisé dans {pupitre} : retirez-le de l’une des deux lignes.
40. L66 : « {nom} » est reconnu par défaut dans {pupitre} : il ira désormais dans {pupitre}.
41. L90 : Cliquer pour modifier
42. L100 : Retirer {nom} (lecteur d’écran)
43. L168 : + Ajouter
44. L169 : Ajouter un nom personnalisé : {pupitre} (lecteur d’écran)
45. L201 : « {nom} » est rétabli.
46. L204 : « {nom} » est personnalisé sur une autre ligne : retirez-le de là-bas d’abord.
47. L217 : « {nom} » est neutralisé : l’instrument sera repéré, le pupitre à choisir.

### `web/modules/custom/partotheque/js/oeuvres.js`

48. L16 : Cochez des œuvres dans le tableau.

### `web/modules/custom/partotheque/js/partages.js`

49. L12 : Copié
50. L13 : Copier
51. L39 : Cochez des liens dans le tableau.

### `web/modules/custom/partotheque/js/programme.js`

52. L12 : Chercher une œuvre
53. L13 : Chercher une œuvre

### `web/modules/custom/partotheque/js/valider.js`

54. L41 : ${n} cochée${n > 1 ? 's' : ''}
55. L41 : Aucune cochée
56. L59 : Ne pas changer
57. L71 : Nouveau titre
58. L72 : Nouveau titre

### `web/modules/custom/partotheque/js/zip.js`

59. L17 : Tout cocher
60. L27 : Télécharger la sélection (${chosen})
61. L27 : Tout télécharger (${boxes.length})
62. L30 : Créer un lien de partage (${chosen})
63. L30 : Créer un lien de partage (${boxes.length})
64. L37 : ${max} partitions au maximum : choisissez un concert ou un pupitre.

### `web/modules/custom/partotheque/src/Brouillons.php`

65. L112 : nom illisible, à renommer sans accents
66. L113 : envoi en cours, réessayez dans un instant
67. L114 : ce n’est pas un PDF
68. L115 : déjà dans la partothèque

### `web/modules/custom/partotheque/src/ComptesBatch.php`

69. L16 : Création des comptes
70. L24 : Envoi des emails
71. L59 : comptes créés.
72. L59 : 1 compte créé.
73. L62 : emails envoyés.
74. L62 : 1 email envoyé.
75. L62 : Le lien est valable 7 jours.
76. L65 : Compte déjà existant, non recréé :
77. L68 : Email non envoyé :
78. L71 : L’opération s’est arrêtée en route. Vérifiez la liste avant de recommencer.

### `web/modules/custom/partotheque/src/Concerts.php`

79. L47 : (permanent)
80. L47 : – désactivé
81. L101 : Pas encore visible par les musiciens :
82. L102 : . Pour cela,
83. L102 : ">ajoutez-le au programme d’un concert activé ou rendez-le visible</a>.

### `web/modules/custom/partotheque/src/ConcertsBatch.php`

84. L19 : Suppression du concert
85. L65 : La suppression s’est arrêtée en route. Recommencez pour la terminer.
86. L70 : Concert «
87. L70 : » supprimé
88. L71 : , avec
89. L71 : $n œuvres
90. L71 : 1 œuvre
91. L71 : et
92. L71 : $p partitions
93. L71 : $p partition

### `web/modules/custom/partotheque/src/MotDePasse.php`

94. L24 : Au moins
95. L24 : caractères, avec une minuscule, une majuscule et un chiffre, sans votre prénom, votre nom, votre identifiant
96. L25 : ni « $orchestre »
97. L25 : Évitez un mot de passe déjà utilisé ailleurs.
98. L36 : Le mot de passe doit contenir au moins
99. L36 : caractères.
100. L39 : Le mot de passe doit contenir au moins une minuscule, une majuscule et un chiffre.
101. L42 : Le mot de passe répète trop les mêmes caractères.
102. L49 : Le mot de passe ne doit contenir ni votre prénom, ni votre nom, ni votre identifiant.
103. L56 : Ce mot de passe est trop facile à deviner («

### `web/modules/custom/partotheque/src/Partages.php`

104. L56 : Le dossier des liens de partage ne peut pas être créé.
105. L61 : Les liens de partage occupent déjà toute la place prévue (
106. L61 : ) : supprimez-en dans « Liens de partage ».
107. L75 : Ce zip dépasserait la place prévue pour les liens de partage (
108. L75 : ) : supprimez des liens dans « Liens de partage » ou partagez moins de partitions.
109. L133 :  Go (unité de place)

### `web/modules/custom/partotheque/src/PupitresFichier.php`

110. L64 : fichier introuvable : $chemin
111. L68 : le fichier est vide ou mal écrit.
112. L74 : « $cle » : il manque « nom: », « instruments: » et « ajouts: » en dessous (avec deux espaces devant).
113. L78 : « $cle » : « $champ » doit être une liste entre crochets, par ex. [tambour, tambourin].
114. L133 : La clé « $cle » doit être en minuscules sans accent (lettres, chiffres, _), commencer par une lettre.
115. L137 : Le pupitre « $cle » n’a pas de nom (ligne « nom: »).
116. L140 : Le nom « $nom » est donné à deux pupitres ({$noms[$simple]} et $cle).
117. L145 : $cle : l’instrument « $instrument » n’existe pas (clés possibles :
118. L148 : L’instrument « $instrument » est dans deux pupitres ({$places[$instrument]} et $cle).
119. L154 : Le pupitre «
120. L154 : » (fourre-tout) est obligatoire et doit être le dernier.
121. L162 : $cle : « $mot » est trop court pour être reconnu.
122. L166 : $cle : « $mot » est écrit deux fois ({$mots[$simple]} et $cle).
123. L170 : $cle : « $mot » est déjà reconnu dans
124. L199 : Pupitres inchangés : importer la configuration (champ « Clé » manquant), puis vider les caches.
125. L206 : Liste des pupitres illisible, pupitres inchangés :
126. L210 : La liste des pupitres contient des erreurs, pupitres inchangés :
127. L255 : Le pupitre « $nom » n’est plus dans la liste des pupitres mais il est gardé : $partitions partition(s), $musiciens musicien(s). Les reclasser, puis vider les caches.

### `web/modules/custom/partotheque/src/Titres.php`

128. L39 : Œuvres existantes
129. L39 : + Nouveau titre…

### `web/modules/custom/partotheque/src/Zip.php`

130. L45 : Un zip contient au maximum
131. L45 : partitions. Choisissez un concert ou un pupitre.
132. L55 : Sans titre
133. L56 : Partition
134. L58 : Le fichier de «
135. L58 : » est introuvable. Prévenez l’archiviste.
136. L68 : Aucune partition à télécharger.
137. L71 : Cette sélection est trop lourde (300 Mo au maximum). Choisissez un concert ou un pupitre.
138. L81 : Le zip n’a pas pu être créé. Réessayez avec moins de partitions.

### `web/modules/custom/partotheque/src/Form/ComptesActionForm.php`

139. L24 : Envoyer le lien de connexion
140. L25 : Bloquer
141. L26 : Débloquer
142. L27 : Supprimer
143. L60 : compte principal de l’administrateur
144. L61 : votre propre compte
145. L62 : compte bloqué
146. L63 : pas d’adresse email
147. L64 : déjà bloqué
148. L65 : déjà actif
149. L82 : Envoyer le lien de connexion à $n compte(s) ?
150. L83 : Bloquer $n compte(s) ?
151. L84 : Débloquer $n compte(s) ?
152. L85 : Supprimer $n compte(s) ?
153. L86 : Action inconnue
154. L92 : Chacun reçoit un email avec un lien valable 7 jours pour se connecter et choisir son mot de passe. Son mot de passe actuel reste valable tant qu’il n’en choisit pas un autre.
155. L93 : Ces personnes ne peuvent plus se connecter, dès maintenant. Leur compte est gardé : vous pourrez le débloquer.
156. L94 : Ces personnes peuvent de nouveau se connecter, avec leur mot de passe habituel.
157. L95 : Les comptes et les données personnelles (prénom, nom, email, pupitre) sont effacés définitivement. Pour seulement couper l’accès, bloquez plutôt.
158. L101 : Confirmer
159. L112 : Aucun des comptes cochés n’est concerné :
160. L112 : Aucun compte choisi : cochez-en dans la liste des musiciens.
161. L113 : Revenir à la liste
162. L124 : Non concernés :
163. L149 : compte(s)
164. L149 : bloqué(s).
165. L149 : débloqué(s).

### `web/modules/custom/partotheque/src/Form/DossierForm.php`

166. L36 : <p>Tous les PDF du dossier sont dans la partothèque.</p>
167. L38 : <p>Ces PDF sont dans le dossier du serveur, par exemple déposés avec FileZilla, mais pas dans la partothèque : personne ne les voit. Ajoutez-les pour les retrouver dans « À valider ».</p>
168. L39 : premiers sur
169. L39 : sont affichés.</p>
170. L47 : Ne peut pas être ajouté :
171. L47 : Peut être ajouté
172. L53 : Fichier
173. L53 : Taille
174. L53 : État
175. L59 : Ajouter à « À valider »
176. L61 : Supprimer les fichiers cochés
177. L62 : return confirm('Supprimer définitivement les fichiers cochés ?')
178. L70 : Cochez au moins un fichier.
179. L96 : $faits fichiers
180. L96 : 1 fichier
181. L96 : supprimé
182. L96 : ajouté
183. L99 : $refuses fichiers n’ont pas été ajoutés
184. L99 : 1 fichier n’a pas été ajouté
185. L99 : : voir la colonne État.

### `web/modules/custom/partotheque/src/Form/ImportComptesForm.php`

186. L39 : Fichier
187. L40 : Classeur (.xlsx, .ods : première feuille), CSV ou texte.
188. L44 : Ou coller la liste ici
189. L47 : Marie Martin marie.martin@exemple.fr\nJean Dupont jean.dupont@exemple.fr
190. L48 : Si un fichier est choisi, c’est lui qui est lu.
191. L52 : Vérifier la liste
192. L57 : <p>Corrigez si besoin, puis créez les comptes. Les lignes décochées sont ignorées.</p>
193. L60 : Créer
194. L60 : Prénom
195. L60 : Nom
196. L60 : Email
197. L60 : Identifiant
198. L60 : Remarque
199. L63 : ligne
200. L66 : Créer
201. L71 : Prénom
202. L71 : Nom
203. L71 : Email
204. L71 : Identifiant
205. L74 : $label de $who
206. L85 : Envoyer à chacun l’email avec le lien pour choisir son mot de passe
207. L86 : Le lien est valable 7 jours. Décoché, vous pourrez l’envoyer plus tard depuis la page Musiciens.
208. L91 : Créer les comptes
209. L94 : Revenir à la liste
210. L111 : Format de la liste
211. L112 : Une personne par ligne, avec trois colonnes : <strong>prénom</strong>, <strong>nom</strong>, <strong>email</strong>.
212. L113 : Prénom;Nom;Email
213. L114 : Marie;Martin;marie.martin@exemple.fr
214. L115 : Jean-Pierre;Le Gall;jp.legall@exemple.fr
215. L116 : Zoé;de la Tour;zoe@exemple.fr
216. L118 : <strong>Fichier :</strong> classeur Excel ou LibreOffice (.xlsx, .ods : la première feuille), CSV ou texte, {{ max }} personnes au maximum.
217. L119 : <strong>Copier-coller :</strong> sélectionnez les trois colonnes dans le tableur et collez-les. Le format « Marie Martin marie.martin@exemple.fr » marche aussi.
218. L120 : <strong>Séparateur :</strong> point-virgule, virgule ou tabulation.
219. L121 : <strong>Ligne de titres :</strong> facultative. Avec les titres « Prénom » et « Nom », les colonnes peuvent être dans n’importe quel ordre et les autres colonnes sont ignorées.
220. L122 : <strong>Email :</strong> obligatoire et différent pour chaque personne.
221. L125 : Comment l’identifiant est choisi
222. L126 : C’est le prénom, en minuscules et sans accents. S’il est déjà pris, on ajoute la première lettre du nom, puis les deux premières, puis le nom entier.
223. L128 : Dans l’ordre de la liste
224. L128 : Identifiant
225. L130 : Jean Dupont | jean
226. L131 : Jean Martin | jeanm
227. L132 : Jean Marchand | jeanma
228. L133 : Jean Mallet | jeanmallet
229. L134 : Jean-Pierre Le Gall | jean-pierre
230. L138 : À l’étape suivante, vous pourrez tout vérifier et corriger. Aucun compte n’est créé avant.
231. L150 : Ce fichier est vide, trop lourd (1 Mo au maximum) ou n’a pas été reçu.
232. L156 : Ce fichier compressé n’est pas un classeur lisible (.xlsx ou .ods). Copiez-collez plutôt les trois colonnes ci-dessous.
233. L162 : Ancien format Excel (.xls) : enregistrez-le en .xlsx, ou copiez-collez les trois colonnes ci-dessous.
234. L168 : Ce fichier n’est ni un classeur (.xlsx, .ods) ni du texte (.csv, .txt).
235. L174 : Choisissez un fichier ou collez une liste.
236. L179 : Aucune personne trouvée dans cette liste.
237. L182 : personnes au maximum à la fois.
238. L202 : A déjà un compte
239. L203 : Email déjà dans la liste
240. L204 : Email manquant
241. L205 : Email à corriger
242. L206 : Nom manquant
243. L225 : Aucun compte à créer.
244. L233 : Ligne
245. L235 : prénom manquant.
246. L238 : adresse email incorrecte.
247. L241 : cette adresse est déjà utilisée par un autre compte ou une autre ligne.
248. L247 : l’identifiant ne peut contenir que des lettres, des chiffres, des points et des tirets.
249. L250 : l’identifiant «
250. L250 : » est déjà pris.

### `web/modules/custom/partotheque/src/Form/InstrumentsForm.php`

251. L40 : <p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>
252. L41 : <p>Un nom manque ? Ajoutez-le dans « Personnalisés » de son pupitre. Exemple : « tambour » sur la ligne Percussions, et « Carmen - Tambour 1.pdf » ira dans Percussions.
253. L42 : Inutile d’écrire les pluriels en « s », les majuscules ou les accents. Un nom personnalisé passe avant les noms par défaut : écrit sur une autre ligne, il y déplace l’instrument (le nom par défaut apparaît alors barré).
254. L43 : Cliquer sur un nom par défaut le neutralise (« -nom » dans les personnalisés) : l’instrument est repéré mais le pupitre est à choisir dans « Nouveaux PDF » ; cliquer à nouveau le rétablit.</p>
255. L44 : <p>Après l’enregistrement, les nouveaux PDF sans pupitre sont relus ; les partitions déjà classées ne changent pas.
256. L45 : Les pupitres et les noms par défaut viennent du fichier des pupitres choisi à l’installation : pour ajouter ou changer un pupitre, voir l’administrateur du site.</p>
257. L50 : Pupitre
258. L50 : Noms d’instruments
259. L50 : Partitions
260. L51 : Aucun pupitre : videz les caches pour appliquer la liste des pupitres.
261. L75 : neutralisé
262. L83 : Par défaut :
263. L83 : Cliquer pour neutraliser ou rétablir
264. L88 : Personnalisés
265. L92 : Noms personnalisés : (lecteur d’écran, suivi du pupitre)
266. L103 : Enregistrer
267. L118 : « $mot » est trop court pour être reconnu.
268. L126 : « $mot » est déjà personnalisé dans
269. L133 : « $simple » ne peut pas être à la fois neutralisé et personnalisé dans
270. L158 : « $nu » ne donne plus de pupitre : il sera à choisir dans « Nouveaux PDF ».
271. L162 : « $nu » allait dans … : il ira désormais dans …
272. L172 : Rien à enregistrer.
273. L179 : Instruments enregistrés.
274. L179 : $n partitions sans pupitre ont été reconnues.
275. L179 : 1 partition sans pupitre a été reconnue.

### `web/modules/custom/partotheque/src/Form/ModifierForm.php`

276. L38 : Modifier $n partitions
277. L38 : Modifier 1 partition
278. L41 : Partitions choisies
279. L47 : Titre
280. L48 : Ne pas changer
281. L53 : Nouveau titre
282. L63 : Pupitres
283. L65 : Remplace les pupitres actuels. Rien de coché : les pupitres ne changent pas.
284. L69 : Enregistrer
285. L77 : Écrivez le nouveau titre.
286. L80 : Choisissez un titre ou un pupitre.
287. L99 : $n partitions modifiées.
288. L99 : $n partition modifiée.

### `web/modules/custom/partotheque/src/Form/OeuvresForm.php`

289. L38 : <h2 id="oeuvres">Toutes les œuvres (
290. L55 : Concert
291. L55 : – Concert –
292. L57 : Ajouter au concert
293. L58 : Retirer du concert
294. L59 : Rendre visible sans concert
295. L60 : Cacher
296. L70 : (désactivé)
297. L75 : Visible
298. L76 : Visible (concert)
299. L77 : Cachée
300. L89 : Modifier
301. L89 : Modifier (lecteur d’écran, suivi du titre)
302. L99 : Titre
303. L100 : Concerts
304. L101 : Pour les musiciens
305. L102 : Action
306. L112 : Cochez au moins une œuvre.
307. L116 : Choisissez quoi faire des œuvres cochées.
308. L119 : Choisissez le concert.
309. L148 : ajoutée(s) au concert
310. L149 : retirée(s) du concert
311. L150 : rendue(s) visible(s)
312. L151 : cachée(s)
313. L153 : $n œuvre(s) $quoi.
314. L157 : Toujours visibles car au programme d’un concert activé :
315. L158 : . Retirez-les du concert pour les cacher.

### `web/modules/custom/partotheque/src/Form/PartageForm.php`

316. L42 : <p>Aucune partition choisie : cochez-en dans la liste ou filtrez-la, puis « Créer un lien de partage ».</p>
317. L45 : <p>Un lien contient au maximum
318. L45 :  partitions. Choisissez un concert ou un pupitre.</p>
319. L57 : {{ n }} partition(s), {{ taille }}.
320. L57 : Contenu
321. L57 : Sans titre
322. L57 : Le zip est fabriqué maintenant : une partition modifiée ensuite ne change pas ce lien ; une partition supprimée du site supprime le lien.
323. L63 : Pour qui
324. L64 : Visible seulement dans la liste des liens, par exemple « Chef invité, concert de juin ».
325. L69 : Valable pendant (jours)
326. L70 : Jusqu’à minuit du dernier jour.
327. L78 : Nombre de téléchargements
328. L85 : <p class="description">Toute personne qui a le lien peut télécharger le zip, sans compte. Ne le donnez qu’à la personne concernée.</p>
329. L88 : Créer le lien
330. L91 : Annuler
331. L100 : Entre 1 et … jours.
332. L104 : Entre 1 et … téléchargements.
333. L118 : Lien créé : copiez-le ci-dessous et envoyez-le.

### `web/modules/custom/partotheque/src/Form/PartagesForm.php`

334. L39 : <p>Un lien de partage donne un zip de partitions à une personne sans compte (chef invité, musicien remplaçant…). Pour en créer un, cochez des partitions dans <a>Partitions</a> (ou filtrez la liste), puis « Créer un lien de partage ». Un lien vaut jusqu’à minuit de son dernier jour,
335. L39 :  jours au plus ; « Prolonger » repart d’aujourd’hui, « Autoriser » repart du nombre de téléchargements déjà faits. Les liens expirés ou épuisés sont effacés automatiquement, avec leur zip, comme ceux qui contiennent une partition supprimée du site.</p>
336. L43 : <p>Aucun lien de partage.</p>
337. L62 : Lien pour {{ nom }} (lecteur d’écran)
338. L62 : Copier
339. L63 : ce partage (lecteur d’écran, lien sans « Pour qui »)
340. L64 : Épuisé
341. L64 : Expiré
342. L87 : Jours
343. L88 : Prolonger
344. L89 : Téléchargements (champ de la barre)
345. L90 : Autoriser
346. L91 : Supprimer
347. L98 : Pour qui, partitions
348. L99 : Taille
349. L100 : Créé le
350. L101 : Valable jusqu’au
351. L102 : Téléchargements (colonne)
352. L103 : Lien
353. L111 : Place occupée par les zips :
354. L111 :  sur 
355. L116 : Supprimer les liens expirés ou épuisés
356. L137 : {{ n }} partition(s)
357. L138 : –
358. L145 : Cochez au moins un lien.
359. L149 : Entre 1 et … jours.
360. L153 : Entre 1 et … téléchargements.
361. L159 : $n lien(s) supprimé(s), avec leur zip. Ces adresses ne marchent plus.
362. L166 : $n lien(s) valable(s) jusqu’au $fin inclus. Un lien épuisé le reste : « Autoriser » lui redonne des téléchargements.
363. L172 : $n lien(s) : encore $encore téléchargement(s) chacun. Un lien expiré le reste : « Prolonger » lui redonne des jours.
364. L177 : $n lien(s) expiré(s) ou épuisé(s) supprimé(s).

### `web/modules/custom/partotheque/src/Form/RelanceForm.php`

365. L32 : <p>Tous les comptes actifs se sont déjà connectés.</p>
366. L36 : Comptes jamais connectés
367. L40 : Chacun reçoit un email avec un nouveau lien, valable 7 jours, pour choisir son mot de passe.
368. L44 : Envoyer les emails

### `web/modules/custom/partotheque/src/Form/SelectionTrait.php`

369. L32 : <p>Aucune partition choisie : cochez-en dans la liste (
370. L32 : au maximum).</p>

### `web/modules/custom/partotheque/src/Form/SupprimerForm.php`

371. L33 : Supprimer ces $n partitions ?
372. L33 : Supprimer cette partition ?
373. L37 : Les fichiers PDF seront effacés. Cette action est définitive.
374. L41 : Supprimer
375. L45 : Annuler
376. L65 : {% if titres %}<p><strong>{{ titres|length > 1 ? "Ces œuvres n’auront plus de partition et seront supprimées aussi" : "Cette œuvre n’aura plus de partition et sera supprimée aussi" }} :</strong> {{ titres|join(", ") }}.</p>{% endif %}
377. L78 : $n partitions supprimées.
378. L78 : $n partition supprimée.
379. L79 : Œuvres supprimées :
380. L79 : Œuvre supprimée :

### `web/modules/custom/partotheque/src/Form/ValiderForm.php`

381. L58 : Chercher des PDF déposés dans le dossier
382. L67 : <p>Rien à valider pour le moment.</p>
383. L94 : Œuvres existantes
384. L94 : + Nouveau titre…
385. L113 : Enregistrer sans valider
386. L114 : Valider la sélection
387. L114 : Valider
388. L116 : Supprimer la sélection
389. L117 : Supprimer définitivement les fichiers cochés ?
390. L123 : Titre (barre de lot)
391. L123 : Pupitre (barre de lot)
392. L140 : {{ total }} partitions à valider :
393. L140 : Pages (lecteur d’écran)
394. L150 : Tout cocher (lecteur d’écran)
395. L151 : Fichier
396. L123 : Titre
397. L123 : Pupitre
398. L171 : Titre non reconnu
399. L151 : Titre
400. L176 : Nouveau titre
401. L181 : Même œuvre que « {titre} » ?
402. L184 : Rattacher à « {titre} »
403. L195 : Garder « {titre} »
404. L151 : Pupitre
405. L286 : 1 partition rattachée.
406. L286 : @count partitions rattachées.
407. L286 : Elles restent à valider.
408. L303 : L’œuvre « $ancien » s’appelle maintenant « $titre ». Les partitions restent à valider.
409. L315 : 1 partition rangée sous « @t ».
410. L315 : @count partitions rangées sous « @t ».
411. L323 : – Choisir –
412. L323 : + Plusieurs pupitres…
413. L326 : (nouveau)
414. L330 : Cocher (lecteur d’écran, suivi du nom du fichier)
415. L334 : Fichier manquant
416. L338 : <div class="description">Déjà publiée, sans pupitre</div>
417. L351 : Pupitres
418. L365 : Cochez au moins une ligne.
419. L373 : Écrivez le nouveau titre.
420. L377 : Cochez au moins un pupitre.
421. L377 : Choisissez le pupitre.
422. L417 : Il en reste $left à valider.
423. L419 : 1 partition validée.
424. L419 : @count partitions validées.
425. L420 : 1 fichier supprimé.
426. L420 : @count fichiers supprimés.
427. L421 : Modifications enregistrées.

### `web/modules/custom/partotheque/src/Plugin/Block/CompteBlock.php`

428. L50 : Passer en édition
429. L50 : Édition : revenir à la vue musicien
430. L55 : Vous voyez la liste comme un musicien. En édition : œuvres cachées, partitions à valider, liens Modifier.
431. L55 : Vous voyez tout, avec les liens de modification
432. L64 : Compte
433. L65 : Se déconnecter

### `web/modules/custom/partotheque/src/Controller/ConcertsController.php`

434. L88 : Œuvres sans concert
435. L89 : Les musiciens ne les voient pas, sauf celles rendues visibles. Ajoutez-les au programme d’un concert, ou rendez-les visibles dans le tableau en bas de page.
436. L90 : visible
437. L90 : Choisir les concerts de {{ o.titre }}
438. L90 : Choisir un concert
439. L93 : Aucun concert pour le moment.
440. L94 : Concerts passés
441. L98 : Permanent
442. L99 : Activé
443. L99 : Désactivé, invisible pour les musiciens
444. L99 : Modifier {{ c.nom }}
445. L99 : Modifier
446. L102 : Toutes les partitions du concert
447. L104 : Aucune œuvre au programme.
448. L111 : Autres œuvres disponibles

### `web/modules/custom/partotheque/src/Controller/EnvoiController.php`

449. L59 : Envoyer des PDF
450. L61 : Glissez les fichiers ici ou choisissez-les ({{ size }} au maximum par fichier). Le titre et l’instrument sont lus dans le nom du fichier, par exemple « Marche slave - Clarinette 1.pdf ». Rien n’est visible par les musiciens avant validation.
451. L63 : Avancement
452. L66 : Afficher les partitions envoyées
453. L68 : L’envoi demande JavaScript : activez-le dans votre navigateur.
454. L93 : fichier non reçu, peut-être trop lourd
455. L96 : fichier trop lourd
456. L96 : envoi interrompu
457. L99 : ce n’est pas un PDF

### `web/modules/custom/partotheque/src/Controller/PartageController.php`

458. L40 : L’orchestre {{ orchestre }} vous partage
459. L40 : On vous partage
460. L40 : {{ n }} partition(s) dans un fichier zip ({{ taille }}).
461. L40 : Télécharger le zip
462. L40 : Lien valable jusqu’au {{ fin }} inclus, encore {{ reste }} téléchargement(s).
463. L40 : Vos données : ce lien ne demande aucun compte et ne dépose aucun cookie. Le site ne garde rien de votre visite, seulement le nombre de téléchargements de ce lien et de chaque partition. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige.
464. L46 : d/m/Y (format de la date de fin)
465. L71 : Ce lien n’est plus valable : il a expiré, ou tous ses téléchargements ont été utilisés.
466. L71 : Pour en obtenir un nouveau, écrivez à <a>{{ contact }}</a>.

### `web/modules/custom/partotheque/src/Controller/ZipController.php`

467. L51 : La page a expiré : rechargez-la puis recommencez.

### `web/modules/custom/partotheque/src/Hook/ComptesHooks.php`

468. L30 : Sélectionner {{ nom }} (lecteur d’écran)

### `web/modules/custom/partotheque/src/Hook/ConcertHooks.php`

469. L44 : Modifier le concert
470. L44 : Ajouter un concert
471. L48 : Laissez vide pour un programme permanent, comme les cérémonies.
472. L51 : Programme
473. L55 : Cochez les œuvres jouées. Une œuvre peut être au programme de plusieurs concerts.
474. L55 : Aucune œuvre pour le moment : elles apparaissent ici après validation des partitions.
475. L84 : (aussi au programme de :
476. L89 : $n partitions
477. L89 : $n partition
478. L91 : Supprimer le concert «
479. L91 : » ?
480. L92 : <p>Cette action est définitive. Pour seulement cacher le concert aux musiciens, désactivez-le.</p>
481. L96 : Que faire du programme ?
482. L98 : Garder les œuvres et leurs partitions
483. L99 : Supprimer aussi le programme :
484. L99 : œuvres
485. L99 : 1 œuvre
486. L99 : et
487. L99 : $count partitions (PDF)
488. L99 : $count partition (PDF)
489. L103 : Les musiciens ne les verront plus, sauf au programme d’un autre concert activé.
490. L106 : <details open><summary>Seront supprimées si vous supprimez le programme</summary><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul></details>
491. L113 : <p>Toujours gardées, car jouées à un autre concert :</p><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul>

### `web/modules/custom/partotheque/src/Hook/FormHooks.php`

492. L27 : Administrateur
493. L27 : Gère tout, y compris les comptes.
494. L28 : Archiviste
495. L28 : Consulte les partitions, les envoie et gère les œuvres et les concerts.
496. L29 : Musicien
497. L29 : Consulte et télécharge les partitions.
498. L45 : Enregistrer
499. L73 : Titre
500. L76 : Change l’œuvre de cette partition seulement. Pour renommer l’œuvre, passez par la page Concerts et œuvres.
501. L81 : Nouveau titre
502. L95 : Écrivez le nouveau titre.
503. L128 : Identifiant
504. L129 : Laissez vide pour utiliser le prénom : « marie ». S’il est déjà pris, ce sera « mariem », puis « mariema », puis « mariemartin ».
505. L133 : Adresse email
506. L139 : Envoyer un email avec un lien pour choisir son mot de passe
507. L142 : Créer le compte
508. L157 : Indiquez un prénom ou un identifiant.
509. L208 : Identifiant
510. L223 : Envoyer un email pour changer le mot de passe
511. L255 : Email envoyé à
512. L255 : . Le lien est valable 7 jours.
513. L258 : L’email n’a pas pu être envoyé.
514. L274 : Rôle
515. L286 : Peut créer des liens de partage
516. L287 : Envoyer un zip de partitions à une personne sans compte (chef invité, remplaçant…). Déjà compris pour l’archiviste et l’administrateur.

### `web/modules/custom/partotheque/src/Hook/LoginHooks.php`

517. L17 : Identifiant
518. L28 : L’orchestre
519. L28 : L’association

### `web/modules/custom/partotheque/src/Hook/MenageHooks.php`

520. L64 : L’œuvre « $titre » n’a plus de partition : elle a été supprimée.
521. L86 : Supprimer la partition «
522. L89 : <p>Le fichier PDF sera effacé. Cette action est définitive.</p>{% if titres %}<p><strong>Cette œuvre n’aura plus de partition et sera supprimée aussi :</strong> {{ titres|join(", ") }}.</p>{% endif %}
523. L118 : Supprimer l’œuvre «
524. L121 : <p>{% if n %}<strong>{{ n > 1 ? n ~ " partitions (PDF) seront supprimées" : "1 partition (PDF) sera supprimée" }} avec elle.</strong> {% endif %}Cette action est définitive.</p>{% if concerts %}<p>Elle est au programme de : {{ concerts|join(", ") }}. Pour la retirer d’un concert sans la supprimer, décochez-la dans son programme.</p>{% endif %}
525. L140 : Bloquer le compte : plus d’accès, compte conservé
526. L143 : Supprimer le compte et ses données personnelles (les partitions ajoutées restent)

### `web/modules/custom/partotheque/src/Hook/ViewHooks.php`

527. L137 : Jamais
528. L144 : Supprimer
529. L144 : Supprimer {{ nom }} (lecteur d’écran)
530. L168 : Sélectionner {{ nom }} (lecteur d’écran)
531. L196 : <a>Indiquez votre pupitre</a> dans votre compte pour voir directement vos partitions.
532. L196 : Télécharger (zip)
533. L196 : Modifier la sélection
534. L196 : Créer un lien de partage
535. L196 : Supprimer la sélection
536. L274 : Rien pour ce pupitre
537. L274 : Aucune partition
538. L285 : Tous les concerts
539. L303 : Titre
540. L304 : Tous les titres
541. L311 : Tous les pupitres

### `web/themes/custom/partotheque_theme/js/theme.js`

542. L7 : Auto
543. L7 : Clair
544. L7 : Sombre
545. L23 : Thème : ${MODES[mode]}

### `web/themes/custom/partotheque_theme/templates/page.html.twig`

546. L7 : Partothèque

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

### `config/sync/block.block.partotheque_compte.yml`

547. L17 : Compte

### `config/sync/block.block.partotheque_menu.yml`

548. L19 : Gestion

### `config/sync/field.field.media.partition.field_media_document.yml`

549. L14 : Fichier PDF

### `config/sync/field.field.media.partition.field_oeuvre.yml`

550. L13 : Œuvre

### `config/sync/field.field.media.partition.field_pupitres.yml`

551. L13 : Pupitres
552. L14 : Laisser vide pour les déduire du nom de fichier.

### `config/sync/field.field.node.oeuvre.field_concerts.yml`

553. L13 : Concerts

### `config/sync/field.field.node.oeuvre.field_noms_fichiers.yml`

554. L12 : Titres reconnus dans les noms de fichiers
555. L13 : Rempli automatiquement à l’envoi : un fichier portant l’un de ces titres est rattaché à cette œuvre.

### `config/sync/field.field.node.oeuvre.field_visible.yml`

556. L12 : Visible sans concert
557. L13 : Les musiciens voient cette œuvre même si elle n’est au programme d’aucun concert activé.

### `config/sync/field.field.taxonomy_term.concert.field_actif.yml`

558. L12 : Activé
559. L13 : Les musiciens voient le programme de ce concert.

### `config/sync/field.field.taxonomy_term.concert.field_date.yml`

560. L14 : Date

### `config/sync/field.field.user.user.field_nom.yml`

561. L13 : Nom

### `config/sync/field.field.user.user.field_prenom.yml`

562. L13 : Prénom

### `config/sync/field.field.user.user.field_pupitre.yml`

563. L14 : Pupitre
564. L15 : La liste des partitions s’ouvre directement sur ce pupitre. Vous pourrez toujours voir les autres.

### `config/sync/media.type.partition.yml`

565. L6 : Partition

### `config/sync/node.type.oeuvre.yml`

566. L5 : Œuvre

### `config/sync/system.site.yml`

567. L5 : Partothèque

### `config/sync/taxonomy.vocabulary.concert.yml`

568. L5 : Concert

### `config/sync/views.view.musiciens.yml`

569. L12 : Musiciens
570. L25 : Musiciens
571. L33 : Prénom
572. L43 : Nom
573. L55 : Identifiant
574. L65 : Pupitre
575. L77 : Email
576. L85 : Rôle
577. L96 : Accès
578. L110 : Dernière connexion
579. L128 : Action
580. L129 : Modifier
581. L148 : Aucun compte.

### `config/sync/views.view.partitions.yml`

582. L17 : Partitions
583. L30 : Partitions
584. L40 : Titre
585. L51 : Pupitre
586. L66 : Fichier
587. L76 : Téléchargements
588. L85 : Action
589. L86 : Modifier
590. L94 : Afficher
591. L111 : Aucune partition pour ces critères.
592. L154 : Concert
593. L175 : Pupitre
594. L206 : Œuvre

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
