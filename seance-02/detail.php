<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$stmt->execute([$id]);
$equipement = $stmt->fetch();

$prets = [];
if ($equipement !== false) {
    $stmt = $pdo->prepare(
        'SELECT emprunteur, date_sortie, date_retour_prevue, date_retour_effective, remarques
         FROM prets
         WHERE equipement_id = ?
         ORDER BY date_sortie DESC, id DESC'
    );
    $stmt->execute([$id]);
    $prets = $stmt->fetchAll();
} else {
    http_response_code(404);
}

$classes_etat = [
    'Disponible' => 'text-bg-success',
    'Prêté'      => 'text-bg-warning',
    'En panne'   => 'text-bg-danger',
];

$titre = $equipement !== false
    ? $equipement['reference'] . ' · ' . $equipement['designation']
    : 'Équipement introuvable';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title><?= e($titre) ?> | Prêt de matériel</title>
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
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="liste.php">Équipements</a></li>
            <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <a class="d-inline-block mb-3" href="liste.php">← Retour à la liste</a>

    <?php if ($equipement === false): ?>
      <div class="alert alert-danger">
        Équipement introuvable (id=<?= $id ?>). Vérifiez le lien ou <a href="liste.php">retournez à la liste</a>.
      </div>
    <?php else: ?>
      <div class="card">
        <div class="card-body">
          <h2 class="card-title h4 mb-3">
            <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
            <span class="badge <?= $classes_etat[$equipement['etat']] ?? 'text-bg-secondary' ?>"><?= e($equipement['etat']) ?></span>
          </h2>
          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a class="btn btn-primary" href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
          <?php endif; ?>
        </div>
      </div>

      <h2 class="h5 mt-4">Historique des prêts</h2>
      <?php if ($prets === []): ?>
        <p class="text-muted">Aucun prêt enregistré pour cet équipement.</p>
      <?php else: ?>
        <ul class="list-group">
          <?php foreach ($prets as $pret): ?>
            <?php $retour = $pret['date_retour_effective'] ?? $pret['date_retour_prevue']; ?>
            <li class="list-group-item">
              <?= e($pret['emprunteur']) ?> · du <?= date('d/m/Y', strtotime($pret['date_sortie'])) ?>
              au <?= date('d/m/Y', strtotime($retour)) ?>
              <?= $pret['date_retour_effective'] !== null ? '(retour effectif)' : '(retour prévu)' ?>
              <?php if ($pret['remarques'] !== null && $pret['remarques'] !== ''): ?> — <?= e($pret['remarques']) ?><?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    <?php endif; ?>
  </main>

  <footer class="text-center text-muted mt-5 border-top pt-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>