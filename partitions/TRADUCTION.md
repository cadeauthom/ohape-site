# Partothèque : textes en français écrits dans le code

Liste des phrases affichées par la partothèque qui sont écrites en dur en français (module `partotheque`,
thème `partotheque_theme`, configuration `config/sync`), pour préparer une traduction. Chemins relatifs à `partitions/`,
`L` = numéro de ligne au moment de l’extraction (29/12/2026, à revérifier si le code a changé).

Seulement les textes visibles sur le site (et dans les deux emails envoyés aux musiciens). Hors liste : les textes
du cœur de Drupal (déjà traduits par le paquet de langue), ceux qui n’apparaissent qu’en coulisses (descriptions de
modules, de tables, de champs sans formulaire), les commentaires du code, les scripts de test, les noms d’instruments
reconnus dans les noms de fichiers et les noms de pupitres des fichiers de pupitres (déjà modifiables via `nom:`).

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
8. L13 : Envoyer des PDF
9. L18 : À valider
10. L23 : Musiciens
11. L28 : Liens de partage
12. L33 : Instruments
13. L38 : Aide

### `web/modules/custom/partotheque/partotheque.permissions.yml`

14. L2 : Créer des liens de partage

### `web/modules/custom/partotheque/partotheque.routing.yml`

15. L5 : Envoyer des partitions
16. L12 : Partitions à valider
17. L19 : PDF du dossier absents de la partothèque
18. L41 : Modifier des partitions
19. L48 : Supprimer des partitions
20. L55 : Ajouter plusieurs musiciens
21. L62 : Envoyer les liens de connexion
22. L69 : Instruments et pupitres
23. L76 : Aide de l’archiviste
24. L83 : Concerts et œuvres
25. L100 : Créer un lien de partage
26. L107 : Liens de partage
27. L114 : Partitions partagées
28. L134 : Plusieurs comptes

### `web/modules/custom/partotheque/js/comptes.js`

29. L13 : Tout cocher
30. L18 : Appliquer (${chosen})
31. L18 : Appliquer
32. L19 : Cochez des comptes dans la liste.

### `web/modules/custom/partotheque/js/envoi.js`

33. L31 : connexion interrompue
34. L33 : session expirée, reconnectez-vous
35. L34 : fichier trop lourd
36. L37 : erreur du serveur (${response.status})
37. L59 : ${done} sur ${total} fichiers traités…
38. L66 : ce n’est pas un PDF
39. L67 : fichier trop lourd
40. L72 : déjà dans la partothèque, non ajouté
41. L72 : erreur
42. L82 : ${ok} ${ok > 1 ? 'fichiers envoyés' : 'fichier envoyé'}${failed ? `, ${failed} non ${failed > 1 ? 'ajoutés' : 'ajouté'} :` : '.'}

### `web/modules/custom/partotheque/js/partages.js`

43. L14 : Copié

### `web/modules/custom/partotheque/js/programme.js`

44. L12 : Chercher une œuvre
45. L13 : Chercher une œuvre

### `web/modules/custom/partotheque/js/valider.js`

46. L41 : ${n} cochée${n > 1 ? 's' : ''}
47. L41 : Aucune cochée
48. L59 : Ne pas changer
49. L71 : Nouveau titre
50. L72 : Nouveau titre

### `web/modules/custom/partotheque/js/zip.js`

51. L17 : Tout cocher
52. L27 : Télécharger la sélection (${chosen})
53. L27 : Tout télécharger (${boxes.length})
54. L30 : Créer un lien de partage (${chosen})
55. L30 : Créer un lien de partage (${boxes.length})
56. L37 : ${max} partitions au maximum : choisissez un concert ou un pupitre.

### `web/modules/custom/partotheque/src/Brouillons.php`

57. L97 : nom illisible, à renommer sans accents
58. L98 : envoi en cours, réessayez dans un instant
59. L99 : ce n’est pas un PDF
60. L100 : déjà dans la partothèque

### `web/modules/custom/partotheque/src/ComptesBatch.php`

61. L16 : Création des comptes
62. L24 : Envoi des emails
63. L59 : comptes créés.
64. L59 : 1 compte créé.
65. L62 : emails envoyés.
66. L62 : 1 email envoyé.
67. L62 : Le lien est valable 7 jours.
68. L65 : Compte déjà existant, non recréé :
69. L68 : Email non envoyé :
70. L71 : L’opération s’est arrêtée en route. Vérifiez la liste avant de recommencer.

### `web/modules/custom/partotheque/src/Concerts.php`

71. L47 : (permanent)
72. L47 : – désactivé
73. L101 : Pas encore visible par les musiciens :
74. L102 : . Pour cela,
75. L102 : ">ajoutez-le au programme d’un concert activé ou rendez-le visible</a>.

