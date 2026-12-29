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

27. L14 : Tout cocher
28. L22 : Cochez des comptes dans la liste.

### `web/modules/custom/partotheque/js/upload.js`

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

### `web/modules/custom/partotheque/js/sections.js`

39. L57 : Confirmer
40. L57 : Annuler
41. L74 : Neutralisé : cliquer pour le rétablir
42. L75 : Cliquer pour neutraliser
43. L75 : → {pupitre}
44. L97 : Cliquer pour modifier
45. L111 : Retirer {nom} (lecteur d’écran)
46. L116 : Retirer « {nom} » de {pupitre}. Le remettre dans {pupitre} ? Sinon il sera neutralisé (pupitre à choisir).
47. L117 : Oui
48. L118 : Non
49. L119 : Annuler
50. L146 : « {nom} » est trop court pour être reconnu.
51. L160 : « {nom} » est déjà personnalisé dans {pupitre} : retirez-le de là-bas d’abord.
52. L165 :  « {nom} » ira de nouveau dans {pupitre}.
53. L168 : « {nom} » est déjà neutralisé.
54. L172 : Neutraliser « {nom} » ? L’instrument sera repéré, le pupitre à choisir.
55. L190 : « {nom} » est neutralisé : le reconnaître désormais dans {pupitre} ?
56. L190 : « {nom} » est reconnu par défaut dans {pupitre} : le reconnaître désormais dans {pupitre} ?
57. L196 : Remplacer « {nom} » par « {nom} » ?
58. L259 : + Ajouter
59. L260 : Ajouter un nom personnalisé : {pupitre} (lecteur d’écran)
60. L283 : « {nom} » est rétabli.
61. L286 : « {nom} » est personnalisé dans un autre pupitre : retirez-le de là-bas d’abord.

### `web/modules/custom/partotheque/js/pieces.js`

62. L16 : Cochez des œuvres dans le tableau.

### `web/modules/custom/partotheque/js/shares.js`

63. L12 : Copié
64. L13 : Copier
65. L39 : Cochez des liens dans le tableau.

### `web/modules/custom/partotheque/js/program.js`

66. L12 : Chercher une œuvre
67. L13 : Chercher une œuvre

### `web/modules/custom/partotheque/js/import.js`

68. L41 : ${n} cochée${n > 1 ? 's' : ''}
69. L41 : Aucune cochée
70. L59 : Ne pas changer
71. L71 : Nouveau titre
72. L72 : Nouveau titre

### `web/modules/custom/partotheque/js/zip.js`

73. L17 : Tout cocher
74. L27 : Télécharger la sélection (${chosen})
75. L27 : Tout télécharger (${boxes.length})
76. L30 : Créer un lien de partage (${chosen})
77. L30 : Créer un lien de partage (${boxes.length})
78. L37 : ${max} partitions au maximum : choisissez un concert ou un pupitre.

### `web/modules/custom/partotheque/src/Drafts.php`

79. L112 : nom illisible, à renommer sans accents
80. L113 : envoi en cours, réessayez dans un instant
81. L114 : ce n’est pas un PDF
82. L115 : déjà dans la partothèque

### `web/modules/custom/partotheque/src/AccountsBatch.php`

83. L16 : Création des comptes
84. L24 : Envoi des emails
85. L59 : comptes créés.
86. L59 : 1 compte créé.
87. L62 : emails envoyés.
88. L62 : 1 email envoyé.
89. L62 : Le lien est valable 7 jours.
90. L65 : Compte déjà existant, non recréé :
91. L68 : Email non envoyé :
92. L71 : L’opération s’est arrêtée en route. Vérifiez la liste avant de recommencer.

### `web/modules/custom/partotheque/src/Backup.php`

93. L66 : pupitre
94. L67 : concert
95. L68 : œuvre
96. L69 : partition
97. L70 : compte
98. L201 : Ce fichier n’est pas un export de la partothèque (JSON illisible).
99. L204 : Ce fichier n’est pas un export de la partothèque.
100. L208 : Ce fichier vient d’une version plus récente de la partothèque : mettez d’abord le site à jour.
101. L209 : Version du fichier inconnue
102. L220 : Fichier incorrect : la liste « … » est illisible.
103. L225 : Fichier incorrect :
104. L225 : n°
105. L233 : , valeur « … ».
106. L240 : Ce fichier ne contient aucune donnée à importer.

### `web/modules/custom/partotheque/src/BackupBatch.php`

107. L25 : Import des données
108. L26 : Étape @current sur @total.
109. L99 : concert / concerts
110. L100 : œuvre / œuvres
111. L101 : compte / comptes
112. L102 : partition / partitions
113. L116 : Import terminé. Créés :
114. L117 : Import terminé.
115. L118 : Import terminé : rien à créer, tout était déjà là.
116. L121 : Déjà présents, laissés tels quels :
117. L124 : Noms d’instruments personnalisés ajoutés à
118. L124 : pupitres
119. L124 : 1 pupitre
120. L127 : partitions importées sans œuvre / 1 partition importée sans œuvre
121. L127 : (aucune œuvre du même titre sur le site) : non publiées, à classer dans « Import ».
122. L130 : Les comptes créés n’ont pas de mot de passe : envoyez les liens de connexion depuis la page Musiciens.
123. L134 : partitions non créées
124. L134 : 1 partition non créée
125. L134 : , PDF absent du dossier private/sheets/ :
126. L135 : et … autres
127. L136 : Déposez les PDF par FTP puis importez à nouveau le même fichier.
128. L139 : L’import s’est arrêté en route. Importez à nouveau le même fichier : ce qui est déjà créé ne sera pas recréé.

### `web/modules/custom/partotheque/src/Concerts.php`

