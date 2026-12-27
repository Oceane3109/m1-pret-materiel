# Journal de la séance 2 : PHP à l'ancienne et SQLite

|                                      |                                                |
| ------------------------------------ | ---------------------------------------------- |
| **Numéro ETU**                | ETU003109                                      |
| **Nom et prénom**             | CHRISTODOULOU Princella Océane                |
| **Date**                       | 27/12/2026                                     |
| **Durée réelle**             | ~2 h 30                                        |
| **Dépôt public**             | https://github.com/Oceane3109/m1-pret-materiel |
| **Chemin de ce journal**       | `journal/seance-02/journal-seance-02.md`     |
| **Dernier commit**             | d21c4cc (seance-02)                                |
| **Système et version de PHP** | Windows / PHP 8.2.12 (cli) ZTS, pdo_sqlite     |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                             | 1  | 2  | 3  | 4  |
| --------------------------------------- | -- | -- | -- | -- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☒ | ☐ | ☐ |
| Connexion et requêtes avec PDO         | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées                   | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST         | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS             | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                                                              | Difficulté rencontrée                                                                  | Solution trouvée                                                                                                                    |
| ----- | ------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------ |
| 11h35 | 1      | schema.sql (2 tables + contraintes + données), inc/db.php (connexion PDO + fonction e()), init.php — base créée : 4 équipements, script testé 2 fois                                                                                                                       | rien de bloquant, les trous étaient guidés                                             | le DROP TABLE en tête de schema.sql rend init.php rejouable sans erreur                                                             |
| 12h20 | 2      | liste.php : bloc PHP en tête (connexion + SELECT ORDER BY reference), tbody en foreach avec e() partout, badge dynamique selon l'état, message « Aucun équipement » si vide, liens nav passés en .php                                                                      | fallut trouver comment colorer le badge selon l'état lu en base                         | tableau $classes_etat (état → classe bootstrap) avec ?? 'text-bg-secondary' en secours                                             |
| 12h45 | 3      | formulaire.php complet : même page GET/POST, select des équipements Disponibles lu en base, préselection via ?equipement=, validation serveur (nom, e-mail, dates, équipement dispo), transaction INSERT+UPDATE, redirect vers liste.php, valeurs conservées et échappées | la validation côté serveur demande de tout refaire même si le html a déjà required  | tout vérifier en php avec $erreurs[] et ne plus compter sur le navigateur ; transaction pour que prêt + état soient inséparables |
| 13h00 | 4      | detail.php dynamique : id via GET, requêtes préparées, 404 + message si inexistant, historique trié récent d'abord avec date de retour effective, bouton Emprunter seulement si Disponible ; redirect de formulaire.php passée à detail.php?id=                           | la maquette séance 1 affichait salle/année qui n'existent pas en base                  | carte alimentée par la base, historique en list-group comme avant mais rempli par une requête sur prets filtrée par equipement_id |
| 13h20 | 5      | inc/header.php + inc/footer.php créés ; liste, formulaire, detail et index les utilisent via $titre et $nav_active ; index.php est passé d'une page vide à une page d'accueil                                                                                                | le titre et le lien actif de nav doivent changer selon la page sans dupliquer le fichier | variables $titre/$nav_active définies avant le require, header.php les lit avec ?? pour les valeurs par défaut                    |
| 13h45 | 6      | recherche q ajoutée à liste.php : d'abord concaténée (faille reproduite, ' OR '1'='1 renvoie les 4 équipements), puis corrigée en requête préparée ; XSS : e() retiré sur l'emprunteur, prêt enregistré, alerte exécutée, e() remis                                | le payload ' OR '1'='1 semblait ne rien changer à cause d'un mauvais comptage           | vérifié en CLI que la concaténation renvoyait bien les 4 lignes, puis requête préparée = 0 ligne pour le même payload         |
| 14h00 | 7      | défi A : bouton « Enregistrer le retour » sur les prêts en cours dans detail.php, retour.php n'accepte que POST (405 sinon), transaction UPDATE prets + equipements, redirect vers la fiche | date('Y-m-d') en SQL renvoyait NULL sous SQLite, le bouton restait affiché | date calculée en PHP et passée en paramètre de la requête préparée |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :
> à la première exécution init.php crée le dossier data/ et la base avec les 4 équipements ; à la seconde il fait DROP TABLE puis recrée tout, donc même résultat — le script est rejouable. ERRMODE_EXCEPTION fait que PDO lève une exception PHP dès qu'une requête échoue au lieu de renvoyer false silencieusement, donc les erreurs SQL remontent tout de suite. Le .sqlite n'est pas versionné parce que c'est de la donnée recréée par init.php et propre à chaque machine — le versionner créerait des conflits entre postes.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :
> `<?= ... ?>` c'est juste le raccourci pour `<?php echo ... ?>`, plus court pour afficher une valeur dans le html. le `(int)` force la valeur en entier avant de la mettre dans l'url — ça nettoie la sortie et évite qu'une chaîne bizarre se retrouve dans le href.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :
> après l'enregistrement on est redirigé vers la fiche de l'équipement, donc F5 recharge cette page — pas de nouvel enregistrement. Sans la redirection, F5 renverrait le même POST et le navigateur proposerait de le renvoyer, ce qui créerait un doublon de prêt. c'est le pattern Post/Redirect/Get.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :
> environ 35 lignes par page (head + navbar + footer) × 3 pages, soit ~100 lignes dupliquées. include affiche un warning et continue si le fichier manque, require fait une erreur fatale et arrête le script — d'où require pour les fichiers indispensables. ce qui est fragile : header.php dépend de $titre et $nav_active définies avant l'include, rien n'oblige une page à les fournir — si une page les oublie ou les écrase, le header casse sans erreur visible.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :
> non, les deux protections ne sont pas interchangeables. la requête préparée protège la couche SQL : les valeurs sont traitées comme des données, jamais comme du code — mais elle ne protège pas l'affichage, un nom contenant `<script>` passerait la requête préparée puis s'exécuterait dans le navigateur. l'échappement HTML protège la couche affichage : le texte saisi est montré comme du texte — mais il ne protège pas la requête, une quote dans une concaténation casse le SQL même si la valeur serait bien affichée. il faut les deux, chacune à sa couche.

