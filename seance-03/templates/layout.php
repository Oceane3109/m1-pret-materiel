<?php
$chemin_actuel = chemin_courant();
$nav_liste = str_starts_with($chemin_actuel, '/equipements');
$nav_form = $chemin_actuel === '/prets/nouveau';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md navbar-light bg-light">
      <div class="container-fluid">
        <h1 class="mb-0"><a class="navbar-brand" href="<?= e(url('/')) ?>"><?= e(NOM_APPLICATION) ?></a></h1>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link <?= $nav_liste ? 'active' : '' ?>" <?= $nav_liste ? 'aria-current="page"' : '' ?> href="<?= e(url('/equipements')) ?>">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $nav_form ? 'active' : '' ?>" <?= $nav_form ? 'aria-current="page"' : '' ?> href="<?= e(url('/prets/nouveau')) ?>">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <?php if ($flash !== null): ?>
      <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
      </div>
    <?php endif; ?>
    <?= $contenu ?>
  </main>

  <footer class="text-center text-muted mt-5 border-top pt-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
