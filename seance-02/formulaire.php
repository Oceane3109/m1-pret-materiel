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
        <h1 class="mb-0"><a class="navbar-brand" href="index.html">Prêt de matériel</a></h1>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="liste.html">Équipements</a></li>
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="formulaire.html">Nouveau prêt</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h2>Nouveau prêt</h2>
    <form action="#" method="post">

      <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
      <input class="form-control" type="text" id="emprunteur" name="emprunteur" required>

      <label class="form-label" for="email">E-mail</label>
      <input class="form-control" type="email" id="email" name="email" required>

      <label class="form-label" for="equipement">Équipement</label>
      <select class="form-select" id="equipement" name="equipement">
        <option value="VP-001">Vidéoprojecteur</option>
        <option value="PC-001">Ordinateur portable</option>
        <option value="CAM-001">Caméra numérique</option>
        <option value="MIC-001">Micro-casque</option>
      </select>

      <div class="row">
        <div class="col-md-6">
          <label class="form-label" for="date_sortie">Date de sortie</label>
          <input class="form-control" type="date" id="date_sortie" name="date_sortie" required>
        </div>
        <div class="col-md-6">
          <label class="form-label" for="date_retour">Retour prévu</label>
          <input class="form-control" type="date" id="date_retour" name="date_retour" required>
        </div>
      </div>

      <label class="form-label" for="remarques">Remarques</label>
      <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>

      <button type="submit" class="btn btn-primary mt-3">Enregistrer le prêt</button>
    </form>
  </main>

  <footer class="text-center text-muted mt-5 border-top pt-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>