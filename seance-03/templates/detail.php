<a class="d-inline-block mb-3" href="<?= e(url('/equipements')) ?>">← Retour à la liste</a>

<div class="card">
  <div class="card-body">
    <h2 class="card-title h4 mb-3">
      <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
      <span class="badge <?= e(classe_etat($equipement['etat'])) ?>"><?= e($equipement['etat']) ?></span>
    </h2>
    <?php if ($equipement['etat'] === 'Disponible'): ?>
      <a class="btn btn-primary" href="<?= e(url('/prets/nouveau?equipement=' . (int) $equipement['id'])) ?>">Emprunter</a>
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
          <form method="post" action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>" class="d-inline ms-2">
            <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer le retour</button>
          </form>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
