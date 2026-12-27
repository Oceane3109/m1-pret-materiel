<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$erreurs = [];
$valeurs = [
    'emprunteur'  => '',
    'email'       => '',
    'equipement'  => '',
    'date_sortie' => '',
    'date_retour' => '',
    'remarques'   => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($valeurs) as $champ) {
        $valeurs[$champ] = trim((string) ($_POST[$champ] ?? ''));
    }

    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = 'Le nom de l\'emprunteur est obligatoire.';
    }

    if ($valeurs['email'] === '') {
        $erreurs[] = 'L\'e-mail est obligatoire.';
    } elseif (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'L\'e-mail est invalide.';
    }

    if ($valeurs['date_sortie'] === '') {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }

    if ($valeurs['date_retour'] === '') {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    } elseif ($valeurs['date_sortie'] !== '' && $valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la sortie.';
    }

    if ($valeurs['equipement'] === '') {
        $erreurs[] = 'Choisissez un équipement.';
    } else {
        $stmt = $pdo->prepare('SELECT id, etat FROM equipements WHERE id = ?');
        $stmt->execute([(int) $valeurs['equipement']]);
        $equipement = $stmt->fetch();
        if ($equipement === false) {
            $erreurs[] = 'Équipement inexistant.';
        } elseif ($equipement['etat'] !== 'Disponible') {
            $erreurs[] = 'Cet équipement n\'est pas disponible.';
        }
    }

    if ($erreurs === []) {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                (int) $valeurs['equipement'],
                $valeurs['emprunteur'],
                $valeurs['email'],
                $valeurs['date_sortie'],
                $valeurs['date_retour'],
                $valeurs['remarques'] === '' ? null : $valeurs['remarques'],
            ]);

            $stmt = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
            $stmt->execute(['Prêté', (int) $valeurs['equipement']]);

            $pdo->commit();
            header('Location: detail.php?id=' . (int) $valeurs['equipement']);
            exit;
        } catch (Throwable $e) {
            $pdo->rollBack();
            $erreurs[] = 'Une erreur est survenue lors de l\'enregistrement.';
        }
    }
} else {
    $valeurs['equipement'] = (string) (int) ($_GET['equipement'] ?? 0);
}

$equipements = $pdo
    ->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")
    ->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Nouveau prêt | Prêt de matériel</title>
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md navbar-light bg-light">
      <div class="container-fluid">
        <h1 class="mb-0"><a class="navbar-brand" href="index.php">Prêt de matériel</a></h1>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="liste.php">Équipements</a></li>
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h2>Nouveau prêt</h2>

    <?php if ($erreurs !== []): ?>
      <div class="alert alert-danger">
        <p class="mb-1"><strong>Le formulaire contient des erreurs :</strong></p>
        <ul class="mb-0">
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="formulaire.php" method="post">

      <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
      <input class="form-control" type="text" id="emprunteur" name="emprunteur" value="<?= e($valeurs['emprunteur']) ?>">

      <label class="form-label" for="email">E-mail</label>
      <input class="form-control" type="email" id="email" name="email" value="<?= e($valeurs['email']) ?>">

      <label class="form-label" for="equipement">Équipement</label>
      <select class="form-select" id="equipement" name="equipement">
        <option value="">— Choisir un équipement —</option>
        <?php foreach ($equipements as $eq): ?>
          <option value="<?= (int) $eq['id'] ?>" <?= (int) $valeurs['equipement'] === (int) $eq['id'] ? 'selected' : '' ?>>
            <?= e($eq['reference'] . ' — ' . $eq['designation']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <div class="row">
        <div class="col-md-6">
          <label class="form-label" for="date_sortie">Date de sortie</label>
          <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($valeurs['date_sortie']) ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label" for="date_retour">Retour prévu</label>
          <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($valeurs['date_retour']) ?>">
        </div>
      </div>

      <label class="form-label" for="remarques">Remarques</label>
      <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>

      <button type="submit" class="btn btn-primary mt-3">Enregistrer le prêt</button>
    </form>
  </main>

  <footer class="text-center text-muted mt-5 border-top pt-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>