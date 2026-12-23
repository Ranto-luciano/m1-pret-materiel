# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003113 |
| **Nom et prénom** | Harinambinina Ranto |
| **Date** | 23-12-2026 |
| **Durée réelle** | 3h |
| **Dépôt public** | https://github.com/Ranto-luciano/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | séance 2 : terminé |
| **Système et version de PHP** | Ubuntu 22.04, PHP 8.3.37 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☒ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☒ | ☐ | ☐ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 20:00 | 1 | Complété les trous de `schema.sql`, `inc/db.php` et `init.php`. Lancé `php init.php` : 4 équipements créés. Vérifié que `data/pret.sqlite` n'apparaît pas dans `git status` | Je ne savais pas quel pilote PDO mettre dans le DSN | J'ai lu la doc PDO : pour SQLite c'est `sqlite:/chemin`. J'ai aussi compris que `exec()` exécute plusieurs instructions SQL sans retourner de résultat |
| 20:15 | 1 | Relancé `php init.php` une seconde fois | Je pensais que ça allait planter | En fait ça fonctionne : `DROP TABLE IF EXISTS` efface tout et recrée la base. C'est destructif mais idempotent en apparence |
| 20:25 | 2 | Remplacé le tableau statique de `liste.php` par un tableau alimenté par la base. Ajouté les badges de couleur selon l'état | Je ne savais pas comment passer l'id dans le lien | J'ai utilisé `detail.php?id=<?= (int) $eq['id'] ?>`. Le `(int)` force la valeur en entier |
| 20:40 | 3 | Écrit `formulaire.php` : lecture des équipements disponibles, validation serveur, transaction pour insérer le prêt et passer l'équipement à « Prêté », redirection vers `detail.php` | La transaction et le `header('Location: ...')` étaient nouveaux pour moi | J'ai lu la doc PDO sur `beginTransaction`/`commit`/`rollBack` et la doc PHP sur `header`. Testé avec un prêt valide : tout fonctionne |
| 21:00 | 3 | Tests du formulaire : vide, e-mail invalide, retour avant sortie, prêt valide, F5 après enregistrement, équipement déjà prêté modifié via DevTools | Je ne comprenais pas pourquoi F5 ne recréait pas de prêt | C'est la redirection après POST qui transforme le F5 en GET. Sans redirection, F5 renvoie le formulaire et crée un doublon |
| 21:15 | 4 | Écrit `detail.php` : requête préparée sur l'id, 404 si introuvable, historique des prêts trié par date décroissante, bouton « Emprunter » seulement si disponible | Je ne savais pas comment renvoyer un code 404 | `http_response_code(404)` avant d'afficher le message d'erreur |
| 21:30 | 5 | Créé `inc/header.php` et `inc/footer.php`. Remplacé l'en-tête et le pied de page dans toutes les pages par des `require`. Ajouté `$titre` et `$actif` pour varier le titre et le lien actif | Je ne savais pas comment passer des variables au header | `$titre = $titre ?? 'Prêt de matériel';` pour éviter les warnings, et `$actif === 'liste' ? 'active' : ''` pour surligner le bon lien |
| 21:45 | 6 | Expérience A : recherche concaténée dans `liste.php`, test avec `' OR '1'='1` → 4 lignes retournées. Corrigé avec une requête préparée → 0 ligne | Je ne comprenais pas pourquoi l'injection fonctionnait | La valeur ferme la chaîne SQL et ajoute une condition toujours vraie. Avec une requête préparée, la valeur reste du texte |
| 21:55 | 6 | Expérience B : retiré `e()` dans `detail.php`, enregistré un prêt avec `<script>alert('XSS')</script>`, ouvert la page → alerte JavaScript. Remis `e()` → le texte s'affiche littéralement | Je ne savais pas pourquoi le script s'exécutait | Le navigateur interprète le `<script>` comme du code. `htmlspecialchars` transforme `<` en `&lt;`, donc le navigateur voit du texte |
| 22:10 | 7 | Défi B : recherche complète avec désignation + état combinables. Construit la requête dynamiquement avec `WHERE 1=1` et `$params[]`. Testé les 8 cas (sans filtre, désignation seule, état seul, combinaison, injection, état invalide) | Je ne savais pas comment construire une requête préparée dynamique | Astuce `WHERE 1=1` + `AND ... ?` conditionnels + tableau `$params` passé à `execute()`. Liste blanche pour l'état avec `in_array(..., true)` |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La deuxième fois, le script fonctionne encore et affiche « 4 équipements ». Mais en réalité il efface tout : `schema.sql` commence par `DROP TABLE IF EXISTS`, donc les tables et les prêts créés entre-temps sont supprimés, puis recréés avec les données de départ. C'est destructif, mais le résultat final est toujours le même.
>
> `PDO::ERRMODE_EXCEPTION` fait que PDO lance une exception dès qu'une requête échoue, au lieu de renvoyer `false` sans rien dire. On voit donc l'erreur tout de suite.
>
> Le fichier `.sqlite` n'est pas versionné parce que c'est un fichier binaire généré à partir de `schema.sql`. On versionne la source (le script SQL), pas le résultat.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= ... ?>` est un raccourci de `<?php echo ... ?>`. Les deux font exactement la même chose ; `<?=` est juste plus court dans un template.
>
> `(int)` force la valeur en entier avant de l'afficher dans l'URL. Ça garantit qu'on met bien un nombre dans le lien, et pas une chaîne bizarre.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Avec la redirection (`header('Location: ...')` puis `exit`), après l'enregistrement le navigateur recharge la page en GET. Un F5 ne fait qu'un GET : le prêt n'est pas recréé.
>
> Sans redirection, le dernier envoi est un POST. Un F5 renvoie le formulaire et crée un deuxième prêt (doublon).

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Avant la factorisation, il y avait environ 60 lignes identiques entre les pages (head, navbar, footer, script de thème).
>
> `include` affiche un warning et continue si le fichier manque. `require` arrête tout avec une erreur fatale. Pour un en-tête, un pied de page ou une config, on utilise `require` : l'application ne peut pas fonctionner sans.
>
> Le partage de variables est fragile parce que `header.php` lit `$titre` ou `$actif` sans qu'ils soient déclarés chez lui : ils viennent de la page appelante. Si la page oublie de les définir, PHP affiche un warning ou un titre vide. Le contrat est implicite, pas vérifié.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non. Elles protègent deux choses différentes :
> - La requête préparée protège le SQL (empêche l'injection SQL).
> - L'échappement HTML (`htmlspecialchars`) protège le navigateur (empêche le XSS).
>
> Une valeur comme `<script>alert(1)</script>` s'insère très bien en base avec une requête préparée. Il faut aussi l'échapper à l'affichage. Les deux protections se cumulent, elles ne se remplacent pas.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Alerte rouge avec 4 messages (nom, e-mail, dates). Les champs restent vides | Oui |
| E-mail invalide | Alerte « L'adresse e-mail n'est pas valide. » | Oui |
| Retour antérieur à la sortie | Alerte « La date de retour ne peut pas être avant la date de sortie. » | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Redirection vers `detail.php?id=...`. L'équipement passe à « Prêté » dans `liste.php` | Oui |
| Actualisation (F5) après enregistrement | La page de détail se recharge en GET. Aucun doublon dans `prets` | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Alerte « L'équipement choisi n'est pas disponible. » Rien d'inséré | Oui |

---


## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** :

    $sql = "SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference";
    $equipements = $pdo->query($sql)->fetchAll();

- **Recherche normale** : `projecteur` → 1 résultat (VP-001).
- **Recherche `' OR '1'='1`** : requête obtenue `... LIKE '%' OR '1'='1%' ...`, résultat : **4 lignes** (tous les équipements). Explication : la condition `'1'='1'` est toujours vraie, donc toutes les lignes passent le filtre.
- **Correction appliquée** :

    $stmt = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference");
    $stmt->execute(['%' . $q . '%']);

- **Résultat après correction** : `' OR '1'='1` → **0 résultat** (la valeur est traitée comme du texte).

### Expérience B : faille XSS

- **Ligne de code sans échappement** :

    <strong><?= $p['emprunteur'] ?></strong>

- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : une alerte JavaScript s'affiche à l'ouverture de `detail.php?id=1`.
- **Explication** : le navigateur interprète le `<script>` comme du code et l'exécute. C'est une faille XSS.
- **Correction appliquée et résultat** : `e($p['emprunteur'])` → le texte `<script>alert('XSS')</script>` s'affiche littéralement, aucune alerte.

---

## 5. Journal IA

### Échange n° 1

- **Partie / niveau** : Parties 1 et 2 (niveau 1, guidé) — trous dans `db.php` et `init.php`, comportement de `php init.php` relancé.
- **Essai seul avant le prompt** : ~10 min, relecture de `schema.sql` et de la doc PDO.
- **Prompt envoyé** : « Explique les trous dans `db.php` et `init.php` (DSN, ERRMODE_EXCEPTION, FETCH_ASSOC, exec, fetchColumn), et ce qui se passe si on relance `php init.php`. »
- **Réponse retenue** : explications des 5 éléments PDO + idée que `init.php` est destructif à cause des `DROP TABLE IF EXISTS`.
- **Réponse rejetée ou modifiée** : l'IA proposait un `try/catch` autour de `exec()` ; je l'ai retiré, le cahier des charges ne le demande pas.
- **Vérification effectuée** : `php init.php` lancé deux fois, `git status` confirme que `data/pret.sqlite` est ignoré, relecture de la doc PDO.
- **Apprentissage** : requête préparée et échappement HTML protègent deux couches différentes (SQL et navigateur) et doivent toujours être combinés.

### Échange n° 2

- **Partie / niveau** : Partie 3 (niveau 2, semi-guidé) — formulaire de prêt avec validation et transaction.
- **Essai seul avant le prompt** : ~20 min. J'avais écrit la structure du formulaire et la validation de base, mais je ne savais pas comment faire la transaction ni comment rediriger après POST.
- **Prompt envoyé** : « Explique comment faire une transaction PDO en PHP pour insérer un prêt et mettre à jour l'état d'un équipement, et pourquoi il faut rediriger après un POST réussi. »
- **Réponse retenue** : `beginTransaction()`, `commit()`, `rollBack()` en cas d'erreur. La redirection `header('Location: ...')` suivie de `exit` transforme le F5 en GET et évite les doublons.
- **Réponse rejetée ou modifiée** : l'IA proposait d'utiliser `try/catch` autour de toute la validation ; je l'ai limité à la transaction seulement, le reste est déjà géré par les `if`.
- **Vérification effectuée** : test avec un prêt valide (transaction OK), test avec un équipement déjà prêté (rollback), test F5 après enregistrement (pas de doublon).
- **Apprentissage** : une transaction garantit que deux écritures réussissent ensemble ou échouent ensemble ; la redirection après POST évite qu'un F5 recrée un prêt.

### Échange n° 3

- **Partie / niveau** : Partie 5 (niveau 2, semi-guidé) — factorisation avec `include`.
- **Essai seul avant le prompt** : ~10 min. J'avais créé `header.php` et `footer.php`, mais je ne savais pas comment passer le titre et le lien actif sans dupliquer le fichier.
- **Prompt envoyé** : « Comment passer des variables à un fichier inclus en PHP (`header.php`) pour que le titre et le lien actif varient selon la page, sans dupliquer le header ? »
- **Réponse retenue** : définir `$titre` et `$actif` dans la page avant le `require`, et dans `header.php` utiliser `$titre = $titre ?? 'Prêt de matériel';` pour éviter les warnings. Pour le lien actif : `$actif === 'liste' ? 'active' : ''`.
- **Réponse rejetée ou modifiée** : l'IA proposait de passer les variables via une fonction `afficherHeader($titre, $actif)`. Rejeté : le cahier des charges demande `include`/`require`, pas une fonction.
- **Vérification effectuée** : test sur les 4 pages (`index.php`, `liste.php`, `detail.php`, `formulaire.php`) : le titre change, le lien actif est surligné, aucun warning.
- **Apprentissage** : le partage de variables entre fichiers est implicite et fragile ; `??` évite les warnings mais ne rend pas le contrat explicite.

### Échange n° 4

- **Partie / niveau** : Partie 6 (niveau 2) — expériences injection SQL et XSS.
- **Essai seul avant le prompt** : ~10 min, relecture de la doc PDO sur `prepare`/`execute` et de `htmlspecialchars`.
- **Prompt envoyé** : « Explique pourquoi `' OR '1'='1` fonctionne dans une requête concaténée, et pourquoi une requête préparée l'en empêche. Explique aussi pourquoi `<script>alert(1)</script>` s'exécute sans `htmlspecialchars` et pas avec. »
- **Réponse retenue** : la valeur ferme la chaîne SQL et ajoute une condition toujours vraie ; la requête préparée envoie la valeur séparément donc elle reste du texte. Pour XSS, le navigateur interprète le `<script>` comme du code ; `htmlspecialchars` le transforme en texte inoffensif.
- **Réponse rejetée ou modifiée** : l'IA proposait aussi de tester `'; DROP TABLE equipements; --` ; je ne l'ai pas fait car ça détruirait la base.
- **Vérification effectuée** : test dans le navigateur avec `' OR '1'='1` (4 lignes avant, 0 après), test XSS avec `<script>alert('XSS')</script>` (alerte avant, texte après).
- **Apprentissage** : requête préparée et échappement HTML protègent deux couches différentes et doivent toujours être combinés.

