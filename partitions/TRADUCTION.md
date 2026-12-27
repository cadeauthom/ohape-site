# Partothèque : textes en français écrits dans le code

Liste des phrases affichées par la partothèque qui sont écrites en dur en français (module `ohape_partitions`,
thème `ohape`, configuration `config/sync`), pour préparer une traduction. Chemins relatifs à `partitions/`,
`L` = numéro de ligne au moment de l’extraction (27/12/2026, à revérifier si le code a changé).

Hors liste : les textes du cœur de Drupal (déjà traduits par le paquet de langue), les commentaires du code,
les messages des scripts de test et les noms de pupitres de `pupitres.yml` (déjà modifiables via `nom:`).

Pour traduire un jour : entourer ces textes de `t()` / `{% trans %}` / `Drupal.t()`, garder le français comme
langue source ou passer le code en anglais, et fournir un fichier `.po` par langue.

## 1. Interface (module et thème)

### `web/modules/custom/ohape_partitions/ohape_partitions.info.yml`

1. L3 : Titres, pupitres, envoi et gestion des partitions.

### `web/modules/custom/ohape_partitions/ohape_partitions.install`

2. L16 : Nombre de téléchargements par partition, sans personne ni date.
3. L33 : Nombre de téléchargements par partition, sans personne ni date.

### `web/modules/custom/ohape_partitions/ohape_partitions.links.action.yml`

4. L2 : Ajouter une œuvre
5. L8 : Ajouter un concert
6. L13 : Ajouter un musicien
7. L21 : Envoyer les liens de connexion

### `web/modules/custom/ohape_partitions/ohape_partitions.links.menu.yml`

8. L3 : Partitions
9. L8 : Concerts et œuvres
10. L13 : Envoyer des PDF
11. L18 : À valider
12. L23 : Musiciens
13. L28 : Instruments
14. L33 : Aide

### `web/modules/custom/ohape_partitions/ohape_partitions.routing.yml`

15. L5 : Envoyer des partitions
16. L12 : Partitions à valider
17. L19 : PDF du dossier absents de la partothèque
18. L41 : Modifier des partitions
19. L48 : Supprimer des partitions
20. L62 : Envoyer les liens de connexion
21. L69 : Instruments et pupitres
22. L76 : Aide de l’archiviste
23. L83 : Concerts et œuvres

### `web/modules/custom/ohape_partitions/js/envoi.js`

