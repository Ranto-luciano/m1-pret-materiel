# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003113 |
| **Nom et prénom** | Harinambinina Ranto Luciano |
| **Date** | 22-12-2026 |
| **Durée réelle** | 3h|
| **Dépôt public** | https://github.com/Ranto-luciano/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | sceance 1 : terminé|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☒ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☒ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☒ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☒ | ☐ | ☐ | ☐ |
| Tests responsive | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 21:05 | 1 | Squelette `liste.html` complété (lang, charset, header/nav/main/footer), 4 équipements saisis, validateur W3C passé | Aucune erreur bloquante ; j'ai hésité sur la valeur de `href` pour « Voir » | J'ai mis `detail.html` partout |
| 21:15 | 2 | `formulaire.html` complété : `name="emprunteur"`, `type="email"`, `type="date"`, `type="submit"`, options du `select` ajoutées | Je ne savais pas quoi mettre dans `action` ni dans `name` du champ emprunteur | J'ai mis `action="#"` (provisoire) et `name="emprunteur"` comme le `id`, en attendant PHP en séance 2 |
| 21:25 | 3 | Ajout des liens Bootstrap (CSS + JS) dans `liste.html` et `formulaire.html`, puis habillage complet : navbar responsive, tableau rayé avec survol et badges de couleur, formulaire avec `form-control`/`form-select` et dates en `col-md-6`, pied de page stylé | **Blocage principal** : je ne connaissais aucune classe Bootstrap. Je ne savais pas quelles classes utiliser pour la navbar, le tableau, les pastilles de couleur et le formulaire | Consulté la doc Bootstrap 5.3 (composants *Navbar*, *Tables*, *Badges*, *Forms*) et repris les classes une par une. |
| 22:05 | 4 | Test de la navigation à différentes largeurs pour trouver le seuil de repli | Je ne savais pas à quelle largeur la navigation se replie | J'ai réduit progressivement la largeur dans les outils de développement : à 768 px la navigation est encore dépliée, en dessous elle se replie. C'est la classe `navbar-expand-md` qui commande ce seuil |
| 22:20 | 5 | Création de `detail.html` : lien retour, carte avec titre, badge, bouton « Emprunter », liste d'historique | Je ne savais pas quelles classes utiliser pour la carte et la liste | Consulté la doc Bootstrap |
| 23:15 | 6 | Défi A : ajout du thème sombre avec `data-bs-theme="dark"`, bouton de bascule dans la navbar et mémorisation dans `localStorage` | Je ne savais pas comment basculer le thème ni comment le garder d'une page à l'autre | Demandé à l'IA comment procéder, puis testé sur les trois pages |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. On separe thead et tbody pour bien organiser la table au lieu de tous mettre dans la balise table puis tr, utilise thead et tbody pour bien structuré la table et mieux voir les entête et le contenu de la table. On les separe aussi thead et tbody pour le CSS, c'est à dire, si on veux changer le css de l'entete, il faut preciser le tr ou est placer l'entete et avec thead, on change seulement le CSS du thead

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : L'attribut id permet d'identifier de manière unique un élément HTML dans une page. Il est principalement utilisé avec CSS et JavaScript pour cibler un élément précis. L'attribut name permet de donner un nom à une donnée d'un formulaire. C'est cet attribut qui permet à PHP de récupérer les valeurs envoyées par le formulaire, notamment avec $_POST ou $_GET.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie lorsque la largeur de l'écran devient inférieure à 768 pixels. Ce seuil est généralement contrôlé par la classe Bootstrap navbar-expand-md, qui permet de garder la navigation dépliée à partir de 768 pixels. En dessous de cette largeur, elle devient compacte et peut être remplacée par un bouton menu.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 5 min. J'avais rempli les trous du squelette `liste.html`, mais je ne comprenais pas à quoi servait `meta viewport` ni pourquoi séparer `thead` et `tbody` au lieu de tout mettre dans `table` et `tr`.
- **Prompt envoyé** : « Explique à quoi sert la balise `meta name="viewport"` dans une page HTML, et pourquoi on sépare `thead` et `tbody` dans un tableau plutôt que de mettre tous les `tr` directement dans `table`. Ne génère pas de code complet. »
- **Réponse retenue** (résumé) : `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran ; sans elle, le téléphone affiche la page comme sur ordinateur puis la réduit. `thead` et `tbody` regroupent les lignes d'en-tête et les lignes de contenu, ce qui structure le tableau et permet de cibler chaque partie en CSS.
- **Réponse rejetée ou modifiée**, avec la raison** : l'IA proposait aussi `tfoot` pour un pied de tableau. Rejeté : le cahier des charges n'en demande pas, et cela ajouterait une section inutile.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : documentation MDN sur `meta viewport` et sur les tableaux HTML, puis test à 360 px dans les outils de développement.
- **Apprentissage** (une phrase, avec vos mots) : sans `meta viewport`, le mobile zoome la page pour la faire tenir ; avec `thead`/`tbody`, je peux mettre des CSS à l'en-tête sans toucher au contenu, et mieux organiser la table avec `thead`/`tbody`.

### Échange n° 2

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 3 min. J'avais écrit `header`, `nav`, `main` et `footer`, mais je me demandais si des `div` suffisaient.
- **Prompt envoyé** : « Quelle est la différence entre utiliser `header`, `main`, `footer` et utiliser simplement des `div` pour structurer une page HTML ? »
- **Réponse retenue** (résumé) : `header`, `main` et `footer` sont des balises sémantiques : elles décrivent le rôle de chaque zone, ce qui aide les lecteurs d'écran, les moteurs de recherche et la lisibilité du code. Un `div` ne porte aucun sens.
- **Réponse rejetée ou modifiée**, avec la raison** : l'IA conseillait aussi `article` et `section` pour le contenu. Rejeté : la page liste n'a ni article ni section au sens strict, le cahier des charges ne demande que header/nav/main/footer.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : documentation MDN sur les balises sémantiques, puis validateur W3C pour confirmer que la structure est valide.
- **Apprentissage** (une phrase, avec vos mots) : une balise sémantique dit ce que contient la zone, un `div` dit seulement « c'est un bloc ».

### Échange n° 3

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 15 min. J'avais ajouté les liens Bootstrap, mais je ne connaissais aucune classe : la page s'affichait sans style et je ne savais pas quelles classes utiliser pour la navbar, le tableau, les pastilles de couleur et le formulaire.
- **Prompt envoyé** : « Dans Bootstrap 5.3, quelles classes utiliser pour une navbar responsive avec bouton de repli, un tableau rayé avec survol, des pastilles de couleur pour un état, et un formulaire avec deux dates côte à côte dès la largeur `md` ? Explique le rôle de chaque classe, ne génère pas la page complète. »
- **Réponse retenue** (résumé) : `navbar navbar-expand-md`, `navbar-toggler`, `collapse navbar-collapse` pour la navbar ; `table table-striped table-hover` pour le tableau ; `badge text-bg-success/warning/danger` pour les pastilles ; `form-control`, `form-select`, `form-label`, `row g-3` et `col-md-6` pour le formulaire.
- **Réponse rejetée ou modifiée**, avec la raison** : l'IA proposait aussi `table-dark` et `table-bordered`. Rejeté : non demandé par le cahier des charges, et `table-dark` change complètement le thème.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : documentation Bootstrap 5.3 (pages *Navbar*, *Tables*, *Badges*, *Forms*), puis test à 360 px et 1280 px dans les outils de développement.
- **Apprentissage** (une phrase, avec vos mots) : `navbar-expand-md` fixe le seuil de repli à 768 px ; `col-md-6` ne met les dates côte à côte qu'à partir de 768 px, pas avant.

### Échange n° 4

- **Partie / niveau** : partie 6, niveau 3 (défi A, thème sombre)
- **Essai seul avant le prompt** (durée, résultat) : 10 min. J'avais trouvé `data-bs-theme="dark"` dans la doc, mais je ne savais pas comment le basculer avec un bouton ni comment garder le choix d'une page à l'autre.
- **Prompt envoyé** : « Comment activer le thème sombre de Bootstrap 5.3 avec un bouton de bascule en JavaScript, et comment mémoriser le choix pour qu'il reste après rechargement et entre les pages ? Explique chaque ligne, ne génère pas toute la page. »
- **Réponse retenue** (résumé) : poser `data-bs-theme="dark"` sur `<html>`, basculer cet attribut au clic, et sauvegarder la valeur dans `localStorage`. Un petit script dans le `<head>` lit la valeur avant l'affichage pour éviter un flash blanc.
- **Réponse rejetée ou modifiée**, avec la raison : l'IA proposait aussi de détecter la préférence système avec `prefers-color-scheme`. Rejeté : le cahier des charges demande un bouton de bascule, pas une détection automatique.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : documentation Bootstrap 5.3 (page *Color modes*), puis test sur les trois pages : bascule, rechargement, navigation entre pages.
- **Apprentissage** (une phrase, avec vos mots) : `localStorage` permet de garder un choix dans le navigateur, et poser l'attribut dans le `<head>` évite que la page s'affiche en clair puis passe en sombre.

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Le tableau débordait à 360 px | La table ne tenait pas dans la largeur de l'écran | Ajout de `div.table-responsive` autour de la table | Toujours entourer un tableau large de `table-responsive` |
| Les deux dates restaient côte à côte sur mobile | J'avais utilisé `col-6` au lieu de `col-md-6` | Remplacé par `col-md-6` | Se rappeler que sans préfixe, la colonne s'applique à toutes les largeurs |
| Le thème sombre revenait au blanc après rechargement | Le thème n'était pas mémorisé | Ajout de `localStorage` pour garder le choix | Mémoriser tout choix utilisateur qui doit persister |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, thème sombre
- **Démarche suivie** : j'ai demandé à l'IA comment activer le thème sombre de Bootstrap 5.3 avec un bouton de bascule. J'ai ajouté un script dans le `<head>` pour lire le thème mémorisé avant l'affichage, un bouton dans la navbar, puis un script avant `</body>` pour basculer `data-bs-theme` entre `light` et `dark` et le sauvegarder dans `localStorage`. J'ai répété l'opération sur les trois pages.
- **Résultat** (captures dans `journal/seance-01/captures/`) : captures avant/après sur `liste.html`, `formulaire.html` et `detail.html`. Le thème sombre est conservé après rechargement et en passant d'une page à l'autre.
- **Limites constatées** : le thème n'est pas synchronisé entre plusieurs onglets ouverts ; `localStorage` est propre à chaque navigateur ; le script est dupliqué sur chaque page car il n'y a pas encore de fichier JavaScript commun.

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> `header` : en-tête de la page (titre, navigation). `nav` : regroupe les liens de navigation. `main` : contenu principal de la page. `footer` : pied de page (mentions, copyright).

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Le `for` du `label` doit correspondre au `id` du champ. Cela relie le texte au champ : cliquer sur le label place le focus dans le champ, et les lecteurs d'écran annoncent le bon libellé.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> À 500 px (en dessous de 768 px), la colonne prend toute la largeur : les deux dates sont empilées. À 900 px (au-dessus de 768 px), chaque colonne prend la moitié : les deux dates sont côte à côte.

**4. Différence entre `container` et `container-fluid`**

> `container` centre le contenu et limite sa largeur selon le point de rupture. `container-fluid` prend toujours 100 % de la largeur de l'écran.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> `style.css` l'emporte s'il est chargé après Bootstrap, car à spécificité égale la dernière règle déclarée gagne. C'est pour cela que le lien vers `style.css` est placé après celui de Bootstrap dans le `<head>`.

**6. Intérêt et coût d'un framework CSS**

> Intérêt : gagner du temps, avoir des composants prêts et un rendu responsive cohérent. Coût : il faut apprendre ses classes, le HTML se remplit de classes, et on dépend de la bibliothèque. 

---

## 7. Bilan

- **Une notion maintenant claire** : le rôle des préfixes de breakpoints (`col-md-6`, `navbar-expand-md`) et la différence entre `id` et `name`.
- **Une notion encore floue** : la priorité CSS quand plusieurs feuilles se superposent, et le fonctionnement exact de `localStorage`.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : le script de bascule du thème dans `liste.html`, notamment `document.documentElement.setAttribute(...)`.
- **Part du travail assistée par l'IA** (estimation en %) : environ 30 % (explications de classes, aide pour le défi A).
- **Question à poser en début de séance 2** : comment récupérer en PHP la valeur d'un champ de formulaire avec `$_POST`, et comment passer une référence d'équipement dans l'URL de `detail.html`.

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-01/` du dépôt public
- [X] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [X] Sources placées dans `seance-01/`, commits poussés
- [X] Tag `seance-01` créé et poussé
