# Journal de la séance 3 : point d'entrée unique et routage

|                                      |                                                |
| ------------------------------------ | ---------------------------------------------- |
| **Numéro ETU**                | ETU003109                                      |
| **Nom et prénom**             | CHRISTODOULOU Princella Océane                |
| **Date**                       | 28/12/2026                                     |
| **Durée réelle**             | ~2 h                                           |
| **Dépôt public**             | https://github.com/Oceane3109/m1-pret-materiel |
| **Chemin de ce journal**       | `journal/seance-03/journal-seance-03.md`     |
| **Dernier commit**             |                                                |
| **Système et version de PHP** | Windows / PHP 8.2.12 (cli) ZTS, pdo_sqlite     |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                                             | 1  | 2  | 3  | 4  |
| ------------------------------------------------------- | -- | -- | -- | -- |
| Lire une requête HTTP (méthode, chemin)               | ☐ | ☒ | ☐ | ☐ |
| Écrire une expression régulière simple               | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers                 | ☐ | ☒ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web                  | ☒ | ☐ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. la connexion à la base est refaite dans chaque fichier (déjà factorisée dans inc/db.php mais pas utilisée partout)
2. la validation des formulaires est dupliquée entre formulaire.php et retour.php
3. l'échappement e() est parfois oublié dans les nouvelles lignes ajoutées

En relisant vraiment mon code de `seance-02/` : `inc/db.php` est en fait déjà appelé dans toutes les pages, `e()` est déjà utilisé partout et `retour.php` ne refait pas la validation du formulaire. Les vrais problèmes qui restent sont plutôt le mélange entre logique PHP, SQL et HTML dans chaque fichier, le fait que chaque page répète la connexion et l'inclusion du header/footer, et la fragilité des variables globales `$titre` / `$nav_active`.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | Difficulté rencontrée                                                             | Solution trouvée                                                                                           |
| ----- | ------ | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------- |
| 7h45  | 1      | `public/index.php` créé pour observer `$_SERVER` (la méthode `GET` reste identique sur les 4 URLs, alors que `REQUEST_URI`, le chemin extrait par `parse_url` et la query string `q=cam` changent selon l'adresse). Ajout de `chemin_courant()` dans `src/helpers.php`, constantes dans `src/config.php` et connexion PDO unique (`static $pdo = null`) dans `src/db.php`                                                                                             | savoir comment ne pas rouvrir la connexion à chaque appel                          | utiliser une variable `static $pdo = null` dans `connecter()`, vérifié avec `$a === $b`             |
| 8h05  | 2      | table des routes écrite dans `src/routes.php` avec `(\d+)` pour les ids, routeur `repartir()` complété dans `src/router.php` (404 / 405), 6 actions provisoires dans `src/actions.php` et branchement dans `public/index.php`. Tous les tests `GET`/`POST` (dont `/equipements/`, `/equipements/abc`, `POST /equipements`, `/index.php`) passent, et passage des `require` en `require_once` + inclusion explicite de `helpers.php` dans `public/index.php` | petit risque d'inclure deux fois `config.php` ou `helpers.php` avec `require` | remplacer `require` par `require_once` et charger `helpers.php` directement dans `public/index.php` |
|       | 3      |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                |                                                                                     |                                                                                                             |
|       | 4      |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                |                                                                                     |                                                                                                             |
|       | 5      |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                |                                                                                     |                                                                                                             |
|       | 6      |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                |                                                                                     |                                                                                                             |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse :
> avant `rtrim`, `/equipements` et `/equipements/` sont vus comme deux chemins différents, donc la route `#^/equipements$#` ne reconnaîtrait pas `/equipements/` et renverrait une 404. Après `rtrim($chemin, '/')` (en gardant `/` tel quel), les deux donnent `/equipements` et matchent la même route. On passe `public/` en racine du serveur pour que le navigateur n'ait accès qu'aux fichiers publics (`index.php`, css) et ne puisse pas aller lire directement le code dans `src/`, les templates ou la base SQLite dans `data/`.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :
> l'opérateur `...` (déballage d'arguments) passe chaque élément du tableau comme un argument séparé à la fonction appelée — par exemple `['3']` devient `action_detail(3)`. Distinguer 404 et 405 est plus précis : 404 veut dire que l'adresse n'existe pas du tout, alors que 405 veut dire que l'adresse existe bien mais pas pour cette méthode HTTP (comme un `POST` sur `/equipements` ou un `GET` sur `/prets/3/retour`). Convertir les captures avec `intval` directement dans le routeur garantit que les actions reçoivent déjà un vrai `int` typé (`int $id`) sans avoir à refaire le cast dans chaque fonction.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3. Tests du routeur (partie 4)

| Test                                          | Résultat observé | Conforme à l'attendu ? |
| --------------------------------------------- | ------------------ | ----------------------- |
| `GET /`                                     |                    |                         |
| `GET /equipements/`                         |                    |                         |
| `GET /equipements/3?q=x`                    |                    |                         |
| `GET /equipements/999`                      |                    |                         |
| `GET /equipements/abc`                      |                    |                         |
| `POST /equipements`                         |                    |                         |
| `GET /prets/3/retour`                       |                    |                         |
| `POST /prets/3/retour` (prêt déjà rendu) |                    |                         |
| `GET /index.php`                            |                    |                         |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :
- **Explication du risque** :
- **Règle d'architecture retenue** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Parties 1 et 2 / guidé
- **Essai seul avant le prompt (durée, résultat)** : ~20 min — j'ai déjà écrit `config.php`, `db.php`, `helpers.php`, `routes.php`, `router.php`, `actions.php` et `public/index.php` à partir du TP
- **Prompt envoyé** : demande de faire le point sur les parties 1 et 2, vérifier le code et lancer les tests de routage
- **Réponse retenue (résumé)** : les 13 routes répondent avec les bons codes (200, 404, 405), le singleton PDO et `chemin_courant()` sont OK ; conseil de passer en `require_once` et d'inclure `helpers.php` explicitement dans `public/index.php`
- **Réponse rejetée ou modifiée, avec la raison** : aucune, les corrections proposées sont simples et propres
- **Vérification effectuée (documentation, test, relecture du code)** : `php -l` sur les 7 fichiers, test du singleton `$a === $b`, tests `curl` sur les 13 cas GET/POST
- **Apprentissage (une phrase, avec vos mots)** : avec `require_once` on évite de recharger deux fois un fichier de config ou de fonctions, et `public/index.php` doit lui-même inclure ce qu'il appelle directement.

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| ---------------------- | -------------- | ---------- | ----------------- |
|                        |                |            |                   |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence                                             | 1  | 2  | 3  | 4  |
| ------------------------------------------------------- | -- | -- | -- | -- |
| Lire une requête HTTP (méthode, chemin)               | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple               | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers                 | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web                  | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [X] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [X] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
