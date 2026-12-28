<?php
$titre = $titre ?? 'Prêt de matériel';
$nav_active = $nav_active ?? '';
$nav_liste = $nav_active === 'liste';
$nav_form = $nav_active === 'formulaire';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?> | Prêt de matériel</title>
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
            <li class="nav-item"><a class="nav-link <?= $nav_liste ? 'active' : '' ?>" <?= $nav_liste ? 'aria-current="page"' : '' ?> href="liste.php">Équipements</a></li>
            <li class="nav-item"><a class="nav-link <?= $nav_form ? 'active' : '' ?>" <?= $nav_form ? 'aria-current="page"' : '' ?> href="formulaire.php">Nouveau prêt</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
