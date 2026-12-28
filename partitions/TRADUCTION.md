# Partothèque : textes en français écrits dans le code

Liste des phrases affichées par la partothèque qui sont écrites en dur en français (module `partotheque`,
thème `ohape`, configuration `config/sync`), pour préparer une traduction. Chemins relatifs à `partitions/`,
`L` = numéro de ligne au moment de l’extraction (27/12/2026, à revérifier si le code a changé).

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
4. L21 : Envoyer les liens de connexion

### `web/modules/custom/partotheque/partotheque.links.menu.yml`

5. L3 : Partitions
6. L8 : Concerts et œuvres
7. L13 : Envoyer des PDF
8. L18 : À valider
9. L23 : Musiciens
10. L28 : Instruments
11. L33 : Aide

### `web/modules/custom/partotheque/partotheque.routing.yml`

12. L5 : Envoyer des partitions
13. L12 : Partitions à valider
14. L19 : PDF du dossier absents de la partothèque
15. L41 : Modifier des partitions
16. L48 : Supprimer des partitions
17. L62 : Envoyer les liens de connexion
18. L69 : Instruments et pupitres
19. L76 : Aide de l’archiviste
20. L83 : Concerts et œuvres

### `web/modules/custom/partotheque/js/envoi.js`

21. L33 : session expirée, reconnectez-vous
22. L37 : erreur du serveur (${response.status})
23. L47 : ${list.length} fichiers choisis : ${max} au maximum par envoi. Rien n’a été envoyé.
24. L64 : ${done} sur ${total} fichiers traités…
25. L71 : ce n’est pas un PDF
26. L77 : déjà dans la partothèque, non ajouté
27. L87 : ${ok} ${ok > 1 ? 'fichiers envoyés' : 'fichier envoyé'}${failed ?
28. L87 : ajoutés
29. L87 : ajouté

### `web/modules/custom/partotheque/js/programme.js`

30. L12 : Chercher une œuvre
31. L13 : Chercher une œuvre

### `web/modules/custom/partotheque/js/valider.js`

32. L25 : ${n} cochée${n > 1 ? 's' : ''}
33. L25 : Aucune cochée
34. L43 : Ne pas changer

### `web/modules/custom/partotheque/js/zip.js`

35. L16 : Tout cocher
36. L26 : Télécharger la sélection (${chosen})
37. L26 : Tout télécharger (${boxes.length})
38. L32 : ${max} partitions au maximum : choisissez un concert ou un pupitre.

### `web/modules/custom/partotheque/src/Brouillons.php`

39. L97 : nom illisible, à renommer sans accents
40. L98 : envoi en cours, réessayez dans un instant
41. L99 : ce n’est pas un PDF
42. L100 : déjà dans la partothèque

### `web/modules/custom/partotheque/src/ComptesBatch.php`

43. L16 : Création des comptes
44. L24 : Envoi des emails
45. L57 : comptes créés.
46. L57 : 1 compte créé.
47. L60 : emails envoyés.
48. L60 : 1 email envoyé.
49. L60 : Le lien est valable 7 jours.
50. L63 : Compte déjà existant, non recréé :
51. L66 : Email non envoyé :
52. L69 : L’opération s’est arrêtée en route. Vérifiez la liste avant de recommencer.

### `web/modules/custom/partotheque/src/Concerts.php`

53. L86 : Pas encore visible par les musiciens :
54. L87 : ">ajoutez-le au programme d’un concert activé</a>.

### `web/modules/custom/partotheque/src/ConcertsBatch.php`

55. L19 : Suppression du concert
56. L65 : La suppression s’est arrêtée en route. Recommencez pour la terminer.
57. L70 : Concert «
58. L70 : » supprimé
59. L71 : $n œuvres
60. L71 : 1 œuvre

### `web/modules/custom/partotheque/src/MotDePasse.php`

61. L24 : Au moins
62. L24 : caractères, avec une minuscule, une majuscule et un chiffre, sans votre prénom, votre nom, votre identifiant
63. L25 : ni « {orchestre} »
64. L25 : Évitez un mot de passe déjà utilisé ailleurs.
65. L36 : Le mot de passe doit contenir au moins
66. L36 : caractères.
67. L39 : Le mot de passe doit contenir au moins une minuscule, une majuscule et un chiffre.
68. L42 : Le mot de passe répète trop les mêmes caractères.
69. L49 : Le mot de passe ne doit contenir ni votre prénom, ni votre nom, ni votre identifiant.
70. L56 : Ce mot de passe est trop facile à deviner («

### `web/modules/custom/partotheque/src/PupitresFichier.php`

71. L46 : le fichier est vide ou mal écrit.
72. L52 : « $cle » : il manque « nom: » et « ajouts: » en dessous (avec deux espaces devant).
73. L56 : « $cle » : « ajouts » doit être une liste entre crochets, par ex. [tambour, tambourin].
74. L87 : La clé « $cle » doit être en minuscules sans accent (lettres, chiffres, _), commencer par une lettre.
75. L91 : Le pupitre « $cle » n’a pas de nom (ligne « nom: »).
76. L94 : Le nom « $nom » est donné à deux pupitres ({$noms[$simple]} et $cle).
77. L100 : Le pupitre « $base » est reconnu d’office : il doit rester dans la liste, avec cette clé exacte.
78. L104 : doivent être les deux derniers pupitres.
79. L111 : $cle : « $mot » est trop court pour être reconnu.
80. L115 : $cle : « $mot » est écrit deux fois ({$mots[$simple]} et $cle).
81. L121 : $cle : « $mot » est déjà reconnu dans
82. L138 : Pupitres inchangés : importer la configuration (champ « Clé » manquant), puis vider les caches.
83. L145 : Liste des pupitres illisible, pupitres inchangés :
84. L149 : La liste des pupitres contient des erreurs, pupitres inchangés :
85. L192 : Le pupitre « $nom » n’est plus dans la liste des pupitres mais il est gardé : $partitions partition(s), $musiciens musicien(s). Les reclasser, puis vider les caches.

### `web/modules/custom/partotheque/src/Form/DossierForm.php`

86. L36 : <p>Tous les PDF du dossier sont dans la partothèque.</p>
87. L38 : <p>Ces PDF sont dans le dossier du serveur, par exemple déposés avec FileZilla, mais pas dans la partothèque : personne ne les voit. Ajoutez-les pour les retrouver dans « À valider ».</p>
88. L39 : premiers sur
89. L39 : sont affichés.</p>
90. L47 : Ne peut pas être ajouté :
91. L47 : Peut être ajouté
92. L53 : Fichier
93. L53 : État
94. L59 : Ajouter à « À valider »
95. L61 : Supprimer les fichiers cochés
96. L62 : return confirm('Supprimer définitivement les fichiers cochés ?')
97. L70 : Cochez au moins un fichier.
98. L96 : supprimé
99. L96 : ajouté
100. L99 : $refuses fichiers n’ont pas été ajoutés
101. L99 : 1 fichier n’a pas été ajouté
102. L99 : : voir la colonne État.

### `web/modules/custom/partotheque/src/Form/ImportComptesForm.php`

103. L44 : Ou coller la liste ici
104. L48 : Si un fichier est choisi, c’est lui qui est lu.
105. L52 : Vérifier la liste
106. L57 : <p>Corrigez si besoin, puis créez les comptes. Les lignes décochées sont ignorées.</p>
107. L60 : Créer
108. L60 : Prénom
109. L60 : Identifiant
110. L66 : Créer
111. L71 : Prénom
112. L71 : Identifiant
113. L74 : $label de $who
114. L85 : Envoyer à chacun l’email avec le lien pour choisir son mot de passe
115. L86 : Le lien est valable 7 jours. Décoché, vous pourrez l’envoyer plus tard depuis la page Musiciens.
116. L91 : Créer les comptes
117. L94 : Revenir à la liste
118. L150 : Ce fichier est vide, trop lourd (1 Mo au maximum) ou n’a pas été reçu.
119. L155 : C’est un classeur, pas un CSV. Dans le tableur, faites « Enregistrer sous » et choisissez CSV, ou copiez-collez les trois colonnes ci-dessous.
120. L161 : Choisissez un fichier ou collez une liste.
121. L166 : Aucune personne trouvée dans cette liste.
122. L169 : personnes au maximum à la fois.
123. L189 : A déjà un compte
124. L190 : Email déjà dans la liste
125. L192 : Email à corriger
126. L212 : Aucun compte à créer.
127. L222 : prénom manquant.
128. L228 : cette adresse est déjà utilisée par un autre compte ou une autre ligne.
129. L234 : l’identifiant ne peut contenir que des lettres, des chiffres, des points et des tirets.
130. L237 : l’identifiant «
131. L237 : » est déjà pris.

### `web/modules/custom/partotheque/src/Form/InstrumentsForm.php`

132. L39 : <p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>
133. L40 : <p>Un nom manque ? Ajoutez-le dans la colonne « Ajoutés sur le site », séparé des autres par une virgule. Exemple : « tambour, tambourin » sur la ligne Percussions, et « Carmen - Tambour 1.pdf » ira dans Percussions.
134. L41 : Inutile d’écrire les pluriels en « s », les majuscules ou les accents. Après l’enregistrement, les fichiers « À valider » sans pupitre sont relus ; les partitions déjà classées ne changent pas.</p>
135. L42 : <p>Les pupitres eux-mêmes et les autres colonnes viennent du fichier des pupitres (<code>pupitres.yml</code>) : pour ajouter un pupitre, voir l’administrateur du site.</p>
136. L47 : Pupitre
137. L47 : Clé
138. L47 : Reconnus d’office
139. L47 : Ajouts du fichier
140. L47 : Ajoutés sur le site
141. L47 : Partitions
142. L48 : Aucun pupitre : videz les caches pour appliquer pupitres.yml.
143. L58 : Ajoutés sur le site : (lecteur d’écran)
144. L69 : Enregistrer
145. L88 : « {mot} » est trop court pour être reconnu.
146. L92 : « {mot} » est déjà ajouté dans
147. L100 : « {mot} » est déjà reconnu dans
148. L116 : Rien à enregistrer.
149. L120 : Instruments enregistrés.
150. L120 : {n} partitions sans pupitre ont été reconnues.
151. L120 : 1 partition sans pupitre a été reconnue.

### `web/modules/custom/partotheque/src/Form/ModifierForm.php`

152. L47 : Titre
153. L63 : Pupitres
154. L65 : Remplace les pupitres actuels. Rien de coché : les pupitres ne changent pas.
155. L69 : Enregistrer
156. L77 : Écrivez le nouveau titre.
157. L80 : Choisissez un titre ou un pupitre.
158. L99 : $n partitions modifiées.
159. L99 : $n partition modifiée.

### `web/modules/custom/partotheque/src/Form/RelanceForm.php`

160. L32 : <p>Tous les comptes actifs se sont déjà connectés.</p>
161. L36 : Comptes jamais connectés
162. L40 : Chacun reçoit un email avec un nouveau lien, valable 7 jours, pour choisir son mot de passe.
163. L44 : Envoyer les emails

### `web/modules/custom/partotheque/src/Form/SelectionTrait.php`

164. L32 : <p>Aucune partition choisie : cochez-en dans la liste (
165. L32 : au maximum).</p>

### `web/modules/custom/partotheque/src/Form/SupprimerForm.php`

166. L33 : Supprimer ces $n partitions ?
167. L33 : Supprimer cette partition ?
168. L37 : Les fichiers PDF seront effacés. Cette action est définitive.
169. L41 : Supprimer
170. L45 : Annuler
171. L78 : $n partitions supprimées.
172. L78 : $n partition supprimée.
173. L79 : Œuvres supprimées :
174. L79 : Œuvre supprimée :

### `web/modules/custom/partotheque/src/Form/ValiderForm.php`

175. L49 : Chercher des PDF déposés dans le dossier
176. L60 : <p>Rien à valider pour le moment.</p><p><a class="button" href="{{ url }}">Envoyer des PDF</a></p>
177. L105 : Enregistrer sans valider
178. L106 : Valider la sélection
179. L108 : Supprimer la sélection
180. L109 : Supprimer définitivement les fichiers cochés ?
181. L118 : premières partitions sur
182. L118 : sont affichées. Les suivantes apparaîtront au fur et à mesure.</p>
183. L126 : Fichier
184. L126 : Titre
185. L126 : Pupitre
186. L174 : <div class="description">Déjà publiée, sans pupitre</div>
187. L177 : Titre
188. L183 : Pupitre
189. L184 : Valider
190. L195 : Cochez au moins une ligne.
191. L206 : Choisissez le pupitre.
192. L246 : Il en reste $left à valider.
193. L248 : 1 partition validée.
194. L248 : @count partitions validées.
195. L249 : 1 fichier supprimé.
196. L249 : @count fichiers supprimés.
197. L250 : Modifications enregistrées.

### `web/modules/custom/partotheque/src/Plugin/Block/CompteBlock.php`

198. L28 : Compte
199. L29 : Se déconnecter

### `web/modules/custom/partotheque/src/Controller/ConcertsController.php`

200. L93 : Choisir les concerts de {{ o.titre }}
201. L103 : Activé
202. L103 : Désactivé, invisible pour les musiciens
203. L103 : Modifier {{ c.nom }}
204. L119 : Modifier {{ o.titre }}

### `web/modules/custom/partotheque/src/Controller/EnvoiController.php`

205. L90 : fichier non reçu, peut-être trop lourd
206. L96 : ce n’est pas un PDF

### `web/modules/custom/partotheque/src/Controller/ZipController.php`

207. L48 : La page a expiré : rechargez-la puis recommencez.
208. L54 : Un zip contient au maximum
209. L54 : partitions. Choisissez un concert ou un pupitre.
210. L65 : Sans titre
211. L68 : Le fichier de «
212. L68 : » est introuvable. Prévenez l’archiviste.
213. L78 : Aucune partition à télécharger.
214. L81 : Cette sélection est trop lourde (300 Mo au maximum). Choisissez un concert ou un pupitre.
215. L99 : Le zip n’a pas pu être créé. Réessayez avec moins de partitions.

### `web/modules/custom/partotheque/src/Hook/ConcertHooks.php`

216. L44 : Modifier le concert
217. L44 : Ajouter un concert
218. L48 : Laissez vide pour un programme permanent, comme les cérémonies.
219. L51 : Programme
220. L55 : Cochez les œuvres jouées. Une œuvre peut être au programme de plusieurs concerts.
221. L55 : Aucune œuvre pour le moment : elles apparaissent ici après validation des partitions.
222. L84 : (aussi au programme de :
223. L91 : Supprimer le concert «
224. L92 : <p>Cette action est définitive. Pour seulement cacher le concert aux musiciens, désactivez-le.</p>
225. L96 : Que faire du programme ?
226. L98 : Garder les œuvres et leurs partitions
227. L99 : Supprimer aussi le programme :
228. L99 : œuvres
229. L99 : 1 œuvre
230. L103 : Les musiciens ne les verront plus, sauf au programme d’un autre concert activé.
231. L106 : <details open><summary>Seront supprimées si vous supprimez le programme</summary><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul></details>
232. L113 : <p>Toujours gardées, car jouées à un autre concert :</p><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul>

### `web/modules/custom/partotheque/src/Hook/FormHooks.php`

233. L27 : Gère tout, y compris les comptes.
234. L28 : Consulte les partitions, les envoie et gère les œuvres et les concerts.
235. L29 : Consulte et télécharge les partitions.
236. L45 : Enregistrer
237. L73 : Titre
238. L76 : Change l’œuvre de cette partition seulement. Pour renommer l’œuvre, passez par la page Concerts et œuvres.
239. L95 : Écrivez le nouveau titre.
240. L128 : Identifiant
241. L129 : Laissez vide pour utiliser le prénom : « marie ». S’il est déjà pris, ce sera « mariem », puis « mariema », puis « mariemartin ».
242. L139 : Envoyer un email avec un lien pour choisir son mot de passe
243. L142 : Créer le compte
244. L157 : Indiquez un prénom ou un identifiant.
245. L208 : Identifiant
246. L223 : Envoyer un email pour changer le mot de passe
247. L255 : Email envoyé à
248. L258 : L’email n’a pas pu être envoyé.
249. L271 : Rôle

### `web/modules/custom/partotheque/src/Hook/LoginHooks.php`

250. L17 : Identifiant
251. L28 : L’orchestre
252. L28 : L’association

### `web/modules/custom/partotheque/src/Hook/MenageHooks.php`

253. L61 : L’œuvre « $titre » n’a plus de partition : elle a été supprimée.
254. L83 : Supprimer la partition «
255. L86 : <p>Le fichier PDF sera effacé. Cette action est définitive.</p>{% if titres %}<p><strong>Cette œuvre n’aura plus de partition et sera supprimée aussi :</strong> {{ titres|join(", ") }}.</p>{% endif %}
256. L115 : Supprimer l’œuvre «
257. L118 : <p>{% if n %}<strong>{{ n > 1 ? n ~ " partitions (PDF) seront supprimées" : "1 partition (PDF) sera supprimée" }} avec elle.</strong> {% endif %}Cette action est définitive.</p>{% if concerts %}<p>Elle est au programme de : {{ concerts|join(", ") }}. Pour la retirer d’un concert sans la supprimer, décochez-la dans son programme.</p>{% endif %}
258. L137 : Bloquer le compte : plus d’accès, compte conservé
259. L140 : Supprimer le compte et ses données personnelles (les partitions ajoutées restent)

### `web/modules/custom/partotheque/src/Hook/ViewHooks.php`

260. L139 : Supprimer
261. L139 : Supprimer {{ nom }} (lecteur d’écran)
262. L183 : <a>Indiquez votre pupitre</a> dans votre compte pour voir directement vos partitions.
263. L183 : Télécharger (zip)
264. L183 : Modifier la sélection
265. L183 : Supprimer la sélection
266. L207 : Tous les concerts
267. L225 : Titre
268. L226 : Tous les titres
269. L233 : Tous les pupitres

### `web/themes/custom/partotheque_theme/js/theme.js`

270. L23 : Thème : ${MODES[mode]}

### `web/themes/custom/partotheque_theme/templates/page.html.twig`

271. L7 : Partothèque

## 2. Textes longs

### Aide de l’archiviste : `web/modules/custom/partotheque/src/Controller/AideController.php` (L27-L85)

272. Ajouter des partitions
273. Nommez les PDF avec le <strong>titre</strong>, un tiret, puis l’<strong>instrument</strong>.
274. Allez dans <a href="{{ envoi }}">Envoyer des PDF</a> et choisissez les fichiers, {{ max }} au maximum. Un ou deux morceaux à la fois, c’est l’idéal.
275. Dans <a href="{{ valider }}">À valider</a>, vérifiez le titre et le pupitre proposés, puis validez.
276. Dans <a href="{{ concerts }}">Concerts et œuvres</a>, créez ou modifiez le concert et cochez les œuvres de son programme. Les musiciens les voient à ce moment-là. Les œuvres sans concert sont affichées en haut de cette page.
277. Bien nommer les fichiers
278. Nom du fichier
279. Titre lu
280. Pupitre
281. Marche slave - Clarinette 1.pdf
282. Marche slave
283. Clarinettes
284. Marche slave - Bariton BC clé Fa.pdf
285. Basses/Euphoniums
286. Marche slave - Flûte + Hautbois.pdf
287. Flûtes et Hautbois
288. Marche slave - Conducteur.pdf
289. Conducteur
290. Le titre est tout ce qui précède l’instrument. Le nom du fichier est montré tel quel aux musiciens : gardez-y les précisions utiles (Sib, Ut, BC, TC, clé de Fa, « au choix »…).
291. Les abréviations courantes et les noms anglais sont reconnus (« cl. », « sax alto », « horn »…). Si l’instrument n’est pas reconnu, le pupitre reste à choisir avant de valider. L’administrateur peut ajouter des instruments et des pupitres. Une partition sans pupitre revient toujours dans « À valider ». Si vous corrigez un titre, il est retenu pour les prochains envois du même morceau.
292. Tous les noms d’instruments reconnus
293. Noms reconnus
294. Valider plusieurs lignes d’un coup
295. Cochez les lignes, ou le titre du groupe pour toutes les prendre. Une barre apparaît : le titre ou le pupitre choisi s’applique à toutes les lignes cochées. Utilisez ensuite le bouton de validation des lignes cochées. Ce que vous ne validez pas reste dans « À valider ».
296. Beaucoup de fichiers à la fois
297. L’administrateur peut déposer les PDF avec FileZilla dans le dossier <code>private/partitions/</code>. Dans « À valider », cliquez ensuite sur « Chercher des PDF déposés dans le dossier » pour les ajouter.
298. Rejouer une œuvre à un autre concert
299. N’envoyez pas les PDF une deuxième fois. Dans <a href="{{ concerts }}">Concerts et œuvres</a>, cochez l’œuvre dans le programme du nouveau concert : toutes ses partitions suivent.
300. Activer ou désactiver un concert
301. Les musiciens voient seulement le programme des concerts activés. Après un concert, décochez « Activé » : il disparaît de leur liste, mais rien n’est supprimé. Vous le voyez toujours. Une œuvre jouée aussi à un autre concert activé reste visible.
302. Un concert sans date est permanent : il n’est jamais rangé dans les concerts passés (les cérémonies, par exemple).
303. Corriger ou supprimer
304. <strong>Une partition :</strong> liens « Modifier » et « Supprimer » dans <a href="{{ partitions }}">Partitions</a>. Pour en traiter plusieurs, cochez-les puis « Modifier la sélection » (titre, pupitres) ou « Supprimer la sélection ». Le PDF est effacé aussi, définitivement. Une œuvre qui perd sa dernière partition est supprimée, donc retirée des programmes.
305. <strong>Une œuvre :</strong> dans le tableau en bas de <a href="{{ concerts }}">Concerts et œuvres</a>, « Modifier ». La supprimer efface aussi toutes ses partitions et leurs PDF, définitivement.
306. <strong>Un concert :</strong> dans <a href="{{ concerts }}">Concerts et œuvres</a>. Au moment de le supprimer, vous choisissez de garder son programme ou de supprimer aussi les œuvres et leurs PDF. Une œuvre jouée à un autre concert est toujours gardée.
307. Un problème ? Écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>.

### Note RGPD de la page de connexion : `web/modules/custom/partotheque/src/Hook/LoginHooks.php` (L23-L32)

308. Accès réservé aux musiciens{% if orchestre %} de l’orchestre {{ orchestre }}{% endif %}. Pour obtenir un compte ou de l’aide : <a href="mailto:{{ contact }}">{{ contact }}</a>.
309. Vos données personnelles
310. {{ orchestre ? 'L’orchestre ' ~ orchestre : 'L’association' }} enregistre votre prénom, votre nom, votre pupitre si vous l’indiquez, votre identifiant, votre adresse email, votre mot de passe (sous forme hachée, donc illisible) ainsi que les dates de votre dernière connexion et de votre dernière visite. Ces données servent uniquement à donner aux adhérents l’accès aux partitions et à repérer les comptes inutilisés.
311. Le site compte combien de fois chaque partition est téléchargée, sans enregistrer par qui. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige. Le seul cookie utilisé sert à rester connecté.
312. Votre compte est conservé pendant votre adhésion, puis bloqué et supprimé. Pour consulter, corriger ou faire supprimer vos données, écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>. Vous pouvez aussi adresser une réclamation à la CNIL.

## 3. Configuration (`config/sync`)

### `config/sync/block.block.partotheque_compte.yml`

313. L17 : Compte

### `config/sync/block.block.partotheque_menu.yml`

314. L19 : Gestion

### `config/sync/field.field.media.partition.field_oeuvre.yml`

315. L13 : Œuvre

### `config/sync/field.field.media.partition.field_pupitres.yml`

316. L13 : Pupitres
317. L14 : Laisser vide pour les déduire du nom de fichier.

### `config/sync/field.field.node.oeuvre.field_concerts.yml`

318. L13 : Concerts

### `config/sync/field.field.node.oeuvre.field_noms_fichiers.yml`

319. L12 : Titres reconnus dans les noms de fichiers
320. L13 : Rempli automatiquement à l’envoi : un fichier portant l’un de ces titres est rattaché à cette œuvre.

### `config/sync/field.field.taxonomy_term.concert.field_actif.yml`

321. L12 : Activé
322. L13 : Les musiciens voient le programme de ce concert.

### `config/sync/field.field.taxonomy_term.concert.field_date.yml`

323. L14 : Date

### `config/sync/field.field.user.user.field_prenom.yml`

324. L13 : Prénom

### `config/sync/field.field.user.user.field_pupitre.yml`

325. L14 : Pupitre
326. L15 : La liste des partitions s’ouvre directement sur ce pupitre. Vous pourrez toujours voir les autres.

### `config/sync/media.type.partition.yml`

327. L6 : Partition

### `config/sync/node.type.oeuvre.yml`

328. L5 : Œuvre

### `config/sync/system.site.yml`

329. L5 : Partothèque

### `config/sync/taxonomy.vocabulary.concert.yml`

330. L5 : Concert

### `config/sync/views.view.musiciens.yml`

331. L12 : Musiciens
332. L25 : Musiciens
333. L33 : Prénom
334. L55 : Identifiant
335. L65 : Pupitre
336. L85 : Rôle
337. L96 : Accès
338. L110 : Dernière connexion
339. L129 : Modifier

### `config/sync/views.view.partitions.yml`

340. L17 : Partitions
341. L30 : Partitions
342. L40 : Titre
343. L51 : Pupitre
344. L66 : Fichier
345. L76 : Téléchargements
346. L86 : Modifier
347. L154 : Concert
348. L175 : Pupitre
349. L206 : Œuvre

### `config/sync/user.role.*.yml`

350. label : Musicien
351. label : Archiviste
352. label : Administrateur

### `config/sync/user.mail.yml (password_reset, register_admin_created)`

353. subject : Votre mot de passe – [site:name]
354. body : Bonjour,
355. body : Voici un lien pour choisir un nouveau mot de passe sur [site:name]. Il est valable 7 jours et utilisable une seule fois :
356. body : Votre identifiant : [user:name]
357. body : Si vous n’avez rien demandé, ignorez cet email : votre mot de passe actuel reste valable.
358. body : Une question ? Écrivez à [partotheque:contact].
359. subject : Votre accès – [site:name]
360. body : Un compte a été créé pour vous sur [site:name].
361. body : Choisissez votre mot de passe avec ce lien, valable 7 jours et utilisable une seule fois :
362. body : Ensuite, connectez-vous ici : [site:login-url]
