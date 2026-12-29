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
11. L28 : Instruments
12. L33 : Aide

### `web/modules/custom/partotheque/partotheque.routing.yml`

13. L5 : Envoyer des partitions
14. L12 : Partitions à valider
15. L19 : PDF du dossier absents de la partothèque
16. L41 : Modifier des partitions
17. L48 : Supprimer des partitions
18. L55 : Ajouter plusieurs musiciens
19. L62 : Envoyer les liens de connexion
20. L69 : Instruments et pupitres
21. L76 : Aide de l’archiviste
22. L83 : Concerts et œuvres

### `web/modules/custom/partotheque/js/envoi.js`

23. L31 : connexion interrompue
24. L33 : session expirée, reconnectez-vous
25. L34 : fichier trop lourd
26. L37 : erreur du serveur (${response.status})
27. L47 : ${list.length} fichiers choisis : ${max} au maximum par envoi. Rien n’a été envoyé.
28. L64 : ${done} sur ${total} fichiers traités…
29. L71 : ce n’est pas un PDF
30. L72 : fichier trop lourd
31. L77 : déjà dans la partothèque, non ajouté
32. L77 : erreur
33. L87 : ${ok} ${ok > 1 ? 'fichiers envoyés' : 'fichier envoyé'}${failed ? `, ${failed} non ${failed > 1 ? 'ajoutés' : 'ajouté'} :` : '.'}

### `web/modules/custom/partotheque/js/programme.js`

34. L12 : Chercher une œuvre
35. L13 : Chercher une œuvre

### `web/modules/custom/partotheque/js/valider.js`

36. L41 : ${n} cochée${n > 1 ? 's' : ''}
37. L41 : Aucune cochée
38. L59 : Ne pas changer
39. L71 : Nouveau titre
40. L72 : Nouveau titre

### `web/modules/custom/partotheque/js/zip.js`

41. L16 : Tout cocher
42. L26 : Télécharger la sélection (${chosen})
43. L26 : Tout télécharger (${boxes.length})
44. L32 : ${max} partitions au maximum : choisissez un concert ou un pupitre.

### `web/modules/custom/partotheque/src/Brouillons.php`

45. L97 : nom illisible, à renommer sans accents
46. L98 : envoi en cours, réessayez dans un instant
47. L99 : ce n’est pas un PDF
48. L100 : déjà dans la partothèque

### `web/modules/custom/partotheque/src/ComptesBatch.php`

49. L16 : Création des comptes
50. L24 : Envoi des emails
51. L57 : comptes créés.
52. L57 : 1 compte créé.
53. L60 : emails envoyés.
54. L60 : 1 email envoyé.
55. L60 : Le lien est valable 7 jours.
56. L63 : Compte déjà existant, non recréé :
57. L66 : Email non envoyé :
58. L69 : L’opération s’est arrêtée en route. Vérifiez la liste avant de recommencer.

### `web/modules/custom/partotheque/src/Concerts.php`

59. L47 : (permanent)
60. L47 : – désactivé
61. L101 : Pas encore visible par les musiciens :
62. L102 : . Pour cela,
63. L102 : ">ajoutez-le au programme d’un concert activé ou rendez-le visible</a>.

### `web/modules/custom/partotheque/src/ConcertsBatch.php`

64. L19 : Suppression du concert
65. L65 : La suppression s’est arrêtée en route. Recommencez pour la terminer.
66. L70 : Concert «
67. L70 : » supprimé
68. L71 : , avec
69. L71 : $n œuvres
70. L71 : 1 œuvre
71. L71 : et
72. L71 : $p partitions
73. L71 : $p partition

### `web/modules/custom/partotheque/src/MotDePasse.php`

74. L24 : Au moins
75. L24 : caractères, avec une minuscule, une majuscule et un chiffre, sans votre prénom, votre nom, votre identifiant
76. L25 : ni « $orchestre »
77. L25 : Évitez un mot de passe déjà utilisé ailleurs.
78. L36 : Le mot de passe doit contenir au moins
79. L36 : caractères.
80. L39 : Le mot de passe doit contenir au moins une minuscule, une majuscule et un chiffre.
81. L42 : Le mot de passe répète trop les mêmes caractères.
82. L49 : Le mot de passe ne doit contenir ni votre prénom, ni votre nom, ni votre identifiant.
83. L56 : Ce mot de passe est trop facile à deviner («

### `web/modules/custom/partotheque/src/PupitresFichier.php`

84. L64 : fichier introuvable : $chemin
85. L68 : le fichier est vide ou mal écrit.
86. L74 : « $cle » : il manque « nom: », « instruments: » et « ajouts: » en dessous (avec deux espaces devant).
87. L78 : « $cle » : « $champ » doit être une liste entre crochets, par ex. [tambour, tambourin].
88. L133 : La clé « $cle » doit être en minuscules sans accent (lettres, chiffres, _), commencer par une lettre.
89. L137 : Le pupitre « $cle » n’a pas de nom (ligne « nom: »).
90. L140 : Le nom « $nom » est donné à deux pupitres ({$noms[$simple]} et $cle).
91. L145 : $cle : l’instrument « $instrument » n’existe pas (clés possibles :
92. L148 : L’instrument « $instrument » est dans deux pupitres ({$places[$instrument]} et $cle).
93. L154 : Le pupitre «
94. L154 : » (fourre-tout) est obligatoire et doit être le dernier.
95. L162 : $cle : « $mot » est trop court pour être reconnu.
96. L166 : $cle : « $mot » est écrit deux fois ({$mots[$simple]} et $cle).
97. L170 : $cle : « $mot » est déjà reconnu dans
98. L199 : Pupitres inchangés : importer la configuration (champ « Clé » manquant), puis vider les caches.
99. L206 : Liste des pupitres illisible, pupitres inchangés :
100. L210 : La liste des pupitres contient des erreurs, pupitres inchangés :
101. L255 : Le pupitre « $nom » n’est plus dans la liste des pupitres mais il est gardé : $partitions partition(s), $musiciens musicien(s). Les reclasser, puis vider les caches.

### `web/modules/custom/partotheque/src/Titres.php`

102. L39 : Œuvres existantes
103. L39 : + Nouveau titre…

### `web/modules/custom/partotheque/src/Form/DossierForm.php`

104. L36 : <p>Tous les PDF du dossier sont dans la partothèque.</p>
105. L38 : <p>Ces PDF sont dans le dossier du serveur, par exemple déposés avec FileZilla, mais pas dans la partothèque : personne ne les voit. Ajoutez-les pour les retrouver dans « À valider ».</p>
106. L39 : premiers sur
107. L39 : sont affichés.</p>
108. L47 : Ne peut pas être ajouté :
109. L47 : Peut être ajouté
110. L53 : Fichier
111. L53 : Taille
112. L53 : État
113. L59 : Ajouter à « À valider »
114. L61 : Supprimer les fichiers cochés
115. L62 : return confirm('Supprimer définitivement les fichiers cochés ?')
116. L70 : Cochez au moins un fichier.
117. L96 : $faits fichiers
118. L96 : 1 fichier
119. L96 : supprimé
120. L96 : ajouté
121. L99 : $refuses fichiers n’ont pas été ajoutés
122. L99 : 1 fichier n’a pas été ajouté
123. L99 : : voir la colonne État.

### `web/modules/custom/partotheque/src/Form/ImportComptesForm.php`

124. L39 : Fichier CSV
125. L44 : Ou coller la liste ici
126. L47 : Marie Martin marie.martin@exemple.fr\nJean Dupont jean.dupont@exemple.fr
127. L48 : Si un fichier est choisi, c’est lui qui est lu.
128. L52 : Vérifier la liste
129. L57 : <p>Corrigez si besoin, puis créez les comptes. Les lignes décochées sont ignorées.</p>
130. L60 : Créer
131. L60 : Prénom
132. L60 : Nom
133. L60 : Email
134. L60 : Identifiant
135. L60 : Remarque
136. L63 : ligne
137. L66 : Créer
138. L71 : Prénom
139. L71 : Nom
140. L71 : Email
141. L71 : Identifiant
142. L74 : $label de $who
143. L85 : Envoyer à chacun l’email avec le lien pour choisir son mot de passe
144. L86 : Le lien est valable 7 jours. Décoché, vous pourrez l’envoyer plus tard depuis la page Musiciens.
145. L91 : Créer les comptes
146. L94 : Revenir à la liste
147. L111 : Format de la liste
148. L112 : Une personne par ligne, avec trois colonnes : <strong>prénom</strong>, <strong>nom</strong>, <strong>email</strong>.
149. L113 : Prénom;Nom;Email
150. L114 : Marie;Martin;marie.martin@exemple.fr
151. L115 : Jean-Pierre;Le Gall;jp.legall@exemple.fr
152. L116 : Zoé;de la Tour;zoe@exemple.fr
153. L118 : <strong>Fichier :</strong> CSV ou texte (.csv, .txt), {{ max }} personnes au maximum. Un classeur .xlsx ou .ods n’est pas lu : dans le tableur, faites « Enregistrer sous », puis CSV.
154. L119 : <strong>Copier-coller :</strong> sélectionnez les trois colonnes dans le tableur et collez-les. Le format « Marie Martin marie.martin@exemple.fr » marche aussi.
155. L120 : <strong>Séparateur :</strong> point-virgule, virgule ou tabulation.
156. L121 : <strong>Ligne de titres :</strong> facultative. Avec les titres « Prénom » et « Nom », les colonnes peuvent être dans n’importe quel ordre et les autres colonnes sont ignorées.
157. L122 : <strong>Email :</strong> obligatoire et différent pour chaque personne.
158. L125 : Comment l’identifiant est choisi
159. L126 : C’est le prénom, en minuscules et sans accents. S’il est déjà pris, on ajoute la première lettre du nom, puis les deux premières, puis le nom entier.
160. L128 : Dans l’ordre de la liste
161. L128 : Identifiant
162. L130 : Jean Dupont | jean
163. L131 : Jean Martin | jeanm
164. L132 : Jean Marchand | jeanma
165. L133 : Jean Mallet | jeanmallet
166. L134 : Jean-Pierre Le Gall | jean-pierre
167. L138 : À l’étape suivante, vous pourrez tout vérifier et corriger. Aucun compte n’est créé avant.
168. L150 : Ce fichier est vide, trop lourd (1 Mo au maximum) ou n’a pas été reçu.
169. L155 : C’est un classeur, pas un CSV. Dans le tableur, faites « Enregistrer sous » et choisissez CSV, ou copiez-collez les trois colonnes ci-dessous.
170. L161 : Choisissez un fichier ou collez une liste.
171. L166 : Aucune personne trouvée dans cette liste.
172. L169 : personnes au maximum à la fois.
173. L189 : A déjà un compte
174. L190 : Email déjà dans la liste
175. L191 : Email manquant
176. L192 : Email à corriger
177. L193 : Nom manquant
178. L212 : Aucun compte à créer.
179. L220 : Ligne
180. L222 : prénom manquant.
181. L225 : adresse email incorrecte.
182. L228 : cette adresse est déjà utilisée par un autre compte ou une autre ligne.
183. L234 : l’identifiant ne peut contenir que des lettres, des chiffres, des points et des tirets.
184. L237 : l’identifiant «
185. L237 : » est déjà pris.

### `web/modules/custom/partotheque/src/Form/InstrumentsForm.php`

186. L40 : <p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>
187. L41 : <p>Un nom manque ? Ajoutez-le dans la colonne « Ajoutés sur le site », séparé des autres par une virgule. Exemple : « tambour, tambourin » sur la ligne Percussions, et « Carmen - Tambour 1.pdf » ira dans Percussions.
188. L42 : Inutile d’écrire les pluriels en « s », les majuscules ou les accents. Après l’enregistrement, les fichiers « À valider » sans pupitre sont relus ; les partitions déjà classées ne changent pas.</p>
189. L43 : <p>Les pupitres eux-mêmes et les autres colonnes viennent du fichier des pupitres choisi à l’installation : pour ajouter ou changer un pupitre, voir l’administrateur du site.</p>
190. L48 : Pupitre
191. L48 : Clé
192. L48 : Reconnus d’office
193. L48 : Ajouts du fichier
194. L48 : Ajoutés sur le site
195. L48 : Partitions
196. L49 : Aucun pupitre : videz les caches pour appliquer la liste des pupitres.
197. L59 : Ajoutés sur le site : (lecteur d’écran)
198. L70 : Enregistrer
199. L89 : « $mot » est trop court pour être reconnu.
200. L93 : « $mot » est déjà ajouté dans
201. L101 : « $mot » est déjà reconnu dans
202. L117 : Rien à enregistrer.
203. L121 : Instruments enregistrés.
204. L121 : $n partitions sans pupitre ont été reconnues.
205. L121 : 1 partition sans pupitre a été reconnue.

### `web/modules/custom/partotheque/src/Form/ModifierForm.php`

206. L38 : Modifier $n partitions
207. L38 : Modifier 1 partition
208. L41 : Partitions choisies
209. L47 : Titre
210. L48 : Ne pas changer
211. L53 : Nouveau titre
212. L63 : Pupitres
213. L65 : Remplace les pupitres actuels. Rien de coché : les pupitres ne changent pas.
214. L69 : Enregistrer
215. L77 : Écrivez le nouveau titre.
216. L80 : Choisissez un titre ou un pupitre.
217. L99 : $n partitions modifiées.
218. L99 : $n partition modifiée.

### `web/modules/custom/partotheque/src/Form/OeuvresForm.php`

219. L38 : <h2 id="oeuvres">Toutes les œuvres (
220. L45 : Pour les œuvres cochées
221. L47 : Ajouter au concert
222. L48 : Retirer du concert
223. L49 : Rendre visible sans concert
224. L50 : Cacher (visible seulement par les concerts)
225. L52 : – Choisir –
226. L56 : Concert
227. L58 : – Concert –
228. L61 : Appliquer
229. L69 : (désactivé)
230. L74 : Visible
231. L75 : Visible (concert)
232. L76 : Cachée
233. L88 : Modifier
234. L90 : Modifier (lecteur d’écran, suivi du titre)
235. L98 : Titre
236. L99 : Concerts
237. L100 : Pour les musiciens
238. L101 : Action
239. L111 : Cochez au moins une œuvre.
240. L115 : Choisissez quoi faire des œuvres cochées.
241. L118 : Choisissez le concert.
242. L142 : ajoutée(s) au concert
243. L143 : retirée(s) du concert
244. L144 : rendue(s) visible(s)
245. L145 : cachée(s)
246. L147 : $n œuvre(s) $quoi.
247. L151 : Toujours visibles car au programme d’un concert activé :
248. L152 : . Retirez-les du concert pour les cacher.

### `web/modules/custom/partotheque/src/Form/RelanceForm.php`

249. L32 : <p>Tous les comptes actifs se sont déjà connectés.</p>
250. L36 : Comptes jamais connectés
251. L40 : Chacun reçoit un email avec un nouveau lien, valable 7 jours, pour choisir son mot de passe.
252. L44 : Envoyer les emails

### `web/modules/custom/partotheque/src/Form/SelectionTrait.php`

253. L32 : <p>Aucune partition choisie : cochez-en dans la liste (
254. L32 : au maximum).</p>

### `web/modules/custom/partotheque/src/Form/SupprimerForm.php`

255. L33 : Supprimer ces $n partitions ?
256. L33 : Supprimer cette partition ?
257. L37 : Les fichiers PDF seront effacés. Cette action est définitive.
258. L41 : Supprimer
259. L45 : Annuler
260. L65 : {% if titres %}<p><strong>{{ titres|length > 1 ? "Ces œuvres n’auront plus de partition et seront supprimées aussi" : "Cette œuvre n’aura plus de partition et sera supprimée aussi" }} :</strong> {{ titres|join(", ") }}.</p>{% endif %}
261. L78 : $n partitions supprimées.
262. L78 : $n partition supprimée.
263. L79 : Œuvres supprimées :
264. L79 : Œuvre supprimée :

### `web/modules/custom/partotheque/src/Form/ValiderForm.php`

265. L49 : Chercher des PDF déposés dans le dossier
266. L60 : <p>Rien à valider pour le moment.</p><p><a class="button" href="{{ url }}">Envoyer des PDF</a></p>
267. L86 : Œuvres existantes
268. L86 : + Nouveau titre…
269. L105 : Enregistrer sans valider
270. L106 : Valider la sélection
271. L108 : Supprimer la sélection
272. L109 : Supprimer définitivement les fichiers cochés ?
273. L115 : Titre (barre de lot)
274. L115 : Pupitre (barre de lot)
275. L118 : premières partitions sur
276. L118 : sont affichées. Les suivantes apparaîtront au fur et à mesure.</p>
277. L125 : Tout cocher (lecteur d’écran)
278. L126 : Fichier
279. L126 : Titre
280. L126 : Pupitre
281. L139 : Titre non reconnu
282. L155 : – Choisir –
283. L155 : + Plusieurs pupitres…
284. L158 : (nouveau)
285. L162 : Cocher (lecteur d’écran, suivi du nom du fichier)
286. L166 : Fichier manquant
287. L170 : <div class="description">Déjà publiée, sans pupitre</div>
288. L173 : Titre
289. L176 : Nouveau titre
290. L180 : Pupitre
291. L183 : Pupitres
292. L186 : Valider
293. L197 : Cochez au moins une ligne.
294. L205 : Écrivez le nouveau titre.
295. L209 : Cochez au moins un pupitre.
296. L209 : Choisissez le pupitre.
297. L249 : Il en reste $left à valider.
298. L251 : 1 partition validée.
299. L251 : @count partitions validées.
300. L252 : 1 fichier supprimé.
301. L252 : @count fichiers supprimés.
302. L253 : Modifications enregistrées.

### `web/modules/custom/partotheque/src/Plugin/Block/CompteBlock.php`

303. L49 : Vue musicien : revenir à l’édition
304. L49 : Vue musicien
305. L54 : Vous voyez le site comme un musicien
306. L54 : Voir le site comme un musicien
307. L63 : Compte
308. L64 : Se déconnecter

### `web/modules/custom/partotheque/src/Controller/ConcertsController.php`

309. L88 : Œuvres sans concert
310. L89 : Les musiciens ne les voient pas, sauf celles rendues visibles. Ajoutez-les au programme d’un concert, ou rendez-les visibles dans le tableau en bas de page.
311. L90 : visible
312. L90 : Choisir les concerts de {{ o.titre }}
313. L90 : Choisir un concert
314. L93 : Aucun concert pour le moment.
315. L94 : Concerts passés
316. L98 : Permanent
317. L99 : Activé
318. L99 : Désactivé, invisible pour les musiciens
319. L99 : Modifier {{ c.nom }}
320. L99 : Modifier
321. L102 : Toutes les partitions du concert
322. L104 : Aucune œuvre au programme.
323. L111 : Autres œuvres disponibles

### `web/modules/custom/partotheque/src/Controller/EnvoiController.php`

324. L53 : Le titre et l’instrument sont lus dans le nom du fichier, par exemple « Marche slave - Clarinette 1.pdf ». Rien n’est visible par les musiciens avant validation.
325. L54 : Fichiers PDF
326. L56 : {{ max }} fichiers au maximum par envoi, {{ size }} par fichier. Vous pouvez aussi les glisser ici.
327. L58 : Avancement
328. L61 : Continuer vers la validation
329. L63 : L’envoi demande JavaScript : activez-le dans votre navigateur.
330. L90 : fichier non reçu, peut-être trop lourd
331. L93 : fichier trop lourd
332. L93 : envoi interrompu
333. L96 : ce n’est pas un PDF

### `web/modules/custom/partotheque/src/Controller/ZipController.php`

334. L48 : La page a expiré : rechargez-la puis recommencez.
335. L54 : Un zip contient au maximum
336. L54 : partitions. Choisissez un concert ou un pupitre.
337. L65 : Sans titre
338. L66 : Partition
339. L68 : Le fichier de «
340. L68 : » est introuvable. Prévenez l’archiviste.
341. L78 : Aucune partition à télécharger.
342. L81 : Cette sélection est trop lourde (300 Mo au maximum). Choisissez un concert ou un pupitre.
343. L99 : Le zip n’a pas pu être créé. Réessayez avec moins de partitions.

### `web/modules/custom/partotheque/src/Hook/ConcertHooks.php`

344. L44 : Modifier le concert
345. L44 : Ajouter un concert
346. L48 : Laissez vide pour un programme permanent, comme les cérémonies.
347. L51 : Programme
348. L55 : Cochez les œuvres jouées. Une œuvre peut être au programme de plusieurs concerts.
349. L55 : Aucune œuvre pour le moment : elles apparaissent ici après validation des partitions.
350. L84 : (aussi au programme de :
351. L89 : $n partitions
352. L89 : $n partition
353. L91 : Supprimer le concert «
354. L91 : » ?
355. L92 : <p>Cette action est définitive. Pour seulement cacher le concert aux musiciens, désactivez-le.</p>
356. L96 : Que faire du programme ?
357. L98 : Garder les œuvres et leurs partitions
358. L99 : Supprimer aussi le programme :
359. L99 : œuvres
360. L99 : 1 œuvre
361. L99 : et
362. L99 : $count partitions (PDF)
363. L99 : $count partition (PDF)
364. L103 : Les musiciens ne les verront plus, sauf au programme d’un autre concert activé.
365. L106 : <details open><summary>Seront supprimées si vous supprimez le programme</summary><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul></details>
366. L113 : <p>Toujours gardées, car jouées à un autre concert :</p><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul>

### `web/modules/custom/partotheque/src/Hook/FormHooks.php`

367. L27 : Administrateur
368. L27 : Gère tout, y compris les comptes.
369. L28 : Archiviste
370. L28 : Consulte les partitions, les envoie et gère les œuvres et les concerts.
371. L29 : Musicien
372. L29 : Consulte et télécharge les partitions.
373. L45 : Enregistrer
374. L73 : Titre
375. L76 : Change l’œuvre de cette partition seulement. Pour renommer l’œuvre, passez par la page Concerts et œuvres.
376. L81 : Nouveau titre
377. L95 : Écrivez le nouveau titre.
378. L128 : Identifiant
379. L129 : Laissez vide pour utiliser le prénom : « marie ». S’il est déjà pris, ce sera « mariem », puis « mariema », puis « mariemartin ».
380. L133 : Adresse email
381. L139 : Envoyer un email avec un lien pour choisir son mot de passe
382. L142 : Créer le compte
383. L157 : Indiquez un prénom ou un identifiant.
384. L208 : Identifiant
385. L223 : Envoyer un email pour changer le mot de passe
386. L255 : Email envoyé à
387. L255 : . Le lien est valable 7 jours.
388. L258 : L’email n’a pas pu être envoyé.
389. L271 : Rôle

### `web/modules/custom/partotheque/src/Hook/LoginHooks.php`

390. L17 : Identifiant
391. L28 : L’orchestre
392. L28 : L’association

### `web/modules/custom/partotheque/src/Hook/MenageHooks.php`

393. L61 : L’œuvre « $titre » n’a plus de partition : elle a été supprimée.
394. L83 : Supprimer la partition «
395. L86 : <p>Le fichier PDF sera effacé. Cette action est définitive.</p>{% if titres %}<p><strong>Cette œuvre n’aura plus de partition et sera supprimée aussi :</strong> {{ titres|join(", ") }}.</p>{% endif %}
396. L115 : Supprimer l’œuvre «
397. L118 : <p>{% if n %}<strong>{{ n > 1 ? n ~ " partitions (PDF) seront supprimées" : "1 partition (PDF) sera supprimée" }} avec elle.</strong> {% endif %}Cette action est définitive.</p>{% if concerts %}<p>Elle est au programme de : {{ concerts|join(", ") }}. Pour la retirer d’un concert sans la supprimer, décochez-la dans son programme.</p>{% endif %}
398. L137 : Bloquer le compte : plus d’accès, compte conservé
399. L140 : Supprimer le compte et ses données personnelles (les partitions ajoutées restent)

### `web/modules/custom/partotheque/src/Hook/ViewHooks.php`

400. L137 : Jamais
401. L144 : Supprimer
402. L144 : Supprimer {{ nom }} (lecteur d’écran)
403. L168 : Sélectionner {{ nom }} (lecteur d’écran)
404. L196 : <a>Indiquez votre pupitre</a> dans votre compte pour voir directement vos partitions.
405. L196 : Télécharger (zip)
406. L196 : Modifier la sélection
407. L196 : Supprimer la sélection
408. L273 : Rien pour ce pupitre
409. L273 : Aucune partition
410. L284 : Tous les concerts
411. L302 : Titre
412. L303 : Tous les titres
413. L310 : Tous les pupitres

### `web/themes/custom/partotheque_theme/js/theme.js`

414. L7 : Auto
415. L7 : Clair
416. L7 : Sombre
417. L23 : Thème : ${MODES[mode]}

### `web/themes/custom/partotheque_theme/templates/page.html.twig`

418. L7 : Partothèque

## 2. Textes longs

### Aide de l’archiviste : `web/modules/custom/partotheque/src/Controller/AideController.php` (L27-L83, exemples L108-L113)

419. Ajouter des partitions
420. Nommez les PDF avec le <strong>titre</strong>, un tiret, puis l’<strong>instrument</strong>.
421. Allez dans <a href="{{ envoi }}">Envoyer des PDF</a> et choisissez les fichiers, {{ max }} au maximum. Un ou deux morceaux à la fois, c’est l’idéal.
422. Dans <a href="{{ valider }}">À valider</a>, vérifiez le titre et le pupitre proposés, puis validez.
423. Dans <a href="{{ concerts }}">Concerts et œuvres</a>, créez ou modifiez le concert et cochez les œuvres de son programme. Les musiciens les voient à ce moment-là. Les œuvres sans concert sont affichées en haut de cette page.
424. Bien nommer les fichiers
425. Nom du fichier
426. Titre lu
427. Pupitre
428. – à choisir –
429. Marche slave - Clarinette 1.pdf
430. Marche slave - Trompette 2 en Sib.pdf
431. Marche slave - Flûte + Hautbois.pdf
432. Marche slave - Violon 1.pdf
433. Marche slave - Conducteur.pdf
434. et (entre deux pupitres lus, ex. « Flûtes et Hautbois »)
435. Le titre est tout ce qui précède l’instrument. Le nom du fichier est montré tel quel aux musiciens : gardez-y les précisions utiles (Sib, Ut, BC, TC, clé de Fa, « au choix »…).
436. Les abréviations courantes et les noms anglais sont reconnus (« cl. », « sax alto », « horn »…). Si l’instrument n’est pas reconnu, le pupitre reste à choisir avant de valider. L’administrateur peut ajouter des instruments et des pupitres. Une partition sans pupitre revient toujours dans « À valider ». Si vous corrigez un titre, il est retenu pour les prochains envois du même morceau.
437. Tous les noms d’instruments reconnus
438. Noms reconnus
439. Valider plusieurs lignes d’un coup
440. Cochez les lignes, ou le titre du groupe pour toutes les prendre. Une barre apparaît : le titre ou le pupitre choisi s’applique à toutes les lignes cochées. Utilisez ensuite le bouton de validation des lignes cochées. Ce que vous ne validez pas reste dans « À valider ».
441. Beaucoup de fichiers à la fois
442. L’administrateur peut déposer les PDF avec FileZilla dans le dossier <code>private/partitions/</code>. Dans « À valider », cliquez ensuite sur « Chercher des PDF déposés dans le dossier » pour les ajouter.
443. Rejouer une œuvre à un autre concert
444. N’envoyez pas les PDF une deuxième fois. Dans <a href="{{ concerts }}">Concerts et œuvres</a>, cochez l’œuvre dans le programme du nouveau concert : toutes ses partitions suivent.
445. Activer ou désactiver un concert
446. Les musiciens voient seulement le programme des concerts activés. Après un concert, décochez « Activé » : il disparaît de leur liste, mais rien n’est supprimé. Vous le voyez toujours. Une œuvre jouée aussi à un autre concert activé reste visible.
447. Œuvre visible sans concert
448. Une œuvre au programme d’aucun concert activé est cachée aux musiciens. Pour la leur montrer quand même (répertoire, lecture à vue…), cochez-la dans le tableau « Toutes les œuvres » en bas de <a href="{{ concerts }}">Concerts et œuvres</a> et choisissez « Rendre visible sans concert ». Les musiciens la trouvent dans « Autres œuvres disponibles ». « Cacher » la retire, sauf si elle est au programme d’un concert activé.
449. Ce même tableau ajoute ou retire d’un concert plusieurs œuvres d’un coup : cochez-les (Maj + clic pour une plage), choisissez l’action et le concert, puis « Appliquer ».
450. Vue musicien
451. Le lien « Vue musicien » du bandeau montre le site comme le voit un musicien : seulement les concerts activés et les œuvres visibles, sans les liens de modification ni les partitions à valider. « Revenir à l’édition » rend tout. Le choix ne vaut que pour vous et jusqu’à la déconnexion.
452. Un concert sans date est permanent : il n’est jamais rangé dans les concerts passés (les cérémonies, par exemple).
453. Corriger ou supprimer
454. <strong>Une partition :</strong> liens « Modifier » et « Supprimer » dans <a href="{{ partitions }}">Partitions</a>. Pour en traiter plusieurs, cochez-les puis « Modifier la sélection » (titre, pupitres) ou « Supprimer la sélection ». Le PDF est effacé aussi, définitivement. Une œuvre qui perd sa dernière partition est supprimée, donc retirée des programmes.
455. <strong>Une œuvre :</strong> dans le tableau en bas de <a href="{{ concerts }}">Concerts et œuvres</a>, « Modifier ». La supprimer efface aussi toutes ses partitions et leurs PDF, définitivement.
456. <strong>Un concert :</strong> dans <a href="{{ concerts }}">Concerts et œuvres</a>. Au moment de le supprimer, vous choisissez de garder son programme ou de supprimer aussi les œuvres et leurs PDF. Une œuvre jouée à un autre concert est toujours gardée.
457. Un problème ? Écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>.

### Note RGPD de la page de connexion : `web/modules/custom/partotheque/src/Hook/LoginHooks.php` (L23-L32)

458. Accès réservé aux musiciens{% if orchestre %} de l’orchestre {{ orchestre }}{% endif %}. Pour obtenir un compte ou de l’aide : <a href="mailto:{{ contact }}">{{ contact }}</a>.
459. Vos données personnelles
460. {{ orchestre ? 'L’orchestre ' ~ orchestre : 'L’association' }} enregistre votre prénom, votre nom, votre pupitre si vous l’indiquez, votre identifiant, votre adresse email, votre mot de passe (sous forme hachée, donc illisible) ainsi que les dates de votre dernière connexion et de votre dernière visite. Ces données servent uniquement à donner aux adhérents l’accès aux partitions et à repérer les comptes inutilisés.
461. Le site compte combien de fois chaque partition est téléchargée, sans enregistrer par qui. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige. Le seul cookie utilisé sert à rester connecté.
462. Votre compte est conservé pendant votre adhésion, puis bloqué et supprimé. Pour consulter, corriger ou faire supprimer vos données, écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>. Vous pouvez aussi adresser une réclamation à la CNIL.

## 3. Configuration (`config/sync`)

### `config/sync/block.block.partotheque_compte.yml`

463. L17 : Compte

### `config/sync/block.block.partotheque_menu.yml`

464. L19 : Gestion

### `config/sync/field.field.media.partition.field_media_document.yml`

465. L14 : Fichier PDF

### `config/sync/field.field.media.partition.field_oeuvre.yml`

466. L13 : Œuvre

### `config/sync/field.field.media.partition.field_pupitres.yml`

467. L13 : Pupitres
468. L14 : Laisser vide pour les déduire du nom de fichier.

### `config/sync/field.field.node.oeuvre.field_concerts.yml`

469. L13 : Concerts

### `config/sync/field.field.node.oeuvre.field_noms_fichiers.yml`

470. L12 : Titres reconnus dans les noms de fichiers
471. L13 : Rempli automatiquement à l’envoi : un fichier portant l’un de ces titres est rattaché à cette œuvre.

### `config/sync/field.field.node.oeuvre.field_visible.yml`

472. L12 : Visible sans concert
473. L13 : Les musiciens voient cette œuvre même si elle n’est au programme d’aucun concert activé.

### `config/sync/field.field.taxonomy_term.concert.field_actif.yml`

474. L12 : Activé
475. L13 : Les musiciens voient le programme de ce concert.

### `config/sync/field.field.taxonomy_term.concert.field_date.yml`

476. L14 : Date

### `config/sync/field.field.user.user.field_nom.yml`

477. L13 : Nom

### `config/sync/field.field.user.user.field_prenom.yml`

478. L13 : Prénom

### `config/sync/field.field.user.user.field_pupitre.yml`

479. L14 : Pupitre
480. L15 : La liste des partitions s’ouvre directement sur ce pupitre. Vous pourrez toujours voir les autres.

### `config/sync/media.type.partition.yml`

481. L6 : Partition

### `config/sync/node.type.oeuvre.yml`

482. L5 : Œuvre

### `config/sync/system.site.yml`

483. L5 : Partothèque

### `config/sync/taxonomy.vocabulary.concert.yml`

484. L5 : Concert

### `config/sync/views.view.musiciens.yml`

485. L12 : Musiciens
486. L25 : Musiciens
487. L33 : Prénom
488. L43 : Nom
489. L55 : Identifiant
490. L65 : Pupitre
491. L77 : Email
492. L85 : Rôle
493. L96 : Accès
494. L110 : Dernière connexion
495. L128 : Action
496. L129 : Modifier
497. L148 : Aucun compte.

### `config/sync/views.view.partitions.yml`

498. L17 : Partitions
499. L30 : Partitions
500. L40 : Titre
501. L51 : Pupitre
502. L66 : Fichier
503. L76 : Téléchargements
504. L85 : Action
505. L86 : Modifier
506. L94 : Afficher
507. L111 : Aucune partition pour ces critères.
508. L154 : Concert
509. L175 : Pupitre
510. L206 : Œuvre

### `config/sync/user.role.*.yml`

511. label : Musicien
512. label : Archiviste
513. label : Administrateur

### `config/sync/user.mail.yml (password_reset, register_admin_created)`

514. subject : Votre mot de passe – [site:name]
515. body : Bonjour,
516. body : Voici un lien pour choisir un nouveau mot de passe sur [site:name]. Il est valable 7 jours et utilisable une seule fois :
517. body : Votre identifiant : [user:name]
518. body : Si vous n’avez rien demandé, ignorez cet email : votre mot de passe actuel reste valable.
519. body : Une question ? Écrivez à [partotheque:contact].
520. subject : Votre accès – [site:name]
521. body : Un compte a été créé pour vous sur [site:name].
522. body : Choisissez votre mot de passe avec ce lien, valable 7 jours et utilisable une seule fois :
523. body : Ensuite, connectez-vous ici : [site:login-url]