### Échange n° 5

- **Partie / niveau** : Partie 7, défi B (niveau 3) — recherche complète (désignation + état).
- **Essai seul avant le prompt** : ~15 min. J'ai d'abord essayé de concaténer les filtres directement dans la requête, puis je me suis rendu compte que ça cassait la requête préparée.
- **Prompt envoyé** : « Comment construire une requête préparée dynamique avec des filtres optionnels en PHP/PDO, sans concaténer les valeurs ? »
- **Réponse retenue** : l'astuce `WHERE 1=1` + `AND ...` conditionnels + tableau `$params` passé à `execute()`. Et l'idée de liste blanche pour l'état avec `in_array(..., true)`.
- **Réponse rejetée ou modifiée** : l'IA proposait d'utiliser des *named placeholders* (`:q`, `:etat`) ; je suis resté sur les `?` positionnels pour rester cohérent avec le reste du projet.
- **Vérification effectuée** : les 8 tests du tableau (sans filtre, désignation seule, état seul, combinaison, injection `' OR '1'='1` → 0 ligne, état invalide → ignoré).
- **Apprentissage** : une requête préparée dynamique se construit en concaténant la structure (les `AND ... ?`) mais jamais les valeurs, qui passent toujours par `$params`.

---

## 6. Erreurs et corrections

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Warning: Undefined variable $titre in .../inc/header.php on line 4` | La page `index.php` ne définissait pas `$titre` avant le `require` | Ajouté `$titre = $titre ?? 'Prêt de matériel';` dans `header.php` | Toujours mettre une valeur par défaut avec `??` pour les variables attendues par un fichier inclus |
| `Fatal error: Uncaught PDOException: SQLSTATE[HY000]: General error: 1 no such table: equipements` | `php init.php` n'avait pas encore été lancé, la base était vide | Lancé `php init.php` | Toujours lancer `php init.php` après un `git clone` ou un `git pull` |
| `Warning: Cannot modify header information - headers already sent` | Un espace ou du HTML avant `header('Location: ...')` | Vérifié qu'il n'y a aucun caractère avant `<?php` et aucun `echo` avant le `header` | Mettre la logique PHP en haut du fichier, avant tout HTML |
| Le tableau de `liste.php` affichait `<script>alert('XSS')</script>` en texte | C'était le comportement attendu après avoir remis `e()` | Aucune correction, c'est la protection qui fonctionne | Ne pas retirer `e()` en production |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B — Recherche complète (désignation + état, combinables).
- **Démarche suivie** :
  1. Récupéré `q` et `etat` depuis `$_GET` avec `trim()`.
  2. Défini une liste blanche d'états autorisés (`Disponible`, `Prêté`, `En panne`) et ignoré toute autre valeur avec `in_array(..., true)`.
  3. Construit la requête dynamiquement avec `WHERE 1=1` puis ajouté `AND ...` selon les filtres présents.
  4. Utilisé un tableau `$params` pour les valeurs, passé à `execute($params)` → requête préparée.
  5. Ajouté un `<select>` pour l'état dans le formulaire, avec `selected` sur la valeur courante.
- **Résultat** (captures dans `journal/seance-02/captures/`) : les 8 tests passent. La combinaison désignation + état fonctionne, l'injection SQL est bloquée, une valeur d'état invalide est ignorée. Captures : `recherche-sans-filtre.png`, `recherche-designation.png`, `recherche-etat.png`, `recherche-combinaison.png`, `recherche-injection.png`.
- **Limites constatées** : la recherche `LIKE '%...%'` est sensible à la casse sous SQLite pour certains caractères accentués ; pas de pagination ; pas de bouton « Réinitialiser ».

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET met les données dans l'URL, elles sont visibles et rechargeables. On l'utilise pour la recherche dans `liste.php` (`?q=...&etat=...`) et pour passer l'id à `detail.php` (`?id=1`). POST met les données dans le corps de la requête, elles ne sont pas visibles. On l'utilise pour envoyer le formulaire de prêt dans `formulaire.php`.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Parce que la valeur est envoyée séparément de la requête. L'utilisateur ne peut pas modifier la structure SQL, donc pas d'injection SQL. Avec une concaténation, `' OR '1'='1` ferme la chaîne et ajoute une condition toujours vraie.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> `htmlspecialchars` transforme les caractères spéciaux (`<`, `>`, `&`, `"`, `'`) en entités HTML. Le navigateur voit du texte au lieu de code. Ça évite la faille XSS : un `<script>` stocké en base ne s'exécute pas chez les visiteurs.

