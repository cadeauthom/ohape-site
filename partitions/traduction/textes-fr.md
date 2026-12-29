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
7. L8 : Programmes
8. L14 : Import
9. L19 : Musiciens
10. L24 : Partages
11. L29 : Pupitres

### `web/modules/custom/partotheque/partotheque.permissions.yml`

12. L2 : Créer des liens de partage

### `web/modules/custom/partotheque/partotheque.routing.yml`

13. L11 : Import
14. L18 : PDF du dossier absents de la partothèque
15. L40 : Modifier des partitions
16. L47 : Supprimer des partitions
17. L54 : Ajouter plusieurs musiciens
18. L61 : Envoyer les liens de connexion
19. L68 : Pupitres
20. L75 : Programmes
21. L92 : Créer un lien de partage
22. L99 : Partages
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

37. L45 : Confirmer
38. L49 : Annuler
39. L68 : Neutralisé : cliquer pour le rétablir
40. L68 : Cliquer pour neutraliser
41. L72 : → {pupitre}
42. L96 : Cliquer pour modifier
43. L104 : remplace {pupitre}
44. L111 : Retirer {nom} (lecteur d’écran)
45. L115 : Retirer « {nom} » : il ira de nouveau dans {pupitre} ?
46. L141 : « {nom} » est trop court pour être reconnu.
47. L147 : « {nom} » est déjà personnalisé dans {pupitre} : retirez-le de là-bas d’abord.
48. L152 :  « {nom} » ira de nouveau dans {pupitre}.
49. L155 : « {nom} » est déjà neutralisé.
50. L159 : Neutraliser « {nom} » ? L’instrument sera repéré, le pupitre à choisir.
51. L177 : « {nom} » est neutralisé : le reconnaître désormais dans {pupitre} ?
52. L180 : « {nom} » est reconnu par défaut dans {pupitre} : le reconnaître désormais dans {pupitre} ?
53. L183 : Remplacer « {nom} » par « {nom} » ?
54. L246 : + Ajouter
55. L247 : Ajouter un nom personnalisé : {pupitre} (lecteur d’écran)
56. L270 : « {nom} » est rétabli.
57. L273 : « {nom} » est personnalisé dans un autre pupitre : retirez-le de là-bas d’abord.

### `web/modules/custom/partotheque/js/oeuvres.js`

58. L16 : Cochez des œuvres dans le tableau.

### `web/modules/custom/partotheque/js/partages.js`

59. L12 : Copié
60. L13 : Copier
61. L39 : Cochez des liens dans le tableau.

### `web/modules/custom/partotheque/js/programme.js`

62. L12 : Chercher une œuvre
63. L13 : Chercher une œuvre

### `web/modules/custom/partotheque/js/valider.js`

64. L41 : ${n} cochée${n > 1 ? 's' : ''}
65. L41 : Aucune cochée
66. L59 : Ne pas changer
67. L71 : Nouveau titre
68. L72 : Nouveau titre

### `web/modules/custom/partotheque/js/zip.js`

69. L17 : Tout cocher
70. L27 : Télécharger la sélection (${chosen})
71. L27 : Tout télécharger (${boxes.length})
72. L30 : Créer un lien de partage (${chosen})
73. L30 : Créer un lien de partage (${boxes.length})
74. L37 : ${max} partitions au maximum : choisissez un concert ou un pupitre.

### `web/modules/custom/partotheque/src/Brouillons.php`

75. L112 : nom illisible, à renommer sans accents
76. L113 : envoi en cours, réessayez dans un instant
77. L114 : ce n’est pas un PDF
78. L115 : déjà dans la partothèque

### `web/modules/custom/partotheque/src/ComptesBatch.php`

79. L16 : Création des comptes
80. L24 : Envoi des emails
81. L59 : comptes créés.
82. L59 : 1 compte créé.
83. L62 : emails envoyés.
84. L62 : 1 email envoyé.
85. L62 : Le lien est valable 7 jours.
86. L65 : Compte déjà existant, non recréé :
87. L68 : Email non envoyé :
88. L71 : L’opération s’est arrêtée en route. Vérifiez la liste avant de recommencer.

### `web/modules/custom/partotheque/src/Concerts.php`

89. L47 : (permanent)
90. L47 : – désactivé
91. L101 : Pas encore visible par les musiciens :
92. L102 : . Pour cela,
93. L102 : ">ajoutez-le au programme d’un concert activé ou rendez-le visible</a>.

### `web/modules/custom/partotheque/src/ConcertsBatch.php`

94. L19 : Suppression du concert
95. L65 : La suppression s’est arrêtée en route. Recommencez pour la terminer.
96. L70 : Concert «
97. L70 : » supprimé
98. L71 : , avec
99. L71 : $n œuvres
100. L71 : 1 œuvre
101. L71 : et
102. L71 : $p partitions
103. L71 : $p partition

