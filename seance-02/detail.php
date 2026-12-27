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
        'SELECT id, emprunteur, date_sortie, date_retour_prevue, date_retour_effective, remarques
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

$nav_active = 'liste';
?>
<?php require __DIR__ . '/inc/header.php'; ?>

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
              <?php if ($pret['date_retour_effective'] === null): ?>
                <form method="post" action="retour.php" class="d-inline ms-2">
                  <input type="hidden" name="pret" value="<?= (int) $pret['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer le retour</button>
                </form>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    <?php endif; ?>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>