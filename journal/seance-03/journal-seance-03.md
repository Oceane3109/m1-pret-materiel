# Journal de la séance 3 : point d'entrée unique et routage

|                                      |                                                |
| ------------------------------------ | ---------------------------------------------- |
| **Numéro ETU**                | ETU003109                                      |
| **Nom et prénom**             | CHRISTODOULOU Princella Océane                |
| **Date**                       | 28/12/2026                                     |
| **Durée réelle**             | ~2 h 20                                        |
| **Dépôt public**             | https://github.com/Oceane3109/m1-pret-materiel |
| **Chemin de ce journal**       | `journal/seance-03/journal-seance-03.md`     |
| **Dernier commit**             | 87b41f3 (code) — tag seance-03                 |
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

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | Difficulté rencontrée                                                                                                                                                                                                                          | Solution trouvée                                                                                                                                                    |
| ----- | ------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 7h45  | 1      | `public/index.php` créé pour observer `$_SERVER` (la méthode `GET` reste identique sur les 4 URLs, alors que `REQUEST_URI`, le chemin extrait par `parse_url` et la query string `q=cam` changent selon l'adresse). Ajout de `chemin_courant()` dans `src/helpers.php`, constantes dans `src/config.php` et connexion PDO unique (`static $pdo = null`) dans `src/db.php`                                                                                                                                                                                                             | savoir comment ne pas rouvrir la connexion à chaque appel                                                                                                                                                                                       | utiliser une variable `static $pdo = null` dans `connecter()`, vérifié avec `$a === $b`                                                                      |
| 8h05  | 2      | table des routes écrite dans `src/routes.php` avec `(\d+)` pour les ids, routeur `repartir()` complété dans `src/router.php` (404 / 405), 6 actions provisoires dans `src/actions.php` et branchement dans `public/index.php`. Tous les tests `GET`/`POST` (dont `/equipements/`, `/equipements/abc`, `POST /equipements`, `/index.php`) passent, et passage des `require` en `require_once` + inclusion explicite de `helpers.php` dans `public/index.php`                                                                                                                 | petit risque d'inclure deux fois `config.php` ou `helpers.php` avec `require`                                                                                                                                                              | remplacer `require` par `require_once` et charger `helpers.php` directement dans `public/index.php`                                                          |
| 8h40  | 3      | migration complète vers la nouvelle architecture : `css/style.css` déplacé dans `public/css/style.css`, `src/helpers.php` complété (`e()`, `classe_etat()`, `url()`, `vue()` avec `extract`/`ob_start`/`ob_get_clean`, `rediriger()`, `erreur()`), 6 gabarits dans `templates/` sans SQL ni `$_GET`/`$_POST` ni `.php`, les 6 actions migrées dans `src/actions.php`, `init.php` branché sur `src/db.php`, anciens fichiers `.php` et `inc/` supprimés. Tout retesté (accueil, liste, recherche, détail 200/404, formulaire invalide/valide, retour prêt) | garder les valeurs saisies et pré-sélectionner l'équipement dans `formulaire.php` sans mélanger GET et POST dans la même fonction, et éviter d'écraser les variables de `vue()`                                                       | séparer `action_formulaire()` (GET) et `action_enregistrer()` (POST) avec `equipements_disponibles()` en commun, et utiliser `EXTR_SKIP` dans `extract()` |
| 8h55  | 4      | les 9 tests du routeur vérifiés avec `curl` (codes HTTP et en-tête `Location`) — tout correspond à l'attendu                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | vérifier ce que renvoie `POST /prets/3/retour` quand le prêt est déjà rendu                                                                                                                                                                | `action_retour()` fait une redirection `302` vers `/equipements/2` sans modifier deux fois la base                                                             |
| 9h10  | 5      | expérience réalisée : `data/pret.sqlite` déplacé temporairement dans `public/`, testé en HTTP (`200 OK`, fichier téléchargeable en entier), puis remis dans `data/`. Testé ensuite `/pret.sqlite`, `/src/db.php`, `/templates/layout.php` et `/data/pret.sqlite` → tous en `404`                                                                                                                                                                                                                                                                                                   | bien penser à remettre `pret.sqlite` dans `data/` juste après le test                                                                                                                                                                      | bloc `try / finally` pour garantir la remise en place du fichier                                                                                                   |
| 9h45  | 6      | défi B : messages flash via session PHP (`session_start()` dans `public/index.php`, `flash_definir()` et `flash_lire()` dans `src/helpers.php`, appel de `flash_lire()` dans `vue()` et affichage d'une alerte Bootstrap fermable dans `templates/layout.php`, messages sur prêt enregistré / retour enregistré / déjà retourné)                                                                                                                                                                                                                                                        | faire en sorte que le message ne s'affiche qu'une seule fois sans faire lire `$_SESSION` par le gabarit | supprimer `$_SESSION['flash']` dès sa lecture dans `flash_lire()`, appelé par `vue()` qui passe `$flash` à `layout.php` |                                                                                                                                                                      |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse :
> avant `rtrim`, `/equipements` et `/equipements/` sont vus comme deux chemins différents, donc la route `#^/equipements$#` ne reconnaîtrait pas `/equipements/` et renverrait une 404. Après `rtrim($chemin, '/')` (en gardant `/` tel quel), les deux donnent `/equipements` et matchent la même route. On passe `public/` en racine du serveur pour que le navigateur n'ait accès qu'aux fichiers publics (`index.php`, css) et ne puisse pas aller lire directement le code dans `src/`, les templates ou la base SQLite dans `data/`.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :
> l'opérateur `...` (déballage d'arguments) passe chaque élément du tableau comme un argument séparé à la fonction appelée — par exemple `['3']` devient `action_detail(3)`. Distinguer 404 et 405 est plus précis : 404 veut dire que l'adresse n'existe pas du tout, alors que 405 veut dire que l'adresse existe bien mais pas pour cette méthode HTTP (comme un `POST` sur `/equipements` ou un `GET` sur `/prets/3/retour`). Convertir les captures avec `intval` directement dans le routeur garantit que les actions reçoivent déjà un vrai `int` typé (`int $id`) sans avoir à refaire le cast dans chaque fonction.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :
> un seul fichier PHP est accessible directement depuis le navigateur : `public/index.php`. Tous les autres (`src/*.php`, `templates/*.php`, `init.php`) sont en dehors du dossier `public/`. Avant, les 4 pages (`liste.php`, `detail.php`, `formulaire.php`, `retour.php`) répétaient `require 'inc/db.php'` et `connecter()`, les 3 pages HTML répétaient `$titre`, `$nav_active` et le header/footer, `$classes_etat` était dupliqué entre `liste.php` et `detail.php`, la 404 était dans `detail.php` et la 405 dans `retour.php`. Maintenant tout ça est écrit une seule fois dans `public/index.php`, `src/router.php`, `src/helpers.php` (`vue()`, `classe_etat()`, `erreur()`) et `templates/layout.php`.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :
> tout ce qui est sensible (configuration, mots de passe, clés API, code source PHP et base de données SQLite) doit **toujours** rester en dehors de la racine web `public/`. Seuls le point d'entrée (`public/index.php`) et les ressources publiques (CSS, JS, images) doivent être placés dans `public/`, comme ça le serveur ne pourra jamais servir directement ces fichiers en téléchargement.

---

## 3. Tests du routeur (partie 4)

| Test                                          | Résultat observé                                                    | Conforme à l'attendu ? |
| --------------------------------------------- | --------------------------------------------------------------------- | ----------------------- |
| `GET /`                                     | `200 OK` (accueil dans le layout)                                   | oui                     |
| `GET /equipements/`                         | `200 OK` (même résultat que `/equipements` grâce à `rtrim`) | oui                     |
| `GET /equipements/3?q=x`                    | `200 OK` (fiche de `RP-003`, `?q=x` ignoré par le routeur)     | oui                     |
| `GET /equipements/999`                      | `404 Not Found` (page d'erreur dans le layout)                      | oui                     |
| `GET /equipements/abc`                      | `404 Not Found` (ne matche pas `(\d+)`)                           | oui                     |
| `POST /equipements`                         | `405 Method Not Allowed` (chemin connu, mauvaise méthode)          | oui                     |
| `GET /prets/3/retour`                       | `405 Method Not Allowed` (POST requis)                              | oui                     |
| `POST /prets/3/retour` (prêt déjà rendu) | `302 Found` → `Location: /equipements/2` (aucune double modif)   | oui                     |
| `GET /index.php`                            | `404 Not Found` (ne correspond à aucune route)                     | oui                     |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://127.0.0.1:8089/pret.sqlite` → `HTTP/1.1 200 OK`, `Content-Length: 20480`, fichier téléchargé en entier (en-tête `SQLite format 3` lisible en clair).
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : tous en `HTTP/1.1 404 Not Found` (et `/pret.sqlite` aussi repassé en `404 Not Found`).
- **Explication du risque** : le serveur web sert directement tout fichier statique présent dans `public/` sans passer par `public/index.php`. Si la base SQLite y est placée, n'importe quel visiteur peut la télécharger entière avec tous les noms, e-mails, remarques et historiques de prêts.
- **Règle d'architecture retenue** : ne jamais placer de base de données, de fichier de configuration, de mots de passe ni de logique source dans `public/` — les laisser dans `data/` et `src/` hors de la racine web, et n'exposer que `public/index.php` et les assets publics (CSS, images).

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

- **Partie / niveau** : Partie 3 / semi-guidé
- **Essai seul avant le prompt (durée, résultat)** : ~20 min — migration commencée à partir de mon code de la séance 2 (`helpers.php`, `layout.php`, gabarits et actions)
- **Prompt envoyé** : relecture et correction de ma migration (partie 3 : `helpers.php`, gabarits, `actions.php`, `init.php`)
- **Réponse retenue (résumé)** : validation de la structure, ajustements sur `helpers.php` (`EXTR_SKIP` dans `extract()`, `match` dans `classe_etat()`, type de retour `never`), vérification qu'aucun gabarit n'appelle `connecter()`, `$_GET`, `$_POST` ou `.php`, déplacement de `css/` dans `public/css/` et nettoyage des anciens fichiers/`inc/`
- **Réponse rejetée ou modifiée, avec la raison** : en cas de prêt inexistant dans `action_retour()`, j'ai renvoyé une 404 plutôt qu'une redirection vers `id=0` comme en séance 2, c'est plus cohérent ; et j'ai gardé la redirection 302 quand le prêt est déjà rendu
- **Vérification effectuée (documentation, test, relecture du code)** : `php -l` sur les 14 fichiers, recherche des motifs interdits dans `templates/` (0 résultat), `php init.php`, tests `curl` complets sur les 6 routes (200, 302, 404, 405) et sur les erreurs de formulaire
- **Apprentissage (une phrase, avec vos mots)** : `ob_start()` et `ob_get_clean()` permettent de capturer le HTML d'un gabarit dans `$contenu` avant de l'injecter proprement dans `layout.php`, sans répéter le header ni le footer.

### Échange n° 3

- **Partie / niveau** : Partie 6 (défi B) / niveau 3 (défi)
- **Essai seul avant le prompt (durée, résultat)** : ~15 min — brouillon du principe flash avec `$_SESSION['flash']` (écriture avant redirection puis `unset()` après lecture)
- **Prompt envoyé** : demander un brouillon propre pour les messages flash via session PHP et vérifier où appeler `session_start()` et la lecture du message sans polluer les gabarits
- **Réponse retenue (résumé)** : `session_start()` en tête de `public/index.php`, deux fonctions `flash_definir()` et `flash_lire()` dans `src/helpers.php`, appel de `flash_lire()` dans `vue()` pour passer `$flash` à `layout.php` (le gabarit reste sans accès direct à `$_SESSION`), bandeau Bootstrap fermable et échappé avec `e()`
- **Réponse rejetée ou modifiée, avec la raison** : j'ai ajouté un message `'info'` pour le cas où un prêt est déjà retourné (au lieu de rediriger silencieusement) et un message `'danger'` si la transaction échoue
- **Vérification effectuée (documentation, test, relecture du code)** : `php -l` sur les 4 fichiers modifiés, test `curl` avec cookie de session sur prêt, retour et double retour (message présent au 1er GET, absent après F5), vérification que `layout.php` n'utilise pas `$_SESSION`
- **Apprentissage (une phrase, avec vos mots)** : pour qu'un message survive à une redirection `302` et ne s'affiche qu'une seule fois, on le stocke en session avant `rediriger()` puis on le lit et on le supprime avec `unset()` dans `vue()`.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact                                                                                                          | Cause trouvée                                                         | Correction                                                                                            | Comment l'éviter                                                                                                 |
| ------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------- |
| `Warning: session_start(): open(C:\xampp\tmp\sess_..., O_RDWR) failed: Permission denied (13)` (`public/index.php` ligne 2) | le runner de test n'avait pas le droit d'écrire dans `C:\xampp\tmp` | dossier temporaire passé avec `-d session.save_path=...` pendant le test `curl` (puis supprimé) | vérifier les droits d'écriture du dossier de sessions ou configurer `session.save_path` selon l'environnement |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B — Message de confirmation (flash) via session PHP
- **Démarche suivie** : ajout de `session_start()` dans `public/index.php`, de `flash_definir()` et `flash_lire()` dans `src/helpers.php` (`unset($_SESSION['flash'])` à la lecture), passage de `$flash` au `layout.php` depuis `vue()` pour que le gabarit ne lise pas `$_SESSION`, affichage d'une alerte Bootstrap fermable et échappée avec `e()`. Appels ajoutés dans `action_enregistrer()` (« Prêt enregistré. ») et `action_retour()` (« Retour enregistré. », « Ce prêt était déjà retourné. », erreur).
- **Résultat** (captures dans `journal/seance-03/captures/`) : testé dans le navigateur et avec `curl` — `defi-b-flash-pret.png` (`/equipements/1` avec le bandeau vert « Prêt enregistré. » et le badge `Prêté`), `defi-b-apres-f5.png` (même page après F5 : le bandeau a disparu, le prêt reste affiché), `defi-b-flash-retour.png` (bandeau vert « Retour enregistré. », badge repassé à `Disponible` et bouton `Emprunter` réapparu), plus `liste-url-propre.png` (`/equipements` sans `.php`) et `erreur-404.png` (`/equipements/90` dans le layout).
- **Limites constatées** : un seul message flash à la fois (le second écrase le premier s'il y en a deux avant la redirection) ; pas de protection CSRF ni de régénération d'ID de session ; la session stocke sur disque côté serveur (`session.save_path`).

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

c'est le fait que toutes les requêtes passent par un seul fichier PHP (`public/index.php`), qui appelle ensuite le routeur et la bonne action. En séance 2, chaque page était un fichier séparé (`liste.php`, `detail.php`, `formulaire.php`...), donc il fallait répéter la connexion, les inclusions du header/footer et les contrôles partout.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

parce que le serveur sert directement tout ce qui se trouve dans sa racine web. En n'exposant que `public/` (`index.php` et le CSS), personne ne peut accéder directement aux fichiers sensibles comme la base `data/pret.sqlite`, le code PHP dans `src/` ou les gabarits dans `templates/`.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

`$_SERVER['REQUEST_URI']` contient l'adresse demandée après le nom de domaine, avec la query string (ex. `/equipements/3?q=cam`). On isole le chemin avec `parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)`, puis on retire la barre finale avec `rtrim($chemin, '/')` (en gardant `/` tel quel).

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

404 veut dire que l'adresse (le chemin) n'existe pas du tout dans la table des routes. 405 veut dire que le chemin existe bien, mais pas pour la méthode HTTP utilisée (par exemple un `POST` sur `/equipements` ou un `GET` sur `/prets/3/retour`).

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

`ob_start()` démarre la mise en tampon : au lieu d'envoyer tout de suite le HTML du gabarit au navigateur, PHP le garde en mémoire. `ob_get_clean()` récupère tout ce HTML dans la variable `$contenu` et ferme le tampon, pour que `layout.php` puisse l'afficher au milieu de la page.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

toutes les actions et fonctions utilitaires sont globales sans structure par classes ou contrôleurs. Et les requêtes SQL sont écrites directement dans `src/actions.php` au milieu de la logique métier et de la validation.

---

## 9. Bilan

- **Une notion maintenant claire** : le point d'entrée unique (`public/index.php`), le routage par table de routes et la distinction entre `404` et `405`
- **Une notion encore floue** : les expressions régulières un peu plus complexes et la gestion des sessions PHP côté serveur (`session.save_path`, sécurité)
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `src/helpers.php` ligne 47 `extract($donnees, EXTR_SKIP);`
- **Part du travail assistée par l'IA** (estimation en %) : ~35 %
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. toutes les actions et fonctions utilitaires sont globales, sans classes ni contrôleurs
  2. les requêtes SQL sont écrites directement dans `src/actions.php` au milieu de la logique métier
  3. la validation du formulaire et la gestion des erreurs sont mélangées dans `action_enregistrer()` et il n'y a pas encore de protection CSRF sur les formulaires POST
- **Question à poser en début de séance 4** : comment organiser le code en objets / classes pour sortir les requêtes SQL de `actions.php` ?

### Niveau perçu après la séance

| Compétence                                             | 1  | 2  | 3  | 4  |
| ------------------------------------------------------- | -- | -- | -- | -- |
| Lire une requête HTTP (méthode, chemin)               | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple               | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers                 | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web                  | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [X] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-03/` du dépôt public
- [X] Captures dans `journal/seance-03/captures/`
- [X] Sources placées dans `seance-03/`, commits poussés
- [X] Tag `seance-03` créé et poussé