24. L33 : session expirée, reconnectez-vous
25. L37 : erreur du serveur (${response.status})
26. L47 : ${list.length} fichiers choisis : ${max} au maximum par envoi. Rien n’a été envoyé.
27. L64 : ${done} sur ${total} fichiers traités…
28. L71 : ce n’est pas un PDF
29. L77 : déjà dans la partothèque, non ajouté
30. L87 : ${ok} ${ok > 1 ? 'fichiers envoyés' : 'fichier envoyé'}${failed ?
31. L87 : ajoutés
32. L87 : ajouté

### `web/modules/custom/ohape_partitions/js/programme.js`

33. L12 : Chercher une œuvre
34. L13 : Chercher une œuvre

### `web/modules/custom/ohape_partitions/js/valider.js`

35. L25 : ${n} cochée${n > 1 ? 's' : ''}
36. L25 : Aucune cochée
37. L43 : Ne pas changer

### `web/modules/custom/ohape_partitions/js/zip.js`

38. L16 : Tout cocher
39. L26 : Télécharger la sélection (${chosen})
40. L26 : Tout télécharger (${boxes.length})
41. L32 : ${max} partitions au maximum : choisissez un concert ou un pupitre.

### `web/modules/custom/ohape_partitions/src/Brouillons.php`

42. L97 : nom illisible, à renommer sans accents
43. L98 : envoi en cours, réessayez dans un instant
44. L99 : ce n’est pas un PDF
45. L100 : déjà dans la partothèque

### `web/modules/custom/ohape_partitions/src/ComptesBatch.php`

46. L16 : Création des comptes
47. L24 : Envoi des emails
48. L57 : comptes créés.
49. L57 : 1 compte créé.
50. L60 : emails envoyés.
51. L60 : 1 email envoyé.
52. L60 : Le lien est valable 7 jours.
53. L63 : Compte déjà existant, non recréé :
54. L66 : Email non envoyé :
55. L69 : L’opération s’est arrêtée en route. Vérifiez la liste avant de recommencer.

### `web/modules/custom/ohape_partitions/src/Concerts.php`

56. L86 : Pas encore visible par les musiciens :
57. L87 : ">ajoutez-le au programme d’un concert activé</a>.

### `web/modules/custom/ohape_partitions/src/ConcertsBatch.php`

58. L19 : Suppression du concert
59. L65 : La suppression s’est arrêtée en route. Recommencez pour la terminer.
60. L70 : Concert «
61. L70 : » supprimé
62. L71 : $n œuvres
63. L71 : 1 œuvre

### `web/modules/custom/ohape_partitions/src/MotDePasse.php`

64. L17 : Au moins
65. L17 : caractères, avec une minuscule, une majuscule et un chiffre, sans votre prénom, votre nom, votre identifiant ni « ohape ». Évitez un mot de passe déjà utilisé ailleurs.
66. L29 : Le mot de passe doit contenir au moins
67. L29 : caractères.
68. L32 : Le mot de passe doit contenir au moins une minuscule, une majuscule et un chiffre.
69. L35 : Le mot de passe répète trop les mêmes caractères.
70. L42 : Le mot de passe ne doit contenir ni votre prénom, ni votre nom, ni votre identifiant.
71. L47 : Ce mot de passe est trop facile à deviner («

### `web/modules/custom/ohape_partitions/src/PupitresFichier.php`

72. L46 : le fichier est vide ou mal écrit.
73. L52 : « $cle » : il manque « nom: » et « ajouts: » en dessous (avec deux espaces devant).
74. L56 : « $cle » : « ajouts » doit être une liste entre crochets, par ex. [tambour, tambourin].
75. L87 : La clé « $cle » doit être en minuscules sans accent (lettres, chiffres, _), commencer par une lettre.
76. L91 : Le pupitre « $cle » n’a pas de nom (ligne « nom: »).
77. L94 : Le nom « $nom » est donné à deux pupitres ({$noms[$simple]} et $cle).
78. L100 : Le pupitre « $base » est reconnu d’office : il doit rester dans la liste, avec cette clé exacte.
79. L104 : doivent être les deux derniers pupitres.
80. L111 : $cle : « $mot » est trop court pour être reconnu.
81. L115 : $cle : « $mot » est écrit deux fois ({$mots[$simple]} et $cle).
82. L121 : $cle : « $mot » est déjà reconnu dans
83. L138 : Pupitres inchangés : importer la configuration (champ « Clé » manquant), puis vider les caches.
84. L145 : Liste des pupitres illisible, pupitres inchangés :
85. L149 : La liste des pupitres contient des erreurs, pupitres inchangés :
86. L192 : Le pupitre « $nom » n’est plus dans la liste des pupitres mais il est gardé : $partitions partition(s), $musiciens musicien(s). Les reclasser, puis vider les caches.

### `web/modules/custom/ohape_partitions/src/Form/DossierForm.php`

87. L36 : <p>Tous les PDF du dossier sont dans la partothèque.</p>
88. L38 : <p>Ces PDF sont dans le dossier du serveur, par exemple déposés avec FileZilla, mais pas dans la partothèque : personne ne les voit. Ajoutez-les pour les retrouver dans « À valider ».</p>
89. L39 : premiers sur
90. L39 : sont affichés.</p>
91. L47 : Ne peut pas être ajouté :
92. L47 : Peut être ajouté
93. L53 : Fichier
94. L53 : État
95. L59 : Ajouter à « À valider »
96. L61 : Supprimer les fichiers cochés
97. L62 : return confirm('Supprimer définitivement les fichiers cochés ?')
98. L70 : Cochez au moins un fichier.
99. L96 : supprimé
100. L96 : ajouté
101. L99 : $refuses fichiers n’ont pas été ajoutés
102. L99 : 1 fichier n’a pas été ajouté
103. L99 : : voir la colonne État.

### `web/modules/custom/ohape_partitions/src/Form/ImportComptesForm.php`

104. L44 : Ou coller la liste ici
105. L48 : Si un fichier est choisi, c’est lui qui est lu.
106. L52 : Vérifier la liste
107. L57 : <p>Corrigez si besoin, puis créez les comptes. Les lignes décochées sont ignorées.</p>
108. L60 : Créer
109. L60 : Prénom
110. L60 : Identifiant
111. L66 : Créer
112. L71 : Prénom
113. L71 : Identifiant
114. L74 : $label de $who
115. L85 : Envoyer à chacun l’email avec le lien pour choisir son mot de passe
116. L86 : Le lien est valable 7 jours. Décoché, vous pourrez l’envoyer plus tard depuis la page Musiciens.
117. L91 : Créer les comptes
118. L94 : Revenir à la liste
119. L150 : Ce fichier est vide, trop lourd (1 Mo au maximum) ou n’a pas été reçu.
120. L155 : C’est un classeur, pas un CSV. Dans le tableur, faites « Enregistrer sous » et choisissez CSV, ou copiez-collez les trois colonnes ci-dessous.
121. L161 : Choisissez un fichier ou collez une liste.
122. L166 : Aucune personne trouvée dans cette liste.
123. L169 : personnes au maximum à la fois.
124. L189 : A déjà un compte
125. L190 : Email déjà dans la liste
126. L192 : Email à corriger
127. L212 : Aucun compte à créer.
128. L222 : prénom manquant.
129. L228 : cette adresse est déjà utilisée par un autre compte ou une autre ligne.
130. L234 : l’identifiant ne peut contenir que des lettres, des chiffres, des points et des tirets.
131. L237 : l’identifiant «
132. L237 : » est déjà pris.

### `web/modules/custom/ohape_partitions/src/Form/InstrumentsForm.php`

133. L34 : <p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>
134. L35 : <p>Cette liste est fixée par le fichier des pupitres (<code>pupitres.yml</code>) : pour ajouter un pupitre ou un instrument,
135. L36 : demandez à l’administrateur du site. Les changements sont appliqués à la mise en ligne suivante.</p>
136. L40 : Pupitre
137. L40 : Clé
138. L40 : Reconnus d’office
139. L40 : Partitions
140. L41 : Aucun pupitre : videz les caches pour appliquer pupitres.yml.

### `web/modules/custom/ohape_partitions/src/Form/ModifierForm.php`

141. L47 : Titre
142. L63 : Pupitres
143. L65 : Remplace les pupitres actuels. Rien de coché : les pupitres ne changent pas.
144. L69 : Enregistrer
145. L77 : Écrivez le nouveau titre.
146. L80 : Choisissez un titre ou un pupitre.
147. L99 : $n partitions modifiées.
148. L99 : $n partition modifiée.

### `web/modules/custom/ohape_partitions/src/Form/RelanceForm.php`

149. L32 : <p>Tous les comptes actifs se sont déjà connectés.</p>
150. L36 : Comptes jamais connectés
151. L40 : Chacun reçoit un email avec un nouveau lien, valable 7 jours, pour choisir son mot de passe.
152. L44 : Envoyer les emails

### `web/modules/custom/ohape_partitions/src/Form/SelectionTrait.php`

153. L32 : <p>Aucune partition choisie : cochez-en dans la liste (
154. L32 : au maximum).</p>

### `web/modules/custom/ohape_partitions/src/Form/SupprimerForm.php`

155. L33 : Supprimer ces $n partitions ?
156. L33 : Supprimer cette partition ?
157. L37 : Les fichiers PDF seront effacés. Cette action est définitive.
158. L41 : Supprimer
159. L45 : Annuler
160. L78 : $n partitions supprimées.
161. L78 : $n partition supprimée.
162. L79 : Œuvres supprimées :
163. L79 : Œuvre supprimée :

### `web/modules/custom/ohape_partitions/src/Form/ValiderForm.php`

164. L49 : Chercher des PDF déposés dans le dossier
165. L60 : <p>Rien à valider pour le moment.</p><p><a class="button" href="{{ url }}">Envoyer des PDF</a></p>
166. L105 : Enregistrer sans valider
167. L106 : Valider la sélection
168. L108 : Supprimer la sélection
169. L109 : Supprimer définitivement les fichiers cochés ?
170. L118 : premières partitions sur
171. L118 : sont affichées. Les suivantes apparaîtront au fur et à mesure.</p>
172. L126 : Fichier
173. L126 : Titre
174. L126 : Pupitre
175. L174 : <div class="description">Déjà publiée, sans pupitre</div>
176. L177 : Titre
177. L183 : Pupitre
178. L184 : Valider
179. L195 : Cochez au moins une ligne.
180. L206 : Choisissez le pupitre.
181. L246 : Il en reste $left à valider.
182. L248 : 1 partition validée.
183. L248 : @count partitions validées.
184. L249 : 1 fichier supprimé.
185. L249 : @count fichiers supprimés.
186. L250 : Modifications enregistrées.

### `web/modules/custom/ohape_partitions/src/Plugin/Block/CompteBlock.php`

187. L28 : Compte
188. L29 : Se déconnecter

### `web/modules/custom/ohape_partitions/src/Controller/ConcertsController.php`

189. L93 : Choisir les concerts de {{ o.titre }}
190. L103 : Activé
191. L103 : Désactivé, invisible pour les musiciens
192. L103 : Modifier {{ c.nom }}
193. L119 : Modifier {{ o.titre }}

### `web/modules/custom/ohape_partitions/src/Controller/EnvoiController.php`

194. L90 : fichier non reçu, peut-être trop lourd
195. L96 : ce n’est pas un PDF

### `web/modules/custom/ohape_partitions/src/Controller/ZipController.php`

196. L48 : La page a expiré : rechargez-la puis recommencez.
197. L54 : Un zip contient au maximum
198. L54 : partitions. Choisissez un concert ou un pupitre.
199. L65 : Sans titre
200. L68 : Le fichier de «
201. L68 : » est introuvable. Prévenez l’archiviste.
202. L78 : Aucune partition à télécharger.
203. L81 : Cette sélection est trop lourde (300 Mo au maximum). Choisissez un concert ou un pupitre.
204. L99 : Le zip n’a pas pu être créé. Réessayez avec moins de partitions.

### `web/modules/custom/ohape_partitions/src/Hook/ConcertHooks.php`

205. L44 : Modifier le concert
206. L44 : Ajouter un concert
207. L48 : Laissez vide pour un programme permanent, comme les cérémonies.
208. L51 : Programme
209. L55 : Cochez les œuvres jouées. Une œuvre peut être au programme de plusieurs concerts.
210. L55 : Aucune œuvre pour le moment : elles apparaissent ici après validation des partitions.
211. L84 : (aussi au programme de :
212. L91 : Supprimer le concert «
213. L92 : <p>Cette action est définitive. Pour seulement cacher le concert aux musiciens, désactivez-le.</p>
214. L96 : Que faire du programme ?
215. L98 : Garder les œuvres et leurs partitions
216. L99 : Supprimer aussi le programme :
217. L99 : œuvres
218. L99 : 1 œuvre
219. L103 : Les musiciens ne les verront plus, sauf au programme d’un autre concert activé.
220. L106 : <details open><summary>Seront supprimées si vous supprimez le programme</summary><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul></details>
221. L113 : <p>Toujours gardées, car jouées à un autre concert :</p><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul>

### `web/modules/custom/ohape_partitions/src/Hook/FormHooks.php`

222. L27 : Gère tout, y compris les comptes.
223. L28 : Consulte les partitions, les envoie et gère les œuvres et les concerts.
224. L29 : Consulte et télécharge les partitions.
225. L45 : Enregistrer
226. L73 : Titre
227. L76 : Change l’œuvre de cette partition seulement. Pour renommer l’œuvre, passez par la page Concerts et œuvres.
228. L95 : Écrivez le nouveau titre.
229. L128 : Identifiant
230. L129 : Laissez vide pour utiliser le prénom : « marie ». S’il est déjà pris, ce sera « mariem », puis « mariema », puis « mariemartin ».
231. L139 : Envoyer un email avec un lien pour choisir son mot de passe
232. L142 : Créer le compte
233. L157 : Indiquez un prénom ou un identifiant.
234. L208 : Identifiant
235. L223 : Envoyer un email pour changer le mot de passe
236. L255 : Email envoyé à
237. L258 : L’email n’a pas pu être envoyé.
238. L271 : Rôle

### `web/modules/custom/ohape_partitions/src/Hook/IdentiteHooks.php`

239. L40 : Partothèque
240. L40 : Identité de l’orchestre (settings.local.php).
241. L42 : Adresse à écrire aux musiciens.
242. L43 : Nom court de l’orchestre.

### `web/modules/custom/ohape_partitions/src/Hook/LoginHooks.php`

243. L17 : Identifiant
244. L28 : L’orchestre
245. L28 : L’association

### `web/modules/custom/ohape_partitions/src/Hook/MenageHooks.php`

246. L61 : L’œuvre « $titre » n’a plus de partition : elle a été supprimée.
247. L83 : Supprimer la partition «
248. L86 : <p>Le fichier PDF sera effacé. Cette action est définitive.</p>{% if titres %}<p><strong>Cette œuvre n’aura plus de partition et sera supprimée aussi :</strong> {{ titres|join(", ") }}.</p>{% endif %}
249. L115 : Supprimer l’œuvre «
250. L118 : <p>{% if n %}<strong>{{ n > 1 ? n ~ " partitions (PDF) seront supprimées" : "1 partition (PDF) sera supprimée" }} avec elle.</strong> {% endif %}Cette action est définitive.</p>{% if concerts %}<p>Elle est au programme de : {{ concerts|join(", ") }}. Pour la retirer d’un concert sans la supprimer, décochez-la dans son programme.</p>{% endif %}
251. L137 : Bloquer le compte : plus d’accès, compte conservé
252. L140 : Supprimer le compte et ses données personnelles (les partitions ajoutées restent)

### `web/modules/custom/ohape_partitions/src/Hook/ViewHooks.php`

253. L44 : Partition
254. L48 : Téléchargements
255. L49 : Nombre de fois où le PDF a été téléchargé.
256. L139 : {{ modifier }} <a class="supprimer" href="{{ url }}" aria-label="Supprimer {{ nom }}">Supprimer</a>
257. L183 : {% if compte %}<p class="description"><a href="{{ compte }}">Indiquez votre pupitre</a> dans votre compte pour voir directement vos partitions.</p>{% endif %}{% if ids %}<form id="zip" class="zip" method="post" action="{{ url }}" data-max="{{ max }}"><input type="hidden" name="tout" value="{{ ids }}"><input type="hidden" name="jeton" value="{{ jeton }}"><input type="submit" class="button--secondary" value="Télécharger (zip)">{% if modifier or supprimer %}<input type="hidden" name="destination" value="{{ retour }}">{% endif %}{% if modifier %}<input type="submit" class="button--secondary" value="Modifier la sélection" formaction="{{ modifier }}" formmethod="get" data-selection>{% endif %}{% if supprimer %}<input type="submit" class="button--danger" value="Supprimer la sélection" formaction="{{ supprimer }}" formmethod="get" data-selection>{% endif %}<span data-zip-note role="status"></span></form>{% endif %}
258. L207 : Tous les concerts
259. L225 : Titre
260. L226 : Tous les titres
261. L233 : Tous les pupitres

### `web/themes/custom/ohape/ohape.info.yml`

262. L1 : Partothèque
263. L3 : Thème sobre de la partothèque, clair et sombre.

### `web/themes/custom/ohape/js/theme.js`

264. L23 : Thème : ${MODES[mode]}

### `web/themes/custom/ohape/templates/page.html.twig`

265. L7 : Partothèque

## 2. Textes longs

### Aide de l’archiviste : `web/modules/custom/ohape_partitions/src/Controller/AideController.php` (L27-L85)

266. Ajouter des partitions
267. Nommez les PDF avec le <strong>titre</strong>, un tiret, puis l’<strong>instrument</strong>.
268. Allez dans <a href="{{ envoi }}">Envoyer des PDF</a> et choisissez les fichiers, {{ max }} au maximum. Un ou deux morceaux à la fois, c’est l’idéal.
269. Dans <a href="{{ valider }}">À valider</a>, vérifiez le titre et le pupitre proposés, puis validez.
270. Dans <a href="{{ concerts }}">Concerts et œuvres</a>, créez ou modifiez le concert et cochez les œuvres de son programme. Les musiciens les voient à ce moment-là. Les œuvres sans concert sont affichées en haut de cette page.
271. Bien nommer les fichiers
272. Nom du fichier
273. Titre lu
274. Pupitre
275. Marche slave - Clarinette 1.pdf
276. Marche slave
277. Clarinettes
278. Marche slave - Bariton BC clé Fa.pdf
279. Basses/Euphoniums
280. Marche slave - Flûte + Hautbois.pdf
281. Flûtes et Hautbois
282. Marche slave - Conducteur.pdf
283. Conducteur
284. Le titre est tout ce qui précède l’instrument. Le nom du fichier est montré tel quel aux musiciens : gardez-y les précisions utiles (Sib, Ut, BC, TC, clé de Fa, « au choix »…).
285. Les abréviations courantes et les noms anglais sont reconnus (« cl. », « sax alto », « horn »…). Si l’instrument n’est pas reconnu, le pupitre reste à choisir avant de valider. L’administrateur peut ajouter des instruments et des pupitres. Une partition sans pupitre revient toujours dans « À valider ». Si vous corrigez un titre, il est retenu pour les prochains envois du même morceau.
286. Tous les noms d’instruments reconnus
287. Noms reconnus
288. Valider plusieurs lignes d’un coup
289. Cochez les lignes, ou le titre du groupe pour toutes les prendre. Une barre apparaît : le titre ou le pupitre choisi s’applique à toutes les lignes cochées. Utilisez ensuite le bouton de validation des lignes cochées. Ce que vous ne validez pas reste dans « À valider ».
290. Beaucoup de fichiers à la fois
291. L’administrateur peut déposer les PDF avec FileZilla dans le dossier <code>private/partitions/</code>. Dans « À valider », cliquez ensuite sur « Chercher des PDF déposés dans le dossier » pour les ajouter.
292. Rejouer une œuvre à un autre concert
293. N’envoyez pas les PDF une deuxième fois. Dans <a href="{{ concerts }}">Concerts et œuvres</a>, cochez l’œuvre dans le programme du nouveau concert : toutes ses partitions suivent.
294. Activer ou désactiver un concert
295. Les musiciens voient seulement le programme des concerts activés. Après un concert, décochez « Activé » : il disparaît de leur liste, mais rien n’est supprimé. Vous le voyez toujours. Une œuvre jouée aussi à un autre concert activé reste visible.
296. Un concert sans date est permanent : il n’est jamais rangé dans les concerts passés (les cérémonies, par exemple).
297. Corriger ou supprimer
298. <strong>Une partition :</strong> liens « Modifier » et « Supprimer » dans <a href="{{ partitions }}">Partitions</a>. Pour en traiter plusieurs, cochez-les puis « Modifier la sélection » (titre, pupitres) ou « Supprimer la sélection ». Le PDF est effacé aussi, définitivement. Une œuvre qui perd sa dernière partition est supprimée, donc retirée des programmes.
299. <strong>Une œuvre :</strong> dans le tableau en bas de <a href="{{ concerts }}">Concerts et œuvres</a>, « Modifier ». La supprimer efface aussi toutes ses partitions et leurs PDF, définitivement.
300. <strong>Un concert :</strong> dans <a href="{{ concerts }}">Concerts et œuvres</a>. Au moment de le supprimer, vous choisissez de garder son programme ou de supprimer aussi les œuvres et leurs PDF. Une œuvre jouée à un autre concert est toujours gardée.
301. Un problème ? Écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>.

### Note RGPD de la page de connexion : `web/modules/custom/ohape_partitions/src/Hook/LoginHooks.php` (L23-L32)

302. Accès réservé aux musiciens{% if orchestre %} de l’orchestre {{ orchestre }}{% endif %}. Pour obtenir un compte ou de l’aide : <a href="mailto:{{ contact }}">{{ contact }}</a>.
303. Vos données personnelles
304. {{ orchestre ? 'L’orchestre ' ~ orchestre : 'L’association' }} enregistre votre prénom, votre nom, votre pupitre si vous l’indiquez, votre identifiant, votre adresse email, votre mot de passe (sous forme hachée, donc illisible) ainsi que les dates de votre dernière connexion et de votre dernière visite. Ces données servent uniquement à donner aux adhérents l’accès aux partitions et à repérer les comptes inutilisés.
305. Le site compte combien de fois chaque partition est téléchargée, sans enregistrer par qui. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige. Le seul cookie utilisé sert à rester connecté.
306. Votre compte est conservé pendant votre adhésion, puis bloqué et supprimé. Pour consulter, corriger ou faire supprimer vos données, écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>. Vous pouvez aussi adresser une réclamation à la CNIL.

## 3. Configuration (`config/sync`)

### `config/sync/block.block.ohape_compte.yml`

307. L17 : Compte

### `config/sync/block.block.ohape_menu.yml`

308. L19 : Gestion

### `config/sync/field.field.media.partition.field_oeuvre.yml`

309. L13 : Œuvre

### `config/sync/field.field.media.partition.field_pupitres.yml`

310. L13 : Pupitres
311. L14 : Laisser vide pour les déduire du nom de fichier.

### `config/sync/field.field.media.partition.field_titre_propose.yml`

312. L12 : Titre proposé (à valider)

### `config/sync/field.field.node.oeuvre.field_concerts.yml`

313. L13 : Concerts

### `config/sync/field.field.node.oeuvre.field_noms_fichiers.yml`

314. L12 : Titres reconnus dans les noms de fichiers
315. L13 : Rempli automatiquement à l’envoi : un fichier portant l’un de ces titres est rattaché à cette œuvre.

### `config/sync/field.field.taxonomy_term.concert.field_actif.yml`

316. L12 : Activé
317. L13 : Les musiciens voient le programme de ce concert.

### `config/sync/field.field.taxonomy_term.concert.field_date.yml`

318. L14 : Date

### `config/sync/field.field.taxonomy_term.pupitre.field_cle.yml`

319. L12 : Clé (pupitres.yml)

### `config/sync/field.field.taxonomy_term.pupitre.field_instruments.yml`

320. L12 : Instruments ajoutés

### `config/sync/field.field.user.user.field_prenom.yml`

321. L13 : Prénom

### `config/sync/field.field.user.user.field_pupitre.yml`

322. L14 : Pupitre
323. L15 : La liste des partitions s’ouvre directement sur ce pupitre. Vous pourrez toujours voir les autres.

### `config/sync/media.type.partition.yml`

324. L6 : Partition

### `config/sync/node.type.oeuvre.yml`

325. L5 : Œuvre

### `config/sync/system.site.yml`

326. L5 : Partothèque

### `config/sync/taxonomy.vocabulary.concert.yml`

327. L5 : Concert

### `config/sync/taxonomy.vocabulary.pupitre.yml`

328. L5 : Pupitre

### `config/sync/views.view.musiciens.yml`

329. L12 : Musiciens
330. L25 : Musiciens
331. L33 : Prénom
332. L55 : Identifiant
333. L65 : Pupitre
334. L85 : Rôle
335. L96 : Accès
336. L110 : Dernière connexion
337. L129 : Modifier

### `config/sync/views.view.partitions.yml`

338. L17 : Partitions
339. L30 : Partitions
340. L40 : Titre
341. L51 : Pupitre
342. L66 : Fichier
343. L76 : Téléchargements
344. L86 : Modifier
345. L154 : Concert
346. L175 : Pupitre
347. L206 : Œuvre

### `config/sync/user.role.*.yml`

348. label : Musicien
349. label : Archiviste
350. label : Administrateur

### `config/sync/user.mail.yml (password_reset, register_admin_created)`

351. subject : Votre mot de passe – [site:name]
352. body : Bonjour,
353. body : Voici un lien pour choisir un nouveau mot de passe sur [site:name]. Il est valable 7 jours et utilisable une seule fois :
354. body : Votre identifiant : [user:name]
355. body : Si vous n’avez rien demandé, ignorez cet email : votre mot de passe actuel reste valable.
356. body : Une question ? Écrivez à [partotheque:contact].
357. subject : Votre accès – [site:name]
358. body : Un compte a été créé pour vous sur [site:name].
359. body : Choisissez votre mot de passe avec ce lien, valable 7 jours et utilisable une seule fois :
360. body : Ensuite, connectez-vous ici : [site:login-url]

## 4. Noms d’instruments reconnus dans les noms de fichiers

`web/modules/custom/ohape_partitions/src/PupitreGuesser.php` : à compléter (pas à remplacer) pour une autre langue,
par les `ajouts:` de `pupitres.yml`. Les noms anglais courants sont déjà reconnus.

361. L25 : flûte, flûte alto, flûte basse, flute, alto flute, bass flute, flute bass, flut, fl, piccolo, picc
362. L28 : clarinette, clarinette alto, clarinette basse, clarinette contrebasse, clarinet, bass clarinet, clarinet bass, alto clarinet, clar, cl, cor de basset
363. L29 : saxophone, sax, sax soprano, sax alto, sax ténor, sax baryton, sax basse, sax bass, alto sax, tenor sax, baritone sax
364. L32 : trombone, trombone alto, trombone ténor, trombone basse, bass trombone, tb, tbn
365. L33 : tuba, basse, contrebasse, basse électrique, guitare basse, bass guitar, cb, bass, string bass, euphonium, euph, saxhorn, saxhorn basse, baryton, bariton, baritone, sousaphone
366. L37 : harpe, harp, célesta, violoncelle, cello, guitare, chœur, choeur, chorale, chorus, chor, choir, voix, orgue, parties additionnelles, parties supplémentaires, additional parts, extra parts