### `web/modules/custom/partotheque/src/MotDePasse.php`

104. L24 :  caractères minimum, dont a-z, A-Z et 0-9. Ni prénom, ni nom, ni identifiant
105. L25 : , ni « $orchestre »
106. L25 : . Pas un mot de passe déjà utilisé ailleurs.
107. L36 : Le mot de passe doit contenir au moins
108. L36 : caractères.
109. L39 : Le mot de passe doit contenir au moins une minuscule, une majuscule et un chiffre.
110. L42 : Le mot de passe répète trop les mêmes caractères.
111. L49 : Le mot de passe ne doit contenir ni votre prénom, ni votre nom, ni votre identifiant.
112. L56 : Ce mot de passe est trop facile à deviner («

### `web/modules/custom/partotheque/src/Partages.php`

113. L56 : Le dossier des liens de partage ne peut pas être créé.
114. L61 : Les liens de partage occupent déjà toute la place prévue (
115. L61 : ) : supprimez-en dans « Partages ».
116. L75 : Ce zip dépasserait la place prévue pour les liens de partage (
117. L75 : ) : supprimez des liens dans « Partages » ou partagez moins de partitions.
118. L133 :  Go (unité de place)

### `web/modules/custom/partotheque/src/PupitresFichier.php`

119. L64 : fichier introuvable : $chemin
120. L68 : le fichier est vide ou mal écrit.
121. L74 : « $cle » : il manque « nom: », « instruments: » et « ajouts: » en dessous (avec deux espaces devant).
122. L78 : « $cle » : « $champ » doit être une liste entre crochets, par ex. [tambour, tambourin].
123. L133 : La clé « $cle » doit être en minuscules sans accent (lettres, chiffres, _), commencer par une lettre.
124. L137 : Le pupitre « $cle » n’a pas de nom (ligne « nom: »).
125. L140 : Le nom « $nom » est donné à deux pupitres ({$noms[$simple]} et $cle).
126. L145 : $cle : l’instrument « $instrument » n’existe pas (clés possibles :
127. L148 : L’instrument « $instrument » est dans deux pupitres ({$places[$instrument]} et $cle).
128. L154 : Le pupitre «
129. L154 : » (fourre-tout) est obligatoire et doit être le dernier.
130. L162 : $cle : « $mot » est trop court pour être reconnu.
131. L166 : $cle : « $mot » est écrit deux fois ({$mots[$simple]} et $cle).
132. L170 : $cle : « $mot » est déjà reconnu dans
133. L199 : Pupitres inchangés : importer la configuration (champ « Clé » manquant), puis vider les caches.
134. L206 : Liste des pupitres illisible, pupitres inchangés :
135. L210 : La liste des pupitres contient des erreurs, pupitres inchangés :
136. L255 : Le pupitre « $nom » n’est plus dans la liste des pupitres mais il est gardé : $partitions partition(s), $musiciens musicien(s). Les reclasser, puis vider les caches.

### `web/modules/custom/partotheque/src/Titres.php`

137. L39 : Œuvres existantes
138. L39 : + Nouveau titre…

### `web/modules/custom/partotheque/src/Zip.php`

139. L45 : Un zip contient au maximum
140. L45 : partitions. Choisissez un concert ou un pupitre.
141. L55 : Sans titre
142. L56 : Partition
143. L58 : Le fichier de «
144. L58 : » est introuvable. Prévenez l’archiviste.
145. L68 : Aucune partition à télécharger.
146. L71 : Cette sélection est trop lourde (300 Mo au maximum). Choisissez un concert ou un pupitre.
147. L81 : Le zip n’a pas pu être créé. Réessayez avec moins de partitions.

### `web/modules/custom/partotheque/src/Form/ComptesActionForm.php`

148. L24 : Envoyer le lien de connexion
149. L25 : Bloquer
150. L26 : Débloquer
151. L27 : Supprimer
152. L60 : compte principal de l’administrateur
153. L61 : votre propre compte
154. L62 : compte bloqué
155. L63 : pas d’adresse email
156. L64 : déjà bloqué
157. L65 : déjà actif
158. L82 : Envoyer le lien de connexion à $n compte(s) ?
159. L83 : Bloquer $n compte(s) ?
160. L84 : Débloquer $n compte(s) ?
161. L85 : Supprimer $n compte(s) ?
162. L86 : Action inconnue
163. L92 : Chacun reçoit un email avec un lien valable 7 jours pour se connecter et choisir son mot de passe. Son mot de passe actuel reste valable tant qu’il n’en choisit pas un autre.
164. L93 : Ces personnes ne peuvent plus se connecter, dès maintenant. Leur compte est gardé : vous pourrez le débloquer.
165. L94 : Ces personnes peuvent de nouveau se connecter, avec leur mot de passe habituel.
166. L95 : Les comptes et les données personnelles (prénom, nom, email, pupitre) sont effacés définitivement. Pour seulement couper l’accès, bloquez plutôt.
167. L101 : Confirmer
168. L112 : Aucun des comptes cochés n’est concerné :
169. L112 : Aucun compte choisi : cochez-en dans la liste des musiciens.
170. L113 : Revenir à la liste
171. L124 : Non concernés :
172. L149 : compte(s)
173. L149 : bloqué(s).
174. L149 : débloqué(s).

### `web/modules/custom/partotheque/src/Form/DossierForm.php`

175. L36 : <p>Tous les PDF du dossier sont dans la partothèque.</p>
176. L38 : <p>Ces PDF sont dans le dossier du serveur, par exemple déposés avec FileZilla, mais pas dans la partothèque : personne ne les voit. Ajoutez-les pour les retrouver dans « À valider ».</p>
177. L39 : premiers sur
178. L39 : sont affichés.</p>
179. L47 : Ne peut pas être ajouté :
180. L47 : Peut être ajouté
181. L53 : Fichier
182. L53 : Taille
183. L53 : État
184. L59 : Ajouter à « À valider »
185. L61 : Supprimer les fichiers cochés
186. L62 : return confirm('Supprimer définitivement les fichiers cochés ?')
187. L70 : Cochez au moins un fichier.
188. L96 : $faits fichiers
189. L96 : 1 fichier
190. L96 : supprimé
191. L96 : ajouté
192. L99 : $refuses fichiers n’ont pas été ajoutés
193. L99 : 1 fichier n’a pas été ajouté
194. L99 : : voir la colonne État.

### `web/modules/custom/partotheque/src/Form/ImportComptesForm.php`

195. L39 : Fichier
196. L40 : Classeur (.xlsx, .ods : première feuille), CSV ou texte.
197. L44 : Ou coller la liste ici
198. L47 : Marie Martin marie.martin@exemple.fr\nJean Dupont jean.dupont@exemple.fr
199. L48 : Si un fichier est choisi, c’est lui qui est lu.
200. L52 : Vérifier la liste
201. L57 : <p>Corrigez si besoin, puis créez les comptes. Les lignes décochées sont ignorées.</p>
202. L60 : Créer
203. L60 : Prénom
204. L60 : Nom
205. L60 : Email
206. L60 : Identifiant
207. L60 : Remarque
208. L63 : ligne
209. L66 : Créer
210. L71 : Prénom
211. L71 : Nom
212. L71 : Email
213. L71 : Identifiant
214. L74 : $label de $who
215. L85 : Envoyer à chacun l’email avec le lien pour choisir son mot de passe
216. L86 : Le lien est valable 7 jours. Décoché, vous pourrez l’envoyer plus tard depuis la page Musiciens.
217. L91 : Créer les comptes
218. L94 : Revenir à la liste
219. L111 : Format de la liste
220. L112 : Une personne par ligne, avec trois colonnes : <strong>prénom</strong>, <strong>nom</strong>, <strong>email</strong>.
221. L113 : Prénom;Nom;Email
222. L114 : Marie;Martin;marie.martin@exemple.fr
223. L115 : Jean-Pierre;Le Gall;jp.legall@exemple.fr
224. L116 : Zoé;de la Tour;zoe@exemple.fr
225. L118 : <strong>Fichier :</strong> classeur Excel ou LibreOffice (.xlsx, .ods : la première feuille), CSV ou texte, {{ max }} personnes au maximum.
226. L119 : <strong>Copier-coller :</strong> sélectionnez les trois colonnes dans le tableur et collez-les. Le format « Marie Martin marie.martin@exemple.fr » marche aussi.
227. L120 : <strong>Séparateur :</strong> point-virgule, virgule ou tabulation.
228. L121 : <strong>Ligne de titres :</strong> facultative. Avec les titres « Prénom » et « Nom », les colonnes peuvent être dans n’importe quel ordre et les autres colonnes sont ignorées.
229. L122 : <strong>Email :</strong> obligatoire et différent pour chaque personne.
230. L125 : Comment l’identifiant est choisi
231. L126 : C’est le prénom, en minuscules et sans accents. S’il est déjà pris, on ajoute la première lettre du nom, puis les deux premières, puis le nom entier.
232. L128 : Dans l’ordre de la liste
233. L128 : Identifiant
234. L130 : Jean Dupont | jean
235. L131 : Jean Martin | jeanm
236. L132 : Jean Marchand | jeanma
237. L133 : Jean Mallet | jeanmallet
238. L134 : Jean-Pierre Le Gall | jean-pierre
239. L138 : À l’étape suivante, vous pourrez tout vérifier et corriger. Aucun compte n’est créé avant.
240. L150 : Ce fichier est vide, trop lourd (1 Mo au maximum) ou n’a pas été reçu.
241. L156 : Ce fichier compressé n’est pas un classeur lisible (.xlsx ou .ods). Copiez-collez plutôt les trois colonnes ci-dessous.
242. L162 : Ancien format Excel (.xls) : enregistrez-le en .xlsx, ou copiez-collez les trois colonnes ci-dessous.
243. L168 : Ce fichier n’est ni un classeur (.xlsx, .ods) ni du texte (.csv, .txt).
244. L174 : Choisissez un fichier ou collez une liste.
245. L179 : Aucune personne trouvée dans cette liste.
246. L182 : personnes au maximum à la fois.
247. L202 : A déjà un compte
248. L203 : Email déjà dans la liste
249. L204 : Email manquant
250. L205 : Email à corriger
251. L206 : Nom manquant
252. L225 : Aucun compte à créer.
253. L233 : Ligne
254. L235 : prénom manquant.
255. L238 : adresse email incorrecte.
256. L241 : cette adresse est déjà utilisée par un autre compte ou une autre ligne.
257. L247 : l’identifiant ne peut contenir que des lettres, des chiffres, des points et des tirets.
258. L250 : l’identifiant «
259. L250 : » est déjà pris.

### `web/modules/custom/partotheque/src/Form/InstrumentsForm.php`

260. L40 : <p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>
261. L41 : <p>Un nom manque ? Ajoutez-le dans « Personnalisés » de son pupitre. Exemple : « tambour » sur la ligne Percussions, et « Carmen - Tambour 1.pdf » ira dans Percussions.
262. L42 : Inutile d’écrire les pluriels en « s », les majuscules ou les accents. Un nom personnalisé passe avant les noms par défaut : écrit sur une autre ligne, il y déplace l’instrument (le nom par défaut apparaît alors barré).
263. L43 : Cliquer sur un nom par défaut le neutralise (« -nom » dans les personnalisés) : l’instrument est repéré mais le pupitre est à choisir dans « Import » ; cliquer à nouveau le rétablit.</p>
264. L44 : <p>Après l’enregistrement, les nouveaux PDF sans pupitre sont relus ; les partitions déjà classées ne changent pas.
265. L45 : Les pupitres et les noms par défaut viennent du fichier des pupitres choisi à l’installation : pour ajouter ou changer un pupitre, voir l’administrateur du site.</p>
266. L50 : Pupitre
267. L50 : Noms d’instruments
268. L50 : Partitions
269. L51 : Aucun pupitre : videz les caches pour appliquer la liste des pupitres.
270. L83 : Par défaut :
271. L83 : Cliquer pour neutraliser ou rétablir
272. L88 : Personnalisés
273. L92 : Noms personnalisés : (lecteur d’écran, suivi du pupitre)
274. L103 : Enregistrer
275. L118 : « $mot » est trop court pour être reconnu.
276. L126 : « $mot » est déjà personnalisé dans
277. L133 : « $simple » ne peut pas être à la fois neutralisé et personnalisé dans
278. L158 : « $nu » ne donne plus de pupitre : il sera à choisir dans « Import ».
279. L162 : « $nu » allait dans … : il ira désormais dans …
280. L172 : Rien à enregistrer.
281. L179 : Instruments enregistrés.
282. L179 : $n partitions sans pupitre ont été reconnues.
283. L179 : 1 partition sans pupitre a été reconnue.

### `web/modules/custom/partotheque/src/Form/ModifierForm.php`

284. L38 : Modifier $n partitions
285. L38 : Modifier 1 partition
286. L41 : Partitions choisies
287. L47 : Titre
288. L48 : Ne pas changer
289. L53 : Nouveau titre
290. L63 : Pupitres
291. L65 : Remplace les pupitres actuels. Rien de coché : les pupitres ne changent pas.
292. L69 : Enregistrer
293. L77 : Écrivez le nouveau titre.
294. L80 : Choisissez un titre ou un pupitre.
295. L99 : $n partitions modifiées.
296. L99 : $n partition modifiée.

### `web/modules/custom/partotheque/src/Form/OeuvresForm.php`

297. L38 : <h2 id="oeuvres">Toutes les œuvres (
298. L55 : Concert
299. L55 : – Concert –
300. L57 : Ajouter au concert
301. L58 : Retirer du concert
302. L59 : Rendre visible sans concert
303. L60 : Cacher
304. L70 : (désactivé)
305. L75 : Visible
306. L76 : Visible (concert)
307. L77 : Cachée
308. L89 : Modifier
309. L89 : Modifier (lecteur d’écran, suivi du titre)
310. L99 : Titre
311. L100 : Concerts
312. L101 : Pour les musiciens
313. L102 : Action
314. L112 : Cochez au moins une œuvre.
315. L116 : Choisissez quoi faire des œuvres cochées.
316. L119 : Choisissez le concert.
317. L148 : ajoutée(s) au concert
318. L149 : retirée(s) du concert
319. L150 : rendue(s) visible(s)
320. L151 : cachée(s)
321. L153 : $n œuvre(s) $quoi.
322. L157 : Toujours visibles car au programme d’un concert activé :
323. L158 : . Retirez-les du concert pour les cacher.

### `web/modules/custom/partotheque/src/Form/PartageForm.php`

324. L42 : <p>Aucune partition choisie : cochez-en dans la liste ou filtrez-la, puis « Créer un lien de partage ».</p>
325. L45 : <p>Un lien contient au maximum
326. L45 :  partitions. Choisissez un concert ou un pupitre.</p>
327. L57 : {{ n }} partition(s), {{ taille }}.
328. L57 : Contenu
329. L57 : Sans titre
330. L57 : Le zip est fabriqué maintenant : une partition modifiée ensuite ne change pas ce lien ; une partition supprimée du site supprime le lien.
331. L63 : Pour qui
332. L64 : Visible seulement dans la liste des liens, par exemple « Chef invité, concert de juin ».
333. L69 : Valable pendant (jours)
334. L70 : Jusqu’à minuit du dernier jour.
335. L78 : Nombre de téléchargements
336. L85 : <p class="description">Toute personne qui a le lien peut télécharger le zip, sans compte. Ne le donnez qu’à la personne concernée.</p>
337. L88 : Créer le lien
338. L91 : Annuler
339. L100 : Entre 1 et … jours.
340. L104 : Entre 1 et … téléchargements.
341. L118 : Lien créé : copiez-le ci-dessous et envoyez-le.

### `web/modules/custom/partotheque/src/Form/PartagesForm.php`

342. L39 : <p>Un lien de partage donne un zip de partitions à une personne sans compte (chef invité, musicien remplaçant…). Pour en créer un, cochez des partitions dans <a>Partitions</a> (ou filtrez la liste), puis « Créer un lien de partage ». Un lien vaut jusqu’à minuit de son dernier jour,
343. L39 :  jours au plus ; « Prolonger » repart d’aujourd’hui, « Autoriser » repart du nombre de téléchargements déjà faits. Les liens expirés ou épuisés sont effacés automatiquement, avec leur zip, comme ceux qui contiennent une partition supprimée du site.</p>
344. L43 : <p>Aucun lien de partage.</p>
345. L62 : Lien pour {{ nom }} (lecteur d’écran)
346. L62 : Copier
347. L63 : ce partage (lecteur d’écran, lien sans « Pour qui »)
348. L64 : Épuisé
349. L64 : Expiré
350. L87 : Jours
351. L88 : Prolonger
352. L89 : Téléchargements (champ de la barre)
353. L90 : Autoriser
354. L91 : Supprimer
355. L98 : Pour qui, partitions
356. L99 : Taille
357. L100 : Créé le
358. L101 : Valable jusqu’au
359. L102 : Téléchargements (colonne)
360. L103 : Lien
361. L111 : Place occupée par les zips :
362. L111 :  sur 
363. L116 : Supprimer les liens expirés ou épuisés
364. L137 : {{ n }} partition(s)
365. L138 : –
366. L145 : Cochez au moins un lien.
367. L149 : Entre 1 et … jours.
368. L153 : Entre 1 et … téléchargements.
369. L159 : $n lien(s) supprimé(s), avec leur zip. Ces adresses ne marchent plus.
370. L166 : $n lien(s) valable(s) jusqu’au $fin inclus. Un lien épuisé le reste : « Autoriser » lui redonne des téléchargements.
371. L172 : $n lien(s) : encore $encore téléchargement(s) chacun. Un lien expiré le reste : « Prolonger » lui redonne des jours.
372. L177 : $n lien(s) expiré(s) ou épuisé(s) supprimé(s).

### `web/modules/custom/partotheque/src/Form/RelanceForm.php`

373. L32 : <p>Tous les comptes actifs se sont déjà connectés.</p>
374. L36 : Comptes jamais connectés
375. L40 : Chacun reçoit un email avec un nouveau lien, valable 7 jours, pour choisir son mot de passe.
376. L44 : Envoyer les emails

### `web/modules/custom/partotheque/src/Form/SelectionTrait.php`

377. L32 : <p>Aucune partition choisie : cochez-en dans la liste (
378. L32 : au maximum).</p>

### `web/modules/custom/partotheque/src/Form/SupprimerForm.php`

379. L33 : Supprimer ces $n partitions ?
380. L33 : Supprimer cette partition ?
381. L37 : Les fichiers PDF seront effacés. Cette action est définitive.
382. L41 : Supprimer
383. L45 : Annuler
384. L65 : {% if titres %}<p><strong>{{ titres|length > 1 ? "Ces œuvres n’auront plus de partition et seront supprimées aussi" : "Cette œuvre n’aura plus de partition et sera supprimée aussi" }} :</strong> {{ titres|join(", ") }}.</p>{% endif %}
385. L78 : $n partitions supprimées.
386. L78 : $n partition supprimée.
387. L79 : Œuvres supprimées :
388. L79 : Œuvre supprimée :

### `web/modules/custom/partotheque/src/Form/ValiderForm.php`

389. L58 : Chercher des PDF déposés dans le dossier
390. L67 : <p>Rien à valider pour le moment.</p>
391. L94 : Œuvres existantes
392. L94 : + Nouveau titre…
393. L113 : Enregistrer sans valider
394. L114 : Valider la sélection
395. L114 : Valider
396. L116 : Supprimer la sélection
397. L117 : Supprimer définitivement les fichiers cochés ?
398. L123 : Titre (barre de lot)
399. L123 : Pupitre (barre de lot)
400. L230 : {{ total }} partitions à valider
401. L227 : Page précédente (lecteur d’écran)
402. L229 : Page suivante (lecteur d’écran)
403. L140 : Pages (lecteur d’écran)
404. L133 : Tout cocher (lecteur d’écran)
405. L134 : Fichier
406. L123 : Titre
407. L123 : Pupitre
408. L154 : Titre non reconnu
409. L151 : Titre
410. L159 : Nouveau titre
411. L164 : Même œuvre que « {titre} » ?
412. L167 : Rattacher à « {titre} »
413. L178 : Garder « {titre} »
414. L134 : Pupitre
415. L313 : 1 partition rattachée.
416. L313 : @count partitions rattachées.
417. L313 : Elles restent à valider.
418. L330 : L’œuvre « $ancien » s’appelle maintenant « $titre ». Les partitions restent à valider.
419. L342 : 1 partition rangée sous « @t ».
420. L342 : @count partitions rangées sous « @t ».
421. L350 : – Choisir –
422. L350 : + Plusieurs pupitres…
423. L353 : (nouveau)
424. L330 : Cocher (lecteur d’écran, suivi du nom du fichier)
425. L361 : Fichier manquant
426. L365 : <div class="description">Déjà publiée, sans pupitre</div>
427. L378 : Pupitres
428. L392 : Cochez au moins une ligne.
429. L400 : Écrivez le nouveau titre.
430. L404 : Cochez au moins un pupitre.
431. L404 : Choisissez le pupitre.
432. L444 : Il en reste $left à valider.
433. L446 : 1 partition validée.
434. L446 : @count partitions validées.
435. L447 : 1 fichier supprimé.
436. L447 : @count fichiers supprimés.
437. L448 : Modifications enregistrées.

### `web/modules/custom/partotheque/src/Plugin/Block/CompteBlock.php`

438. L50 : Passer en édition
439. L50 : Édition : revenir à la vue musicien
440. L55 : Vous voyez la liste comme un musicien. En édition : œuvres cachées, partitions à valider, liens Modifier.
441. L55 : Vous voyez tout, avec les liens de modification
442. L64 : Compte
443. L65 : Se déconnecter

### `web/modules/custom/partotheque/src/Controller/ConcertsController.php`

444. L88 : Œuvres sans concert
445. L89 : Les musiciens ne les voient pas, sauf celles rendues visibles. Ajoutez-les au programme d’un concert, ou rendez-les visibles dans le tableau en bas de page.
446. L90 : visible
447. L90 : Choisir les concerts de {{ o.titre }}
448. L90 : Choisir un concert
449. L93 : Aucun concert pour le moment.
450. L94 : Concerts passés
451. L98 : Permanent
452. L99 : Activé
453. L99 : Désactivé, invisible pour les musiciens
454. L99 : Modifier {{ c.nom }}
455. L99 : Modifier
456. L102 : Toutes les partitions du concert
457. L104 : Aucune œuvre au programme.
458. L111 : Autres œuvres disponibles

### `web/modules/custom/partotheque/src/Controller/EnvoiController.php`

459. L59 : Envoyer des PDF
460. L61 : Glissez les fichiers ici ou choisissez-les ({{ size }} au maximum par fichier). Le titre et l’instrument sont lus dans le nom du fichier, par exemple « Marche slave - Clarinette 1.pdf ». Rien n’est visible par les musiciens avant validation.
461. L63 : Avancement
462. L66 : Afficher les partitions envoyées
463. L68 : L’envoi demande JavaScript : activez-le dans votre navigateur.
464. L93 : fichier non reçu, peut-être trop lourd
465. L96 : fichier trop lourd
466. L96 : envoi interrompu
467. L99 : ce n’est pas un PDF

### `web/modules/custom/partotheque/src/Controller/PartageController.php`

468. L40 : L’orchestre {{ orchestre }} vous partage
469. L40 : On vous partage
470. L40 : {{ n }} partition(s) dans un fichier zip ({{ taille }}).
471. L40 : Télécharger le zip
472. L40 : Lien valable jusqu’au {{ fin }} inclus, encore {{ reste }} téléchargement(s).
473. L40 : Vos données : ce lien ne demande aucun compte et ne dépose aucun cookie. Le site ne garde rien de votre visite, seulement le nombre de téléchargements de ce lien et de chaque partition. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige.
474. L46 : d/m/Y (format de la date de fin)
475. L71 : Ce lien n’est plus valable : il a expiré, ou tous ses téléchargements ont été utilisés.
476. L71 : Pour en obtenir un nouveau, écrivez à <a>{{ contact }}</a>.

### `web/modules/custom/partotheque/src/Controller/ZipController.php`

477. L51 : La page a expiré : rechargez-la puis recommencez.

### `web/modules/custom/partotheque/src/Hook/ComptesHooks.php`

478. L30 : Sélectionner {{ nom }} (lecteur d’écran)

### `web/modules/custom/partotheque/src/Hook/ConcertHooks.php`

479. L44 : Modifier le concert
480. L44 : Ajouter un concert
481. L48 : Laissez vide pour un programme permanent, comme les cérémonies.
482. L51 : Programme
483. L55 : Cochez les œuvres jouées. Une œuvre peut être au programme de plusieurs concerts.
484. L55 : Aucune œuvre pour le moment : elles apparaissent ici après validation des partitions.
485. L84 : (aussi au programme de :
486. L89 : $n partitions
487. L89 : $n partition
488. L91 : Supprimer le concert «
489. L91 : » ?
490. L92 : <p>Cette action est définitive. Pour seulement cacher le concert aux musiciens, désactivez-le.</p>
491. L96 : Que faire du programme ?
492. L98 : Garder les œuvres et leurs partitions
493. L99 : Supprimer aussi le programme :
494. L99 : œuvres
495. L99 : 1 œuvre
496. L99 : et
497. L99 : $count partitions (PDF)
498. L99 : $count partition (PDF)
499. L103 : Les musiciens ne les verront plus, sauf au programme d’un autre concert activé.
500. L106 : <details open><summary>Seront supprimées si vous supprimez le programme</summary><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul></details>
501. L113 : <p>Toujours gardées, car jouées à un autre concert :</p><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul>

### `web/modules/custom/partotheque/src/Hook/FormHooks.php`

502. L28 : Administrateur
503. L28 : Gère tout, y compris les comptes.
504. L29 : Archiviste
505. L29 : Consulte les partitions, les envoie et gère les œuvres et les concerts.
506. L30 : Musicien
507. L30 : Consulte et télécharge les partitions.
508. L46 : Enregistrer
509. L74 : Titre
510. L77 : Change l’œuvre de cette partition seulement. Pour renommer l’œuvre, passez par la page Programmes.
511. L82 : Nouveau titre
512. L96 : Écrivez le nouveau titre.
513. L129 : Identifiant
514. L130 : Laissez vide pour utiliser le prénom : « marie ». S’il est déjà pris, ce sera « mariem », puis « mariema », puis « mariemartin ».
515. L134 : Adresse email
516. L140 : Envoyer un email avec un lien pour choisir son mot de passe
517. L143 : Créer le compte
518. L158 : Indiquez un prénom ou un identifiant.
519. L208 : Mon compte
520. L227 : Envoyer un email pour changer le mot de passe
521. L248 : Caractères autorisés : a-z A-Z 0-9 à-ÿ . - ' _ @ + et l’espace.
522. L262 : Oublié ? <a>Recevoir un lien par email</a>.
523. L265 : Email et mot de passe
524. L265 : Email (titre du cadre sans mot de passe)
525. L266 : Votre mot de passe actuel est demandé pour changer ces champs.
526. L310 : Email envoyé à
527. L310 : . Le lien est valable 7 jours.
528. L313 : L’email n’a pas pu être envoyé.
529. L329 : Rôle
530. L341 : Peut créer des liens de partage
531. L342 : Envoyer un zip de partitions à une personne sans compte (chef invité, remplaçant…). Déjà compris pour l’archiviste et l’administrateur.

### `web/modules/custom/partotheque/src/Hook/LoginHooks.php`

532. L17 : Identifiant
533. L28 : L’orchestre
534. L28 : L’association

### `web/modules/custom/partotheque/src/Hook/MenageHooks.php`

535. L64 : L’œuvre « $titre » n’a plus de partition : elle a été supprimée.
536. L86 : Supprimer la partition «
537. L89 : <p>Le fichier PDF sera effacé. Cette action est définitive.</p>{% if titres %}<p><strong>Cette œuvre n’aura plus de partition et sera supprimée aussi :</strong> {{ titres|join(", ") }}.</p>{% endif %}
538. L118 : Supprimer l’œuvre «
539. L121 : <p>{% if n %}<strong>{{ n > 1 ? n ~ " partitions (PDF) seront supprimées" : "1 partition (PDF) sera supprimée" }} avec elle.</strong> {% endif %}Cette action est définitive.</p>{% if concerts %}<p>Elle est au programme de : {{ concerts|join(", ") }}. Pour la retirer d’un concert sans la supprimer, décochez-la dans son programme.</p>{% endif %}
540. L140 : Bloquer le compte : plus d’accès, compte conservé
541. L143 : Supprimer le compte et ses données personnelles (les partitions ajoutées restent)

### `web/modules/custom/partotheque/src/Hook/ViewHooks.php`

542. L137 : Jamais
543. L144 : Supprimer
544. L144 : Supprimer {{ nom }} (lecteur d’écran)
545. L168 : Sélectionner {{ nom }} (lecteur d’écran)
546. L196 : <a>Indiquez votre pupitre</a> dans votre compte pour voir directement vos partitions.
547. L196 : Télécharger (zip)
548. L196 : Modifier la sélection
549. L196 : Créer un lien de partage
550. L196 : Supprimer la sélection
551. L274 : Rien pour ce pupitre
552. L274 : Aucune partition
553. L285 : Tous les concerts
554. L303 : Titre
555. L304 : Tous les titres
556. L311 : Tous les pupitres

### `web/themes/custom/partotheque_theme/js/theme.js`

557. L7 : Auto
558. L7 : Clair
559. L7 : Sombre
560. L23 : Thème : ${MODES[mode]}

### `web/themes/custom/partotheque_theme/templates/page.html.twig`

561. L7 : Partothèque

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

562. L17 : Compte

### `config/sync/block.block.partotheque_menu.yml`

563. L19 : Gestion

### `config/sync/field.field.media.partition.field_media_document.yml`

564. L14 : Fichier PDF

### `config/sync/field.field.media.partition.field_oeuvre.yml`

565. L13 : Œuvre

### `config/sync/field.field.media.partition.field_pupitres.yml`

566. L13 : Pupitres
567. L14 : Laisser vide pour les déduire du nom de fichier.

### `config/sync/field.field.node.oeuvre.field_concerts.yml`

568. L13 : Concerts

### `config/sync/field.field.node.oeuvre.field_noms_fichiers.yml`

569. L12 : Titres reconnus dans les noms de fichiers
570. L13 : Rempli automatiquement à l’envoi : un fichier portant l’un de ces titres est rattaché à cette œuvre.

### `config/sync/field.field.node.oeuvre.field_visible.yml`

571. L12 : Visible sans concert
572. L13 : Les musiciens voient cette œuvre même si elle n’est au programme d’aucun concert activé.

### `config/sync/field.field.taxonomy_term.concert.field_actif.yml`

573. L12 : Activé
574. L13 : Les musiciens voient le programme de ce concert.

### `config/sync/field.field.taxonomy_term.concert.field_date.yml`

575. L14 : Date

### `config/sync/field.field.user.user.field_nom.yml`

576. L13 : Nom

### `config/sync/field.field.user.user.field_prenom.yml`

577. L13 : Prénom

### `config/sync/field.field.user.user.field_pupitre.yml`

578. L14 : Pupitre
579. L15 : La liste des partitions s’ouvre directement sur ce pupitre. Vous pourrez toujours voir les autres.

### `config/sync/media.type.partition.yml`

580. L6 : Partition

### `config/sync/node.type.oeuvre.yml`

581. L5 : Œuvre

### `config/sync/system.site.yml`

582. L5 : Partothèque

### `config/sync/taxonomy.vocabulary.concert.yml`

583. L5 : Concert

### `config/sync/views.view.musiciens.yml`

584. L12 : Musiciens
585. L25 : Musiciens
586. L33 : Prénom
587. L43 : Nom
588. L55 : Identifiant
589. L65 : Pupitre
590. L77 : Email
591. L85 : Rôle
592. L96 : Accès
593. L110 : Dernière connexion
594. L128 : Action
595. L129 : Modifier
596. L148 : Aucun compte.

### `config/sync/views.view.partitions.yml`

597. L17 : Partitions
598. L30 : Partitions
599. L40 : Titre
600. L51 : Pupitre
601. L66 : Fichier
602. L76 : Téléchargements
603. L85 : Action
604. L86 : Modifier
605. L94 : Afficher
606. L111 : Aucune partition pour ces critères.
607. L154 : Concert
608. L175 : Pupitre
609. L206 : Œuvre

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