### `web/modules/custom/partotheque/src/ConcertsBatch.php`

76. L19 : Suppression du concert
77. L65 : La suppression s’est arrêtée en route. Recommencez pour la terminer.
78. L70 : Concert «
79. L70 : » supprimé
80. L71 : , avec
81. L71 : $n œuvres
82. L71 : 1 œuvre
83. L71 : et
84. L71 : $p partitions
85. L71 : $p partition

### `web/modules/custom/partotheque/src/MotDePasse.php`

86. L24 : Au moins
87. L24 : caractères, avec une minuscule, une majuscule et un chiffre, sans votre prénom, votre nom, votre identifiant
88. L25 : ni « $orchestre »
89. L25 : Évitez un mot de passe déjà utilisé ailleurs.
90. L36 : Le mot de passe doit contenir au moins
91. L36 : caractères.
92. L39 : Le mot de passe doit contenir au moins une minuscule, une majuscule et un chiffre.
93. L42 : Le mot de passe répète trop les mêmes caractères.
94. L49 : Le mot de passe ne doit contenir ni votre prénom, ni votre nom, ni votre identifiant.
95. L56 : Ce mot de passe est trop facile à deviner («

### `web/modules/custom/partotheque/src/Partages.php`

96. L47 : Le dossier des liens de partage ne peut pas être créé.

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

173. L39 : Fichier CSV
174. L44 : Ou coller la liste ici
175. L47 : Marie Martin marie.martin@exemple.fr\nJean Dupont jean.dupont@exemple.fr
176. L48 : Si un fichier est choisi, c’est lui qui est lu.
177. L52 : Vérifier la liste
178. L57 : <p>Corrigez si besoin, puis créez les comptes. Les lignes décochées sont ignorées.</p>
179. L60 : Créer
180. L60 : Prénom
181. L60 : Nom
182. L60 : Email
183. L60 : Identifiant
184. L60 : Remarque
185. L63 : ligne
186. L66 : Créer
187. L71 : Prénom
188. L71 : Nom
189. L71 : Email
190. L71 : Identifiant
191. L74 : $label de $who
192. L85 : Envoyer à chacun l’email avec le lien pour choisir son mot de passe
193. L86 : Le lien est valable 7 jours. Décoché, vous pourrez l’envoyer plus tard depuis la page Musiciens.
194. L91 : Créer les comptes
195. L94 : Revenir à la liste
196. L111 : Format de la liste
197. L112 : Une personne par ligne, avec trois colonnes : <strong>prénom</strong>, <strong>nom</strong>, <strong>email</strong>.
198. L113 : Prénom;Nom;Email
199. L114 : Marie;Martin;marie.martin@exemple.fr
200. L115 : Jean-Pierre;Le Gall;jp.legall@exemple.fr
201. L116 : Zoé;de la Tour;zoe@exemple.fr
202. L118 : <strong>Fichier :</strong> CSV ou texte (.csv, .txt), {{ max }} personnes au maximum. Un classeur .xlsx ou .ods n’est pas lu : dans le tableur, faites « Enregistrer sous », puis CSV.
203. L119 : <strong>Copier-coller :</strong> sélectionnez les trois colonnes dans le tableur et collez-les. Le format « Marie Martin marie.martin@exemple.fr » marche aussi.
204. L120 : <strong>Séparateur :</strong> point-virgule, virgule ou tabulation.
205. L121 : <strong>Ligne de titres :</strong> facultative. Avec les titres « Prénom » et « Nom », les colonnes peuvent être dans n’importe quel ordre et les autres colonnes sont ignorées.
206. L122 : <strong>Email :</strong> obligatoire et différent pour chaque personne.
207. L125 : Comment l’identifiant est choisi
208. L126 : C’est le prénom, en minuscules et sans accents. S’il est déjà pris, on ajoute la première lettre du nom, puis les deux premières, puis le nom entier.
209. L128 : Dans l’ordre de la liste
210. L128 : Identifiant
211. L130 : Jean Dupont | jean
212. L131 : Jean Martin | jeanm
213. L132 : Jean Marchand | jeanma
214. L133 : Jean Mallet | jeanmallet
215. L134 : Jean-Pierre Le Gall | jean-pierre
216. L138 : À l’étape suivante, vous pourrez tout vérifier et corriger. Aucun compte n’est créé avant.
217. L150 : Ce fichier est vide, trop lourd (1 Mo au maximum) ou n’a pas été reçu.
218. L155 : C’est un classeur, pas un CSV. Dans le tableur, faites « Enregistrer sous » et choisissez CSV, ou copiez-collez les trois colonnes ci-dessous.
219. L161 : Choisissez un fichier ou collez une liste.
220. L166 : Aucune personne trouvée dans cette liste.
221. L169 : personnes au maximum à la fois.
222. L189 : A déjà un compte
223. L190 : Email déjà dans la liste
224. L191 : Email manquant
225. L192 : Email à corriger
226. L193 : Nom manquant
227. L212 : Aucun compte à créer.
228. L220 : Ligne
229. L222 : prénom manquant.
230. L225 : adresse email incorrecte.
231. L228 : cette adresse est déjà utilisée par un autre compte ou une autre ligne.
232. L234 : l’identifiant ne peut contenir que des lettres, des chiffres, des points et des tirets.
233. L237 : l’identifiant «
234. L237 : » est déjà pris.

### `web/modules/custom/partotheque/src/Form/InstrumentsForm.php`

235. L40 : <p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>
236. L41 : <p>Un nom manque ? Ajoutez-le dans la colonne « Ajoutés sur le site », séparé des autres par une virgule. Exemple : « tambour, tambourin » sur la ligne Percussions, et « Carmen - Tambour 1.pdf » ira dans Percussions.
237. L42 : Inutile d’écrire les pluriels en « s », les majuscules ou les accents. Après l’enregistrement, les fichiers « À valider » sans pupitre sont relus ; les partitions déjà classées ne changent pas.</p>
238. L43 : <p>Les pupitres eux-mêmes et les autres colonnes viennent du fichier des pupitres choisi à l’installation : pour ajouter ou changer un pupitre, voir l’administrateur du site.</p>
239. L48 : Pupitre
240. L48 : Clé
241. L48 : Reconnus d’office
242. L48 : Ajouts du fichier
243. L48 : Ajoutés sur le site
244. L48 : Partitions
245. L49 : Aucun pupitre : videz les caches pour appliquer la liste des pupitres.
246. L59 : Ajoutés sur le site : (lecteur d’écran)
247. L70 : Enregistrer
248. L89 : « $mot » est trop court pour être reconnu.
249. L93 : « $mot » est déjà ajouté dans
250. L101 : « $mot » est déjà reconnu dans
251. L117 : Rien à enregistrer.
252. L121 : Instruments enregistrés.
253. L121 : $n partitions sans pupitre ont été reconnues.
254. L121 : 1 partition sans pupitre a été reconnue.

### `web/modules/custom/partotheque/src/Form/ModifierForm.php`

255. L38 : Modifier $n partitions
256. L38 : Modifier 1 partition
257. L41 : Partitions choisies
258. L47 : Titre
259. L48 : Ne pas changer
260. L53 : Nouveau titre
261. L63 : Pupitres
262. L65 : Remplace les pupitres actuels. Rien de coché : les pupitres ne changent pas.
263. L69 : Enregistrer
264. L77 : Écrivez le nouveau titre.
265. L80 : Choisissez un titre ou un pupitre.
266. L99 : $n partitions modifiées.
267. L99 : $n partition modifiée.

### `web/modules/custom/partotheque/src/Form/OeuvresForm.php`

268. L38 : <h2 id="oeuvres">Toutes les œuvres (
269. L45 : Pour les œuvres cochées
270. L47 : Ajouter au concert
271. L48 : Retirer du concert
272. L49 : Rendre visible sans concert
273. L50 : Cacher (visible seulement par les concerts)
274. L52 : – Choisir –
275. L56 : Concert
276. L58 : – Concert –
277. L61 : Appliquer
278. L69 : (désactivé)
279. L74 : Visible
280. L75 : Visible (concert)
281. L76 : Cachée
282. L88 : Modifier
283. L90 : Modifier (lecteur d’écran, suivi du titre)
284. L98 : Titre
285. L99 : Concerts
286. L100 : Pour les musiciens
287. L101 : Action
288. L111 : Cochez au moins une œuvre.
289. L115 : Choisissez quoi faire des œuvres cochées.
290. L118 : Choisissez le concert.
291. L142 : ajoutée(s) au concert
292. L143 : retirée(s) du concert
293. L144 : rendue(s) visible(s)
294. L145 : cachée(s)
295. L147 : $n œuvre(s) $quoi.
296. L151 : Toujours visibles car au programme d’un concert activé :
297. L152 : . Retirez-les du concert pour les cacher.

### `web/modules/custom/partotheque/src/Form/PartageForm.php`

298. L42 : <p>Aucune partition choisie : cochez-en dans la liste ou filtrez-la, puis « Créer un lien de partage ».</p>
299. L45 : <p>Un lien contient au maximum
300. L45 : partitions. Choisissez un concert ou un pupitre.</p>
301. L57 : {{ n }} partition(s), {{ taille }}.
302. L57 : Le zip est fabriqué maintenant : les partitions modifiées ou supprimées ensuite ne changent pas ce lien.
303. L57 : Contenu
304. L57 : Sans titre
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

317. L35 : <p>Un lien de partage donne un zip de partitions à une personne sans compte (chef invité, musicien remplaçant…). Pour en créer un, cochez des partitions dans <a>Partitions</a> (ou filtrez la liste), puis « Créer un lien de partage ». Les liens expirés ou épuisés sont effacés automatiquement, avec leur zip.</p>
318. L39 : <p>Aucun lien de partage.</p>
319. L52 : partition(s),
320. L58 : Lien pour {{ nom }} (lecteur d’écran)
321. L59 : ce partage (lecteur d’écran, lien sans « Pour qui »)
322. L60 : Épuisé
323. L60 : Expiré
324. L66 : Pour qui
325. L67 : Contenu
326. L68 : Créé le
327. L69 : Valable jusqu’au
328. L70 : Téléchargements
329. L71 : Lien
330. L77 : Place occupée par les zips :
331. L82 : Supprimer les liens cochés
332. L88 : Supprimer les liens expirés ou épuisés
333. L99 : Cochez au moins un lien.
334. L105 : $n lien(s) supprimé(s), avec leur zip. Ces adresses ne marchent plus.
335. L110 : $n lien(s) expiré(s) ou épuisé(s) supprimé(s).

### `web/modules/custom/partotheque/src/Form/RelanceForm.php`

336. L32 : <p>Tous les comptes actifs se sont déjà connectés.</p>
337. L36 : Comptes jamais connectés
338. L40 : Chacun reçoit un email avec un nouveau lien, valable 7 jours, pour choisir son mot de passe.
339. L44 : Envoyer les emails

### `web/modules/custom/partotheque/src/Form/SelectionTrait.php`

340. L32 : <p>Aucune partition choisie : cochez-en dans la liste (
341. L32 : au maximum).</p>

### `web/modules/custom/partotheque/src/Form/SupprimerForm.php`

342. L33 : Supprimer ces $n partitions ?
343. L33 : Supprimer cette partition ?
344. L37 : Les fichiers PDF seront effacés. Cette action est définitive.
345. L41 : Supprimer
346. L45 : Annuler
347. L65 : {% if titres %}<p><strong>{{ titres|length > 1 ? "Ces œuvres n’auront plus de partition et seront supprimées aussi" : "Cette œuvre n’aura plus de partition et sera supprimée aussi" }} :</strong> {{ titres|join(", ") }}.</p>{% endif %}
348. L78 : $n partitions supprimées.
349. L78 : $n partition supprimée.
350. L79 : Œuvres supprimées :
351. L79 : Œuvre supprimée :

### `web/modules/custom/partotheque/src/Form/ValiderForm.php`

352. L49 : Chercher des PDF déposés dans le dossier
353. L60 : <p>Rien à valider pour le moment.</p><p><a class="button" href="{{ url }}">Envoyer des PDF</a></p>
354. L86 : Œuvres existantes
355. L86 : + Nouveau titre…
356. L105 : Enregistrer sans valider
357. L106 : Valider la sélection
358. L108 : Supprimer la sélection
359. L109 : Supprimer définitivement les fichiers cochés ?
360. L115 : Titre (barre de lot)
361. L115 : Pupitre (barre de lot)
362. L118 : premières partitions sur
363. L118 : sont affichées. Les suivantes apparaîtront au fur et à mesure.</p>
364. L125 : Tout cocher (lecteur d’écran)
365. L126 : Fichier
366. L126 : Titre
367. L126 : Pupitre
368. L139 : Titre non reconnu
369. L155 : – Choisir –
370. L155 : + Plusieurs pupitres…
371. L158 : (nouveau)
372. L162 : Cocher (lecteur d’écran, suivi du nom du fichier)
373. L166 : Fichier manquant
374. L170 : <div class="description">Déjà publiée, sans pupitre</div>
375. L173 : Titre
376. L176 : Nouveau titre
377. L180 : Pupitre
378. L183 : Pupitres
379. L186 : Valider
380. L197 : Cochez au moins une ligne.
381. L205 : Écrivez le nouveau titre.
382. L209 : Cochez au moins un pupitre.
383. L209 : Choisissez le pupitre.
384. L249 : Il en reste $left à valider.
385. L251 : 1 partition validée.
386. L251 : @count partitions validées.
387. L252 : 1 fichier supprimé.
388. L252 : @count fichiers supprimés.
389. L253 : Modifications enregistrées.

### `web/modules/custom/partotheque/src/Plugin/Block/CompteBlock.php`

390. L49 : Vue musicien : revenir à l’édition
391. L49 : Vue musicien
392. L54 : Vous voyez le site comme un musicien
393. L54 : Voir le site comme un musicien
394. L63 : Compte
395. L64 : Se déconnecter

### `web/modules/custom/partotheque/src/Controller/ConcertsController.php`

396. L88 : Œuvres sans concert
397. L89 : Les musiciens ne les voient pas, sauf celles rendues visibles. Ajoutez-les au programme d’un concert, ou rendez-les visibles dans le tableau en bas de page.
398. L90 : visible
399. L90 : Choisir les concerts de {{ o.titre }}
400. L90 : Choisir un concert
401. L93 : Aucun concert pour le moment.
402. L94 : Concerts passés
403. L98 : Permanent
404. L99 : Activé
405. L99 : Désactivé, invisible pour les musiciens
406. L99 : Modifier {{ c.nom }}
407. L99 : Modifier
408. L102 : Toutes les partitions du concert
409. L104 : Aucune œuvre au programme.
410. L111 : Autres œuvres disponibles

### `web/modules/custom/partotheque/src/Controller/EnvoiController.php`

411. L48 : Le titre et l’instrument sont lus dans le nom du fichier, par exemple « Marche slave - Clarinette 1.pdf ». Rien n’est visible par les musiciens avant validation.
412. L49 : Fichiers PDF
413. L51 : {{ size }} au maximum par fichier. Vous pouvez aussi les glisser ici.
414. L53 : Avancement
415. L56 : Continuer vers la validation
416. L58 : L’envoi demande JavaScript : activez-le dans votre navigateur.
417. L83 : fichier non reçu, peut-être trop lourd
418. L86 : fichier trop lourd
419. L86 : envoi interrompu
420. L89 : ce n’est pas un PDF

### `web/modules/custom/partotheque/src/Controller/PartageController.php`

421. L40 : L’orchestre {{ orchestre }} vous partage
422. L40 : On vous partage
423. L40 : {{ n }} partition(s) dans un fichier zip ({{ taille }}).
424. L40 : Télécharger le zip
425. L40 : Lien valable jusqu’au {{ fin }}, encore {{ reste }} téléchargement(s).
426. L46 : d/m/Y à H:i (format de la date de fin)
427. L70 : Ce lien n’est plus valable : il a expiré, ou tous ses téléchargements ont été utilisés.
428. L70 : Pour en obtenir un nouveau, écrivez à <a>{{ contact }}</a>.

### `web/modules/custom/partotheque/src/Controller/ZipController.php`

429. L51 : La page a expiré : rechargez-la puis recommencez.

### `web/modules/custom/partotheque/src/Hook/ComptesHooks.php`

430. L30 : Sélectionner {{ nom }} (lecteur d’écran)
431. L42 : Pour les comptes cochés
432. L42 : Appliquer

### `web/modules/custom/partotheque/src/Hook/ConcertHooks.php`

433. L44 : Modifier le concert
434. L44 : Ajouter un concert
435. L48 : Laissez vide pour un programme permanent, comme les cérémonies.
436. L51 : Programme
437. L55 : Cochez les œuvres jouées. Une œuvre peut être au programme de plusieurs concerts.
438. L55 : Aucune œuvre pour le moment : elles apparaissent ici après validation des partitions.
439. L84 : (aussi au programme de :
440. L89 : $n partitions
441. L89 : $n partition
442. L91 : Supprimer le concert «
443. L91 : » ?
444. L92 : <p>Cette action est définitive. Pour seulement cacher le concert aux musiciens, désactivez-le.</p>
445. L96 : Que faire du programme ?
446. L98 : Garder les œuvres et leurs partitions
447. L99 : Supprimer aussi le programme :
448. L99 : œuvres
449. L99 : 1 œuvre
450. L99 : et
451. L99 : $count partitions (PDF)
452. L99 : $count partition (PDF)
453. L103 : Les musiciens ne les verront plus, sauf au programme d’un autre concert activé.
454. L106 : <details open><summary>Seront supprimées si vous supprimez le programme</summary><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul></details>
455. L113 : <p>Toujours gardées, car jouées à un autre concert :</p><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul>

### `web/modules/custom/partotheque/src/Hook/FormHooks.php`

456. L27 : Administrateur
457. L27 : Gère tout, y compris les comptes.
458. L28 : Archiviste
459. L28 : Consulte les partitions, les envoie et gère les œuvres et les concerts.
460. L29 : Musicien
461. L29 : Consulte et télécharge les partitions.
462. L45 : Enregistrer
463. L73 : Titre
464. L76 : Change l’œuvre de cette partition seulement. Pour renommer l’œuvre, passez par la page Concerts et œuvres.
465. L81 : Nouveau titre
466. L95 : Écrivez le nouveau titre.
467. L128 : Identifiant
468. L129 : Laissez vide pour utiliser le prénom : « marie ». S’il est déjà pris, ce sera « mariem », puis « mariema », puis « mariemartin ».
469. L133 : Adresse email
470. L139 : Envoyer un email avec un lien pour choisir son mot de passe
471. L142 : Créer le compte
472. L157 : Indiquez un prénom ou un identifiant.
473. L208 : Identifiant
474. L223 : Envoyer un email pour changer le mot de passe
475. L255 : Email envoyé à
476. L255 : . Le lien est valable 7 jours.
477. L258 : L’email n’a pas pu être envoyé.
478. L271 : Rôle

### `web/modules/custom/partotheque/src/Hook/LoginHooks.php`

479. L17 : Identifiant
480. L28 : L’orchestre
481. L28 : L’association

### `web/modules/custom/partotheque/src/Hook/MenageHooks.php`

482. L61 : L’œuvre « $titre » n’a plus de partition : elle a été supprimée.
483. L83 : Supprimer la partition «
484. L86 : <p>Le fichier PDF sera effacé. Cette action est définitive.</p>{% if titres %}<p><strong>Cette œuvre n’aura plus de partition et sera supprimée aussi :</strong> {{ titres|join(", ") }}.</p>{% endif %}
485. L115 : Supprimer l’œuvre «
486. L118 : <p>{% if n %}<strong>{{ n > 1 ? n ~ " partitions (PDF) seront supprimées" : "1 partition (PDF) sera supprimée" }} avec elle.</strong> {% endif %}Cette action est définitive.</p>{% if concerts %}<p>Elle est au programme de : {{ concerts|join(", ") }}. Pour la retirer d’un concert sans la supprimer, décochez-la dans son programme.</p>{% endif %}
487. L137 : Bloquer le compte : plus d’accès, compte conservé
488. L140 : Supprimer le compte et ses données personnelles (les partitions ajoutées restent)

### `web/modules/custom/partotheque/src/Hook/ViewHooks.php`

489. L137 : Jamais
490. L144 : Supprimer
491. L144 : Supprimer {{ nom }} (lecteur d’écran)
492. L168 : Sélectionner {{ nom }} (lecteur d’écran)
493. L196 : <a>Indiquez votre pupitre</a> dans votre compte pour voir directement vos partitions.
494. L196 : Télécharger (zip)
495. L196 : Modifier la sélection
496. L196 : Créer un lien de partage
497. L196 : Supprimer la sélection
498. L274 : Rien pour ce pupitre
499. L274 : Aucune partition
500. L285 : Tous les concerts
501. L303 : Titre
502. L304 : Tous les titres
503. L311 : Tous les pupitres

### `web/themes/custom/partotheque_theme/js/theme.js`

504. L7 : Auto
505. L7 : Clair
506. L7 : Sombre
507. L23 : Thème : ${MODES[mode]}

### `web/themes/custom/partotheque_theme/templates/page.html.twig`

508. L7 : Partothèque

## 2. Textes longs

### Aide de l’archiviste : `web/modules/custom/partotheque/src/Controller/AideController.php` (L27-L86, exemples L111-L116)

509. Ajouter des partitions
510. Nommez les PDF avec le <strong>titre</strong>, un tiret, puis l’<strong>instrument</strong>.
511. Allez dans <a href="{{ envoi }}">Envoyer des PDF</a> et choisissez les fichiers. Ils s’affichent ensuite par pages de 50 dans « À valider ».
512. Dans <a href="{{ valider }}">À valider</a>, vérifiez le titre et le pupitre proposés, puis validez.
513. Dans <a href="{{ concerts }}">Concerts et œuvres</a>, créez ou modifiez le concert et cochez les œuvres de son programme. Les musiciens les voient à ce moment-là. Les œuvres sans concert sont affichées en haut de cette page.
514. Bien nommer les fichiers
515. Nom du fichier
516. Titre lu
517. Pupitre
518. – à choisir –
519. Marche slave - Clarinette 1.pdf
520. Marche slave - Trompette 2 en Sib.pdf
521. Marche slave - Flûte + Hautbois.pdf
522. Marche slave - Violon 1.pdf
523. Marche slave - Conducteur.pdf
524. et (entre deux pupitres lus, ex. « Flûtes et Hautbois »)
525. Le titre est tout ce qui précède l’instrument. Le nom du fichier est montré tel quel aux musiciens : gardez-y les précisions utiles (Sib, Ut, BC, TC, clé de Fa, « au choix »…).
526. Les abréviations courantes et les noms anglais sont reconnus (« cl. », « sax alto », « horn »…). Si l’instrument n’est pas reconnu, le pupitre reste à choisir avant de valider. L’administrateur peut ajouter des instruments et des pupitres. Une partition sans pupitre revient toujours dans « À valider ». Si vous corrigez un titre, il est retenu pour les prochains envois du même morceau.
527. Tous les noms d’instruments reconnus
528. Noms reconnus
529. Valider plusieurs lignes d’un coup
530. Cochez les lignes, ou le titre du groupe pour toutes les prendre. Une barre apparaît : le titre ou le pupitre choisi s’applique à toutes les lignes cochées. Utilisez ensuite le bouton de validation des lignes cochées. Ce que vous ne validez pas reste dans « À valider ».
531. Beaucoup de fichiers à la fois
532. L’administrateur peut déposer les PDF avec FileZilla dans le dossier <code>private/partitions/</code>. Dans « À valider », cliquez ensuite sur « Chercher des PDF déposés dans le dossier » pour les ajouter.
533. Rejouer une œuvre à un autre concert
534. N’envoyez pas les PDF une deuxième fois. Dans <a href="{{ concerts }}">Concerts et œuvres</a>, cochez l’œuvre dans le programme du nouveau concert : toutes ses partitions suivent.
535. Activer ou désactiver un concert
536. Les musiciens voient seulement le programme des concerts activés. Après un concert, décochez « Activé » : il disparaît de leur liste, mais rien n’est supprimé. Vous le voyez toujours. Une œuvre jouée aussi à un autre concert activé reste visible.
537. Œuvre visible sans concert
538. Une œuvre au programme d’aucun concert activé est cachée aux musiciens. Pour la leur montrer quand même (répertoire, lecture à vue…), cochez-la dans le tableau « Toutes les œuvres » en bas de <a href="{{ concerts }}">Concerts et œuvres</a> et choisissez « Rendre visible sans concert ». Les musiciens la trouvent dans « Autres œuvres disponibles ». « Cacher » la retire, sauf si elle est au programme d’un concert activé.
539. Ce même tableau ajoute ou retire d’un concert plusieurs œuvres d’un coup : cochez-les (Maj + clic pour une plage), choisissez l’action et le concert, puis « Appliquer ».
540. Vue musicien
541. Le lien « Vue musicien » du bandeau montre le site comme le voit un musicien : seulement les concerts activés et les œuvres visibles, sans les liens de modification ni les partitions à valider. « Revenir à l’édition » rend tout. Le choix ne vaut que pour vous et jusqu’à la déconnexion.
542. Un concert sans date est permanent : il n’est jamais rangé dans les concerts passés (les cérémonies, par exemple).
543. Liens de partage
544. Pour donner des partitions à quelqu’un qui n’a pas de compte (chef invité, remplaçant…) : dans <a href="{{ partitions }}">Partitions</a>, cochez-les ou filtrez la liste, puis « Créer un lien de partage ». Choisissez la durée et le nombre de téléchargements, puis envoyez le lien. Toute personne qui a le lien peut télécharger le zip, sans se connecter. La liste des liens est dans <a href="{{ partages }}">Liens de partage</a> : les liens expirés ou épuisés sont effacés automatiquement, et vous pouvez en supprimer un à tout moment.
545. Corriger ou supprimer
546. <strong>Une partition :</strong> liens « Modifier » et « Supprimer » dans <a href="{{ partitions }}">Partitions</a>. Pour en traiter plusieurs, cochez-les puis « Modifier la sélection » (titre, pupitres) ou « Supprimer la sélection ». Le PDF est effacé aussi, définitivement. Une œuvre qui perd sa dernière partition est supprimée, donc retirée des programmes.
547. <strong>Une œuvre :</strong> dans le tableau en bas de <a href="{{ concerts }}">Concerts et œuvres</a>, « Modifier ». La supprimer efface aussi toutes ses partitions et leurs PDF, définitivement.
548. <strong>Un concert :</strong> dans <a href="{{ concerts }}">Concerts et œuvres</a>. Au moment de le supprimer, vous choisissez de garder son programme ou de supprimer aussi les œuvres et leurs PDF. Une œuvre jouée à un autre concert est toujours gardée.
549. Un problème ? Écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>.

### Note RGPD de la page de connexion : `web/modules/custom/partotheque/src/Hook/LoginHooks.php` (L23-L32)

550. Accès réservé aux musiciens{% if orchestre %} de l’orchestre {{ orchestre }}{% endif %}. Pour obtenir un compte ou de l’aide : <a href="mailto:{{ contact }}">{{ contact }}</a>.
551. Vos données personnelles
552. {{ orchestre ? 'L’orchestre ' ~ orchestre : 'L’association' }} enregistre votre prénom, votre nom, votre pupitre si vous l’indiquez, votre identifiant, votre adresse email, votre mot de passe (sous forme hachée, donc illisible) ainsi que les dates de votre dernière connexion et de votre dernière visite. Ces données servent uniquement à donner aux adhérents l’accès aux partitions et à repérer les comptes inutilisés.
553. Le site compte combien de fois chaque partition est téléchargée, sans enregistrer par qui. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige. Le seul cookie utilisé sert à rester connecté.
554. Votre compte est conservé pendant votre adhésion, puis bloqué et supprimé. Pour consulter, corriger ou faire supprimer vos données, écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>. Vous pouvez aussi adresser une réclamation à la CNIL.

## 3. Configuration (`config/sync`)

### `config/sync/block.block.partotheque_compte.yml`

555. L17 : Compte

### `config/sync/block.block.partotheque_menu.yml`

556. L19 : Gestion

### `config/sync/field.field.media.partition.field_media_document.yml`

557. L14 : Fichier PDF

### `config/sync/field.field.media.partition.field_oeuvre.yml`

558. L13 : Œuvre

### `config/sync/field.field.media.partition.field_pupitres.yml`

559. L13 : Pupitres
560. L14 : Laisser vide pour les déduire du nom de fichier.

### `config/sync/field.field.node.oeuvre.field_concerts.yml`

561. L13 : Concerts

### `config/sync/field.field.node.oeuvre.field_noms_fichiers.yml`

562. L12 : Titres reconnus dans les noms de fichiers
563. L13 : Rempli automatiquement à l’envoi : un fichier portant l’un de ces titres est rattaché à cette œuvre.

### `config/sync/field.field.node.oeuvre.field_visible.yml`

564. L12 : Visible sans concert
565. L13 : Les musiciens voient cette œuvre même si elle n’est au programme d’aucun concert activé.

### `config/sync/field.field.taxonomy_term.concert.field_actif.yml`

566. L12 : Activé
567. L13 : Les musiciens voient le programme de ce concert.

### `config/sync/field.field.taxonomy_term.concert.field_date.yml`

568. L14 : Date

### `config/sync/field.field.user.user.field_nom.yml`

569. L13 : Nom

### `config/sync/field.field.user.user.field_prenom.yml`

570. L13 : Prénom

### `config/sync/field.field.user.user.field_pupitre.yml`

571. L14 : Pupitre
572. L15 : La liste des partitions s’ouvre directement sur ce pupitre. Vous pourrez toujours voir les autres.

### `config/sync/media.type.partition.yml`

573. L6 : Partition

### `config/sync/node.type.oeuvre.yml`

574. L5 : Œuvre

### `config/sync/system.site.yml`

575. L5 : Partothèque

### `config/sync/taxonomy.vocabulary.concert.yml`

576. L5 : Concert

### `config/sync/views.view.musiciens.yml`

577. L12 : Musiciens
578. L25 : Musiciens
579. L33 : Prénom
580. L43 : Nom
581. L55 : Identifiant
582. L65 : Pupitre
583. L77 : Email
584. L85 : Rôle
585. L96 : Accès
586. L110 : Dernière connexion
587. L128 : Action
588. L129 : Modifier
589. L148 : Aucun compte.

### `config/sync/views.view.partitions.yml`

590. L17 : Partitions
591. L30 : Partitions
592. L40 : Titre
593. L51 : Pupitre
594. L66 : Fichier
595. L76 : Téléchargements
596. L85 : Action
597. L86 : Modifier
598. L94 : Afficher
599. L111 : Aucune partition pour ces critères.
600. L154 : Concert
601. L175 : Pupitre
602. L206 : Œuvre

### `config/sync/user.role.*.yml`

603. label : Musicien
604. label : Archiviste
605. label : Administrateur

### `config/sync/user.mail.yml (password_reset, register_admin_created)`

606. subject : Votre mot de passe – [site:name]
607. body : Bonjour,
608. body : Voici un lien pour choisir un nouveau mot de passe sur [site:name]. Il est valable 7 jours et utilisable une seule fois :
609. body : Votre identifiant : [user:name]
610. body : Si vous n’avez rien demandé, ignorez cet email : votre mot de passe actuel reste valable.
611. body : Une question ? Écrivez à [partotheque:contact].
612. subject : Votre accès – [site:name]
613. body : Un compte a été créé pour vous sur [site:name].
614. body : Choisissez votre mot de passe avec ce lien, valable 7 jours et utilisable une seule fois :
615. body : Ensuite, connectez-vous ici : [site:login-url]