---

## 3. Tests du formulaire (partie 3)

| Test                                                                                    | Résultat observé                                                                   | Conforme au cahier des charges ? |
| --------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------ | -------------------------------- |
| Formulaire vide                                                                         | alerte listant les 5 erreurs (nom, e-mail, dates, équipement), champs vides         | oui                              |
| E-mail invalide                                                                         | erreur « e-mail invalide », les autres valeurs saisies restent dans le formulaire  | oui                              |
| Retour antérieur à la sortie                                                          | erreur « le retour prévu ne peut pas être antérieur à la sortie »              | oui                              |
| Prêt valide : prêt enregistré, état de l'équipement modifié                       | redirect vers detail.php?id=..., l'équipement passe à « Prêté » (badge orange) | oui                              |
| Actualisation (F5) après enregistrement                                                | retour sur detail.php?id=..., aucun doublon de prêt                                 | oui                              |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | erreur « cet équipement n'est pas disponible » (id=2 forcé)                      | oui                              |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
  `$equipements = $pdo->query("SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference")->fetchAll();`
- **Recherche normale** (valeur saisie et résultat) : `q=vidéo` → 1 équipement affiché (VP-001)
- **Recherche `' OR '1'='1`** : requête obtenue `... WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`, résultat affiché : les 4 équipements au lieu d'une recherche filtrée. explication : la quote de la charge utile ferme la chaîne LIKE, le `OR '1'='1'` ajoute une condition toujours vraie → le WHERE devient vrai pour toutes les lignes, le filtre est contourné
- **Correction appliquée** (copiez la ligne de code) :
  `$stmt = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference"); $stmt->execute(['%' . $q . '%']); $equipements = $stmt->fetchAll();`
