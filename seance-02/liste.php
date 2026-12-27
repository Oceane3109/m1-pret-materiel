<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

$classes_etat = [
    'Disponible' => 'text-bg-success',
    'Prêté'      => 'text-bg-warning',
    'En panne'   => 'text-bg-danger',
];

$titre = 'Équipements';
$nav_active = 'liste';
?>
<?php require __DIR__ . '/inc/header.php'; ?>

  <main class="container my-4">
    <h2>Équipements</h2>
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($equipements)): ?>
          <tr><td colspan="4" class="text-center">Aucun équipement</td></tr>
        <?php else: ?>
          <?php foreach ($equipements as $eq): ?>
            <tr>
              <td><?= e($eq['reference']) ?></td>
              <td><?= e($eq['designation']) ?></td>
              <td><span class="badge <?= $classes_etat[$eq['etat']] ?? 'text-bg-secondary' ?>"><?= e($eq['etat']) ?></span></td>
              <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>