129. L47 : (permanent)
130. L47 : – désactivé
131. L101 : Pas encore visible par les musiciens :
132. L102 : . Pour cela,
133. L102 : ">ajoutez-le au programme d’un concert activé ou rendez-le visible</a>.

### `web/modules/custom/partotheque/src/ConcertsBatch.php`

134. L19 : Suppression du concert
135. L65 : La suppression s’est arrêtée en route. Recommencez pour la terminer.
136. L70 : Concert «
137. L70 : » supprimé
138. L71 : , avec
139. L71 : $n œuvres
140. L71 : 1 œuvre
141. L71 : et
142. L71 : $p partitions
143. L71 : $p partition

### `web/modules/custom/partotheque/src/PasswordRules.php`

144. L24 :  caractères minimum, dont a-z, A-Z et 0-9. Ni prénom, ni nom, ni identifiant
145. L25 : , ni « $orchestra »
146. L36 : Le mot de passe doit contenir au moins
147. L36 : caractères.
148. L39 : Le mot de passe doit contenir au moins une minuscule, une majuscule et un chiffre.
149. L42 : Le mot de passe répète trop les mêmes caractères.
150. L47 : Le mot de passe ne doit contenir ni votre prénom, ni votre nom, ni votre identifiant.
151. L53 : Ce mot de passe est trop facile à deviner («

### `web/modules/custom/partotheque/src/Shares.php`

152. L56 : Le dossier des liens de partage ne peut pas être créé.
153. L61 : Les liens de partage occupent déjà toute la place prévue (
154. L61 : ) : supprimez-en dans « Partages ».
155. L75 : Ce zip dépasserait la place prévue pour les liens de partage (
156. L75 : ) : supprimez des liens dans « Partages » ou partagez moins de partitions.
157. L133 :  Go (unité de place)

### `web/modules/custom/partotheque/src/SectionsFile.php`

158. L64 : fichier introuvable : $path
159. L68 : le fichier est vide ou mal écrit.
160. L74 : « {clé} » : il manque « name: », « instruments: » et « extra: » en dessous (avec deux espaces devant).
161. L78 : « $key » : « $field » doit être une liste entre crochets, par ex. [tambour, tambourin].
162. L133 : La clé « $key » doit être en minuscules sans accent (lettres, chiffres, _), commencer par une lettre.
163. L137 : Le pupitre « $key » n’a pas de nom (ligne « name: »).
164. L140 : Le nom « $name » est donné à deux pupitres ({$names[$simple]} et $key).
165. L145 : $key : l’instrument « $instrument » n’existe pas (clés possibles :
166. L148 : L’instrument « $instrument » est dans deux pupitres ({$places[$instrument]} et $key).
167. L154 : Le pupitre «
168. L154 : » (fourre-tout) est obligatoire et doit être le dernier.
169. L162 : $key : « $word » est trop court pour être reconnu.
170. L166 : $key : « $word » est écrit deux fois ({$words[$simple]} et $key).
171. L170 : $key : « $word » est déjà reconnu dans
172. L199 : Pupitres inchangés : importer la configuration (champ « Clé » manquant), puis vider les caches.
173. L206 : Liste des pupitres illisible, pupitres inchangés :
174. L210 : La liste des pupitres contient des erreurs, pupitres inchangés :
175. L255 : Le pupitre « $name » n’est plus dans la liste des pupitres mais il est gardé : $sheets partition(s), $musicians musicien(s). Les reclasser, puis vider les caches.

### `web/modules/custom/partotheque/src/Titles.php`

176. L39 : Œuvres existantes
177. L39 : + Nouveau titre…

### `web/modules/custom/partotheque/src/Zip.php`

178. L45 : Un zip contient au maximum
179. L45 : partitions. Choisissez un concert ou un pupitre.
180. L55 : Sans titre
181. L56 : Partition
182. L58 : Le fichier de «
183. L58 : » est introuvable. Prévenez l’archiviste.
184. L68 : Aucune partition à télécharger.
185. L71 : Cette sélection est trop lourde (300 Mo au maximum). Choisissez un concert ou un pupitre.
186. L81 : Le zip n’a pas pu être créé. Réessayez avec moins de partitions.

### `web/modules/custom/partotheque/src/Form/AccountsActionForm.php`

187. L24 : Envoyer le lien de connexion
188. L25 : Bloquer
189. L26 : Débloquer
190. L27 : Supprimer
191. L60 : compte principal de l’administrateur
192. L61 : votre propre compte
193. L62 : compte bloqué
194. L63 : pas d’adresse email
195. L64 : déjà bloqué
196. L65 : déjà actif
197. L82 : Envoyer le lien de connexion à $n compte(s) ?
198. L83 : Bloquer $n compte(s) ?
199. L84 : Débloquer $n compte(s) ?
200. L85 : Supprimer $n compte(s) ?
201. L86 : Action inconnue
202. L92 : Chacun reçoit un email avec un lien valable 7 jours pour se connecter et choisir son mot de passe. Son mot de passe actuel reste valable tant qu’il n’en choisit pas un autre.
203. L93 : Ces personnes ne peuvent plus se connecter, dès maintenant. Leur compte est gardé : vous pourrez le débloquer.
204. L94 : Ces personnes peuvent de nouveau se connecter, avec leur mot de passe habituel.
205. L95 : Les comptes et les données personnelles (prénom, nom, email, pupitre) sont effacés définitivement. Pour seulement couper l’accès, bloquez plutôt.
206. L101 : Confirmer
207. L112 : Aucun des comptes cochés n’est concerné :
208. L112 : Aucun compte choisi : cochez-en dans la liste des musiciens.
209. L113 : Revenir à la liste
210. L124 : Non concernés :
211. L149 : compte(s)
212. L149 : bloqué(s).
213. L149 : débloqué(s).

### `web/modules/custom/partotheque/src/Form/BackupForm.php`

214. L29 : Concerts
215. L30 : Œuvres (et leurs concerts)
216. L31 : Partitions
217. L32 : Comptes
218. L33 : Noms d’instruments personnalisés
219. L55 : Exporter
220. L60 : Un fichier <code>partotheque-AAAA-MM-JJ.json</code> qui permet de reconstruire la partothèque sur un site neuf : concerts, œuvres, partitions (titre, pupitres, compteurs de téléchargement), comptes (identifiant, email, nom, rôle, pupitre) et noms d’instruments personnalisés.
221. L62 : <strong>Les PDF n’y sont pas</strong> : copiez aussi le dossier <code>private/sheets/</code> par FTP.
222. L63 : <strong>Les mots de passe n’y sont pas</strong> : après un import, envoyez les liens de connexion depuis la page Musiciens.
223. L64 : Les liens de partage ne sont pas exportés.
224. L65 : Le fichier contient des données personnelles : gardez-le en lieu sûr, ne le partagez pas.
225. L67 : Exportez avant chaque mise à jour du site, et régulièrement.
226. L72 : À exporter
227. L80 : Télécharger l’export
228. L90 : Importer
229. L93 : <p>Pour remplir un site neuf avec un export. Déposez d’abord les PDF dans <code>private/sheets/</code> par FTP. Seul ce qui manque est ajouté : rien n’est modifié ni supprimé, et importer deux fois le même fichier ne crée rien de plus.</p>
230. L97 : Fichier d’export (.json)
231. L102 : Vérifier le fichier
232. L116 : Fichier exporté{% if site %} de « {{ site }} »{% endif %}{% if date %} le {{ date }}{% endif %}.
233. L120 : d/m/Y à H:i
234. L130 : à ajouter, / déjà là
235. L131 : à créer, / déjà présentes
236. L132 : PDF absents
237. L133 : à créer, / déjà présents
238. L138 : À importer
239. L141 : Seul ce qui manque est créé ; ce qui est déjà sur le site n’est pas modifié.
240. L147 : Œuvres importées sans les concerts : reliées seulement aux concerts déjà sur le site (même nom et même date)
241. L148 : lien(s) retrouvé(s), / perdu(s).
242. L152 : Partitions importées sans les œuvres : / rattachée(s) à l’œuvre du site qui a le même titre,
243. L153 : sans œuvre (aucune du même titre) : celles-ci seront non publiées, à classer dans « Import ».
244. L158 : Un compte est ignoré si son identifiant ou son email existe déjà.
245. L161 : Les comptes sont créés sans mot de passe : envoyez ensuite les liens de connexion depuis la page Musiciens.
246. L164 : Pupitres inconnus sur ce site, ignorés :
247. L168 : PDF absents du dossier private/sheets/ :
248. L168 : et … autres
249. L169 : . Ces partitions ne seront pas créées ; déposez les PDF par FTP et importez à nouveau le fichier.
250. L174 : Importer
251. L177 : Annuler
252. L199 : Cochez au moins une partie à exporter.
253. L218 : Choisissez le fichier d’export.
254. L222 : Ce fichier est vide, trop lourd (20 Mo au maximum) ou n’a pas été reçu.
255. L226 : Choisissez un fichier .json exporté depuis cette page.
256. L248 : Cochez au moins une partie à importer.

### `web/modules/custom/partotheque/src/Form/FolderForm.php`

257. L36 : <p>Tous les PDF du dossier sont dans la partothèque.</p>
258. L38 : <p>Ces PDF sont dans le dossier du serveur, par exemple déposés avec FileZilla, mais pas dans la partothèque : personne ne les voit. Ajoutez-les pour les retrouver dans « À valider ».</p>
259. L39 : premiers sur
260. L39 : sont affichés.</p>
261. L47 : Ne peut pas être ajouté :
262. L47 : Peut être ajouté
263. L53 : Fichier
264. L53 : Taille
265. L53 : État
266. L59 : Ajouter à « À valider »
267. L61 : Supprimer les fichiers cochés
268. L62 : return confirm('Supprimer définitivement les fichiers cochés ?')
269. L70 : Cochez au moins un fichier.
270. L96 : $done fichiers
271. L96 : 1 fichier
272. L96 : supprimé
273. L96 : ajouté
274. L99 : $refused fichiers n’ont pas été ajoutés
275. L99 : 1 fichier n’a pas été ajouté
276. L99 : : voir la colonne État.

### `web/modules/custom/partotheque/src/Form/ImportAccountsForm.php`

277. L39 : Fichier
278. L40 : Classeur (.xlsx, .ods : première feuille), CSV ou texte.
279. L44 : Ou coller la liste ici
280. L47 : Marie Martin marie.martin@exemple.fr\nJean Dupont jean.dupont@exemple.fr
281. L48 : Si un fichier est choisi, c’est lui qui est lu.
282. L52 : Vérifier la liste
283. L57 : <p>Corrigez si besoin, puis créez les comptes. Les lignes décochées sont ignorées.</p>
284. L60 : Créer
285. L60 : Prénom
286. L60 : Nom
287. L60 : Email
288. L60 : Identifiant
289. L60 : Remarque
290. L63 : ligne
291. L66 : Créer
292. L71 : Prénom
293. L71 : Nom
294. L71 : Email
295. L71 : Identifiant
296. L74 : {libellé} de {qui}
297. L85 : Envoyer à chacun l’email avec le lien pour choisir son mot de passe
298. L86 : Le lien est valable 7 jours. Décoché, vous pourrez l’envoyer plus tard depuis la page Musiciens.
299. L91 : Créer les comptes
300. L94 : Revenir à la liste
301. L111 : Format de la liste
302. L112 : Une personne par ligne, avec trois colonnes : <strong>prénom</strong>, <strong>nom</strong>, <strong>email</strong>.
303. L113 : Prénom;Nom;Email
304. L114 : Marie;Martin;marie.martin@exemple.fr
305. L115 : Jean-Pierre;Le Gall;jp.legall@exemple.fr
306. L116 : Zoé;de la Tour;zoe@exemple.fr
307. L118 : <strong>Fichier :</strong> classeur Excel ou LibreOffice (.xlsx, .ods : la première feuille), CSV ou texte, {{ max }} personnes au maximum.
308. L119 : <strong>Copier-coller :</strong> sélectionnez les trois colonnes dans le tableur et collez-les. Le format « Marie Martin marie.martin@exemple.fr » marche aussi.
309. L120 : <strong>Séparateur :</strong> point-virgule, virgule ou tabulation.
310. L121 : <strong>Ligne de titres :</strong> facultative. Avec les titres « Prénom » et « Nom », les colonnes peuvent être dans n’importe quel ordre et les autres colonnes sont ignorées.
311. L122 : <strong>Email :</strong> obligatoire et différent pour chaque personne.
312. L125 : Comment l’identifiant est choisi
313. L126 : C’est le prénom, en minuscules et sans accents. S’il est déjà pris, on ajoute la première lettre du nom, puis les deux premières, puis le nom entier.
314. L128 : Dans l’ordre de la liste
315. L128 : Identifiant
316. L130 : Jean Dupont | jean
317. L131 : Jean Martin | jeanm
318. L132 : Jean Marchand | jeanma
319. L133 : Jean Mallet | jeanmallet
320. L134 : Jean-Pierre Le Gall | jean-pierre
321. L138 : À l’étape suivante, vous pourrez tout vérifier et corriger. Aucun compte n’est créé avant.
322. L150 : Ce fichier est vide, trop lourd (1 Mo au maximum) ou n’a pas été reçu.
323. L156 : Ce fichier compressé n’est pas un classeur lisible (.xlsx ou .ods). Copiez-collez plutôt les trois colonnes ci-dessous.
324. L162 : Ancien format Excel (.xls) : enregistrez-le en .xlsx, ou copiez-collez les trois colonnes ci-dessous.
325. L168 : Ce fichier n’est ni un classeur (.xlsx, .ods) ni du texte (.csv, .txt).
326. L174 : Choisissez un fichier ou collez une liste.
327. L179 : Aucune personne trouvée dans cette liste.
328. L182 : personnes au maximum à la fois.
329. L202 : A déjà un compte
330. L203 : Email déjà dans la liste
331. L204 : Email manquant
332. L205 : Email à corriger
333. L206 : Nom manquant
334. L225 : Aucun compte à créer.
335. L233 : Ligne
336. L235 : prénom manquant.
337. L238 : adresse email incorrecte.
338. L241 : cette adresse est déjà utilisée par un autre compte ou une autre ligne.
339. L247 : l’identifiant ne peut contenir que des lettres, des chiffres, des points et des tirets.
340. L250 : l’identifiant «
341. L250 : » est déjà pris.

### `web/modules/custom/partotheque/src/Form/SectionsForm.php`

342. L40 : <p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>
343. L41 : <p>Un nom manque ? Ajoutez-le dans « Personnalisés » de son pupitre. Exemple : « tambour » sur la ligne Percussions, et « Carmen - Tambour 1.pdf » ira dans Percussions.
344. L42 : Inutile d’écrire les pluriels en « s », les majuscules ou les accents. Un nom personnalisé passe avant les noms par défaut : écrit sur une autre ligne, il y déplace l’instrument (le nom par défaut apparaît alors barré).
345. L43 : Cliquer sur un nom par défaut le neutralise (« -nom » dans les personnalisés) : l’instrument est repéré mais le pupitre est à choisir dans « Import » ; cliquer à nouveau le rétablit.</p>
346. L44 : <p>Après l’enregistrement, les nouveaux PDF sans pupitre sont relus ; les partitions déjà classées ne changent pas.
347. L45 : Les pupitres et les noms par défaut viennent du fichier des pupitres choisi à l’installation : pour ajouter ou changer un pupitre, voir l’administrateur du site.</p>
348. L50 : Pupitre
349. L50 : Noms d’instruments
350. L50 : Partitions
351. L51 : Aucun pupitre : videz les caches pour appliquer la liste des pupitres.
352. L83 : Par défaut :
353. L75 : → {pupitre}
354. L88 : Personnalisés
355. L92 : Noms personnalisés : (lecteur d’écran, suivi du pupitre)
356. L103 : Enregistrer
357. L119 : « $word » est trop court pour être reconnu.
358. L131 : « $word » est déjà personnalisé dans
359. L138 : « $simple » ne peut pas être à la fois neutralisé et personnalisé dans
360. L163 : « $bare » ne donne plus de pupitre : il sera à choisir dans « Import ».
361. L167 : « $bare » allait dans … : il ira désormais dans …
362. L177 : Rien à enregistrer.
363. L184 : Instruments enregistrés.
364. L184 : $n partitions sans pupitre ont été reconnues.
365. L184 : 1 partition sans pupitre a été reconnue.

### `web/modules/custom/partotheque/src/Form/EditSheetsForm.php`

366. L38 : Modifier $n partitions
367. L38 : Modifier 1 partition
368. L41 : Partitions choisies
369. L47 : Titre
370. L48 : Ne pas changer
371. L53 : Nouveau titre
372. L63 : Pupitres
373. L65 : Remplace les pupitres actuels. Rien de coché : les pupitres ne changent pas.
374. L69 : Enregistrer
375. L77 : Écrivez le nouveau titre.
376. L80 : Choisissez un titre ou un pupitre.
377. L99 : $n partitions modifiées.
378. L99 : $n partition modifiée.

### `web/modules/custom/partotheque/src/Form/PiecesForm.php`

379. L38 : <h2 id="oeuvres">Toutes les œuvres (
380. L55 : Concert
381. L55 : – Concert –
382. L57 : Ajouter au concert
383. L58 : Retirer du concert
384. L59 : Rendre visible sans concert
385. L60 : Cacher
386. L70 : (désactivé)
387. L75 : Visible
388. L76 : Visible (concert)
389. L77 : Cachée
390. L89 : Modifier
391. L89 : Modifier (lecteur d’écran, suivi du titre)
392. L99 : Titre
393. L100 : Concerts
394. L101 : Pour les musiciens
395. L102 : Action
396. L112 : Cochez au moins une œuvre.
397. L116 : Choisissez quoi faire des œuvres cochées.
398. L119 : Choisissez le concert.
399. L148 : ajoutée(s) au concert
400. L149 : retirée(s) du concert
401. L150 : rendue(s) visible(s)
402. L151 : cachée(s)
403. L153 : $n œuvre(s) $what.
404. L157 : Toujours visibles car au programme d’un concert activé :
405. L158 : . Retirez-les du concert pour les cacher.

### `web/modules/custom/partotheque/src/Form/ShareForm.php`

406. L42 : <p>Aucune partition choisie : cochez-en dans la liste ou filtrez-la, puis « Créer un lien de partage ».</p>
407. L45 : <p>Un lien contient au maximum
408. L45 :  partitions. Choisissez un concert ou un pupitre.</p>
409. L57 : {{ n }} partition(s), {{ taille }}.
410. L57 : Contenu
411. L57 : Sans titre
412. L57 : Le zip est fabriqué maintenant : une partition modifiée ensuite ne change pas ce lien ; une partition supprimée du site supprime le lien.
413. L63 : Pour qui
414. L64 : Visible seulement dans la liste des liens, par exemple « Chef invité, concert de juin ».
415. L69 : Valable pendant (jours)
416. L70 : Jusqu’à minuit du dernier jour.
417. L78 : Nombre de téléchargements
418. L85 : <p class="description">Toute personne qui a le lien peut télécharger le zip, sans compte. Ne le donnez qu’à la personne concernée.</p>
419. L88 : Créer le lien
420. L91 : Annuler
421. L100 : Entre 1 et … jours.
422. L104 : Entre 1 et … téléchargements.
423. L118 : Lien créé : copiez-le ci-dessous et envoyez-le.

### `web/modules/custom/partotheque/src/Form/SharesForm.php`

424. L39 : <p>Un lien de partage donne un zip de partitions à une personne sans compte (chef invité, musicien remplaçant…). Pour en créer un, cochez des partitions dans <a>Partitions</a> (ou filtrez la liste), puis « Créer un lien de partage ». Un lien vaut jusqu’à minuit de son dernier jour,
425. L39 :  jours au plus ; « Prolonger » repart d’aujourd’hui, « Autoriser » repart du nombre de téléchargements déjà faits. Les liens expirés ou épuisés sont effacés automatiquement, avec leur zip, comme ceux qui contiennent une partition supprimée du site.</p>
426. L43 : <p>Aucun lien de partage.</p>
427. L62 : Lien pour {{ nom }} (lecteur d’écran)
428. L62 : Copier
429. L63 : ce partage (lecteur d’écran, lien sans « Pour qui »)
430. L64 : Épuisé
431. L64 : Expiré
432. L87 : Jours
433. L88 : Prolonger
434. L89 : Téléchargements (champ de la barre)
435. L90 : Autoriser
436. L91 : Supprimer
437. L98 : Pour qui, partitions
438. L99 : Taille
439. L100 : Créé le
440. L101 : Valable jusqu’au
441. L102 : Téléchargements (colonne)
442. L103 : Lien
443. L111 : Place occupée par les zips :
444. L111 :  sur 
445. L116 : Supprimer les liens expirés ou épuisés
446. L137 : {{ n }} partition(s)
447. L138 : –
448. L145 : Cochez au moins un lien.
449. L149 : Entre 1 et … jours.
450. L153 : Entre 1 et … téléchargements.
451. L159 : $n lien(s) supprimé(s), avec leur zip. Ces adresses ne marchent plus.
452. L166 : $n lien(s) valable(s) jusqu’au $end inclus. Un lien épuisé le reste : « Autoriser » lui redonne des téléchargements.
453. L172 : $n lien(s) : encore $more téléchargement(s) chacun. Un lien expiré le reste : « Prolonger » lui redonne des jours.
454. L177 : $n lien(s) expiré(s) ou épuisé(s) supprimé(s).

### `web/modules/custom/partotheque/src/Form/ResendForm.php`

455. L32 : <p>Tous les comptes actifs se sont déjà connectés.</p>
456. L36 : Comptes jamais connectés
457. L40 : Chacun reçoit un email avec un nouveau lien, valable 7 jours, pour choisir son mot de passe.
458. L44 : Envoyer les emails

### `web/modules/custom/partotheque/src/Form/SelectionTrait.php`

459. L32 : <p>Aucune partition choisie : cochez-en dans la liste (
460. L32 : au maximum).</p>

### `web/modules/custom/partotheque/src/Form/DeleteSheetsForm.php`

461. L33 : Supprimer ces $n partitions ?
462. L33 : Supprimer cette partition ?
463. L37 : Les fichiers PDF seront effacés. Cette action est définitive.
464. L41 : Supprimer
465. L45 : Annuler
466. L65 : {% if titles %}<p><strong>{{ titles|length > 1 ? "Ces œuvres n’auront plus de partition et seront supprimées aussi" : "Cette œuvre n’aura plus de partition et sera supprimée aussi" }} :</strong> {{ titles|join(", ") }}.</p>{% endif %}
467. L78 : $n partitions supprimées.
468. L78 : $n partition supprimée.
469. L79 : Œuvres supprimées :
470. L79 : Œuvre supprimée :

### `web/modules/custom/partotheque/src/Form/ImportForm.php`

471. L67 : <p>Rien à valider pour le moment.</p>
472. L94 : Œuvres existantes
473. L94 : + Nouveau titre…
474. L113 : Enregistrer sans valider
475. L114 : Valider la sélection
476. L114 : Valider
477. L116 : Supprimer la sélection
478. L117 : Supprimer définitivement les fichiers cochés ?
479. L123 : Titre (barre de lot)
480. L123 : Pupitre (barre de lot)
481. L226 : {{ total }} partitions à valider
482. L227 : Page précédente (lecteur d’écran)
483. L229 : Page suivante (lecteur d’écran)
484. L85 : Pages (lecteur d’écran)
485. L133 : Tout cocher (lecteur d’écran)
486. L134 : Fichier
487. L123 : Titre
488. L123 : Pupitre
489. L154 : Titre non reconnu
490. L154 : Titre
491. L94 : Nouveau titre
492. L164 : Même œuvre que « {titre} » ?
493. L167 : Rattacher à « {titre} »
494. L178 : Garder « {titre} »
495. L134 : Pupitre
496. L314 : 1 partition rattachée.
497. L314 : @count partitions rattachées.
498. L314 : Elles restent à valider.
499. L331 : L’œuvre « $old » s’appelle maintenant « $title ». Les partitions restent à valider.
500. L343 : 1 partition rangée sous « @t ».
501. L343 : @count partitions rangées sous « @t ».
502. L351 : – Choisir –
503. L351 : + Plusieurs pupitres…
504. L354 : (nouveau)
505. L358 : Cocher (lecteur d’écran, suivi du nom du fichier)
506. L362 : Fichier manquant
507. L366 : <div class="description">Déjà publiée, sans pupitre</div>
508. L379 : Pupitres
509. L393 : Cochez au moins une ligne.
510. L401 : Écrivez le nouveau titre.
511. L405 : Cochez au moins un pupitre.
512. L405 : Choisissez le pupitre.
513. L445 : Il en reste $left à valider.
514. L447 : 1 partition validée.
515. L447 : @count partitions validées.
516. L448 : 1 fichier supprimé.
517. L448 : @count fichiers supprimés.
518. L449 : Modifications enregistrées.

### `web/modules/custom/partotheque/src/Plugin/Block/AccountBlock.php`

519. L50 : Passer en édition
520. L50 : Édition : revenir à la vue musicien
521. L55 : Vous voyez la liste comme un musicien. En édition : œuvres cachées, partitions à valider, liens Modifier.
522. L55 : Vous voyez tout, avec les liens de modification
523. L64 : Compte
524. L65 : Se déconnecter

### `web/modules/custom/partotheque/src/Controller/ProgramsController.php`

525. L88 : Œuvres sans concert
526. L89 : Les musiciens ne les voient pas, sauf celles rendues visibles. Ajoutez-les au programme d’un concert, ou rendez-les visibles dans le tableau en bas de page.
527. L90 : visible
528. L90 : Choisir les concerts de {{ o.titre }}
529. L90 : Choisir un concert
530. L93 : Aucun concert pour le moment.
531. L94 : Concerts passés
532. L98 : Permanent
533. L99 : Activé
534. L99 : Désactivé, invisible pour les musiciens
535. L99 : Modifier {{ c.nom }}
536. L99 : Modifier
537. L102 : Toutes les partitions du concert
538. L104 : Aucune œuvre au programme.
539. L111 : Autres œuvres disponibles

### `web/modules/custom/partotheque/src/Controller/UploadController.php`

540. L59 : Envoyer des PDF
541. L61 : Glissez les fichiers ici ou choisissez-les ({{ size }} au maximum par fichier). Le titre et l’instrument sont lus dans le nom du fichier, par exemple « Marche slave - Clarinette 1.pdf ». Rien n’est visible par les musiciens avant validation.
542. L63 : Avancement
543. L66 : Afficher les partitions envoyées
544. L68 : L’envoi demande JavaScript : activez-le dans votre navigateur.
545. L93 : fichier non reçu, peut-être trop lourd
546. L96 : fichier trop lourd
547. L96 : envoi interrompu
548. L99 : ce n’est pas un PDF

### `web/modules/custom/partotheque/src/Controller/ShareController.php`

549. L40 : L’orchestre {{ orchestre }} vous partage
550. L40 : On vous partage
551. L40 : {{ n }} partition(s) dans un fichier zip ({{ taille }}).
552. L40 : Télécharger le zip
553. L40 : Lien valable jusqu’au {{ fin }} inclus, encore {{ reste }} téléchargement(s).
554. L40 : Vos données : ce lien ne demande aucun compte et ne dépose aucun cookie. Le site ne garde rien de votre visite, seulement le nombre de téléchargements de ce lien et de chaque partition. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige.
555. L46 : d/m/Y (format de la date de fin)
556. L71 : Ce lien n’est plus valable : il a expiré, ou tous ses téléchargements ont été utilisés.
557. L71 : Pour en obtenir un nouveau, écrivez à <a>{{ contact }}</a>.

### `web/modules/custom/partotheque/src/Controller/ZipController.php`

558. L51 : La page a expiré : rechargez-la puis recommencez.

### `web/modules/custom/partotheque/src/Hook/AccountHooks.php`

559. L30 : Sélectionner {{ nom }} (lecteur d’écran)

### `web/modules/custom/partotheque/src/Hook/ConcertHooks.php`

560. L44 : Modifier le concert
561. L44 : Ajouter un concert
562. L48 : Laissez vide pour un programme permanent, comme les cérémonies.
563. L51 : Programme
564. L55 : Cochez les œuvres jouées. Une œuvre peut être au programme de plusieurs concerts.
565. L55 : Aucune œuvre pour le moment : elles apparaissent ici après validation des partitions.
566. L84 : (aussi au programme de :
567. L89 : $n partitions
568. L89 : $n partition
569. L91 : Supprimer le concert «
570. L91 : » ?
571. L92 : <p>Cette action est définitive. Pour seulement cacher le concert aux musiciens, désactivez-le.</p>
572. L96 : Que faire du programme ?
573. L98 : Garder les œuvres et leurs partitions
574. L99 : Supprimer aussi le programme :
575. L99 : œuvres
576. L99 : 1 œuvre
577. L99 : et
578. L99 : $count partitions (PDF)
579. L99 : $count partition (PDF)
580. L103 : Les musiciens ne les verront plus, sauf au programme d’un autre concert activé.
581. L106 : <details open><summary>Seront supprimées si vous supprimez le programme</summary><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul></details>
582. L113 : <p>Toujours gardées, car jouées à un autre concert :</p><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul>

### `web/modules/custom/partotheque/src/Hook/FormHooks.php`

583. L28 : Administrateur
584. L28 : Gère tout, y compris les comptes.
585. L29 : Archiviste
586. L29 : Consulte les partitions, les envoie et gère les œuvres et les concerts.
587. L30 : Musicien
588. L30 : Consulte et télécharge les partitions.
589. L46 : Enregistrer
590. L74 : Titre
591. L77 : Change l’œuvre de cette partition seulement. Pour renommer l’œuvre, passez par la page Programmes.
592. L82 : Nouveau titre
593. L96 : Écrivez le nouveau titre.
594. L129 : Identifiant
595. L130 : Laissez vide pour utiliser le prénom : « marie ». S’il est déjà pris, ce sera « mariem », puis « mariema », puis « mariemartin ».
596. L134 : Adresse email
597. L140 : Envoyer un email avec un lien pour choisir son mot de passe
598. L143 : Créer le compte
599. L158 : Indiquez un prénom ou un identifiant.
600. L208 : Mon compte
601. L228 : Envoyer un email pour changer le mot de passe
602. L249 : Caractères autorisés : a-z A-Z 0-9 à-ÿ . - ' _ @ + et l’espace.
603. L266 : Oublié ? <a>Recevoir un lien par email</a>.
604. L269 : Email et mot de passe
605. L269 : Email (titre du cadre sans mot de passe)
606. L270 : Votre mot de passe actuel est demandé pour changer ces champs.
607. L328 : Email envoyé à
608. L328 : . Le lien est valable 7 jours.
609. L331 : L’email n’a pas pu être envoyé.
610. L347 : Rôle
611. L356 : Peut créer des liens de partage

### `web/modules/custom/partotheque/src/Hook/LoginHooks.php`

612. L21 : Identifiant
613. L37 : L’orchestre
614. L37 : L’association
615. L62 : Ce compte se connecte seulement par un lien envoyé par email : <a href=":url">demander un lien de connexion</a>.

### `web/modules/custom/partotheque/src/Hook/CleanupHooks.php`

616. L64 : L’œuvre « $title » n’a plus de partition : elle a été supprimée.
617. L86 : Supprimer la partition «
618. L89 : <p>Le fichier PDF sera effacé. Cette action est définitive.</p>{% if titres %}<p><strong>Cette œuvre n’aura plus de partition et sera supprimée aussi :</strong> {{ titres|join(", ") }}.</p>{% endif %}
619. L118 : Supprimer l’œuvre «
620. L121 : <p>{% if n %}<strong>{{ n > 1 ? n ~ " partitions (PDF) seront supprimées" : "1 partition (PDF) sera supprimée" }} avec elle.</strong> {% endif %}Cette action est définitive.</p>{% if concerts %}<p>Elle est au programme de : {{ concerts|join(", ") }}. Pour la retirer d’un concert sans la supprimer, décochez-la dans son programme.</p>{% endif %}
621. L140 : Bloquer le compte : plus d’accès, compte conservé
622. L143 : Supprimer le compte et ses données personnelles (les partitions ajoutées restent)

### `web/modules/custom/partotheque/src/Hook/ViewHooks.php`

623. L141 : Jamais (lien envoyé le
624. L141 : Jamais
625. L144 : Supprimer
626. L144 : Supprimer {{ nom }} (lecteur d’écran)
627. L168 : Sélectionner {{ nom }} (lecteur d’écran)
628. L196 : <a>Indiquez votre pupitre</a> dans votre compte pour voir directement vos partitions.
629. L196 : Télécharger (zip)
630. L196 : Modifier la sélection
631. L196 : Créer un lien de partage
632. L196 : Supprimer la sélection
633. L274 : Rien pour ce pupitre
634. L274 : Aucune partition
635. L285 : Tous les concerts
636. L303 : Titre
637. L304 : Tous les titres
638. L311 : Tous les pupitres

### `web/modules/custom/partotheque/src/Hook/VersionHooks.php`

639. L32 : Copie de développement (pas de fichier VERSION)
640. L35 : @tag (commit @commit, envoyée le @date)
641. L43 : Version de la partothèque

### `web/themes/custom/partotheque_theme/js/theme.js`

642. L7 : Auto
643. L7 : Clair
644. L7 : Sombre
645. L42 : Thème : ${MODES[mode]}

### `web/themes/custom/partotheque_theme/templates/page.html.twig`

646. L7 : Partothèque

### `web/sites/default/settings.php`

647. L24 : Mise à jour en cours
648. L25 : La partothèque est en cours de mise à jour. Revenez dans quelques minutes.

## 2. Textes longs

### Aide de l’archiviste

Elle n’est plus dans le code : elle est dans [`../aide/fr/archiviste.md`](../aide/fr/archiviste.md), à traduire à part (voir [`../aide/README.md`](../aide/README.md)).

### Note RGPD de la page de connexion : `web/modules/custom/partotheque/src/Hook/LoginHooks.php` (L33-L41)

649. Accès réservé aux musiciens{% if orchestre %} de l’orchestre {{ orchestre }}{% endif %}. Pour obtenir un compte ou de l’aide : <a href="mailto:{{ contact }}">{{ contact }}</a>.
650. Vos données personnelles
651. {{ orchestre ? 'L’orchestre ' ~ orchestre : 'L’association' }} enregistre votre prénom, votre nom, votre pupitre si vous l’indiquez, votre identifiant, votre adresse email, votre mot de passe (sous forme hachée, donc illisible) ainsi que les dates de votre dernière connexion, de votre dernière visite et du dernier lien de connexion envoyé. Ces données servent uniquement à donner aux adhérents l’accès aux partitions et à repérer les comptes inutilisés.
652. Pour chaque partition, le site enregistre seulement le nombre total de téléchargements. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige. Le seul cookie utilisé sert à rester connecté.
653. Votre compte est conservé pendant votre adhésion, puis bloqué et supprimé. Pour consulter, corriger ou faire supprimer vos données, écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>. Vous pouvez aussi adresser une réclamation à la CNIL.

## 3. Configuration (`config/sync`)

### `config/sync/block.block.partotheque_account.yml`

654. L17 : Compte

### `config/sync/block.block.partotheque_menu.yml`

655. L19 : Gestion

### `config/sync/field.field.media.sheet.field_media_document.yml`

656. L14 : Fichier PDF

### `config/sync/field.field.media.sheet.field_piece.yml`

657. L13 : Œuvre

### `config/sync/field.field.media.sheet.field_sections.yml`

658. L13 : Pupitres
659. L14 : Laisser vide pour les déduire du nom de fichier.

### `config/sync/field.field.node.piece.field_concerts.yml`

660. L13 : Concerts

### `config/sync/field.field.node.piece.field_file_names.yml`

661. L12 : Titres reconnus dans les noms de fichiers
662. L13 : Rempli automatiquement à l’envoi : un fichier portant l’un de ces titres est rattaché à cette œuvre.

### `config/sync/field.field.node.piece.field_visible.yml`

663. L12 : Visible sans concert
664. L13 : Les musiciens voient cette œuvre même si elle n’est au programme d’aucun concert activé.

### `config/sync/field.field.taxonomy_term.concert.field_active.yml`

665. L12 : Activé
666. L13 : Les musiciens voient le programme de ce concert.

### `config/sync/field.field.taxonomy_term.concert.field_date.yml`

667. L14 : Date

### `config/sync/field.field.user.user.field_last_name.yml`

668. L13 : Nom

### `config/sync/field.field.user.user.field_first_name.yml`

669. L13 : Prénom

### `config/sync/field.field.user.user.field_section.yml`

670. L14 : Pupitre
671. L15 : La liste des partitions s’ouvre directement sur ce pupitre. Vous pourrez toujours voir les autres.

### `config/sync/media.type.sheet.yml`

672. L6 : Partition

### `config/sync/node.type.piece.yml`

673. L5 : Œuvre

### `config/sync/system.site.yml`

674. L5 : Partothèque

### `config/sync/taxonomy.vocabulary.concert.yml`

675. L5 : Concert

### `config/sync/views.view.musicians.yml`

676. L12 : Musiciens
677. L25 : Musiciens
678. L33 : Prénom
679. L43 : Nom
680. L55 : Identifiant
681. L65 : Pupitre
682. L77 : Email
683. L85 : Rôle
684. L96 : Accès
685. L110 : Dernière connexion
686. L128 : Action
687. L129 : Modifier
688. L148 : Aucun compte.

### `config/sync/views.view.sheets.yml`

689. L17 : Partitions
690. L30 : Partitions
691. L40 : Titre
692. L51 : Pupitre
693. L66 : Fichier
694. L76 : Téléchargements
695. L85 : Action
696. L86 : Modifier
697. L94 : Afficher
698. L111 : Aucune partition pour ces critères.
699. L154 : Concert
700. L175 : Pupitre
701. L206 : Œuvre

### `config/sync/user.role.*.yml`

702. label : Musicien
703. label : Archiviste
704. label : Administrateur
705. label : Partage

### `config/sync/user.mail.yml (password_reset, register_admin_created)`

706. subject : Votre mot de passe – [site:name]
707. body : Bonjour,
708. body : Voici un lien pour choisir un nouveau mot de passe sur [site:name]. Il est valable 7 jours et utilisable une seule fois :
709. body : Votre identifiant : [user:name]
710. body : Si vous n’avez rien demandé, ignorez cet email : votre mot de passe actuel reste valable.
711. body : Une question ? Écrivez à [partotheque:contact].
712. subject : Votre accès – [site:name]
713. body : Un compte a été créé pour vous sur [site:name].
714. body : Choisissez votre mot de passe avec ce lien, valable 7 jours et utilisable une seule fois :
715. body : Ensuite, connectez-vous ici : [site:login-url]
