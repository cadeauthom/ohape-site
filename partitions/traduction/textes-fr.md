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

### `web/modules/custom/partotheque/js/oeuvres.js`

37. L16 : Cochez des œuvres dans le tableau.

### `web/modules/custom/partotheque/js/partages.js`

38. L12 : Copié
39. L13 : Copier

### `web/modules/custom/partotheque/js/programme.js`

40. L12 : Chercher une œuvre
41. L13 : Chercher une œuvre

### `web/modules/custom/partotheque/js/valider.js`

42. L41 : ${n} cochée${n > 1 ? 's' : ''}
43. L41 : Aucune cochée
44. L59 : Ne pas changer
45. L71 : Nouveau titre
46. L72 : Nouveau titre

### `web/modules/custom/partotheque/js/zip.js`

47. L17 : Tout cocher
48. L27 : Télécharger la sélection (${chosen})
49. L27 : Tout télécharger (${boxes.length})
50. L30 : Créer un lien de partage (${chosen})
51. L30 : Créer un lien de partage (${boxes.length})
52. L37 : ${max} partitions au maximum : choisissez un concert ou un pupitre.

### `web/modules/custom/partotheque/src/Brouillons.php`

53. L112 : nom illisible, à renommer sans accents
54. L113 : envoi en cours, réessayez dans un instant
55. L114 : ce n’est pas un PDF
56. L115 : déjà dans la partothèque

### `web/modules/custom/partotheque/src/ComptesBatch.php`

57. L16 : Création des comptes
58. L24 : Envoi des emails
59. L59 : comptes créés.
60. L59 : 1 compte créé.
61. L62 : emails envoyés.
62. L62 : 1 email envoyé.
63. L62 : Le lien est valable 7 jours.
64. L65 : Compte déjà existant, non recréé :
65. L68 : Email non envoyé :
66. L71 : L’opération s’est arrêtée en route. Vérifiez la liste avant de recommencer.

### `web/modules/custom/partotheque/src/Concerts.php`

67. L47 : (permanent)
68. L47 : – désactivé
69. L101 : Pas encore visible par les musiciens :
70. L102 : . Pour cela,
71. L102 : ">ajoutez-le au programme d’un concert activé ou rendez-le visible</a>.

### `web/modules/custom/partotheque/src/ConcertsBatch.php`

72. L19 : Suppression du concert
73. L65 : La suppression s’est arrêtée en route. Recommencez pour la terminer.
74. L70 : Concert «
75. L70 : » supprimé
76. L71 : , avec
77. L71 : $n œuvres
78. L71 : 1 œuvre
79. L71 : et
80. L71 : $p partitions
81. L71 : $p partition

### `web/modules/custom/partotheque/src/MotDePasse.php`

