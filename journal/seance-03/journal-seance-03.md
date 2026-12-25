# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003113 |
| **Nom et prénom** | Harinambinina Ranto Luciano |
| **Date** | 25-12-2026 |
| **Durée réelle** | 3h |
| **Dépôt public** | https://github.com/Ranto-luciano/m1-pret-materiel  |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Ubuntu 22.04, PHP 8.3.37 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☒ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Trois défauts repérés à la fin de la séance 2 :

1. Le SQL est mélangé au HTML → séparé : `actions.php` (SQL) et `templates/` (HTML).
2. La validation reste dans un seul fichier, non réutilisable → toujours vrai, elle est dans `action_enregistrer`.
3. Les liens `.php?id=...` sont répétés → tous les liens passent par `url()`.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 22:00 | 1 | Créé `public/index.php`, `chemin_courant()`, `config.php` et `db.php` | Ouvrir une seule connexion | Variable `static` dans `connecter()` |
| 22:20 | 2 | Table des routes et routeur avec `preg_match` | Différencier 404 et 405 | Variable `$chemin_connu` |
| 22:30 | 3 | Migré les pages vers actions et gabarits, ajouté la route de retour | Afficher un gabarit dans la mise en page | `ob_start()` puis `ob_get_clean()` |
| 23:00 | 4 | Testé les routes avec `curl` | Choisir le code pour un prêt déjà rendu | 409 (conflit) |
| 23:15 | 5 | Mis la base dans `public/`, puis remise dans `data/` | La base est téléchargeable | Garder la base hors de `public/` |
| 23:40 | 6 | Défi B : message de confirmation | N'afficher le message qu'une fois | `unset($_SESSION['message'])` |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Sans `rtrim`, `/equipements/` ne correspond pas au motif `^/equipements$` et donne 404. Avec `rtrim`, les deux adresses donnent la même page. `public/` est la racine du serveur pour que le navigateur ne puisse pas accéder au code, à la base et aux autres fichiers.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` transforme un tableau en arguments séparés : `$action(...[3])` appelle `$action(3)`. 404 : l'adresse n'existe pas. 405 : l'adresse existe, mais pas avec cette méthode. La conversion en entier donne aux actions le bon type (`int $id`), à un seul endroit.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Un seul : `public/index.php`. Chaque ancienne page répétait la connexion à la base et l'inclusion de l'en-tête et du pied de page. La connexion est maintenant dans `connecter()` et la mise en page dans `layout.php`.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Seuls les fichiers nécessaires au navigateur vont dans `public/`. La configuration, les mots de passe et les bases de données restent en dehors.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil | Oui |
| `GET /equipements/` | 200, liste (barre finale retirée) | Oui |
| `GET /equipements/3?q=x` | 200, fiche (le paramètre est ignoré) | Oui |
| `GET /equipements/999` | 404, équipement introuvable | Oui |
| `GET /equipements/abc` | 404, aucune route | Oui |
| `POST /equipements` | 405 | Oui |
| `GET /prets/3/retour` | 405 (route en POST seulement) | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 409, « Ce prêt est déjà rendu. » | Oui |
| `GET /index.php` | 404, aucune route `/index.php` | Oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret.sqlite` → 200, le fichier SQLite est téléchargé (20 480 octets).
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404, 404, 404.
- **Explication du risque** : n'importe qui peut télécharger la base et lire les noms et les e-mails des emprunteurs.
- **Règle d'architecture retenue** : les données et le code restent hors du dossier public.

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Parties 1 et 2 (niveau 1, guidé) — `chemin_courant()`, `connecter()` une seule fois, trous de `routes.php` et `router.php`.
- **Essai seul avant le prompt** : ~15 min. Je ne comprenais pas pourquoi `/equipements/` ne marchait pas avec le motif `^/equipements$`, ni comment écrire `$action(...)` dans le routeur.
- **Prompt envoyé** : « Explique le rôle de `parse_url` et `rtrim` dans `chemin_courant()`, comment faire en sorte que `connecter()` n'ouvre la base qu'une seule fois, et ce que fait `$action(...array_map('intval', $trouve))`. »
- **Réponse retenue** : `parse_url` isole le chemin sans `?q=x` ; `rtrim($chemin, '/')` enlève la barre finale pour que `/equipements/` et `/equipements` donnent le même chemin. Pour la connexion unique, on stocke le PDO dans une variable `static` à l'intérieur de `connecter()`. `...` transforme un tableau en arguments séparés, et `intval` convertit les captures de `preg_match` en entiers.
- **Réponse rejetée ou modifiée** : l'IA proposait un singleton avec une classe `Database`. Rejeté : le cahier des charges demande une fonction `connecter()`, pas une classe.
- **Vérification effectuée** : tests avec `/equipements`, `/equipements/`, `/equipements/3?q=cam`, `/equipements/abc`. Relecture de la doc PHP sur `parse_url`, `rtrim`, `preg_match` et `array_map`.
- **Apprentissage** : le `rtrim` évite de doubler chaque route avec et sans barre finale, et `static` dans une fonction permet de garder une valeur entre deux appels sans variable globale.

