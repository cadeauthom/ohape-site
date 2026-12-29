# Partothèque : textes français écrits dans le code

Ce fichier est simplement **la liste des textes français écrits dans le code de la partothèque**, c'est-à-dire
dans ce qui a été ajouté à Drupal pour ce site : module `partotheque`, thème `partotheque_theme` et configuration
`config/sync`. Drupal lui-même n'est pas concerné : ses textes sont traduits par ses paquets de langue.

À quoi sert la liste : **préparer une traduction** du site. Elle dit quels textes il faudra rendre traduisibles et
où les trouver, sans avoir à relire tout le code.

Chemins relatifs à `partitions/`, `L` = numéro de ligne au moment de l’extraction (29/12/2026, commit a4469d8, à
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
12. L34 : Aide

### `web/modules/custom/partotheque/partotheque.permissions.yml`

13. L2 : Créer des liens de partage

### `web/modules/custom/partotheque/partotheque.routing.yml`

14. L11 : Nouveaux PDF
15. L18 : PDF du dossier absents de la partothèque
16. L40 : Modifier des partitions
17. L47 : Supprimer des partitions
18. L54 : Ajouter plusieurs musiciens
19. L61 : Envoyer les liens de connexion
20. L68 : Instruments et pupitres
21. L75 : Aide de l’archiviste
22. L82 : Concerts et œuvres
23. L99 : Créer un lien de partage
24. L106 : Liens de partage
25. L113 : Partitions partagées
26. L133 : Plusieurs comptes

### `web/modules/custom/partotheque/js/comptes.js`

27. L14 : Tout cocher
28. L22 : Cochez des comptes dans la liste.

### `web/modules/custom/partotheque/js/envoi.js`

29. L31 : connexion interrompue
30. L33 : session expirée, reconnectez-vous
31. L34 : fichier trop lourd
32. L37 : erreur du serveur (${response.status})
33. L59 : ${done} sur ${total} fichiers traités…
34. L66 : ce n’est pas un PDF
35. L67 : fichier trop lourd
36. L72 : déjà dans la partothèque, non ajouté
37. L72 : erreur
38. L82 : ${ok} ${ok > 1 ? 'fichiers envoyés' : 'fichier envoyé'}${failed ? `, ${failed} non ${failed > 1 ? 'ajoutés' : 'ajouté'} :` : '.'}

### `web/modules/custom/partotheque/js/oeuvres.js`

39. L16 : Cochez des œuvres dans le tableau.

### `web/modules/custom/partotheque/js/partages.js`

40. L12 : Copié
41. L13 : Copier

### `web/modules/custom/partotheque/js/programme.js`

42. L12 : Chercher une œuvre
43. L13 : Chercher une œuvre

### `web/modules/custom/partotheque/js/valider.js`

44. L41 : ${n} cochée${n > 1 ? 's' : ''}
45. L41 : Aucune cochée
46. L59 : Ne pas changer
47. L71 : Nouveau titre
48. L72 : Nouveau titre

### `web/modules/custom/partotheque/js/zip.js`

49. L17 : Tout cocher
50. L27 : Télécharger la sélection (${chosen})
51. L27 : Tout télécharger (${boxes.length})
52. L30 : Créer un lien de partage (${chosen})
53. L30 : Créer un lien de partage (${boxes.length})
54. L37 : ${max} partitions au maximum : choisissez un concert ou un pupitre.

### `web/modules/custom/partotheque/src/Brouillons.php`

55. L112 : nom illisible, à renommer sans accents
56. L113 : envoi en cours, réessayez dans un instant
57. L114 : ce n’est pas un PDF
58. L115 : déjà dans la partothèque

### `web/modules/custom/partotheque/src/ComptesBatch.php`

59. L16 : Création des comptes
60. L24 : Envoi des emails
61. L59 : comptes créés.
62. L59 : 1 compte créé.
63. L62 : emails envoyés.
64. L62 : 1 email envoyé.
65. L62 : Le lien est valable 7 jours.
66. L65 : Compte déjà existant, non recréé :
67. L68 : Email non envoyé :
68. L71 : L’opération s’est arrêtée en route. Vérifiez la liste avant de recommencer.

### `web/modules/custom/partotheque/src/Concerts.php`

69. L47 : (permanent)
70. L47 : – désactivé
71. L101 : Pas encore visible par les musiciens :
72. L102 : . Pour cela,
73. L102 : ">ajoutez-le au programme d’un concert activé ou rendez-le visible</a>.

### `web/modules/custom/partotheque/src/ConcertsBatch.php`

74. L19 : Suppression du concert
75. L65 : La suppression s’est arrêtée en route. Recommencez pour la terminer.
76. L70 : Concert «
77. L70 : » supprimé
78. L71 : , avec
79. L71 : $n œuvres
80. L71 : 1 œuvre
81. L71 : et
82. L71 : $p partitions
83. L71 : $p partition

### `web/modules/custom/partotheque/src/MotDePasse.php`

84. L24 : Au moins
85. L24 : caractères, avec une minuscule, une majuscule et un chiffre, sans votre prénom, votre nom, votre identifiant
86. L25 : ni « $orchestre »
87. L25 : Évitez un mot de passe déjà utilisé ailleurs.
88. L36 : Le mot de passe doit contenir au moins
89. L36 : caractères.
90. L39 : Le mot de passe doit contenir au moins une minuscule, une majuscule et un chiffre.
91. L42 : Le mot de passe répète trop les mêmes caractères.
92. L49 : Le mot de passe ne doit contenir ni votre prénom, ni votre nom, ni votre identifiant.
93. L56 : Ce mot de passe est trop facile à deviner («

### `web/modules/custom/partotheque/src/Partages.php`

94. L52 : Le dossier des liens de partage ne peut pas être créé.
95. L56 : Les liens de partage occupent déjà toute la place prévue (3 Go) : supprimez-en dans « Liens de partage ».
96. L70 : Ce zip dépasserait la place prévue pour les liens de partage (3 Go) : supprimez des liens dans « Liens de partage » ou partagez moins de partitions.

### `web/modules/custom/partotheque/src/PupitresFichier.php`

97. L64 : fichier introuvable : $chemin
98. L68 : le fichier est vide ou mal écrit.
99. L74 : « $cle » : il manque « nom: », « instruments: » et « ajouts: » en dessous (avec deux espaces devant).
100. L78 : « $cle » : « $champ » doit être une liste entre crochets, par ex. [tambour, tambourin].
101. L133 : La clé « $cle » doit être en minuscules sans accent (lettres, chiffres, _), commencer par une lettre.
102. L137 : Le pupitre « $cle » n’a pas de nom (ligne « nom: »).
103. L140 : Le nom « $nom » est donné à deux pupitres ({$noms[$simple]} et $cle).
104. L145 : $cle : l’instrument « $instrument » n’existe pas (clés possibles :
105. L148 : L’instrument « $instrument » est dans deux pupitres ({$places[$instrument]} et $cle).
106. L154 : Le pupitre «
107. L154 : » (fourre-tout) est obligatoire et doit être le dernier.
108. L162 : $cle : « $mot » est trop court pour être reconnu.
109. L166 : $cle : « $mot » est écrit deux fois ({$mots[$simple]} et $cle).
110. L170 : $cle : « $mot » est déjà reconnu dans
111. L199 : Pupitres inchangés : importer la configuration (champ « Clé » manquant), puis vider les caches.
112. L206 : Liste des pupitres illisible, pupitres inchangés :
113. L210 : La liste des pupitres contient des erreurs, pupitres inchangés :
114. L255 : Le pupitre « $nom » n’est plus dans la liste des pupitres mais il est gardé : $partitions partition(s), $musiciens musicien(s). Les reclasser, puis vider les caches.

### `web/modules/custom/partotheque/src/Titres.php`

115. L39 : Œuvres existantes
116. L39 : + Nouveau titre…

### `web/modules/custom/partotheque/src/Zip.php`

117. L45 : Un zip contient au maximum
118. L45 : partitions. Choisissez un concert ou un pupitre.
119. L55 : Sans titre
120. L56 : Partition
121. L58 : Le fichier de «
122. L58 : » est introuvable. Prévenez l’archiviste.
123. L68 : Aucune partition à télécharger.
124. L71 : Cette sélection est trop lourde (300 Mo au maximum). Choisissez un concert ou un pupitre.
125. L81 : Le zip n’a pas pu être créé. Réessayez avec moins de partitions.

### `web/modules/custom/partotheque/src/Form/ComptesActionForm.php`

126. L24 : Envoyer le lien de connexion
127. L25 : Bloquer
128. L26 : Débloquer
129. L27 : Supprimer
130. L60 : compte principal de l’administrateur
131. L61 : votre propre compte
132. L62 : compte bloqué
133. L63 : pas d’adresse email
134. L64 : déjà bloqué
135. L65 : déjà actif
136. L82 : Envoyer le lien de connexion à $n compte(s) ?
137. L83 : Bloquer $n compte(s) ?
138. L84 : Débloquer $n compte(s) ?
139. L85 : Supprimer $n compte(s) ?
140. L86 : Action inconnue
141. L92 : Chacun reçoit un email avec un lien valable 7 jours pour se connecter et choisir son mot de passe. Son mot de passe actuel reste valable tant qu’il n’en choisit pas un autre.
142. L93 : Ces personnes ne peuvent plus se connecter, dès maintenant. Leur compte est gardé : vous pourrez le débloquer.
143. L94 : Ces personnes peuvent de nouveau se connecter, avec leur mot de passe habituel.
144. L95 : Les comptes et les données personnelles (prénom, nom, email, pupitre) sont effacés définitivement. Pour seulement couper l’accès, bloquez plutôt.
145. L101 : Confirmer
146. L112 : Aucun des comptes cochés n’est concerné :
147. L112 : Aucun compte choisi : cochez-en dans la liste des musiciens.
148. L113 : Revenir à la liste
149. L124 : Non concernés :
150. L149 : compte(s)
151. L149 : bloqué(s).
152. L149 : débloqué(s).

### `web/modules/custom/partotheque/src/Form/DossierForm.php`

153. L36 : <p>Tous les PDF du dossier sont dans la partothèque.</p>
154. L38 : <p>Ces PDF sont dans le dossier du serveur, par exemple déposés avec FileZilla, mais pas dans la partothèque : personne ne les voit. Ajoutez-les pour les retrouver dans « À valider ».</p>
155. L39 : premiers sur
156. L39 : sont affichés.</p>
157. L47 : Ne peut pas être ajouté :
158. L47 : Peut être ajouté
159. L53 : Fichier
160. L53 : Taille
161. L53 : État
162. L59 : Ajouter à « À valider »
163. L61 : Supprimer les fichiers cochés
164. L62 : return confirm('Supprimer définitivement les fichiers cochés ?')
165. L70 : Cochez au moins un fichier.
166. L96 : $faits fichiers
167. L96 : 1 fichier
168. L96 : supprimé
169. L96 : ajouté
170. L99 : $refuses fichiers n’ont pas été ajoutés
171. L99 : 1 fichier n’a pas été ajouté
172. L99 : : voir la colonne État.

### `web/modules/custom/partotheque/src/Form/ImportComptesForm.php`

173. L39 : Fichier
174. L40 : Classeur (.xlsx, .ods : première feuille), CSV ou texte.
175. L44 : Ou coller la liste ici
176. L47 : Marie Martin marie.martin@exemple.fr\nJean Dupont jean.dupont@exemple.fr
177. L48 : Si un fichier est choisi, c’est lui qui est lu.
178. L52 : Vérifier la liste
179. L57 : <p>Corrigez si besoin, puis créez les comptes. Les lignes décochées sont ignorées.</p>
180. L60 : Créer
181. L60 : Prénom
182. L60 : Nom
183. L60 : Email
184. L60 : Identifiant
185. L60 : Remarque
186. L63 : ligne
187. L66 : Créer
188. L71 : Prénom
189. L71 : Nom
190. L71 : Email
191. L71 : Identifiant
192. L74 : $label de $who
193. L85 : Envoyer à chacun l’email avec le lien pour choisir son mot de passe
194. L86 : Le lien est valable 7 jours. Décoché, vous pourrez l’envoyer plus tard depuis la page Musiciens.
195. L91 : Créer les comptes
196. L94 : Revenir à la liste
197. L111 : Format de la liste
198. L112 : Une personne par ligne, avec trois colonnes : <strong>prénom</strong>, <strong>nom</strong>, <strong>email</strong>.
199. L113 : Prénom;Nom;Email
200. L114 : Marie;Martin;marie.martin@exemple.fr
201. L115 : Jean-Pierre;Le Gall;jp.legall@exemple.fr
202. L116 : Zoé;de la Tour;zoe@exemple.fr
203. L118 : <strong>Fichier :</strong> classeur Excel ou LibreOffice (.xlsx, .ods : la première feuille), CSV ou texte, {{ max }} personnes au maximum.
204. L119 : <strong>Copier-coller :</strong> sélectionnez les trois colonnes dans le tableur et collez-les. Le format « Marie Martin marie.martin@exemple.fr » marche aussi.
205. L120 : <strong>Séparateur :</strong> point-virgule, virgule ou tabulation.
206. L121 : <strong>Ligne de titres :</strong> facultative. Avec les titres « Prénom » et « Nom », les colonnes peuvent être dans n’importe quel ordre et les autres colonnes sont ignorées.
207. L122 : <strong>Email :</strong> obligatoire et différent pour chaque personne.
208. L125 : Comment l’identifiant est choisi
209. L126 : C’est le prénom, en minuscules et sans accents. S’il est déjà pris, on ajoute la première lettre du nom, puis les deux premières, puis le nom entier.
210. L128 : Dans l’ordre de la liste
211. L128 : Identifiant
212. L130 : Jean Dupont | jean
213. L131 : Jean Martin | jeanm
214. L132 : Jean Marchand | jeanma
215. L133 : Jean Mallet | jeanmallet
216. L134 : Jean-Pierre Le Gall | jean-pierre
217. L138 : À l’étape suivante, vous pourrez tout vérifier et corriger. Aucun compte n’est créé avant.
218. L150 : Ce fichier est vide, trop lourd (1 Mo au maximum) ou n’a pas été reçu.
219. L156 : Ce fichier compressé n’est pas un classeur lisible (.xlsx ou .ods). Copiez-collez plutôt les trois colonnes ci-dessous.
220. L162 : Ancien format Excel (.xls) : enregistrez-le en .xlsx, ou copiez-collez les trois colonnes ci-dessous.
221. L168 : Ce fichier n’est ni un classeur (.xlsx, .ods) ni du texte (.csv, .txt).
222. L174 : Choisissez un fichier ou collez une liste.
223. L179 : Aucune personne trouvée dans cette liste.
224. L182 : personnes au maximum à la fois.
225. L202 : A déjà un compte
226. L203 : Email déjà dans la liste
227. L204 : Email manquant
228. L205 : Email à corriger
229. L206 : Nom manquant
230. L225 : Aucun compte à créer.
231. L233 : Ligne
232. L235 : prénom manquant.
233. L238 : adresse email incorrecte.
234. L241 : cette adresse est déjà utilisée par un autre compte ou une autre ligne.
235. L247 : l’identifiant ne peut contenir que des lettres, des chiffres, des points et des tirets.
236. L250 : l’identifiant «
237. L250 : » est déjà pris.

### `web/modules/custom/partotheque/src/Form/InstrumentsForm.php`

238. L40 : <p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>
239. L41 : <p>Un nom manque ? Ajoutez-le dans la colonne « Ajoutés sur le site », séparé des autres par une virgule. Exemple : « tambour, tambourin » sur la ligne Percussions, et « Carmen - Tambour 1.pdf » ira dans Percussions.
240. L42 : Inutile d’écrire les pluriels en « s », les majuscules ou les accents. Après l’enregistrement, les fichiers « À valider » sans pupitre sont relus ; les partitions déjà classées ne changent pas.</p>
241. L43 : <p>Les pupitres eux-mêmes et les autres colonnes viennent du fichier des pupitres choisi à l’installation : pour ajouter ou changer un pupitre, voir l’administrateur du site.</p>
242. L48 : Pupitre
243. L48 : Clé
244. L48 : Reconnus d’office
245. L48 : Ajouts du fichier
246. L48 : Ajoutés sur le site
247. L48 : Partitions
248. L49 : Aucun pupitre : videz les caches pour appliquer la liste des pupitres.
249. L59 : Ajoutés sur le site : (lecteur d’écran)
250. L70 : Enregistrer
251. L89 : « $mot » est trop court pour être reconnu.
252. L93 : « $mot » est déjà ajouté dans
253. L101 : « $mot » est déjà reconnu dans
254. L117 : Rien à enregistrer.
255. L121 : Instruments enregistrés.
256. L121 : $n partitions sans pupitre ont été reconnues.
257. L121 : 1 partition sans pupitre a été reconnue.

### `web/modules/custom/partotheque/src/Form/ModifierForm.php`

258. L38 : Modifier $n partitions
259. L38 : Modifier 1 partition
260. L41 : Partitions choisies
261. L47 : Titre
262. L48 : Ne pas changer
263. L53 : Nouveau titre
264. L63 : Pupitres
265. L65 : Remplace les pupitres actuels. Rien de coché : les pupitres ne changent pas.
266. L69 : Enregistrer
267. L77 : Écrivez le nouveau titre.
268. L80 : Choisissez un titre ou un pupitre.
269. L99 : $n partitions modifiées.
270. L99 : $n partition modifiée.

### `web/modules/custom/partotheque/src/Form/OeuvresForm.php`

271. L38 : <h2 id="oeuvres">Toutes les œuvres (
272. L55 : Concert
273. L55 : – Concert –
274. L57 : Ajouter au concert
275. L58 : Retirer du concert
276. L59 : Rendre visible sans concert
277. L60 : Cacher
278. L70 : (désactivé)
279. L75 : Visible
280. L76 : Visible (concert)
281. L77 : Cachée
282. L89 : Modifier
283. L89 : Modifier (lecteur d’écran, suivi du titre)
284. L99 : Titre
285. L100 : Concerts
286. L101 : Pour les musiciens
287. L102 : Action
288. L112 : Cochez au moins une œuvre.
289. L116 : Choisissez quoi faire des œuvres cochées.
290. L119 : Choisissez le concert.
291. L148 : ajoutée(s) au concert
292. L149 : retirée(s) du concert
293. L150 : rendue(s) visible(s)
294. L151 : cachée(s)
295. L153 : $n œuvre(s) $quoi.
296. L157 : Toujours visibles car au programme d’un concert activé :
297. L158 : . Retirez-les du concert pour les cacher.

### `web/modules/custom/partotheque/src/Form/PartageForm.php`

298. L42 : <p>Aucune partition choisie : cochez-en dans la liste ou filtrez-la, puis « Créer un lien de partage ».</p>
299. L45 : <p>Un lien contient au maximum
300. L45 : partitions. Choisissez un concert ou un pupitre.</p>
301. L57 : {{ n }} partition(s), {{ taille }}.
302. L57 : Contenu
303. L57 : Sans titre
304. L57 : Le zip est fabriqué maintenant : une partition modifiée ensuite ne change pas ce lien ; une partition supprimée du site supprime le lien.
305. L63 : Pour qui
306. L64 : Visible seulement dans la liste des liens, par exemple « Chef invité, concert de juin ».
307. L69 : Valable pendant (jours)
308. L77 : Nombre de téléchargements
309. L84 : <p class="description">Toute personne qui a le lien peut télécharger le zip, sans compte. Ne le donnez qu’à la personne concernée.</p>
310. L87 : Créer le lien
311. L90 : Annuler
312. L99 : Entre 1 et
313. L99 : jours.
314. L103 : Entre 1 et
315. L103 : téléchargements.
316. L117 : Lien créé : copiez-le ci-dessous et envoyez-le.

### `web/modules/custom/partotheque/src/Form/PartagesForm.php`

317. L37 : <p>Un lien de partage donne un zip de partitions à une personne sans compte (chef invité, musicien remplaçant…). Pour en créer un, cochez des partitions dans <a>Partitions</a> (ou filtrez la liste), puis « Créer un lien de partage ». Un lien vaut
318. L37 : jours au plus ; « Prolonger » repart d’aujourd’hui. Les liens expirés ou épuisés sont effacés automatiquement, avec leur zip, comme ceux qui contiennent une partition supprimée du site.</p>
319. L41 : <p>Aucun lien de partage.</p>
320. L54 : partition(s),
321. L60 : Lien pour {{ nom }} (lecteur d’écran)
322. L60 : Copier
323. L61 : ce partage (lecteur d’écran, lien sans « Pour qui »)
324. L62 : Épuisé
325. L62 : Expiré
326. L69 : Pour qui
327. L70 : Contenu
328. L71 : Créé le
329. L72 : Valable jusqu’au
330. L73 : Téléchargements
331. L74 : Lien
332. L80 : Place occupée par les zips :
333. L80 : sur
334. L85 : Prolonger de (jours)
335. L93 : Prolonger les liens cochés
336. L99 : Supprimer les liens cochés
337. L105 : Supprimer les liens expirés ou épuisés
338. L117 : Cochez au moins un lien.
339. L121 : Entre 1 et
340. L121 : jours.
341. L127 : $n lien(s) supprimé(s), avec leur zip. Ces adresses ne marchent plus.
342. L134 : $n lien(s) valable(s) jusqu’au $fin. Un lien épuisé reste épuisé : créez-en un nouveau.
343. L139 : $n lien(s) expiré(s) ou épuisé(s) supprimé(s).

### `web/modules/custom/partotheque/src/Form/RelanceForm.php`

344. L32 : <p>Tous les comptes actifs se sont déjà connectés.</p>
345. L36 : Comptes jamais connectés
346. L40 : Chacun reçoit un email avec un nouveau lien, valable 7 jours, pour choisir son mot de passe.
347. L44 : Envoyer les emails

### `web/modules/custom/partotheque/src/Form/SelectionTrait.php`

348. L32 : <p>Aucune partition choisie : cochez-en dans la liste (
349. L32 : au maximum).</p>

### `web/modules/custom/partotheque/src/Form/SupprimerForm.php`

350. L33 : Supprimer ces $n partitions ?
351. L33 : Supprimer cette partition ?
352. L37 : Les fichiers PDF seront effacés. Cette action est définitive.
353. L41 : Supprimer
354. L45 : Annuler
355. L65 : {% if titres %}<p><strong>{{ titres|length > 1 ? "Ces œuvres n’auront plus de partition et seront supprimées aussi" : "Cette œuvre n’aura plus de partition et sera supprimée aussi" }} :</strong> {{ titres|join(", ") }}.</p>{% endif %}
356. L78 : $n partitions supprimées.
357. L78 : $n partition supprimée.
358. L79 : Œuvres supprimées :
359. L79 : Œuvre supprimée :

### `web/modules/custom/partotheque/src/Form/ValiderForm.php`

360. L58 : Chercher des PDF déposés dans le dossier
361. L67 : <p>Rien à valider pour le moment.</p>
362. L91 : Œuvres existantes
363. L91 : + Nouveau titre…
364. L110 : Enregistrer sans valider
365. L111 : Valider la sélection
366. L111 : Valider
367. L113 : Supprimer la sélection
368. L114 : Supprimer définitivement les fichiers cochés ?
369. L120 : Titre (barre de lot)
370. L120 : Pupitre (barre de lot)
371. L123 : premières partitions sur
372. L123 : sont affichées. Les suivantes apparaîtront au fur et à mesure.</p>
373. L130 : Tout cocher (lecteur d’écran)
374. L131 : Fichier
375. L131 : Titre
376. L131 : Pupitre
377. L151 : Titre non reconnu
378. L151 : Titre
379. L156 : Nouveau titre
380. L161 : Même œuvre que « {titre} » ?
381. L164 : Rattacher
382. L166 : Rattacher ces partitions à « {titre} » (lecteur d’écran)
383. L186 : Pupitre
384. L227 : 1 partition rattachée.
385. L227 : @count partitions rattachées.
386. L227 : Elles restent à valider.
387. L235 : – Choisir –
388. L235 : + Plusieurs pupitres…
389. L238 : (nouveau)
390. L242 : Cocher (lecteur d’écran, suivi du nom du fichier)
391. L246 : Fichier manquant
392. L250 : <div class="description">Déjà publiée, sans pupitre</div>
393. L263 : Pupitres
394. L277 : Cochez au moins une ligne.
395. L285 : Écrivez le nouveau titre.
396. L289 : Cochez au moins un pupitre.
397. L289 : Choisissez le pupitre.
398. L329 : Il en reste $left à valider.
399. L331 : 1 partition validée.
400. L331 : @count partitions validées.
401. L332 : 1 fichier supprimé.
402. L332 : @count fichiers supprimés.
403. L333 : Modifications enregistrées.

### `web/modules/custom/partotheque/src/Plugin/Block/CompteBlock.php`

404. L50 : Passer en édition
405. L50 : Édition : revenir à la vue musicien
406. L55 : Vous voyez la liste comme un musicien. En édition : œuvres cachées, partitions à valider, liens Modifier.
407. L55 : Vous voyez tout, avec les liens de modification
408. L64 : Compte
409. L65 : Se déconnecter

### `web/modules/custom/partotheque/src/Controller/ConcertsController.php`

410. L88 : Œuvres sans concert
411. L89 : Les musiciens ne les voient pas, sauf celles rendues visibles. Ajoutez-les au programme d’un concert, ou rendez-les visibles dans le tableau en bas de page.
412. L90 : visible
413. L90 : Choisir les concerts de {{ o.titre }}
414. L90 : Choisir un concert
415. L93 : Aucun concert pour le moment.
416. L94 : Concerts passés
417. L98 : Permanent
418. L99 : Activé
419. L99 : Désactivé, invisible pour les musiciens
420. L99 : Modifier {{ c.nom }}
421. L99 : Modifier
422. L102 : Toutes les partitions du concert
423. L104 : Aucune œuvre au programme.
424. L111 : Autres œuvres disponibles

### `web/modules/custom/partotheque/src/Controller/EnvoiController.php`

425. L59 : Envoyer des PDF
426. L61 : Glissez les fichiers ici ou choisissez-les ({{ size }} au maximum par fichier). Le titre et l’instrument sont lus dans le nom du fichier, par exemple « Marche slave - Clarinette 1.pdf ». Rien n’est visible par les musiciens avant validation.
427. L63 : Avancement
428. L66 : Afficher les partitions envoyées
429. L68 : L’envoi demande JavaScript : activez-le dans votre navigateur.
430. L93 : fichier non reçu, peut-être trop lourd
431. L96 : fichier trop lourd
432. L96 : envoi interrompu
433. L99 : ce n’est pas un PDF

### `web/modules/custom/partotheque/src/Controller/PartageController.php`

434. L40 : L’orchestre {{ orchestre }} vous partage
435. L40 : On vous partage
436. L40 : {{ n }} partition(s) dans un fichier zip ({{ taille }}).
437. L40 : Télécharger le zip
438. L40 : Lien valable jusqu’au {{ fin }}, encore {{ reste }} téléchargement(s).
439. L40 : Vos données : ce lien ne demande aucun compte et ne dépose aucun cookie. Le site ne garde rien de votre visite, seulement le nombre de téléchargements de ce lien et de chaque partition. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige.
440. L46 : d/m/Y à H:i (format de la date de fin)
441. L71 : Ce lien n’est plus valable : il a expiré, ou tous ses téléchargements ont été utilisés.
442. L71 : Pour en obtenir un nouveau, écrivez à <a>{{ contact }}</a>.

### `web/modules/custom/partotheque/src/Controller/ZipController.php`

443. L51 : La page a expiré : rechargez-la puis recommencez.

### `web/modules/custom/partotheque/src/Hook/ComptesHooks.php`

444. L30 : Sélectionner {{ nom }} (lecteur d’écran)

### `web/modules/custom/partotheque/src/Hook/ConcertHooks.php`

445. L44 : Modifier le concert
446. L44 : Ajouter un concert
447. L48 : Laissez vide pour un programme permanent, comme les cérémonies.
448. L51 : Programme
449. L55 : Cochez les œuvres jouées. Une œuvre peut être au programme de plusieurs concerts.
450. L55 : Aucune œuvre pour le moment : elles apparaissent ici après validation des partitions.
451. L84 : (aussi au programme de :
452. L89 : $n partitions
453. L89 : $n partition
454. L91 : Supprimer le concert «
455. L91 : » ?
456. L92 : <p>Cette action est définitive. Pour seulement cacher le concert aux musiciens, désactivez-le.</p>
457. L96 : Que faire du programme ?
458. L98 : Garder les œuvres et leurs partitions
459. L99 : Supprimer aussi le programme :
460. L99 : œuvres
461. L99 : 1 œuvre
462. L99 : et
463. L99 : $count partitions (PDF)
464. L99 : $count partition (PDF)
465. L103 : Les musiciens ne les verront plus, sauf au programme d’un autre concert activé.
466. L106 : <details open><summary>Seront supprimées si vous supprimez le programme</summary><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul></details>
467. L113 : <p>Toujours gardées, car jouées à un autre concert :</p><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul>

### `web/modules/custom/partotheque/src/Hook/FormHooks.php`

468. L27 : Administrateur
469. L27 : Gère tout, y compris les comptes.
470. L28 : Archiviste
471. L28 : Consulte les partitions, les envoie et gère les œuvres et les concerts.
472. L29 : Musicien
473. L29 : Consulte et télécharge les partitions.
474. L45 : Enregistrer
475. L73 : Titre
476. L76 : Change l’œuvre de cette partition seulement. Pour renommer l’œuvre, passez par la page Concerts et œuvres.
477. L81 : Nouveau titre
478. L95 : Écrivez le nouveau titre.
479. L128 : Identifiant
480. L129 : Laissez vide pour utiliser le prénom : « marie ». S’il est déjà pris, ce sera « mariem », puis « mariema », puis « mariemartin ».
481. L133 : Adresse email
482. L139 : Envoyer un email avec un lien pour choisir son mot de passe
483. L142 : Créer le compte
484. L157 : Indiquez un prénom ou un identifiant.
485. L208 : Identifiant
486. L223 : Envoyer un email pour changer le mot de passe
487. L255 : Email envoyé à
488. L255 : . Le lien est valable 7 jours.
489. L258 : L’email n’a pas pu être envoyé.
490. L274 : Rôle
491. L286 : Peut créer des liens de partage
492. L287 : Envoyer un zip de partitions à une personne sans compte (chef invité, remplaçant…). Déjà compris pour l’archiviste et l’administrateur.

### `web/modules/custom/partotheque/src/Hook/LoginHooks.php`

493. L17 : Identifiant
494. L28 : L’orchestre
495. L28 : L’association

### `web/modules/custom/partotheque/src/Hook/MenageHooks.php`

496. L64 : L’œuvre « $titre » n’a plus de partition : elle a été supprimée.
497. L86 : Supprimer la partition «
498. L89 : <p>Le fichier PDF sera effacé. Cette action est définitive.</p>{% if titres %}<p><strong>Cette œuvre n’aura plus de partition et sera supprimée aussi :</strong> {{ titres|join(", ") }}.</p>{% endif %}
499. L118 : Supprimer l’œuvre «
500. L121 : <p>{% if n %}<strong>{{ n > 1 ? n ~ " partitions (PDF) seront supprimées" : "1 partition (PDF) sera supprimée" }} avec elle.</strong> {% endif %}Cette action est définitive.</p>{% if concerts %}<p>Elle est au programme de : {{ concerts|join(", ") }}. Pour la retirer d’un concert sans la supprimer, décochez-la dans son programme.</p>{% endif %}
501. L140 : Bloquer le compte : plus d’accès, compte conservé
502. L143 : Supprimer le compte et ses données personnelles (les partitions ajoutées restent)

### `web/modules/custom/partotheque/src/Hook/ViewHooks.php`

503. L137 : Jamais
504. L144 : Supprimer
505. L144 : Supprimer {{ nom }} (lecteur d’écran)
506. L168 : Sélectionner {{ nom }} (lecteur d’écran)
507. L196 : <a>Indiquez votre pupitre</a> dans votre compte pour voir directement vos partitions.
508. L196 : Télécharger (zip)
509. L196 : Modifier la sélection
510. L196 : Créer un lien de partage
511. L196 : Supprimer la sélection
512. L274 : Rien pour ce pupitre
513. L274 : Aucune partition
514. L285 : Tous les concerts
515. L303 : Titre
516. L304 : Tous les titres
517. L311 : Tous les pupitres

### `web/themes/custom/partotheque_theme/js/theme.js`

518. L7 : Auto
519. L7 : Clair
520. L7 : Sombre
521. L23 : Thème : ${MODES[mode]}

### `web/themes/custom/partotheque_theme/templates/page.html.twig`

522. L7 : Partothèque

## 2. Textes longs

### Aide de l’archiviste : `web/modules/custom/partotheque/src/Controller/AideController.php` (L27-L88, exemples L112-L117)

523. Ajouter des partitions
524. Nommez les PDF avec le <strong>titre</strong>, un tiret, puis l’<strong>instrument</strong>.
525. Dans <a href="{{ valider }}">Nouveaux PDF</a>, glissez les fichiers dans la zone d’envoi en haut de la page (ou choisissez-les). Ils s’affichent ensuite dans le tableau, par pages de 50. La pastille de l’onglet indique combien de partitions attendent.
526. Vérifiez le titre et le pupitre proposés, puis validez.
527. Dans <a href="{{ concerts }}">Concerts et œuvres</a>, créez ou modifiez le concert et cochez les œuvres de son programme. Les musiciens les voient à ce moment-là. Les œuvres sans concert sont affichées en haut de cette page.
528. Bien nommer les fichiers
529. Nom du fichier
530. Titre lu
531. Pupitre
532. – à choisir –
533. Marche slave - Clarinette 1.pdf
534. Marche slave - Trompette 2 en Sib.pdf
535. Marche slave - Flûte + Hautbois.pdf
536. Marche slave - Violon 1.pdf
537. Marche slave - Conducteur.pdf
538. et (entre deux pupitres lus, ex. « Flûtes et Hautbois »)
539. Le titre est tout ce qui précède l’instrument. Le nom du fichier est montré tel quel aux musiciens : gardez-y les précisions utiles (Sib, Ut, BC, TC, clé de Fa, « au choix »…).
540. Les abréviations courantes et les noms anglais sont reconnus (« cl. », « sax alto », « horn »…). Si l’instrument n’est pas reconnu, le pupitre reste à choisir avant de valider. L’administrateur peut ajouter des instruments et des pupitres. Une partition sans pupitre revient toujours dans « Nouveaux PDF ». Si vous corrigez un titre, il est retenu pour les prochains envois du même morceau.
541. Tous les noms d’instruments reconnus
542. Noms reconnus
543. Valider plusieurs lignes d’un coup
544. Cochez les lignes, ou le titre du groupe pour toutes les prendre. Une barre apparaît : le titre ou le pupitre choisi s’applique à toutes les lignes cochées. Utilisez ensuite le bouton de validation des lignes cochées. Ce que vous ne validez pas reste dans « Nouveaux PDF ».
545. Plusieurs écritures d’une même œuvre
546. Quand un nouveau titre ressemble beaucoup à une œuvre existante ou à un autre nouveau titre (« Avengers Suite » et « Avengers », « 10 - Carmen » et « Carmen », une faute de frappe…), son groupe affiche « Même œuvre que … ? ». « Rattacher » range ses partitions sous ce titre ; elles restent à valider. Si ce n’est pas la même œuvre, ignorez la proposition.
547. Beaucoup de fichiers à la fois
548. L’administrateur peut déposer les PDF par FTP (FileZilla…) dans le dossier <code>private/partitions/</code>. Dans « Nouveaux PDF », cliquez ensuite sur « Chercher des PDF déposés dans le dossier » pour les ajouter.
549. Rejouer une œuvre à un autre concert
550. N’envoyez pas les PDF une deuxième fois. Dans <a href="{{ concerts }}">Concerts et œuvres</a>, cochez l’œuvre dans le programme du nouveau concert : toutes ses partitions suivent.
551. Activer ou désactiver un concert
552. Les musiciens voient seulement le programme des concerts activés. Après un concert, décochez « Activé » : il disparaît de leur liste, mais rien n’est supprimé. Vous le voyez toujours (en édition). Une œuvre jouée aussi à un autre concert activé reste visible.
553. Un concert sans date est permanent : il n’est jamais rangé dans les concerts passés (les cérémonies, par exemple).
554. Œuvre visible sans concert
555. Une œuvre au programme d’aucun concert activé est cachée aux musiciens. Pour la leur montrer quand même (répertoire, lecture à vue…), cochez-la dans le tableau « Toutes les œuvres » en bas de <a href="{{ concerts }}">Concerts et œuvres</a> et choisissez « Rendre visible sans concert ». Les musiciens la trouvent dans « Autres œuvres disponibles ». « Cacher » la retire, sauf si elle est au programme d’un concert activé.
556. Ce même tableau ajoute ou retire d’un concert plusieurs œuvres d’un coup : cochez-les (Maj + clic pour une plage), choisissez le concert, puis « Ajouter au concert » ou « Retirer du concert » ; « Rendre visible sans concert » et « Cacher » ne demandent pas de concert.
557. Vue musicien et édition
558. Dans <a href="{{ partitions }}">Partitions</a> et <a href="{{ concerts }}">Concerts et œuvres</a>, vous voyez d’abord le site comme un musicien : seulement les concerts activés et les œuvres visibles, sans les liens de modification. « Passer en édition », dans le bandeau, montre tout : œuvres cachées, concerts désactivés, liens « Modifier », tableau de toutes les œuvres. Ce choix ne vaut que pour vous et jusqu’à la déconnexion. Les pages de gestion (Nouveaux PDF, Liens de partage…) montrent toujours tout.
559. Liens de partage
560. Pour donner des partitions à quelqu’un qui n’a pas de compte (chef invité, remplaçant…) : dans <a href="{{ partitions }}">Partitions</a>, cochez-les ou filtrez la liste, puis « Créer un lien de partage ». Choisissez la durée et le nombre de téléchargements, puis envoyez le lien. Toute personne qui a le lien peut télécharger le zip, sans se connecter. La liste des liens est dans <a href="{{ partages }}">Liens de partage</a> : « Copier » met le lien dans le presse-papiers. Un lien vaut 15 jours au plus ; « Prolonger les liens cochés » leur redonne jusqu’à 15 jours à partir d’aujourd’hui. Les liens expirés ou épuisés sont effacés automatiquement, comme ceux qui contiennent une partition supprimée ensuite, et vous pouvez en supprimer un à tout moment. L’administrateur peut donner ce droit à un musicien (case « Peut créer des liens de partage » de son compte).
561. Corriger ou supprimer
562. <strong>Une partition :</strong> liens « Modifier » et « Supprimer » dans <a href="{{ partitions }}">Partitions</a>. Pour en traiter plusieurs, cochez-les puis « Modifier la sélection » (titre, pupitres) ou « Supprimer la sélection ». Le PDF est effacé aussi, définitivement. Une œuvre qui perd sa dernière partition est supprimée, donc retirée des programmes.
563. <strong>Une œuvre :</strong> dans le tableau en bas de <a href="{{ concerts }}">Concerts et œuvres</a>, « Modifier ». La supprimer efface aussi toutes ses partitions et leurs PDF, définitivement.
564. <strong>Un concert :</strong> dans <a href="{{ concerts }}">Concerts et œuvres</a>. Au moment de le supprimer, vous choisissez de garder son programme ou de supprimer aussi les œuvres et leurs PDF. Une œuvre jouée à un autre concert est toujours gardée.
565. Un problème ? Écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>.

### Note RGPD de la page de connexion : `web/modules/custom/partotheque/src/Hook/LoginHooks.php` (L23-L32)

566. Accès réservé aux musiciens{% if orchestre %} de l’orchestre {{ orchestre }}{% endif %}. Pour obtenir un compte ou de l’aide : <a href="mailto:{{ contact }}">{{ contact }}</a>.
567. Vos données personnelles
568. {{ orchestre ? 'L’orchestre ' ~ orchestre : 'L’association' }} enregistre votre prénom, votre nom, votre pupitre si vous l’indiquez, votre identifiant, votre adresse email, votre mot de passe (sous forme hachée, donc illisible) ainsi que les dates de votre dernière connexion et de votre dernière visite. Ces données servent uniquement à donner aux adhérents l’accès aux partitions et à repérer les comptes inutilisés.
569. Pour chaque partition, le site enregistre seulement le nombre total de téléchargements, sans savoir qui les a faits. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige. Le seul cookie utilisé sert à rester connecté.
570. Votre compte est conservé pendant votre adhésion, puis bloqué et supprimé. Pour consulter, corriger ou faire supprimer vos données, écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>. Vous pouvez aussi adresser une réclamation à la CNIL.

## 3. Configuration (`config/sync`)

### `config/sync/block.block.partotheque_compte.yml`

571. L17 : Compte

### `config/sync/block.block.partotheque_menu.yml`

572. L19 : Gestion

### `config/sync/field.field.media.partition.field_media_document.yml`

573. L14 : Fichier PDF

### `config/sync/field.field.media.partition.field_oeuvre.yml`

574. L13 : Œuvre

### `config/sync/field.field.media.partition.field_pupitres.yml`

575. L13 : Pupitres
576. L14 : Laisser vide pour les déduire du nom de fichier.

### `config/sync/field.field.node.oeuvre.field_concerts.yml`

577. L13 : Concerts

### `config/sync/field.field.node.oeuvre.field_noms_fichiers.yml`

578. L12 : Titres reconnus dans les noms de fichiers
579. L13 : Rempli automatiquement à l’envoi : un fichier portant l’un de ces titres est rattaché à cette œuvre.

### `config/sync/field.field.node.oeuvre.field_visible.yml`

580. L12 : Visible sans concert
581. L13 : Les musiciens voient cette œuvre même si elle n’est au programme d’aucun concert activé.

### `config/sync/field.field.taxonomy_term.concert.field_actif.yml`

582. L12 : Activé
583. L13 : Les musiciens voient le programme de ce concert.

### `config/sync/field.field.taxonomy_term.concert.field_date.yml`

584. L14 : Date

### `config/sync/field.field.user.user.field_nom.yml`

585. L13 : Nom

### `config/sync/field.field.user.user.field_prenom.yml`

586. L13 : Prénom

### `config/sync/field.field.user.user.field_pupitre.yml`

587. L14 : Pupitre
588. L15 : La liste des partitions s’ouvre directement sur ce pupitre. Vous pourrez toujours voir les autres.

### `config/sync/media.type.partition.yml`

589. L6 : Partition

### `config/sync/node.type.oeuvre.yml`

590. L5 : Œuvre

### `config/sync/system.site.yml`

591. L5 : Partothèque

### `config/sync/taxonomy.vocabulary.concert.yml`

592. L5 : Concert

### `config/sync/views.view.musiciens.yml`

593. L12 : Musiciens
594. L25 : Musiciens
595. L33 : Prénom
596. L43 : Nom
597. L55 : Identifiant
598. L65 : Pupitre
599. L77 : Email
600. L85 : Rôle
601. L96 : Accès
602. L110 : Dernière connexion
603. L128 : Action
604. L129 : Modifier
605. L148 : Aucun compte.

### `config/sync/views.view.partitions.yml`

606. L17 : Partitions
607. L30 : Partitions
608. L40 : Titre
609. L51 : Pupitre
610. L66 : Fichier
611. L76 : Téléchargements
612. L85 : Action
613. L86 : Modifier
614. L94 : Afficher
615. L111 : Aucune partition pour ces critères.
616. L154 : Concert
617. L175 : Pupitre
618. L206 : Œuvre

### `config/sync/user.role.*.yml`

619. label : Musicien
620. label : Archiviste
621. label : Administrateur
622. label : Partage

### `config/sync/user.mail.yml (password_reset, register_admin_created)`

623. subject : Votre mot de passe – [site:name]
624. body : Bonjour,
625. body : Voici un lien pour choisir un nouveau mot de passe sur [site:name]. Il est valable 7 jours et utilisable une seule fois :
626. body : Votre identifiant : [user:name]
627. body : Si vous n’avez rien demandé, ignorez cet email : votre mot de passe actuel reste valable.
628. body : Une question ? Écrivez à [partotheque:contact].
629. subject : Votre accès – [site:name]
630. body : Un compte a été créé pour vous sur [site:name].
631. body : Choisissez votre mot de passe avec ce lien, valable 7 jours et utilisable une seule fois :
632. body : Ensuite, connectez-vous ici : [site:login-url]
