# Journal de la séance 1 : HTML, CSS et Bootstrap

|                                |                                                |
| ------------------------------ | ---------------------------------------------- |
| **Numéro ETU**          | ETU003109                                      |
| **Nom et prénom**       | CHRISTODOULOU Princella Océane                |
| **Date**                 | 22/12/2026                                     |
| **Durée réelle**       | ~1 h 45                                        |
| **Dépôt public**       | https://github.com/Oceane3109/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md`     |
| **Dernier commit**       | commit de clôture — voir le tag `seance-01` |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                          | 1  | 2  | 3  | 4  |
| ------------------------------------ | -- | -- | -- | -- |
| Structure d'une page HTML            | ☐ | ☒ | ☐ | ☐ |
| Formulaire HTML                      | ☐ | ☒ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap                     | ☒ | ☐ | ☐ | ☐ |
| Tests responsive                     | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure  | Partie | Actions réalisées                                                                                                                                                                                                       | Difficulté rencontrée                                                                                                                                                              | Solution trouvée                                                                                                         |
| ------ | ------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------- |
| 10h00  | 1      | Squelette sémantique complété dans liste.html (header, nav, main, footer), tableau avec thead/tbody, 3 équipements ajoutés dont un « Prêté » et un « En panne »                                                | Confusion entre p et main pour le conteneur du contenu                                                                                                                               | main = conteneur principal de la page, p = simple paragraphe ; corrigé après relecture                                  |
| 10h20  | 2      | formulaire.html : squelette de page complet repris, attributs complétés (name, type email, type date, submit), options du select alignées sur les équipements, tests de validation native                             | type="mail" n'existe pas (le navigateur retombe sur text), squelette de page oublié au premier jet                                                                                  | type="email" + même squelette que liste.html ; validation native et focus des labels testées                            |
| 10h35  | 3      | Bootstrap 5.3 ajouté sur les deux pages : navbar avec marque + burger, container, tableau rayé avec survol, badges colorés sur les états, boutons Voir en contour bleu, form-select, dates côte à côte en col-md-6 | j'avais mis nav-pills mais ça ne faisait ni burger ni marque, striped-columns rayait les colonnes au lieu des lignes, et j'avais utilisé des classes de bouton qui n'existent pas | navbar navbar-expand-md, table-striped table-hover, badges text-bg-success/warning/danger, btn btn-sm btn-outline-primary |
| 10h55  | 4      | captures en mode appareil (F12) à 360, 768 et 1280 px pour les deux pages, rangées dans journal/seance-01/captures/                                                                                                     | il faut taper la largeur à la main dans le champ de dimensions                                                                                                                      | 6 PNG générés ; j'en ai profité pour vérifier le burger à 360 px et les dates côte à côte à 768 px              |
| 11h10  | 5      | detail.html fait d'après la maquette : même nav/footer, lien ← retour, card avec la réf, le badge Disponible, la salle et le bouton Emprunter vers le formulaire, historique en list-group                            | la maquette ne donnait pas les classes à utiliser                                                                                                                                   | card pour le bloc encadré, list-group pour l'historique, même badge que dans la liste                                   |
| 11h 30 | 6      | défi B : couleurs ITU mises dans style.css via les variables de Bootstrap                                                                                                                                                | les badges changeaient bien mais pas les boutons — ils ont leurs propres variables                                                                                                  | :root pour --bs-primary-rgb / --bs-success-rgb + --bs-btn-* sur .btn-primary et .btn-outline-primary                      |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse :
> le meta viewport dit au téléphone d'utiliser la vraie largeur de l'écran au lieu de rétrécir la page comme sur un ordi — sinon le responsive marche pas. thead/tbody c'est pour séparer les titres des données, c'est plus propre et ça permet de cibler chaque zone en css ou js.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse :
> `id` sert à repérer l'élément dans la page (pour le `for` du label, le css, le js). `name` c'est la clé sous laquelle la valeur part vers le serveur quand on envoie le formulaire — donc c'est name qui servira à php en séance 2 ($_POST['...']).

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : elle se replie en bouton burger en dessous de 768 px, le seuil md de Bootstrap. C'est la classe navbar-expand-md qui décide : expand-md = la barre se déplie à partir de md, repliée en dessous.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Parties 1-2 / guidé
- **Essai seul avant le prompt** (durée, résultat) : ~15 min, trous et questions rédigés seule, puis demande de vérification
- **Prompt envoyé** : « relis la partie 1 du TP et dis-moi si mes réponses aux trous sont correctes », « explique le rôle de meta viewport »
- **Réponse retenue** (résumé) : corrections p → main et type mail → email ; explications de meta viewport
- **Réponse rejetée ou modifiée**, avec la raison : explications reformulées avec mes mots plutôt que copiées, pour répondre au format attendu
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : validateur local html-validate (0 erreur), tests navigateur (champ vide, e-mail sans @, focus des labels)
- **Apprentissage** (une phrase, avec vos mots) : name est la clé lue par le serveur alors que id ne sert que dans la page

### Échange n° 2

- **Partie / niveau** : Mise en place + validation / guidé
- **Essai seul avant le prompt** : dépôt GitHub créé seule ; validator.w3.org et validator.nu essayés
- **Prompt envoyé** : « les deux validateurs en ligne renvoient 503 et 502 — quelle alternative pour valider ? »
- **Réponse retenue** : repli sur npx html-validate en local
- **Réponse rejetée ou modifiée** : proposition d'installer gh CLI non suivie, l'interface web suffisait
- **Vérification effectuée** : git log et git status pour le dépôt ; html-validate --fix puis revalidation sans erreur
- **Apprentissage** : un commit est local, le push en envoie une copie au distant ; une erreur 503 vient du site, pas du fichier