82. L24 : Au moins
83. L24 : caractères, avec une minuscule, une majuscule et un chiffre, sans votre prénom, votre nom, votre identifiant
84. L25 : ni « $orchestre »
85. L25 : Évitez un mot de passe déjà utilisé ailleurs.
86. L36 : Le mot de passe doit contenir au moins
87. L36 : caractères.
88. L39 : Le mot de passe doit contenir au moins une minuscule, une majuscule et un chiffre.
89. L42 : Le mot de passe répète trop les mêmes caractères.
90. L49 : Le mot de passe ne doit contenir ni votre prénom, ni votre nom, ni votre identifiant.
91. L56 : Ce mot de passe est trop facile à deviner («

### `web/modules/custom/partotheque/src/Partages.php`

92. L54 : Le dossier des liens de partage ne peut pas être créé.
93. L58 : Les liens de partage occupent déjà toute la place prévue (3 Go) : supprimez-en dans « Liens de partage ».
94. L72 : Ce zip dépasserait la place prévue pour les liens de partage (3 Go) : supprimez des liens dans « Liens de partage » ou partagez moins de partitions.

### `web/modules/custom/partotheque/src/PupitresFichier.php`

95. L64 : fichier introuvable : $chemin
96. L68 : le fichier est vide ou mal écrit.
97. L74 : « $cle » : il manque « nom: », « instruments: » et « ajouts: » en dessous (avec deux espaces devant).
98. L78 : « $cle » : « $champ » doit être une liste entre crochets, par ex. [tambour, tambourin].
99. L133 : La clé « $cle » doit être en minuscules sans accent (lettres, chiffres, _), commencer par une lettre.
100. L137 : Le pupitre « $cle » n’a pas de nom (ligne « nom: »).
101. L140 : Le nom « $nom » est donné à deux pupitres ({$noms[$simple]} et $cle).
102. L145 : $cle : l’instrument « $instrument » n’existe pas (clés possibles :
103. L148 : L’instrument « $instrument » est dans deux pupitres ({$places[$instrument]} et $cle).
104. L154 : Le pupitre «
105. L154 : » (fourre-tout) est obligatoire et doit être le dernier.
106. L162 : $cle : « $mot » est trop court pour être reconnu.
107. L166 : $cle : « $mot » est écrit deux fois ({$mots[$simple]} et $cle).
108. L170 : $cle : « $mot » est déjà reconnu dans
109. L199 : Pupitres inchangés : importer la configuration (champ « Clé » manquant), puis vider les caches.
110. L206 : Liste des pupitres illisible, pupitres inchangés :
111. L210 : La liste des pupitres contient des erreurs, pupitres inchangés :
112. L255 : Le pupitre « $nom » n’est plus dans la liste des pupitres mais il est gardé : $partitions partition(s), $musiciens musicien(s). Les reclasser, puis vider les caches.

### `web/modules/custom/partotheque/src/Titres.php`

113. L39 : Œuvres existantes
114. L39 : + Nouveau titre…

### `web/modules/custom/partotheque/src/Zip.php`

115. L45 : Un zip contient au maximum
116. L45 : partitions. Choisissez un concert ou un pupitre.
117. L55 : Sans titre
118. L56 : Partition
119. L58 : Le fichier de «
120. L58 : » est introuvable. Prévenez l’archiviste.
121. L68 : Aucune partition à télécharger.
122. L71 : Cette sélection est trop lourde (300 Mo au maximum). Choisissez un concert ou un pupitre.
123. L81 : Le zip n’a pas pu être créé. Réessayez avec moins de partitions.

### `web/modules/custom/partotheque/src/Form/ComptesActionForm.php`

124. L24 : Envoyer le lien de connexion
125. L25 : Bloquer
126. L26 : Débloquer
127. L27 : Supprimer
128. L60 : compte principal de l’administrateur
129. L61 : votre propre compte
130. L62 : compte bloqué
131. L63 : pas d’adresse email
132. L64 : déjà bloqué
133. L65 : déjà actif
134. L82 : Envoyer le lien de connexion à $n compte(s) ?
135. L83 : Bloquer $n compte(s) ?
136. L84 : Débloquer $n compte(s) ?
137. L85 : Supprimer $n compte(s) ?
138. L86 : Action inconnue
139. L92 : Chacun reçoit un email avec un lien valable 7 jours pour se connecter et choisir son mot de passe. Son mot de passe actuel reste valable tant qu’il n’en choisit pas un autre.
140. L93 : Ces personnes ne peuvent plus se connecter, dès maintenant. Leur compte est gardé : vous pourrez le débloquer.
141. L94 : Ces personnes peuvent de nouveau se connecter, avec leur mot de passe habituel.
142. L95 : Les comptes et les données personnelles (prénom, nom, email, pupitre) sont effacés définitivement. Pour seulement couper l’accès, bloquez plutôt.
143. L101 : Confirmer
144. L112 : Aucun des comptes cochés n’est concerné :
145. L112 : Aucun compte choisi : cochez-en dans la liste des musiciens.
146. L113 : Revenir à la liste
147. L124 : Non concernés :
148. L149 : compte(s)
149. L149 : bloqué(s).
150. L149 : débloqué(s).

### `web/modules/custom/partotheque/src/Form/DossierForm.php`

151. L36 : <p>Tous les PDF du dossier sont dans la partothèque.</p>
152. L38 : <p>Ces PDF sont dans le dossier du serveur, par exemple déposés avec FileZilla, mais pas dans la partothèque : personne ne les voit. Ajoutez-les pour les retrouver dans « À valider ».</p>
153. L39 : premiers sur
154. L39 : sont affichés.</p>
155. L47 : Ne peut pas être ajouté :
156. L47 : Peut être ajouté
157. L53 : Fichier
158. L53 : Taille
159. L53 : État
160. L59 : Ajouter à « À valider »
161. L61 : Supprimer les fichiers cochés
162. L62 : return confirm('Supprimer définitivement les fichiers cochés ?')
163. L70 : Cochez au moins un fichier.
164. L96 : $faits fichiers
165. L96 : 1 fichier
166. L96 : supprimé
167. L96 : ajouté
168. L99 : $refuses fichiers n’ont pas été ajoutés
169. L99 : 1 fichier n’a pas été ajouté
170. L99 : : voir la colonne État.

### `web/modules/custom/partotheque/src/Form/ImportComptesForm.php`

171. L39 : Fichier
172. L40 : Classeur (.xlsx, .ods : première feuille), CSV ou texte.
173. L44 : Ou coller la liste ici
174. L47 : Marie Martin marie.martin@exemple.fr\nJean Dupont jean.dupont@exemple.fr
175. L48 : Si un fichier est choisi, c’est lui qui est lu.
176. L52 : Vérifier la liste
177. L57 : <p>Corrigez si besoin, puis créez les comptes. Les lignes décochées sont ignorées.</p>
178. L60 : Créer
179. L60 : Prénom
180. L60 : Nom
181. L60 : Email
182. L60 : Identifiant
183. L60 : Remarque
184. L63 : ligne
185. L66 : Créer
186. L71 : Prénom
187. L71 : Nom
188. L71 : Email
189. L71 : Identifiant
190. L74 : $label de $who
191. L85 : Envoyer à chacun l’email avec le lien pour choisir son mot de passe
192. L86 : Le lien est valable 7 jours. Décoché, vous pourrez l’envoyer plus tard depuis la page Musiciens.
193. L91 : Créer les comptes
194. L94 : Revenir à la liste
195. L111 : Format de la liste
196. L112 : Une personne par ligne, avec trois colonnes : <strong>prénom</strong>, <strong>nom</strong>, <strong>email</strong>.
197. L113 : Prénom;Nom;Email
198. L114 : Marie;Martin;marie.martin@exemple.fr
199. L115 : Jean-Pierre;Le Gall;jp.legall@exemple.fr
200. L116 : Zoé;de la Tour;zoe@exemple.fr
201. L118 : <strong>Fichier :</strong> classeur Excel ou LibreOffice (.xlsx, .ods : la première feuille), CSV ou texte, {{ max }} personnes au maximum.
202. L119 : <strong>Copier-coller :</strong> sélectionnez les trois colonnes dans le tableur et collez-les. Le format « Marie Martin marie.martin@exemple.fr » marche aussi.
203. L120 : <strong>Séparateur :</strong> point-virgule, virgule ou tabulation.
204. L121 : <strong>Ligne de titres :</strong> facultative. Avec les titres « Prénom » et « Nom », les colonnes peuvent être dans n’importe quel ordre et les autres colonnes sont ignorées.
205. L122 : <strong>Email :</strong> obligatoire et différent pour chaque personne.
206. L125 : Comment l’identifiant est choisi
207. L126 : C’est le prénom, en minuscules et sans accents. S’il est déjà pris, on ajoute la première lettre du nom, puis les deux premières, puis le nom entier.
208. L128 : Dans l’ordre de la liste
209. L128 : Identifiant
210. L130 : Jean Dupont | jean
211. L131 : Jean Martin | jeanm
212. L132 : Jean Marchand | jeanma
213. L133 : Jean Mallet | jeanmallet
214. L134 : Jean-Pierre Le Gall | jean-pierre
215. L138 : À l’étape suivante, vous pourrez tout vérifier et corriger. Aucun compte n’est créé avant.
216. L150 : Ce fichier est vide, trop lourd (1 Mo au maximum) ou n’a pas été reçu.
217. L156 : Ce fichier compressé n’est pas un classeur lisible (.xlsx ou .ods). Copiez-collez plutôt les trois colonnes ci-dessous.
218. L162 : Ancien format Excel (.xls) : enregistrez-le en .xlsx, ou copiez-collez les trois colonnes ci-dessous.
219. L168 : Ce fichier n’est ni un classeur (.xlsx, .ods) ni du texte (.csv, .txt).
220. L174 : Choisissez un fichier ou collez une liste.
221. L179 : Aucune personne trouvée dans cette liste.
222. L182 : personnes au maximum à la fois.
223. L202 : A déjà un compte
224. L203 : Email déjà dans la liste
225. L204 : Email manquant
226. L205 : Email à corriger
227. L206 : Nom manquant
228. L225 : Aucun compte à créer.
229. L233 : Ligne
230. L235 : prénom manquant.
231. L238 : adresse email incorrecte.
232. L241 : cette adresse est déjà utilisée par un autre compte ou une autre ligne.
233. L247 : l’identifiant ne peut contenir que des lettres, des chiffres, des points et des tirets.
234. L250 : l’identifiant «
235. L250 : » est déjà pris.

### `web/modules/custom/partotheque/src/Form/InstrumentsForm.php`

236. L40 : <p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>
237. L41 : <p>Un nom manque ? Ajoutez-le dans « Personnalisés », séparé des autres par une virgule. Exemple : « tambour, tambourin » sur la ligne Percussions, et « Carmen - Tambour 1.pdf » ira dans Percussions.
238. L42 : Inutile d’écrire les pluriels en « s », les majuscules ou les accents. Après l’enregistrement, les nouveaux PDF sans pupitre sont relus ; les partitions déjà classées ne changent pas.</p>
239. L43 : <p>Les pupitres et les noms reconnus viennent du fichier des pupitres choisi à l’installation : pour ajouter ou changer un pupitre, voir l’administrateur du site.</p>
240. L48 : Pupitre
241. L48 : Noms d’instruments
242. L59 : Reconnus :
243. L64 : Personnalisés
244. L67 : Noms personnalisés : (lecteur d’écran, suivi du pupitre)
245. L48 : Partitions
246. L49 : Aucun pupitre : videz les caches pour appliquer la liste des pupitres.
247. L76 : Enregistrer
248. L95 : « $mot » est trop court pour être reconnu.
249. L99 : « $mot » est déjà ajouté dans
250. L107 : « $mot » est déjà reconnu dans
251. L123 : Rien à enregistrer.
252. L127 : Instruments enregistrés.
253. L127 : $n partitions sans pupitre ont été reconnues.
254. L127 : 1 partition sans pupitre a été reconnue.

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
269. L55 : Concert
270. L55 : – Concert –
271. L57 : Ajouter au concert
272. L58 : Retirer du concert
273. L59 : Rendre visible sans concert
274. L60 : Cacher
275. L70 : (désactivé)
276. L75 : Visible
277. L76 : Visible (concert)
278. L77 : Cachée
279. L89 : Modifier
280. L89 : Modifier (lecteur d’écran, suivi du titre)
281. L99 : Titre
282. L100 : Concerts
283. L101 : Pour les musiciens
284. L102 : Action
285. L112 : Cochez au moins une œuvre.
286. L116 : Choisissez quoi faire des œuvres cochées.
287. L119 : Choisissez le concert.
288. L148 : ajoutée(s) au concert
289. L149 : retirée(s) du concert
290. L150 : rendue(s) visible(s)
291. L151 : cachée(s)
292. L153 : $n œuvre(s) $quoi.
293. L157 : Toujours visibles car au programme d’un concert activé :
294. L158 : . Retirez-les du concert pour les cacher.

### `web/modules/custom/partotheque/src/Form/PartageForm.php`

295. L42 : <p>Aucune partition choisie : cochez-en dans la liste ou filtrez-la, puis « Créer un lien de partage ».</p>
296. L45 : <p>Un lien contient au maximum
297. L45 : partitions. Choisissez un concert ou un pupitre.</p>
298. L57 : {{ n }} partition(s), {{ taille }}.
299. L57 : Contenu
300. L57 : Sans titre
301. L57 : Le zip est fabriqué maintenant : une partition modifiée ensuite ne change pas ce lien ; une partition supprimée du site supprime le lien.
302. L63 : Pour qui
303. L64 : Visible seulement dans la liste des liens, par exemple « Chef invité, concert de juin ».
304. L69 : Valable pendant (jours)
305. L77 : Nombre de téléchargements
306. L84 : <p class="description">Toute personne qui a le lien peut télécharger le zip, sans compte. Ne le donnez qu’à la personne concernée.</p>
307. L87 : Créer le lien
308. L90 : Annuler
309. L99 : Entre 1 et
310. L99 : jours.
311. L103 : Entre 1 et
312. L103 : téléchargements.
313. L117 : Lien créé : copiez-le ci-dessous et envoyez-le.

### `web/modules/custom/partotheque/src/Form/PartagesForm.php`

314. L39 : <p>Un lien de partage donne un zip de partitions à une personne sans compte (chef invité, musicien remplaçant…). Pour en créer un, cochez des partitions dans <a>Partitions</a> (ou filtrez la liste), puis « Créer un lien de partage ». Un lien vaut
315. L39 : jours au plus ; « Prolonger » repart d’aujourd’hui. Les liens expirés ou épuisés sont effacés automatiquement, avec leur zip, comme ceux qui contiennent une partition supprimée du site.</p>
316. L43 : <p>Aucun lien de partage.</p>
317. L130 : {{ n }} partition(s)
318. L63 : Lien pour {{ nom }} (lecteur d’écran)
319. L63 : Copier
320. L64 : ce partage (lecteur d’écran, lien sans « Pour qui »)
321. L65 : Épuisé
322. L65 : Expiré
323. L72 : Pour qui
324. L73 : Taille
325. L74 : Partitions
326. L75 : Créé le
327. L76 : Valable jusqu’au
328. L77 : Téléchargements
329. L78 : Lien
330. L84 : Place occupée par les zips :
331. L84 : sur
332. L89 : Prolonger de (jours)
333. L97 : Prolonger les liens cochés
334. L103 : Supprimer les liens cochés
335. L109 : Supprimer les liens expirés ou épuisés
336. L138 : Cochez au moins un lien.
337. L142 : Entre 1 et
338. L142 : jours.
339. L148 : $n lien(s) supprimé(s), avec leur zip. Ces adresses ne marchent plus.
340. L155 : $n lien(s) valable(s) jusqu’au $fin. Un lien épuisé reste épuisé : créez-en un nouveau.
341. L160 : $n lien(s) expiré(s) ou épuisé(s) supprimé(s).

### `web/modules/custom/partotheque/src/Form/RelanceForm.php`

342. L32 : <p>Tous les comptes actifs se sont déjà connectés.</p>
343. L36 : Comptes jamais connectés
344. L40 : Chacun reçoit un email avec un nouveau lien, valable 7 jours, pour choisir son mot de passe.
345. L44 : Envoyer les emails

### `web/modules/custom/partotheque/src/Form/SelectionTrait.php`

346. L32 : <p>Aucune partition choisie : cochez-en dans la liste (
347. L32 : au maximum).</p>

### `web/modules/custom/partotheque/src/Form/SupprimerForm.php`

348. L33 : Supprimer ces $n partitions ?
349. L33 : Supprimer cette partition ?
350. L37 : Les fichiers PDF seront effacés. Cette action est définitive.
351. L41 : Supprimer
352. L45 : Annuler
353. L65 : {% if titres %}<p><strong>{{ titres|length > 1 ? "Ces œuvres n’auront plus de partition et seront supprimées aussi" : "Cette œuvre n’aura plus de partition et sera supprimée aussi" }} :</strong> {{ titres|join(", ") }}.</p>{% endif %}
354. L78 : $n partitions supprimées.
355. L78 : $n partition supprimée.
356. L79 : Œuvres supprimées :
357. L79 : Œuvre supprimée :

### `web/modules/custom/partotheque/src/Form/ValiderForm.php`

358. L58 : Chercher des PDF déposés dans le dossier
359. L67 : <p>Rien à valider pour le moment.</p>
360. L94 : Œuvres existantes
361. L94 : + Nouveau titre…
362. L113 : Enregistrer sans valider
363. L114 : Valider la sélection
364. L114 : Valider
365. L116 : Supprimer la sélection
366. L117 : Supprimer définitivement les fichiers cochés ?
367. L123 : Titre (barre de lot)
368. L123 : Pupitre (barre de lot)
369. L140 : {{ total }} partitions à valider :
370. L140 : Pages (lecteur d’écran)
371. L150 : Tout cocher (lecteur d’écran)
372. L151 : Fichier
373. L123 : Titre
374. L123 : Pupitre
375. L171 : Titre non reconnu
376. L151 : Titre
377. L176 : Nouveau titre
378. L181 : Même œuvre que « {titre} » ?
379. L184 : Rattacher à « {titre} »
380. L195 : Garder « {titre} »
381. L151 : Pupitre
382. L286 : 1 partition rattachée.
383. L286 : @count partitions rattachées.
384. L286 : Elles restent à valider.
385. L303 : L’œuvre « $ancien » s’appelle maintenant « $titre ». Les partitions restent à valider.
386. L315 : 1 partition rangée sous « @t ».
387. L315 : @count partitions rangées sous « @t ».
388. L323 : – Choisir –
389. L323 : + Plusieurs pupitres…
390. L326 : (nouveau)
391. L330 : Cocher (lecteur d’écran, suivi du nom du fichier)
392. L334 : Fichier manquant
393. L338 : <div class="description">Déjà publiée, sans pupitre</div>
394. L351 : Pupitres
395. L365 : Cochez au moins une ligne.
396. L373 : Écrivez le nouveau titre.
397. L377 : Cochez au moins un pupitre.
398. L377 : Choisissez le pupitre.
399. L417 : Il en reste $left à valider.
400. L419 : 1 partition validée.
401. L419 : @count partitions validées.
402. L420 : 1 fichier supprimé.
403. L420 : @count fichiers supprimés.
404. L421 : Modifications enregistrées.

### `web/modules/custom/partotheque/src/Plugin/Block/CompteBlock.php`

405. L50 : Passer en édition
406. L50 : Édition : revenir à la vue musicien
407. L55 : Vous voyez la liste comme un musicien. En édition : œuvres cachées, partitions à valider, liens Modifier.
408. L55 : Vous voyez tout, avec les liens de modification
409. L64 : Compte
410. L65 : Se déconnecter

### `web/modules/custom/partotheque/src/Controller/ConcertsController.php`

411. L88 : Œuvres sans concert
412. L89 : Les musiciens ne les voient pas, sauf celles rendues visibles. Ajoutez-les au programme d’un concert, ou rendez-les visibles dans le tableau en bas de page.
413. L90 : visible
414. L90 : Choisir les concerts de {{ o.titre }}
415. L90 : Choisir un concert
416. L93 : Aucun concert pour le moment.
417. L94 : Concerts passés
418. L98 : Permanent
419. L99 : Activé
420. L99 : Désactivé, invisible pour les musiciens
421. L99 : Modifier {{ c.nom }}
422. L99 : Modifier
423. L102 : Toutes les partitions du concert
424. L104 : Aucune œuvre au programme.
425. L111 : Autres œuvres disponibles

### `web/modules/custom/partotheque/src/Controller/EnvoiController.php`

426. L59 : Envoyer des PDF
427. L61 : Glissez les fichiers ici ou choisissez-les ({{ size }} au maximum par fichier). Le titre et l’instrument sont lus dans le nom du fichier, par exemple « Marche slave - Clarinette 1.pdf ». Rien n’est visible par les musiciens avant validation.
428. L63 : Avancement
429. L66 : Afficher les partitions envoyées
430. L68 : L’envoi demande JavaScript : activez-le dans votre navigateur.
431. L93 : fichier non reçu, peut-être trop lourd
432. L96 : fichier trop lourd
433. L96 : envoi interrompu
434. L99 : ce n’est pas un PDF

### `web/modules/custom/partotheque/src/Controller/PartageController.php`

435. L40 : L’orchestre {{ orchestre }} vous partage
436. L40 : On vous partage
437. L40 : {{ n }} partition(s) dans un fichier zip ({{ taille }}).
438. L40 : Télécharger le zip
439. L40 : Lien valable jusqu’au {{ fin }}, encore {{ reste }} téléchargement(s).
440. L40 : Vos données : ce lien ne demande aucun compte et ne dépose aucun cookie. Le site ne garde rien de votre visite, seulement le nombre de téléchargements de ce lien et de chaque partition. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige.
441. L46 : d/m/Y à H:i (format de la date de fin)
442. L71 : Ce lien n’est plus valable : il a expiré, ou tous ses téléchargements ont été utilisés.
443. L71 : Pour en obtenir un nouveau, écrivez à <a>{{ contact }}</a>.

### `web/modules/custom/partotheque/src/Controller/ZipController.php`

444. L51 : La page a expiré : rechargez-la puis recommencez.

### `web/modules/custom/partotheque/src/Hook/ComptesHooks.php`

445. L30 : Sélectionner {{ nom }} (lecteur d’écran)

### `web/modules/custom/partotheque/src/Hook/ConcertHooks.php`

446. L44 : Modifier le concert
447. L44 : Ajouter un concert
448. L48 : Laissez vide pour un programme permanent, comme les cérémonies.
449. L51 : Programme
450. L55 : Cochez les œuvres jouées. Une œuvre peut être au programme de plusieurs concerts.
451. L55 : Aucune œuvre pour le moment : elles apparaissent ici après validation des partitions.
452. L84 : (aussi au programme de :
453. L89 : $n partitions
454. L89 : $n partition
455. L91 : Supprimer le concert «
456. L91 : » ?
457. L92 : <p>Cette action est définitive. Pour seulement cacher le concert aux musiciens, désactivez-le.</p>
458. L96 : Que faire du programme ?
459. L98 : Garder les œuvres et leurs partitions
460. L99 : Supprimer aussi le programme :
461. L99 : œuvres
462. L99 : 1 œuvre
463. L99 : et
464. L99 : $count partitions (PDF)
465. L99 : $count partition (PDF)
466. L103 : Les musiciens ne les verront plus, sauf au programme d’un autre concert activé.
467. L106 : <details open><summary>Seront supprimées si vous supprimez le programme</summary><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul></details>
468. L113 : <p>Toujours gardées, car jouées à un autre concert :</p><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul>

### `web/modules/custom/partotheque/src/Hook/FormHooks.php`

469. L27 : Administrateur
470. L27 : Gère tout, y compris les comptes.
471. L28 : Archiviste
472. L28 : Consulte les partitions, les envoie et gère les œuvres et les concerts.
473. L29 : Musicien
474. L29 : Consulte et télécharge les partitions.
475. L45 : Enregistrer
476. L73 : Titre
477. L76 : Change l’œuvre de cette partition seulement. Pour renommer l’œuvre, passez par la page Concerts et œuvres.
478. L81 : Nouveau titre
479. L95 : Écrivez le nouveau titre.
480. L128 : Identifiant
481. L129 : Laissez vide pour utiliser le prénom : « marie ». S’il est déjà pris, ce sera « mariem », puis « mariema », puis « mariemartin ».
482. L133 : Adresse email
483. L139 : Envoyer un email avec un lien pour choisir son mot de passe
484. L142 : Créer le compte
485. L157 : Indiquez un prénom ou un identifiant.
486. L208 : Identifiant
487. L223 : Envoyer un email pour changer le mot de passe
488. L255 : Email envoyé à
489. L255 : . Le lien est valable 7 jours.
490. L258 : L’email n’a pas pu être envoyé.
491. L274 : Rôle
492. L286 : Peut créer des liens de partage
493. L287 : Envoyer un zip de partitions à une personne sans compte (chef invité, remplaçant…). Déjà compris pour l’archiviste et l’administrateur.

### `web/modules/custom/partotheque/src/Hook/LoginHooks.php`

494. L17 : Identifiant
495. L28 : L’orchestre
496. L28 : L’association

### `web/modules/custom/partotheque/src/Hook/MenageHooks.php`

497. L64 : L’œuvre « $titre » n’a plus de partition : elle a été supprimée.
498. L86 : Supprimer la partition «
499. L89 : <p>Le fichier PDF sera effacé. Cette action est définitive.</p>{% if titres %}<p><strong>Cette œuvre n’aura plus de partition et sera supprimée aussi :</strong> {{ titres|join(", ") }}.</p>{% endif %}
500. L118 : Supprimer l’œuvre «
501. L121 : <p>{% if n %}<strong>{{ n > 1 ? n ~ " partitions (PDF) seront supprimées" : "1 partition (PDF) sera supprimée" }} avec elle.</strong> {% endif %}Cette action est définitive.</p>{% if concerts %}<p>Elle est au programme de : {{ concerts|join(", ") }}. Pour la retirer d’un concert sans la supprimer, décochez-la dans son programme.</p>{% endif %}
502. L140 : Bloquer le compte : plus d’accès, compte conservé
503. L143 : Supprimer le compte et ses données personnelles (les partitions ajoutées restent)

### `web/modules/custom/partotheque/src/Hook/ViewHooks.php`

504. L137 : Jamais
505. L144 : Supprimer
506. L144 : Supprimer {{ nom }} (lecteur d’écran)
507. L168 : Sélectionner {{ nom }} (lecteur d’écran)
508. L196 : <a>Indiquez votre pupitre</a> dans votre compte pour voir directement vos partitions.
509. L196 : Télécharger (zip)
510. L196 : Modifier la sélection
511. L196 : Créer un lien de partage
512. L196 : Supprimer la sélection
513. L274 : Rien pour ce pupitre
514. L274 : Aucune partition
515. L285 : Tous les concerts
516. L303 : Titre
517. L304 : Tous les titres
518. L311 : Tous les pupitres

### `web/themes/custom/partotheque_theme/js/theme.js`

519. L7 : Auto
520. L7 : Clair
521. L7 : Sombre
522. L23 : Thème : ${MODES[mode]}

### `web/themes/custom/partotheque_theme/templates/page.html.twig`

523. L7 : Partothèque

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

529. L17 : Compte

### `config/sync/block.block.partotheque_menu.yml`

530. L19 : Gestion

### `config/sync/field.field.media.partition.field_media_document.yml`

531. L14 : Fichier PDF

### `config/sync/field.field.media.partition.field_oeuvre.yml`

532. L13 : Œuvre

### `config/sync/field.field.media.partition.field_pupitres.yml`

533. L13 : Pupitres
534. L14 : Laisser vide pour les déduire du nom de fichier.

### `config/sync/field.field.node.oeuvre.field_concerts.yml`

535. L13 : Concerts

### `config/sync/field.field.node.oeuvre.field_noms_fichiers.yml`

536. L12 : Titres reconnus dans les noms de fichiers
537. L13 : Rempli automatiquement à l’envoi : un fichier portant l’un de ces titres est rattaché à cette œuvre.

### `config/sync/field.field.node.oeuvre.field_visible.yml`

538. L12 : Visible sans concert
539. L13 : Les musiciens voient cette œuvre même si elle n’est au programme d’aucun concert activé.

### `config/sync/field.field.taxonomy_term.concert.field_actif.yml`

540. L12 : Activé
541. L13 : Les musiciens voient le programme de ce concert.

### `config/sync/field.field.taxonomy_term.concert.field_date.yml`

542. L14 : Date

### `config/sync/field.field.user.user.field_nom.yml`

543. L13 : Nom

### `config/sync/field.field.user.user.field_prenom.yml`

544. L13 : Prénom

### `config/sync/field.field.user.user.field_pupitre.yml`

545. L14 : Pupitre
546. L15 : La liste des partitions s’ouvre directement sur ce pupitre. Vous pourrez toujours voir les autres.

### `config/sync/media.type.partition.yml`

547. L6 : Partition

### `config/sync/node.type.oeuvre.yml`

548. L5 : Œuvre

### `config/sync/system.site.yml`

549. L5 : Partothèque

### `config/sync/taxonomy.vocabulary.concert.yml`

550. L5 : Concert

### `config/sync/views.view.musiciens.yml`

551. L12 : Musiciens
552. L25 : Musiciens
553. L33 : Prénom
554. L43 : Nom
555. L55 : Identifiant
556. L65 : Pupitre
557. L77 : Email
558. L85 : Rôle
559. L96 : Accès
560. L110 : Dernière connexion
561. L128 : Action
562. L129 : Modifier
563. L148 : Aucun compte.

### `config/sync/views.view.partitions.yml`

564. L17 : Partitions
565. L30 : Partitions
566. L40 : Titre
567. L51 : Pupitre
568. L66 : Fichier
569. L76 : Téléchargements
570. L85 : Action
571. L86 : Modifier
572. L94 : Afficher
573. L111 : Aucune partition pour ces critères.
574. L154 : Concert
575. L175 : Pupitre
576. L206 : Œuvre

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
