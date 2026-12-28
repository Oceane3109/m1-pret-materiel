<div class="alert alert-danger">
  <h2 class="h4 alert-heading">Erreur <?= (int) $code ?></h2>
  <p class="mb-2"><?= e($message) ?></p>
  <a href="<?= e(url('/')) ?>" class="alert-link">Retour à l'accueil</a>
  ·
  <a href="<?= e(url('/equipements')) ?>" class="alert-link">Voir les équipements</a>
</div>