- **Résultat après correction** : `q=vidéo` → 1 équipement ; `q=' OR '1'='1` → 0 équipement, la charge utile est traitée comme une chaîne littérale

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>` (detail.php, historique des prêts)
- **Valeur enregistrée** : `<script>alert('XSS')</script>` comme nom d'emprunteur d'un prêt sur VP-001
- **Comportement observé dans la page** : la balise `<script>` apparaît brute dans le HTML source, le navigateur l'interprète et exécute le JavaScript → alerte « XSS » affichée
- **Explication** : sans `e()`, la valeur lue en base est injectée telle quelle dans le HTML ; le navigateur ne distingue pas données et code, il exécute la balise
- **Correction appliquée et résultat** : remise de `<?= e($pret['emprunteur']) ?>` → le même prêt affiche `&lt;script&gt;alert('XSS')&lt;/script&gt;` en texte, plus d'alerte

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3 / semi-guidé
- **Essai seul avant le prompt** (durée, résultat) : cahier des charges décortiqué, validation et transaction implémentées avant de demander une relecture
- **Prompt envoyé** : « relis mon formulaire.php, est-ce que ça couvre tout le cahier des charges ? », « compare : afficher les erreurs une par une ou toutes dans une alerte ? »
- **Réponse retenue** (résumé) : validation de mon approche, alerte groupée listant toutes les erreurs, conservation de la saisie dans les champs
- **Réponse rejetée ou modifiée**, avec la raison : aucune, les pistes proposées correspondaient à ce que j'avais prévu
- **Vérification effectuée** : php -l, les 6 tests navigateur du TP, select vérifié ne proposant que les Disponibles
- **Apprentissage** : une alerte qui liste toutes les erreurs évite à l'utilisateur de corriger champ par champ

### Échange n° 2

- **Partie / niveau** : Partie 5 / guidé
- **Essai seul avant le prompt** (durée, résultat) : ~10 min — refactorisation tentée seule, duplication head/navbar/footer repérée, inc/header.php et inc/footer.php créés, les 3 pages + index.php convertis
- **Prompt envoyé** : « vérifie ma factorisation, j'ai un doute sur include/require et le partage de variables entre fichiers »
- **Réponse retenue** (résumé) : vérification du code, quelques petites corrections — ?? pour les valeurs par défaut dans header.php, require pour les fichiers critiques
- **Réponse rejetée ou modifiée**, avec la raison : aucune
- **Vérification effectuée** : php -l sur tous les fichiers, les 4 pages répondent 200, detail.php?id=999 renvoie toujours 404
- **Apprentissage** : le header sait quel lien surligner grâce à $nav_active envoyé par chaque page ; sans $titre le ?? affiche le titre par défaut ; require est choisi car sans le fichier le site ne peut pas fonctionner

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| ---------------------- | -------------- | ---------- | ----------------- |
| bouton « Enregistrer le retour » toujours affiché après POST, prêt sans date_retour_effective | `date('Y-m-d')` n'est pas un format valide pour la fonction `date()` de SQLite → retournait NULL | `date('Y-m-d')` calculé en PHP, passé en paramètre : `$stmt->execute([date('Y-m-d'), $pret_id])` | ne pas utiliser les fonctions de date SQL de SQLite comme en MySQL, calculer en PHP |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A — Retour de prêt
- **Démarche suivie** : ajout de `id` au SELECT des prêts dans detail.php, bouton « Enregistrer le retour » (form POST) affiché uniquement quand `date_retour_effective` est NULL ; retour.php refuse le GET (405), vérifie que le prêt existe et n'est pas déjà retourné, puis en transaction met `date_retour_effective` à la date du jour et remet l'équipement à « Disponible », avant de rediriger vers la fiche
- **Résultat** (captures dans `journal/seance-02/captures/`) : `defi-a-avant.png` (bouton « Enregistrer le retour » visible sur le prêt en cours de Hery), `defi-a-apres.png` (après clic : « (retour effectif) », badge « Disponible », bouton Emprunter réapparu)
- **Limites constatées** : la date de retour est toujours la date du jour, pas de choix de date ; si deux prêts en cours existaient sur le même équipement (donnée incohérente), les deux boutons seraient proposés

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

GET pour afficher un élément précis par exemple get matériel avec id 5 (dans la base ou en local). POST pour envoyer au serveur par exemple le mail entré sur le formulaire.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

la requête préparée sépare la requête SQL des données donc les valeurs sont traitées comme du texte jamais comme du code SQL. ça évite l'injection SQL comme ' OR '1'='1. avec une concaténation la saisie utilisateur est mélangée à la requête et peut la modifier.

**3. Rôle de `htmlspecialchars`, et faille évitée**

htmlspecialchars transforme les caractères spéciaux HTML en entités comme &lt; et &gt;. ça évite la faille XSS : si un utilisateur envoie <script>alert('XSS')</script> il est affiché comme du texte et pas exécuté par le navigateur.

**4. Pourquoi rediriger après un POST réussi ?**

pour éviter le double envoi du formulaire si l'utilisateur actualise (F5). sans redirection F5 renverrait le même POST et créerait un doublon. c'est le pattern Post/Redirect/Get.

**5. Différence entre `include` et `require`**

include affiche un warning et continue si le fichier manque. require fait une erreur fatale et arrête le script. on utilise require pour les fichiers indispensables comme header footer db car sans eux le site ne peut pas fonctionner.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

chaque page contient la logique métier et l'HTML mélangés donc difficile à tester ou à réutiliser. la connexion à la base est refaite dans chaque fichier donc duplication et pas de gestion centralisée des erreurs.

---

## 9. Bilan

- **Une notion maintenant claire** : différence entre include et require
- **Une notion encore floue** : les transactions PDO (commit/rollBack)
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : retour.php ligne 23 `$pdo->beginTransaction()`
- **Part du travail assistée par l'IA** (estimation en %) : 25 %
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. la connexion à la base est refaite dans chaque fichier (déjà factorisée dans inc/db.php mais pas utilisée partout)
  2. la validation des formulaires est dupliquée entre formulaire.php et retour.php
  3. l'échappement e() est parfois oublié dans les nouvelles lignes ajoutées
- **Question à poser en début de séance 3** : comment organiser le code pour éviter de mélanger logique métier et HTML ?

### Niveau perçu après la séance

| Compétence                             | 1  | 2  | 3  | 4  |
| --------------------------------------- | -- | -- | -- | -- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO         | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées                   | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST         | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS             | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-02/` du dépôt public
- [X] Captures dans `journal/seance-02/captures/`
- [X] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [X] Tag `seance-02` créé et poussé