### Échange n° 2

- **Partie / niveau** : Partie 3 (niveau 2, semi-guidé) — fonction `vue()` avec `ob_start` et `ob_get_clean`, migration des pages.
- **Essai seul avant le prompt** : ~20 min. Je ne savais pas comment faire pour qu'un gabarit s'affiche dans `layout.php` sans écrire tout le HTML dans chaque action.
- **Prompt envoyé** : « Explique comment fonctionne `ob_start()` et `ob_get_clean()` pour capturer l'affichage d'un gabarit PHP et l'insérer dans une mise en page. Explique aussi le rôle de `extract()`. »
- **Réponse retenue** : `ob_start()` démarre une mémoire tampon, tout ce qui est affiché après est capturé. `ob_get_clean()` récupère ce contenu sous forme de chaîne et vide la tampon. `extract($donnees)` transforme les clés du tableau en variables locales, donc `$titre` dans le gabarit vient de `$donnees['titre']`.
- **Réponse rejetée ou modifiée** : l'IA proposait `include` directement suivi de `echo` avec des variables globales. Rejeté : le cahier des charges demande `vue($gabarit, $donnees, $titre)` avec un tableau de données.
- **Vérification effectuée** : test sur la route `/equipements` — le gabarit `liste.php` est bien affiché dans `layout.php`. Test avec un gabarit qui affiche `$titre` : la valeur est bien reçue.
- **Apprentissage** : `ob_start()` / `ob_get_clean()` permet de séparer le gabarit (HTML seul) de la mise en page, et `extract` évite de passer 10 variables en paramètres.

### Échange n° 3

- **Partie / niveau** : Partie 4 (niveau 2) — tests du routeur avec `curl`, codes 404, 405, 409.
- **Essai seul avant le prompt** : ~10 min. Je ne savais pas quel code HTTP choisir pour un prêt déjà rendu, ni comment tester proprement les routes en ligne de commande.
- **Prompt envoyé** : « Pourquoi distinguer 404 et 405 dans un routeur ? Quel code HTTP utiliser pour un prêt déjà rendu, et comment tester ça avec `curl` ? »
- **Réponse retenue** : 404 = l'adresse n'existe pas du tout. 405 = l'adresse existe mais pas avec cette méthode. Pour un prêt déjà rendu, 409 (conflit) est plus précis. `curl -i` affiche les en-têtes dont la première ligne contient le code HTTP.
- **Réponse rejetée ou modifiée** : l'IA proposait 400 (Bad Request) pour le prêt déjà rendu. Rejeté : la requête est correcte, c'est l'état de la ressource qui pose problème, donc 409 est plus juste.
- **Vérification effectuée** : `curl -i` sur les 9 routes du tableau. Tous les codes obtenus correspondent aux attendus : `200`, `404`, `405`, `409`.
- **Apprentissage** : le code HTTP fait partie de la réponse, il ne suffit pas d'afficher un message ; 404 et 405 ne veulent pas dire la même chose.

### Échange n° 4

- **Partie / niveau** : Partie 5 (niveau 2) — expérience d'exposition de la base.
- **Essai seul avant le prompt** : ~5 min. J'ai compris tout seul que si la base est dans `public/`, elle est téléchargeable.
- **Prompt envoyé** : aucun (expérience faite seul).
- **Réponse retenue** : sans objet.
- **Réponse rejetée ou modifiée** : sans objet.
- **Vérification effectuée** : `/pret.sqlite` dans `public/` → 200 et fichier téléchargé. Après remise dans `data/` → 404. `/src/db.php` et `/templates/layout.php` → 404 dans les deux cas.
- **Apprentissage** : tout fichier dans le dossier servi par le serveur est public. Les données et le code doivent rester en dehors de `public/`.

### Échange n° 5

- **Partie / niveau** : Partie 6, défi B (niveau 3) — message de confirmation avec `$_SESSION`.
- **Essai seul avant le prompt** : ~10 min. Je savais qu'il fallait `session_start()`, mais je ne savais pas comment faire pour que le message ne s'affiche qu'une seule fois.
- **Prompt envoyé** : « Comment afficher un message de confirmation une seule fois après une redirection, avec la session PHP ? »
- **Réponse retenue** : mettre `session_start()` en haut de `index.php` (avant tout affichage). Avant la redirection : `$_SESSION['message'] = 'Prêt enregistré.';`. Dans `layout.php` : si `$_SESSION['message']` existe, l'afficher puis `unset($_SESSION['message']);` pour qu'il disparaisse au prochain chargement.
- **Réponse rejetée ou modifiée** : l'IA proposait de passer le message dans l'URL (`?message=...`). Rejeté : le message serait visible dans l'URL et pourrait être modifié par l'utilisateur.
- **Vérification effectuée** : enregistrer un prêt → redirection vers `/equipements/{id}` → message affiché une fois. F5 → message disparu. Nouveau prêt → message réaffiché.
- **Apprentissage** : la session garde une valeur d'une requête à l'autre, et `unset` après affichage permet de ne montrer le message qu'une seule fois.

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Pas de message : dans `detail.php` (séance 2), le pied de page était au milieu de la page | Le contenu du footer avait été collé avant la fiche | Une seule mise en page dans `layout.php` | Vérifier le code source HTML de la page |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, message de confirmation.
- **Démarche suivie** : `session_start()` dans `index.php`, message enregistré dans `$_SESSION` avant la redirection, puis supprimé après affichage.
- **Résultat** (captures dans `journal/seance-03/captures/`) : « Prêt enregistré. » s'affiche une fois et disparaît au rechargement. [captures à ajouter]
- **Limites constatées** : pas de protection CSRF sur les formulaires.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique, et indiquez le problème de la séance 2 qu'il résout**

