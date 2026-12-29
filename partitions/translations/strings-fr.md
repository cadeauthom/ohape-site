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
12. L40 : Sauvegarde

### `web/modules/custom/partotheque/partotheque.permissions.yml`

13. L2 : Créer des liens de partage

### `web/modules/custom/partotheque/partotheque.routing.yml`

14. L11 : Import
15. L19 : PDF du dossier absents de la partothèque
16. L41 : Modifier des partitions
17. L48 : Supprimer des partitions
18. L55 : Ajouter plusieurs musiciens
19. L62 : Envoyer les liens de connexion
20. L69 : Pupitres
21. L77 : Programmes
22. L95 : Créer un lien de partage
23. L102 : Partages
24. L110 : Partitions partagées
25. L130 : Plusieurs comptes
26. L137 : Sauvegarde des données

### `web/modules/custom/partotheque/js/accounts.js`

27. L17 : Tout cocher
28. L27 : Cochez des comptes dans la liste.
29. L64 : {n} comptes
30. L64 : {n} compte(s) sur {total}

### `web/modules/custom/partotheque/js/upload.js`

31. L31 : connexion interrompue
32. L33 : session expirée, reconnectez-vous
33. L34 : fichier trop lourd
34. L37 : erreur du serveur (${response.status})
35. L59 : ${done} sur ${total} fichiers traités…
36. L66 : ce n’est pas un PDF
37. L67 : fichier trop lourd
38. L72 : déjà dans la partothèque, non ajouté
39. L72 : erreur
40. L82 : ${ok} ${ok > 1 ? 'fichiers envoyés' : 'fichier envoyé'}${failed ? `, ${failed} non ${failed > 1 ? 'ajoutés' : 'ajouté'} :` : '.'}

### `web/modules/custom/partotheque/js/sections.js`

41. L57 : Confirmer
42. L57 : Annuler
43. L74 : Neutralisé : cliquer pour le rétablir
44. L75 : Cliquer pour neutraliser
45. L75 : → {pupitre}
46. L97 : Cliquer pour modifier
47. L111 : Retirer {nom} (lecteur d’écran)
48. L116 : Retirer « {nom} » de {pupitre}. Le remettre dans {pupitre} ? Sinon il sera neutralisé (pupitre à choisir).
49. L117 : Oui
50. L118 : Non
51. L119 : Annuler
52. L146 : « {nom} » est trop court pour être reconnu.
53. L160 : « {nom} » est déjà personnalisé dans {pupitre} : retirez-le de là-bas d’abord.
54. L165 :  « {nom} » ira de nouveau dans {pupitre}.
55. L168 : « {nom} » est déjà neutralisé.
56. L172 : Neutraliser « {nom} » ? L’instrument sera repéré, le pupitre à choisir.
57. L190 : « {nom} » est neutralisé : le reconnaître désormais dans {pupitre} ?
58. L190 : « {nom} » est reconnu par défaut dans {pupitre} : le reconnaître désormais dans {pupitre} ?
59. L196 : Remplacer « {nom} » par « {nom} » ?
60. L259 : + Ajouter
61. L260 : Ajouter un nom personnalisé : {pupitre} (lecteur d’écran)
62. L283 : « {nom} » est rétabli.
63. L286 : « {nom} » est personnalisé dans un autre pupitre : retirez-le de là-bas d’abord.

### `web/modules/custom/partotheque/js/pieces.js`

64. L16 : Cochez des œuvres dans le tableau.

### `web/modules/custom/partotheque/js/shares.js`

65. L12 : Copié
66. L13 : Copier
67. L39 : Cochez des liens dans le tableau.

### `web/modules/custom/partotheque/js/program.js`

68. L12 : Chercher une œuvre
69. L13 : Chercher une œuvre

### `web/modules/custom/partotheque/js/import.js`

70. L41 : ${n} cochée${n > 1 ? 's' : ''}
71. L41 : Aucune cochée
72. L59 : Ne pas changer
73. L71 : Nouveau titre
74. L72 : Nouveau titre

### `web/modules/custom/partotheque/js/zip.js`

75. L17 : Tout cocher
76. L27 : Télécharger la sélection (${chosen})
77. L27 : Tout télécharger (${boxes.length})
78. L30 : Créer un lien de partage (${chosen})
79. L30 : Créer un lien de partage (${boxes.length})
80. L37 : ${max} partitions au maximum : choisissez un concert ou un pupitre.

### `web/modules/custom/partotheque/src/Drafts.php`

81. L112 : nom illisible, à renommer sans accents
82. L113 : envoi en cours, réessayez dans un instant
83. L114 : ce n’est pas un PDF
84. L115 : déjà dans la partothèque

### `web/modules/custom/partotheque/src/AccountsBatch.php`

85. L16 : Création des comptes
86. L24 : Envoi des emails
87. L59 : comptes créés.
88. L59 : 1 compte créé.
89. L62 : emails envoyés.
90. L62 : 1 email envoyé.
91. L62 : Le lien est valable 7 jours.
92. L65 : Compte déjà existant, non recréé :
93. L68 : Email non envoyé :
94. L71 : L’opération s’est arrêtée en route. Vérifiez la liste avant de recommencer.

### `web/modules/custom/partotheque/src/Backup.php`

95. L66 : pupitre
96. L67 : concert
97. L68 : œuvre
98. L69 : partition
99. L70 : compte
100. L201 : Ce fichier n’est pas un export de la partothèque (JSON illisible).
101. L204 : Ce fichier n’est pas un export de la partothèque.
102. L208 : Ce fichier vient d’une version plus récente de la partothèque : mettez d’abord le site à jour.
103. L209 : Version du fichier inconnue
104. L220 : Fichier incorrect : la liste « … » est illisible.
105. L225 : Fichier incorrect :
106. L225 : n°
107. L233 : , valeur « … ».
108. L240 : Ce fichier ne contient aucune donnée à importer.

### `web/modules/custom/partotheque/src/BackupBatch.php`

109. L25 : Import des données
110. L26 : Étape @current sur @total.
111. L99 : concert / concerts
112. L100 : œuvre / œuvres
113. L101 : compte / comptes
114. L102 : partition / partitions
115. L116 : Import terminé. Créés :
116. L117 : Import terminé.
117. L118 : Import terminé : rien à créer, tout était déjà là.
118. L121 : Déjà présents, laissés tels quels :
119. L124 : Noms d’instruments personnalisés ajoutés à
120. L124 : pupitres
121. L124 : 1 pupitre
122. L127 : partitions importées sans œuvre / 1 partition importée sans œuvre
123. L127 : (aucune œuvre du même titre sur le site) : non publiées, à classer dans « Import ».
124. L130 : Les comptes créés n’ont pas de mot de passe : envoyez les liens de connexion depuis la page Musiciens.
125. L134 : partitions non créées
126. L134 : 1 partition non créée
127. L134 : , PDF absent du dossier private/sheets/ :
128. L135 : et … autres
129. L136 : Déposez les PDF par FTP puis importez à nouveau le même fichier.
130. L139 : L’import s’est arrêté en route. Importez à nouveau le même fichier : ce qui est déjà créé ne sera pas recréé.

### `web/modules/custom/partotheque/src/Concerts.php`

131. L47 : (permanent)
132. L47 : – désactivé
133. L101 : Pas encore visible par les musiciens :
134. L102 : . Pour cela,
135. L102 : ">ajoutez-le au programme d’un concert activé ou rendez-le visible</a>.

### `web/modules/custom/partotheque/src/ConcertsBatch.php`

136. L19 : Suppression du concert
137. L65 : La suppression s’est arrêtée en route. Recommencez pour la terminer.
138. L70 : Concert «
139. L70 : » supprimé
140. L71 : , avec
141. L71 : $n œuvres
142. L71 : 1 œuvre
143. L71 : et
144. L71 : $p partitions
145. L71 : $p partition

### `web/modules/custom/partotheque/src/PasswordRules.php`

146. L24 :  caractères minimum, dont a-z, A-Z et 0-9. Ni prénom, ni nom, ni identifiant
147. L25 : , ni « $orchestra »
148. L36 : Le mot de passe doit contenir au moins
149. L36 : caractères.
150. L39 : Le mot de passe doit contenir au moins une minuscule, une majuscule et un chiffre.
151. L42 : Le mot de passe répète trop les mêmes caractères.
152. L47 : Le mot de passe ne doit contenir ni votre prénom, ni votre nom, ni votre identifiant.
153. L53 : Ce mot de passe est trop facile à deviner («

### `web/modules/custom/partotheque/src/Shares.php`

154. L56 : Le dossier des liens de partage ne peut pas être créé.
155. L61 : Les liens de partage occupent déjà toute la place prévue (
156. L61 : ) : supprimez-en dans « Partages ».
157. L75 : Ce zip dépasserait la place prévue pour les liens de partage (
158. L75 : ) : supprimez des liens dans « Partages » ou partagez moins de partitions.
159. L133 :  Go (unité de place)

### `web/modules/custom/partotheque/src/SectionsFile.php`

160. L64 : fichier introuvable : $path
161. L68 : le fichier est vide ou mal écrit.
162. L74 : « {clé} » : il manque « name: », « instruments: » et « extra: » en dessous (avec deux espaces devant).
163. L78 : « $key » : « $field » doit être une liste entre crochets, par ex. [tambour, tambourin].
164. L133 : La clé « $key » doit être en minuscules sans accent (lettres, chiffres, _), commencer par une lettre.
165. L137 : Le pupitre « $key » n’a pas de nom (ligne « name: »).
166. L140 : Le nom « $name » est donné à deux pupitres ({$names[$simple]} et $key).
167. L145 : $key : l’instrument « $instrument » n’existe pas (clés possibles :
168. L148 : L’instrument « $instrument » est dans deux pupitres ({$places[$instrument]} et $key).
169. L154 : Le pupitre «
170. L154 : » (fourre-tout) est obligatoire et doit être le dernier.
171. L162 : $key : « $word » est trop court pour être reconnu.
172. L166 : $key : « $word » est écrit deux fois ({$words[$simple]} et $key).
173. L170 : $key : « $word » est déjà reconnu dans
174. L199 : Pupitres inchangés : importer la configuration (champ « Clé » manquant), puis vider les caches.
175. L206 : Liste des pupitres illisible, pupitres inchangés :
176. L210 : La liste des pupitres contient des erreurs, pupitres inchangés :
177. L255 : Le pupitre « $name » n’est plus dans la liste des pupitres mais il est gardé : $sheets partition(s), $musicians musicien(s). Les reclasser, puis vider les caches.

### `web/modules/custom/partotheque/src/Titles.php`

178. L39 : Œuvres existantes
179. L39 : + Nouveau titre…

### `web/modules/custom/partotheque/src/Zip.php`

180. L45 : Un zip contient au maximum
181. L45 : partitions. Choisissez un concert ou un pupitre.
182. L55 : Sans titre
183. L56 : Partition
184. L58 : Le fichier de «
185. L58 : » est introuvable. Prévenez l’archiviste.
186. L68 : Aucune partition à télécharger.
187. L71 : Cette sélection est trop lourde (300 Mo au maximum). Choisissez un concert ou un pupitre.
188. L81 : Le zip n’a pas pu être créé. Réessayez avec moins de partitions.

### `web/modules/custom/partotheque/src/Form/AccountsActionForm.php`

189. L24 : Envoyer le lien de connexion
190. L25 : Bloquer
191. L26 : Débloquer
192. L27 : Supprimer
193. L60 : compte principal de l’administrateur
194. L61 : votre propre compte
195. L62 : compte bloqué
196. L63 : pas d’adresse email
197. L64 : déjà bloqué
198. L65 : déjà actif
199. L82 : Envoyer le lien de connexion à $n compte(s) ?
200. L83 : Bloquer $n compte(s) ?
201. L84 : Débloquer $n compte(s) ?
202. L85 : Supprimer $n compte(s) ?
203. L86 : Action inconnue
204. L92 : Chacun reçoit un email avec un lien valable 7 jours pour se connecter et choisir son mot de passe. Son mot de passe actuel reste valable tant qu’il n’en choisit pas un autre.
205. L93 : Ces personnes ne peuvent plus se connecter, dès maintenant. Leur compte est gardé : vous pourrez le débloquer.
206. L94 : Ces personnes peuvent de nouveau se connecter, avec leur mot de passe habituel.
207. L95 : Les comptes et les données personnelles (prénom, nom, email, pupitre) sont effacés définitivement. Pour seulement couper l’accès, bloquez plutôt.
208. L101 : Confirmer
209. L112 : Aucun des comptes cochés n’est concerné :
210. L112 : Aucun compte choisi : cochez-en dans la liste des musiciens.
211. L113 : Revenir à la liste
212. L124 : Non concernés :
213. L149 : compte(s)
214. L149 : bloqué(s).
215. L149 : débloqué(s).

### `web/modules/custom/partotheque/src/Form/BackupForm.php`

216. L29 : Concerts
217. L30 : Œuvres (et leurs concerts)
218. L31 : Partitions
219. L32 : Comptes
220. L33 : Noms d’instruments personnalisés
221. L55 : Exporter
222. L60 : Un fichier <code>partotheque-AAAA-MM-JJ.json</code> qui permet de reconstruire la partothèque sur un site neuf : concerts, œuvres, partitions (titre, pupitres, compteurs de téléchargement), comptes (identifiant, email, nom, rôle, pupitre) et noms d’instruments personnalisés.
223. L62 : <strong>Les PDF n’y sont pas</strong> : copiez aussi le dossier <code>private/sheets/</code> par FTP.
224. L63 : <strong>Les mots de passe n’y sont pas</strong> : après un import, envoyez les liens de connexion depuis la page Musiciens.
225. L64 : Les liens de partage ne sont pas exportés.
226. L65 : Le fichier contient des données personnelles : gardez-le en lieu sûr, ne le partagez pas.
227. L67 : Exportez avant chaque mise à jour du site, et régulièrement.
228. L72 : À exporter
229. L80 : Télécharger l’export
230. L90 : Importer
231. L93 : <p>Pour remplir un site neuf avec un export. Déposez d’abord les PDF dans <code>private/sheets/</code> par FTP. Seul ce qui manque est ajouté : rien n’est modifié ni supprimé, et importer deux fois le même fichier ne crée rien de plus.</p>
232. L97 : Fichier d’export (.json)
233. L102 : Vérifier le fichier
234. L116 : Fichier exporté{% if site %} de « {{ site }} »{% endif %}{% if date %} le {{ date }}{% endif %}.
235. L120 : d/m/Y à H:i
236. L130 : à ajouter, / déjà là
237. L131 : à créer, / déjà présentes
238. L132 : PDF absents
239. L133 : à créer, / déjà présents
240. L138 : À importer
241. L141 : Seul ce qui manque est créé ; ce qui est déjà sur le site n’est pas modifié.
242. L147 : Œuvres importées sans les concerts : reliées seulement aux concerts déjà sur le site (même nom et même date)
243. L148 : lien(s) retrouvé(s), / perdu(s).
244. L152 : Partitions importées sans les œuvres : / rattachée(s) à l’œuvre du site qui a le même titre,
245. L153 : sans œuvre (aucune du même titre) : celles-ci seront non publiées, à classer dans « Import ».
246. L158 : Un compte est ignoré si son identifiant ou son email existe déjà.
247. L161 : Les comptes sont créés sans mot de passe : envoyez ensuite les liens de connexion depuis la page Musiciens.
248. L164 : Pupitres inconnus sur ce site, ignorés :
249. L168 : PDF absents du dossier private/sheets/ :
250. L168 : et … autres
251. L169 : . Ces partitions ne seront pas créées ; déposez les PDF par FTP et importez à nouveau le fichier.
252. L174 : Importer
253. L177 : Annuler
254. L199 : Cochez au moins une partie à exporter.
255. L218 : Choisissez le fichier d’export.
256. L222 : Ce fichier est vide, trop lourd (20 Mo au maximum) ou n’a pas été reçu.
257. L226 : Choisissez un fichier .json exporté depuis cette page.
258. L248 : Cochez au moins une partie à importer.

### `web/modules/custom/partotheque/src/Form/FolderForm.php`

259. L36 : <p>Tous les PDF du dossier sont dans la partothèque.</p>
260. L38 : <p>Ces PDF sont dans le dossier du serveur, par exemple déposés avec FileZilla, mais pas dans la partothèque : personne ne les voit. Ajoutez-les pour les retrouver dans « À valider ».</p>
261. L39 : premiers sur
262. L39 : sont affichés.</p>
263. L47 : Ne peut pas être ajouté :
264. L47 : Peut être ajouté
265. L53 : Fichier
266. L53 : Taille
267. L53 : État
268. L59 : Ajouter à « À valider »
269. L61 : Supprimer les fichiers cochés
270. L62 : return confirm('Supprimer définitivement les fichiers cochés ?')
271. L70 : Cochez au moins un fichier.
272. L96 : $done fichiers
273. L96 : 1 fichier
274. L96 : supprimé
275. L96 : ajouté
276. L99 : $refused fichiers n’ont pas été ajoutés
277. L99 : 1 fichier n’a pas été ajouté
278. L99 : : voir la colonne État.

### `web/modules/custom/partotheque/src/Form/ImportAccountsForm.php`

279. L39 : Fichier
280. L40 : Classeur (.xlsx, .ods : première feuille), CSV ou texte.
281. L44 : Ou coller la liste ici
282. L47 : Marie Martin marie.martin@exemple.fr\nJean Dupont jean.dupont@exemple.fr
283. L48 : Si un fichier est choisi, c’est lui qui est lu.
284. L52 : Vérifier la liste
285. L57 : <p>Corrigez si besoin, puis créez les comptes. Les lignes décochées sont ignorées.</p>
286. L60 : Créer
287. L60 : Prénom
288. L60 : Nom
289. L60 : Email
290. L60 : Identifiant
291. L60 : Remarque
292. L63 : ligne
293. L66 : Créer
294. L71 : Prénom
295. L71 : Nom
296. L71 : Email
297. L71 : Identifiant
298. L74 : {libellé} de {qui}
299. L85 : Envoyer à chacun l’email avec le lien pour choisir son mot de passe
300. L86 : Le lien est valable 7 jours. Décoché, vous pourrez l’envoyer plus tard depuis la page Musiciens.
301. L91 : Créer les comptes
302. L94 : Revenir à la liste
303. L111 : Format de la liste
304. L112 : Une personne par ligne, avec trois colonnes : <strong>prénom</strong>, <strong>nom</strong>, <strong>email</strong>.
305. L113 : Prénom;Nom;Email
306. L114 : Marie;Martin;marie.martin@exemple.fr
307. L115 : Jean-Pierre;Le Gall;jp.legall@exemple.fr
308. L116 : Zoé;de la Tour;zoe@exemple.fr
309. L118 : <strong>Fichier :</strong> classeur Excel ou LibreOffice (.xlsx, .ods : la première feuille), CSV ou texte, {{ max }} personnes au maximum.
310. L119 : <strong>Copier-coller :</strong> sélectionnez les trois colonnes dans le tableur et collez-les. Le format « Marie Martin marie.martin@exemple.fr » marche aussi.
311. L120 : <strong>Séparateur :</strong> point-virgule, virgule ou tabulation.
312. L121 : <strong>Ligne de titres :</strong> facultative. Avec les titres « Prénom » et « Nom », les colonnes peuvent être dans n’importe quel ordre et les autres colonnes sont ignorées.
313. L122 : <strong>Email :</strong> obligatoire et différent pour chaque personne.
314. L125 : Comment l’identifiant est choisi
315. L126 : C’est le prénom, en minuscules et sans accents. S’il est déjà pris, on ajoute la première lettre du nom, puis les deux premières, puis le nom entier.
316. L128 : Dans l’ordre de la liste
317. L128 : Identifiant
318. L130 : Jean Dupont | jean
319. L131 : Jean Martin | jeanm
320. L132 : Jean Marchand | jeanma
321. L133 : Jean Mallet | jeanmallet
322. L134 : Jean-Pierre Le Gall | jean-pierre
323. L138 : À l’étape suivante, vous pourrez tout vérifier et corriger. Aucun compte n’est créé avant.
324. L150 : Ce fichier est vide, trop lourd (1 Mo au maximum) ou n’a pas été reçu.
325. L156 : Ce fichier compressé n’est pas un classeur lisible (.xlsx ou .ods). Copiez-collez plutôt les trois colonnes ci-dessous.
326. L162 : Ancien format Excel (.xls) : enregistrez-le en .xlsx, ou copiez-collez les trois colonnes ci-dessous.
327. L168 : Ce fichier n’est ni un classeur (.xlsx, .ods) ni du texte (.csv, .txt).
328. L174 : Choisissez un fichier ou collez une liste.
329. L179 : Aucune personne trouvée dans cette liste.
330. L182 : personnes au maximum à la fois.
331. L202 : A déjà un compte
332. L203 : Email déjà dans la liste
333. L204 : Email manquant
334. L205 : Email à corriger
335. L206 : Nom manquant
336. L225 : Aucun compte à créer.
337. L233 : Ligne
338. L235 : prénom manquant.
339. L238 : adresse email incorrecte.
340. L241 : cette adresse est déjà utilisée par un autre compte ou une autre ligne.
341. L247 : l’identifiant ne peut contenir que des lettres, des chiffres, des points et des tirets.
342. L250 : l’identifiant «
343. L250 : » est déjà pris.

### `web/modules/custom/partotheque/src/Form/SectionsForm.php`

344. L40 : <p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>
345. L41 : <p>Un nom manque ? Ajoutez-le dans « Personnalisés » de son pupitre. Exemple : « tambour » sur la ligne Percussions, et « Carmen - Tambour 1.pdf » ira dans Percussions.
346. L42 : Inutile d’écrire les pluriels en « s », les majuscules ou les accents. Un nom personnalisé passe avant les noms par défaut : écrit sur une autre ligne, il y déplace l’instrument (le nom par défaut apparaît alors barré).
347. L43 : Cliquer sur un nom par défaut le neutralise (« -nom » dans les personnalisés) : l’instrument est repéré mais le pupitre est à choisir dans « Import » ; cliquer à nouveau le rétablit.</p>
348. L44 : <p>Après l’enregistrement, les nouveaux PDF sans pupitre sont relus ; les partitions déjà classées ne changent pas.
349. L45 : Les pupitres et les noms par défaut viennent du fichier des pupitres choisi à l’installation : pour ajouter ou changer un pupitre, voir l’administrateur du site.</p>
350. L50 : Pupitre
351. L50 : Noms d’instruments
352. L50 : Partitions
353. L51 : Aucun pupitre : videz les caches pour appliquer la liste des pupitres.
354. L83 : Par défaut :
355. L75 : → {pupitre}
356. L88 : Personnalisés
357. L92 : Noms personnalisés : (lecteur d’écran, suivi du pupitre)
358. L103 : Enregistrer
359. L119 : « $word » est trop court pour être reconnu.
360. L131 : « $word » est déjà personnalisé dans
361. L138 : « $simple » ne peut pas être à la fois neutralisé et personnalisé dans
362. L163 : « $bare » ne donne plus de pupitre : il sera à choisir dans « Import ».
363. L167 : « $bare » allait dans … : il ira désormais dans …
364. L177 : Rien à enregistrer.
365. L184 : Instruments enregistrés.
366. L184 : $n partitions sans pupitre ont été reconnues.
367. L184 : 1 partition sans pupitre a été reconnue.

### `web/modules/custom/partotheque/src/Form/EditSheetsForm.php`

368. L38 : Modifier $n partitions
369. L38 : Modifier 1 partition
370. L41 : Partitions choisies
371. L47 : Titre
372. L48 : Ne pas changer
373. L53 : Nouveau titre
374. L63 : Pupitres
375. L65 : Remplace les pupitres actuels. Rien de coché : les pupitres ne changent pas.
376. L69 : Enregistrer
377. L77 : Écrivez le nouveau titre.
378. L80 : Choisissez un titre ou un pupitre.
379. L99 : $n partitions modifiées.
380. L99 : $n partition modifiée.

### `web/modules/custom/partotheque/src/Form/PiecesForm.php`

381. L38 : <h2 id="oeuvres">Toutes les œuvres (
382. L55 : Concert
383. L55 : – Concert –
384. L57 : Ajouter au concert
385. L58 : Retirer du concert
386. L59 : Rendre visible sans concert
387. L60 : Cacher
388. L70 : (désactivé)
389. L75 : Visible
390. L76 : Visible (concert)
391. L77 : Cachée
392. L89 : Modifier
393. L89 : Modifier (lecteur d’écran, suivi du titre)
394. L99 : Titre
395. L100 : Concerts
396. L101 : Pour les musiciens
397. L102 : Action
398. L112 : Cochez au moins une œuvre.
399. L116 : Choisissez quoi faire des œuvres cochées.
400. L119 : Choisissez le concert.
401. L148 : ajoutée(s) au concert
402. L149 : retirée(s) du concert
403. L150 : rendue(s) visible(s)
404. L151 : cachée(s)
405. L153 : $n œuvre(s) $what.
406. L157 : Toujours visibles car au programme d’un concert activé :
407. L158 : . Retirez-les du concert pour les cacher.

### `web/modules/custom/partotheque/src/Form/ShareForm.php`

408. L42 : <p>Aucune partition choisie : cochez-en dans la liste ou filtrez-la, puis « Créer un lien de partage ».</p>
409. L45 : <p>Un lien contient au maximum
410. L45 :  partitions. Choisissez un concert ou un pupitre.</p>
411. L57 : {{ n }} partition(s), {{ taille }}.
412. L57 : Contenu
413. L57 : Sans titre
414. L57 : Le zip est fabriqué maintenant : une partition modifiée ensuite ne change pas ce lien ; une partition supprimée du site supprime le lien.
415. L63 : Pour qui
416. L64 : Visible seulement dans la liste des liens, par exemple « Chef invité, concert de juin ».
417. L69 : Valable pendant (jours)
418. L70 : Jusqu’à minuit du dernier jour.
419. L78 : Nombre de téléchargements
420. L85 : <p class="description">Toute personne qui a le lien peut télécharger le zip, sans compte. Ne le donnez qu’à la personne concernée.</p>
421. L88 : Créer le lien
422. L91 : Annuler
423. L100 : Entre 1 et … jours.
424. L104 : Entre 1 et … téléchargements.
425. L118 : Lien créé : copiez-le ci-dessous et envoyez-le.

### `web/modules/custom/partotheque/src/Form/SharesForm.php`

426. L39 : <p>Un lien de partage donne un zip de partitions à une personne sans compte (chef invité, musicien remplaçant…). Pour en créer un, cochez des partitions dans <a>Partitions</a> (ou filtrez la liste), puis « Créer un lien de partage ». Un lien vaut jusqu’à minuit de son dernier jour,
427. L39 :  jours au plus ; « Prolonger » repart d’aujourd’hui, « Autoriser » repart du nombre de téléchargements déjà faits. Les liens expirés ou épuisés sont effacés automatiquement, avec leur zip, comme ceux qui contiennent une partition supprimée du site.</p>
428. L43 : <p>Aucun lien de partage.</p>
429. L62 : Lien pour {{ nom }} (lecteur d’écran)
430. L62 : Copier
431. L63 : ce partage (lecteur d’écran, lien sans « Pour qui »)
432. L64 : Épuisé
433. L64 : Expiré
434. L87 : Jours
435. L88 : Prolonger
436. L89 : Téléchargements (champ de la barre)
437. L90 : Autoriser
438. L91 : Supprimer
439. L98 : Pour qui, partitions
440. L99 : Taille
441. L100 : Créé le
442. L101 : Valable jusqu’au
443. L102 : Téléchargements (colonne)
444. L103 : Lien
445. L111 : Place occupée par les zips :
446. L111 :  sur 
447. L116 : Supprimer les liens expirés ou épuisés
448. L137 : {{ n }} partition(s)
449. L138 : –
450. L145 : Cochez au moins un lien.
451. L149 : Entre 1 et … jours.
452. L153 : Entre 1 et … téléchargements.
453. L159 : $n lien(s) supprimé(s), avec leur zip. Ces adresses ne marchent plus.
454. L166 : $n lien(s) valable(s) jusqu’au $end inclus. Un lien épuisé le reste : « Autoriser » lui redonne des téléchargements.
455. L172 : $n lien(s) : encore $more téléchargement(s) chacun. Un lien expiré le reste : « Prolonger » lui redonne des jours.
456. L177 : $n lien(s) expiré(s) ou épuisé(s) supprimé(s).

### `web/modules/custom/partotheque/src/Form/ResendForm.php`

457. L32 : <p>Tous les comptes actifs se sont déjà connectés.</p>
458. L36 : Comptes jamais connectés
459. L40 : Chacun reçoit un email avec un nouveau lien, valable 7 jours, pour choisir son mot de passe.
460. L44 : Envoyer les emails

### `web/modules/custom/partotheque/src/Form/SelectionTrait.php`

461. L32 : <p>Aucune partition choisie : cochez-en dans la liste (
462. L32 : au maximum).</p>

### `web/modules/custom/partotheque/src/Form/DeleteSheetsForm.php`

463. L33 : Supprimer ces $n partitions ?
464. L33 : Supprimer cette partition ?
465. L37 : Les fichiers PDF seront effacés. Cette action est définitive.
466. L41 : Supprimer
467. L45 : Annuler
468. L65 : {% if titles %}<p><strong>{{ titles|length > 1 ? "Ces œuvres n’auront plus de partition et seront supprimées aussi" : "Cette œuvre n’aura plus de partition et sera supprimée aussi" }} :</strong> {{ titles|join(", ") }}.</p>{% endif %}
469. L78 : $n partitions supprimées.
470. L78 : $n partition supprimée.
471. L79 : Œuvres supprimées :
472. L79 : Œuvre supprimée :

### `web/modules/custom/partotheque/src/Form/ImportForm.php`

473. L367 : Dossier :
474. L67 : <p>Rien à valider pour le moment.</p>
475. L94 : Œuvres existantes
476. L94 : + Nouveau titre…
477. L113 : Enregistrer sans valider
478. L114 : Valider la sélection
479. L114 : Valider
480. L116 : Supprimer la sélection
481. L117 : Supprimer définitivement les fichiers cochés ?
482. L123 : Titre (barre de lot)
483. L123 : Pupitre (barre de lot)
484. L226 : {{ total }} partitions à valider
485. L227 : Page précédente (lecteur d’écran)
486. L229 : Page suivante (lecteur d’écran)
487. L85 : Pages (lecteur d’écran)
488. L133 : Tout cocher (lecteur d’écran)
489. L134 : Fichier
490. L123 : Titre
491. L123 : Pupitre
492. L154 : Titre non reconnu
493. L154 : Titre
494. L94 : Nouveau titre
495. L164 : Même œuvre que « {titre} » ?
496. L167 : Rattacher à « {titre} »
497. L178 : Garder « {titre} »
498. L134 : Pupitre
499. L314 : 1 partition rattachée.
500. L314 : @count partitions rattachées.
501. L314 : Elles restent à valider.
502. L331 : L’œuvre « $old » s’appelle maintenant « $title ». Les partitions restent à valider.
503. L343 : 1 partition rangée sous « @t ».
504. L343 : @count partitions rangées sous « @t ».
505. L351 : – Choisir –
506. L351 : + Plusieurs pupitres…
507. L354 : (nouveau)
508. L358 : Cocher (lecteur d’écran, suivi du nom du fichier)
509. L362 : Fichier manquant
510. L366 : <div class="description">Déjà publiée, sans pupitre</div>
511. L379 : Pupitres
512. L393 : Cochez au moins une ligne.
513. L401 : Écrivez le nouveau titre.
514. L405 : Cochez au moins un pupitre.
515. L405 : Choisissez le pupitre.
516. L445 : Il en reste $left à valider.
517. L447 : 1 partition validée.
518. L447 : @count partitions validées.
519. L448 : 1 fichier supprimé.
520. L448 : @count fichiers supprimés.
521. L449 : Modifications enregistrées.

### `web/modules/custom/partotheque/src/Plugin/Block/AccountBlock.php`

522. L50 : Passer en édition
523. L50 : Édition : revenir à la vue musicien
524. L55 : Vous voyez la liste comme un musicien. En édition : œuvres cachées, partitions à valider, liens Modifier.
525. L55 : Vous voyez tout, avec les liens de modification
526. L64 : Compte
527. L65 : Se déconnecter

### `web/modules/custom/partotheque/src/Controller/ProgramsController.php`

528. L88 : Œuvres sans concert
529. L89 : Les musiciens ne les voient pas, sauf celles rendues visibles. Ajoutez-les au programme d’un concert, ou rendez-les visibles dans le tableau en bas de page.
530. L90 : visible
531. L90 : Choisir les concerts de {{ o.titre }}
532. L90 : Choisir un concert
533. L93 : Aucun concert pour le moment.
534. L94 : Concerts passés
535. L98 : Permanent
536. L99 : Activé
537. L99 : Désactivé, invisible pour les musiciens
538. L99 : Modifier {{ c.nom }}
539. L99 : Modifier
540. L102 : Toutes les partitions du concert
541. L104 : Aucune œuvre au programme.
542. L111 : Autres œuvres disponibles

### `web/modules/custom/partotheque/src/Controller/UploadController.php`

543. L59 : Envoyer des PDF
544. L61 : Glissez les fichiers ici ou choisissez-les ({{ size }} au maximum par fichier). Le titre et l’instrument sont lus dans le nom du fichier, par exemple « Marche slave - Clarinette 1.pdf ». Rien n’est visible par les musiciens avant validation.
545. L63 : Avancement
546. L66 : Afficher les partitions envoyées
547. L68 : L’envoi demande JavaScript : activez-le dans votre navigateur.
548. L93 : fichier non reçu, peut-être trop lourd
549. L96 : fichier trop lourd
550. L96 : envoi interrompu
551. L99 : ce n’est pas un PDF

### `web/modules/custom/partotheque/src/Controller/ShareController.php`

552. L40 : L’orchestre {{ orchestre }} vous partage
553. L40 : On vous partage
554. L40 : {{ n }} partition(s) dans un fichier zip ({{ taille }}).
555. L40 : Télécharger le zip
556. L40 : Lien valable jusqu’au {{ fin }} inclus, encore {{ reste }} téléchargement(s).
557. L40 : Vos données : ce lien ne demande aucun compte et ne dépose aucun cookie. Le site ne garde rien de votre visite, seulement le nombre de téléchargements de ce lien et de chaque partition. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige.
558. L46 : d/m/Y (format de la date de fin)
559. L71 : Ce lien n’est plus valable : il a expiré, ou tous ses téléchargements ont été utilisés.
560. L71 : Pour en obtenir un nouveau, écrivez à <a>{{ contact }}</a>.

### `web/modules/custom/partotheque/src/Controller/ZipController.php`

561. L51 : La page a expiré : rechargez-la puis recommencez.

### `web/modules/custom/partotheque/src/Hook/AccountHooks.php`

562. L54 : Sélectionner {{ nom }} (lecteur d’écran)
563. L80 : Rechercher
564. L80 : Prénom, nom, identifiant, email (exemple dans le champ)
565. L81 : Rôle
566. L81 : Tous
567. L82 : Pupitre
568. L82 : Tous
569. L82 : Aucun
570. L83 : Connexion
571. L83 : Tous
572. L83 : Déjà connecté
573. L83 : Jamais connecté

### `web/modules/custom/partotheque/src/Hook/ConcertHooks.php`

574. L44 : Modifier le concert
575. L44 : Ajouter un concert
576. L48 : Laissez vide pour un programme permanent, comme les cérémonies.
577. L51 : Programme
578. L55 : Cochez les œuvres jouées. Une œuvre peut être au programme de plusieurs concerts.
579. L55 : Aucune œuvre pour le moment : elles apparaissent ici après validation des partitions.
580. L84 : (aussi au programme de :
581. L89 : $n partitions
582. L89 : $n partition
583. L91 : Supprimer le concert «
584. L91 : » ?
585. L92 : <p>Cette action est définitive. Pour seulement cacher le concert aux musiciens, désactivez-le.</p>
586. L96 : Que faire du programme ?
587. L98 : Garder les œuvres et leurs partitions
588. L99 : Supprimer aussi le programme :
589. L99 : œuvres
590. L99 : 1 œuvre
591. L99 : et
592. L99 : $count partitions (PDF)
593. L99 : $count partition (PDF)
594. L103 : Les musiciens ne les verront plus, sauf au programme d’un autre concert activé.
595. L106 : <details open><summary>Seront supprimées si vous supprimez le programme</summary><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul></details>
596. L113 : <p>Toujours gardées, car jouées à un autre concert :</p><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul>

### `web/modules/custom/partotheque/src/Hook/FormHooks.php`

597. L28 : Administrateur
598. L28 : Gère tout, y compris les comptes.
599. L29 : Archiviste
600. L29 : Consulte les partitions, les envoie et gère les œuvres et les concerts.
601. L30 : Musicien
602. L30 : Consulte et télécharge les partitions.
603. L46 : Enregistrer
604. L74 : Titre
605. L77 : Change l’œuvre de cette partition seulement. Pour renommer l’œuvre, passez par la page Programmes.
606. L82 : Nouveau titre
607. L96 : Écrivez le nouveau titre.
608. L129 : Identifiant
609. L130 : Laissez vide pour utiliser le prénom : « marie ». S’il est déjà pris, ce sera « mariem », puis « mariema », puis « mariemartin ».
610. L134 : Adresse email
611. L140 : Envoyer un email avec un lien pour choisir son mot de passe
612. L143 : Créer le compte
613. L158 : Indiquez un prénom ou un identifiant.
614. L208 : Mon compte
615. L228 : Envoyer un email pour changer le mot de passe
616. L249 : Caractères autorisés : a-z A-Z 0-9 à-ÿ . - ' _ @ + et l’espace.
617. L266 : Oublié ? <a>Recevoir un lien par email</a>.
618. L269 : Email et mot de passe
619. L269 : Email (titre du cadre sans mot de passe)
620. L270 : Votre mot de passe actuel est demandé pour changer ces champs.
621. L328 : Email envoyé à
622. L328 : . Le lien est valable 7 jours.
623. L331 : L’email n’a pas pu être envoyé.
624. L347 : Rôle
625. L356 : Peut créer des liens de partage

### `web/modules/custom/partotheque/src/Hook/LoginHooks.php`

626. L21 : Identifiant
627. L37 : L’orchestre
628. L37 : L’association
629. L62 : Ce compte se connecte seulement par un lien envoyé par email : <a href=":url">demander un lien de connexion</a>.

### `web/modules/custom/partotheque/src/Hook/CleanupHooks.php`

630. L64 : L’œuvre « $title » n’a plus de partition : elle a été supprimée.
631. L86 : Supprimer la partition «
632. L89 : <p>Le fichier PDF sera effacé. Cette action est définitive.</p>{% if titres %}<p><strong>Cette œuvre n’aura plus de partition et sera supprimée aussi :</strong> {{ titres|join(", ") }}.</p>{% endif %}
633. L118 : Supprimer l’œuvre «
634. L121 : <p>{% if n %}<strong>{{ n > 1 ? n ~ " partitions (PDF) seront supprimées" : "1 partition (PDF) sera supprimée" }} avec elle.</strong> {% endif %}Cette action est définitive.</p>{% if concerts %}<p>Elle est au programme de : {{ concerts|join(", ") }}. Pour la retirer d’un concert sans la supprimer, décochez-la dans son programme.</p>{% endif %}
635. L140 : Bloquer le compte : plus d’accès, compte conservé
636. L143 : Supprimer le compte et ses données personnelles (les partitions ajoutées restent)

### `web/modules/custom/partotheque/src/Hook/ViewHooks.php`

637. L141 : Jamais (lien envoyé le
638. L141 : Jamais
639. L144 : Supprimer
640. L144 : Supprimer {{ nom }} (lecteur d’écran)
641. L168 : Sélectionner {{ nom }} (lecteur d’écran)
642. L196 : <a>Indiquez votre pupitre</a> dans votre compte pour voir directement vos partitions.
643. L196 : Télécharger (zip)
644. L196 : Modifier la sélection
645. L196 : Créer un lien de partage
646. L196 : Supprimer la sélection
647. L274 : Rien pour ce pupitre
648. L274 : Aucune partition
649. L285 : Tous les concerts
650. L303 : Titre
651. L304 : Tous les titres
652. L311 : Tous les pupitres

### `web/modules/custom/partotheque/src/Hook/VersionHooks.php`

653. L32 : Copie de développement (pas de fichier VERSION)
654. L35 : @tag (commit @commit, envoyée le @date)
655. L43 : Version de la partothèque

### `web/themes/custom/partotheque_theme/js/theme.js`

656. L7 : Auto
657. L7 : Clair
658. L7 : Sombre
659. L42 : Thème : ${MODES[mode]}

### `web/themes/custom/partotheque_theme/templates/page.html.twig`

660. L7 : Partothèque

### `web/sites/default/settings.php`

661. L24 : Mise à jour en cours
662. L25 : La partothèque est en cours de mise à jour. Revenez dans quelques minutes.

## 2. Textes longs

### Aide de l’archiviste

Elle n’est plus dans le code : elle est dans [`../aide/fr/archiviste.md`](../aide/fr/archiviste.md), à traduire à part (voir [`../aide/README.md`](../aide/README.md)).

### Note RGPD de la page de connexion : `web/modules/custom/partotheque/src/Hook/LoginHooks.php` (L33-L41)

663. Accès réservé aux musiciens{% if orchestre %} de l’orchestre {{ orchestre }}{% endif %}. Pour obtenir un compte ou de l’aide : <a href="mailto:{{ contact }}">{{ contact }}</a>.
664. Vos données personnelles
665. {{ orchestre ? 'L’orchestre ' ~ orchestre : 'L’association' }} enregistre votre prénom, votre nom, votre pupitre si vous l’indiquez, votre identifiant, votre adresse email, votre mot de passe (sous forme hachée, donc illisible) ainsi que les dates de votre dernière connexion, de votre dernière visite et du dernier lien de connexion envoyé. Ces données servent uniquement à donner aux adhérents l’accès aux partitions et à repérer les comptes inutilisés.
666. Pour chaque partition, le site enregistre seulement le nombre total de téléchargements. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige. Le seul cookie utilisé sert à rester connecté.
667. Votre compte est conservé pendant votre adhésion, puis bloqué et supprimé. Pour consulter, corriger ou faire supprimer vos données, écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>. Vous pouvez aussi adresser une réclamation à la CNIL.

## 3. Configuration (`config/sync`)

### `config/sync/block.block.partotheque_account.yml`

668. L17 : Compte

### `config/sync/block.block.partotheque_menu.yml`

669. L19 : Gestion

### `config/sync/field.field.media.sheet.field_media_document.yml`

670. L14 : Fichier PDF

### `config/sync/field.field.media.sheet.field_piece.yml`

671. L13 : Œuvre

### `config/sync/field.field.media.sheet.field_sections.yml`

672. L13 : Pupitres
673. L14 : Laisser vide pour les déduire du nom de fichier.

### `config/sync/field.field.node.piece.field_concerts.yml`

674. L13 : Concerts

### `config/sync/field.field.node.piece.field_file_names.yml`

675. L12 : Titres reconnus dans les noms de fichiers
676. L13 : Rempli automatiquement à l’envoi : un fichier portant l’un de ces titres est rattaché à cette œuvre.

### `config/sync/field.field.node.piece.field_visible.yml`

677. L12 : Visible sans concert
678. L13 : Les musiciens voient cette œuvre même si elle n’est au programme d’aucun concert activé.

### `config/sync/field.field.taxonomy_term.concert.field_active.yml`

679. L12 : Activé
680. L13 : Les musiciens voient le programme de ce concert.

### `config/sync/field.field.taxonomy_term.concert.field_date.yml`

681. L14 : Date

### `config/sync/field.field.user.user.field_last_name.yml`

682. L13 : Nom

### `config/sync/field.field.user.user.field_first_name.yml`

683. L13 : Prénom

### `config/sync/field.field.user.user.field_section.yml`

684. L14 : Pupitre
685. L15 : La liste des partitions s’ouvre directement sur ce pupitre. Vous pourrez toujours voir les autres.

### `config/sync/media.type.sheet.yml`

686. L6 : Partition

### `config/sync/node.type.piece.yml`

687. L5 : Œuvre

### `config/sync/system.site.yml`

688. L5 : Partothèque

### `config/sync/taxonomy.vocabulary.concert.yml`

689. L5 : Concert

### `config/sync/views.view.musicians.yml`

690. L12 : Musiciens
691. L25 : Musiciens
692. L33 : Prénom
693. L43 : Nom
694. L55 : Identifiant
695. L65 : Pupitre
696. L77 : Email
697. L85 : Rôle
698. L96 : Accès
699. L110 : Dernière connexion
700. L128 : Action
701. L129 : Modifier
702. L148 : Aucun compte.

### `config/sync/views.view.sheets.yml`

703. L17 : Partitions
704. L30 : Partitions
705. L40 : Titre
706. L51 : Pupitre
707. L66 : Fichier
708. L76 : Téléchargements
709. L85 : Action
710. L86 : Modifier
711. L94 : Afficher
712. L111 : Aucune partition pour ces critères.
713. L154 : Concert
714. L175 : Pupitre
715. L206 : Œuvre

### `config/sync/user.role.*.yml`

716. label : Musicien
717. label : Archiviste
718. label : Administrateur
719. label : Partage

### `config/sync/user.mail.yml (password_reset, register_admin_created)`

720. subject : Votre mot de passe – [site:name]
721. body : Bonjour,
722. body : Voici un lien pour choisir un nouveau mot de passe sur [site:name]. Il est valable 7 jours et utilisable une seule fois :
723. body : Votre identifiant : [user:name]
724. body : Si vous n’avez rien demandé, ignorez cet email : votre mot de passe actuel reste valable.
725. body : Une question ? Écrivez à [partotheque:contact].
726. subject : Votre accès – [site:name]
727. body : Un compte a été créé pour vous sur [site:name].
728. body : Choisissez votre mot de passe avec ce lien, valable 7 jours et utilisable une seule fois :
729. body : Ensuite, connectez-vous ici : [site:login-url]