**4. Pourquoi rediriger après un POST réussi ?**

> Pour transformer le F5 en GET. Sans redirection, le dernier envoi est un POST, et un F5 renvoie le formulaire → doublon. Avec `header('Location: ...')` puis `exit`, le navigateur recharge la page en GET, le prêt n'est pas recréé.

**5. Différence entre `include` et `require`**

> `include` affiche un warning et continue si le fichier manque. `require` arrête tout avec une erreur fatale. Pour un header, un footer ou une config, on utilise `require` : l'application ne peut pas fonctionner sans.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 1. Le SQL est mélangé au HTML dans chaque page (`liste.php`, `detail.php`, `formulaire.php`).
> 2. La logique de validation et de transaction est dans `formulaire.php` uniquement, pas réutilisable ailleurs.

---

## 9. Bilan

- **Une notion maintenant claire** : la différence entre requête préparée (protège le SQL) et échappement HTML (protège le navigateur). Les deux se cumulent, elles ne se remplacent pas.
- **Une notion encore floue** : le partage de variables entre fichiers inclus (`$titre`, `$actif`) reste fragile.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : dans `formulaire.php`, la ligne `$valeurs['remarques'] ?: null` — je comprends l'idée mais je ne saurais pas expliquer pourquoi `?:` et pas `??`.
- **Part du travail assistée par l'IA** (estimation en %) : environ 35 %.
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Le SQL est mélangé au HTML dans chaque page (`liste.php`, `detail.php`, `formulaire.php`).
  2. La logique de validation du formulaire est dans `formulaire.php` uniquement, pas réutilisable.
  3. Les liens `detail.php?id=...` sont répétés dans `liste.php` et `formulaire.php` ; on pourrait centraliser.
- **Question à poser en début de séance 3** : comment organiser le code pour séparer la logique (requêtes, validation) de l'affichage (HTML), et comment rendre explicite le contrat entre une page et son header ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé