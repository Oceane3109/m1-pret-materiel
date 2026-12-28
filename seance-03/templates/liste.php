<h2>Équipements</h2>
<form method="get" action="<?= e(url('/equipements')) ?>" class="row g-2 mb-3">
  <div class="col-auto">
    <input type="search" class="form-control" name="q" placeholder="Rechercher une désignation" value="<?= e($q) ?>">
  </div>
  <div class="col-auto">
    <button type="submit" class="btn btn-outline-primary">Rechercher</button>
  </div>
</form>
<table class="table table-striped table-hover">
  <thead>
    <tr>
      <th>Référence</th>
      <th>Désignation</th>
      <th>État</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php if ($equipements === []): ?>
      <tr><td colspan="4" class="text-center">Aucun équipement</td></tr>
    <?php else: ?>
      <?php foreach ($equipements as $eq): ?>
        <tr>
          <td><?= e($eq['reference']) ?></td>
          <td><?= e($eq['designation']) ?></td>
          <td><span class="badge <?= e(classe_etat($eq['etat'])) ?>"><?= e($eq['etat']) ?></span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>">Voir</a></td>
        </tr>
      <?php endforeach; ?>
    <?php endif; ?>
  </tbody>
</table>