### Échange n° 3

- **Partie / niveau** : Parties 3-5 et défi B / semi-guidé
- **Essai seul avant le prompt** : navbar et tableau tentés seule (nav-pills, striped-columns) ; maquette du détail lue
- **Prompt envoyé** : « relis ma navbar et mon tableau, dis-moi quelles classes bootstrap il faut », « comment changer la couleur primaire de bootstrap proprement ? »
- **Réponse retenue** : navbar navbar-expand-md, table-striped table-hover, badges text-bg-*, btn-outline-primary ; variables CSS pour la charte
- **Réponse rejetée ou modifiée** : code retapé à la main au lieu de copié, pour garder ma structure
- **Vérification effectuée** : captures à 360/768/1280 px, revalidation html-validate sur les 3 pages
- **Apprentissage** : les utilitaires Bootstrap lisent des variables CSS (--bs-*-rgb) mais les boutons ont leurs propres --bs-btn-*

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message                                        | Cause trouvée                                            | Correction                                                  | Comment l'éviter                                                            |
| ----------------------------------------------------------- | --------------------------------------------------------- | ----------------------------------------------------------- | ---------------------------------------------------------------------------- |
| validator.w3.org erreur 503 puis validator.nu erreur 502    | Panne des services de validation en ligne                 | Validation en local avec npx html-validate                  | Garder un validateur local en solution de secours                            |
| no-trailing-whitespace dans liste.html                      | Espaces en fin de ligne laissés par le copier-coller     | npx html-validate --fix                                     | Relire le fichier après un collage                                          |
| type="mail" accepte n'importe quel texte                    | Ce type n'existe pas, le navigateur retombe sur type text | type="email"                                                | Vérifier les types d'input dans la documentation (MDN)                      |
| Tous les boutons Voir affichent la page du vidéoprojecteur | detail.html est statique, le contenu est écrit en dur    | normal pour ce TP ; en séance 2 php fera detail.php?id=... | passer l'équipement en paramètre d'URL plutôt qu'une page par équipement |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B — charte ITUniversity
- **Démarche suivie** : mettre les couleurs ITU dans les variables CSS de Bootstrap dans style.css au lieu de surcharger les classes ; au début les boutons ne bougeaient pas, il a fallu redéfinir aussi leurs variables --bs-btn-*
- **Résultat** (captures dans `journal/seance-01/captures/`) : badges Disponible en vert ITU (76B729), boutons et liens en bleu ITU (222E76)
- **Limites constatées** : seul le primaire et le succès sont changés, le reste de la charte reste celle de Bootstrap

Pour le défi C (Tailwind), complétez la comparaison :

| Critère                                    | Bootstrap | Tailwind |
| ------------------------------------------- | --------- | -------- |
| Nombre de classes sur la page liste         |           |          |
| Lisibilité du HTML                         |           |          |
| Rapidité pour obtenir un premier résultat |           |          |
| Liberté de personnalisation                |           |          |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> `header` regroupe l'en-tête de la page ;
> `nav` marque le bloc de navigation ;
> `main` contient le contenu principal unique de la page ;
> `footer` contient le pied de page.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> quand le `for` du label correspond à l'`id` du champ, un clic sur le label donne le focus au champ (zone cliquable plus grande) et les lecteurs d'écran savent quoi annoncer.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> à 500 px on est sous le seuil md (768 px) donc la colonne repasse en pleine largeur et les deux blocs s'empilent ; à 900 px le seuil est dépassé, chaque col fait 6/12 = la moitié de la ligne, donc côte à côte.

**4. Différence entre `container` et `container-fluid`**

> `container` centre le contenu avec une largeur max par palier ; `container-fluid` prend toute la largeur de l'écran.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> style.css est chargé après bootstrap dans le head, donc à sélecteur égal c'est la dernière règle qui gagne — la mienne.

**6. Intérêt et coût d'un framework CSS**

> C'est tres rapide pour obtenir quelque chose de propre et responsive ; en contrepartie ça fait des sites similaires et il faut apprendre toutes les classes.

---

## 7. Bilan

- **Une notion maintenant claire** : la grille bootstrap (`row` + `col-md-6`) et l'histoire des seuils, ça a du sens maintenant
- **Une notion encore floue** : comment le navigateur choisit entre deux règles css (ordre de chargement vs poids du sélecteur)
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `liste.html` l.15 — `data-bs-toggle="collapse" data-bs-target="#menu"`, je vois que ça relie le bouton au menu mais le mécanisme derrière est flou
- **Part du travail assistée par l'IA** (estimation en %) : environ 30 %
- **Question à poser en début de séance 2** : comment php récupère les valeurs `name` du formulaire (`$_POST`) ?

### Niveau perçu après la séance

| Compétence                          | 1  | 2  | 3  | 4  |
| ------------------------------------ | -- | -- | -- | -- |
| Structure d'une page HTML            | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML                      | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap                     | ☐ | ☐ | ☒ | ☐ |
| Tests responsive                     | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [X] Pages validées sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-01/` du dépôt public
- [X] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [X] Sources placées dans `seance-01/`, commits poussés
- [X] Tag `seance-01` créé et poussé
