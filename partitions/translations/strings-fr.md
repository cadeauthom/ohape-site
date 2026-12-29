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
6. L25 : Exporter ou importer les données

### `web/modules/custom/partotheque/partotheque.links.menu.yml`

7. L3 : Partitions
8. L9 : Programmes
9. L16 : Import
10. L22 : Musiciens
11. L28 : Partages
12. L34 : Pupitres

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

93. L56 : pupitre
94. L57 : concert
95. L58 : œuvre
96. L59 : partition
97. L60 : compte
98. L185 : Ce fichier n’est pas un export de la partothèque (JSON illisible).
99. L188 : Ce fichier n’est pas un export de la partothèque.
100. L192 : Ce fichier vient d’une version plus récente de la partothèque : mettez d’abord le site à jour.
101. L193 : Version du fichier inconnue
102. L201 : Fichier incomplet : la liste « … » manque.
103. L206 : Fichier incorrect :
104. L206 : n°
105. L214 : , valeur « … ».

### `web/modules/custom/partotheque/src/BackupBatch.php`

106. L21 : Import des données
107. L22 : Étape @current sur @total.
108. L93 : concert / concerts
109. L94 : œuvre / œuvres
110. L95 : compte / comptes
111. L96 : partition / partitions
112. L109 : Import terminé. Créés :
113. L109 : Import terminé : rien à créer, tout était déjà là.
114. L111 : Déjà présents, laissés tels quels :
115. L114 : Noms d’instruments personnalisés ajoutés à
116. L114 : pupitres
117. L114 : 1 pupitre
118. L117 : Les comptes créés n’ont pas de mot de passe : envoyez les liens de connexion depuis la page Musiciens.
119. L121 : partitions non créées
120. L121 : 1 partition non créée
121. L121 : , PDF absent du dossier private/sheets/ :
122. L122 : et … autres
123. L123 : Déposez les PDF par FTP puis importez à nouveau le même fichier.
124. L126 : L’import s’est arrêté en route. Importez à nouveau le même fichier : ce qui est déjà créé ne sera pas recréé.

### `web/modules/custom/partotheque/src/Concerts.php`

125. L47 : (permanent)
126. L47 : – désactivé
127. L101 : Pas encore visible par les musiciens :
128. L102 : . Pour cela,
129. L102 : ">ajoutez-le au programme d’un concert activé ou rendez-le visible</a>.

### `web/modules/custom/partotheque/src/ConcertsBatch.php`

130. L19 : Suppression du concert
131. L65 : La suppression s’est arrêtée en route. Recommencez pour la terminer.
132. L70 : Concert «
133. L70 : » supprimé
134. L71 : , avec
135. L71 : $n œuvres
136. L71 : 1 œuvre
137. L71 : et
138. L71 : $p partitions
139. L71 : $p partition

### `web/modules/custom/partotheque/src/PasswordRules.php`

140. L24 :  caractères minimum, dont a-z, A-Z et 0-9. Ni prénom, ni nom, ni identifiant
141. L25 : , ni « $orchestra »
142. L36 : Le mot de passe doit contenir au moins
143. L36 : caractères.
144. L39 : Le mot de passe doit contenir au moins une minuscule, une majuscule et un chiffre.
145. L42 : Le mot de passe répète trop les mêmes caractères.
146. L47 : Le mot de passe ne doit contenir ni votre prénom, ni votre nom, ni votre identifiant.
147. L53 : Ce mot de passe est trop facile à deviner («

### `web/modules/custom/partotheque/src/Shares.php`

148. L56 : Le dossier des liens de partage ne peut pas être créé.
149. L61 : Les liens de partage occupent déjà toute la place prévue (
150. L61 : ) : supprimez-en dans « Partages ».
151. L75 : Ce zip dépasserait la place prévue pour les liens de partage (
152. L75 : ) : supprimez des liens dans « Partages » ou partagez moins de partitions.
153. L133 :  Go (unité de place)

### `web/modules/custom/partotheque/src/SectionsFile.php`

154. L64 : fichier introuvable : $path
155. L68 : le fichier est vide ou mal écrit.
156. L74 : « {clé} » : il manque « name: », « instruments: » et « extra: » en dessous (avec deux espaces devant).
157. L78 : « $key » : « $field » doit être une liste entre crochets, par ex. [tambour, tambourin].
158. L133 : La clé « $key » doit être en minuscules sans accent (lettres, chiffres, _), commencer par une lettre.
159. L137 : Le pupitre « $key » n’a pas de nom (ligne « name: »).
160. L140 : Le nom « $name » est donné à deux pupitres ({$names[$simple]} et $key).
161. L145 : $key : l’instrument « $instrument » n’existe pas (clés possibles :
162. L148 : L’instrument « $instrument » est dans deux pupitres ({$places[$instrument]} et $key).
163. L154 : Le pupitre «
164. L154 : » (fourre-tout) est obligatoire et doit être le dernier.
165. L162 : $key : « $word » est trop court pour être reconnu.
166. L166 : $key : « $word » est écrit deux fois ({$words[$simple]} et $key).
167. L170 : $key : « $word » est déjà reconnu dans
168. L199 : Pupitres inchangés : importer la configuration (champ « Clé » manquant), puis vider les caches.
169. L206 : Liste des pupitres illisible, pupitres inchangés :
170. L210 : La liste des pupitres contient des erreurs, pupitres inchangés :
171. L255 : Le pupitre « $name » n’est plus dans la liste des pupitres mais il est gardé : $sheets partition(s), $musicians musicien(s). Les reclasser, puis vider les caches.

### `web/modules/custom/partotheque/src/Titles.php`

172. L39 : Œuvres existantes
173. L39 : + Nouveau titre…

### `web/modules/custom/partotheque/src/Zip.php`

174. L45 : Un zip contient au maximum
175. L45 : partitions. Choisissez un concert ou un pupitre.
176. L55 : Sans titre
177. L56 : Partition
178. L58 : Le fichier de «
179. L58 : » est introuvable. Prévenez l’archiviste.
180. L68 : Aucune partition à télécharger.
181. L71 : Cette sélection est trop lourde (300 Mo au maximum). Choisissez un concert ou un pupitre.
182. L81 : Le zip n’a pas pu être créé. Réessayez avec moins de partitions.

### `web/modules/custom/partotheque/src/Form/AccountsActionForm.php`

183. L24 : Envoyer le lien de connexion
184. L25 : Bloquer
185. L26 : Débloquer
186. L27 : Supprimer
187. L60 : compte principal de l’administrateur
188. L61 : votre propre compte
189. L62 : compte bloqué
190. L63 : pas d’adresse email
191. L64 : déjà bloqué
192. L65 : déjà actif
193. L82 : Envoyer le lien de connexion à $n compte(s) ?
194. L83 : Bloquer $n compte(s) ?
195. L84 : Débloquer $n compte(s) ?
196. L85 : Supprimer $n compte(s) ?
197. L86 : Action inconnue
198. L92 : Chacun reçoit un email avec un lien valable 7 jours pour se connecter et choisir son mot de passe. Son mot de passe actuel reste valable tant qu’il n’en choisit pas un autre.
199. L93 : Ces personnes ne peuvent plus se connecter, dès maintenant. Leur compte est gardé : vous pourrez le débloquer.
200. L94 : Ces personnes peuvent de nouveau se connecter, avec leur mot de passe habituel.
201. L95 : Les comptes et les données personnelles (prénom, nom, email, pupitre) sont effacés définitivement. Pour seulement couper l’accès, bloquez plutôt.
202. L101 : Confirmer
203. L112 : Aucun des comptes cochés n’est concerné :
204. L112 : Aucun compte choisi : cochez-en dans la liste des musiciens.
205. L113 : Revenir à la liste
206. L124 : Non concernés :
207. L149 : compte(s)
208. L149 : bloqué(s).
209. L149 : débloqué(s).

### `web/modules/custom/partotheque/src/Form/BackupForm.php`

210. L44 : Exporter
211. L49 : Un fichier <code>partotheque-AAAA-MM-JJ.json</code> qui permet de reconstruire la partothèque sur un site neuf : concerts, œuvres, partitions (titre, pupitres, compteurs de téléchargement), comptes (identifiant, email, nom, rôle, pupitre) et noms d’instruments personnalisés.
212. L51 : <strong>Les PDF n’y sont pas</strong> : copiez aussi le dossier <code>private/sheets/</code> par FTP.
213. L52 : <strong>Les mots de passe n’y sont pas</strong> : après un import, envoyez les liens de connexion depuis la page Musiciens.
214. L53 : Les liens de partage ne sont pas exportés.
215. L54 : Le fichier contient des données personnelles : gardez-le en lieu sûr, ne le partagez pas.
216. L56 : Exportez avant chaque mise à jour du site, et régulièrement.
217. L61 : Télécharger l’export
218. L67 : Importer
219. L70 : <p>Pour remplir un site neuf avec un export. Déposez d’abord les PDF dans <code>private/sheets/</code> par FTP. Seul ce qui manque est ajouté : rien n’est modifié ni supprimé, et importer deux fois le même fichier ne crée rien de plus.</p>
220. L74 : Fichier d’export (.json)
221. L79 : Vérifier le fichier
222. L91 : Concerts
223. L91 : Œuvres
224. L91 : Comptes
225. L91 : Partitions
226. L97 : Fichier exporté{% if site %} de « {{ site }} »{% endif %}{% if date %} le {{ date }}{% endif %}.
227. L101 : d/m/Y à H:i
228. L106 : À créer
229. L106 : Déjà présents (ignorés)
230. L106 : PDF absents (ignorés)
231. L111 : Un compte est ignoré si son identifiant ou son email existe déjà.
232. L114 : Les comptes sont créés sans mot de passe : envoyez ensuite les liens de connexion depuis la page Musiciens.
233. L117 : noms d’instruments personnalisés / 1 nom d’instrument personnalisé
234. L117 : à ajouter aux pupitres.
235. L120 : Pupitres inconnus sur ce site, ignorés :
236. L124 : PDF absents du dossier private/sheets/ :
237. L124 : et … autres
238. L125 : . Ces partitions ne seront pas créées ; déposez les PDF par FTP et importez à nouveau le fichier.
239. L131 : Importer
240. L134 : Annuler
241. L134 : Rien à importer : revenir
242. L157 : Choisissez le fichier d’export.
243. L161 : Ce fichier est vide, trop lourd (20 Mo au maximum) ou n’a pas été reçu.
244. L165 : Choisissez un fichier .json exporté depuis cette page.

### `web/modules/custom/partotheque/src/Form/FolderForm.php`

245. L36 : <p>Tous les PDF du dossier sont dans la partothèque.</p>
246. L38 : <p>Ces PDF sont dans le dossier du serveur, par exemple déposés avec FileZilla, mais pas dans la partothèque : personne ne les voit. Ajoutez-les pour les retrouver dans « À valider ».</p>
247. L39 : premiers sur
248. L39 : sont affichés.</p>
249. L47 : Ne peut pas être ajouté :
250. L47 : Peut être ajouté
251. L53 : Fichier
252. L53 : Taille
253. L53 : État
254. L59 : Ajouter à « À valider »
255. L61 : Supprimer les fichiers cochés
256. L62 : return confirm('Supprimer définitivement les fichiers cochés ?')
257. L70 : Cochez au moins un fichier.
258. L96 : $done fichiers
259. L96 : 1 fichier
260. L96 : supprimé
261. L96 : ajouté
262. L99 : $refused fichiers n’ont pas été ajoutés
263. L99 : 1 fichier n’a pas été ajouté
264. L99 : : voir la colonne État.

### `web/modules/custom/partotheque/src/Form/ImportAccountsForm.php`

265. L39 : Fichier
266. L40 : Classeur (.xlsx, .ods : première feuille), CSV ou texte.
267. L44 : Ou coller la liste ici
268. L47 : Marie Martin marie.martin@exemple.fr\nJean Dupont jean.dupont@exemple.fr
269. L48 : Si un fichier est choisi, c’est lui qui est lu.
270. L52 : Vérifier la liste
271. L57 : <p>Corrigez si besoin, puis créez les comptes. Les lignes décochées sont ignorées.</p>
272. L60 : Créer
273. L60 : Prénom
274. L60 : Nom
275. L60 : Email
276. L60 : Identifiant
277. L60 : Remarque
278. L63 : ligne
279. L66 : Créer
280. L71 : Prénom
281. L71 : Nom
282. L71 : Email
283. L71 : Identifiant
284. L74 : {libellé} de {qui}
285. L85 : Envoyer à chacun l’email avec le lien pour choisir son mot de passe
286. L86 : Le lien est valable 7 jours. Décoché, vous pourrez l’envoyer plus tard depuis la page Musiciens.
287. L91 : Créer les comptes
288. L94 : Revenir à la liste
289. L111 : Format de la liste
290. L112 : Une personne par ligne, avec trois colonnes : <strong>prénom</strong>, <strong>nom</strong>, <strong>email</strong>.
291. L113 : Prénom;Nom;Email
292. L114 : Marie;Martin;marie.martin@exemple.fr
293. L115 : Jean-Pierre;Le Gall;jp.legall@exemple.fr
294. L116 : Zoé;de la Tour;zoe@exemple.fr
295. L118 : <strong>Fichier :</strong> classeur Excel ou LibreOffice (.xlsx, .ods : la première feuille), CSV ou texte, {{ max }} personnes au maximum.
296. L119 : <strong>Copier-coller :</strong> sélectionnez les trois colonnes dans le tableur et collez-les. Le format « Marie Martin marie.martin@exemple.fr » marche aussi.
297. L120 : <strong>Séparateur :</strong> point-virgule, virgule ou tabulation.
298. L121 : <strong>Ligne de titres :</strong> facultative. Avec les titres « Prénom » et « Nom », les colonnes peuvent être dans n’importe quel ordre et les autres colonnes sont ignorées.
299. L122 : <strong>Email :</strong> obligatoire et différent pour chaque personne.
300. L125 : Comment l’identifiant est choisi
301. L126 : C’est le prénom, en minuscules et sans accents. S’il est déjà pris, on ajoute la première lettre du nom, puis les deux premières, puis le nom entier.
302. L128 : Dans l’ordre de la liste
303. L128 : Identifiant
304. L130 : Jean Dupont | jean
305. L131 : Jean Martin | jeanm
306. L132 : Jean Marchand | jeanma
307. L133 : Jean Mallet | jeanmallet
308. L134 : Jean-Pierre Le Gall | jean-pierre
309. L138 : À l’étape suivante, vous pourrez tout vérifier et corriger. Aucun compte n’est créé avant.
310. L150 : Ce fichier est vide, trop lourd (1 Mo au maximum) ou n’a pas été reçu.
311. L156 : Ce fichier compressé n’est pas un classeur lisible (.xlsx ou .ods). Copiez-collez plutôt les trois colonnes ci-dessous.
312. L162 : Ancien format Excel (.xls) : enregistrez-le en .xlsx, ou copiez-collez les trois colonnes ci-dessous.
313. L168 : Ce fichier n’est ni un classeur (.xlsx, .ods) ni du texte (.csv, .txt).
314. L174 : Choisissez un fichier ou collez une liste.
315. L179 : Aucune personne trouvée dans cette liste.
316. L182 : personnes au maximum à la fois.
317. L202 : A déjà un compte
318. L203 : Email déjà dans la liste
319. L204 : Email manquant
320. L205 : Email à corriger
321. L206 : Nom manquant
322. L225 : Aucun compte à créer.
323. L233 : Ligne
324. L235 : prénom manquant.
325. L238 : adresse email incorrecte.
326. L241 : cette adresse est déjà utilisée par un autre compte ou une autre ligne.
327. L247 : l’identifiant ne peut contenir que des lettres, des chiffres, des points et des tirets.
328. L250 : l’identifiant «
329. L250 : » est déjà pris.

### `web/modules/custom/partotheque/src/Form/SectionsForm.php`

330. L40 : <p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>
331. L41 : <p>Un nom manque ? Ajoutez-le dans « Personnalisés » de son pupitre. Exemple : « tambour » sur la ligne Percussions, et « Carmen - Tambour 1.pdf » ira dans Percussions.
332. L42 : Inutile d’écrire les pluriels en « s », les majuscules ou les accents. Un nom personnalisé passe avant les noms par défaut : écrit sur une autre ligne, il y déplace l’instrument (le nom par défaut apparaît alors barré).
333. L43 : Cliquer sur un nom par défaut le neutralise (« -nom » dans les personnalisés) : l’instrument est repéré mais le pupitre est à choisir dans « Import » ; cliquer à nouveau le rétablit.</p>
334. L44 : <p>Après l’enregistrement, les nouveaux PDF sans pupitre sont relus ; les partitions déjà classées ne changent pas.
335. L45 : Les pupitres et les noms par défaut viennent du fichier des pupitres choisi à l’installation : pour ajouter ou changer un pupitre, voir l’administrateur du site.</p>
336. L50 : Pupitre
337. L50 : Noms d’instruments
338. L50 : Partitions
339. L51 : Aucun pupitre : videz les caches pour appliquer la liste des pupitres.
340. L83 : Par défaut :
341. L75 : → {pupitre}
342. L88 : Personnalisés
343. L92 : Noms personnalisés : (lecteur d’écran, suivi du pupitre)
344. L103 : Enregistrer
345. L119 : « $word » est trop court pour être reconnu.
346. L131 : « $word » est déjà personnalisé dans
347. L138 : « $simple » ne peut pas être à la fois neutralisé et personnalisé dans
348. L163 : « $bare » ne donne plus de pupitre : il sera à choisir dans « Import ».
349. L167 : « $bare » allait dans … : il ira désormais dans …
350. L177 : Rien à enregistrer.
351. L184 : Instruments enregistrés.
352. L184 : $n partitions sans pupitre ont été reconnues.
353. L184 : 1 partition sans pupitre a été reconnue.

### `web/modules/custom/partotheque/src/Form/EditSheetsForm.php`

354. L38 : Modifier $n partitions
355. L38 : Modifier 1 partition
356. L41 : Partitions choisies
357. L47 : Titre
358. L48 : Ne pas changer
359. L53 : Nouveau titre
360. L63 : Pupitres
361. L65 : Remplace les pupitres actuels. Rien de coché : les pupitres ne changent pas.
362. L69 : Enregistrer
363. L77 : Écrivez le nouveau titre.
364. L80 : Choisissez un titre ou un pupitre.
365. L99 : $n partitions modifiées.
366. L99 : $n partition modifiée.

### `web/modules/custom/partotheque/src/Form/PiecesForm.php`

367. L38 : <h2 id="oeuvres">Toutes les œuvres (
368. L55 : Concert
369. L55 : – Concert –
370. L57 : Ajouter au concert
371. L58 : Retirer du concert
372. L59 : Rendre visible sans concert
373. L60 : Cacher
374. L70 : (désactivé)
375. L75 : Visible
376. L76 : Visible (concert)
377. L77 : Cachée
378. L89 : Modifier
379. L89 : Modifier (lecteur d’écran, suivi du titre)
380. L99 : Titre
381. L100 : Concerts
382. L101 : Pour les musiciens
383. L102 : Action
384. L112 : Cochez au moins une œuvre.
385. L116 : Choisissez quoi faire des œuvres cochées.
386. L119 : Choisissez le concert.
387. L148 : ajoutée(s) au concert
388. L149 : retirée(s) du concert
389. L150 : rendue(s) visible(s)
390. L151 : cachée(s)
391. L153 : $n œuvre(s) $what.
392. L157 : Toujours visibles car au programme d’un concert activé :
393. L158 : . Retirez-les du concert pour les cacher.

### `web/modules/custom/partotheque/src/Form/ShareForm.php`

394. L42 : <p>Aucune partition choisie : cochez-en dans la liste ou filtrez-la, puis « Créer un lien de partage ».</p>
395. L45 : <p>Un lien contient au maximum
396. L45 :  partitions. Choisissez un concert ou un pupitre.</p>
397. L57 : {{ n }} partition(s), {{ taille }}.
398. L57 : Contenu
399. L57 : Sans titre
400. L57 : Le zip est fabriqué maintenant : une partition modifiée ensuite ne change pas ce lien ; une partition supprimée du site supprime le lien.
401. L63 : Pour qui
402. L64 : Visible seulement dans la liste des liens, par exemple « Chef invité, concert de juin ».
403. L69 : Valable pendant (jours)
404. L70 : Jusqu’à minuit du dernier jour.
405. L78 : Nombre de téléchargements
406. L85 : <p class="description">Toute personne qui a le lien peut télécharger le zip, sans compte. Ne le donnez qu’à la personne concernée.</p>
407. L88 : Créer le lien
408. L91 : Annuler
409. L100 : Entre 1 et … jours.
410. L104 : Entre 1 et … téléchargements.
411. L118 : Lien créé : copiez-le ci-dessous et envoyez-le.

### `web/modules/custom/partotheque/src/Form/SharesForm.php`

412. L39 : <p>Un lien de partage donne un zip de partitions à une personne sans compte (chef invité, musicien remplaçant…). Pour en créer un, cochez des partitions dans <a>Partitions</a> (ou filtrez la liste), puis « Créer un lien de partage ». Un lien vaut jusqu’à minuit de son dernier jour,
413. L39 :  jours au plus ; « Prolonger » repart d’aujourd’hui, « Autoriser » repart du nombre de téléchargements déjà faits. Les liens expirés ou épuisés sont effacés automatiquement, avec leur zip, comme ceux qui contiennent une partition supprimée du site.</p>
414. L43 : <p>Aucun lien de partage.</p>
415. L62 : Lien pour {{ nom }} (lecteur d’écran)
416. L62 : Copier
417. L63 : ce partage (lecteur d’écran, lien sans « Pour qui »)
418. L64 : Épuisé
419. L64 : Expiré
420. L87 : Jours
421. L88 : Prolonger
422. L89 : Téléchargements (champ de la barre)
423. L90 : Autoriser
424. L91 : Supprimer
425. L98 : Pour qui, partitions
426. L99 : Taille
427. L100 : Créé le
428. L101 : Valable jusqu’au
429. L102 : Téléchargements (colonne)
430. L103 : Lien
431. L111 : Place occupée par les zips :
432. L111 :  sur 
433. L116 : Supprimer les liens expirés ou épuisés
434. L137 : {{ n }} partition(s)
435. L138 : –
436. L145 : Cochez au moins un lien.
437. L149 : Entre 1 et … jours.
438. L153 : Entre 1 et … téléchargements.
439. L159 : $n lien(s) supprimé(s), avec leur zip. Ces adresses ne marchent plus.
440. L166 : $n lien(s) valable(s) jusqu’au $end inclus. Un lien épuisé le reste : « Autoriser » lui redonne des téléchargements.
441. L172 : $n lien(s) : encore $more téléchargement(s) chacun. Un lien expiré le reste : « Prolonger » lui redonne des jours.
442. L177 : $n lien(s) expiré(s) ou épuisé(s) supprimé(s).

### `web/modules/custom/partotheque/src/Form/ResendForm.php`

443. L32 : <p>Tous les comptes actifs se sont déjà connectés.</p>
444. L36 : Comptes jamais connectés
445. L40 : Chacun reçoit un email avec un nouveau lien, valable 7 jours, pour choisir son mot de passe.
446. L44 : Envoyer les emails

### `web/modules/custom/partotheque/src/Form/SelectionTrait.php`

447. L32 : <p>Aucune partition choisie : cochez-en dans la liste (
448. L32 : au maximum).</p>

### `web/modules/custom/partotheque/src/Form/DeleteSheetsForm.php`

449. L33 : Supprimer ces $n partitions ?
450. L33 : Supprimer cette partition ?
451. L37 : Les fichiers PDF seront effacés. Cette action est définitive.
452. L41 : Supprimer
453. L45 : Annuler
454. L65 : {% if titles %}<p><strong>{{ titles|length > 1 ? "Ces œuvres n’auront plus de partition et seront supprimées aussi" : "Cette œuvre n’aura plus de partition et sera supprimée aussi" }} :</strong> {{ titles|join(", ") }}.</p>{% endif %}
455. L78 : $n partitions supprimées.
456. L78 : $n partition supprimée.
457. L79 : Œuvres supprimées :
458. L79 : Œuvre supprimée :

### `web/modules/custom/partotheque/src/Form/ImportForm.php`

459. L67 : <p>Rien à valider pour le moment.</p>
460. L94 : Œuvres existantes
461. L94 : + Nouveau titre…
462. L113 : Enregistrer sans valider
463. L114 : Valider la sélection
464. L114 : Valider
465. L116 : Supprimer la sélection
466. L117 : Supprimer définitivement les fichiers cochés ?
467. L123 : Titre (barre de lot)
468. L123 : Pupitre (barre de lot)
469. L226 : {{ total }} partitions à valider
470. L227 : Page précédente (lecteur d’écran)
471. L229 : Page suivante (lecteur d’écran)
472. L85 : Pages (lecteur d’écran)
473. L133 : Tout cocher (lecteur d’écran)
474. L134 : Fichier
475. L123 : Titre
476. L123 : Pupitre
477. L154 : Titre non reconnu
478. L154 : Titre
479. L94 : Nouveau titre
480. L164 : Même œuvre que « {titre} » ?
481. L167 : Rattacher à « {titre} »
482. L178 : Garder « {titre} »
483. L134 : Pupitre
484. L314 : 1 partition rattachée.
485. L314 : @count partitions rattachées.
486. L314 : Elles restent à valider.
487. L331 : L’œuvre « $old » s’appelle maintenant « $title ». Les partitions restent à valider.
488. L343 : 1 partition rangée sous « @t ».
489. L343 : @count partitions rangées sous « @t ».
490. L351 : – Choisir –
491. L351 : + Plusieurs pupitres…
492. L354 : (nouveau)
493. L358 : Cocher (lecteur d’écran, suivi du nom du fichier)
494. L362 : Fichier manquant
495. L366 : <div class="description">Déjà publiée, sans pupitre</div>
496. L379 : Pupitres
497. L393 : Cochez au moins une ligne.
498. L401 : Écrivez le nouveau titre.
499. L405 : Cochez au moins un pupitre.
500. L405 : Choisissez le pupitre.
501. L445 : Il en reste $left à valider.
502. L447 : 1 partition validée.
503. L447 : @count partitions validées.
504. L448 : 1 fichier supprimé.
505. L448 : @count fichiers supprimés.
506. L449 : Modifications enregistrées.

### `web/modules/custom/partotheque/src/Plugin/Block/AccountBlock.php`

507. L50 : Passer en édition
508. L50 : Édition : revenir à la vue musicien
509. L55 : Vous voyez la liste comme un musicien. En édition : œuvres cachées, partitions à valider, liens Modifier.
510. L55 : Vous voyez tout, avec les liens de modification
511. L64 : Compte
512. L65 : Se déconnecter

### `web/modules/custom/partotheque/src/Controller/ProgramsController.php`

513. L88 : Œuvres sans concert
514. L89 : Les musiciens ne les voient pas, sauf celles rendues visibles. Ajoutez-les au programme d’un concert, ou rendez-les visibles dans le tableau en bas de page.
515. L90 : visible
516. L90 : Choisir les concerts de {{ o.titre }}
517. L90 : Choisir un concert
518. L93 : Aucun concert pour le moment.
519. L94 : Concerts passés
520. L98 : Permanent
521. L99 : Activé
522. L99 : Désactivé, invisible pour les musiciens
523. L99 : Modifier {{ c.nom }}
524. L99 : Modifier
525. L102 : Toutes les partitions du concert
526. L104 : Aucune œuvre au programme.
527. L111 : Autres œuvres disponibles

### `web/modules/custom/partotheque/src/Controller/UploadController.php`

528. L59 : Envoyer des PDF
529. L61 : Glissez les fichiers ici ou choisissez-les ({{ size }} au maximum par fichier). Le titre et l’instrument sont lus dans le nom du fichier, par exemple « Marche slave - Clarinette 1.pdf ». Rien n’est visible par les musiciens avant validation.
530. L63 : Avancement
531. L66 : Afficher les partitions envoyées
532. L68 : L’envoi demande JavaScript : activez-le dans votre navigateur.
533. L93 : fichier non reçu, peut-être trop lourd
534. L96 : fichier trop lourd
535. L96 : envoi interrompu
536. L99 : ce n’est pas un PDF

### `web/modules/custom/partotheque/src/Controller/ShareController.php`

537. L40 : L’orchestre {{ orchestre }} vous partage
538. L40 : On vous partage
539. L40 : {{ n }} partition(s) dans un fichier zip ({{ taille }}).
540. L40 : Télécharger le zip
541. L40 : Lien valable jusqu’au {{ fin }} inclus, encore {{ reste }} téléchargement(s).
542. L40 : Vos données : ce lien ne demande aucun compte et ne dépose aucun cookie. Le site ne garde rien de votre visite, seulement le nombre de téléchargements de ce lien et de chaque partition. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige.
543. L46 : d/m/Y (format de la date de fin)
544. L71 : Ce lien n’est plus valable : il a expiré, ou tous ses téléchargements ont été utilisés.
545. L71 : Pour en obtenir un nouveau, écrivez à <a>{{ contact }}</a>.

### `web/modules/custom/partotheque/src/Controller/ZipController.php`

546. L51 : La page a expiré : rechargez-la puis recommencez.

### `web/modules/custom/partotheque/src/Hook/AccountHooks.php`

547. L30 : Sélectionner {{ nom }} (lecteur d’écran)

### `web/modules/custom/partotheque/src/Hook/ConcertHooks.php`

548. L44 : Modifier le concert
549. L44 : Ajouter un concert
550. L48 : Laissez vide pour un programme permanent, comme les cérémonies.
551. L51 : Programme
552. L55 : Cochez les œuvres jouées. Une œuvre peut être au programme de plusieurs concerts.
553. L55 : Aucune œuvre pour le moment : elles apparaissent ici après validation des partitions.
554. L84 : (aussi au programme de :
555. L89 : $n partitions
556. L89 : $n partition
557. L91 : Supprimer le concert «
558. L91 : » ?
559. L92 : <p>Cette action est définitive. Pour seulement cacher le concert aux musiciens, désactivez-le.</p>
560. L96 : Que faire du programme ?
561. L98 : Garder les œuvres et leurs partitions
562. L99 : Supprimer aussi le programme :
563. L99 : œuvres
564. L99 : 1 œuvre
565. L99 : et
566. L99 : $count partitions (PDF)
567. L99 : $count partition (PDF)
568. L103 : Les musiciens ne les verront plus, sauf au programme d’un autre concert activé.
569. L106 : <details open><summary>Seront supprimées si vous supprimez le programme</summary><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul></details>
570. L113 : <p>Toujours gardées, car jouées à un autre concert :</p><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul>

### `web/modules/custom/partotheque/src/Hook/FormHooks.php`

571. L28 : Administrateur
572. L28 : Gère tout, y compris les comptes.
573. L29 : Archiviste
574. L29 : Consulte les partitions, les envoie et gère les œuvres et les concerts.
575. L30 : Musicien
576. L30 : Consulte et télécharge les partitions.
577. L46 : Enregistrer
578. L74 : Titre
579. L77 : Change l’œuvre de cette partition seulement. Pour renommer l’œuvre, passez par la page Programmes.
580. L82 : Nouveau titre
581. L96 : Écrivez le nouveau titre.
582. L129 : Identifiant
583. L130 : Laissez vide pour utiliser le prénom : « marie ». S’il est déjà pris, ce sera « mariem », puis « mariema », puis « mariemartin ».
584. L134 : Adresse email
585. L140 : Envoyer un email avec un lien pour choisir son mot de passe
586. L143 : Créer le compte
587. L158 : Indiquez un prénom ou un identifiant.
588. L208 : Mon compte
589. L228 : Envoyer un email pour changer le mot de passe
590. L249 : Caractères autorisés : a-z A-Z 0-9 à-ÿ . - ' _ @ + et l’espace.
591. L266 : Oublié ? <a>Recevoir un lien par email</a>.
592. L269 : Email et mot de passe
593. L269 : Email (titre du cadre sans mot de passe)
594. L270 : Votre mot de passe actuel est demandé pour changer ces champs.
595. L328 : Email envoyé à
596. L328 : . Le lien est valable 7 jours.
597. L331 : L’email n’a pas pu être envoyé.
598. L347 : Rôle
599. L356 : Peut créer des liens de partage

### `web/modules/custom/partotheque/src/Hook/LoginHooks.php`

600. L21 : Identifiant
601. L37 : L’orchestre
602. L37 : L’association
603. L62 : Ce compte se connecte seulement par un lien envoyé par email : <a href=":url">demander un lien de connexion</a>.

### `web/modules/custom/partotheque/src/Hook/CleanupHooks.php`

604. L64 : L’œuvre « $title » n’a plus de partition : elle a été supprimée.
605. L86 : Supprimer la partition «
606. L89 : <p>Le fichier PDF sera effacé. Cette action est définitive.</p>{% if titres %}<p><strong>Cette œuvre n’aura plus de partition et sera supprimée aussi :</strong> {{ titres|join(", ") }}.</p>{% endif %}
607. L118 : Supprimer l’œuvre «
608. L121 : <p>{% if n %}<strong>{{ n > 1 ? n ~ " partitions (PDF) seront supprimées" : "1 partition (PDF) sera supprimée" }} avec elle.</strong> {% endif %}Cette action est définitive.</p>{% if concerts %}<p>Elle est au programme de : {{ concerts|join(", ") }}. Pour la retirer d’un concert sans la supprimer, décochez-la dans son programme.</p>{% endif %}
609. L140 : Bloquer le compte : plus d’accès, compte conservé
610. L143 : Supprimer le compte et ses données personnelles (les partitions ajoutées restent)

### `web/modules/custom/partotheque/src/Hook/ViewHooks.php`

611. L137 : Jamais
612. L144 : Supprimer
613. L144 : Supprimer {{ nom }} (lecteur d’écran)
614. L168 : Sélectionner {{ nom }} (lecteur d’écran)
615. L196 : <a>Indiquez votre pupitre</a> dans votre compte pour voir directement vos partitions.
616. L196 : Télécharger (zip)
617. L196 : Modifier la sélection
618. L196 : Créer un lien de partage
619. L196 : Supprimer la sélection
620. L274 : Rien pour ce pupitre
621. L274 : Aucune partition
622. L285 : Tous les concerts
623. L303 : Titre
624. L304 : Tous les titres
625. L311 : Tous les pupitres

### `web/modules/custom/partotheque/src/Hook/VersionHooks.php`

626. L32 : Copie de développement (pas de fichier VERSION)
627. L35 : @tag (commit @commit, envoyée le @date)
628. L43 : Version de la partothèque

### `web/themes/custom/partotheque_theme/js/theme.js`

629. L7 : Auto
630. L7 : Clair
631. L7 : Sombre
632. L42 : Thème : ${MODES[mode]}

### `web/themes/custom/partotheque_theme/templates/page.html.twig`

633. L7 : Partothèque

### `web/sites/default/settings.php`

634. L24 : Mise à jour en cours
635. L25 : La partothèque est en cours de mise à jour. Revenez dans quelques minutes.

## 2. Textes longs

### Aide de l’archiviste

Elle n’est plus dans le code : elle est dans [`../aide/fr/archiviste.md`](../aide/fr/archiviste.md), à traduire à part (voir [`../aide/README.md`](../aide/README.md)).

### Note RGPD de la page de connexion : `web/modules/custom/partotheque/src/Hook/LoginHooks.php` (L33-L41)

633. Accès réservé aux musiciens{% if orchestre %} de l’orchestre {{ orchestre }}{% endif %}. Pour obtenir un compte ou de l’aide : <a href="mailto:{{ contact }}">{{ contact }}</a>.
634. Vos données personnelles
635. {{ orchestre ? 'L’orchestre ' ~ orchestre : 'L’association' }} enregistre votre prénom, votre nom, votre pupitre si vous l’indiquez, votre identifiant, votre adresse email, votre mot de passe (sous forme hachée, donc illisible) ainsi que les dates de votre dernière connexion et de votre dernière visite. Ces données servent uniquement à donner aux adhérents l’accès aux partitions et à repérer les comptes inutilisés.
636. Pour chaque partition, le site enregistre seulement le nombre total de téléchargements. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige. Le seul cookie utilisé sert à rester connecté.
637. Votre compte est conservé pendant votre adhésion, puis bloqué et supprimé. Pour consulter, corriger ou faire supprimer vos données, écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>. Vous pouvez aussi adresser une réclamation à la CNIL.

## 3. Configuration (`config/sync`)

### `config/sync/block.block.partotheque_account.yml`

636. L17 : Compte

### `config/sync/block.block.partotheque_menu.yml`

637. L19 : Gestion

### `config/sync/field.field.media.sheet.field_media_document.yml`

638. L14 : Fichier PDF

### `config/sync/field.field.media.sheet.field_piece.yml`

639. L13 : Œuvre

### `config/sync/field.field.media.sheet.field_sections.yml`

640. L13 : Pupitres
641. L14 : Laisser vide pour les déduire du nom de fichier.

### `config/sync/field.field.node.piece.field_concerts.yml`

642. L13 : Concerts

### `config/sync/field.field.node.piece.field_file_names.yml`

643. L12 : Titres reconnus dans les noms de fichiers
644. L13 : Rempli automatiquement à l’envoi : un fichier portant l’un de ces titres est rattaché à cette œuvre.

### `config/sync/field.field.node.piece.field_visible.yml`

645. L12 : Visible sans concert
646. L13 : Les musiciens voient cette œuvre même si elle n’est au programme d’aucun concert activé.

### `config/sync/field.field.taxonomy_term.concert.field_active.yml`

647. L12 : Activé
648. L13 : Les musiciens voient le programme de ce concert.

### `config/sync/field.field.taxonomy_term.concert.field_date.yml`

649. L14 : Date

### `config/sync/field.field.user.user.field_last_name.yml`

650. L13 : Nom

### `config/sync/field.field.user.user.field_first_name.yml`

651. L13 : Prénom

### `config/sync/field.field.user.user.field_section.yml`

652. L14 : Pupitre
653. L15 : La liste des partitions s’ouvre directement sur ce pupitre. Vous pourrez toujours voir les autres.

### `config/sync/media.type.sheet.yml`

654. L6 : Partition

### `config/sync/node.type.piece.yml`

655. L5 : Œuvre

### `config/sync/system.site.yml`

656. L5 : Partothèque

### `config/sync/taxonomy.vocabulary.concert.yml`

657. L5 : Concert

### `config/sync/views.view.musicians.yml`

658. L12 : Musiciens
659. L25 : Musiciens
660. L33 : Prénom
661. L43 : Nom
662. L55 : Identifiant
663. L65 : Pupitre
664. L77 : Email
665. L85 : Rôle
666. L96 : Accès
667. L110 : Dernière connexion
668. L128 : Action
669. L129 : Modifier
670. L148 : Aucun compte.

### `config/sync/views.view.sheets.yml`

671. L17 : Partitions
672. L30 : Partitions
673. L40 : Titre
674. L51 : Pupitre
675. L66 : Fichier
676. L76 : Téléchargements
677. L85 : Action
678. L86 : Modifier
679. L94 : Afficher
680. L111 : Aucune partition pour ces critères.
681. L154 : Concert
682. L175 : Pupitre
683. L206 : Œuvre

### `config/sync/user.role.*.yml`

686. label : Musicien
687. label : Archiviste
688. label : Administrateur
689. label : Partage

### `config/sync/user.mail.yml (password_reset, register_admin_created)`

690. subject : Votre mot de passe – [site:name]
691. body : Bonjour,
692. body : Voici un lien pour choisir un nouveau mot de passe sur [site:name]. Il est valable 7 jours et utilisable une seule fois :
693. body : Votre identifiant : [user:name]
694. body : Si vous n’avez rien demandé, ignorez cet email : votre mot de passe actuel reste valable.
695. body : Une question ? Écrivez à [partotheque:contact].
696. subject : Votre accès – [site:name]
697. body : Un compte a été créé pour vous sur [site:name].
698. body : Choisissez votre mot de passe avec ce lien, valable 7 jours et utilisable une seule fois :
699. body : Ensuite, connectez-vous ici : [site:login-url]