> Le point d'entrée unique est un seul fichier PHP (`public/index.php`) qui reçoit toutes les requêtes et décide quelle action exécuter selon la méthode et le chemin. En séance 2, chaque page était un fichier `.php` accessible directement, ce qui obligeait à répéter la connexion, l'en-tête et le pied de page dans chaque fichier, et les adresses contenaient `.php?id=`. Le point d'entrée unique centralise tout ça et donne des adresses propres comme `/equipements/3`.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Parce que tout fichier présent dans le dossier racine du serveur est accessible par le navigateur. Si la base `.sqlite`, `src/db.php` ou les gabarits étaient dans `public/`, n'importe qui pourrait les télécharger (données des emprunteurs, code source). En mettant tout le reste en dehors de `public/`, le serveur ne peut servir que `index.php`.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> `$_SERVER['REQUEST_URI']` contient l'adresse complète demandée, chemin et paramètres : par exemple `/equipements/3?q=cam`. On isole le chemin avec `parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)`, qui renvoie `/equipements/3` sans les paramètres. Ensuite `rtrim($chemin, '/')` enlève la barre finale pour que `/equipements/` et `/equipements` donnent le même résultat.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 : l'adresse demandée n'existe pas dans la table des routes (par exemple `/equipements/abc` ou `/n-importe-quoi`). 405 : l'adresse existe, mais pas avec la méthode utilisée (par exemple `POST /equipements` alors que seule `GET` est déclarée). Dans le routeur, on distingue les deux avec `$chemin_connu` : si le chemin a matché au moins une route mais pas avec la bonne méthode, c'est 405 ; sinon c'est 404.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` démarre une mémoire tampon : tout ce qui est affiché après est capturé au lieu d'être envoyé au navigateur. `ob_get_clean()` récupère le contenu capturé sous forme de chaîne et vide la tampon. Ça permet d'exécuter un gabarit (qui fait des `echo`), de récupérer son HTML dans une variable `$contenu`, puis de l'insérer dans `layout.php` à l'endroit prévu.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 1. Les actions sont des fonctions globales (`action_liste`, `action_detail`...) qui appellent directement `connecter()` et font les requêtes SQL à l'intérieur. Il n'y a pas de séparation entre logique métier et accès aux données.
> 2. La validation du formulaire est dans `action_enregistrer`, donc elle n'est pas réutilisable ailleurs. On pourrait la mettre dans une fonction ou une classe séparée.

---

## 9. Bilan

- **Une notion maintenant claire** : le rôle du point d'entrée unique et du routeur. Toutes les requêtes passent par `index.php`, qui lit la méthode et le chemin, cherche dans la table des routes, et appelle l'action correspondante. Les adresses deviennent lisibles (`/equipements/3` au lieu de `detail.php?id=3`) et la réponse 404/405 est centralisée.
- **Une notion encore floue** : le fonctionnement exact de `ob_start()` quand plusieurs gabarits sont imbriqués (par exemple un gabarit qui inclut un sous-gabarit). Je comprends le principe mais je ne saurais pas déboguer un cas où la tampon fuit.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : dans `src/router.php`, la ligne `$action(...array_map('intval', $trouve));`. Je comprends qu'elle appelle l'action avec les captures converties en entiers, mais je ne saurais pas expliquer pourquoi `array_shift($trouve)` avant, ni ce que contient exactement `$trouve` après `preg_match`.
- **Part du travail assistée par l'IA** (estimation en %) : environ 35 % (explications sur `ob_start`/`extract`, sur le code HTTP 409, sur la session pour le défi B).
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Les actions sont des fonctions globales (`action_liste`, `action_detail`...) qui appellent `connecter()` directement.
  2. Les requêtes SQL sont au milieu des actions, mélangées avec la logique de validation et de redirection.
  3. La validation du formulaire est dans `action_enregistrer`, donc difficile à réutiliser pour un autre formulaire.
- **Question à poser en début de séance 4** : comment organiser les requêtes SQL et la validation dans des classes séparées des actions, pour que le code soit réutilisable et testable ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☒ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé